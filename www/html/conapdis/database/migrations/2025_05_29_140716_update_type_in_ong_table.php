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
        Schema::table('ong', function (Blueprint $table) {
            // Elimina el campo antiguo
            $table->dropColumn('type');
            // Agrega la nueva relación
            $table->unsignedBigInteger('tipo_organizacion_social_id')->nullable()->after('type_rif_id');
            $table->foreign('tipo_organizacion_social_id')
                  ->references('id')
                  ->on('tipos_organizaciones_sociales')
                  ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ong', function (Blueprint $table) {
            $table->dropForeign(['tipo_organizacion_social_id']);
            $table->dropColumn('tipo_organizacion_social_id');
            $table->string('type')->nullable();
        });
    }
};
