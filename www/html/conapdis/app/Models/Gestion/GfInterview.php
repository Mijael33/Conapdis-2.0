<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class GfInterview extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_interviews';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gfam_pcd_advice_id',
        'mom_is_caregiver',
        'mom_names',
        'mom_birthdate',
        'mom_identity_card',
        'mom_sexo_id',
        'have_discapacidad_mom',
        'mom_discapacidad_id',
        'mom_discapacidad_especifica_id',
        'mom_grade_discapacidad_id',
        'dad_is_caregiver',
        'dad_names',
        'dad_birthdate',
        'dad_identity_card',
        'dad_sexo_id',
        'have_discapacidad_dad',
        'dad_discapacidad_id',
        'dad_discapacidad_especifica_id',
        'dad_grade_discapacidad_id',
        'caregiver_names',
        'caregiver_birthdate',
        'caregiver_identity_card',
        'caregiver_sexo_id',
        'have_discapacidad_caregiver',
        'caregiver_discapacidad_id',
        'caregiver_discapacidad_especifica_id',
        'caregiver_grade_discapacidad_id',
        'user_id'
    ];

    public function medicals()
    {
        return $this->hasOne(GfMedical::class);
    }

    public function etiologicals()
    {
        return $this->hasMany(GfEtiological::class);
    }
    public function pcdAdvice()
    {
        return $this->belongsTo(GfamPcdAdvices::class, 'gfam_pcd_advice_id');
    }
}
