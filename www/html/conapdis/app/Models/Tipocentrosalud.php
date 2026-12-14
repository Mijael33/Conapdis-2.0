<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tipocentrosalud
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property Collection|PersonadiscapacidadTipocentrosalud[] $personadiscapacidad_tipocentrosaluds
 *
 * @package App\Models
 */
class Tipocentrosalud extends Model
{
	protected $table = 'tipocentrosalud';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personadiscapacidad_tipocentrosaluds()
	{
		return $this->hasMany(PersonadiscapacidadTipocentrosalud::class, 'tipocentrosaludid');
	}
}
