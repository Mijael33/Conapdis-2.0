<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GsInterpreter extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'document_type',
        'identity_card',
        'first_name',
        'last_name',
        'sex',
        'image',
        'date_of_birth',
        'homeland_card',
        'email',
        'phone_1',
        'phone_2',
        'phone_3',
        'twitter',
        'instagram',
        'estado_id',
        'municipio_id',
        'parroquia_id',
        'address',
        'geographic_location',
        'type_interprete_id',
        'date_register',
        'have_discapacity',
        'number_certificate',
        'tipo_discapacidad_id',
        'grado_discapacidad_id',
        'technical_help',
        'have_ayuda_tecnica',
        'have_family_discapacity',
        'relationship',
    ];

    protected $dates = ['date_of_birth', 'date_register'];

    public function typeInterpreter()
    {
        return $this->belongsTo(TypeInterpreter::class, 'type_interprete_id');
    }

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

    public function references()
    {
        return $this->hasMany(GsInterpreterReference::class);
    }

    public function educationals()
    {
        return $this->hasMany(GsInterpreterEducational::class);
    }

    public function courses()
    {
        return $this->hasMany(GsInterpreterCourse::class);
    }

    public function performances()
    {
        return $this->hasOne(GsInterpreterPerformance::class);
    }

    public function employment()
    {
        return $this->hasOne(GsInterpreterEmployment::class);
    }

    public function communityParticipations()
    {
        return $this->hasOne(GsCommunityParticipation::class);
    }
    public function discapacidad()
    {
        return $this->belongsTo(\App\Models\TipoDiscapacidad::class, 'tipo_discapacidad_id');
    }
    public function gradodiscapacidad()
    {
        return $this->belongsTo(\App\Models\GradoDiscapacidad::class, 'grado_discapacidad_id');
    }
}
