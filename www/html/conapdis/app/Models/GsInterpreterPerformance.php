<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GsInterpreterPerformance extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'gs_interpreter_id', 'have_been_certified', 'level_reached', 'organization_awarded_certificate',
        'number_certificate', 'issue_date', 'trades_performed', 'vocational_training',
        'alphabetic_systems', 'no_alphabetic_systems', 'oral_language_systems', 'contexts_played',
        'experience_time', 'how_learn', 'other_language', 'which_language', 'sign_language_other_country',
        'which_language_sign',
    ];

    protected $dates = ['issue_date'];

    public function gsInterpreter()
    {
        return $this->belongsTo(GsInterpreter::class);
    }
}
