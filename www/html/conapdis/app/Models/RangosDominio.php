<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class RangosDominio
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * 
 * @property Collection|DatosLaborale[] $datos_laborales
 *
 * @package App\Models
 */
class RangosDominio extends Model
{
	protected $table = 'rangos_dominios';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function datos_laborales()
	{
		return $this->hasMany(DatosLaborale::class, 'dominio_de_powerpoint_id');
	}
}
