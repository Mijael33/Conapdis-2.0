<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Cambiar columna enum a VARCHAR(20) sin requerir doctrine/dbal
        DB::statement("ALTER TABLE oferts_postulations MODIFY COLUMN status VARCHAR(20) NOT NULL DEFAULT 'pending'");

        // Crear índice para consultas por estado (si no existe ya)
        $exists = collect(DB::select("SHOW INDEX FROM oferts_postulations WHERE Key_name = 'oferts_postulations_status_index'"))->count() > 0;
        if (!$exists) {
            Schema::table('oferts_postulations', function (Blueprint $table) {
                try {
                    $table->index('status', 'oferts_postulations_status_index');
                } catch (\Throwable $e) {
                    // ignorar si ya existe o si hay conflicto
                }
            });
        }
    }

    public function down(): void
    {
        // Regresar a ENUM con valores comunes, ajusta si tu proyecto usa otros
        DB::statement("ALTER TABLE oferts_postulations MODIFY COLUMN status ENUM('pending','accepted','rejected','hired') NOT NULL DEFAULT 'pending'");

        Schema::table('oferts_postulations', function (Blueprint $table) {
            try {
                $table->dropIndex('oferts_postulations_status_index');
            } catch (\Throwable $e) {
                // ignorar si no existe
            }
        });
    }
};
