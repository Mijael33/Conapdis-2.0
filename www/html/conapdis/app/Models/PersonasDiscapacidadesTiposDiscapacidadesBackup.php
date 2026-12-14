<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonasDiscapacidadesTiposDiscapacidadesBackup
 * 
 * @property int $id
 * @property int $personas_discapacidad_id
 * @property int $tipos_discapacidad_id
 * @property int $condiciones_discapacidad_id
 * @property int $origenes_discapacidad_id
 * @property string $recibe_rehabilitacion
 * @property string $recibe_tratamiento
 * @property string $centro_rehabilitacion
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class PersonasDiscapacidadesTiposDiscapacidadesBackup extends Model
{
	protected $table = 'personas_discapacidades_tipos_discapacidades_backup';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'tipos_discapacidad_id' => 'int',
		'condiciones_discapacidad_id' => 'int',
		'origenes_discapacidad_id' => 'int'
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
		'updated_by'
	];
}
