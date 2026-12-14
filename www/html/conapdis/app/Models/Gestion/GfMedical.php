<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfMedical extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_medicals';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gf_interview_id',
        'gfam_pcd_advice_id',
        'medical_diagnosis',
        'receive_medical_treatment',
        'medical_treatment',
        'receive_rehabilitation',
        'place_rehabilitation',
        'has_pcd_certificate',
        'certificate_number',
        'grado_discapacidad_id',
        'tipo_discapacidad_general_id',
        'tipo_discapacidad_especifica_id',
        'background_situation',
        'user_id'
    ];
}
