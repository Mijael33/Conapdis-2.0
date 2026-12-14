<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfamInterviewSpecialist extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gfam_interview_specialists';

    protected $fillable = [
        'interview_id',
        'gfam_pcd_advice_id',
        'social_work',
        'psychopedagogy',
        'regular_teacher',
        'speech_therapist',
        'occupational_therapist',
        'psychology',
        'medical',
        'other',
        'especifique',
        'conclusion',
        'recommendations',
        'user_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
