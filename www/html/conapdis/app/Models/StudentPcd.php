<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPcd extends Model
{
    protected $table = 'students_with_disabilities';

    protected $fillable = [
        'school_name',
        'address',
        'dea_code',
        'linked',
        'student_card_number',
        'student_ci',
        'first_name',
        'last_name',
        'tipo_discapacidad_general_id',
        'academic_level',
        'academic_sublevel',
        'estado_id',
        'municipio_id',
        'parroquia_id',
        'busine_id'
    ];

    // Relación con tipo de discapacidad general
    public function tipoDiscapacidadGeneral()
    {
        return $this->belongsTo(TipoDiscapacidadGeneral::class);
    }
}
