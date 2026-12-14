<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Cita
 * 
 * @property int $id
 * @property int $personas_discapacidad_id
 * @property string $nombre
 * @property Carbon $fecha
 * @property string|null $asistio
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class Cita extends Model
{
	protected $table = 'citas';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'fecha' => 'datetime'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'ofert_id',
		'busine_id',
		'contacto',
		'citado',
		'hora',
		'telefono',
		'modalidad',
		'nombre',
		'fecha',
		'asistio',
		'created_by',
		'updated_by'
	];
}
