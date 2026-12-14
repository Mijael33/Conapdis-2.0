<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GsInterpreterCourse extends Model
{
    use HasFactory, SoftDeletes;

     protected $fillable = [
        'gs_interpreter_id', 'name', 'place','institution','year_course'
    ];

    public function gsInterpreter()
    {
        return $this->belongsTo(GsInterpreter::class);
    }
}
