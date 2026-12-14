<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DeclaracionesDetalle
 * 
 * @property int $id
 * @property int|null $declaracion_id
 * @property int|null $personas_discapacidad_id
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class DeclaracionesDetalle extends Model
{
	protected $table = 'declaraciones_detalles';

	protected $casts = [
		'declaracion_id' => 'int',
		'personas_discapacidad_id' => 'int'
	];

	protected $fillable = [
		'declaracion_id',
		'personas_discapacidad_id',
		'created_by',
		'updated_by'
	];
}
