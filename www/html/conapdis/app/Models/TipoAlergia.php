<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TipoAlergia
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
class TipoAlergia extends Model
{
	protected $table = 'tipo_alergia';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personas()
	{
		return $this->belongsToMany(PersonasDiscapacidade::class, 'personadiscapacidad_alergia');
	}
}


