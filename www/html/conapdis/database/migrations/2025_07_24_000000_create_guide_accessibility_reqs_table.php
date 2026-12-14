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
        if (!Schema::hasTable('guide_accessibility_reqs')) {
            Schema::create('guide_accessibility_reqs', function (Blueprint $table) {
                $table->id();
                $table->string('aceras_salientes')->nullable();
                $table->string('rampas_en_aceras')->nullable();
                $table->string('ancho_en_aceras')->nullable();
                $table->string('pendiente_en_aceras')->nullable();
                $table->string('modificacion_pavimento_aceras')->nullable();
                $table->string('franjas_de_paso_aceras')->nullable();
                $table->string('tapas_en_aceras')->nullable();
                $table->string('plataforma_de_descanso_en_aceras')->nullable();
                $table->string('modificaciones_en_aceras')->nullable();
                $table->string('edificaciones_senales')->nullable();
                $table->string('simbolo_internacional_senalizacion')->nullable();
                $table->string('estacionamientos')->nullable();
                $table->string('acceso_planta_baja')->nullable();
                $table->string('acceso_pb_vertical')->nullable();
                $table->string('de_los_pasillos')->nullable();
                $table->string('del_ancho_en_pasillos')->nullable();
                $table->string('de_la_superficie_en_los_pisos')->nullable();
                $table->string('de_las_escaleras')->nullable();
                $table->string('del_ancho_en_escaleras')->nullable();
                $table->string('pasamanos_en_escaleras')->nullable();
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
                $table->string('rampas_plazas_parques')->nullable();
                $table->string('juntas_rampas')->nullable();
                $table->string('bancos_en_plaza')->nullable();
                $table->string('lugar_de_esparcimiento')->nullable();
                $table->string('lugares_silla_rueda_vision')->nullable();
                $table->string('participacion_discapacidad_deporte')->nullable();
                $table->string('participacion_discapacidad_cultural')->nullable();
                $table->string('turismo_accesible')->nullable();
                $table->string('pictogramas')->nullable();
                $table->string('puestos_adaptados_discapacidad')->nullable();
                $table->string('entradas_directas_discapacidad')->nullable();
                $table->string('traslado_ayudas')->nullable();
                $table->string('simbolo_internacional')->nullable();
                $table->string('mensajes_promueven_respeto')->nullable();
                $table->string('acceso_servicios_inclusion_auditiva')->nullable();
                $table->string('programacion_tv')->nullable();
                $table->string('animales_asistencia')->nullable();
                $table->string('garantia_derecho_educacion')->nullable();
                $table->string('niveles_de_modalidad_formacion')->nullable();
                $table->string('tres_por_ciento')->nullable();
                $table->string('cumple_programas_servicios')->nullable();
                $table->unsignedBigInteger('guide_inspection_id')->nullable();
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
        Schema::dropIfExists('guide_accessibility_reqs');
    }
};
