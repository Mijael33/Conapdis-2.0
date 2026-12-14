<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfamPcdAdvices extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gfam_pcd_advices';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'first_name',
        'last_name',
        'birthdate',
        'age_for_attention',
        'identity_card',
        'sexo_id',
        'marital_status',
        'education_level',
        'name_institution',
        'address_institution',
        'have_a_disability',
        'grado_discapacidad_id',
        'tipo_discapacidad_general_id',
        'tipo_discapacidad_especifica_id',
        'office',
        'addres',
        'estado_id',
        'municipio_id',
        'parroquia_id',
        'geographic_location',
        'phone_number',
        'reason_for_request',
        'status',
        'gfam_attendance_id'

    ];
    public function attendances()
    {
        return $this->belongsTo(\App\Models\Gestion\GfamAttendance::class, 'gfam_attendance_id');
    }

    public function appointments()
    {
        return $this->hasMany(GfamScheduleApoinment::class);
    }

    public function gfResultCases()
    {
        return $this->hasMany(GfResultCases::class);
    }

    public function sexo()
    {
        return $this->belongsTo(\App\Models\Sexo::class, 'sexo_id');
    }

    public function discapacidad()
    {
        return $this->belongsTo(\App\Models\TipoDiscapacidad::class, 'tipo_discapacidad_general_id');
    }

    public function gradodiscapacidad()
    {
        return $this->belongsTo(\App\Models\GradoDiscapacidad::class, 'grado_discapacidad_id');
    }
    public function state()
    {
        return $this->belongsTo(\App\Models\Estado::class, 'estado_id');
    }
    public function municipality()
    {
        return $this->belongsTo(\App\Models\Municipio::class, 'municipio_id');
    }
    public function parishes()
    {
        return $this->belongsTo(\App\Models\Parroquia::class, 'parroquia_id');
    }
    public function interview()
    {
        return $this->hasOne(GfInterview::class, 'gfam_pcd_advice_id');
    }
    public function resultcase()
    {
        return $this->hasOne(GfResultCases::class, 'gfam_pcd_advice_id');
    }
}
