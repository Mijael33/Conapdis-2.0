<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTiporesiduo
 * 
 * @property int $tiporesiduo_id
 * @property int $personadiscapacidadId
 * 
 * @property PersonasDiscapacidade $personas_discapacidade
 * @property Tiporesiduo $tiporesiduo
 *
 * @package App\Models
 */
class PersonadiscapacidadTiporesiduo extends Model
{
	protected $table = 'personadiscapacidad_tiporesiduos';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'tiporesiduo_id' => 'int',
		'personadiscapacidadId' => 'int'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}

	public function tiporesiduo()
	{
		return $this->belongsTo(Tiporesiduo::class);
	}
}
