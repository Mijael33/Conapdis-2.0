<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdRolesModulo
 * 
 * @property int $mod_id
 * @property int $rol_id
 * 
 * @property AdModulo $ad_modulo
 * @property AdRole $ad_role
 *
 * @package App\Models
 */
class AdRolesModulo extends Model
{
	protected $table = 'ad_roles_modulos';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'mod_id' => 'int',
		'rol_id' => 'int'
	];

	public function ad_modulo()
	{
		return $this->belongsTo(AdModulo::class, 'mod_id');
	}

	public function ad_role()
	{
		return $this->belongsTo(AdRole::class, 'rol_id');
	}
}
