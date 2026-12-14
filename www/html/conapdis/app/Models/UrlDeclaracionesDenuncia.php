<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class UrlDeclaracionesDenuncia
 * 
 * @property int $id
 * @property string $nombre
 * @property int $declaracion_id
 * @property int $personas_discapacidad_id
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 *
 * @package App\Models
 */
class UrlDeclaracionesDenuncia extends Model
{
	protected $table = 'url_declaraciones_denuncias';

	protected $casts = [
		'declaracion_id' => 'int',
		'personas_discapacidad_id' => 'int'
	];

	protected $fillable = [
		'nombre',
		'declaracion_id',
		'personas_discapacidad_id',
		'created_by',
		'updated_by'
	];
}
