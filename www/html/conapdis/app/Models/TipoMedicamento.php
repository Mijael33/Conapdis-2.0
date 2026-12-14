<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TipoMedicamento
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * 
 * @property Collection|PersonadiscapacidadTipomedicamento[] $personadiscapacidad_tipomedicamentos
 *
 * @package App\Models
 */
class TipoMedicamento extends Model
{
	protected $table = 'tipo_medicamentos';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function personadiscapacidad_tipomedicamentos()
	{
		return $this->hasMany(PersonadiscapacidadTipomedicamento::class, 'medicamentoId');
	}
}
