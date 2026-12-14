<?php

namespace App\Models\Gestion;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfActionPlan extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_action_plans';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'problem_situation',
        'general_objective',
        'specific_objectives',
        'strategies_actions',
        'actions_to_perform',
        'target_behavior',
        'observations',
        'responsible',
        'user_id',
        'gfam_pcd_advices_id'
    ];

    public function pcd()
    {
        return $this->hasOne(GfamPcdAdvices::class);
    }

    public function pcdAdvices()
    {
        return $this->belongsTo(GfamPcdAdvices::class,'gfam_pcd_advices_id');
    }

    public function psicopedagogical()
    {
        return $this->hasOne(\App\Models\Gestion\GfAttentionPsicopedagogical::class,'gf_action_plan_id');
    }

    public function psicological()
    {
        return $this->hasOne(\App\Models\Gestion\GfAttentionPsicological::class,'gf_action_plan_id');
    }

    public function terapista()
    {
        return $this->hasOne(\App\Models\Gestion\GfAttentionSpeechTherapist::class,'gf_action_plan_id');
    }

    public function ocupacional()
    {
        return $this->hasOne(\App\Models\Gestion\GfAttentionOcupationalTherapist::class,'gf_action_plan_id');
    }

    public function medical()
    {
        return $this->hasOne(\App\Models\Gestion\GfAttentionMedical::class,'gf_action_plan_id');
    }
}
