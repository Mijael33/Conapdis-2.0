<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class DatosLaborale
 * 
 * @property int $id
 * @property int|null $personas_discapacidad_id
 * @property int|null $activo
 * @property Carbon|null $fecha_ocupado
 * @property Carbon|null $fecha_cesante
 * @property Carbon|null $fecha_btppv
 * @property int|null $ocupacion1_id
 * @property int|null $ocupacion2_id
 * @property int|null $habilidades_y_destreza_id
 * @property int|null $laborales_inactivo_id
 * @property int|null $grados_instruccion_id
 * @property int|null $estudia_actualmente
 * @property int|null $area_o_mencion_id
 * @property int|null $graduado
 * @property string|null $titulo_obtenido
 * @property int|null $regimenes_estudio_id
 * @property string|null $ultimo_periodo_aprobado
 * @property string|null $de_un_total_de
 * @property string|null $ano_de_aprobacion
 * @property string|null $institucion
 * @property string|null $nombre_actividad_1
 * @property string|null $institucion_donde_la_realizo_1
 * @property string|null $duracion_1
 * @property string|null $mes_culminacion_1
 * @property string|null $ano_culminacion_1
 * @property int|null $relacionada_ocupacion_principal_1
 * @property int|null $actividad_realizada_en_ince_1
 * @property int|null $actividad_realizada_programa_o_mision_social_1
 * @property string|null $nombre_actividad_2
 * @property string|null $institucion_donde_la_realizo_2
 * @property string|null $duracion_2
 * @property string|null $mes_culminacion_2
 * @property string|null $ano_culminacion_2
 * @property int|null $relacionada_ocupacion_principal_2
 * @property int|null $actividad_realizada_en_ince_2
 * @property int|null $actividad_realizada_programa_o_mision_social_2
 * @property int|null $dominio_de_word_id
 * @property int|null $dominio_de_excel_id
 * @property int|null $dominio_de_powerpoint_id
 * @property int|null $domina_escritura_braile
 * @property int|null $domina_lenguaje_de_senas
 * @property int|null $habla_otro_idioma
 * @property string|null $cuales_idiomas_habla
 * @property int|null $informatica
 * @property int|null $gerencia_y_supervision
 * @property int|null $administracion_y_finanzas
 * @property int|null $administracion_rrhh
 * @property int|null $idiomas
 * @property int|null $educacion_general
 * @property int|null $didactica
 * @property int|null $turismo
 * @property int|null $hoteleria
 * @property int|null $agropecuaria_y_pesca
 * @property int|null $elaboracion_alimentos
 * @property int|null $panaderia_y_pasteleria
 * @property int|null $servicios_personales
 * @property int|null $electricidad
 * @property int|null $electronica
 * @property int|null $madera
 * @property int|null $construccion
 * @property int|null $mecanica_automotriz
 * @property int|null $mecanica_industrial
 * @property int|null $latoneria_y_pintura
 * @property int|null $metalurgia
 * @property int|null $marroquineria
 * @property int|null $confeccion_textil_calzado
 * @property int|null $artesania
 * @property int|null $mecatronica
 * @property int|null $ferroviario
 * @property int|null $socio_politico
 * @property string|null $requiere_capacitacion_otro
 * @property int|null $certificado_informatica
 * @property int|null $certificado_mecanica
 * @property int|null $certificado_electricidad
 * @property int|null $certificado_tapiceria
 * @property int|null $certificado_plomeria
 * @property int|null $certificado_soldadura
 * @property int|null $certificado_corte_costura
 * @property int|null $certificado_peluqueria_barberia
 * @property int|null $certificado_rep_artefactos_electricos
 * @property int|null $certificado_carpinteria_ebanisteria
 * @property int|null $certificado_dibujo
 * @property int|null $certificado_topografia
 * @property string|null $certificado_otro
 * @property string|null $tipo_empleo_1
 * @property int|null $actividad_economica_1_id
 * @property string|null $mes_ingreso_1
 * @property string|null $ano_ingreso_1
 * @property string|null $mes_egreso_1
 * @property string|null $ano_egreso_1
 * @property string|null $cargo_1
 * @property float|null $salario_1
 * @property string|null $descripcion_1
 * @property int|null $retiro_voluntario_1
 * @property int|null $retiro_justificado_1
 * @property int|null $despido_justificado_1
 * @property int|null $despido_injustificado_1
 * @property int|null $continuo_trabajando_1
 * @property int|null $accidente_laboral_1
 * @property int|null $incapacidad_1
 * @property int|null $jubilacion_1
 * @property int|null $uno_cinco_1
 * @property int|null $seis_diez_1
 * @property int|null $mas_de_diez_1
 * @property string|null $tipo_empleo_2
 * @property int|null $actividad_economica_2_id
 * @property string|null $mes_ingreso_2
 * @property string|null $ano_ingreso_2
 * @property string|null $mes_egreso_2
 * @property string|null $ano_egreso_2
 * @property string|null $cargo_2
 * @property int|null $salario_2
 * @property string|null $descripcion_2
 * @property int|null $retiro_voluntario_2
 * @property int|null $retiro_justificado_2
 * @property int|null $despido_justificado_2
 * @property int|null $despido_injustificado_2
 * @property int|null $continuo_trabajando_2
 * @property int|null $accidente_laboral_2
 * @property int|null $incapacidad_2
 * @property int|null $jubilacion_2
 * @property int|null $uno_cinco_2
 * @property int|null $seis_diez_2
 * @property int|null $mas_de_diez_2
 * @property int|null $jefe_de_hogar
 * @property int|null $numero_hijos_menos_18
 * @property int|null $numero_hijos_mas_18
 * @property int|null $numero_personas_hogar
 * @property int|null $numero_dependientes_menos_18
 * @property int|null $numero_dependientes_mas_18
 * @property int|null $numero_estudiantes_menos_18
 * @property int|null $numero_estudiantes_mas_18
 * @property int|null $numero_personas_discapacidad_menos_18
 * @property int|null $numero_personas_discapacidad_mas_18
 * @property int|null $reciben_atencion_profesional
 * @property Carbon|null $fecha_solicitud_tramite_pdpie_1
 * @property string|null $nombre_empresa_pdpie_1
 * @property Carbon|null $fecha_despido_pdpie_1
 * @property string|null $motivo_pdpie_1
 * @property string|null $funcionario_atencion_pdpie_1
 * @property string|null $funcionario_firma_pdpie_1
 * @property Carbon|null $fecha_solicitud_tramite_pdpie_2
 * @property string|null $nombre_empresa_pdpie_2
 * @property Carbon|null $fecha_despido_pdpie_2
 * @property string|null $motivo_pdpie_2
 * @property string|null $funcionario_atencion_pdpie_2
 * @property string|null $funcionario_firma_pdpie_2
 * @property string|null $necesitaayudaambito
 * @property int|null $carreras_id
 * @property int|null $deporte_practica_id
 * @property int|null $deporte_gustaria_practicar_id
 * @property int|null $actividad_cultural_id
 * @property int|null $actividadcultural_gustaria_id
 * @property int|null $le_gustaria_estudiar
 * @property int|null $educacion_especial
 * @property string|null $institucion_especial
 * @property int|null $practicadeporte
 * @property int|null $gustariapracticardeporte
 * @property int|null $actividadcultural
 * @property int|null $gustariaactividadcultural
 * @property string|null $tipoempresa
 * 
 * @property PersonasDiscapacidade|null $personas_discapacidade
 * @property RangosDominio|null $rangos_dominio
 * @property TipoActividadcultural|null $tipo_actividadcultural
 * @property TípoDeporte|null $típo_deporte
 * @property TipoCarrera|null $tipo_carrera
 * @property LaboralesInactivo|null $laborales_inactivo
 * @property GradosInstruccione|null $grados_instruccione
 * @property Especialidade|null $especialidade
 * @property Collection|DatoslaboralesCertificarTiposcompetencia[] $datoslaborales_certificar_tiposcompetencias
 * @property Collection|DatoslaboralesTiposcompetencia[] $datoslaborales_tiposcompetencias
 * @property Collection|ExperienciaLaboral[] $experiencia_laborals
 *
 * @package App\Models
 */
