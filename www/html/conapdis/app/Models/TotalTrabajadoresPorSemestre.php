<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class TotalTrabajadoresPorSemestre
 * 
 * @property int $id_empresa
 * @property string $semestre
 * @property string $nomina_empresa
 *
 * @package App\Models
 */
class TotalTrabajadoresPorSemestre extends Model
{
	protected $table = 'total_trabajadores_por_semestre';
	protected $primaryKey = 'id_empresa';
	public $timestamps = false;

	protected $fillable = [
		'semestre',
		'nomina_empresa'
	];
}
