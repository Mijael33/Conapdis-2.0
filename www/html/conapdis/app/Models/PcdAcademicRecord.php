<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PcdAcademicRecord extends Model
{
    use SoftDeletes;

    protected $table = 'pcd_academic_records';

    protected $fillable = [
        'pcd_cv_id',
        'level',
        'institution',
        'degree_title',
        'start_date',
        'end_date',
        'in_progress',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'in_progress' => 'boolean',
    ];

    public function cv()
    {
        return $this->belongsTo(PcdCv::class, 'pcd_cv_id');
    }
}