class DatosLaborale extends Model
{
	protected $table = 'datos_laborales';
	public $timestamps = false;

	protected $casts = [
		'personas_discapacidad_id' => 'int',
		'activo' => 'int',
		'fecha_ocupado' => 'datetime',
		'fecha_cesante' => 'datetime',
		'fecha_btppv' => 'datetime',
		'ocupacion1_id' => 'int',
		'ocupacion2_id' => 'int',
		'habilidades_y_destreza_id' => 'int',
		'laborales_inactivo_id' => 'int',
		'grados_instruccion_id' => 'int',
		'estudia_actualmente' => 'int',
		'area_o_mencion_id' => 'int',
		'graduado' => 'int',
		'regimenes_estudio_id' => 'int',
		'relacionada_ocupacion_principal_1' => 'int',
		'actividad_realizada_en_ince_1' => 'int',
		'actividad_realizada_programa_o_mision_social_1' => 'int',
		'relacionada_ocupacion_principal_2' => 'int',
		'actividad_realizada_en_ince_2' => 'int',
		'actividad_realizada_programa_o_mision_social_2' => 'int',
		'dominio_de_word_id' => 'int',
		'dominio_de_excel_id' => 'int',
		'dominio_de_powerpoint_id' => 'int',
		'domina_escritura_braile' => 'int',
		'domina_lenguaje_de_senas' => 'int',
		'habla_otro_idioma' => 'int',
		'informatica' => 'int',
		'gerencia_y_supervision' => 'int',
		'administracion_y_finanzas' => 'int',
		'administracion_rrhh' => 'int',
		'idiomas' => 'int',
		'educacion_general' => 'int',
		'didactica' => 'int',
		'turismo' => 'int',
		'hoteleria' => 'int',
		'agropecuaria_y_pesca' => 'int',
		'elaboracion_alimentos' => 'int',
		'panaderia_y_pasteleria' => 'int',
		'servicios_personales' => 'int',
		'electricidad' => 'int',
		'electronica' => 'int',
		'madera' => 'int',
		'construccion' => 'int',
		'mecanica_automotriz' => 'int',
		'mecanica_industrial' => 'int',
		'latoneria_y_pintura' => 'int',
		'metalurgia' => 'int',
		'marroquineria' => 'int',
		'confeccion_textil_calzado' => 'int',
		'artesania' => 'int',
		'mecatronica' => 'int',
		'ferroviario' => 'int',
		'socio_politico' => 'int',
		'certificado_informatica' => 'int',
		'certificado_mecanica' => 'int',
		'certificado_electricidad' => 'int',
		'certificado_tapiceria' => 'int',
		'certificado_plomeria' => 'int',
		'certificado_soldadura' => 'int',
		'certificado_corte_costura' => 'int',
		'certificado_peluqueria_barberia' => 'int',
		'certificado_rep_artefactos_electricos' => 'int',
		'certificado_carpinteria_ebanisteria' => 'int',
		'certificado_dibujo' => 'int',
		'certificado_topografia' => 'int',
		'actividad_economica_1_id' => 'int',
		'salario_1' => 'float',
		'retiro_voluntario_1' => 'int',
		'retiro_justificado_1' => 'int',
		'despido_justificado_1' => 'int',
		'despido_injustificado_1' => 'int',
		'continuo_trabajando_1' => 'int',
		'accidente_laboral_1' => 'int',
		'incapacidad_1' => 'int',
		'jubilacion_1' => 'int',
		'uno_cinco_1' => 'int',
		'seis_diez_1' => 'int',
		'mas_de_diez_1' => 'int',
		'actividad_economica_2_id' => 'int',
		'salario_2' => 'int',
		'retiro_voluntario_2' => 'int',
		'retiro_justificado_2' => 'int',
		'despido_justificado_2' => 'int',
		'despido_injustificado_2' => 'int',
		'continuo_trabajando_2' => 'int',
		'accidente_laboral_2' => 'int',
		'incapacidad_2' => 'int',
		'jubilacion_2' => 'int',
		'uno_cinco_2' => 'int',
		'seis_diez_2' => 'int',
		'mas_de_diez_2' => 'int',
		'jefe_de_hogar' => 'int',
		'numero_hijos_menos_18' => 'int',
		'numero_hijos_mas_18' => 'int',
		'numero_personas_hogar' => 'int',
		'numero_dependientes_menos_18' => 'int',
		'numero_dependientes_mas_18' => 'int',
		'numero_estudiantes_menos_18' => 'int',
		'numero_estudiantes_mas_18' => 'int',
		'numero_personas_discapacidad_menos_18' => 'int',
		'numero_personas_discapacidad_mas_18' => 'int',
		'reciben_atencion_profesional' => 'int',
		'fecha_solicitud_tramite_pdpie_1' => 'datetime',
		'fecha_despido_pdpie_1' => 'datetime',
		'fecha_solicitud_tramite_pdpie_2' => 'datetime',
		'fecha_despido_pdpie_2' => 'datetime',
		'carreras_id' => 'int',
		'deporte_practica_id' => 'int',
		'deporte_gustaria_practicar_id' => 'int',
		'actividad_cultural_id' => 'int',
		'actividadcultural_gustaria_id' => 'int',
		'le_gustaria_estudiar' => 'int',
		'educacion_especial' => 'int',
		'practicadeporte' => 'int',
		'gustariapracticardeporte' => 'int',
		'actividadcultural' => 'int',
		'gustariaactividadcultural' => 'int'
	];

