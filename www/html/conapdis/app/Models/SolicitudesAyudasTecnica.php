<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SolicitudesAyudasTecnica
 * 
 * @property int $id
 * @property int $solicitante_id
 * @property int $beneficiario_id
 * @property int $status_ayuda_tecnica_id
 * @property Carbon $fecha_solicitud
 * @property int|null $tipos_registro_id
 * @property string|null $observaciones
 * @property int $tipos_solicitud_ayuda_tecnica_id
 * @property Carbon|null $fecha_constancia_requisitos
 * @property int $tipos_ayuda_tecnica_id
 * @property string|null $carta_aval
 * @property string|null $otros_requisitos
 * @property Carbon|null $fecha_devolucion
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class SolicitudesAyudasTecnica extends Model
{
	protected $table = 'solicitudes_ayudas_tecnicas';

	protected $casts = [
		'solicitante_id' => 'int',
		'beneficiario_id' => 'int',
		'status_ayuda_tecnica_id' => 'int',
		'fecha_solicitud' => 'datetime',
		'tipos_registro_id' => 'int',
		'tipos_solicitud_ayuda_tecnica_id' => 'int',
		'fecha_constancia_requisitos' => 'datetime',
		'tipos_ayuda_tecnica_id' => 'int',
		'fecha_devolucion' => 'datetime'
	];

	protected $fillable = [
		'solicitante_id',
		'beneficiario_id',
		'status_ayuda_tecnica_id',
		'fecha_solicitud',
		'tipos_registro_id',
		'observaciones',
		'tipos_solicitud_ayuda_tecnica_id',
		'fecha_constancia_requisitos',
		'tipos_ayuda_tecnica_id',
		'carta_aval',
		'otros_requisitos',
		'fecha_devolucion',
		'created_by',
		'updated_by'
	];
}
