<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Noticia
 * 
 * @property int $id
 * @property string $nombre
 * @property string $contenido
 * @property int $perfil_id
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 *
 * @package App\Models
 */
class Noticia extends Model
{
	protected $table = 'noticias';

	protected $casts = [
		'perfil_id' => 'int'
	];

	protected $fillable = [
		'nombre',
		'contenido',
		'perfil_id',
		'created_by',
		'updated_by'
	];
}