	protected $fillable = [
		'personas_discapacidad_id',
		'activo',
		'fecha_ocupado',
		'fecha_cesante',
		'fecha_btppv',
		'ocupacion1_id',
		'ocupacion2_id',
		'habilidades_y_destreza_id',
		'laborales_inactivo_id',
		'grados_instruccion_id',
		'estudia_actualmente',
		'area_o_mencion_id',
		'graduado',
		'titulo_obtenido',
		'regimenes_estudio_id',
		'ultimo_periodo_aprobado',
		'de_un_total_de',
		'ano_de_aprobacion',
		'institucion',
		'nombre_actividad_1',
		'institucion_donde_la_realizo_1',
		'duracion_1',
		'mes_culminacion_1',
		'ano_culminacion_1',
		'relacionada_ocupacion_principal_1',
		'actividad_realizada_en_ince_1',
		'actividad_realizada_programa_o_mision_social_1',
		'nombre_actividad_2',
		'institucion_donde_la_realizo_2',
		'duracion_2',
		'mes_culminacion_2',
		'ano_culminacion_2',
		'relacionada_ocupacion_principal_2',
		'actividad_realizada_en_ince_2',
		'actividad_realizada_programa_o_mision_social_2',
		'dominio_de_word_id',
		'dominio_de_excel_id',
		'dominio_de_powerpoint_id',
		'domina_escritura_braile',
		'domina_lenguaje_de_senas',
		'habla_otro_idioma',
		'cuales_idiomas_habla',
		'informatica',
		'gerencia_y_supervision',
		'administracion_y_finanzas',
		'administracion_rrhh',
		'idiomas',
		'educacion_general',
		'didactica',
		'turismo',
		'hoteleria',
		'agropecuaria_y_pesca',
		'elaboracion_alimentos',
		'panaderia_y_pasteleria',
		'servicios_personales',
		'electricidad',
		'electronica',
		'madera',
		'construccion',
		'mecanica_automotriz',
		'mecanica_industrial',
		'latoneria_y_pintura',
		'metalurgia',
		'marroquineria',
		'confeccion_textil_calzado',
		'artesania',
		'mecatronica',
		'ferroviario',
		'socio_politico',
		'requiere_capacitacion_otro',
		'certificado_informatica',
		'certificado_mecanica',
		'certificado_electricidad',
		'certificado_tapiceria',
		'certificado_plomeria',
		'certificado_soldadura',
		'certificado_corte_costura',
		'certificado_peluqueria_barberia',
		'certificado_rep_artefactos_electricos',
		'certificado_carpinteria_ebanisteria',
		'certificado_dibujo',
		'certificado_topografia',
		'certificado_otro',
		'tipo_empleo_1',
		'actividad_economica_1_id',
		'mes_ingreso_1',
		'ano_ingreso_1',
		'mes_egreso_1',
		'ano_egreso_1',
		'cargo_1',
		'salario_1',
		'descripcion_1',
		'retiro_voluntario_1',
		'retiro_justificado_1',
		'despido_justificado_1',
		'despido_injustificado_1',
		'continuo_trabajando_1',
		'accidente_laboral_1',
		'incapacidad_1',
		'jubilacion_1',
		'uno_cinco_1',
		'seis_diez_1',
		'mas_de_diez_1',
		'tipo_empleo_2',
		'actividad_economica_2_id',
		'mes_ingreso_2',
		'ano_ingreso_2',
		'mes_egreso_2',
		'ano_egreso_2',
		'cargo_2',
		'salario_2',
		'descripcion_2',
		'retiro_voluntario_2',
		'retiro_justificado_2',
		'despido_justificado_2',
		'despido_injustificado_2',
		'continuo_trabajando_2',
		'accidente_laboral_2',
		'incapacidad_2',
		'jubilacion_2',
		'uno_cinco_2',
		'seis_diez_2',
		'mas_de_diez_2',
		'jefe_de_hogar',
		'numero_hijos_menos_18',
		'numero_hijos_mas_18',
		'numero_personas_hogar',
		'numero_dependientes_menos_18',
		'numero_dependientes_mas_18',
		'numero_estudiantes_menos_18',
		'numero_estudiantes_mas_18',
		'numero_personas_discapacidad_menos_18',
		'numero_personas_discapacidad_mas_18',
		'reciben_atencion_profesional',
		'fecha_solicitud_tramite_pdpie_1',
		'nombre_empresa_pdpie_1',
		'fecha_despido_pdpie_1',
		'motivo_pdpie_1',
		'funcionario_atencion_pdpie_1',
		'funcionario_firma_pdpie_1',
		'fecha_solicitud_tramite_pdpie_2',
		'nombre_empresa_pdpie_2',
		'fecha_despido_pdpie_2',
		'motivo_pdpie_2',
		'funcionario_atencion_pdpie_2',
		'funcionario_firma_pdpie_2',
		'necesitaayudaambito',
		'carreras_id',
		'deporte_practica_id',
		'deporte_gustaria_practicar_id',
		'actividad_cultural_id',
		'actividadcultural_gustaria_id',
		'le_gustaria_estudiar',
		'educacion_especial',
		'institucion_especial',
		'practicadeporte',
		'gustariapracticardeporte',
		'actividadcultural',
		'gustariaactividadcultural',
		'tipoempresa'
	];

