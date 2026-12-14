<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTipoterapia
 * 
 * @property int $personadiscapacidadId
 * @property int $terapiaId
 * 
 * @property PersonasDiscapacidade $personas_discapacidade
 * @property TiposTerapia $tipos_terapia
 *
 * @package App\Models
 */
class PersonadiscapacidadTipoterapia extends Model
{
	protected $table = 'personadiscapacidad_tipoterapias';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'personadiscapacidadId' => 'int',
		'terapiaId' => 'int'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}

	public function tipos_terapia()
	{
		return $this->belongsTo(TiposTerapia::class, 'terapiaId');
	}
}
