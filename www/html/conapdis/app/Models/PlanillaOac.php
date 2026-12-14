<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PlanillaOac
 * 
 * @property int $id
 * @property string $nombre_solicitante
 * @property string $cedula_solicitante
 * @property int $sexo_solicitante_id
 * @property int|null $parentezco_id
 * @property string $nombre_beneficiario
 * @property Carbon $fecha_nacimiento_beneficiario
 * @property int $edad
 * @property int $sexo_id
 * @property int $tipos_discapacidad_id
 * @property int $origenes_discapacidad_id
 * @property string|null $numero_certificado
 * @property string $trabaja
 * @property string $estudia
 * @property string $direccion
 * @property string $referido_por
 * @property string $referido_a
 * @property Carbon $fecha_atencion
 * @property string $observaciones
 * @property string $atendido_por
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class PlanillaOac extends Model
{
	protected $table = 'planilla_oacs';

	protected $casts = [
		'sexo_solicitante_id' => 'int',
		'parentezco_id' => 'int',
		'fecha_nacimiento_beneficiario' => 'datetime',
		'edad' => 'int',
		'sexo_id' => 'int',
		'tipos_discapacidad_id' => 'int',
		'origenes_discapacidad_id' => 'int',
		'fecha_atencion' => 'datetime'
	];

	protected $fillable = [
		'nombre_solicitante',
		'cedula_solicitante',
		'sexo_solicitante_id',
		'parentezco_id',
		'nombre_beneficiario',
		'fecha_nacimiento_beneficiario',
		'edad',
		'sexo_id',
		'tipos_discapacidad_id',
		'origenes_discapacidad_id',
		'numero_certificado',
		'trabaja',
		'estudia',
		'direccion',
		'referido_por',
		'referido_a',
		'fecha_atencion',
		'observaciones',
		'atendido_por',
		'created_by',
		'updated_by'
	];
}
