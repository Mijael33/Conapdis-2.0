<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTipoprocedenciaagua
 * 
 * @property int $tipoprocedenciaagua_id
 * @property int $personadiscapacidadId
 * 
 * @property PersonasDiscapacidade $personas_discapacidade
 * @property Tipoprocedenciaagua $tipoprocedenciaagua
 *
 * @package App\Models
 */
class PersonadiscapacidadTipoprocedenciaagua extends Model
{
	protected $table = 'personadiscapacidad_tipoprocedenciaagua';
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

	public function tipoprocedenciaagua()
	{
		return $this->belongsTo(Tipoprocedenciaagua::class);
	}
}
