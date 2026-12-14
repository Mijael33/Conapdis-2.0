<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfResultCases extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_result_cases';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gf_interview_id',
        'gfam_pcd_advice_id',
        'is_required_team_discussion',
        'motive_interdisciplinario',
        'conclusion',
        'user_id'
    ];
    public function gfamPcdAdvice()
    {
        return $this->belongsTo(GfamPcdAdvices::class, 'gfam_pcd_advice_id');
    }

    public function gfSpecialistCases()
    {
        return $this->hasMany(GfSpecialistCases::class);
    }
}
