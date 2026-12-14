<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AdStatus
 * 
 * @property int $id
 * @property string $es_descripcion
 * 
 * @property Collection|AdModulo[] $ad_modulos
 *
 * @package App\Models
 */
class AdStatus extends Model
{
	protected $table = 'ad_status';
	public $timestamps = false;

	protected $fillable = [
		'es_descripcion'
	];

	public function ad_modulos()
	{
		return $this->hasMany(AdModulo::class, 'mod_status');
	}
}
