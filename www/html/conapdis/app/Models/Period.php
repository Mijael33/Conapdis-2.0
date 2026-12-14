<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Period extends Model
{
    use SoftDeletes;
    use HasFactory;

    public $table = 'periodos';

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $fillable = [
        'nombre',
        'status',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',
        'fecha_inicio',
        'fecha_fin',
    ];
}
