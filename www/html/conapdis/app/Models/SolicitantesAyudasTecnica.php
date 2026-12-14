<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class SolicitantesAyudasTecnica
 * 
 * @property int $id
 * @property int $tipos_cedula_id
 * @property string $cedula
 * @property string $nombres
 * @property string $apellidos
 * @property int $parentezco_id
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 *
 * @package App\Models
 */
class SolicitantesAyudasTecnica extends Model
{
	protected $table = 'solicitantes_ayudas_tecnicas';

	protected $casts = [
		'tipos_cedula_id' => 'int',
		'parentezco_id' => 'int'
	];

	protected $fillable = [
		'tipos_cedula_id',
		'cedula',
		'nombres',
		'apellidos',
		'parentezco_id',
		'created_by',
		'updated_by'
	];
}
