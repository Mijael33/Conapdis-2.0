<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Usuario
 * 
 * @property int $id
 * @property int $tipos_usuario_id
 * @property int $cargo_id
 * @property int $perfil_id
 * @property string $nombre
 * @property string $nombre_completo
 * @property string $apellido_completo
 * @property int $pertenece_a
 * @property string $contrasena
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * @property int $tipos_cedula_id
 * @property string $cedula
 *
 * @package App\Models
 */
class Usuario extends Model
{
	protected $table = 'usuarios';

	protected $casts = [
		'tipos_usuario_id' => 'int',
		'cargo_id' => 'int',
		'perfil_id' => 'int',
		'pertenece_a' => 'int',
		'tipos_cedula_id' => 'int'
	];

	protected $fillable = [
		'tipos_usuario_id',
		'cargo_id',
		'perfil_id',
		'nombre',
		'nombre_completo',
		'apellido_completo',
		'pertenece_a',
		'contrasena',
		'created_by',
		'updated_by',
		'tipos_cedula_id',
		'cedula'
	];
}
