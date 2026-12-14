<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class AdModulo
 * 
 * @property int $mod_id
 * @property int|null $mod_status
 * @property int|null $padre_id
 * @property string $mod_nombre
 * @property string $mod_descripcion
 * @property Carbon $mod_fecha_crea
 * @property Carbon $mod_fecha_mod
 * @property string $mod_user
 * @property string|null $mod_dir
 * @property string|null $mod_imagen
 * 
 * @property AdModulo|null $ad_modulo
 * @property AdStatus|null $ad_status
 * @property Collection|AdModulo[] $ad_modulos
 * @property Collection|AdRolesModulo[] $ad_roles_modulos
 *
 * @package App\Models
 */
class AdModulo extends Model
{
	use SoftDeletes;
	
	protected $table = 'ad_modulos';
	protected $primaryKey = 'mod_id';
	public $timestamps = false;

	protected $casts = [
		'mod_status' => 'int',
		'padre_id' => 'int',
		'mod_fecha_crea' => 'datetime',
		'mod_fecha_mod' => 'datetime'
	];

	/* protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ]; */

	protected $fillable = [
		'mod_status',
		'padre_id',
		'mod_nombre',
		'mod_descripcion',
		'mod_fecha_crea',
		'mod_fecha_mod',
		'mod_user',
		'mod_dir',
		'mod_imagen',
		/* 'created_at',
        'updated_at',
        'deleted_at', */
	];

	/* protected $with = ['roles']; */

	public function ad_modulo()
	{
		return $this->belongsTo(AdModulo::class, 'padre_id');
	}

	public function ad_status()
	{
		return $this->belongsTo(AdStatus::class, 'mod_status');
	}

	public function ad_modulos()
	{
		return $this->hasMany(AdModulo::class, 'padre_id');
	}

	public function ad_roles_modulos()
	{
		return $this->hasMany(AdRolesModulo::class, 'mod_id');
	}

	/* public function roles()
    {
        return $this->belongsToMany(AdRole::class, 'ad_roles_modulos','mod_id', 'rol_id');
    } */

	public function roles()
	{
		return $this->belongsToMany(AdRole::class, 'ad_roles_modulos', 'mod_id', 'rol_id');
	}
}
