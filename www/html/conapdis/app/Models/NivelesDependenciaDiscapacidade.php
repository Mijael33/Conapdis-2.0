<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class NivelesDependenciaDiscapacidade
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class NivelesDependenciaDiscapacidade extends Model
{
	protected $table = 'niveles_dependencia_discapacidades';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];
}
