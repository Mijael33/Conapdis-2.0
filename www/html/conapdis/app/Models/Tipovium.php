<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tipovium
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property Collection|PersonadiscapacidadTipovia[] $personadiscapacidad_tipovias
 *
 * @package App\Models
 */
class Tipovium extends Model
{
	protected $table = 'tipovia';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personadiscapacidad_tipovias()
	{
		return $this->hasMany(PersonadiscapacidadTipovia::class, 'tipoviaid');
	}
}
