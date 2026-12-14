<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class AdRole
 * 
 * @property int $rol_id
 * @property string $rol_nombre
 * 
 * @property Collection|AdRolesModulo[] $ad_roles_modulos
 * @property Collection|AdRolesUser[] $ad_roles_users
 *
 * @package App\Models
 */
class AdRole extends Model
{
	protected $table = 'ad_roles';
	protected $primaryKey = 'rol_id';
	public $timestamps = false;

	protected $fillable = [
		'rol_nombre'
	];

	public function modules()
	{
		return $this->belongsToMany(AdModulo::class);
	}

	public function ad_roles_modulos()
	{
		return $this->hasMany(AdRolesModulo::class, 'rol_id');
	}

	public function ad_roles_users()
	{
		return $this->hasMany(AdRolesUser::class, 'rol_id');
	}

	public function modulos()
    {
        return $this->belongsToMany(AdModulo::class, 'ad_roles_modulos', 'rol_id', 'mod_id');
    }
}
