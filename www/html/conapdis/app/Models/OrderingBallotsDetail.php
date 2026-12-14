<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderingBallotsDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'ordering_ballots_details';

    protected $fillable = [
        'aceras_salientes',
        'rampas_en_aceras',
        'ancho_en_aceras',
        'pendiente_en_aceras',
        'modificacion_pavimento_aceras',
        'franjas_de_paso_aceras',
        'tapas_en_aceras',
        'plataforma_de_descanso_en_aceras',
        'modificaciones_en_aceras',
        'edificaciones_senales',
        'simbolo_internacional_senalizacion',
        'estacionamientos',
        'cartel_referencia_estacionamiento',
        'acceso_planta_baja',
        'acceso_pb_vertical',
        'de_los_pasillos',
        'del_ancho_en_pasillos',
        'de_la_superficie_en_los_pisos',
        'de_las_escaleras',
        'del_ancho_en_escaleras',
        'pasamanos_en_escaleras',
        'de_las_barandas',
        'de_las_puertas',
        'de_los_puntos_de_control',
        'de_los_ascensores',
        'de_los_servicios_sanitarios',
        'senalizacion',
        'lavamanos',
        'barra_de_sosten',
        'accesorios_sanitarios',
        'excusado_bano_publico',
        'urinarios',
        'duchas',
        'altura_cerradura_ventanas',
        'tomas_electricidad',
        'rampas_plazas_parques',
        'juntas_rampas',
        'bancos_en_plaza',
        'lugar_de_esparcimiento',
        'lugares_silla_rueda_vision',
        'participacion_discapacidad_deporte',
        'participacion_discapacidad_cultural',
        'turismo_accesible',
        'pictogramas',
        'puestos_adaptados_discapacidad',
        'entradas_directas_discapacidad',
        'traslado_ayudas',
        'simbolo_internacional',
        'mensajes_promueven_respeto',
        'acceso_servicios_inclusion_auditiva',
        'programacion_tv',
        'animales_asistencia',
        'garantia_derecho_educacion',
        'niveles_de_modalidad_formacion',
        'tres_por_ciento',
        'cumple_programas_servicios',
        'guide_inspection_id',
    ];
}
