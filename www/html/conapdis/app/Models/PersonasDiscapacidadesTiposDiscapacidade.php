<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonasDiscapacidadesTiposDiscapacidade
 * 
 * @property int $id
 * @property int|null $personas_discapacidad_id
 * @property int|null $tipos_discapacidad_id
 * @property int|null $condiciones_discapacidad_id
 * @property int|null $origenes_discapacidad_id
 * @property string|null $recibe_rehabilitacion
 * @property string|null $recibe_tratamiento
 * @property string|null $centro_rehabilitacion
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property Carbon|null $updated_at
 * @property int|null $causa_discapacidad_id
 * @property int|null $nivel_dependencia
 * @property int|null $tipos_discapacidad_general_id
 * @property int|null $tipos_discapacidad_especifica_id
 * @property int|null $localizacion_id
 * @property int|null $tipos_afectacion_id
 * @property int|null $grado_discapacidad_id
 * @property int|null $causa_discapacidad_especifica_id
 * @property int|null $nivel_funcionamiento
 *
 * @package App\Models
 */
class PersonasDiscapacidadesTiposDiscapacidade extends Model
{
	protected $table = 'personas_discapacidades_tipos_discapacidades';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'tipos_discapacidad_id' => 'int',
		'condiciones_discapacidad_id' => 'int',
		'origenes_discapacidad_id' => 'int',
		'causa_discapacidad_id' => 'int',
		'nivel_dependencia' => 'int',
		'tipos_discapacidad_general_id' => 'int',
		'tipos_discapacidad_especifica_id' => 'int',
		'localizacion_id' => 'int',
		'tipos_afectacion_id' => 'int',
		'grado_discapacidad_id' => 'int',
		'causa_discapacidad_especifica_id' => 'int',
		'nivel_funcionamiento' => 'int'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'tipos_discapacidad_id',
		'condiciones_discapacidad_id',
		'origenes_discapacidad_id',
		'recibe_rehabilitacion',
		'recibe_tratamiento',
		'centro_rehabilitacion',
		'created_by',
		'updated_by',
		'causa_discapacidad_id',
		'nivel_dependencia',
		'tipos_discapacidad_general_id',
		'tipos_discapacidad_especifica_id',
		'localizacion_id',
		'tipos_afectacion_id',
		'grado_discapacidad_id',
		'causa_discapacidad_especifica_id',
		'nivel_funcionamiento'
	];
}
