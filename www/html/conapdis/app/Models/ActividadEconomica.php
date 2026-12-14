<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class ActividadEconomica extends Model
{
    use HasFactory;

    public $table = 'actividades_economicas';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'nombre',
        'created_by',
        'created_at',
        'updated_by',
        'updated_at',

    ];

}
