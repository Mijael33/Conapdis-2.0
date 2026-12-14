<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposTerapia
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * 
 * @property Collection|PersonadiscapacidadTipoterapia[] $personadiscapacidad_tipoterapias
 * @property Collection|PersonadiscapacidadTipoterapiasnecesitum[] $personadiscapacidad_tipoterapiasnecesita
 *
 * @package App\Models
 */
class TiposTerapia extends Model
{
	protected $table = 'tipos_terapias';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personadiscapacidad_tipoterapias()
	{
		return $this->hasMany(PersonadiscapacidadTipoterapia::class, 'terapiaId');
	}

	public function personadiscapacidad_tipoterapiasnecesita()
	{
		return $this->hasMany(PersonadiscapacidadTipoterapiasnecesitum::class, 'terapianecesitaId');
	}
}
