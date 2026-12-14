<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTipobeneficio
 * 
 * @property int $tipobeneficio
 * @property int $personadiscapacidadId
 * 
 * @property PersonasDiscapacidade $personas_discapacidade
 * @property TiposBeneficio $tipos_beneficio
 *
 * @package App\Models
 */
class PersonadiscapacidadTipobeneficio extends Model
{
	protected $table = 'personadiscapacidad_tipobeneficio';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'tipobeneficio' => 'int',
		'personadiscapacidadId' => 'int'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}

	public function tipos_beneficio()
	{
		return $this->belongsTo(TiposBeneficio::class, 'tipobeneficio');
	}
}
