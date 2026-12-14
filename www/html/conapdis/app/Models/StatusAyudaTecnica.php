<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class StatusAyudaTecnica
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
class StatusAyudaTecnica extends Model
{
	protected $table = 'status_ayuda_tecnicas';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];
}
