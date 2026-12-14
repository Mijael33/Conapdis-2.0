<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TipoEnfermedade
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * 
 * @property Collection|PersonadiscapacidadTipoenfermedade[] $personadiscapacidad_tipoenfermedades
 *
 * @package App\Models
 */
class TipoEnfermedade extends Model
{
	protected $table = 'tipo_enfermedades';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personadiscapacidad_tipoenfermedades()
	{
		return $this->hasMany(PersonadiscapacidadTipoenfermedade::class, 'enfermedadId');
	}
}
