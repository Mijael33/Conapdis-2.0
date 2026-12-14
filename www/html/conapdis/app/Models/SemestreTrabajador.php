<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class SemestreTrabajador
 * 
 * @property int $id_empresa
 * @property string $semestre
 * @property string $numero_ci
 *
 * @package App\Models
 */
class SemestreTrabajador extends Model
{
	protected $table = 'semestre_trabajador';
	protected $primaryKey = 'id_empresa';
	public $timestamps = false;

	protected $fillable = [
		'semestre',
		'numero_ci'
	];
}
