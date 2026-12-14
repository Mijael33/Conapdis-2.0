<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DatosEmpresa
 * 
 * @property int $id_empresa
 * @property Carbon $fecha_creacion_registro
 * @property string $sector_empresa
 * @property string $tipo_empresa
 * @property string|null $otro_tipo_empresa
 * @property string $numero_patronal_ivss
 * @property string $objeto_empresa
 * @property string $actividad_economica
 * @property string|null $codigo_actividad_economica
 * @property string $telf_empresa
 * @property string|null $fax_empresa
 * @property string $email_empresa
 * @property string $id_estado
 * @property string $id_municipio
 * @property string $id_parroquia
 * @property string $direccion
 * @property string $nombres_representante
 * @property string $apellidos_representante
 * @property string $tipo_ci
 * @property string $numero_ci
 * @property string $telf_representante
 * @property string|null $fax_representante
 * @property string $email_representante
 * @property string $cargo_representante
 * @property string|null $observaciones
 * @property Carbon|null $fecha_revision
 * @property string|null $revisado_por
 *
 * @package App\Models
 */
class DatosEmpresa extends Model
{
	protected $table = 'datos_empresa';
	protected $primaryKey = 'id_empresa';
	public $timestamps = false;

	protected $casts = [
		'fecha_creacion_registro' => 'datetime',
		'fecha_revision' => 'datetime'
	];

	protected $fillable = [
		'fecha_creacion_registro',
		'sector_empresa',
		'tipo_empresa',
		'otro_tipo_empresa',
		'numero_patronal_ivss',
		'objeto_empresa',
		'actividad_economica',
		'codigo_actividad_economica',
		'telf_empresa',
		'fax_empresa',
		'email_empresa',
		'id_estado',
		'id_municipio',
		'id_parroquia',
		'direccion',
		'nombres_representante',
		'apellidos_representante',
		'tipo_ci',
		'numero_ci',
		'telf_representante',
		'fax_representante',
		'email_representante',
		'cargo_representante',
		'observaciones',
		'fecha_revision',
		'revisado_por'
	];
}
