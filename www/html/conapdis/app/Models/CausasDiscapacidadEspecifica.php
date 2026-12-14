<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class CausasDiscapacidadEspecifica
 * 
 * @property int $id
 * @property int|null $causa_discapacidad_id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * 
 * @property CausasDiscapacidad|null $causas_discapacidad
 *
 * @package App\Models
 */
class CausasDiscapacidadEspecifica extends Model
{
	protected $table = 'causas_discapacidad_especifica';

	protected $casts = [
		'causa_discapacidad_id' => 'int'
	];

	protected $fillable = [
		'causa_discapacidad_id',
		'nombre',
		'created_by',
		'updated_by'
	];

	public function causas_discapacidad()
	{
		return $this->belongsTo(CausasDiscapacidad::class, 'causa_discapacidad_id');
	}
}
