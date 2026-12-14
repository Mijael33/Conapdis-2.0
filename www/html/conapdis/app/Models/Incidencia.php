<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Incidencia extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'incidencias';

    protected $fillable = [
        'reporter_user_id',
        'reporter_empresa_id',
        'reporter_modulo_id',
        'reporter_gerencia',
        'assigned_user_id',
        'empresa_id',
        'afectado_modulo_id',
        'categoria_id',
        'estatus_id',
        'prioridad',
        'seccion_nombre',
        'url',
        'descripcion',
        'foto_path',
        'foto_original',
        'foto_mime',
        'meta',
        'atendido_at',
        'cerrado_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'atendido_at' => 'datetime',
        'cerrado_at' => 'datetime',
        'prioridad' => 'integer',
        'afectado_modulo_id' => 'integer',
    ];

    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_user_id');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function reporterEmpresa()
    {
        return $this->belongsTo(Busine::class, 'reporter_empresa_id');
    }

    public function empresa()
    {
        return $this->belongsTo(Busine::class, 'empresa_id');
    }

    public function reporterModulo()
    {
        return $this->belongsTo(Modulo::class, 'reporter_modulo_id');
    }

    public function categoria()
    {
        return $this->belongsTo(IncidenciaCategoria::class, 'categoria_id');
    }

    public function estatus()
    {
        return $this->belongsTo(IncidenciaEstatus::class, 'estatus_id');
    }

    public function comentarios()
    {
        return $this->hasMany(IncidenciaComentario::class, 'incidencia_id')->latest();
    }
}
