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
 * Class TiposRif
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon $created_at
 * @property string $updated_by
 * @property Carbon $updated_at
 * @property Carbon|null $deleted_at
 * 
 * @property Collection|Empresa[] $empresas
 *
 * @package App\Models
 */
class TiposRif extends Model
{
	use SoftDeletes;

	protected $table = 'tipos_rif';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function empresas()
	{
		return $this->hasMany(Empresa::class, 'tipos_cedula_id');
	}
}
