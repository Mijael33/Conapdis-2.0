<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class HabilidadesYDestreza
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
class HabilidadesYDestreza extends Model
{
	protected $table = 'habilidades_y_destrezas';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];
}
