<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ExperienciaLaboral
 * 
 * @property int $id
 * @property int|null $datos_laborales_id
 * @property int|null $experiencia_laboral_id
 * @property int|null $cargo_id
 * @property int|null $motivo_retiro_id
 * @property string|null $tipo_empleo
 * @property string|null $mes_ingreso
 * @property string|null $ano_ingreso
 * @property string|null $mes_egreso
 * @property string|null $ano_egreso
 * @property float|null $salario
 * @property string|null $descripcion
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * @property string|null $cantidadpersonascargo
 * 
 * @property DatosLaborale|null $datos_laborale
 * @property ActividadesEconomica|null $actividades_economica
 * @property Cargo|null $cargo
 * @property MotivoRetiro|null $motivo_retiro
 *
 * @package App\Models
 */
class ExperienciaLaboral extends Model
{
	protected $table = 'experiencia_laboral';

	protected $casts = [
		'datos_laborales_id' => 'int',
		'experiencia_laboral_id' => 'int',
		'cargo_id' => 'int',
		'motivo_retiro_id' => 'int',
		'salario' => 'float'
	];

	protected $fillable = [
		'datos_laborales_id',
		'experiencia_laboral_id',
		'cargo_id',
		'motivo_retiro_id',
		'tipo_empleo',
		'mes_ingreso',
		'ano_ingreso',
		'mes_egreso',
		'ano_egreso',
		'salario',
		'descripcion',
		'created_by',
		'updated_by',
		'cantidadpersonascargo'
	];

	public function datos_laborale()
	{
		return $this->belongsTo(DatosLaborale::class, 'datos_laborales_id');
	}

	public function actividades_economica()
	{
		return $this->belongsTo(ActividadesEconomica::class, 'experiencia_laboral_id');
	}

	public function cargo()
	{
		return $this->belongsTo(Cargo::class);
	}

	public function motivo_retiro()
	{
		return $this->belongsTo(MotivoRetiro::class);
	}
}
