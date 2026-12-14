<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class PersonasDiscapacidade
 * 
 * @property int $id
 * @property string $tipo_registro
 * @property int|null $tipos_cedula_id
 * @property string $cedula
 * @property string $nombres
 * @property string $apellidos
 * @property int|null $genero_id
 * @property int|null $sexo_id
 * @property string|null $lugar_nacimiento
 * @property int|null $estado_nacimiento_id
 * @property int|null $municipio_nacimiento_id
 * @property int|null $parroquia_nacimiento_id
 * @property int|null $sector_nacimiento_id
 * @property Carbon|null $fecha_nacimiento
 * @property int|null $estado_id
 * @property int|null $municipio_id
 * @property int|null $parroquia_id
 * @property int|null $sector_id
 * @property string|null $av_o_calle
 * @property string|null $edif_o_casa
 * @property int|null $tiene_accesibilidad
 * @property string|null $telefono1
 * @property string|null $telefono2
 * @property string|null $telefono3
 * @property string|null $correo_electronico
 * @property int|null $numero_hijos
 * @property string|null $tiene_hijos
 * @property int|null $estados_civil_id
 * @property Carbon|null $fecha_registro
 * @property string|null $observaciones
 * @property string|null $usuario_creacion
 * @property int|null $status_id
 * @property string|null $contrasena
 * @property int|null $perfil_id
 * @property string|null $created_by
 * @property Carbon|null $created_at
 * @property string|null $updated_by
 * @property Carbon|null $updated_at
 * @property string|null $cedula_representante
 * @property string|null $nombres_representante
 * @property string|null $apellidos_representante
 * @property string|null $partida_nacimiento_representado
 * @property string|null $folio_partida_nacimiento_representado
 * @property int|null $posee_vehiculo
 * @property int|null $vehiculo_automovil
 * @property int|null $vehiculo_moto
 * @property int|null $vehiculo_pesado
 * @property int|null $vehiculo_autobus
 * @property int|null $pertenece_etnia
 * @property string|null $iccd
 * @property int|null $es_migrante
 * @property int|null $estado_migracion_id
 * @property Carbon|null $fecha_migracion
 * @property int|null $causas_migracion_id
 * @property int|null $utiliza_ayuda_tecnica
 * @property int|null $presenta_enfermedad
 * @property int|null $esta_medicado
 * @property int|null $asiste_terapia
 * @property int|null $necesita_terapia
 * @property string|null $donde_terapia
 * @property int|null $terapia_1_2_dias
 * @property int|null $terapia_mas_2_dias
 * @property int|null $existe_consejo_comunal
 * @property int|null $consejos_comunal_existe_id
 * @property int|null $participa_consejo_comunal
 * @property int|null $consejos_comunal_participa_id
 * @property int|null $participa_comite_comunitario
 * @property int|null $existe_comuna
 * @property int|null $comuna_existe_id
 * @property int|null $participa_comuna
 * @property int|null $comuna_participa_id
 * @property int|null $integrante_proceso_socio_productivo
 * @property string|null $cual_proceso_socio_productivo_integrante
 * @property int|null $gustaria_proceso_socio_productivo
 * @property string|null $cual_proceso_socio_productivo_gustaria
 * @property int|null $mision_robinson
 * @property int|null $mision_ribas
 * @property int|null $mision_sucre
 * @property int|null $mision_vuelvan_caras
 * @property int|null $mision_negra_hipolita
 * @property int|null $mision_madres_del_barrio
 * @property int|null $mision_guaicaipuro
 * @property int|null $mision_jose_gregorio_hernandez
 * @property string|null $mision_otro
 * @property int|null $beneficiario_mision
 * @property string|null $cual_mision
 * @property int|null $inscrito_seguro_social
 * @property int|null $pensionado_seguro_social
 * @property string|null $cual_pensionado_seguro_social
 * @property int|null $numero_cotizaciones_seguro_social
 * @property int|null $posee_pension_otra_institucion
 * @property string|null $pension_otra_institucion
 * @property int|null $fallecido
 * @property Carbon|null $fecha_fallecido
 * @property int|null $aprendizaje
 * @property int|null $rutina_diaria
 * @property int|null $comunicacion_verbal
 * @property int|null $movilidad
 * @property int|null $auto_cuidado
 * @property int|null $vida_domestica
 * @property int|null $relaciones_interpersonales
 * @property int|null $educacion
 * @property int|null $trabajo
 * @property int|null $vida_ciudadana
 * @property int|null $pertenece_nuevo_urbanismo
 * @property string|null $cual_urbanismo
 * @property int|null $pertenece_refugio
 * @property string|null $cual_refugio
 * @property int|null $grado_aprendizaje_id
 * @property int|null $grado_rutina_diaria_id
 * @property int|null $grado_comunicacion_verbal_id
 * @property int|null $grado_movilidad_id
 * @property int|null $grado_auto_cuidado_id
 * @property int|null $grado_vida_domestica_id
 * @property int|null $grado_relaciones_interpersonales_id
 * @property int|null $grado_educacion_id
 * @property int|null $grado_trabajo_id
 * @property int|null $grado_vida_ciudadana_id
 * @property int|null $esta_certificado
 * @property int|null $paisnacimiento_id
 * @property int|null $paisdireccion_id
 * @property string $carnet_patria
 * @property string $serial
 * @property string $calificada
 * @property int|null $comite_comunitario_participa
 * @property int|null $requiere_ayuda_tecnica
 * @property int|null $jornada_id
 * @property string|null $tiposangre
 * @property string|null $condicionCalle
 * @property string|null $albergues
 * @property string|null $crp
 * @property string|null $adulto_mayor
 * @property string $privada
 * @property string $miliciano
 * @property int|null $fenotipo_id
 * @property string|null $colorcabello
 * @property string|null $tipocabello
 * @property string|null $colorojo
 * @property float|null $estatura
 * @property float|null $peso
 * @property string|null $encamado
 * @property string|null $embarazada
 * @property int|null $semanasgestacion
 * @property string|null $telefonorepresentante
 * @property string|null $emailrepresentante
 * @property string|null $direccionrepresentante
 * @property string|null $cuidador
 * @property string|null $representante
 * @property string|null $tutor
 * @property int|null $tipo_zona_id
 * @property int|null $tipo_tenencia_id
 * @property int|null $tipo_vivienda_id
 * @property string|null $condicionriesgo
 * @property string|null $inspeccion
 * @property int|null $etnia_id
 * @property string|null $asic
 * @property string|null $registro_medico
 * @property string|null $bonojose
 * @property int|null $tipo_intervencion_id
 * @property int|null $tipo_supervicion_id
 * @property int|null $requiere_intervencion
 * @property int|null $requiere_supervicion
 * @property string|null $motivoNoCalifica
 * @property string|null $observacionNoCalifica
 * @property string|null $observacion
 * @property string|null $viveen
 * 
 * @property Collection|Capacitacione[] $capacitaciones
 * @property DatosLaborale $datos_laborale
 * @property Collection|PersonadiscapacidadAlergium[] $personadiscapacidad_alergia
 * @property Collection|PersonadiscapacidadTipoayudastecnica[] $personadiscapacidad_tipoayudastecnicas
 * @property Collection|PersonadiscapacidadTipoayudastecnicasquerequiere[] $personadiscapacidad_tipoayudastecnicasquerequieres
 * @property Collection|PersonadiscapacidadTipobeneficio[] $personadiscapacidad_tipobeneficios
 * @property Collection|PersonadiscapacidadTipocentrosalud[] $personadiscapacidad_tipocentrosaluds
 * @property Collection|PersonadiscapacidadTipoenfermedade[] $personadiscapacidad_tipoenfermedades
 * @property Collection|PersonadiscapacidadTipomedicamento[] $personadiscapacidad_tipomedicamentos
 * @property Collection|PersonadiscapacidadTipoprocedenciaagua[] $personadiscapacidad_tipoprocedenciaaguas
 * @property Collection|PersonadiscapacidadTipoprocedenciaelectricidad[] $personadiscapacidad_tipoprocedenciaelectricidads
 * @property Collection|PersonadiscapacidadTiporesiduo[] $personadiscapacidad_tiporesiduos
 * @property Collection|PersonadiscapacidadTiposervicio[] $personadiscapacidad_tiposervicios
 * @property Collection|PersonadiscapacidadTipoterapia[] $personadiscapacidad_tipoterapias
 * @property Collection|PersonadiscapacidadTipoterapiasnecesitum[] $personadiscapacidad_tipoterapiasnecesita
 * @property Collection|PersonadiscapacidadTipovia[] $personadiscapacidad_tipovias
 * @property Collection|PersonasActividadLimitada[] $personas_actividad_limitadas
 *
 * @package App\Models
 */
