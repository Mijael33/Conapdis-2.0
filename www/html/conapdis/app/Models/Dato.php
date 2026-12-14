<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Dato
 * 
 * @property int|null $numero_certificado
 * @property string $cedula
 * @property string $nombres
 * @property string $apellidos
 * @property Carbon $fecha_emision
 * @property string $nombre
 * @property int $id
 *
 * @package App\Models
 */
class Dato extends Model
{
	protected $table = 'datos';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'numero_certificado' => 'int',
		'fecha_emision' => 'datetime',
		'id' => 'int'
	];

	protected $fillable = [
		'numero_certificado',
		'cedula',
		'nombres',
		'apellidos',
		'fecha_emision',
		'nombre',
		'id'
	];
}
