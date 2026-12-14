<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequestResponse extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'gform_request_response';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'request_response',
        'confirmation_date',
        'place',
        'time',
        'observations',
        'attendance_list_printing',
        'participation_certificates',
        'transport',
        'logistic_support',
        'hydration',
        'breakfast',
        'lunch',
        'refreshment',
        'first_and_last_name',
        'identity_card_facilitator',
        'gform_training_request_id',
    ];

    public function trianingrequest()
    {
        return $this->belongsTo(TrainingRequest::class, 'gform_training_request_id');
    }
}
