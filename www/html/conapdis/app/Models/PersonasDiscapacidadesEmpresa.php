<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonasDiscapacidadesEmpresa
 * 
 * @property int $id
 * @property int|null $personas_discapacidad_id
 * @property int|null $empresa_id
 * @property Carbon $trabaja_desde
 * @property Carbon|null $trabajo_hasta
 * @property string $trabaja_actualmente
 * @property string|null $sueldo
 * @property string|null $situacion_laboral
 * @property string|null $observaciones
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 * @property int|null $cargo_personadiscapacidad
 * @property string|null $motivo
 *
 * @package App\Models
 */
class PersonasDiscapacidadesEmpresa extends Model
{
	protected $table = 'personas_discapacidades_empresas';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'empresa_id' => 'int',
		'trabaja_desde' => 'datetime',
		'trabajo_hasta' => 'datetime',
		'cargo_personadiscapacidad' => 'int'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'empresa_id',
		'trabaja_desde',
		'trabajo_hasta',
		'trabaja_actualmente',
		'sueldo',
		'situacion_laboral',
		'observaciones',
		'created_by',
		'updated_by',
		'cargo_personadiscapacidad',
		'motivo'
	];
}
