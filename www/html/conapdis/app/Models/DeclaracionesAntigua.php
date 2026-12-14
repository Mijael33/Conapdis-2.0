<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DeclaracionesAntigua
 * 
 * @property int $id
 * @property int $empresa_id
 * @property string $periodo
 * @property int|null $total_nomina_trabajadores
 * @property int|null $total_nomina_con_discapacidad
 * @property float|null $porcentaje
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * @property string $personas_declaradas
 *
 * @package App\Models
 */
class DeclaracionesAntigua extends Model
{
	protected $table = 'declaraciones_antiguas';

	protected $casts = [
		'empresa_id' => 'int',
		'total_nomina_trabajadores' => 'int',
		'total_nomina_con_discapacidad' => 'int',
		'porcentaje' => 'float'
	];

	protected $fillable = [
		'empresa_id',
		'periodo',
		'total_nomina_trabajadores',
		'total_nomina_con_discapacidad',
		'porcentaje',
		'created_by',
		'updated_by',
		'personas_declaradas'
	];
}
