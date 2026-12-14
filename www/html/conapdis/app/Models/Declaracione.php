<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Declaracione
 * 
 * @property int $id
 * @property int|null $empresa_id
 * @property int|null $periodo
 * @property Carbon $fecha_registro
 * @property int $numero_total_trabajadores
 * @property int $trabajadores_discapacidad
 * @property string $personas_discapacidades
 * @property string|null $observaciones
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Empresa|null $empresa
 *
 * @package App\Models
 */
class Declaracione extends Model
{
	use SoftDeletes;
	protected $table = 'declaraciones';

	protected $casts = [
		'empresa_id' => 'int',
		'periodo' => 'int',
		'fecha_registro' => 'datetime',
		'numero_total_trabajadores' => 'int',
		'trabajadores_discapacidad' => 'int'
	];

	protected $fillable = [
		'empresa_id',
		'periodo',
		'fecha_registro',
		'numero_total_trabajadores',
		'trabajadores_discapacidad',
		'personas_discapacidades',
		'observaciones',
		'created_by',
		'updated_by'
	];

	public function empresa()
	{
		return $this->belongsTo(Empresa::class);
	}

	public function periodo()
	{
		return $this->belongsTo(Periodo::class, 'periodo');
	}
}
