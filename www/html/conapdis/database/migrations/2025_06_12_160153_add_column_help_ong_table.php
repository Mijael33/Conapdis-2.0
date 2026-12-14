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
        Schema::table('help_ong', function (Blueprint $table) {
            // Agrega la columna tipo_ayuda_tecnica_id si no existe
            if (!Schema::hasColumn('help_ong', 'tipo_ayuda_tecnica_id')) {
                $table->integer('tipo_ayuda_tecnica_id')->after('ong_id');
                $table->foreign('tipo_ayuda_tecnica_id')->references('id')->on('tipos_ayuda_tecnicas');
            }
            // Haz help_id y help_specific_id nullable si no lo son
            $table->unsignedBigInteger('help_id')->nullable()->change();
            $table->unsignedBigInteger('help_specific_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('help_ong', function (Blueprint $table) {
            // Elimina la columna tipo_ayuda_tecnica_id si quieres revertir
            if (Schema::hasColumn('help_ong', 'tipo_ayuda_tecnica_id')) {
                $table->dropForeign(['tipo_ayuda_tecnica_id']);
                $table->dropColumn('tipo_ayuda_tecnica_id');
            }
        });
    }
};
