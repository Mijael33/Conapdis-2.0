<?php

namespace App\Models\Gestion;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfAttentionSpeechTherapist extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_speech_therapy_evaluations';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'identification_data',
        'articulation_disorders',
        'articulation_disorders_details',
        'language_development_delay',
        'language_development_delay_details',
        'language_disorders',
        'language_disorders_details',
        'requires_exam',
        'required_exam_details',
        'evaluation_instrument',
        'results',
        'conclusion',
        'gf_action_plan_id'
    ];

    public function actionplan()
    {
        return $this->hasMany(GfActionPlan::class);
    }
}
