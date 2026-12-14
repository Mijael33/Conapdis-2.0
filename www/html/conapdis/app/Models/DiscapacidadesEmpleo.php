<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DiscapacidadesEmpleo
 * 
 * @property int $id
 * @property int $empleo_id
 * @property int $tipos_discapacidad_id
 * @property int $condiciones_discapacidad_id
 * @property int $grados_discapacidad_id
 * @property int $origenes_discapacidad_id
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class DiscapacidadesEmpleo extends Model
{
	protected $table = 'discapacidades_empleos';

	protected $casts = [
		'empleo_id' => 'int',
		'tipos_discapacidad_id' => 'int',
		'condiciones_discapacidad_id' => 'int',
		'grados_discapacidad_id' => 'int',
		'origenes_discapacidad_id' => 'int'
	];

	protected $fillable = [
		'empleo_id',
		'tipos_discapacidad_id',
		'condiciones_discapacidad_id',
		'grados_discapacidad_id',
		'origenes_discapacidad_id',
		'created_by',
		'updated_by'
	];
}
