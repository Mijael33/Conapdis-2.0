<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Vocero
 * 
 * @property int $id
 * @property int $personas_discapacidad_id
 * @property int $comite_id
 * @property int $tipos_vocero_id
 * @property string $nombre_representante
 * @property string $apellido_representante
 * @property string $cedula_representante
 * @property int $estatus_id
 * @property Carbon $fecha_registro
 * @property Carbon $fecha_revisado
 * @property string $correo_representante
 * @property string $parentesco
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class Vocero extends Model
{
	protected $table = 'voceros';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'comite_id' => 'int',
		'tipos_vocero_id' => 'int',
		'estatus_id' => 'int',
		'fecha_registro' => 'datetime',
		'fecha_revisado' => 'datetime'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'comite_id',
		'tipos_vocero_id',
		'nombre_representante',
		'apellido_representante',
		'cedula_representante',
		'estatus_id',
		'fecha_registro',
		'fecha_revisado',
		'correo_representante',
		'parentesco',
		'created_by',
		'updated_by'
	];
}
