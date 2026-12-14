<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('oferts')) {
            Schema::table('oferts', function (Blueprint $table) {
                // Elimina la FK: oferts_ofert_position_id_foreign
                $table->dropForeign('oferts_ofert_position_id_foreign');
                // Nota: la columna ofert_position_id permanece tal cual.
            });
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('oferts')) {
            Schema::table('oferts', function (Blueprint $table) {
                // Restaura la FK (ajusta la tabla referenciada si fuera distinta)
                $table->foreign('ofert_position_id')
                    ->references('id')
                    ->on('cargos')   // si tu FK original apuntaba a otra tabla (p.ej. positions), cámbialo aquí
                    ->onUpdate('cascade')
                    ->onDelete('restrict');
            });
        }
    }
};
