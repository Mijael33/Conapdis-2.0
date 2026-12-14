<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfSocioEconomic extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_socioeconomics';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gf_interview_id',
        'gfam_pcd_advice_id',
        'is_required_socioeconomic_report',
        'evaluation_date',
        'reason_referral',
        'socio_family_area',
        'socio_medical_area',
        'socio_economic_area',
        'socio_physical_environmental',
        'socio_recreation_leisure_area',
        'total_income',
        'total_expense',
        'conclusion',
        'recommendations',
        'user_id'
    ];
}
