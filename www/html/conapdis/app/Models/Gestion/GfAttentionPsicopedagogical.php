<?php

namespace App\Models\Gestion;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfAttentionPsicopedagogical extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_psychopedagogical_evaluations';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'evaluation_date',
        'educational_level',
        'occupation',
        'is_studying',
        'educational_center',
        'location',
        'psychomotor_area',
        'intellectual_area',
        'academic_area',
        'reading',
        'writing',
        'calculation',
        'language_area',
        'emotional_social_area',
        'observations',
        'conclusions_and_recommendations',
        'gf_action_plan_id'
    ];

    public function actionplan()
    {
        return $this->hasMany(GfActionPlan::class);
    }
}
