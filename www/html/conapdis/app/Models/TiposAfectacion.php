<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposAfectacion
 * 
 * @property int $id
 * @property int|null $tipo_discapacidad_general_id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class TiposAfectacion extends Model
{
	protected $table = 'tipos_afectacion';

	protected $casts = [
		'tipo_discapacidad_general_id' => 'int'
	];

	protected $fillable = [
		'tipo_discapacidad_general_id',
		'nombre',
		'created_by',
		'updated_by'
	];
}
