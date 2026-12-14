<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Nacionalidade
 * 
 * @property int $id
 * @property string $nombre
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 * 
 * @property Collection|Medico[] $medicos
 *
 * @package App\Models
 */
class Nacionalidade extends Model
{
	protected $table = 'nacionalidades';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function medicos()
	{
		return $this->hasMany(Medico::class, 'nacionalidad_id');
	}
}
