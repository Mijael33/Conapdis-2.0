<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Empleo
 * 
 * @property int $id
 * @property string $nombres
 * @property string $apellidos
 * @property int $sexo_id
 * @property int $especialidad_id
 * @property Carbon $fecha_nacimiento
 * @property int $estado_id
 * @property string $url_curriculo
 * @property string|null $observaciones
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class Empleo extends Model
{
	protected $table = 'empleos';

	protected $casts = [
		'sexo_id' => 'int',
		'especialidad_id' => 'int',
		'fecha_nacimiento' => 'datetime',
		'estado_id' => 'int'
	];

	protected $fillable = [
		'nombres',
		'apellidos',
		'sexo_id',
		'especialidad_id',
		'fecha_nacimiento',
		'estado_id',
		'url_curriculo',
		'observaciones',
		'created_by',
		'updated_by'
	];
}