class PersonasDiscapacidade extends Model
{
	use SoftDeletes;
	
	protected $table = 'personas_discapacidades';

	protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];
	
	/* protected $casts = [
		'tipos_cedula_id' => 'int',
		'genero_id' => 'int',
		'sexo_id' => 'int',
		'estado_nacimiento_id' => 'int',
		'municipio_nacimiento_id' => 'int',
		'parroquia_nacimiento_id' => 'int',
		'sector_nacimiento_id' => 'int',
		'fecha_nacimiento' => 'datetime',
		'estado_id' => 'int',
		'municipio_id' => 'int',
		'parroquia_id' => 'int',
		'sector_id' => 'int',
		'tiene_accesibilidad' => 'int',
		'numero_hijos' => 'int',
		'estados_civil_id' => 'int',
		'fecha_registro' => 'datetime',
		'status_id' => 'int',
		'perfil_id' => 'int',
		'posee_vehiculo' => 'int',
		'vehiculo_automovil' => 'int',
		'vehiculo_moto' => 'int',
		'vehiculo_pesado' => 'int',
		'vehiculo_autobus' => 'int',
		'pertenece_etnia' => 'int',
		'es_migrante' => 'int',
		'estado_migracion_id' => 'int',
		'fecha_migracion' => 'datetime',
		'causas_migracion_id' => 'int',
		'utiliza_ayuda_tecnica' => 'int',
		'presenta_enfermedad' => 'int',
		'esta_medicado' => 'int',
		'asiste_terapia' => 'int',
		'necesita_terapia' => 'int',
		'terapia_1_2_dias' => 'int',
		'terapia_mas_2_dias' => 'int',
		'existe_consejo_comunal' => 'int',
		'consejos_comunal_existe_id' => 'int',
		'participa_consejo_comunal' => 'int',
		'consejos_comunal_participa_id' => 'int',
		'participa_comite_comunitario' => 'int',
		'existe_comuna' => 'int',
		'comuna_existe_id' => 'int',
		'participa_comuna' => 'int',
		'comuna_participa_id' => 'int',
		'integrante_proceso_socio_productivo' => 'int',
		'gustaria_proceso_socio_productivo' => 'int',
		'mision_robinson' => 'int',
		'mision_ribas' => 'int',
		'mision_sucre' => 'int',
		'mision_vuelvan_caras' => 'int',
		'mision_negra_hipolita' => 'int',
		'mision_madres_del_barrio' => 'int',
		'mision_guaicaipuro' => 'int',
		'mision_jose_gregorio_hernandez' => 'int',
		'beneficiario_mision' => 'int',
		'inscrito_seguro_social' => 'int',
		'pensionado_seguro_social' => 'int',
		'numero_cotizaciones_seguro_social' => 'int',
		'posee_pension_otra_institucion' => 'int',
		'fallecido' => 'int',
		'fecha_fallecido' => 'datetime',
		'aprendizaje' => 'int',
		'rutina_diaria' => 'int',
		'comunicacion_verbal' => 'int',
		'movilidad' => 'int',
		'auto_cuidado' => 'int',
		'vida_domestica' => 'int',
		'relaciones_interpersonales' => 'int',
		'educacion' => 'int',
		'trabajo' => 'int',
		'vida_ciudadana' => 'int',
		'pertenece_nuevo_urbanismo' => 'int',
		'pertenece_refugio' => 'int',
		'grado_aprendizaje_id' => 'int',
		'grado_rutina_diaria_id' => 'int',
		'grado_comunicacion_verbal_id' => 'int',
		'grado_movilidad_id' => 'int',
		'grado_auto_cuidado_id' => 'int',
		'grado_vida_domestica_id' => 'int',
		'grado_relaciones_interpersonales_id' => 'int',
		'grado_educacion_id' => 'int',
		'grado_trabajo_id' => 'int',
		'grado_vida_ciudadana_id' => 'int',
		'esta_certificado' => 'int',
		'paisnacimiento_id' => 'int',
		'paisdireccion_id' => 'int',
		'comite_comunitario_participa' => 'int',
		'requiere_ayuda_tecnica' => 'int',
		'jornada_id' => 'int',
		'fenotipo_id' => 'int',
		'estatura' => 'float',
		'peso' => 'float',
		'semanasgestacion' => 'int',
		'tipo_zona_id' => 'int',
		'tipo_tenencia_id' => 'int',
		'tipo_vivienda_id' => 'int',
		'etnia_id' => 'int',
		'tipo_intervencion_id' => 'int',
		'tipo_supervicion_id' => 'int',
		'requiere_intervencion' => 'int',
		'requiere_supervicion' => 'int'
	]; */

	protected $fillable = [
		'tipo_registro',
		'tipos_cedula_id',
		'cedula',
		'nombres',
		'apellidos',
		'genero_id',
		'sexo_id',
		'lugar_nacimiento',
		'estado_nacimiento_id',
		'municipio_nacimiento_id',
		'parroquia_nacimiento_id',
		'sector_nacimiento_id',
		'fecha_nacimiento',
		'estado_id',
		'municipio_id',
		'parroquia_id',
		'sector_id',
		'av_o_calle',
		'edif_o_casa',
		'tiene_accesibilidad',
		'telefono1',
		'telefono2',
		'telefono3',
		'correo_electronico',
		'numero_hijos',
		'tiene_hijos',
		'estados_civil_id',
		'fecha_registro',
		'observaciones',
		'usuario_creacion',
		'status_id',
		'contrasena',
		'perfil_id',
		'created_by',
		'updated_by',
		'cedula_representante',
		'nombres_representante',
		'apellidos_representante',
		'partida_nacimiento_representado',
		'folio_partida_nacimiento_representado',
		'posee_vehiculo',
		'vehiculo_automovil',
		'vehiculo_moto',
		'vehiculo_pesado',
		'vehiculo_autobus',
		'pertenece_etnia',
		'iccd',
		'es_migrante',
		'estado_migracion_id',
		'fecha_migracion',
		'causas_migracion_id',
		'utiliza_ayuda_tecnica',
		'presenta_enfermedad',
		'esta_medicado',
		'asiste_terapia',
		'necesita_terapia',
		'donde_terapia',
		'terapia_1_2_dias',
		'terapia_mas_2_dias',
		'existe_consejo_comunal',
		'consejos_comunal_existe_id',
		'participa_consejo_comunal',
		'consejos_comunal_participa_id',
		'participa_comite_comunitario',
		'existe_comuna',
		'comuna_existe_id',
		'participa_comuna',
		'comuna_participa_id',
		'integrante_proceso_socio_productivo',
		'cual_proceso_socio_productivo_integrante',
		'gustaria_proceso_socio_productivo',
		'cual_proceso_socio_productivo_gustaria',
		'mision_robinson',
		'mision_ribas',
		'mision_sucre',
		'mision_vuelvan_caras',
		'mision_negra_hipolita',
		'mision_madres_del_barrio',
		'mision_guaicaipuro',
		'mision_jose_gregorio_hernandez',
		'mision_otro',
		'beneficiario_mision',
		'cual_mision',
		'inscrito_seguro_social',
		'pensionado_seguro_social',
		'cual_pensionado_seguro_social',
		'numero_cotizaciones_seguro_social',
		'posee_pension_otra_institucion',
		'pension_otra_institucion',
		'fallecido',
		'fecha_fallecido',
		'aprendizaje',
		'rutina_diaria',
		'comunicacion_verbal',
		'movilidad',
		'auto_cuidado',
		'vida_domestica',
		'relaciones_interpersonales',
		'educacion',
		'trabajo',
		'vida_ciudadana',
		'pertenece_nuevo_urbanismo',
		'cual_urbanismo',
		'pertenece_refugio',
		'cual_refugio',
		'grado_aprendizaje_id',
		'grado_rutina_diaria_id',
		'grado_comunicacion_verbal_id',
		'grado_movilidad_id',
		'grado_auto_cuidado_id',
		'grado_vida_domestica_id',
		'grado_relaciones_interpersonales_id',
		'grado_educacion_id',
		'grado_trabajo_id',
		'grado_vida_ciudadana_id',
		'esta_certificado',
		'paisnacimiento_id',
		'paisdireccion_id',
		'carnet_patria',
		'serial',
		'calificada',
		'comite_comunitario_participa',
		'requiere_ayuda_tecnica',
		'jornada_id',
		'tiposangre',
		'condicionCalle',
		'albergues',
		'crp',
		'adulto_mayor',
		'privada',
		'miliciano',
		'fenotipo_id',
		'colorcabello',
		'tipocabello',
		'colorojo',
		'estatura',
		'peso',
		'encamado',
		'embarazada',
		'semanasgestacion',
		'telefonorepresentante',
		'emailrepresentante',
		'direccionrepresentante',
		'cuidador',
		'representante',
		'tutor',
		'tipo_zona_id',
		'tipo_tenencia_id',
		'tipo_vivienda_id',
		'condicionriesgo',
		'inspeccion',
		'etnia_id',
		'asic',
		'registro_medico',
		'bonojose',
		'tipo_intervencion_id',
		'tipo_supervicion_id',
		'requiere_intervencion',
		'requiere_supervicion',
		'motivoNoCalifica',
		'observacionNoCalifica',
		'observacion',
		'viveen'
	];

	public function capacitaciones()
	{
		return $this->hasMany(Capacitacione::class, 'personas_discapacidad_id');
	}

	public function datos_laborale()
	{
		return $this->hasOne(DatosLaborale::class, 'personas_discapacidad_id');
	}

	public function alergias()
	{
		return $this->belongsToMany(
        TipoAlergia::class, // Asumiendo que PersonadiscapacidadAlergia es un alias de TipoAlergia o una tabla intermedia
        'personadiscapacidad_alergia',
        'personaid',
        'alergias',
        'id', // clave primaria de personas_discapacidades
        'id' // clave primaria de tipo_alergia
    );
	}

	/* public function alergias()
	{
		return $this->belongsToMany(PersonadiscapacidadAlergia::class, 'personadiscapacidad_alergia','personaid','alergias');
	} */

	public function personadiscapacidad_tipoayudastecnicas()
	{
		return $this->hasMany(PersonadiscapacidadTipoayudastecnica::class, 'personadiscapacidadId');
	}

	public function personadiscapacidad_tipoayudastecnicasquerequieres()
	{
		return $this->hasMany(PersonadiscapacidadTipoayudastecnicasquerequiere::class, 'personadiscapacidadId');
	}

	public function personadiscapacidad_tipobeneficios()
	{
		return $this->hasMany(PersonadiscapacidadTipobeneficio::class, 'personadiscapacidadId');
	}

	public function tipocentrosalud()
	{
		return $this->belongsToMany(PersonadiscapacidadTipocentrosalud::class, 'personadiscapacidad_tipocentrosalud','personadiscapacidadId','tipocentrosaludid');
	}

	public function personadiscapacidad_tipoenfermedades()
	{
		return $this->hasMany(PersonadiscapacidadTipoenfermedade::class, 'personadiscapacidadId');
	}

	public function personadiscapacidad_tipomedicamentos()
	{
		return $this->hasMany(PersonadiscapacidadTipomedicamento::class, 'personadiscapacidadId');
	}

	public function tipoprocedenciaaguas()
	{
		return $this->belongsToMany(PersonadiscapacidadTipoprocedenciaagua::class, 'personadiscapacidad_tipoprocedenciaagua', 'personadiscapacidadId','tipoprocedenciaagua_id');
	}

	public function tipoprocedenciaelectricidads()
	{
		return $this->belongsToMany(PersonadiscapacidadTipoprocedenciaelectricidad::class, 'personadiscapacidad_tipoprocedenciaelectricidad','personadiscapacidadId','tipoprocedenciaagua_id');
	}

	public function tiporesiduos()
	{
		return $this->belongsToMany(PersonadiscapacidadTiporesiduo::class, 'personadiscapacidad_tiporesiduos','personadiscapacidadId','tiporesiduo_id');
	}

	public function tiposervicios()
	{
		return $this->belongsToMany(PersonadiscapacidadTiposervicio::class, 'personadiscapacidad_tiposervicio','personadiscapacidadId','tiposervicio_id');
	}

	public function personadiscapacidad_tipoterapias()
	{
		return $this->hasMany(PersonadiscapacidadTipoterapia::class, 'personadiscapacidadId');
	}

	public function personadiscapacidad_tipoterapiasnecesita()
	{
		return $this->hasMany(PersonadiscapacidadTipoterapiasnecesitum::class, 'personadiscapacidadId');
	}

	public function tipovias()
	{
		return $this->belongsToMany(PersonadiscapacidadTipovia::class, 'personadiscapacidad_tipovias','personadiscapacidadId','tipoviaid');
	}

	public function personas_actividad_limitadas()
	{
		return $this->hasMany(PersonasActividadLimitada::class, 'personas_discapacidad_id');
	}

	public function estado()
    {
        return $this->belongsTo(State::class, 'estado_id');
    }

    public function municipio()
    {
        return $this->belongsTo(Municipality::class, 'municipio_id');
    }

    public function parroquia()
    {
        return $this->belongsTo(Parish::class, 'parroquia_id');
    }

	public function tiposCedula()
    {
        return $this->belongsTo(TiposCedula::class, 'tipos_cedula_id');
    }

	public function sexo()
    {
        return $this->belongsTo(Sexo::class, 'sexo_id');
	}

	public function tipotenencia()
    {
        return $this->belongsTo(Tipotenencia::class, 'tipo_tenencia_id');
	}

	public function tipoZona()
    {
        return $this->belongsTo(Tipozona::class, 'tipo_zona_id');
	}

	public function etnia()
    {
        return $this->belongsTo(Etnia::class, 'etnia_id');
	}

	public function certificaciones()
	{
		return $this->hasMany(PersonasCertificada::class, 'personas_discapacidad_id');
	}

	public function personaCertificada()
	{
		return $this->hasOne(PersonasCertificada::class, 'personas_discapacidad_id');
	}

	public function tipoDiscapacidadGeneral()
	{
		return $this->belongsTo(TiposDiscapacidadGeneral::class, 'tipo_discapacidad_general_id');
	}

	/* public function ayudaTecnica()
	{
		return $this->belongsTo(TiposAyudaTecnica::class, 'technical_help_id');
	} */





}
