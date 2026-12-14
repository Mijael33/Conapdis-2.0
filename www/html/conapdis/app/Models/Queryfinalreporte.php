<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Queryfinalreporte
 * 
 * @property string $numero_folio
 * @property string $numero_certificado
 * @property string|null $cedula
 * @property string|null $nombres
 * @property string|null $apellidos
 * @property Carbon|null $fecha_nacimiento
 * @property int|null $sector_id
 * @property string|null $nombre
 * @property string|null $estado
 * @property string|null $municipio
 * @property string|null $parroquia
 * @property string|null $sexo
 *
 * @package App\Models
 */
class Queryfinalreporte extends Model
{
	protected $table = 'queryfinalreporte';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'fecha_nacimiento' => 'datetime',
		'sector_id' => 'int'
	];

	protected $fillable = [
		'cedula',
		'nombres',
		'apellidos',
		'fecha_nacimiento',
		'sector_id',
		'nombre',
		'estado',
		'municipio',
		'parroquia',
		'sexo'
	];
}
