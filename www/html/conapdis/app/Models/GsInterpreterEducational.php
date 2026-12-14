<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GsInterpreterEducational extends Model
{
   use HasFactory, SoftDeletes;

   protected $fillable = [
        'gs_interpreter_id', 
        'level_instruction_id', 
        'degree_obtained', 
        'year_degree',
        'name_institution',
    ];

    public function gsInterpreter()
    {
        return $this->belongsTo(GsInterpreter::class);
    }

    public function levelInstruction()
    {
        return $this->belongsTo(LevelInstruction::class);
    }
}
