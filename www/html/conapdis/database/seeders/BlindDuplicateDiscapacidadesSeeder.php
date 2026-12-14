<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BlindDuplicateDiscapacidadesSeeder extends Seeder
{
    private string $table = 'personas_discapacidades_tipos_discapacidades';

    /**
     * Firma funcional de una discapacidad dentro del mismo PCD.
     * Se usa para limpieza e integridad en triggers.
     */
    private array $signatureColumns = [
        'personas_discapacidad_id',
        'tipos_discapacidad_id',
        'causa_discapacidad_id',
        'nivel_dependencia',
        'tipos_discapacidad_general_id',
        'tipos_discapacidad_especifica_id',
        'tipos_afectacion_id',
        'localizacion_id',
        'grado_discapacidad_id',
        'causa_discapacidad_especifica_id',
        'nivel_funcionamiento',
    ];

    public function run(): void
    {
        if (!Schema::hasTable($this->table)) {
            $this->command?->warn("Seeder omitido: no existe la tabla {$this->table}");
            return;
        }

        $driver = DB::getDriverName();
        if (!in_array($driver, ['mysql', 'mariadb'], true)) {
            $this->command?->warn("Seeder omitido: driver '{$driver}' no soportado para triggers SQL definidos aquí.");
            return;
        }

        $hasDeletedAt = Schema::hasColumn($this->table, 'deleted_at');

        try {
            $deleted = $this->deleteExactDuplicates($hasDeletedAt);
            $this->installTriggers($hasDeletedAt);

            $this->command?->info('Blindaje de duplicidad aplicado correctamente.');
            $this->command?->info("Registros duplicados eliminados: {$deleted}");
        } catch (\Throwable $e) {
            throw $e;
        }
    }

    private function deleteExactDuplicates(bool $hasDeletedAt): int
    {
        $join = [];
        foreach ($this->signatureColumns as $col) {
            if (!Schema::hasColumn($this->table, $col)) {
                continue;
            }
            // Comparación null-safe para tratar NULL = NULL como duplicado.
            $join[] = "t1.{$col} <=> t2.{$col}";
        }

        if (empty($join)) {
            return 0;
        }

        $whereDeleted = '';
        if ($hasDeletedAt) {
            $whereDeleted = ' AND t1.deleted_at IS NULL AND t2.deleted_at IS NULL';
        }

        $sql = "
            DELETE t2
            FROM {$this->table} t1
            INNER JOIN {$this->table} t2
                ON t1.id < t2.id
               AND " . implode(' AND ', $join) . "
            WHERE 1=1 {$whereDeleted}
        ";

        return DB::affectingStatement($sql);
    }

    private function installTriggers(bool $hasDeletedAt): void
    {
        $insertTrigger = 'trg_pdt_discapacidad_no_dup_ins';
        $updateTrigger = 'trg_pdt_discapacidad_no_dup_upd';

        DB::unprepared("DROP TRIGGER IF EXISTS {$insertTrigger}");
        DB::unprepared("DROP TRIGGER IF EXISTS {$updateTrigger}");

        $existsConditions = [];
        foreach ($this->signatureColumns as $col) {
            if (!Schema::hasColumn($this->table, $col)) {
                continue;
            }
            $existsConditions[] = "p.{$col} <=> NEW.{$col}";
        }

        if (empty($existsConditions)) {
            return;
        }

        if ($hasDeletedAt) {
            $existsConditions[] = 'p.deleted_at IS NULL';
            $newDeletedCheck = 'NEW.deleted_at IS NULL AND ';
        } else {
            $newDeletedCheck = '';
        }

        $existsSql = implode("\n                    AND ", $existsConditions);

        $insertSql = "
            CREATE TRIGGER {$insertTrigger}
            BEFORE INSERT ON {$this->table}
            FOR EACH ROW
            BEGIN
                IF {$newDeletedCheck}EXISTS (
                    SELECT 1
                    FROM {$this->table} p
                    WHERE {$existsSql}
                    LIMIT 1
                ) THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'No se permite registrar la misma discapacidad más de una vez para el mismo PCD';
                END IF;
            END
        ";

        $updateSql = "
            CREATE TRIGGER {$updateTrigger}
            BEFORE UPDATE ON {$this->table}
            FOR EACH ROW
            BEGIN
                IF {$newDeletedCheck}EXISTS (
                    SELECT 1
                    FROM {$this->table} p
                    WHERE p.id <> NEW.id
                    AND {$existsSql}
                    LIMIT 1
                ) THEN
                    SIGNAL SQLSTATE '45000'
                    SET MESSAGE_TEXT = 'No se permite actualizar a una discapacidad duplicada para el mismo PCD';
                END IF;
            END
        ";

        DB::unprepared($insertSql);
        DB::unprepared($updateSql);
    }
}
