<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tiposervicio
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property Collection|PersonadiscapacidadTiposervicio[] $personadiscapacidad_tiposervicios
 *
 * @package App\Models
 */
class Tiposervicio extends Model
{
	protected $table = 'tiposervicio';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personadiscapacidad_tiposervicios()
	{
		return $this->hasMany(PersonadiscapacidadTiposervicio::class);
	}
}
