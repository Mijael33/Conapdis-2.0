<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tipoprocedenciaelectricidad
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property Collection|PersonadiscapacidadTipoprocedenciaelectricidad[] $personadiscapacidad_tipoprocedenciaelectricidads
 *
 * @package App\Models
 */
class Tipoprocedenciaelectricidad extends Model
{
	protected $table = 'tipoprocedenciaelectricidad';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personadiscapacidad_tipoprocedenciaelectricidads()
	{
		return $this->hasMany(PersonadiscapacidadTipoprocedenciaelectricidad::class, 'tipoprocedenciaagua_id');
	}
}
