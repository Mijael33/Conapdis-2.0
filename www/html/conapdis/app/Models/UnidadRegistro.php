<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnidadRegistro extends Model
{
    use HasFactory;

    protected $table = 'unidad_registros';

    protected $fillable = [
        'nombre',
        'estado_id',
        'municipio_id',
        'parroquia_id',
    ];
}


