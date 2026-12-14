<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposDiscapacidadEspecifica
 * 
 * @property int $id
 * @property int|null $tipo_discapacidad_general_id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class TiposDiscapacidadEspecifica extends Model
{
	protected $table = 'tipos_discapacidad_especifica';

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
