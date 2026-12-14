<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GenerateProdFixMigrations extends Command
{
    protected $signature = 'schema:generate-prod-fixes \
        {--from=mysql : Connection where schema is correct (local)} \
        {--diff=storage/app/schema-diff.json : Path to schema diff JSON}';

    protected $description = 'Genera una migración idempotente que crea tablas y columnas faltantes en producción basándose en el diff.';

    public function handle(): int
    {
        $from = $this->option('from');
        $diffPath = base_path(str_replace(['\\','/'], DIRECTORY_SEPARATOR, $this->option('diff')));
        if (!file_exists($diffPath)) {
            $this->error("No se encontró el diff en {$diffPath}. Ejecuta schema:export y schema:diff primero.");
            return self::FAILURE;
        }

        $diff = json_decode(file_get_contents($diffPath), true) ?: [];
        $missingTables = $diff['missing_tables'] ?? [];
        $tableDiffs = $diff['table_diffs'] ?? [];

        if (empty($missingTables) && empty($tableDiffs)) {
            $this->info('No hay diferencias que requieran generación de migraciones.');
            return self::SUCCESS;
        }

        $now = now();
        $timestamp = $now->format('Y_m_d_His');
        $className = 'FixProdSchema_'.Str::studly($now->format('YmdHis'));
        $fileName = $timestamp.'_fix_prod_schema.php';
        $path = database_path('migrations'.DIRECTORY_SEPARATOR.$fileName);

        $conn = DB::connection($from);

        // Build UP statements
        $up = [];

        // Create missing tables using SHOW CREATE TABLE from local
        foreach ($missingTables as $table) {
            try {
                $row = $conn->select("SHOW CREATE TABLE `{$table}`");
                if (!$row) continue;
                $arr = (array) $row[0];
                // Key can be 'Create Table' or 'Create View' etc.
                $createSql = $arr['Create Table'] ?? $arr['Create View'] ?? null;
                if (!$createSql) continue;
                $escaped = addslashes($createSql);
                $up[] = <<<PHP
                if (!\Schema::hasTable('{$table}')) {\n    \DB::statement("{$escaped}");\n}\n
                PHP;
            } catch (\Throwable $e) {
                $this->warn("No se pudo obtener SHOW CREATE TABLE para {$table}: ".$e->getMessage());
            }
        }

        // Add missing columns for tables present
        foreach ($tableDiffs as $table => $tDiff) {
            $missingCols = $tDiff['missing_columns'] ?? [];
            if (empty($missingCols)) continue;
            foreach ($missingCols as $col) {
                try {
                    $colMeta = $conn->selectOne(<<<SQL
                        SELECT COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT, EXTRA, CHARACTER_SET_NAME, COLLATION_NAME
                        FROM INFORMATION_SCHEMA.COLUMNS
                        WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ?
                    SQL, [$conn->getDatabaseName(), $table, $col]);
                    if (!$colMeta) continue;

                    $type = $colMeta->COLUMN_TYPE; // e.g., varchar(255) or int(10) unsigned
                    $nullable = $colMeta->IS_NULLABLE === 'YES' ? 'NULL' : 'NOT NULL';
                    $extra = trim((string) $colMeta->EXTRA);
                    $default = $this->formatDefault($colMeta->COLUMN_DEFAULT);
                    $charset = $colMeta->CHARACTER_SET_NAME ? " CHARACTER SET {$colMeta->CHARACTER_SET_NAME}" : '';
                    $collation = $colMeta->COLLATION_NAME ? " COLLATE {$colMeta->COLLATION_NAME}" : '';

                    $parts = [];
                    $parts[] = "ADD COLUMN `{$col}` {$type}{$charset}{$collation} {$nullable}";
                    if ($default !== '') {
                        $parts[] = "DEFAULT {$default}";
                    }
                    if ($extra !== '') {
                        $parts[] = $extra;
                    }
                    $alter = "ALTER TABLE `{$table}` ".implode(' ', $parts).';';
                    $escapedAlter = addslashes($alter);

                    $up[] = <<<PHP
                    if (\Schema::hasTable('{$table}') && !\Schema::hasColumn('{$table}', '{$col}')) {\n    \DB::statement("{$escapedAlter}");\n}\n
                    PHP;
                } catch (\Throwable $e) {
                    $this->warn("No se pudo construir ADD COLUMN para {$table}.{$col}: ".$e->getMessage());
                }
            }
        }

        if (empty($up)) {
            $this->info('No se generaron sentencias; nada que arreglar.');
            return self::SUCCESS;
        }

        $upCode = implode("\n", $up);
        $downCode = "// Intencionalmente vacío para no borrar datos en prod";

        $stub = <<<PHP
        <?php

        use Illuminate\Database\Migrations\Migration;
        use Illuminate\Support\Facades\Schema;
        use Illuminate\Support\Facades\DB;

        return new class extends Migration {
            public function up(): void
            {
        {$this->indent($upCode, 12)}
            }

            public function down(): void
            {
        {$this->indent($downCode, 12)}
            }
        };
        PHP;

        File::put($path, $stub);
        $this->info("Migración creada: {$path}");
        return self::SUCCESS;
    }

    private function formatDefault($value): string
    {
        if ($value === null) return '';
        // CURRENT_TIMESTAMP u otras funciones no llevan comillas
        $upper = strtoupper((string) $value);
        if (in_array($upper, ['CURRENT_TIMESTAMP', 'CURRENT_TIMESTAMP()', 'NOW()', 'NULL'], true)) {
            return $upper === 'NULL' ? 'NULL' : $upper;
        }
        // numérico
        if (is_numeric($value)) return (string) $value;
        // por defecto tratar como string
        return "'".str_replace("'", "''", (string) $value)."'";
    }

    private function indent(string $text, int $spaces): string
    {
        $pad = str_repeat(' ', $spaces);
        return implode("\n", array_map(fn($l) => $pad.$l, explode("\n", $text)));
    }
}
