<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Hospitale
 * 
 * @property int $id
 * @property string $nombre
 * @property int|null $estado_id
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 * 
 * @property Estado|null $estado
 * @property Collection|Medico[] $medicos
 *
 * @package App\Models
 */
class Hospitale extends Model
{
	protected $table = 'hospitales';

	protected $casts = [
		'estado_id' => 'int'
	];

	protected $fillable = [
		'nombre',
		'estado_id',
		'created_by',
		'updated_by'
	];

	public function estado()
	{
		return $this->belongsTo(Estado::class);
	}

	public function medicos()
	{
		return $this->hasMany(Medico::class, 'hospital_id');
	}
}
