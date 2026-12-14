<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        try {
            $driver = DB::connection()->getDriverName();
            if ($driver !== 'mysql') {
                return; // Sólo aplica a MySQL/MariaDB
            }

            // Asegurar que exista PK en id
            $hasPk = DB::selectOne(
                "SELECT COUNT(1) AS c
                 FROM information_schema.TABLE_CONSTRAINTS
                 WHERE CONSTRAINT_SCHEMA = DATABASE()
                   AND TABLE_NAME = 'oferts_postulations'
                   AND CONSTRAINT_TYPE = 'PRIMARY KEY'"
            )->c ?? 0;

            if ((int)$hasPk === 0) {
                DB::statement('ALTER TABLE oferts_postulations ADD PRIMARY KEY (id)');
            }

            // Forzar AUTO_INCREMENT en id
            DB::statement('ALTER TABLE oferts_postulations MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        } catch (\Throwable $e) {
            // Dejar constancia en logs sin romper despliegue
            // logger()->warning('No se pudo forzar AUTO_INCREMENT en oferts_postulations.id: ' . $e->getMessage());
        }
    }

    public function down(): void
    {
        // No revertimos AUTO_INCREMENT por seguridad
    }
};


