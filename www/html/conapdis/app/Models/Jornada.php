<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Jornada
 * 
 * @property int $id
 * @property int|null $tipos_jornada_id
 * @property string $nombre
 * @property Carbon $fecha_inicio
 * @property Carbon $fecha_fin
 * @property int|null $estado_id
 * @property int|null $municipio_id
 * @property int|null $parroquia_id
 * @property int|null $sector_id
 * @property string|null $av_calle
 * @property string|null $sitio
 * @property string|null $descripcion
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * 
 * @property Municipio|null $municipio
 * @property TiposJornada|null $tipos_jornada
 * @property Parroquia|null $parroquia
 * @property Estado|null $estado
 * @property Sectore|null $sectore
 *
 * @package App\Models
 */
class Jornada extends Model
{
	protected $table = 'jornadas';

	protected $casts = [
		'tipos_jornada_id' => 'int',
		'fecha_inicio' => 'datetime',
		'fecha_fin' => 'datetime',
		'estado_id' => 'int',
		'municipio_id' => 'int',
		'parroquia_id' => 'int',
		'sector_id' => 'int'
	];

	protected $fillable = [
		'tipos_jornada_id',
		'nombre',
		'fecha_inicio',
		'fecha_fin',
		'estado_id',
		'municipio_id',
		'parroquia_id',
		'sector_id',
		'av_calle',
		'sitio',
		'descripcion',
		'created_by',
		'updated_by'
	];

	public function municipio()
	{
		return $this->belongsTo(Municipio::class);
	}

	public function tipos_jornada()
	{
		return $this->belongsTo(TiposJornada::class);
	}

	public function parroquia()
	{
		return $this->belongsTo(Parroquia::class);
	}

	public function estado()
	{
		return $this->belongsTo(Estado::class);
	}

	public function sectore()
	{
		return $this->belongsTo(Sectore::class, 'sector_id');
	}
}
