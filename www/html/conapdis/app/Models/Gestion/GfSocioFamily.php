<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfSocioFamily extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_socio_families';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gf_interview_id',
        'gfam_pcd_advice_id',
        'important_aspects',
        'is_required_intimate_family',
        'motive',
        'visit_date',
        'user_id',
    ];
}
