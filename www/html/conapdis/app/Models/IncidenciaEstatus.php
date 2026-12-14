<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class IncidenciaEstatus extends Model
{
    use HasFactory;

    protected $table = 'incidencia_estatus';

    protected $fillable = [
        'nombre',
        'slug',
        'es_final',
    ];

    protected $casts = [
        'es_final' => 'boolean',
    ];

    public function incidencias()
    {
        return $this->hasMany(Incidencia::class, 'estatus_id');
    }
}
