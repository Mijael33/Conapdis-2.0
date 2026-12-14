<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderingDetails extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'ordering_details';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'aceras_salientes',
        'rampas_en_aceras',
        'edificaciones_senales',
        'simbolo_internacional_senalizacion',
        'estacionamientos',
        'acceso_planta_baja',
        'acceso_pb_vertical',
        'de_los_pasillos',
        'de_las_escaleras',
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
        'lugar_de_esparcimiento',
        'guide_inspection_id',
        'lugares_psr',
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
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
