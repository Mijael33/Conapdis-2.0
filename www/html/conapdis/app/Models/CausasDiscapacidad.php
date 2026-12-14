<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CausasDiscapacidad
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * 
 * @property Collection|CausasDiscapacidadEspecifica[] $causas_discapacidad_especificas
 *
 * @package App\Models
 */
class CausasDiscapacidad extends Model
{
	protected $table = 'causas_discapacidad';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function causas_discapacidad_especificas()
	{
		return $this->hasMany(CausasDiscapacidadEspecifica::class, 'causa_discapacidad_id');
	}
}
