<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class TiposCedula
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * 
 * @property Collection|Empresa[] $empresas
 * @property Collection|Medico[] $medicos
 *
 * @package App\Models
 */
class TiposCedula extends Model
{
	use SoftDeletes;

	protected $table = 'tipos_cedulas';

	protected $dates = ['deleted_at'];

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function empresas()
	{
		return $this->hasMany(Empresa::class, 'tipos_cedula_representante_legal_id');
	}

	public function medicos()
	{
		return $this->hasMany(Medico::class);
	}
}
