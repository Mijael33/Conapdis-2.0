<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTipoprocedenciaelectricidad
 * 
 * @property int $tipoprocedenciaagua_id
 * @property int $personadiscapacidadId
 * 
 * @property PersonasDiscapacidade $personas_discapacidade
 * @property Tipoprocedenciaelectricidad $tipoprocedenciaelectricidad
 *
 * @package App\Models
 */
class PersonadiscapacidadTipoprocedenciaelectricidad extends Model
{
	protected $table = 'personadiscapacidad_tipoprocedenciaelectricidad';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'tipoprocedenciaagua_id' => 'int',
		'personadiscapacidadId' => 'int'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}

	public function tipoprocedenciaelectricidad()
	{
		return $this->belongsTo(Tipoprocedenciaelectricidad::class, 'tipoprocedenciaagua_id');
	}
}
