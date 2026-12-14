<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TipoAlergium
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * 
 * @property Collection|PersonadiscapacidadAlergium[] $personadiscapacidad_alergia
 *
 * @package App\Models
 */
class TipoAlergium extends Model
{
	protected $table = 'tipo_alergia';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personadiscapacidad_alergia()
	{
		return $this->hasMany(PersonadiscapacidadAlergia::class, 'alergias');
	}
}
