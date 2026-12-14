<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTipocentrosalud
 * 
 * @property int $tipocentrosaludid
 * @property int $personadiscapacidadId
 * 
 * @property PersonasDiscapacidade $personas_discapacidade
 * @property Tipocentrosalud $tipocentrosalud
 *
 * @package App\Models
 */
class PersonadiscapacidadTipocentrosalud extends Model
{
	protected $table = 'personadiscapacidad_tipocentrosalud';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'tipocentrosaludid' => 'int',
		'personadiscapacidadId' => 'int'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}

	public function tipocentrosalud()
	{
		return $this->belongsTo(Tipocentrosalud::class, 'tipocentrosaludid');
	}
}
