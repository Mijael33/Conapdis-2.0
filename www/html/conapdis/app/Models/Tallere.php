<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tallere
 * 
 * @property int $id
 * @property int $empresa_id
 * @property Carbon $fecha_taller
 * @property string $nombre
 * @property string $observaciones
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class Tallere extends Model
{
	protected $table = 'talleres';

	protected $casts = [
		'empresa_id' => 'int',
		'fecha_taller' => 'datetime'
	];

	protected $fillable = [
		'empresa_id',
		'fecha_taller',
		'nombre',
		'observaciones',
		'created_by',
		'updated_by'
	];
}
