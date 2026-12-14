<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PcdLanguage extends Model
{
    use SoftDeletes;

    protected $table = 'pcd_languages';

    protected $fillable = [
        'pcd_cv_id',
        'name',
        'level',
    ];

    public function cv()
    {
        return $this->belongsTo(PcdCv::class, 'pcd_cv_id');
    }
}
