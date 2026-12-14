<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class MotivoRetiro
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property Collection|ExperienciaLaboral[] $experiencia_laborals
 *
 * @package App\Models
 */
class MotivoRetiro extends Model
{
	protected $table = 'motivo_retiro';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function experiencia_laborals()
	{
		return $this->hasMany(ExperienciaLaboral::class);
	}
}
