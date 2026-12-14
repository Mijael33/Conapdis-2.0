<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrainingRequest extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'gform_training_request';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'empresa_id',
        'date_request',
        'workshop_id',
        'responsible',
        'phone_number',
        'invited_institutions',
        'name_institution',
        'invited_people_number',
        'estado_id',
        'municipio_id',
        'parroquia_id',
        'address',
        'number_of_participants',
        'status',
        'proposed_date',
        'zona',
        'start_time',
        'end_time',
        'benchmark',
        'education_level',
        'available_download',
        'workshop_amount'
    ];

    public function state()
    {
        return $this->belongsTo(State::class, 'estado_id');
    }
    public function municipality()
    {
        return $this->belongsTo(Municipality::class, 'municipio_id');
    }
    public function parishe()
    {
        return $this->belongsTo(Parish::class, 'parroquia_id');
    }
    public function workshop()
    {
        return $this->belongsTo(Workshop::class, 'workshop_id');
    }
    public function requirements()
    {
        return $this->belongsToMany(FormationRequirement::class);
    }
    public function attendances()
    {
        return $this->hasMany(TrainingAttendances::class, 'gform_training_request_id');
    }
    public function busine()
    {
        return $this->belongsTo(Busine::class, 'empresa_id');
    }
}
