<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Especialidade
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * @property int|null $grados_instruccion_id
 * 
 * @property GradosInstruccione|null $grados_instruccione
 * @property Collection|DatosLaborale[] $datos_laborales
 *
 * @package App\Models
 */
class Especialidade extends Model
{
	protected $table = 'especialidades';

	protected $casts = [
		'grados_instruccion_id' => 'int'
	];

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by',
		'grados_instruccion_id'
	];

	public function grados_instruccione()
	{
		return $this->belongsTo(GradosInstruccione::class, 'grados_instruccion_id');
	}

	public function datos_laborales()
	{
		return $this->hasMany(DatosLaborale::class, 'area_o_mencion_id');
	}
}
