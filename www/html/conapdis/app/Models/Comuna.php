<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Comuna
 * 
 * @property int $id
 * @property string $nombre
 * @property string|null $codigo
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 *
 * @package App\Models
 */
class Comuna extends Model
{
	protected $table = 'comunas';

	protected $fillable = [
		'nombre',
		'codigo',
		'created_by',
		'updated_by'
	];
}