	public function personas_discapacidade()
	{
		return $this->belongsTo(PersonasDiscapacidade::class, 'personas_discapacidad_id');
	}

	public function rangos_dominio()
	{
		return $this->belongsTo(RangosDominio::class, 'dominio_de_powerpoint_id');
	}

	public function tipo_actividadcultural()
	{
		return $this->belongsTo(TipoActividadcultural::class, 'actividadcultural_gustaria_id');
	}

	public function típo_deporte()
	{
		return $this->belongsTo(TipoDeporte::class, 'deporte_gustaria_practicar_id');
	}

	public function tipo_carrera()
	{
		return $this->belongsTo(TipoCarrera::class, 'carreras_id');
	}

	public function laboralesInactivo()
	{
		return $this->belongsTo(LaboralesInactivo::class);
	}

	public function gradosInstruccione()
	{
		return $this->belongsTo(GradosInstruccione::class, 'grados_instruccion_id');
	}

	public function especialidade()
	{
		return $this->belongsTo(Especialidade::class, 'area_o_mencion_id');
	}

	public function datoslaborales_certificar_tiposcompetencias()
	{
		return $this->hasMany(DatoslaboralesCertificarTiposcompetencia::class, 'datos_laborales_id');
	}

	public function datoslaborales_tiposcompetencias()
	{
		return $this->hasMany(DatoslaboralesTiposcompetencia::class, 'datos_laborales_id');
	}

	public function experiencia_laborals()
	{
		return $this->hasMany(ExperienciaLaboral::class, 'datos_laborales_id');
	}
}
