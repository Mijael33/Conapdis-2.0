<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposCondicion
 * 
 * @property int $id
 * @property int|null $tipo_afectacion_id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class TiposCondicion extends Model
{
	protected $table = 'tipos_condicion';

	protected $casts = [
		'tipo_afectacion_id' => 'int'
	];

	protected $fillable = [
		'tipo_afectacion_id',
		'nombre',
		'created_by',
		'updated_by'
	];
}
