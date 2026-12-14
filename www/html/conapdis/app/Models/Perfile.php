<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Perfile
 * 
 * @property int $id
 * @property string $nombre
 * @property string $permisos
 * @property string|null $descripcion
 * @property string $inicio
 * @property Carbon|null $created_at
 * @property string|null $created_by
 * @property Carbon|null $updated_at
 * @property string|null $updated_by
 *
 * @package App\Models
 */
class Perfile extends Model
{
	protected $table = 'perfiles';

	protected $fillable = [
		'nombre',
		'permisos',
		'descripcion',
		'inicio',
		'created_by',
		'updated_by'
	];
}
