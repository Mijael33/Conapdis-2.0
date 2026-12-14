<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonadiscapacidadTiposervicio
 * 
 * @property int $tiposervicio_id
 * @property int $personadiscapacidadId
 * 
 * @property PersonasDiscapacidade $personas_discapacidade
 * @property Tiposervicio $tiposervicio
 *
 * @package App\Models
 */
class PersonadiscapacidadTiposervicio extends Model
{
	protected $table = 'personadiscapacidad_tiposervicio';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'tiposervicio_id' => 'int',
		'personadiscapacidadId' => 'int'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personadiscapacidadId');
	}

	public function tiposervicio()
	{
		return $this->belongsTo(Tiposervicio::class);
	}
}
