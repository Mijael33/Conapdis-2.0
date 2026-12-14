<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PcdSkill extends Model
{
    use SoftDeletes;

    protected $table = 'pcd_skills';

    protected $fillable = [
        'pcd_cv_id',
        'name',
        'proficiency',
    ];

    public function cv()
    {
        return $this->belongsTo(PcdCv::class, 'pcd_cv_id');
    }
}
