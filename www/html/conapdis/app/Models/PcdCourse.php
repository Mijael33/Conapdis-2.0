<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PcdCourse extends Model
{
    use SoftDeletes;

    protected $table = 'pcd_courses';

    protected $fillable = [
        'pcd_cv_id',
        'name',
        'institution',
        'duration',
        'has_certificate',
        'certificate_url',
    ];

    protected $casts = [
        'has_certificate' => 'boolean',
    ];

    public function cv()
    {
        return $this->belongsTo(PcdCv::class, 'pcd_cv_id');
    }
}
