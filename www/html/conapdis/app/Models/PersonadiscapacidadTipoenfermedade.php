<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTipoenfermedade
 * 
 * @property int $personadiscapacidadId
 * @property int $enfermedadId
 * 
 * @property PersonasDiscapacidade $personas_discapacidade
 * @property TipoEnfermedade $tipo_enfermedade
 *
 * @package App\Models
 */
class PersonadiscapacidadTipoenfermedade extends Model
{
	protected $table = 'personadiscapacidad_tipoenfermedades';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'personadiscapacidadId' => 'int',
		'enfermedadId' => 'int'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}

	public function tipo_enfermedade()
	{
		return $this->belongsTo(TipoEnfermedade::class, 'enfermedadId');
	}
}
