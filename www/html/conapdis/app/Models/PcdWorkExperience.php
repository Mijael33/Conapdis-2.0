<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PcdWorkExperience extends Model
{
    use SoftDeletes;

    protected $table = 'pcd_work_experiences';

    protected $fillable = [
        'pcd_cv_id',
        'company',
        'position',
        'description',
        'start_date',
        'end_date',
        'current',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'current' => 'boolean',
    ];

    public function cv()
    {
        return $this->belongsTo(PcdCv::class, 'pcd_cv_id');
    }
}
