<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EvaluationTraining extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'gform_evaluation_companies';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];


    protected $fillable = [
        'evaluation_date',
        'denomination_of_discussion',
        'discussion_topic',
        'content_development',
        'gform_training_request_id',
        'general_orientations',
        'organization_activity',
        'resource_utilization',
        'precision_in_responses',
        'group_motivation',
        'physical_environment',
        'precision_and_clarity',
        'presentation_objectives',
        'punctuality_and_attendance',
        'uptime_intended',
        'created_at',
        'updated_at',
        'deleted_at',
    ];
}
