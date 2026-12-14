<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Sólo proceder si el índice no existe (evita error 'duplicate name' en producción)
        if (! $this->indexExists('citas', 'citas_ofert_persona_unique')) {
            // 1) Remove duplicates keeping the latest id for each (ofert_id, personas_discapacidad_id)
            DB::statement(<<<SQL
                DELETE c1
                FROM citas c1
                INNER JOIN citas c2
                    ON c1.ofert_id = c2.ofert_id
                   AND c1.personas_discapacidad_id = c2.personas_discapacidad_id
                   AND c1.id < c2.id
            SQL);

            // 2) Add unique index
            Schema::table('citas', function (Blueprint $table) {
                $table->unique(['ofert_id', 'personas_discapacidad_id'], 'citas_ofert_persona_unique');
            });
        }
    }

    public function down(): void
    {
        // Sólo intentar eliminar si existe
        if ($this->indexExists('citas', 'citas_ofert_persona_unique')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->dropUnique('citas_ofert_persona_unique');
            });
        }
    }

    /**
     * Comprueba si un índice existe en la tabla actual de la base de datos.
     * Utiliza information_schema.statistics y DATABASE() para ser seguro en MySQL.
     */
    private function indexExists(string $tableName, string $indexName): bool
    {
        try {
            $row = DB::selectOne(
                'SELECT 1 FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = ? AND index_name = ? LIMIT 1',
                [$tableName, $indexName]
            );
            return $row !== null;
        } catch (\Throwable $e) {
            // Si hay cualquier error (p. ej. driver diferente) asumimos que no existe el índice
            return false;
        }
    }
};
