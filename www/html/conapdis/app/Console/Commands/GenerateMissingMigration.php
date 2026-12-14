<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class GenerateMissingMigration extends Command
{
    protected $signature = 'migrations:generate-missing {--diff=storage/app/schema-diff.json}';
    protected $description = 'Genera una migración idempotente para agregar tablas y columnas faltantes según el diff.';

    public function handle(): int
    {
        $diffPath = base_path(str_replace(['\\','/'], DIRECTORY_SEPARATOR, $this->option('diff')));
        if (!file_exists($diffPath)) {
            $this->error("No se encontró el diff en {$diffPath}");
            return self::FAILURE;
        }
        $diff = json_decode(file_get_contents($diffPath), true) ?: [];
        $missingTables = $diff['missing_tables'] ?? [];
        $tableDiffs = $diff['table_diffs'] ?? [];

        $now = date('Y_m_d_His');
        $filename = database_path("migrations/{$now}_add_missing_tables_and_columns.php");

        $code = "<?php\n\nuse Illuminate\\Database\\Migrations\\Migration;\nuse Illuminate\\Database\\Schema\\Blueprint;\nuse Illuminate\\Support\\Facades\\Schema;\n\nreturn new class extends Migration {\n    public function up()\n    {\n";

        // Tablas faltantes (solo crea si no existe)
        foreach ($missingTables as $table) {
            $code .= "        if (!Schema::hasTable('{$table}')) {\n            // TODO: Definir estructura de la tabla '{$table}' manualmente\n            // Schema::create('{$table}', function (Blueprint $table) {\n            //     // Definir columnas aquí\n            // });\n        }\n";
        }

        // Columnas faltantes
        foreach ($tableDiffs as $table => $diffs) {
            if (!empty($diffs['missing_columns'])) {
                $code .= "        if (Schema::hasTable('{$table}')) {\n";
                foreach ($diffs['missing_columns'] as $col) {
                    $code .= "            if (!Schema::hasColumn('{$table}', '{$col}')) {\n                // TODO: Definir tipo de columna para '{$col}' en '{$table}' manualmente\n                // Schema::table('{$table}', function (Blueprint $table) {\n                //     // Ejemplo: \$table->string('{$col}')->nullable();\n                // });\n            }\n";
                }
                $code .= "        }\n";
            }
        }

        $code .= "    }\n    public function down()\n    {\n        // Revertir cambios si es necesario\n    }\n};\n";

        File::put($filename, $code);
        $this->info("Migración generada en: {$filename}");
        $this->info("IMPORTANTE: Debes completar manualmente los tipos de columnas y la estructura de las tablas marcadas con TODO antes de ejecutar la migración.");
        return self::SUCCESS;
    }
}