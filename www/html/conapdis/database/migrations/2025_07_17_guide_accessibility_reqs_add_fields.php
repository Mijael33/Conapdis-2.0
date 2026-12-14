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
        if (Schema::hasTable('guide_accessibility_reqs')) {
            $columns = [
                'lugares_silla_rueda_vision',
                'participacion_discapacidad_deporte',
                'participacion_discapacidad_cultural',
                'turismo_accesible',
                'puestos_adaptados_discapacidad',
                'entradas_directas_discapacidad',
                'espacio_traslado_ayudas_discapacidad',
                'simbolo_placa_autoridad',
                'mensajes_promueven_respeto',
                'acceso_animales_asistencia',
                'acceso_servicios_inclusion_auditiva',
                'programacion_tv_campanas_discapacidad',
                'garantia_derecho_educacion',
                'niveles_de_modalidad_formacion',
                'tres_por_ciento',
                'cumple_programas_servicios',
            ];

            Schema::table('guide_accessibility_reqs', function (Blueprint $table) use ($columns) {
                foreach ($columns as $col) {
                    if (!Schema::hasColumn('guide_accessibility_reqs', $col)) {
                        // define column name -> type mapping
                        switch ($col) {
                            case 'lugares_silla_rueda_vision':
                            case 'participacion_discapacidad_deporte':
                            case 'participacion_discapacidad_cultural':
                            case 'turismo_accesible':
                            case 'puestos_adaptados_discapacidad':
                            case 'entradas_directas_discapacidad':
                            case 'espacio_traslado_ayudas_discapacidad':
                            case 'simbolo_placa_autoridad':
                            case 'mensajes_promueven_respeto':
                            case 'acceso_animales_asistencia':
                            case 'acceso_servicios_inclusion_auditiva':
                            case 'programacion_tv_campanas_discapacidad':
                            case 'garantia_derecho_educacion':
                            case 'niveles_de_modalidad_formacion':
                            case 'tres_por_ciento':
                            case 'cumple_programas_servicios':
                                $table->string($col)->nullable();
                                break;
                        }
                    }
                }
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
        if (Schema::hasTable('guide_accessibility_reqs')) {
            $columns = [
                'lugares_silla_rueda_vision',
                'participacion_discapacidad_deporte',
                'participacion_discapacidad_cultural',
                'turismo_accesible',
                'puestos_adaptados_discapacidad',
                'entradas_directas_discapacidad',
                'espacio_traslado_ayudas_discapacidad',
                'simbolo_placa_autoridad',
                'mensajes_promueven_respeto',
                'acceso_animales_asistencia',
                'acceso_servicios_inclusion_auditiva',
                'programacion_tv_campanas_discapacidad',
                'garantia_derecho_educacion',
                'niveles_de_modalidad_formacion',
                'tres_por_ciento',
                'cumple_programas_servicios',
            ];

            Schema::table('guide_accessibility_reqs', function (Blueprint $table) use ($columns) {
                foreach ($columns as $col) {
                    if (Schema::hasColumn('guide_accessibility_reqs', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
