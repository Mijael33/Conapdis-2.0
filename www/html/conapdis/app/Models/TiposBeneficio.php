<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposBeneficio
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property Collection|PersonadiscapacidadTipobeneficio[] $personadiscapacidad_tipobeneficios
 *
 * @package App\Models
 */
class TiposBeneficio extends Model
{
	protected $table = 'tipos_beneficio';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personadiscapacidad_tipobeneficios()
	{
		return $this->hasMany(PersonadiscapacidadTipobeneficio::class, 'tipobeneficio');
	}
}
