<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposVocero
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
class TiposVocero extends Model
{
	protected $table = 'tipos_voceros';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];
}
