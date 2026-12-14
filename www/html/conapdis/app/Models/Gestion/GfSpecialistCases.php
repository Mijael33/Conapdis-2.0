<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GfSpecialistCases extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gf_specialist_cases';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gf_result_case_id',
        'is_attention',
        'date',
        'hour_specialist',
        'assigned_to_user_id',
        'user_id'
    ];
    public function gfResultCase()
    {
        return $this->belongsTo(GfResultCases::class);
    }
    public function gfamPcdAdvice()
    {
        return $this->hasMany(GfamPcdAdvices::class);
    }
    public function assigned_to_user()
    {
        return $this->belongsTo(\App\Models\FosUser::class, 'assigned_to_user_id');
    }
}
