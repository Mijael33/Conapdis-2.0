<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Fundacione
 * 
 * @property int $id
 * @property string $nombre
 * @property Carbon $fecha_constitucion
 * @property int $tipos_cedula_id
 * @property string $rif
 * @property int $estado_id
 * @property int $municipio_id
 * @property int $parroquia_id
 * @property int $sector_id
 * @property string $direccion
 * @property int $status_id
 * @property Carbon $fecha_registro
 * @property Carbon|null $fecha_revisado
 * @property string $correo_electronico
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 *
 * @package App\Models
 */
class Fundacione extends Model
{
	protected $table = 'fundaciones';

	protected $casts = [
		'fecha_constitucion' => 'datetime',
		'tipos_cedula_id' => 'int',
		'estado_id' => 'int',
		'municipio_id' => 'int',
		'parroquia_id' => 'int',
		'sector_id' => 'int',
		'status_id' => 'int',
		'fecha_registro' => 'datetime',
		'fecha_revisado' => 'datetime'
	];

	protected $fillable = [
		'nombre',
		'fecha_constitucion',
		'tipos_cedula_id',
		'rif',
		'estado_id',
		'municipio_id',
		'parroquia_id',
		'sector_id',
		'direccion',
		'status_id',
		'fecha_registro',
		'fecha_revisado',
		'correo_electronico',
		'created_by',
		'updated_by'
	];
}
