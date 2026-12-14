<?php

namespace App\Models\Gestion;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfAttentionMedical extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_medical_attentions';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'file_number',
        'referred_by',
        'has_diagnosis',
        'diagnosis',
        'reason_for_consultation',
        'medical_treatment',
        'gf_action_plan_id'
    ];

    public function actionplan()
    {
        return $this->hasMany(GfActionPlan::class);
    }
}
