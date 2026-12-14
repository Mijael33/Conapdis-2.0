<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ClasificacionesDiscapacidade
 * 
 * @property int $id
 * @property int $tipos_discapacidad_id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class ClasificacionesDiscapacidade extends Model
{
	protected $table = 'clasificaciones_discapacidades';

	protected $casts = [
		'tipos_discapacidad_id' => 'int'
	];

	protected $fillable = [
		'tipos_discapacidad_id',
		'nombre',
		'created_by',
		'updated_by'
	];
}
