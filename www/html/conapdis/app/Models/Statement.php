<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Statement extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'declaraciones';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $fillable = [
        'empresa_id',
        'periodo',
        'fecha_registro',
        'numero_total_trabajadores',
        'trabajadores_discapacidad',
        'personas_discapacidades',
        'observaciones',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
    ];
}
