<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposIntervencion
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 *
 * @package App\Models
 */
class TiposIntervencion extends Model
{
	protected $table = 'tipos_intervencion';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];
}
