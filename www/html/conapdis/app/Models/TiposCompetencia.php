<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposCompetencia
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * 
 * @property Collection|DatoslaboralesCertificarTiposcompetencia[] $datoslaborales_certificar_tiposcompetencias
 * @property Collection|DatoslaboralesTiposcompetencia[] $datoslaborales_tiposcompetencias
 *
 * @package App\Models
 */
class TiposCompetencia extends Model
{
	protected $table = 'tipos_competencias';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function datoslaborales_certificar_tiposcompetencias()
	{
		return $this->hasMany(DatoslaboralesCertificarTiposcompetencia::class);
	}

	public function datoslaborales_tiposcompetencias()
	{
		return $this->hasMany(DatoslaboralesTiposcompetencia::class);
	}
}
