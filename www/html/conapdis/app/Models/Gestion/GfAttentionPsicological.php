<?php

namespace App\Models\Gestion;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfAttentionPsicological extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_psychological_evaluations';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'evaluation_date',
        'ci_number',
        'performed_by',
        'is_pregnant',
        'gestation_weeks',
        'situation_description',
        'number_of_births',
        'has_disability',
        'behavioral_history',
        'physical_health',
        'psychomotor_development',
        'sphincter_control',
        'self_care_behavior',
        'sleep',
        'nutrition',
        'sexual_area',
        'family_area',
        'school_area',
        'recreational_area',
        'social_area',
        'emotional_behavior',
        'skills_and_abilities',
        'observations_and_recommendations',
        'gf_action_plan_id'
    ];

    public function actionplan()
    {
        return $this->hasMany(GfActionPlan::class);
    }
}
