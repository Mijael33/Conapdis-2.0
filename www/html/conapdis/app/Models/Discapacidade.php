<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Discapacidade
 * 
 * @property int $id
 * @property int $personas_discapacidad_id
 * @property int $tipos_discapacidad_id
 * @property int|null $clasificaciones_discapacidad_id
 * @property int|null $condiciones_discapacidad_id
 * @property int|null $origenes_discapacidad_id
 * @property int|null $niveles_dependencia_discapacidad_id
 * @property int|null $actividades_limitadas_discapacidad_id
 * @property string|null $recibe_rehabilitacion
 * @property string|null $recibe_tratamiento
 * @property string|null $centro_rehabilitacion
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * @property int|null $grados_discapacidad_id
 *
 * @package App\Models
 */
class Discapacidade extends Model
{
	protected $table = 'discapacidades';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'tipos_discapacidad_id' => 'int',
		'clasificaciones_discapacidad_id' => 'int',
		'condiciones_discapacidad_id' => 'int',
		'origenes_discapacidad_id' => 'int',
		'niveles_dependencia_discapacidad_id' => 'int',
		'actividades_limitadas_discapacidad_id' => 'int',
		'grados_discapacidad_id' => 'int'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'tipos_discapacidad_id',
		'clasificaciones_discapacidad_id',
		'condiciones_discapacidad_id',
		'origenes_discapacidad_id',
		'niveles_dependencia_discapacidad_id',
		'actividades_limitadas_discapacidad_id',
		'recibe_rehabilitacion',
		'recibe_tratamiento',
		'centro_rehabilitacion',
		'created_by',
		'updated_by',
		'grados_discapacidad_id'
	];
}
