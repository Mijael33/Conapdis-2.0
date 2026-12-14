<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Extravio
 * 
 * @property int $id
 * @property int $personas_certificada_id
 * @property string $nombre
 * @property Carbon $fecha_extravio
 * @property string $observaciones
 * @property int $exposicion_motivos
 * @property int $copia_cedula
 * @property int $copia_carnet
 * @property int $denuncia
 * @property int $otro_documento
 * @property int|null $ya_renovado
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class Extravio extends Model
{
	protected $table = 'extravios';

	protected $casts = [
		'personas_certificada_id' => 'int',
		'fecha_extravio' => 'datetime',
		'exposicion_motivos' => 'int',
		'copia_cedula' => 'int',
		'copia_carnet' => 'int',
		'denuncia' => 'int',
		'otro_documento' => 'int',
		'ya_renovado' => 'int'
	];

	protected $fillable = [
		'personas_certificada_id',
		'nombre',
		'fecha_extravio',
		'observaciones',
		'exposicion_motivos',
		'copia_cedula',
		'copia_carnet',
		'denuncia',
		'otro_documento',
		'ya_renovado',
		'created_by',
		'updated_by'
	];
}
