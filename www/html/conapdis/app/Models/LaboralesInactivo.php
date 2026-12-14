<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class LaboralesInactivo
 * 
 * @property int $id
 * @property string $nombre
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 * 
 * @property Collection|DatosLaborale[] $datos_laborales
 *
 * @package App\Models
 */
class LaboralesInactivo extends Model
{
	protected $table = 'laborales_inactivos';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function datos_laborales()
	{
		return $this->hasMany(DatosLaborale::class);
	}
}
