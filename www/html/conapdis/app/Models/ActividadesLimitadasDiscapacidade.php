<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Class ActividadesLimitadasDiscapacidade
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property Collection|PersonasActividadLimitada[] $personas_actividad_limitadas
 *
 * @package App\Models
 */
class ActividadesLimitadasDiscapacidade extends Model
{
	use HasFactory;
	
	protected $table = 'actividades_limitadas_discapacidades';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personas_actividad_limitadas()
	{
		return $this->hasMany(PersonasActividadLimitada::class, 'actividad_limitada_id');
	}
}
