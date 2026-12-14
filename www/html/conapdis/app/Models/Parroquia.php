<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parroquia extends Model
{
    use HasFactory;

    public $table = 'parroquias';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'nombre',
        'estado_id',
        'municipio_id',
        'created_by',
        'created_at',
        'updatedted_by',
        'updated_at',

    ];

}
