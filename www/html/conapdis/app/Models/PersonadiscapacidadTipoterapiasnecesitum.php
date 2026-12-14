<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTipoterapiasnecesitum
 * 
 * @property int $personadiscapacidadId
 * @property int $terapianecesitaId
 * 
 * @property PersonasDiscapacidade $personas_discapacidade
 * @property TiposTerapia $tipos_terapia
 *
 * @package App\Models
 */
class PersonadiscapacidadTipoterapiasnecesitum extends Model
{
	protected $table = 'personadiscapacidad_tipoterapiasnecesita';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'personadiscapacidadId' => 'int',
		'terapianecesitaId' => 'int'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}

	public function tipos_terapia()
	{
		return $this->belongsTo(TiposTerapia::class, 'terapianecesitaId');
	}
}
