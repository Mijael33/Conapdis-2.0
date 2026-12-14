<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGuideAccessibilityReqsTable extends Migration
{
    public function up()
    {
        Schema::create('guide_accessibility_reqs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('aceras_salientes')->nullable();
            $table->string('rampas_en_aceras')->nullable();
            $table->string('edificaciones_senales')->nullable();
            $table->string('simbolo_internacional_senalizacion')->nullable();
            $table->string('estacionamientos')->nullable();
            $table->string('acceso_planta_baja')->nullable();
            $table->string('acceso_pb_vertical')->nullable();
            $table->string('de_los_pasillos')->nullable();
            $table->string('de_las_escaleras')->nullable();
            $table->string('de_las_barandas')->nullable();
            $table->string('de_las_puertas')->nullable();
            $table->string('de_los_puntos_de_control')->nullable();
            $table->string('de_los_ascensores')->nullable();
            $table->string('de_los_servicios_sanitarios')->nullable();
            $table->string('senalizacion')->nullable();
            $table->string('lavamanos')->nullable();
            $table->string('barra_de_sosten')->nullable();
            $table->string('accesorios_sanitarios')->nullable();
            $table->string('excusado_bano_publico')->nullable();
            $table->string('urinarios')->nullable();
            $table->string('duchas')->nullable();
            $table->string('altura_cerradura_ventanas')->nullable();
            $table->string('tomas_electricidad')->nullable();
            $table->string('lugar_de_esparcimiento')->nullable();
            $table->string('lugares_psr')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
