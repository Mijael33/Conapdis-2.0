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
        if (!Schema::hasTable('ordering_details')) {
            Schema::create('ordering_details', function (Blueprint $table) {
                $table->id();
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
                $table->unsignedBigInteger('guide_inspection_id')->nullable();
                $table->string('lugares_psr')->nullable();
                $table->string('lugares_silla_rueda_vision')->nullable();
                $table->string('participacion_discapacidad_deporte')->nullable();
                $table->string('participacion_discapacidad_cultural')->nullable();
                $table->string('turismo_accesible')->nullable();
                $table->string('puestos_adaptados_discapacidad')->nullable();
                $table->string('entradas_directas_discapacidad')->nullable();
                $table->string('espacio_traslado_ayudas_discapacidad')->nullable();
                $table->string('simbolo_placa_autoridad')->nullable();
                $table->string('mensajes_promueven_respeto')->nullable();
                $table->string('acceso_animales_asistencia')->nullable();
                $table->string('acceso_servicios_inclusion_auditiva')->nullable();
                $table->string('programacion_tv_campanas_discapacidad')->nullable();
                $table->string('garantia_derecho_educacion')->nullable();
                $table->string('niveles_de_modalidad_formacion')->nullable();
                $table->string('tres_por_ciento')->nullable();
                $table->string('cumple_programas_servicios')->nullable();
                $table->timestamps();
                $table->softDeletes();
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
        Schema::dropIfExists('ordering_details');
    }
};
