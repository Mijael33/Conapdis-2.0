<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTipoayudastecnica
 * 
 * @property int $personadiscapacidadId
 * @property int $tipoayudadId
 * 
 * @property PersonasDiscapacidade $personas_discapacidade
 * @property TiposAyudaTecnica $tipos_ayuda_tecnica
 *
 * @package App\Models
 */
class PersonadiscapacidadTipoayudastecnica extends Model
{
	protected $table = 'personadiscapacidad_tipoayudastecnicas';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'personadiscapacidadId' => 'int',
		'tipoayudadId' => 'int'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}

	public function tipos_ayuda_tecnica()
	{
		return $this->belongsTo(TiposAyudaTecnica::class, 'tipoayudadId');
	}
}
