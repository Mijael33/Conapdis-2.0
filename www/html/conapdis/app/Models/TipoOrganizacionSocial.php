<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TipoOrganizacionSocial extends Model
{
    use SoftDeletes;

    protected $table = 'tipos_organizaciones_sociales';

    protected $fillable = [
        'nombre',
    ];

    protected $casts = [
        'id' => 'integer',
        'nombre' => 'string',
    ];

    public function organizaciones()
    {
        return $this->hasMany(Ong::class, 'tipo_organizacion_social_id');
    }
}
