<?php

namespace App\Models\Gestion;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class GfSpecialistCasesTemp extends Model
{
    use HasFactory;
 

    public $table = 'gf_specialist_cases_temp';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'gf_result_case_id',
        'is_attention',
        'date',
        'assigned_to_user_id',
        'user_id'
    ];
}
