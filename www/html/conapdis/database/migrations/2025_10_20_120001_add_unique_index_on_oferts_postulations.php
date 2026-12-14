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
        if (! $this->indexExists('oferts_postulations', 'ofert_postulations_ofert_user_unique')) {
            // 1) Remove duplicates keeping the latest (highest id)
            // This ensures we can add a unique constraint safely
            DB::statement(<<<SQL
                DELETE op1
                FROM oferts_postulations op1
                INNER JOIN oferts_postulations op2
                    ON op1.ofert_id = op2.ofert_id
                   AND op1.user_id  = op2.user_id
                   AND op1.id < op2.id
            SQL);

            // 2) Add unique index to prevent future duplicates
            Schema::table('oferts_postulations', function (Blueprint $table) {
                $table->unique(['ofert_id', 'user_id'], 'ofert_postulations_ofert_user_unique');
            });
        }
    }

    public function down(): void
    {
        // Sólo intentar eliminar si existe
        if ($this->indexExists('oferts_postulations', 'ofert_postulations_ofert_user_unique')) {
            Schema::table('oferts_postulations', function (Blueprint $table) {
                $table->dropUnique('ofert_postulations_ofert_user_unique');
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
            // Si hay cualquier error, asumimos que no existe el índice
            return false;
        }
    }
};
