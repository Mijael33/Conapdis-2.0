<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfSocialReport extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_social_reports';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gf_interview_id',
        'gfam_pcd_advice_id',
        'is_required_social_report',
        'dimensions_salud',
        'dimensions_educativa',
        'dimensions_familiar',
        'dimensions_habitacional',
        'dimensions_economica',
        'recommendations',
        'user_id',
        
    ];
}
