<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfEtiological extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_etiologicals';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gf_interview_id',
        'gfam_pcd_advice_id',
        'review_reporrts',
        'date',
        'specialist',
        'institution',
        'place',
        'conclusion',
        'recommendations',
        'user_id'
    ];
}
