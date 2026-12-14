<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\User;
use App\Models\State;
use App\Models\Parish;
use \DateTimeInterface;
use App\Models\Country;
use App\Models\UserType;
use App\Models\Expedient;
use App\Models\CompanyType;
use App\Models\Municipality;
use App\Models\EconomicActivy;
use App\Models\EconomicSector;
use App\Models\GuideInspection;
use App\Models\OccupationType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Busine extends Model
{
    use SoftDeletes;
    use HasFactory;

    public const TYPE_IDENTITY_CARD_SELECT = [
        '1' => 'V',
        '2' => 'E',
    ];

    public const TYPE_RIF_SELECT = [
        '1' => 'P',
        '2' => 'J',
        '3' => 'G',
        '4' => 'E',
        '5' => 'P',
    ];

    public $table = 'empresas';

    protected $dates = [
        'registration_date',
        'fecha_activacion',
        'fecha_cese',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    
    protected $filterable = [
        'id',
        'nombre',  
        'tipos_cedula_id',  
        'rif',  
        'registro_mercantil_tomo',  
        'registro_mercantil_numero',  						
        'registro_mercantil_folio',  
        'registro_mercantil_ano',  
        'organismo_inscrito_a',  
        'pagina_web',  
        'economic_sectors.nombre',  
        'company_types.nombre',  
        'numero_patronal_ivss',  
        'objeto_empresa',  
        'economic_activity.nombre',  
        'telefono1',  
        'telefono2',  
        'telefono3',  
        'fax',  
        'correo_electronico',  
        'state.nombre',  
        'municipality.nombre',  
        'parishe.nombre',  
        'sector_id', 
        'direccion',  
        'tipos_cedula_representante_legal_id',  
        'cedula_representante_legal',  
        'nombres_representante_legal',  
        'apellidos_representante_legal',  
        'telefono1_representante_legal',  
        'telefono2_representante_legal',  
        'telefono3_representante_legal',  
        'fax_representante_legal',  
        'correo_electronico_representante_legal',  
        'cargo_representante_legal',  
        'nombres_responsable_aplicacion',  
        'apellidos_responsable_aplicacion',  
        'correo_electronico_responsable_aplicacion',  
        'rampas',  
        'accesibilidad',  
        'acceso_directo',  
        'transporte_publico',  
        'transporte_empresa',  
        'viabilidad',  
        'banos_acondicionados',  
        'escaleras',  
        'pasamanos',  
        'pasillos',  
        'ascensores',  
        'puertas_adaptadas',  
        'buena_iluminacion',  
        'senalizaciones_luminosas',  
        'puestos_de_estacionamiento',  
        'senalizacion',  
        'herramientas_tecnologicas', 
        'observaciones',   
        'status_id',  
        'fecha_registro',  
        'fecha_revisado',  
        'revisado_por',  
        'contrasena',  
        'perfil_id',  
        'created_by',  
        'created_at',  
        'updated_by',  
        'updated_at',  
        'username',  
        'deleted_at',
        'expedient_id'
    ];

    protected $orderable = [
        'id',
        'nombre',  
        'tipos_cedula_id',  
        'rif',  
        'registro_mercantil_tomo',  
        'registro_mercantil_numero',  						
        'registro_mercantil_folio',  
        'registro_mercantil_ano',  
        'organismo_inscrito_a',  
        'pagina_web',  
        'economic_sectors.nombre',  
        'company_types.nombre',  
        'numero_patronal_ivss',  
        'objeto_empresa',  
        'economic_activity.nombre',  
        'telefono1',  
        'telefono2',  
        'telefono3',  
        'fax',  
        'correo_electronico',  
        'state.nombre',  
        'municipality.nombre',  
        'parishe.nombre',  
        'sector_id', 
        'direccion',  
        'tipos_cedula_representante_legal_id',  
        'cedula_representante_legal',  
        'nombres_representante_legal',  
        'apellidos_representante_legal',  
        'telefono1_representante_legal',  
        'telefono2_representante_legal',  
        'telefono3_representante_legal',  
        'fax_representante_legal',  
        'correo_electronico_representante_legal',  
        'cargo_representante_legal',  
        'nombres_responsable_aplicacion',  
        'apellidos_responsable_aplicacion',  
        'correo_electronico_responsable_aplicacion',  
        'rampas',  
        'accesibilidad',  
        'acceso_directo',  
        'transporte_publico',  
        'transporte_empresa',  
        'viabilidad',  
        'banos_acondicionados',  
        'escaleras',  
        'pasamanos',  
        'pasillos',  
        'ascensores',  
        'puertas_adaptadas',  
        'buena_iluminacion',  
        'senalizaciones_luminosas',  
        'puestos_de_estacionamiento',  
        'senalizacion',  
        'herramientas_tecnologicas', 
        'observaciones',   
        'status_id',  
        'fecha_registro',  
        'fecha_revisado',  
        'revisado_por',  
        'contrasena',  
        'perfil_id',  
        'created_by',  
        'created_at',  
        'updated_by',  
        'updated_at',  
        'username',  
        'deleted_at',
        'expedient_id'
    ];

    protected $fillable = [
        'id',
        'nombre',  
        'tipos_cedula_id',  
        'rif',  
        'registro_mercantil_tomo',  
        'registro_mercantil_numero',  						
        'registro_mercantil_folio',  
        'registro_mercantil_ano',  
        'organismo_inscrito_a',  
        'pagina_web',  
        'sectores_empresa_id',  
        'tipos_empresa_id',  
        'numero_patronal_ivss',  
        'objeto_empresa',  
        'actividades_economica_id',  
        'telefono1',  
        'telefono2',  
        'telefono3',  
        'fax',  
        'correo_electronico',  
        'estado_id',  
        'municipio_id',  
        'parroquia_id',  
        'sector_id', 
        'direccion',  
        'tipos_cedula_representante_legal_id',  
        'cedula_representante_legal',  
        'nombres_representante_legal',  
        'apellidos_representante_legal',  
        'telefono1_representante_legal',  
        'telefono2_representante_legal',  
        'telefono3_representante_legal',  
        'fax_representante_legal',  
        'correo_electronico_representante_legal',  
        'cargo_representante_legal',  
        'nombres_responsable_aplicacion',  
        'apellidos_responsable_aplicacion',  
        'correo_electronico_responsable_aplicacion',  
        'rampas',  
        'accesibilidad',  
        'acceso_directo',  
        'transporte_publico',  
        'transporte_empresa',  
        'viabilidad',  
        'banos_acondicionados',  
        'escaleras',  
        'pasamanos',  
        'pasillos',  
        'ascensores',  
        'puertas_adaptadas',  
        'buena_iluminacion',  
        'senalizaciones_luminosas',  
        'puestos_de_estacionamiento',  
        'senalizacion',  
        'herramientas_tecnologicas', 
        'observaciones',   
        'status_id',  
        'fecha_registro',  
        'fecha_revisado',  
        'revisado_por',  
        'contrasena',  
        'perfil_id',  
        'created_by',  
        'created_at',  
        'updated_by',  
        'updated_at',  
        'username',  
        'deleted_at',
        'expedient_id',
        'hospital_center',
        'human_help',
        'maintenance_and_repair',
        'ortesis_protesis',
        'ortesis_laboratories',
        'has_workers_interpretes',
        'have_certificate',
        'is_educational_center',
        'has_delivered_homes',
        'is_temporal_closure', // Nuevo campo agregado
        'cesante',
        'fecha_activacion',
        'fecha_cese',

    ];

    public static function boot()
    {
        parent::boot();
        Busine::observe(new \App\Observers\BusineActionObserver());
    }

    public function getRegistrationDateAttribute($value)
    {
        return $value ? Carbon::parse($value)->format(config('panel.date_format')) : null;
    }

    /* public function setRegistrationDateAttribute($value)
    {
        $this->attributes['registration_date'] = $value ? Carbon::createFromFormat(config('panel.date_format'), $value)->format('Y-m-d') : null;
    } */

    public function user_type()
    {
        return $this->belongsTo(UserType::class, 'user_type_id');
    }

    public function company_types()
    {
        return $this->belongsTo(CompanyType::class, 'tipos_empresa_id');
    }

    public function economic_activity()
    {
        return $this->belongsTo(EconomicActivy::class, 'actividades_economica_id');
    }

    public function economic_sectors()
    {
        return $this->belongsTo(EconomicSector::class, 'sectores_empresa_id');
    }

    public function state()
    {
        return $this->belongsTo(State::class, 'estado_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'pais_id');
    }

    public function municipality()
    {
        return $this->belongsTo(Municipality::class, 'municipio_id');
    }

    public function parishe()
    {
        return $this->belongsTo(Parish::class, 'parroquia_id');
    }

    public function position()
    {
        return $this->belongsTo(Position::class, 'cargo_representante_legal');
    }


    protected function serializeDate(DateTimeInterface $date)
    {
        return $date->format('Y-m-d H:i:s');
    }

    public function user()
    {
        return $this->belongsToMany(User::class);
    }

    public function expedient()
    {
        return $this->belongsTo(Expedient::class, 'expedient_id');
    }

    /* public function busineStatus()
    {
        return $this->belongsToMany(BusineStatus::class, 'busine_status_processes', 'busine_id', 'busine_status_id')->withPivot('start_date', 'end_date');
    } */

    public function actOf()
    {
        return $this->hasOne(ActOfCompliance::class, 'busine_id', 'id');
    }
    
    public function ballot()
    {
        return $this->hasOne(OrderingBallot::class, 'busine_id', 'id');
    }

    public function guideInspection()
    {
        return $this->hasOne(GuideInspection::class, 'busine_id', 'id');
    }

    public function document_bussines()
    {
        return $this->hasMany(DocumentBussine::class, 'bussine_id', 'id');
    }

 /*    public function occupation_types()
    {
        return $this->belongsTo(OccupationType::class, 'tipos_empresa_id');
    } */

    public function consultancyCases()
    {
        return $this->hasMany(\App\Models\ConsultancyCase::class, 'busine_id');
    }
    public function students()
    {
        return $this->hasMany(StudentPcd::class, 'busine_id');
    }
    public function providences()
    {
        return $this->hasMany(AdministrativeProvidence::class, 'busine_id');
    }
}
