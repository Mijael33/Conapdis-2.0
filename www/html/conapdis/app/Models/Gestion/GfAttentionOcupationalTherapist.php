<?php

namespace App\Models\Gestion;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfAttentionOcupationalTherapist extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_occupational_therapies';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'evaluation_date',
        'ci_number',
        'activities_of_daily_living',
        'instrumental_activities_of_daily_living',
        'rest_and_sleep',
        'education',
        'work',
        'play',
        'leisure',
        'social_participation',
        'motor_skills',
        'sensory_perceptual_skills',
        'emotional_regulation',
        'cognitive_skills',
        'communicative_and_social_skills',
        'interests',
        'general_observations',
        'conclusions_and_recommendations',
        'gf_action_plan_id'
    ];

    public function actionplan()
    {
        return $this->hasMany(GfActionPlan::class);
    }
}
