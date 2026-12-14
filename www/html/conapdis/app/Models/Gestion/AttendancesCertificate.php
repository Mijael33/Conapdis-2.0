<?php

namespace App\Models\Gestion;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendancesCertificate extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'gform_attendance_certificate';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'gform_attendance_id',
        'correlative',
        'certificate_number'
    ];

    public function trainingattendances()
    {
        return $this->belongsTo(TrainingAttendances::class, 'gform_attendance_id');
    }
}
