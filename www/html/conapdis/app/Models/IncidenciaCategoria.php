<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class IncidenciaCategoria extends Model
{
    use HasFactory;

    protected $table = 'incidencia_categorias';

    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'es_error',
        'prioridad_por_defecto',
    ];

    protected $casts = [
        'es_error' => 'boolean',
        'prioridad_por_defecto' => 'integer',
    ];

    public function incidencias()
    {
        return $this->hasMany(Incidencia::class, 'categoria_id');
    }
}
