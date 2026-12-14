<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadAlergium
 * 
 * @property int $personaid
 * @property int $alergias
 * 
 * @property TipoAlergia $tipo_alergium
 * @property PersonasDiscapacidade $personas_discapacidade
 *
 * @package App\Models
 */
class PersonadiscapacidadAlergia extends Model
{
	protected $table = 'personadiscapacidad_alergia';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'personaid' => 'int',
		'alergias' => 'int'
	];

	public function tipo_alergium()
	{
		return $this->belongsTo(TipoAlergia::class, 'alergias');
	}

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personaid');
	}
}
