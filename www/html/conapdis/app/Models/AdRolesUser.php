<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class AdRolesUser
 * 
 * @property int $id
 * @property int $rol_id
 * 
 * @property AdRole $ad_role
 * @property FosUser3 $fos_user3
 *
 * @package App\Models
 */
class AdRolesUser extends Model
{
	protected $table = 'ad_roles_user';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'id' => 'int',
		'rol_id' => 'int'
	];

	public function ad_role()
	{
		return $this->belongsTo(AdRole::class, 'rol_id');
	}

	public function fos_user3()
	{
		return $this->belongsTo(FosUser3::class, 'id');
	}
}
