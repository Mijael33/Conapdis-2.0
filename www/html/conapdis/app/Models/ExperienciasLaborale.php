<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ExperienciasLaborale
 * 
 * @property int $id
 * @property int $personas_discapacidad_id
 * @property string $nombre
 * @property string $tipo_empleo
 * @property int $actividades_economica_id
 * @property string $mes_ingreso
 * @property string $ano_ingreso
 * @property string $mes_egreso
 * @property string $ano_egreso
 * @property string $cargo
 * @property int $salario
 * @property string $descripcion
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class ExperienciasLaborale extends Model
{
	protected $table = 'experiencias_laborales';

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'actividades_economica_id' => 'int',
		'salario' => 'int'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'nombre',
		'tipo_empleo',
		'actividades_economica_id',
		'mes_ingreso',
		'ano_ingreso',
		'mes_egreso',
		'ano_egreso',
		'cargo',
		'salario',
		'descripcion',
		'created_by',
		'updated_by'
	];
}
