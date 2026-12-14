<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tipoprocedenciaagua
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property Collection|PersonadiscapacidadTipoprocedenciaagua[] $personadiscapacidad_tipoprocedenciaaguas
 *
 * @package App\Models
 */
class Tipoprocedenciaagua extends Model
{
	protected $table = 'tipoprocedenciaagua';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personadiscapacidad_tipoprocedenciaaguas()
	{
		return $this->hasMany(PersonadiscapacidadTipoprocedenciaagua::class);
	}
}
