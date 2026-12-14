<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposJornada
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * 
 * @property Collection|Jornada[] $jornadas
 *
 * @package App\Models
 */
class TiposJornada extends Model
{
	protected $table = 'tipos_jornadas';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function jornadas()
	{
		return $this->hasMany(Jornada::class);
	}
}
