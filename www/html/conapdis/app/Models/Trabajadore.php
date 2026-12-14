<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Trabajadore
 * 
 * @property int $id_empresa
 * @property string $tipo_ci
 * @property string $numero_ci
 * @property string|null $pasaporte
 * @property string $nombres
 * @property string $apellidos
 * @property string $sexo
 * @property string $lugar_nacimiento
 * @property Carbon $fecha_nacimiento
 * @property string $direccion_habitacion
 * @property string $telefono
 * @property string|null $email
 * @property string $numero_hijos
 * @property string $estado_civil
 * @property string $cargo
 * @property Carbon $fecha_ingreso
 * @property string $sueldo
 * @property string $situacion_laboral
 * @property string $grado_instruccion
 * @property string $condicion_discapacidad
 * @property string $utiliza_ayudas_tecnicas
 * @property string|null $ayudas_tecnicas_especifique
 * @property string $origen_discapacidad
 * @property string|null $auditiva
 * @property string|null $visual
 * @property string|null $intelectual
 * @property string|null $fisicomotora
 * @property string|null $baja_talla
 * @property string $recibe_rehabilitacion
 * @property string $recibe_tratamiento
 * @property string|null $centro_rehabilitacion
 * @property string $revisado
 * @property Carbon|null $fecha_revision
 * @property string|null $observaciones
 * @property string|null $revisado_por
 *
 * @package App\Models
 */
class Trabajadore extends Model
{
	protected $table = 'trabajadores';
	protected $primaryKey = 'id_empresa';
	public $timestamps = false;

	protected $casts = [
		'fecha_nacimiento' => 'datetime',
		'fecha_ingreso' => 'datetime',
		'fecha_revision' => 'datetime'
	];

	protected $fillable = [
		'tipo_ci',
		'numero_ci',
		'pasaporte',
		'nombres',
		'apellidos',
		'sexo',
		'lugar_nacimiento',
		'fecha_nacimiento',
		'direccion_habitacion',
		'telefono',
		'email',
		'numero_hijos',
		'estado_civil',
		'cargo',
		'fecha_ingreso',
		'sueldo',
		'situacion_laboral',
		'grado_instruccion',
		'condicion_discapacidad',
		'utiliza_ayudas_tecnicas',
		'ayudas_tecnicas_especifique',
		'origen_discapacidad',
		'auditiva',
		'visual',
		'intelectual',
		'fisicomotora',
		'baja_talla',
		'recibe_rehabilitacion',
		'recibe_tratamiento',
		'centro_rehabilitacion',
		'revisado',
		'fecha_revision',
		'observaciones',
		'revisado_por'
	];
}
