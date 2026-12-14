<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposAyudaTecnica
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property Collection|PersonadiscapacidadTipoayudastecnica[] $personadiscapacidad_tipoayudastecnicas
 * @property Collection|PersonadiscapacidadTipoayudastecnicasquerequiere[] $personadiscapacidad_tipoayudastecnicasquerequieres
 *
 * @package App\Models
 */
class TiposAyudaTecnica extends Model
{
	protected $table = 'tipos_ayuda_tecnicas';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by',
		'deleted_at',
	];

	public function personadiscapacidad_tipoayudastecnicas()
	{
		return $this->hasMany(PersonadiscapacidadTipoayudastecnica::class, 'tipoayudadId');
	}

	public function personadiscapacidad_tipoayudastecnicasquerequieres()
	{
		return $this->hasMany(PersonadiscapacidadTipoayudastecnicasquerequiere::class, 'tipoayudadIdquerequiere');
	}
}
