<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class InstitucionesAyudasTecnica
 * 
 * @property int $id
 * @property int $tipos_cedula_id
 * @property string $rif
 * @property string $nombre
 * @property string $telefono
 * @property string $fax
 * @property string $correo_electronico
 * @property int $estado_id
 * @property string $direccion
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 *
 * @package App\Models
 */
class InstitucionesAyudasTecnica extends Model
{
	protected $table = 'instituciones_ayudas_tecnicas';

	protected $casts = [
		'tipos_cedula_id' => 'int',
		'estado_id' => 'int'
	];

	protected $fillable = [
		'tipos_cedula_id',
		'rif',
		'nombre',
		'telefono',
		'fax',
		'correo_electronico',
		'estado_id',
		'direccion',
		'created_by',
		'updated_by'
	];
}
