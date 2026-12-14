<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GsInterpreterEmployment extends Model
{
    use HasFactory, SoftDeletes;

    public $table = 'gs_interpreter_employments';

    protected $fillable = [
        'gs_interpreter_id', 'status', 'work_situation', 'institution', 'is_working_interpreter',
        'institution_work', 'contexts_performed', 'canal_tv', 'position_held', 'time_service',
        'has_functions_interpreter',
    ];

    public function gsInterpreter()
    {
        return $this->belongsTo(GsInterpreter::class);
    }
}
