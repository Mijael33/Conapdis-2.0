<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class GradosInstruccione
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * 
 * @property Collection|DatosLaborale[] $datos_laborales
 * @property Collection|Especialidade[] $especialidades
 *
 * @package App\Models
 */
class GradosInstruccione extends Model
{
	protected $table = 'grados_instrucciones';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function datos_laborales()
	{
		return $this->hasMany(DatosLaborale::class, 'grados_instruccion_id');
	}

	public function especialidades()
	{
		return $this->hasMany(Especialidade::class, 'grados_instruccion_id');
	}
}
