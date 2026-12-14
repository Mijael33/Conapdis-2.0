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
 * Class GradosDiscapacidade
 * 
 * @property int $id
 * @property string $nombre
 * @property string $created_by
 * @property Carbon|null $created_at
 * @property string $updated_by
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * 
 * @property Collection|GfInterview[] $gf_interviews
 * @property Collection|GfMedical[] $gf_medicals
 * @property Collection|GfamAttendance[] $gfam_attendances
 * @property Collection|GfamPcdAdvice[] $gfam_pcd_advices
 * @property Collection|GformAttendance[] $gform_attendances
 * @property Collection|GsInterpreter[] $gs_interpreters
 *
 * @package App\Models
 */
class GradosDiscapacidade extends Model
{
	use SoftDeletes;
	protected $table = 'grados_discapacidades';

	protected $fillable = [
		'nombre',
		'created_by',
		'updated_by'
	];

	public function gf_interviews()
	{
		return $this->hasMany(GfInterview::class, 'mom_grade_discapacidad_id');
	}

	public function gf_medicals()
	{
		return $this->hasMany(GfMedical::class, 'grado_discapacidad_id');
	}

	public function gfam_attendances()
	{
		return $this->hasMany(GfamAttendance::class, 'grado_discapacidad_id');
	}

	public function gfam_pcd_advices()
	{
		return $this->hasMany(GfamPcdAdvice::class, 'grado_discapacidad_id');
	}

	public function gform_attendances()
	{
		return $this->hasMany(GformAttendance::class, 'grado_discapacidad_id');
	}

	public function gs_interpreters()
	{
		return $this->hasMany(GsInterpreter::class, 'grado_discapacidad_id');
	}
}
