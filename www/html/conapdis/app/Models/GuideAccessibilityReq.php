<?php

namespace App\Models;

use App\Traits\Auditable;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GuideAccessibilityReq extends Model
{
    use SoftDeletes, Auditable, HasFactory;

    public $table = 'guide_accessibility_reqs';

    public const DE_LAS_BARANDAS_RADIO = [
        '1' => 'N/A',
        '0' => 'NO',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public const DUCHAS_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const LAVAMANOS_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const URINARIOS_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const LUGARES_PSR_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N7A',
    ];

    public const SENALIZACION_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const DE_LAS_PUERTAS_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const BARRA_DE_SOSTEN_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/',
    ];

    public const DE_LOS_PASILLOS_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const ACERAS_SALIENTES_RADIO = [
        '1' => 'Si',
        '0' => 'No',
        '2' => 'N/A',
    ];

    public const RAMPAS_EN_ACERAS_RADIO = [
        '1' => 'Si',
        '0' => 'No',
        '2' => 'N/A',
    ];

    public const ESTACIONAMIENTOS_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const DE_LAS_ESCALERAS_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const DE_LOS_ASCENSORES_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const ACCESO_PLANTA_BAJA_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const ACCESO_PB_VERTICAL_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const TOMAS_ELECTRICIDAD_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const EDIFICACIONES_SENALES_RADIO = [
        '1' => 'Si',
        '0' => 'No',
        '2' => 'N/A',
    ];

    public const ACCESORIOS_SANITARIOS_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const EXCUSADO_BANO_PUBLICO_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const LUGAR_DE_ESPARCIMIENTO_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N7A',
    ];

    public const DE_LOS_PUNTOS_DE_CONTROL_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const ALTURA_CERRADURA_VENTANAS_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const DE_LOS_SERVICIOS_SANITARIOS_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

    public const SIMBOLO_INTERNACIONAL_SENALIZACION_RADIO = [
        '1' => 'SI',
        '0' => 'NO',
        '2' => 'N/A',
    ];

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

    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }
}
