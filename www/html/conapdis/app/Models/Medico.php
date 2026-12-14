<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Medico
 * 
 * @property int $id
 * @property int|null $tipos_cedula_id
 * @property string $cedula
 * @property string $nombres
 * @property string $apellidos
 * @property string $numero_registro_medico
 * @property int|null $nacionalidad_id
 * @property int|null $especialidades_medica_id
 * @property int|null $hospital_id
 * @property int|null $estado_id
 * @property string $estatus
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property string|null $updated_at
 * 
 * @property TiposCedula|null $tipos_cedula
 * @property Hospitale|null $hospitale
 * @property Estado|null $estado
 * @property Nacionalidade|null $nacionalidade
 * @property EspecialidadesMedica|null $especialidades_medica
 *
 * @package App\Models
 */
class Medico extends Model
{
	protected $table = 'medicos';

	protected $casts = [
		'tipos_cedula_id' => 'int',
		'nacionalidad_id' => 'int',
		'especialidades_medica_id' => 'int',
		'hospital_id' => 'int',
		'estado_id' => 'int'
	];

	protected $fillable = [
		'tipos_cedula_id',
		'cedula',
		'nombres',
		'apellidos',
		'numero_registro_medico',
		'nacionalidad_id',
		'especialidades_medica_id',
		'hospital_id',
		'estado_id',
		'estatus',
		'created_by',
		'updated_by'
	];

	public function tipos_cedula()
	{
		return $this->belongsTo(TiposCedula::class);
	}

	public function hospitale()
	{
		return $this->belongsTo(Hospitale::class, 'hospital_id');
	}

	public function estado()
	{
		return $this->belongsTo(Estado::class);
	}

	public function nacionalidade()
	{
		return $this->belongsTo(Nacionalidade::class, 'nacionalidad_id');
	}

	public function especialidades_medica()
	{
		return $this->belongsTo(EspecialidadesMedica::class);
	}
}
