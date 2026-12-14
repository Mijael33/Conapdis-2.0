<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrainingAttendances extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'gform_attendances';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'gform_training_request_id',
        'identity_card',
        'first_name',
        'last_name',
        'sex_id',
        'birthdate',
        'age',
        'tipo_discapacidad_id',
        'grado_discapacidad_id',
        'estado_id',
        'workshop_id',
        'certificate_number',
        'geographic_location'
    ];

    public function sex()
    {
        return $this->belongsTo(Sexo::class, 'sex_id');
    }
    public function tipodiscapacidad()
    {
        return $this->belongsTo(TipoDiscapacidad::class, 'tipo_discapacidad_id');
    }
    public function gradodiscapacidad()
    {
        return $this->belongsTo(GradoDiscapacidad::class, 'grado_discapacidad_id');
    }
    public function trainingrequest()
    {
        return $this->belongsTo(TrainingRequest::class, 'gform_training_request_id');
    }
    public function workshop()
    {
        return $this->belongsTo(Workshop::class, 'workshop_id');
    }
    public function attendancertificate()
    {
        return $this->hasOne(\App\Models\Gestion\AttendancesCertificate::class, 'gform_attendance_id');
    }
    
}
