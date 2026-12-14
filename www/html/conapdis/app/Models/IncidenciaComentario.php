<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class IncidenciaComentario extends Model
{
    use HasFactory;

    protected $table = 'incidencia_comentarios';

    protected $fillable = [
        'incidencia_id',
        'user_id',
        'mensaje',
        'es_interno',
    ];

    protected $casts = [
        'es_interno' => 'boolean',
    ];

    public function incidencia()
    {
        return $this->belongsTo(Incidencia::class, 'incidencia_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
