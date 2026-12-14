<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Agregar deleted_at si no existe
        if (Schema::hasTable('oferts_postulations') && ! Schema::hasColumn('oferts_postulations', 'deleted_at')) {
            Schema::table('oferts_postulations', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        // 2) Asegurar que id sea AUTO_INCREMENT (MySQL)
        try {
            $driver = DB::getDriverName();
            if ($driver === 'mysql') {
                // Detectar si ya es AUTO_INCREMENT
                $result = DB::select("SHOW COLUMNS FROM oferts_postulations LIKE 'id'");
                if (!empty($result)) {
                    $extra = $result[0]->Extra ?? '';
                    if (stripos($extra, 'auto_increment') === false) {
                        DB::statement('ALTER TABLE oferts_postulations MODIFY id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
                    }
                }
            }
        } catch (\Throwable $e) {
            // No interrumpir despliegue si el motor no permite el cambio
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('oferts_postulations') && Schema::hasColumn('oferts_postulations', 'deleted_at')) {
            Schema::table('oferts_postulations', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
        // No revertimos AUTO_INCREMENT por seguridad
    }
};


