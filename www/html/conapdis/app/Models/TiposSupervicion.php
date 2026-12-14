<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TiposSupervicion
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
class TiposSupervicion extends Model
{
	protected $table = 'tipos_supervicion';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];
}
