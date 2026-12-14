<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class DatoslaboralesCertificarTiposcompetencia
 * 
 * @property int $id
 * @property int|null $datos_laborales_id
 * @property int|null $tipos_competencia_id
 * 
 * @property TiposCompetencia|null $tipos_competencia
 * @property DatosLaborale|null $datos_laborale
 *
 * @package App\Models
 */
class DatoslaboralesCertificarTiposcompetencia extends Model
{
	protected $table = 'datoslaborales_certificar_tiposcompetencias';
	public $timestamps = false;

	protected $casts = [
		'datos_laborales_id' => 'int',
		'tipos_competencia_id' => 'int'
	];

	protected $fillable = [
		'datos_laborales_id',
		'tipos_competencia_id'
	];

	public function tipos_competencia()
	{
		return $this->belongsTo(TiposCompetencia::class);
	}

	public function datos_laborale()
	{
		return $this->belongsTo(DatosLaborale::class, 'datos_laborales_id');
	}
}
