<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Workshop extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'gform_workshops';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'description',
        'format',
        'format_reverse',
        'status',
        'amount_by_participant',
        'facilitator_signature',
        'coordination_workshop_id',
        'coordination_module_id'
    ];

    public function trainingRequests()
    {
        return $this->hasMany(TrainingRequest::class, 'id');
    }
    public function coordinationModule()
    {
        return $this->belongsTo(CoordinationModule::class, 'coordination_module_id');
    }

    public function coordinationWorkshop()
    {
        return $this->belongsTo(CoordinationWorkshop::class, 'coordination_workshop_id');
    }

}
