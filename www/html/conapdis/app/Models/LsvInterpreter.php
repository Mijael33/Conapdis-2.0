<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LsvInterpreter extends Model
{
    use SoftDeletes;

    protected $table = 'lsv_interpreter';

    protected $fillable = [
        'full_name',
        'identity_card',
        'interpreter_type',
        'has_disability',
        'tipo_discapacidad_general_id',
        'accrediting_institute',
        'busine_id',
    ];
}
