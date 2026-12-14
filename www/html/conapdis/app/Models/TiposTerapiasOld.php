<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposTerapiasOld
 * 
 * @property int $id
 * @property string $nombre
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 *
 * @package App\Models
 */
class TiposTerapiasOld extends Model
{
	protected $table = 'tipos_terapias_old';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];
}
