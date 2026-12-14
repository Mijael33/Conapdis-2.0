<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ComitesComunitario
 * 
 * @property int $id
 * @property string $nombre
 * @property string $nombre_consejo_comunal
 * @property Carbon $fecha_constitucion
 * @property int $estado_id
 * @property int $municipio_id
 * @property int $parroquia_id
 * @property int|null $sector_id
 * @property int $numero_familias
 * @property int $presenta_proyecto
 * @property string|null $nombre_proyecto
 * @property Carbon $fecha_registro
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class ComitesComunitario extends Model
{
	protected $table = 'comites_comunitarios';

	protected $casts = [
		'fecha_constitucion' => 'datetime',
		'estado_id' => 'int',
		'municipio_id' => 'int',
		'parroquia_id' => 'int',
		'sector_id' => 'int',
		'numero_familias' => 'int',
		'presenta_proyecto' => 'int',
		'fecha_registro' => 'datetime'
	];

	protected $fillable = [
		'nombre',
		'nombre_consejo_comunal',
		'fecha_constitucion',
		'estado_id',
		'municipio_id',
		'parroquia_id',
		'sector_id',
		'numero_familias',
		'presenta_proyecto',
		'nombre_proyecto',
		'fecha_registro',
		'created_by',
		'updated_by'
	];
}
