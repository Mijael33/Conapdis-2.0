<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FormationRequirement extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'gform_formation_requirement';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];


    protected $fillable = [
        'gform_training_request_id',
        'gform_requirement_id',

    ];

    public function trainingRequests()
    {
        return $this->belongsToMany(TrainingRequest::class);
    }
}
