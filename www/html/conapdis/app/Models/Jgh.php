<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Jgh
 * 
 * @property int $id
 * @property string $cedula
 * @property string|null $nombre
 * @property string|null $sexo
 * @property Carbon|null $fechanac
 * @property int|null $grado_dependencia
 * @property int|null $calificacion_discapacidad
 * @property string|null $causa_origen
 * @property string|null $necesita_acompanante
 * @property string|null $pueblo_indigena
 * @property string|null $caracterizacion
 * @property string|null $clasificacion
 * @property string|null $calificacion
 *
 * @package App\Models
 */
class Jgh extends Model
{
	protected $table = 'jgh';
	public $timestamps = false;

	protected $casts = [
		'fechanac' => 'datetime',
		'grado_dependencia' => 'int',
		'calificacion_discapacidad' => 'int'
	];

	protected $fillable = [
		'cedula',
		'nombre',
		'sexo',
		'fechanac',
		'grado_dependencia',
		'calificacion_discapacidad',
		'causa_origen',
		'necesita_acompanante',
		'pueblo_indigena',
		'caracterizacion',
		'clasificacion',
		'calificacion'
	];
}
