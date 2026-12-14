<?php

namespace App\Models\Gestion;

use App\Models\Estado;
use App\Models\Gender;
use App\Models\Parish;
use \DateTimeInterface;
use App\Models\Municipality;
use App\Models\TipoDiscapacidad;
use App\Models\GradoDiscapacidad;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GfamAttendance extends Model
{
    use HasFactory;
    use SoftDeletes;

    public $table = 'gfam_attendances';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'first_name',
        'last_name',
        'birthdate',
        'age_for_attention',
        'identity_card',
        'have_a_disability',
        'relatioship',
        'addres',
        'geographic_location',
        'date_of_request',
        'phone_number',
        'email',
        'referred_by',
        'is_family',
        'require_interpreter',
        'tipo_interprete_id',
        'sexo_id',
        'grado_discapacidad_id',
        'tipo_discapacidad_general_id',
        'tipo_discapacidad_especifica_id',
        'estado_id',
        'municipio_id',
        'parroquia_id',
        'status',

    ];

    public function pcd()
    {
        return $this->hasOne(GfamPcdAdvices::class);
    }
    
    public function sexo()
    {
        return $this->belongsTo(Gender::class);
    }

    public function gradoDiscapacidad()
    {
        return $this->belongsTo(GradoDiscapacidad::class);
    }

    public function tipoDiscapacidadGeneral()
    {
        return $this->belongsTo(TipoDiscapacidad::class);
    }

    public function estado()
    {
        return $this->belongsTo(Estado::class);
    }

    public function municipio()
    {
        return $this->belongsTo(Municipality::class);
    }

    public function parroquia()
    {
        return $this->belongsTo(Parish::class);

    }
}
