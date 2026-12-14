<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class PersonasActividadLimitada
 * 
 * @property int $id
 * @property int|null $personas_discapacidad_id
 * @property int|null $actividad_limitada_id
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property PersonasDiscapacidade|null $personas_discapacidade
 * @property ActividadesLimitadasDiscapacidade|null $actividades_limitadas_discapacidade
 *
 * @package App\Models
 */
class PersonasActividadLimitada extends Model
{
	protected $table = 'personas_actividad_limitadas';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'actividad_limitada_id' => 'int'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'actividad_limitada_id',
		'created_by',
		'updated_by'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personas_discapacidad_id');
	}

	public function actividades_limitadas_discapacidade()
	{
		return $this->belongsTo(ActividadesLimitadasDiscapacidade::class, 'actividad_limitada_id');
	}
}
