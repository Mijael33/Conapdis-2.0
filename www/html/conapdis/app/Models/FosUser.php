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
 * Class FosUser
 * 
 * @property int $id
 * @property string $username
 * @property string $username_canonical
 * @property string $email
 * @property string $email_canonical
 * @property bool $enabled
 * @property string|null $salt
 * @property string $password
 * @property Carbon|null $last_login
 * @property string|null $confirmation_token
 * @property Carbon|null $password_requested_at
 * @property string|null $first_name
 * @property string|null $last_name
 * @property int|null $id_estado
 * @property string $roles
 * @property int|null $role_id
 * @property int|null $empresa_id
 * @property string|null $cedula
 * @property int|null $country_id
 * @property int|null $municipality_id
 * @property int|null $parishe_id
 * @property int|null $position_id
 * @property string|null $providence_administrative
 * @property Carbon|null $providence_date
 * @property int|null $inspection_unit_id
 * @property string|null $colour
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Empresa|null $empresa
 * @property Collection|GfActionPlan[] $gf_action_plans
 * @property Collection|GfEtiological[] $gf_etiologicals
 * @property Collection|GfInstitution[] $gf_institutions
 * @property Collection|GfInterview[] $gf_interviews
 * @property Collection|GfMedical[] $gf_medicals
 * @property Collection|GfResultCase[] $gf_result_cases
 * @property Collection|GfSocialReportFamilyGroup[] $gf_social_report_family_groups
 * @property Collection|GfSocialReport[] $gf_social_reports
 * @property Collection|GfSocioFamily[] $gf_socio_families
 * @property Collection|GfSocioFamilyGroup[] $gf_socio_family_groups
 * @property Collection|GfSocioeconomic[] $gf_socioeconomics
 * @property Collection|GfSpecialistCase[] $gf_specialist_cases
 * @property Collection|GfSpecialistCasesTemp[] $gf_specialist_cases_temps
 *
 * @package App\Models
 */
class FosUser extends Model
{
	use SoftDeletes;
	protected $table = 'fos_user';

	protected $casts = [
		'enabled' => 'bool',
		'last_login' => 'datetime',
		'password_requested_at' => 'datetime',
		'id_estado' => 'int',
		'role_id' => 'int',
		'empresa_id' => 'int',
		'country_id' => 'int',
		'municipality_id' => 'int',
		'parishe_id' => 'int',
		'position_id' => 'int',
		'providence_date' => 'datetime',
		'inspection_unit_id' => 'int'
	];

	protected $hidden = [
		'password',
		'confirmation_token'
	];

	protected $fillable = [
		'username',
		'username_canonical',
		'email',
		'email_canonical',
		'enabled',
		'salt',
		'password',
		'last_login',
		'confirmation_token',
		'password_requested_at',
		'first_name',
		'last_name',
		'id_estado',
		'roles',
		'role_id',
		'empresa_id',
		'cedula',
		'country_id',
		'municipality_id',
		'parishe_id',
		'position_id',
		'providence_administrative',
		'providence_date',
		'inspection_unit_id',
		'colour'
	];

	public function empresa()
	{
		return $this->belongsTo(Empresa::class);
	}

	public function gf_action_plans()
	{
		return $this->hasMany(GfActionPlan::class, 'user_id');
	}

	public function gf_etiologicals()
	{
		return $this->hasMany(GfEtiological::class, 'user_id');
	}

	public function gf_institutions()
	{
		return $this->hasMany(GfInstitution::class, 'user_id');
	}

	public function gf_interviews()
	{
		return $this->hasMany(GfInterview::class, 'user_id');
	}

	public function gf_medicals()
	{
		return $this->hasMany(GfMedical::class, 'user_id');
	}

	public function gf_result_cases()
	{
		return $this->hasMany(GfResultCase::class, 'user_id');
	}

	public function gf_social_report_family_groups()
	{
		return $this->hasMany(GfSocialReportFamilyGroup::class, 'user_id');
	}

	public function gf_social_reports()
	{
		return $this->hasMany(GfSocialReport::class, 'user_id');
	}

	public function gf_socio_families()
	{
		return $this->hasMany(GfSocioFamily::class, 'user_id');
	}

	public function gf_socio_family_groups()
	{
		return $this->hasMany(GfSocioFamilyGroup::class, 'user_id');
	}

	public function gf_socioeconomics()
	{
		return $this->hasMany(GfSocioeconomic::class, 'user_id');
	}

	public function gf_specialist_cases()
	{
		return $this->hasMany(GfSpecialistCase::class, 'user_id');
	}

	public function gf_specialist_cases_temps()
	{
		return $this->hasMany(GfSpecialistCasesTemp::class, 'user_id');
	}
}
