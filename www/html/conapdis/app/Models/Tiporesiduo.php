<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Tiporesiduo
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property Collection|PersonadiscapacidadTiporesiduo[] $personadiscapacidad_tiporesiduos
 *
 * @package App\Models
 */
class Tiporesiduo extends Model
{
	protected $table = 'tiporesiduos';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personadiscapacidad_tiporesiduos()
	{
		return $this->hasMany(PersonadiscapacidadTiporesiduo::class);
	}
}
