<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GsInterpreterReference extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'gs_interpreter_id', 'identity_card', 'full_name', 'contact',
    ];

    public function gsInterpreter()
    {
        return $this->belongsTo(GsInterpreter::class);
    }
}
