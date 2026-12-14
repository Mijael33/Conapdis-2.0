<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTipoayudastecnicasquerequiere
 * 
 * @property int $personadiscapacidadId
 * @property int $tipoayudadIdquerequiere
 * 
 * @property PersonasDiscapacidade $personas_discapacidade
 * @property TiposAyudaTecnica $tipos_ayuda_tecnica
 *
 * @package App\Models
 */
class PersonadiscapacidadTipoayudastecnicasquerequiere extends Model
{
	protected $table = 'personadiscapacidad_tipoayudastecnicasquerequiere';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'personadiscapacidadId' => 'int',
		'tipoayudadIdquerequiere' => 'int'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}

	public function tipos_ayuda_tecnica()
	{
		return $this->belongsTo(TiposAyudaTecnica::class, 'tipoayudadIdquerequiere');
	}
}
