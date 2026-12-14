<?php

namespace App\Models;

use \DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoSectorEmpresa extends Model
{
    use HasFactory;

    public $table = 'tipos_sector_empresa';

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
