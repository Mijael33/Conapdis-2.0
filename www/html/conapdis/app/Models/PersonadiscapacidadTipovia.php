<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTipovia
 * 
 * @property int $tipoviaid
 * @property int $personadiscapacidadId
 * 
 * @property Tipovium $tipovium
 * @property PersonasDiscapacidade $personas_discapacidade
 *
 * @package App\Models
 */
class PersonadiscapacidadTipovia extends Model
{
	protected $table = 'personadiscapacidad_tipovias';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'tipoviaid' => 'int',
		'personadiscapacidadId' => 'int'
	];

	public function tipovium()
	{
		return $this->belongsTo(Tipovium::class, 'tipoviaid');
	}

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}
}
