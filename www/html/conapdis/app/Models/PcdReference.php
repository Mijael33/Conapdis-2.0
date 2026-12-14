<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PcdReference extends Model
{
    use SoftDeletes;

    protected $table = 'pcd_references';

    protected $fillable = [
        'pcd_cv_id',
        'name',
        'phone',
        'relationship',
        'email',
    ];

    public function cv()
    {
        return $this->belongsTo(PcdCv::class, 'pcd_cv_id');
    }
}
