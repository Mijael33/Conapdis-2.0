<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Fuente
 * 
 * @property float $cedula
 * @property float $coicidencia
 * @property string $nombres
 * @property string $apellidos
 * @property float $estado_id
 * @property float $municipio_id
 * @property float $parroquia_id
 * @property float $estado_idCorregido
 * @property float $municipio_idCorregido
 * @property float $parroquia_idCorregido
 *
 * @package App\Models
 */
class Fuente extends Model
{
	protected $table = 'fuente';
	protected $primaryKey = 'cedula';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'cedula' => 'float',
		'coicidencia' => 'float',
		'estado_id' => 'float',
		'municipio_id' => 'float',
		'parroquia_id' => 'float',
		'estado_idCorregido' => 'float',
		'municipio_idCorregido' => 'float',
		'parroquia_idCorregido' => 'float'
	];

	protected $fillable = [
		'coicidencia',
		'nombres',
		'apellidos',
		'estado_id',
		'municipio_id',
		'parroquia_id',
		'estado_idCorregido',
		'municipio_idCorregido',
		'parroquia_idCorregido'
	];
}
