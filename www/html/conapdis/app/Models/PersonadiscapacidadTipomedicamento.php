<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTipomedicamento
 * 
 * @property int $personadiscapacidadId
 * @property int $medicamentoId
 * 
 * @property TipoMedicamento $tipo_medicamento
 * @property PersonasDiscapacidade $personas_discapacidade
 *
 * @package App\Models
 */
class PersonadiscapacidadTipomedicamento extends Model
{
	protected $table = 'personadiscapacidad_tipomedicamentos';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'personadiscapacidadId' => 'int',
		'medicamentoId' => 'int'
	];

	public function tipo_medicamento()
	{
		return $this->belongsTo(TipoMedicamento::class, 'medicamentoId');
	}

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}
}
