<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ChildrenBornWithDisabilities extends Model
{
    use SoftDeletes;

    protected $table = 'children_born_with_disabilities';

    protected $fillable = [
        'health_center_name',
        'estado_id',
        'municipio_id',
        'parroquia_id',
        'health_center_address',
        'health_center_phone',
        'health_center_director',
        'tipo_cedula_id',
        'health_center_identity_number',
        'mother_name',
        'mother_identity_type',
        'mother_tipo_cedula_id',
        'mother_has_disability',
        'tipo_discapacidad_general_id',
        'child_name',
        'child_birth_date',
        'sexo_id',
        'child_tipo_discapacidad_general_id',
    ];

    // Relaciones
    public function estado()
    {
        return $this->belongsTo(Estado::class);
    }
    public function municipio()
    {
        return $this->belongsTo(Municipio::class);
    }
    public function parroquia()
    {
        return $this->belongsTo(Parroquia::class);
    }
    public function tipoCedula()
    {
        return $this->belongsTo(TiposCedulas::class, 'tipo_cedula_id');
    }
    public function motherTipoCedula()
    {
        return $this->belongsTo(TiposCedulas::class, 'mother_tipo_cedula_id');
    }
    public function tipoDiscapacidadGeneralMadre()
    {
        return $this->belongsTo(TipoDiscapacidadGeneral::class, 'tipo_discapacidad_general_id');
    }
    public function tipoDiscapacidadGeneralNino()
    {
        return $this->belongsTo(TipoDiscapacidadGeneral::class, 'child_tipo_discapacidad_general_id');
    }
    public function sexo()
    {
        return $this->belongsTo(Sexo::class, 'sexo_id');
    }
}
