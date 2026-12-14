<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('periodos')) {
            Schema::table('periodos', function (Blueprint $table) {
                // Añadir fechas de inicio y fin (nullable)
                $table->date('fecha_inicio')->nullable();
                $table->date('fecha_fin')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (!Schema::hasTable('periodos')) {
            Schema::table('periodos', function (Blueprint $table) {
                if (Schema::hasColumn('periodos', 'fecha_inicio') || Schema::hasColumn('periodos', 'fecha_fin')) {
                    $table->dropColumn(['fecha_inicio', 'fecha_fin']);
                }
            });
        }
    }
};
