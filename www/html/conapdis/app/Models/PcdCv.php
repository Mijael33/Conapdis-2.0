<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PcdCv extends Model
{
    use SoftDeletes;

    protected $table = 'pcd_cvs';

    protected $fillable = [
        'personas_discapacidad_id',
        'headline',
        'about',
        'skills_summary',
        'photo_path',
        'attached_pdf_path',
    ];

    public function persona()
    {
        return $this->belongsTo(PersonasDiscapacidade::class, 'personas_discapacidad_id');
    }

    public function academicRecords()
    {
        return $this->hasMany(PcdAcademicRecord::class, 'pcd_cv_id');
    }

    public function workExperiences()
    {
        return $this->hasMany(PcdWorkExperience::class, 'pcd_cv_id');
    }

    public function courses()
    {
        return $this->hasMany(PcdCourse::class, 'pcd_cv_id');
    }

    public function references()
    {
        return $this->hasMany(PcdReference::class, 'pcd_cv_id');
    }

    public function skills()
    {
        return $this->hasMany(PcdSkill::class, 'pcd_cv_id');
    }

    public function languages()
    {
        return $this->hasMany(PcdLanguage::class, 'pcd_cv_id');
    }

    public function academic()
    {
        return $this->hasMany(PcdAcademicRecord::class, 'pcd_cv_id');
    }

    public function experiences()
    {
        return $this->hasMany(PcdWorkExperience::class, 'pcd_cv_id');
    }
}
