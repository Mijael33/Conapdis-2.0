<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\PersonasDiscapacidade;
use App\Http\Resources\Admin\UserResource;
use App\Models\PersonadiscapacidadAlergium;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class PersonaDiscapacidadApiController extends Controller
{
    /**
     * Extrae un ID desde distintos formatos que llegan del frontend.
     * Acepta: array/object con {id}, {value} o un string/int directo.
     */
    private function extractId($value)
    {
        if (is_array($value)) {
            return $value['id'] ?? $value['value'] ?? null;
        }

        if (is_object($value)) {
            return $value->id ?? $value->value ?? null;
        }

        return $value;
    }

    /**
     * Obtiene el username del usuario conectado.
     * Si no existe, cae a email o ID.
     */
    private function getDisplayUserName(): string
    {
        $user = Auth::user();
        if (!$user) {
            return '';
        }

        return $user->username
            ?? $user->email
            ?? (string) Auth::id();
    }
    public function index()
    {
        $perPage = (int) request()->input('per_page', 15);
        if ($perPage <= 0) { $perPage = 15; }
        $results = DB::table('personas_discapacidades as p')
            ->select(
                'p.id as Id',
                'p.cedula as DocNro',
                'f.nombre as Tipo Doc',
                'p.nombres as Nombres',
                'p.apellidos as Apellidos',
                DB::raw('CONCAT(\'D-\', pc.numero_certificado) AS numeroCertificado'),
                DB::raw('CASE WHEN p.fallecido=1 THEN \'Si\' ELSE \'No\' END as Fallecido'),
                'p.created_by as Certificador'
            )
            ->leftJoin('personas_certificadas as pc', 'pc.personas_discapacidad_id', '=', 'p.id')
            //->leftJoin('numeroCertificado as b', 'a.id', '=', 'b.certificado_id') // Ajusta el nombre de la columna si es diferente
            ->leftJoin('tipos_cedulas as f', 'p.tipos_cedula_id', '=', 'f.id') // Ajusta el nombre de la columna si es diferente
            ->whereNull('p.deleted_at')
            ->orderBy('p.id', 'desc')
            ->paginate($perPage);

        return response()->json($results);
    }

    /**
     * Búsqueda paginada de Personas con Discapacidad por todas las columnas visibles del grid.
     * Columnas: Id, DocNro (cedula), Tipo Doc (f.nombre), Nombres, Apellidos,
     * numeroCertificado (D-<numero_certificado>), Fallecido (Si/No), Certificador (created_by)
     * Parámetros: search (string), page (int), per_page (int)
     */
    public function search(Request $request)
    {
        $term = trim((string) $request->input('search', ''));
        $perPage = (int) $request->input('per_page', 10);
        if ($perPage <= 0) { $perPage = 10; }

        $query = DB::table('personas_discapacidades as p')
            ->select(
                'p.id as Id',
                'p.cedula as DocNro',
                'f.nombre as Tipo Doc',
                'p.nombres as Nombres',
                'p.apellidos as Apellidos',
                DB::raw('CONCAT(\'D-\', pc.numero_certificado) AS numeroCertificado'),
                DB::raw('CASE WHEN p.fallecido=1 THEN \'Si\' ELSE \'No\' END as Fallecido'),
                'p.created_by as Certificador'
            )
            ->leftJoin('personas_certificadas as pc', 'pc.personas_discapacidad_id', '=', 'p.id')
            ->leftJoin('tipos_cedulas as f', 'p.tipos_cedula_id', '=', 'f.id')
            ->whereNull('p.deleted_at');

        if ($term !== '') {
            $like = '%' . $term . '%';
            $lower = mb_strtolower($term, 'UTF-8');
            $fallecidoVal = null;
            if (in_array($lower, ['si', 'sí'])) { $fallecidoVal = 1; }
            if ($lower === 'no') { $fallecidoVal = 0; }

            $query->where(function ($q) use ($like, $term, $fallecidoVal) {
                $q->orWhere('p.id', '=', is_numeric($term) ? (int) $term : -1)
                  ->orWhere('p.cedula', 'like', $like)
                  ->orWhere('p.nombres', 'like', $like)
                  ->orWhere('p.apellidos', 'like', $like)
                  ->orWhere('f.nombre', 'like', $like)
                  ->orWhere('p.created_by', 'like', $like)
                  // Buscar por numero de certificado con y sin prefijo D-
                  ->orWhere('pc.numero_certificado', 'like', $like)
                  ->orWhere(DB::raw("CONCAT('D-', pc.numero_certificado)"), 'like', $like);

                if ($fallecidoVal !== null) {
                    $q->orWhere('p.fallecido', '=', $fallecidoVal);
                }
            });
        }

        $results = $query->orderBy('p.id', 'desc')->paginate($perPage);
        return response()->json($results);
    }

    public function getByIdentityCard($cedula)
    {
        $resultado = DB::table('jgh as p')
                    ->select('p.cedula', 'p.caracterizacion', 'p.calificacion_discapacidad')
                    ->where('p.cedula', $cedula)
                    ->get();

        if ($resultado->isEmpty()) {   
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-success',
                    'mensaje' => 'Calificación no Realizada',
                    'resp'  => false
                ]
            ]);         
        }
        
        return response()->json($resultado);
       
    }
    public function alergiasByPersona($id = null)
    {
        $sql="SELECT
                    ta.id, 
                    ta.nombre AS valor
                FROM
                    personas_discapacidades pd
                INNER JOIN personadiscapacidad_alergia pa ON pd.id = pa.personaid
                INNER JOIN tipo_alergia ta ON pa.alergias = ta.id
                WHERE
                    pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function tipocentrosaludbypersona($id = null)
    {
        $sql="SELECT tc.id as id,
                     tc.nombre as valor 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tipocentrosalud tcs ON pd.id = tcs.personadiscapacidadId
                INNER JOIN tipocentrosalud tc ON tcs.tipocentrosaludid = tc.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function tiposerviciobypersona($id = null)
    {
        $sql="SELECT tc.id as id,
                     tc.nombre as valor 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tiposervicio tcs ON pd.id = tcs.personadiscapacidadId
                INNER JOIN tiposervicio tc ON tcs.tiposervicio_id = tc.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function procedenciaaguabypersona($id = null)
    {
        $sql="SELECT tp.id as id,
                     tp.nombre as valor 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tipoprocedenciaagua ptp ON pd.id = ptp.personadiscapacidadId
                INNER JOIN tipoprocedenciaagua tp ON ptp.tipoprocedenciaagua_id = tp.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function procedenciaelectricidadbypersona($id = null)
    {
        $sql="SELECT tc.id as id,
                     tc.nombre as valor 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tipoprocedenciaelectricidad tcs ON pd.id = tcs.personadiscapacidadId
                INNER JOIN tipoprocedenciaelectricidad tc ON tcs.tipoprocedenciaagua_id = tc.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function tiporesiduosbypersona($id = null)
    {
        $sql="SELECT tc.id as id,
                     tc.nombre as valor 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tiporesiduos tcs ON pd.id = tcs.personadiscapacidadId
                INNER JOIN tiporesiduos tc ON tcs.tiporesiduo_id = tc.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function buscarenjosegregoriosolonumero($id = null)
    {
        $sql="SELECT pd.cedula 
                FROM personas_discapacidades pd
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);
        
        $jgh = [];
        
        if(count($personas) > 0){
                $dql="SELECT p.cedula, p.caracterizacion, p.calificacion_discapacidad FROM jgh p where p.cedula = ?";
                $jgh = DB::select($dql, [$personas[0]->cedula]);
        }

        return response()->json($jgh);
    }

    public function discapacidadesbypersona($id = null)
    {
        $sql = "SELECT   a.id,
                p.id as idRegistroDiscapacidad,
                    b.id as idTipoDiscapacidadId,
                    b.nombre as TipoDiscapacidad,
                    c.id as idCausaDiscapacidad,
                    c.nombre as valorCausaDiscapacidad,
                    d.id as idNivelDependencia, 
                    d.nombre as valorNivelDependencia,
                    e.id as idDiscapacidadGeneral,
                    e.nombre as valorDiscapacidadGeneral,
                    f.id as idDiscapacidadEspecifica,
                    f.nombre as valorDiscapacidadEspecifica,
                    g.id as idAfectacion,
                    g.nombre as valorAfectacion,
                    i.id as idLocalizacion, 
                    i.nombre as valorLocalizacion,
                    j.id as idGradosDispacacidades,
                    j.nombre as valorGradosDiscapacidades, 
                        x.id as idCausaEspecifica,
                        x.nombre as valorCausaEspecifica,
                        p.nivel_funcionamiento as nivelFuncionamiento
            FROM personas_discapacidades_tipos_discapacidades p 
            INNER JOIN personas_discapacidades AS a ON p.personas_discapacidad_id = a.id
            INNER JOIN tipos_discapacidades AS b ON p.tipos_discapacidad_id = b.id
            LEFT JOIN causas_discapacidad AS c ON p.causa_discapacidad_id = c.id
            LEFT JOIN niveles_dependencia_discapacidades AS d ON p.nivel_dependencia = d.id
            LEFT JOIN tipos_discapacidad_general AS e ON p.tipos_discapacidad_general_id = e.id
            LEFT JOIN tipos_discapacidad_especifica AS f ON p.tipos_discapacidad_especifica_id = f.id
            LEFT JOIN tipos_afectacion AS g ON p.tipos_afectacion_id = g.id
            LEFT JOIN localizacion AS i ON p.localizacion_id = i.id
            LEFT JOIN grados_discapacidades j ON p.grado_discapacidad_id = j.id
            LEFT JOIN causas_discapacidad_especifica x ON p.causa_discapacidad_especifica_id = x.id
            WHERE a.id = ? order by p.id";
        
        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function actividadeslimitadasbypersona($id = null)
    {
        // Alias compatibles con el frontend Angular (ActividadLimitadaId / ActividaLimitada)
        $sql="SELECT tc.id as ActividadLimitadaId,
                     tc.nombre as ActividaLimitada 
                FROM personas_discapacidades pd
                INNER JOIN personas_actividad_limitadas tcs ON pd.id = tcs.personas_discapacidad_id
                INNER JOIN actividades_limitadas_discapacidades tc ON tcs.actividad_limitada_id = tc.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function asistenciaanimalbypersona($id = null)
    {
        $sql = "SELECT aa.id as id,
                         aa.nombre as valor
                  FROM personas_discapacidades pd
                  INNER JOIN personadiscapacidad_asistencia_animales pa ON pd.id = pa.personadiscapacidadId
                  INNER JOIN assistance_animal aa ON pa.assistance_animal_id = aa.id
                  WHERE pd.id = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function ayudatecnicaquerequierebypersona($id = null)
    {
        $sql="SELECT tc.id as AyudaQueRequiereTecnicaId,
                     tc.nombre as AyudaTecnicaQueRequiere 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tipoayudastecnicasquerequiere tcs ON pd.id = tcs.personadiscapacidadId
                INNER JOIN tipos_ayuda_tecnicas tc ON tcs.tipoayudadIdquerequiere = tc.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function terapiabypersona($id = null)
    {
        $sql="SELECT tc.id as TerapiaId,
                     tc.nombre as Terapia 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tipoterapias tcs ON pd.id = tcs.personadiscapacidadId
                INNER JOIN tipos_terapias tc ON tcs.terapiaId = tc.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function enfermedadesbypersona($id = null)
    {
        $sql="SELECT tc.id as EnfermedadId,
                     tc.nombre as valor 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tipoenfermedades tcs ON pd.id = tcs.personadiscapacidadId
                INNER JOIN tipo_enfermedades tc ON tcs.enfermedadId = tc.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function ayudatecnicabypersona($id = null)
    {
        $sql = "SELECT tc.id as AyudaTecnicaId,
                     tc.nombre as AyudaTecnica,
                     pd.id as id 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tipoayudastecnicas tcs ON pd.id = tcs.personadiscapacidadId
                INNER JOIN tipos_ayuda_tecnicas tc ON tcs.tipoayudadId = tc.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function medicamentosbypersona($id = null)
    {
        $sql="SELECT tc.id as medicamentoId,
                     tc.nombre as valor 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tipomedicamentos tcs ON pd.id = tcs.personadiscapacidadId
                INNER JOIN tipo_medicamentos tc ON tcs.medicamentoId = tc.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }
    
    public function terapiaquenecesitabypersona($id = null)
    {
        $sql="SELECT tc.id as TerapiaQueNecesitaId,
                     tc.nombre as TerapiaQueNecesita 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tipoterapiasnecesita tcs ON pd.id = tcs.personadiscapacidadId
                INNER JOIN tipos_terapias tc ON tcs.terapianecesitaId = tc.id
                WHERE pd.id  = ?";

        $personas = DB::select($sql, [$id]);

        return response()->json($personas);
    }

    public function getDataInformacionBasicaById($id) //actualizar los campos para que se muestren 
    {
        $resultado = DB::table('personas_discapacidades as p')
            ->select([
                DB::raw('DATE_FORMAT(p.created_at, "%Y-%m-%d") AS fechacreacion'),
                DB::raw('DATE_FORMAT(p.updated_at, "%Y-%m-%d") AS fechamodificacion'),
                DB::raw('DATE_FORMAT(p.fecha_nacimiento, "%m/%d/%Y") AS FechaNacimiento'),
                'p.created_by as createdBy',
                'p.updated_by as updatedBy',
                'p.observacion',
                'p.observacionNoCalifica',
                'p.id AS codigopersona',
                'p.tipo_registro AS TipoRegistro',
                'a.id AS TipoCedula',
                'a.nombre AS TipoCedulaValor',
                'p.cedula AS Cedula',
                'p.nombres AS Nombres',
                'p.apellidos AS Apellidos',
                'b.id AS Pais',
                'c.id AS EstadoNacimiento',
                'f.id AS MunicipioNacimiento',
                'g.id AS ParroquiaNacimiento',
                'q.id AS SectorNacimiento',
                'p.telefono1 AS TelefonoLocal',
                'p.telefono2 AS TelefonoCelular',
                'p.correo_electronico AS Email',
                'p.numero_hijos AS NumeroHijos',
                'h.id AS EstadoCivil',
                'p.pertenece_etnia AS Etnia',
                'i.id AS PaisDireccion',
                'j.id AS EstadoDireccion',
                'l.id AS MunicipioDireccion',
                'k.id AS SectorDireccion',
                'm.id AS ParroquiaDireccion',
                'p.av_o_calle as avOCalle',
                'p.edif_o_casa as edifOCasa',
                'p.tiene_accesibilidad as tieneAccesibilidad',
                'p.cedula_representante as cedulaRepresentante',
                'p.nombres_representante as nombresRepresentante',
                'p.apellidos_representante as apellidosRepresentante',
                'p.partida_nacimiento_representado as partidaNacimientoRepresentado',
                'p.folio_partida_nacimiento_representado as folioPartidaNacimientoRepresentado',
                'p.utiliza_ayuda_tecnica as utilizaAyudaTecnica',
                'p.requiere_ayuda_tecnica as requiereAyudaTecnica',
                'n.id AS tiposAyudaTecnicaId',
                'p.esta_medicado',
                'p.asiste_terapia',
                'p.necesita_terapia',
                'p.presenta_enfermedad',
                'p.existe_consejo_comunal',
                'p.participa_consejo_comunal',
                'p.participa_comite_comunitario',
                'p.existe_comuna',
                'p.participa_comuna',
                'p.integrante_proceso_socio_productivo',
                'p.gustaria_proceso_socio_productivo',
                'p.beneficiario_mision',
                'p.inscrito_seguro_social',
                'p.pertenece_nuevo_urbanismo',
                'p.pertenece_refugio',
                'o.id AS sexoId',
                'p.carnet_patria as carnetPatria',
                'p.serial',
                'p.calificada',
                'r.id AS consejoComunalId',
                't.id AS consejoComunalparticipaId',
                's.id AS cualComiteComunitarioparticipaId',
                'w.id AS cualComunaExiste',
                'z.id AS cualComunaParticipa',
                'p.cual_proceso_socio_productivo_integrante',
                'p.cual_proceso_socio_productivo_gustaria',
                'p.cual_urbanismo',
                'p.cual_refugio',
                'p.tiene_hijos AS tienehijos',
                'p.tiposangre AS tipoSangre',
                'p.condicionCalle',
                'p.donde_terapia AS dondeTerapia',
                'p.miliciano',
                'p.privada',
                'w1.id AS fenotipoId',
                'w1.nombre AS fenotipo',
                'p.peso AS peso',
                'p.estatura AS estatura',
                'p.colorcabello AS colorcabello',
                'p.tipocabello AS tipocabello',
                'p.colorojo AS colorojos',
                'p.encamado AS encamado',
                'p.embarazada AS embarazada',
                'p.semanasgestacion AS semanasGestacion',
                'p.telefonorepresentante',
                'p.emailrepresentante',
                'p.direccionrepresentante',
                'p.representante',
                'p.cuidador',
                'p.tutor',
                'x1.id AS tipozona',
                'x2.id AS tipotenencia',
                'x3.id AS tipovivienda',
                'p.condicionriesgo',
                'p.inspeccion',
                'x4.id AS cualEtnia',
                'p.iccd',
                'p.asic',
                'p.registro_medico AS registromedico',
                'p.bonojose as bonoJose',
                'x5.id AS tipoIntervencion',
                'x6.id AS tipoSupervicion',
                'p.requiere_intervencion',
                'p.requiere_supervicion',
                'p.motivoNoCalifica AS motivocalifica',
                'p.viveen as viveEn',
                'p.adulto_mayor',
                'p.crp',
                'p.albergues',
                'p.genero_id as generoId'
            ])

            ->leftJoin('tipos_cedulas as a', 'a.id', '=', 'p.tipos_cedula_id')
            ->leftJoin('pais as b', 'b.id', '=', 'p.paisnacimiento_id')
            ->leftJoin('estados as c', 'c.id', '=', 'p.estado_nacimiento_id')
            ->leftJoin('municipios as f', 'f.id', '=', 'municipio_nacimiento_id')
            ->leftJoin('parroquias as g', 'g.id', '=', 'p.parroquia_nacimiento_id')
            ->leftJoin('estados_civiles as h', 'h.id', '=', 'p.estados_civil_id')
            ->leftJoin('pais as i', 'i.id', '=', 'p.paisdireccion_id')
            ->leftJoin('estados as j', 'j.id', '=', 'p.estado_id')
            ->leftJoin('municipios as l', 'l.id', '=', 'p.municipio_id')
            ->leftJoin('parroquias as m', 'm.id', '=', 'p.parroquia_id')
            ->leftJoin('tipos_ayuda_tecnicas as n', 'n.id', '=', 'p.requiere_ayuda_tecnica')
            ->leftJoin('sexos as o', 'o.id', '=', 'p.sexo_id')
            ->leftJoin('sectores as q', 'q.id', '=', 'p.sector_nacimiento_id')
            ->leftJoin('sectores as k', 'k.id', '=', 'p.sector_id')
            ->leftJoin('consejos_comunales as r', 'r.id', '=', 'p.consejos_comunal_existe_id')
            ->leftJoin('consejos_comunales as t', 't.id', '=', 'p.consejos_comunal_participa_id')
            ->leftJoin('comites_comunitarios as s', 's.id', '=', 'p.comite_comunitario_participa')
            ->leftJoin('comunas as w', 'w.id', '=', 'p.comuna_existe_id')
            ->leftJoin('comunas as z', 'z.id', '=', 'p.comuna_participa_id')
            ->leftJoin('fenotipo as w1', 'w1.id', '=', 'p.fenotipo_id')
            ->leftJoin('tipozona as x1', 'x1.id', '=', 'p.tipo_zona_id')
            ->leftJoin('tipotenencia as x2', 'x2.id', '=', 'p.tipo_tenencia_id')
            ->leftJoin('tipovivienda as x3', 'x3.id', '=', 'p.tipo_vivienda_id')
            ->leftJoin('etnia as x4', 'x4.id', '=', 'p.etnia_id')
            ->leftJoin('tipos_intervencion as x5', 'x5.id', '=', 'p.tipo_intervencion_id')
            ->leftJoin('tipos_supervicion as x6', 'x6.id', '=', 'p.tipo_supervicion_id')
            ->where('p.id', $id)
            ->get();

        return response()->json($resultado);
    }

    public function dataLaboralByIdPersona($id)
    {
        $data = DB::table('datos_laborales as p')
            ->select(
                'p.id',
                'b.id AS idRazonInactividad',
                'p.activo',
                'c.id AS gradoInstruccion',
                //'d.id AS areaOMencionId',
                'p.graduado',
                'p.estudia_actualmente',
                'p.institucion',
                //'f.id AS word',
                // 'g.id AS excel',
                //'h.id AS powerpoint',
                'p.domina_escritura_braile',
                'p.domina_lenguaje_de_senas',
                'p.habla_otro_idioma',
                'p.jefe_de_hogar',
                'p.numero_hijos_menos_18',
                'p.numero_hijos_mas_18',
                'p.numero_personas_hogar',
                'p.numero_dependientes_menos_18',
                'p.numero_dependientes_mas_18',
                'p.numero_estudiantes_menos_18',
                'p.numero_estudiantes_mas_18',
                'p.numero_personas_discapacidad_menos_18',
                'p.numero_personas_discapacidad_mas_18',
                'p.reciben_atencion_profesional',
                'p.necesitaayudaambito',
                'p.le_gustaria_estudiar',
                //'i.id AS queGustariaEstudiar',
                'p.educacion_especial',
                'p.institucion_especial',
                'p.practicadeporte',
                //'j.id AS queDeportePractica',
                'p.gustariapracticardeporte',
                //'k.id AS queDeporteGustariaPractica',
                'p.actividadcultural',
                'l.id AS cualActividadCultural',
                'p.gustariaactividadcultural',
                //'m.id AS queActividadCulturalGustaria',
                'p.tipoempresa'
            )
            ->leftJoin('personas_discapacidades as a', 'a.id',  '=', 'p.personas_discapacidad_id')
            ->leftJoin('laborales_inactivos as b', 'b.id', '=', 'p.laborales_inactivo_id')
            ->leftJoin('grados_instrucciones as c', 'c.id', '=', 'p.grados_instruccion_id')
            /*          ->leftJoin('p.areaOMencionId', 'd')
            ->leftJoin('p.dominioDeWordId', 'f')
            ->leftJoin('p.dominioDeExcelId', 'g') 
            ->leftJoin('p.dominioDePowerpointId', 'h')
            ->leftJoin('p.queGustariaEstudiar', 'i')
            ->leftJoin('p.queDeportePractica', 'j')
            ->leftJoin('p.queDeporteGustariaPractica', 'k')*/
            ->leftJoin('tipo_actividadcultural as l', 'l.id', '=', 'p.actividad_cultural_id')
            //->leftJoin('p.queActividadCulturalGustaria', 'm')
            ->where('a.id', $id)
            ->get();

        return response()->json($data);
    }


    public function storeInfobasica(Request $request)
    {
        $cedula = $request->input('cedula');
        $tipoCedulaId = data_get($request->input('tipocedula'), 'id') ?? $request->input('tipos_cedula_id');
        $pcdId = $request->input('id');

        if (!empty($cedula)) {
            $duplicateQuery = PersonasDiscapacidade::query()
                ->whereNull('deleted_at')
                ->where('cedula', $cedula);

            // En este sistema la verificación de duplicado se hace por (tipo_cedula, cedula)
            // para evitar choques entre documentos de distinto tipo.
            if (!empty($tipoCedulaId)) {
                $duplicateQuery->where('tipos_cedula_id', $tipoCedulaId);
            }

            if (!empty($pcdId)) {
                $duplicateQuery->where('id', '!=', $pcdId);
            }

            if ($duplicateQuery->exists()) {
                return response()->json(
                    [[
                        'mensajeTipo' => 'alert alert-danger',
                        'mensaje' => [
                            'msg' => 'Ya existe un PCD registrado con esa cédula',
                        ],
                    ]],
                    HttpResponse::HTTP_CONFLICT
                );
            }
        }

        $userData = [
            'tipo_registro'                             =>   ($request->propietario) ? $request->propietario : null,
            'tipos_cedula_id'                           =>   ($request->tipocedula) ? ($request->tipocedula['id'] ?? null) : null,
            'sexo_id'                                   =>   ($request->sexo) ? ($request->sexo['id'] ?? null) : null,
            'carnet_patria'                             =>   ($request->carnetpatria) ? $request->carnetpatria : null,
            'asic'                                      =>   ($request->asic) ? $request->asic : null,
            'iccd'                                      =>   ($request->iccd) ? $request->iccd : null,
            'registro_medico'                           =>   ($request->registromedico) ? $request->registromedico : null,
            'serial'                                    =>   ($request->serial) ? $request->serial : null,
            'calificada'                                =>   ($request->calificada) ? $request->calificada : null,
            'condicionCalle'                            =>   ($request->condicioncalle) ? $request->condicioncalle : null,
            'bonojose'                                  =>   ($request->bonojose) ? $request->bonojose : null,
            'viveen'                                    =>   ($request->viveEn) ? $request->viveEn : null,
            'crp'                                       =>   ($request->crp) ? $request->crp : null,
            'albergues'                                 =>   ($request->albergues) ? $request->albergues : null,
            'adulto_mayor'                              =>   ($request->adulto_mayor) ? $request->adulto_mayor : null,
            'embarazada'                                =>   ($request->embarazada) ? $request->embarazada : null,
            'encamado'                                  =>   ($request->encamado) ? $request->encamado : null,
            'semanasgestacion'                          =>   ($request->semanasgestacion) ? $request->semanasgestacion : null,
            'privada'                                   =>   ($request->privada) ? $request->privada : null,
            'miliciano'                                 =>   ($request->miliciano) ? $request->miliciano : null,
            'cedula'                                    =>   ($request->cedula) ? $request->cedula : null,
            'nombres'                                   =>   ($request->nombres) ? $request->nombres : null,
            'apellidos'                                 =>   ($request->apellidos) ? $request->apellidos : null,
            'fecha_nacimiento'                          =>   ($request->fechanacimiento) ? $request->fechanacimiento : null,
            'telefono1'                                 =>   ($request->telefonolocal) ? $request->telefonolocal : null,
            'telefono2'                                 =>   ($request->telefonocelular) ? $request->telefonocelular : null,
            'correo_electronico'                        =>   ($request->email) ? $request->email : null,
            'estados_civil_id'                          =>   ($request->estadocivil) ? ($request->estadocivil['id'] ?? null) : null,
            'pertenece_etnia'                           =>   ($request->etnia) ? $request->etnia : null,
            'cualetnia'                                 =>   ($request->cualetnia) ? $request->cualetnia : null,
            'tiene_hijos'                               =>   ($request->tienehijos) ? (is_array($request->tienehijos) ? ($request->tienehijos['id'] ?? null) : $request->tienehijos) : null,
            'tiposangre'                                =>   ($request->tiposangre) ? $request->tiposangre : null,
            'paisnacimiento_id'                         =>   ($request->pais) ? ($request->pais['id'] ?? null) : null,
            'estado_nacimiento_id'                      =>   ($request->estado) ? ($request->estado['id'] ?? null) : null,
            'municipio_nacimiento_id'                   =>   ($request->municipio) ? ($request->municipio['id'] ?? null) : null,
            'parroquia_nacimiento_id'                   =>   ($request->parroquia) ? ($request->parroquia['id'] ?? null) : null,
            'sector_nacimiento_id'                      =>   ($request->sector) ? ($request->sector['id'] ?? null) : null,
            'fenotipo_id'                               =>   ($request->fenotipo) ? ($request->fenotipo['id'] ?? null) : null,
            'genero_id'                                 =>   ($request->genero) ? ($request->genero['id'] ?? null) : null,
            'motivoNoCalifica'                          =>   ($request->motivocalifica) ? $request->motivocalifica : null,
            'observacion'                               =>   ($request->observacion) ? $request->observacion : null,
            'folio_partida_nacimiento_representado'     =>   ($request->nrofolio) ? $request->nrofolio : null, 
        ];

        $auditFields = [];
        $isNew = empty($request->id);

        if ($isNew) {
            $auditFields['created_by'] = $this->getDisplayUserName();
        } else {
            $auditFields['updated_by'] = $this->getDisplayUserName();
        }

        $resultado = PersonasDiscapacidade::updateOrCreate(
            ['id' => $request->id],
            array_merge($userData, $auditFields)
        );


        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $resultado->id,
                ]
            ]
        ]);
    }



    public function show(User $user)
    {
        abort_if(Gate::denies('user_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new UserResource($user->load(['roles', 'country', 'state', 'municipality', 'position', 'parishe']));
    }

    public function update(Request $request)
    {
        $cedula = $request->input('cedula');
        $tipoCedulaId = data_get($request->input('tipocedula'), 'id') ?? $request->input('tipos_cedula_id');
        $pcdId = $request->input('id');

        if (!empty($cedula)) {
            $duplicateQuery = PersonasDiscapacidade::query()
                ->whereNull('deleted_at')
                ->where('cedula', $cedula);

            if (!empty($tipoCedulaId)) {
                $duplicateQuery->where('tipos_cedula_id', $tipoCedulaId);
            }

            if (!empty($pcdId)) {
                $duplicateQuery->where('id', '!=', $pcdId);
            }

            if ($duplicateQuery->exists()) {
                return response()->json(
                    [[
                        'mensajeTipo' => 'alert alert-danger',
                        'mensaje' => [
                            'msg' => 'Ya existe un PCD registrado con esa cédula',
                        ],
                    ]],
                    HttpResponse::HTTP_CONFLICT
                );
            }
        }

        $userData = [
            //accesibilidad
            'adulto_mayor'                              =>   ($request->adulto_mayor) ? $request->adulto_mayor : null,
            'albergues'                                 =>   ($request->albergues) ? $request->albergues : null,
            //alergia
            'apellidos'                                 =>   ($request->apellidos) ? $request->apellidos : null,
            'asic'                                      =>   ($request->asic) ? $request->asic : null,
            'bonojose'                                  =>   ($request->bonojose) ? $request->bonojose : null,
            'calificada'                                =>   ($request->calificada) ? $request->calificada : null,
            'carnet_patria'                             =>   ($request->carnetpatria) ? $request->carnetpatria : null,
            'cedula'                                    =>   ($request->cedula) ? $request->cedula : null,
            'condicionCalle'                            =>   ($request->condicioncalle) ? $request->condicioncalle : null,
            'correo_electronico'                        =>   ($request->email) ? $request->email : null,
            'crp'                                       =>   ($request->crp) ? $request->crp : null,
            'embarazada'                                =>   ($request->embarazada) ? $request->embarazada : null,
            'encamado'                                  =>   ($request->encamado) ? $request->encamado : null,
            'estado_nacimiento_id'                      =>   ($request->estado) ? $this->extractId($request->estado) : null,
            'estados_civil_id'                          =>   ($request->estadocivil) ? $this->extractId($request->estadocivil) : null,
            'etnia_id'                                  =>   ($request->cualetnia) ? $this->extractId($request->cualetnia) : null,
            'fecha_nacimiento'                          =>   ($request->fechanacimiento) ? $request->fechanacimiento : null,
            'folio_partida_nacimiento_representado'     =>   ($request->nrofolio) ? $request->nrofolio : null,
            'genero_id'                                 =>   ($request->genero) ? $this->extractId($request->genero) : null,
            'iccd'                                      =>   ($request->iccd) ? $request->asic : null,
            'miliciano'                                 =>   ($request->miliciano) ? $request->miliciano : null,
            'motivoNoCalifica'                          =>   ($request->motivocalifica) ? $request->motivocalifica : null,
            'municipio_nacimiento_id'                   =>   ($request->municipio) ? $this->extractId($request->municipio) : null,
            'nombres'                                   =>   ($request->nombres) ? $request->nombres : null,
            'observacion'                               =>   ($request->observacion) ? $request->observacion : null,
            'paisnacimiento_id'                         =>   ($request->pais) ? $this->extractId($request->pais) : null,
            'parroquia_nacimiento_id'                   =>   ($request->parroquia) ? $this->extractId($request->parroquia) : null,
            'pertenece_etnia'                           =>   ($request->etnia) ? $request->etnia : null,
            'privada'                                   =>   ($request->privada) ? $request->privada : null,
            'registro_medico'                           =>   ($request->registromedico) ? $request->registromedico : null,
            'sector_nacimiento_id'                      =>   ($request->sector) ? $this->extractId($request->sector) : null,
            'semanasgestacion'                          =>   ($request->semanasgestacion) ? $request->semanasgestacion : null,
            'serial'                                    =>   ($request->serial) ? $request->serial : null,
            'sexo_id'                                   =>   ($request->sexo) ? $this->extractId($request->sexo) : null,
            'telefono1'                                 =>   ($request->telefonolocal) ? $request->telefonolocal : null,
            'telefono2'                                 =>   ($request->telefonocelular) ? $request->telefonocelular : null,
            'tiene_hijos'                               =>   ($request->tienehijos) ? $this->extractId($request->tienehijos) : null,
            'tipo_registro'                             =>   ($request->propietario) ? $request->propietario : null,
            'tipos_cedula_id'                           =>   ($request->tipocedula) ? $this->extractId($request->tipocedula) : null,
            'updated_by'                                =>   $this->getDisplayUserName(),
            'viveen'                                    =>   ($request->viveEn) ? $request->viveEn : null,
        ];


        
        $pcd = PersonasDiscapacidade::find($request->id);

        if ($pcd) {
            $pcd->update($userData);
            
            $resultado = $pcd->save();
            
        } 

        $email = $request->email ? trim((string) $request->email) : null;
        $cedula = $request->cedula ? (string) $request->cedula : null;

        $existingUserQuery = DB::table('fos_user')
            ->where('persona_discapacidad_id', $request->id);

        if (!empty($email)) {
            $existingUserQuery->orWhere('email', $email)
                ->orWhere('email_canonical', $email)
                ->orWhere('username', $email)
                ->orWhere('username_canonical', $email);
        }

        if (!empty($cedula)) {
            $existingUserQuery->orWhere('cedula', $cedula)
                ->orWhere('username', $cedula);
        }

        $existingUser = $existingUserQuery->first();

        $user = false;

        if ($existingUser) {
            DB::table('fos_user')
                ->where('id', $existingUser->id)
                ->update([
                    "first_name" => ($request->nombres) ? $request->nombres : null,
                    "last_name" => ($request->apellidos) ? $request->apellidos : null,
                    "email" => $email,
                    "cedula" => $cedula,
                    "id_estado" => ($request->estado) ? $request->estado['id'] : null,
                    "municipality_id" => ($request->municipio) ? $request->municipio['id'] : null,
                    "parishe_id" => ($request->parroquia) ? $request->parroquia['id'] : null,
                    "role_id" => 26,
                    "enabled" => 1,
                    "persona_discapacidad_id" => $request->id,
                ]);

            $user = true;
        } else {
            $password = $this->generarPassword();
            $username = $email ?: $cedula;

            $user = DB::table('fos_user')->insert([
                                                    "first_name"                    => ($request->nombres) ? $request->nombres : null,             
                                                    "last_name"                     => ($request->apellidos) ? $request->apellidos : null,              
                                                    "email"                         => $email,
                                                    "cedula"                        => $cedula,
                                                    "position_id"                   => $request->cargo_representante_legal,             
                                                    "id_estado"                     => ($request->estado) ? $request->estado['id'] : null,             
                                                    "municipality_id"               => ($request->municipio) ? $request->municipio['id'] : null,      
                                                    "parishe_id"                    => ($request->parroquia) ? $request->parroquia['id'] : null,           
                                                    "colour"                        => '#D22330',              
                                                    "providence_administrative"     => '',
                                                    "inspection_unit_id"            => NULL,      
                                                    "country_id"                    => 1,      
                                                    "role_id"                       => 26,
                                                    "roles"                         => 'NULL',
                                                    "enabled"                       => 1,
                                                    "username"                      => $username,
                                                    "username_canonical"            => $username.rand(1,100),
                                                    "email_canonical"               => $email ? (rand(1,100).$email) : null,
                                                    "password"                      => '$2y$10$1mqtnVFQ8eBTLskpu/BJNuW6dvdcohnoWRFu33ejKjV4ph7azA90y',//$password,
                                                    "empresa_id"                    => NULL,
                                                    "persona_discapacidad_id"       => $request->id
                                                ]);
        }

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $request->id,
                    'pcd_user' => $user
                ]
            ]
        ]);
       
    }

    private function generarPassword()
    {
        $str = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890";
        $password = "";
        for ($i = 0; $i < 6; $i++) {
            $password .= substr($str, rand(0, 62), 1);
        }
        return $password;
    }

    /**
     * Almacena una nueva persona con discapacidad
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            
            $persona = new PersonasDiscapacidade();
            $persona->cedula = $request->cedula;
            $persona->tipos_cedula_id = $request->tipocedula['id'];
            $persona->nombres = $request->nombres;
            $persona->apellidos = $request->apellidos;
            $persona->fecha_nacimiento = $request->fechanacimiento;
            $persona->pais_nacimiento_id = $request->pais['id'];
            $persona->estado_nacimiento_id = $request->estado['id'] ?? null;
            $persona->municipio_nacimiento_id = $request->municipio['id'] ?? null;
            $persona->parroquia_nacimiento_id = $request->parroquia['id'] ?? null;
            $persona->sector_nacimiento_id = $request->sector['id'] ?? null;
            $persona->created_by = $this->getDisplayUserName();
            $persona->save();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Persona registrada exitosamente', 'data' => $persona]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Error al registrar persona: ' . $e->getMessage()], 500);
        }
    }

    public function datosycaracteristicas(Request $request)
    {
        $pcd = PersonasDiscapacidade::find($request->id);

        $getId = function ($value) {
            if (is_array($value) && isset($value['id'])) {
                return $value['id'];
            }
            if (is_numeric($value)) {
                return $value;
            }
            return null;
        };

        $alergiasInput = $request->input('alergia');
        $alergiasIds = [];
        if (is_array($alergiasInput)) {
            foreach ($alergiasInput as $item) {
                $id = $getId($item);
                if ($id !== null) {
                    $alergiasIds[] = $id;
                }
            }
        }
        $pcd->alergias()->sync(array_values(array_unique($alergiasIds)));
 
        $userData = [
            'colorcabello'                  =>   $getId($request->colorcabello),
            'colorojo'                      =>   $getId($request->colorojos),
            'estatura'                      =>   $request->estatura,
            'peso'                          =>   $request->peso,
            'fenotipo_id'                   =>   $getId($request->fenotipo),
            'tipocabello'                   =>   $getId($request->tipocabello),
            'tiposangre'                    =>   $getId($request->tiposangre),
        ];

        

        if($pcd){
            $pcd->update($userData);
            $resultado = $pcd->save();
        }
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $request->id,
                ]
            ]
        ]);
    }

    public function direccion(Request $request)
    {
        $pcd = PersonasDiscapacidade::find($request->id);
        
        if($pcd){
            try {
                // Validar y eliminar duplicados antes de sincronizar
                $centrosaludIds = isset($request['centrosalud']) && is_array($request['centrosalud']) 
                    ? array_unique(array_column($request['centrosalud'], 'id')) 
                    : [];
                $pcd->tipocentrosalud()->sync($centrosaludIds);

                $procedenciaaguaIds = isset($request['procedenciaagua']) && is_array($request['procedenciaagua']) 
                    ? array_unique(array_column($request['procedenciaagua'], 'id')) 
                    : [];
                $pcd->tipoprocedenciaaguas()->sync($procedenciaaguaIds);

                $procedenciaelectricidadIds = isset($request['procedenciaelectricidad']) && is_array($request['procedenciaelectricidad']) 
                    ? array_unique(array_column($request['procedenciaelectricidad'], 'id')) 
                    : [];
                $pcd->tipoprocedenciaelectricidads()->sync($procedenciaelectricidadIds);

                $residuosfecalesIds = isset($request['residuosfecales']) && is_array($request['residuosfecales']) 
                    ? array_unique(array_column($request['residuosfecales'], 'id')) 
                    : [];
                $pcd->tiporesiduos()->sync($residuosfecalesIds);

                // Validar especialmente tiposervicios para evitar duplicados
                $serviciosIds = isset($request['servicios']) && is_array($request['servicios']) 
                    ? array_unique(array_filter(array_column($request['servicios'], 'id'))) 
                    : [];
                
                // Verificar que no haya duplicados antes de hacer sync
                if (count($serviciosIds) !== count(array_unique($serviciosIds))) {
                    \Log::warning('Array de servicios contiene duplicados en PersonaDiscapacidadApiController::direccion', [
                        'persona_id' => $request->id,
                        'servicios_ids' => $serviciosIds
                    ]);
                    $serviciosIds = array_unique($serviciosIds);
                }
                
                $pcd->tiposervicios()->sync($serviciosIds);

                $tipoviaIds = isset($request['tipovia']) && is_array($request['tipovia']) 
                    ? array_unique(array_column($request['tipovia'], 'id')) 
                    : [];
                $pcd->tipovias()->sync($tipoviaIds);
            } catch (\Illuminate\Database\QueryException $e) {
                // Si es un error de duplicado, intentar sincronizar de nuevo eliminando duplicados
                if ($e->getCode() == 23000 && strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    \Log::warning('Error de duplicado detectado, intentando limpiar y re-sincronizar', [
                        'persona_id' => $request->id,
                        'error' => $e->getMessage()
                    ]);
                    
                    // Limpiar relaciones existentes y volver a sincronizar
                    try {
                        $serviciosIds = isset($request['servicios']) && is_array($request['servicios']) 
                            ? array_unique(array_filter(array_column($request['servicios'], 'id'))) 
                            : [];
                        $pcd->tiposervicios()->detach(); // Eliminar todas las relaciones primero
                        $pcd->tiposervicios()->sync($serviciosIds); // Sincronizar de nuevo
                    } catch (\Exception $e2) {
                        \Log::error('Error al re-sincronizar tiposervicios después de error de duplicado', [
                            'persona_id' => $request->id,
                            'error' => $e2->getMessage()
                        ]);
                        throw $e2;
                    }
                } else {
                    throw $e;
                }
            }


            $userData = [
                'tiene_accesibilidad'   =>   $request->accesibilidad,
                'av_o_calle'            =>   $request->avcalle,
                'edif_o_casa'           =>   $request->edifcasa,
                'inspeccion'            =>   $request->inspeccion,
                'condicionriesgo'       =>   ($request->condicionderiesgo) ? $request->condicionderiesgo['id'] : null,
                'estado_id'             =>   ($request->estadodireccion) ? $request->estadodireccion['id'] : null,
                'municipio_id'          =>   ($request->municipiodireccion) ? $request->municipiodireccion['id'] : null,
                'paisdireccion_id'      =>   ($request->paisdireccion) ? $request->paisdireccion['id'] : null,
                'parroquia_id'          =>   ($request->parroquiadireccion) ? $request->parroquiadireccion['id'] : null,
                'sector_id'             =>   ($request->sectordireccion) ? $request->sectordireccion['id'] : null,
                'tipo_tenencia_id'      =>   ($request->tenencia) ? $request->tenencia['id'] : null,
                'tipo_vivienda_id'      =>   ($request->tipovivienda) ? $request->tipovivienda['id'] : null,
                'tipo_zona_id'          =>   ($request->tipozona) ? $request->tipozona['id'] : null,
            ];

            
        
            $pcd->update($userData);
            $pcd->save();
        }
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $request->id,
                ]
            ]
        ]);
    }

    public function representante(Request $request)
    {
        $pcd = PersonasDiscapacidade::find($request->id);
 
        $userData = [
            'nombres_representante'             =>   $request->nombresrepresentante,
            'apellidos_representante'           =>   $request->apellidosrepresentantes,
            'emailrepresentante'                =>   $request->emailrepresentante,
            'direccionrepresentante'            =>   $request->direccionrepresentante,
            'representante'                     =>   ($request->representante)  ? 1 : 0,
            'telefonorepresentante'             =>   $request->telefonolocalrepresentante,
            'cuidador'                          =>   ($request->cuidador) ? 1 : 0,
            'partida_nacimiento_representado'   =>   $request->nropartida,
            'tutor'                             =>   ($request->tutor)  ? 1 : 0,
            'cedula_representante'              =>   $request->cedularepresentante
        ];

        if($pcd){
            $pcd->update($userData);
            $pcd->save();
        }
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro de Representante Actualizado',
                    'id' => $request->id,
                ]
            ]
        ]);
    }

    
    public function discapacidades(Request $request)
    {
        $pcd = PersonasDiscapacidade::find($request->id);
    
        // Verificar si 'alergia' está presente y es un array
        if (isset($request['alergia']) && is_array($request['alergia'])) {
            $pcd->alergias()->sync(
                array_column($request['alergia'], 'id')
            );
        }
    
        $userData = [
            'colorcabello'                  =>   ($request->colorcabello) ? $request->colorcabello['id'] : null,
            'colorojo'                      =>   ($request->colorojos) ? $request->colorojos['id'] : null,
            'estatura'                      =>   $request->estatura,
            'peso'                          =>   $request->peso,
            'fenotipo_id'                   =>   ($request->fenotipo) ? $request->fenotipo['id'] : null,
            'tipocabello'                   =>   ($request->tipocabello) ? $request->tipocabello['id'] : null,
            'tiposangre'                    =>   ($request->tiposangre) ? $request->tiposangre['id'] : null,
        ];
    
        if ($pcd) {
            $pcd->update($userData);
            $resultado = $pcd->save();
        }
    
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $request->id,
                ]
            ]
        ]);
    }


    public function atencionMedica(Request $request)
    {
        $pcd = PersonasDiscapacidade::find($request->id);

        $pcd->alergias()->sync(
            array_column($request['alergia'], 'id')
        );
 
        $userData = [
            'colorcabello'                  =>   ($request->colorcabello) ? $request->colorcabello['id'] : null,
            'colorojo'                      =>   ($request->colorojos) ? $request->colorojos['id'] : null ,
            'estatura'                      =>   $request->estatura,
            'peso'                          =>   $request->peso,
            'fenotipo_id'                   =>   ($request->fenotipo) ? $request->fenotipo['id'] : null,
            'tipocabello'                   =>   ($request->tipocabello) ? $request->tipocabello['id'] : null,
            'tiposangre'                    =>   ($request->tiposangre) ? $request->tiposangre['id'] : null,
        ];

        

        if($pcd){
            $pcd->update($userData);
            $resultado = $pcd->save();
        }
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $request->id,
                ]
            ]
        ]);
    }

    public function situacionLaboral(Request $request)
    {
        $pcd = PersonasDiscapacidade::find($request->id);

        $pcd->alergias()->sync(
            array_column($request['alergia'], 'id')
        );
 
        $userData = [
            'colorcabello'                  =>   ($request->colorcabello) ? $request->colorcabello['id'] : null,
            'colorojo'                      =>   ($request->colorojos) ? $request->colorojos['id'] : null ,
            'estatura'                      =>   $request->estatura,
            'peso'                          =>   $request->peso,
            'fenotipo_id'                   =>   ($request->fenotipo) ? $request->fenotipo['id'] : null,
            'tipocabello'                   =>   ($request->tipocabello) ? $request->tipocabello['id'] : null,
            'tiposangre'                    =>   ($request->tiposangre) ? $request->tiposangre['id'] : null,
        ];

        

        if($pcd){
            $pcd->update($userData);
            $resultado = $pcd->save();
        }
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $request->id,
                ]
            ]
        ]);
    }

    public function actividadAcademica(Request $request)
    {
        $pcd = PersonasDiscapacidade::find($request->id);

        $pcd->alergias()->sync(
            array_column($request['alergia'], 'id')
        );
 
        $userData = [
            'colorcabello'                  =>   ($request->colorcabello) ? $request->colorcabello['id'] : null,
            'colorojo'                      =>   ($request->colorojos) ? $request->colorojos['id'] : null ,
            'estatura'                      =>   $request->estatura,
            'peso'                          =>   $request->peso,
            'fenotipo_id'                   =>   ($request->fenotipo) ? $request->fenotipo['id'] : null,
            'tipocabello'                   =>   ($request->tipocabello) ? $request->tipocabello['id'] : null,
            'tiposangre'                    =>   ($request->tiposangre) ? $request->tiposangre['id'] : null,
        ];

        

        if($pcd){
            $pcd->update($userData);
            $resultado = $pcd->save();
        }
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $request->id,
                ]
            ]
        ]);
    }

    public function grupoFamiliar(Request $request)
    {
        $pcd = PersonasDiscapacidade::find($request->id);

        $pcd->alergias()->sync(
            array_column($request['alergia'], 'id')
        );
 
        $userData = [
            'colorcabello'                  =>   ($request->colorcabello) ? $request->colorcabello['id'] : null,
            'colorojo'                      =>   ($request->colorojos) ? $request->colorojos['id'] : null ,
            'estatura'                      =>   $request->estatura,
            'peso'                          =>   $request->peso,
            'fenotipo_id'                   =>   ($request->fenotipo) ? $request->fenotipo['id'] : null,
            'tipocabello'                   =>   ($request->tipocabello) ? $request->tipocabello['id'] : null,
            'tiposangre'                    =>   ($request->tiposangre) ? $request->tiposangre['id'] : null,
        ];

        

        if($pcd){
            $pcd->update($userData);
            $resultado = $pcd->save();
        }
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $request->id,
                ]
            ]
        ]);
    }

    public function destroy($id = null)
    {
        $personasDiscapacidade = PersonasDiscapacidade::findOrFail($id);
        
        try {
            DB::beginTransaction();
            
            // Eliminar registros asociados en tablas que existen
            DB::table('personas_discapacidades_tipos_discapacidades')->where('personas_discapacidad_id', $id)->delete();
            DB::table('personas_actividad_limitadas')->where('personas_discapacidad_id', $id)->delete();
            DB::table('personas_misiones')->where('personas_discapacidad_id', $id)->delete();
            DB::table('personas_discapacidad_documentos')->where('personadiscapacidad_id', $id)->delete();
            
            // Eliminar el registro principal (soft delete)
            $personasDiscapacidade->delete();
            
            DB::commit();

            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-success',
                    'mensaje' => [
                        'msg' => 'Registro y datos asociados eliminados correctamente',
                        'id' => $id,
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'Error al eliminar: ' . $e->getMessage(),
                        'id' => $id,
                    ]
                ]
            ], 500);
        }
    }


    

    

    /**
     * Actualiza la información básica de una persona
     */
    /* public function update(Request $request)
    {
        try {
            DB::beginTransaction();
            
            $persona = PersonasDiscapacidade::findOrFail($request->id);
            $persona->cedula = $request->cedula;
            $persona->tipos_cedula_id = $request->tipocedula['id'];
            $persona->nombres = $request->nombres;
            $persona->apellidos = $request->apellidos;
            $persona->fecha_nacimiento = $request->fechanacimiento;
            $persona->updated_by = $this->getDisplayUserName();
            $persona->save();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Información actualizada exitosamente']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Error al actualizar información: ' . $e->getMessage()], 500);
        }
    } */

    /**
     * Actualiza los datos y características de la persona
     */
    public function updateDatosCaracteristicas(Request $request)
    {
        try {
            DB::beginTransaction();
            
            $persona = PersonasDiscapacidade::findOrFail($request->id);
            $persona->estado_civil_id = $request->estadocivil['id'] ?? null;
            $persona->telefono_local = $request->telefonolocal;
            $persona->telefono_celular = $request->telefonocelular;
            $persona->email = $request->email;
            $persona->updated_by = $this->getDisplayUserName();
            $persona->save();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Características actualizadas exitosamente']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Error al actualizar características: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Actualiza la dirección de la persona
     */
    public function updateDireccion(Request $request)
    {
        try {
            DB::beginTransaction();
            
            $persona = PersonasDiscapacidade::findOrFail($request->id);
            $persona->pais_residencia_id = $request->paisdireccion;
            $persona->estado_residencia_id = $request->estadodireccion;
            $persona->municipio_residencia_id = $request->municipiodireccion;
            $persona->parroquia_residencia_id = $request->parroquiadireccion;
            $persona->sector_residencia_id = $request->sectordireccion;
            $persona->avenida_calle = $request->avcalle;
            $persona->edificio_casa = $request->edifcasa;
            $persona->updated_by = $this->getDisplayUserName();
            $persona->save();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Dirección actualizada exitosamente']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Error al actualizar dirección: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Actualiza la información del representante
     */
    public function updateRepresentante(Request $request)
    {
        try {
            DB::beginTransaction();
            
            $persona = PersonasDiscapacidade::findOrFail($request->id);
            $persona->cedula_representante = $request->cedularepresentante;
            $persona->nombres_representante = $request->nombresrepresentante;
            $persona->apellidos_representante = $request->apellidosrepresentantes;
            $persona->telefono_representante = $request->telefonolocalrepresentante;
            $persona->email_representante = $request->emailrepresentante;
            $persona->direccion_representante = $request->direccionrepresentante;
            $persona->updated_by = $this->getDisplayUserName();
            $persona->save();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Información del representante actualizada exitosamente']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Error al actualizar información del representante: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Actualiza las discapacidades de la persona
     */
    public function updateDiscapacidades(Request $request)
    {
        try {
            DB::beginTransaction();
            
            $persona = PersonasDiscapacidade::findOrFail($request->id);
            
            // Eliminar discapacidades anteriores
            DB::table('personas_discapacidades_tipos_discapacidades')
                ->where('personas_discapacidad_id', $request->id)
                ->delete();

            // Insertar nuevas discapacidades
            foreach ($request->discapacidades as $discapacidad) {
                DB::table('personas_discapacidades_tipos_discapacidades')->insert([
                    'personas_discapacidad_id' => $request->id,
                    'tipos_discapacidad_id' => $discapacidad['idTipoDiscapacidadId'],
                    'causa_discapacidad_id' => $discapacidad['idCausaDiscapacidad'],
                    'nivel_dependencia' => $discapacidad['idNivelDependencia'],
                    'tipos_discapacidad_general_id' => $discapacidad['idDiscapacidadGeneral'],
                    'tipos_discapacidad_especifica_id' => $discapacidad['idDiscapacidadEspecifica'],
                    'created_at' => now(),
                        'created_by' => $this->getDisplayUserName()
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Discapacidades actualizadas exitosamente']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Error al actualizar discapacidades: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Obtiene la información básica de una persona
     */
    public function getInformacionBasica($id)
    {
        try {
            $persona = DB::table('personas_discapacidades as p')
                ->select(
                    'p.*',
                    'tc.id as TipoCedula',
                    'p.cedula as Cedula',
                    'p.nombres as Nombres',
                    'p.apellidos as Apellidos',
                    DB::raw('DATE_FORMAT(p.fecha_nacimiento, "%m/%d/%Y") as FechaNacimiento'),
                    'pn.id as Pais',
                    'en.id as EstadoNacimiento',
                    'mn.id as MunicipioNacimiento',
                    'prn.id as ParroquiaNacimiento',
                    'sn.id as SectorNacimiento'
                )
                ->leftJoin('tipos_cedulas as tc', 'p.tipos_cedula_id', '=', 'tc.id')
                ->leftJoin('paises as pn', 'p.pais_nacimiento_id', '=', 'pn.id')
                ->leftJoin('estados as en', 'p.estado_nacimiento_id', '=', 'en.id')
                ->leftJoin('municipios as mn', 'p.municipio_nacimiento_id', '=', 'mn.id')
                ->leftJoin('parroquias as prn', 'p.parroquia_nacimiento_id', '=', 'prn.id')
                ->leftJoin('sectores as sn', 'p.sector_nacimiento_id', '=', 'sn.id')
                ->where('p.id', $id)
                ->first();

            return response()->json([$persona]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al obtener información: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Busca personas por criterio
     */
    /* public function search($search)
    {
        try {
            $personas = DB::table('personas_discapacidades as p')
                ->select(
                    'p.id as Id',
                    'p.cedula as DocNro',
                    'tc.nombre as Tipo Doc',
                    'p.nombres as Nombres',
                    'p.apellidos as Apellidos'
                )
                ->leftJoin('tipos_cedulas as tc', 'p.tipos_cedula_id', '=', 'tc.id')
                ->where('p.cedula', 'LIKE', "%$search%")
                ->orWhere('p.nombres', 'LIKE', "%$search%")
                ->orWhere('p.apellidos', 'LIKE', "%$search%")
                ->whereNull('p.deleted_at')
                ->get();

            return response()->json($personas);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error en la búsqueda: ' . $e->getMessage()], 500);
        }
    } */

    /**
     * Almacena las actividades limitadas de una persona
     */
    public function storeActividadesLimitadas(Request $request)
    {
        try {
            DB::beginTransaction();

            $idPersona = $request->input('id');
            if (!$idPersona) {
                throw new \InvalidArgumentException('El campo id es obligatorio');
            }

            // Normalizar entrada desde el frontend (Angular): puede venir como actividadesLimitadas
            $actividadesLimitadas = $request->input('actividadesLimitadas', $request->input('actividades', []));
            $ayudaTecnica = $request->input('ayudatecnica', []);
            $ayudaTecnicaQueRequiere = $request->input('ayudatecnicaquerequiere', []);
            $asistenciaAnimal = $request->input('asistenciaanimal', []);

            // Actualizar flags en la persona (necesita/requiere ayuda técnica) si vienen en el request
            $updatesPersona = [];
            if ($request->has('necesitaayuda')) {
                $updatesPersona['utiliza_ayuda_tecnica'] = $request->boolean('necesitaayuda') ? 1 : 0;
            }
            if ($request->has('requieredonaciontecnica')) {
                $updatesPersona['requiere_ayuda_tecnica'] = $request->boolean('requieredonaciontecnica') ? 1 : 0;
            }
            if (!empty($updatesPersona)) {
                $updatesPersona['updated_at'] = now();
                DB::table('personas_discapacidades')->where('id', $idPersona)->update($updatesPersona);
            }

            // Determinar si es actualización o registro nuevo (antes de borrar)
            $hayRegistrosPrevios = DB::table('personas_actividad_limitadas')
                    ->where('personas_discapacidad_id', $idPersona)
                    ->exists()
                || DB::table('personadiscapacidad_tipoayudastecnicas')
                    ->where('personadiscapacidadId', $idPersona)
                    ->exists()
                || DB::table('personadiscapacidad_tipoayudastecnicasquerequiere')
                    ->where('personadiscapacidadId', $idPersona)
                    ->exists()
                || DB::table('personadiscapacidad_asistencia_animales')
                    ->where('personadiscapacidadId', $idPersona)
                    ->exists();

            // Reemplazar Actividades Limitadas
            DB::table('personas_actividad_limitadas')
                ->where('personas_discapacidad_id', $idPersona)
                ->delete();

            if (is_array($actividadesLimitadas)) {
                foreach ($actividadesLimitadas as $actividad) {
                    if (isset($actividad['id'])) {
                        DB::table('personas_actividad_limitadas')->insert([
                            'personas_discapacidad_id' => $idPersona,
                            'actividad_limitada_id' => $actividad['id'],
                            'created_at' => now(),
                            'created_by' => $this->getDisplayUserName()
                        ]);
                    }
                }
            }

            // Reemplazar Ayuda Técnica que utiliza
            DB::table('personadiscapacidad_tipoayudastecnicas')
                ->where('personadiscapacidadId', $idPersona)
                ->delete();

            if (is_array($ayudaTecnica)) {
                foreach ($ayudaTecnica as $ayuda) {
                    if (isset($ayuda['id'])) {
                        DB::table('personadiscapacidad_tipoayudastecnicas')->insert([
                            'personadiscapacidadId' => $idPersona,
                            'tipoayudadId' => $ayuda['id']
                        ]);
                    }
                }
            }

            // Reemplazar Ayuda Técnica que requiere
            DB::table('personadiscapacidad_tipoayudastecnicasquerequiere')
                ->where('personadiscapacidadId', $idPersona)
                ->delete();

            if (is_array($ayudaTecnicaQueRequiere)) {
                foreach ($ayudaTecnicaQueRequiere as $ayudaReq) {
                    if (isset($ayudaReq['id'])) {
                        DB::table('personadiscapacidad_tipoayudastecnicasquerequiere')->insert([
                            'personadiscapacidadId' => $idPersona,
                            'tipoayudadIdquerequiere' => $ayudaReq['id']
                        ]);
                    }
                }
            }

            // Reemplazar Animales de Asistencia
            DB::table('personadiscapacidad_asistencia_animales')
                ->where('personadiscapacidadId', $idPersona)
                ->delete();

            if (is_array($asistenciaAnimal)) {
                foreach ($asistenciaAnimal as $animal) {
                    if (isset($animal['id'])) {
                        DB::table('personadiscapacidad_asistencia_animales')->insert([
                            'personadiscapacidadId' => $idPersona,
                            'assistance_animal_id' => $animal['id'],
                            'created_at' => now(),
                        ]);
                    }
                }
            }

            // Unificar también el guardado de Discapacidades si viene en el payload
            $discapacidades = $request->input('discapacidades', []);
            if (is_array($discapacidades) && count($discapacidades) > 0) {
                $discapacidadesUnicas = [];
                $firmas = [];

                foreach ($discapacidades as $dis) {
                    $firma = implode('|', [
                        $dis['idDiscapacidad'] ?? $dis['idTipoDiscapacidadId'] ?? 'null',
                        $dis['idCausaDiscapacidad'] ?? 'null',
                        $dis['idNivelDependencia'] ?? 'null',
                        $dis['idDiscapacidadGeneral'] ?? 'null',
                        $dis['idDiscapacidadEspecifica'] ?? 'null',
                        $dis['idAfectacion'] ?? 'null',
                        $dis['idLocalizacion'] ?? 'null',
                        $dis['idGradosDispacacidades'] ?? 'null',
                        $dis['idCausaEspecifica'] ?? 'null',
                        $dis['valorNivelFuncionamiento'] ?? 'null',
                    ]);

                    if (isset($firmas[$firma])) {
                        continue;
                    }

                    $firmas[$firma] = true;
                    $discapacidadesUnicas[] = $dis;
                }

                DB::table('personas_discapacidades_tipos_discapacidades')
                    ->where('personas_discapacidad_id', $idPersona)
                    ->delete();

                foreach ($discapacidadesUnicas as $dis) {
                    DB::table('personas_discapacidades_tipos_discapacidades')->insert([
                        'personas_discapacidad_id'        => $idPersona,
                        'tipos_discapacidad_id'           => $dis['idDiscapacidad']            ?? $dis['idTipoDiscapacidadId'] ?? null,
                        'causa_discapacidad_id'           => $dis['idCausaDiscapacidad']       ?? null,
                        'nivel_dependencia'               => $dis['idNivelDependencia']        ?? null,
                        'tipos_discapacidad_general_id'   => $dis['idDiscapacidadGeneral']     ?? null,
                        'tipos_discapacidad_especifica_id'=> $dis['idDiscapacidadEspecifica']  ?? null,
                        'tipos_afectacion_id'             => $dis['idAfectacion']              ?? null,
                        'localizacion_id'                 => $dis['idLocalizacion']            ?? null,
                        'grado_discapacidad_id'           => $dis['idGradosDispacacidades']    ?? null,
                        'causa_discapacidad_especifica_id'=> $dis['idCausaEspecifica']         ?? null,
                        'nivel_funcionamiento'            => $dis['valorNivelFuncionamiento']  ?? null,
                        'created_at'                      => now(),
                        'created_by'                      => $this->getDisplayUserName(),
                    ]);
                }
            }

            DB::commit();
            $mensaje = $hayRegistrosPrevios ? 'Datos actualizados correctamente' : 'Datos registrados correctamente';
            return response()->json([[ 'mensaje' => [ 'msg' => $mensaje ] ]]);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([[ 'mensaje' => 'Error al registrar actividades limitadas: ' . $e->getMessage() ]], 500);
        }
    }

    /**
     * Elimina una persona
     */
    /* public function destroy($id)
    {
        try {
            DB::beginTransaction();
            
            $persona = PersonasDiscapacidade::findOrFail($id);
            $persona->deleted_at = now();
            $persona->deleted_by = Auth::id();
            $persona->save();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Persona eliminada exitosamente']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Error al eliminar persona: ' . $e->getMessage()], 500);
        }
    } */

    public function verSiNoesCalificado($id)
    {
        $sql = "SELECT COUNT(*) as total 
                FROM certificados c 
                WHERE c.personas_certificadas_id = ?";
        
        $result = DB::select($sql, [$id]);
        
        return response()->json(['calificado' => $result[0]->total > 0]);
    }

    public function deleteDiscapacidad($id, $iddiscapacidad)
    {
        try {
            DB::table('personas_discapacidades_tipos_discapacidades')
                ->where('personas_discapacidad_id', $id)
                ->where('id', $iddiscapacidad)
                ->delete();

            return response()->json(['message' => 'Discapacidad eliminada exitosamente']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar la discapacidad'], 500);
        }
    }

    public function deleteActividadesLimitadasByPersona($id, $idactividades)
    {
        try {
            DB::table('personas_actividad_limitadas')
                ->where('personas_discapacidad_id', $id)
                ->where('id', $idactividades)
                ->delete();

            return response()->json(['message' => 'Actividad limitada eliminada exitosamente']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar la actividad limitada'], 500);
        }
    }

    public function getMisionesByPersona($id)
    {
        $sql = "SELECT tm.id as id,
                       tm.nombre as valor 
                FROM personas_discapacidades pd
                INNER JOIN personas_misiones ptm ON pd.id = ptm.personas_discapacidad_id
                INNER JOIN tipo_misiones tm ON ptm.tipo_mision_id = tm.id
                WHERE pd.id = ?";

        $misiones = DB::select($sql, [$id]);

        return response()->json($misiones);
    }

    public function getBeneficioByPersona($id)
    {
        $sql = "SELECT tb.id as id,
                       tb.nombre as valor 
                FROM personas_discapacidades pd
                INNER JOIN personadiscapacidad_tipobeneficio ptb ON pd.id = ptb.personadiscapacidadId
                INNER JOIN tipos_beneficio tb ON ptb.tipobeneficio = tb.id
                WHERE pd.id = ?";

        $beneficios = DB::select($sql, [$id]);

        return response()->json($beneficios);
    }

    public function putDataAtencionMedica(Request $request)
    {
        try {
            $data = $request->all();
            
            if (!isset($data['id']) || empty($data['id'])) {
                return response()->json(['error' => 'id es requerido'], 400);
            }
            
            // Función helper para extraer valor de objeto o array
            $getValue = function($field) {
                if ($field === null || $field === '') {
                    return null;
                }
                if (is_array($field)) {
                    return isset($field['id']) ? $field['id'] : (isset($field[0]) ? $field[0] : null);
                }
                if (is_object($field)) {
                    return isset($field->id) ? $field->id : (isset($field->valor) ? $field->valor : null);
                }
                return $field;
            };
            
            // Actualizar campos booleanos en personas_discapacidades
            $updateData = [
                'presenta_enfermedad' => isset($data['presentaenfermedad']) ? (int)$data['presentaenfermedad'] : 0,
                'esta_medicado' => isset($data['medicado']) ? (int)$data['medicado'] : 0,
                'asiste_terapia' => isset($data['asisteterapia']) ? (int)$data['asisteterapia'] : 0,
                'necesita_terapia' => isset($data['necesitaTerapia']) ? (int)$data['necesitaTerapia'] : 0,
                'donde_terapia' => isset($data['dondeRecibeTerapia']) ? $data['dondeRecibeTerapia'] : null,
                'requiere_intervencion' => isset($data['requiereIntervencion']) ? (int)$data['requiereIntervencion'] : 0,
                'tipo_intervencion_id' => isset($data['intervencionQueRequiere']) ? $getValue($data['intervencionQueRequiere']) : null,
                'requiere_supervicion' => isset($data['requiereSupervicion']) ? (int)$data['requiereSupervicion'] : 0,
                'tipo_supervicion_id' => isset($data['supervicionQueRequiere']) ? $getValue($data['supervicionQueRequiere']) : null,
                'updated_at' => now()
            ];
            
            DB::table('personas_discapacidades')
                ->where('id', $data['id'])
                ->update($updateData);

            // Actualizar enfermedades si existen en el request
            if (isset($data['enfermedades']) && is_array($data['enfermedades'])) {
                DB::table('personadiscapacidad_tipoenfermedades')
                    ->where('personadiscapacidadId', $data['id'])
                    ->delete();

                foreach ($data['enfermedades'] as $enfermedad) {
                    $enfermedadId = $getValue($enfermedad);
                    if ($enfermedadId) {
                        DB::table('personadiscapacidad_tipoenfermedades')->insert([
                            'personadiscapacidadId' => $data['id'],
                            'enfermedadId' => $enfermedadId
                        ]);
                    }
                }
            } else {
                // Si no se envía el array, eliminar todas las enfermedades
                DB::table('personadiscapacidad_tipoenfermedades')
                    ->where('personadiscapacidadId', $data['id'])
                    ->delete();
            }

            // Actualizar medicamentos si existen en el request
            if (isset($data['medicamentos']) && is_array($data['medicamentos'])) {
                DB::table('personadiscapacidad_tipomedicamentos')
                    ->where('personadiscapacidadId', $data['id'])
                    ->delete();

                foreach ($data['medicamentos'] as $medicamento) {
                    $medicamentoId = $getValue($medicamento);
                    if ($medicamentoId) {
                        DB::table('personadiscapacidad_tipomedicamentos')->insert([
                            'personadiscapacidadId' => $data['id'],
                            'medicamentoId' => $medicamentoId
                        ]);
                    }
                }
            } else {
                // Si no se envía el array, eliminar todos los medicamentos
                DB::table('personadiscapacidad_tipomedicamentos')
                    ->where('personadiscapacidadId', $data['id'])
                    ->delete();
            }

            // Actualizar terapias que asiste si existen en el request
            if (isset($data['terapiaQueAsiste']) && is_array($data['terapiaQueAsiste'])) {
                DB::table('personadiscapacidad_tipoterapias')
                    ->where('personadiscapacidadId', $data['id'])
                    ->delete();

                foreach ($data['terapiaQueAsiste'] as $terapia) {
                    $terapiaId = $getValue($terapia);
                    if ($terapiaId) {
                        DB::table('personadiscapacidad_tipoterapias')->insert([
                            'personadiscapacidadId' => $data['id'],
                            'terapiaId' => $terapiaId
                        ]);
                    }
                }
            } else {
                // Si no se envía el array, eliminar todas las terapias que asiste
                DB::table('personadiscapacidad_tipoterapias')
                    ->where('personadiscapacidadId', $data['id'])
                    ->delete();
            }

            // Actualizar terapias que necesita si existen en el request
            if (isset($data['terapiaQueNecesita']) && is_array($data['terapiaQueNecesita'])) {
                DB::table('personadiscapacidad_tipoterapiasnecesita')
                    ->where('personadiscapacidadId', $data['id'])
                    ->delete();

                foreach ($data['terapiaQueNecesita'] as $terapia) {
                    $terapiaId = $getValue($terapia);
                    if ($terapiaId) {
                        DB::table('personadiscapacidad_tipoterapiasnecesita')->insert([
                            'personadiscapacidadId' => $data['id'],
                            'terapianecesitaId' => $terapiaId
                        ]);
                    }
                }
            } else {
                // Si no se envía el array, eliminar todas las terapias que necesita
                DB::table('personadiscapacidad_tipoterapiasnecesita')
                    ->where('personadiscapacidadId', $data['id'])
                    ->delete();
            }

            return response()->json([
                'message' => 'Datos de atención médica actualizados exitosamente',
                'mensaje' => [
                    'msg' => 'Datos de atención médica actualizados exitosamente'
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en putDataAtencionMedica: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error al actualizar los datos de atención médica',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function putDataParticipacion(Request $request)
    {
        try {
            $data = $request->all();
            
            DB::table('personas_discapacidades')
                ->where('id', $data['id'])
                ->update([
                    'participacion_social' => $data['participacion_social'],
                    'updated_at' => now()
                ]);

            return response()->json(['message' => 'Datos de participación actualizados exitosamente']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al actualizar los datos de participación'], 500);
        }
    }

    public function postDataDatosLaborales(Request $request)
    {
        try {
            $data = $request->all();
            
            // Validar que existe persona_discapacidad_id (aceptar ambos nombres para compatibilidad)
            $personaId = $data['persona_discapacidad_id'] ?? $data['personas_discapacidad_id'] ?? null;
            if (empty($personaId)) {
                return response()->json(['error' => 'persona_discapacidad_id es requerido'], 400);
            }
            
            // Función helper para extraer valor de objeto o array
            $getValue = function($field) {
                if ($field === null || $field === '') {
                    return null;
                }
                if (is_array($field)) {
                    // Si es array, extraer el primer valor o el id si existe
                    return isset($field['id']) ? $field['id'] : (isset($field[0]) ? $field[0] : null);
                }
                if (is_object($field)) {
                    // Si es objeto, extraer el id o valor
                    return isset($field->id) ? $field->id : (isset($field->valor) ? $field->valor : null);
                }
                return $field;
            };
            
            // Verificar si ya existe un registro para esta persona
            $existingRecord = DB::table('datos_laborales')
                ->where('personas_discapacidad_id', $personaId)
                ->first();
            
            // Mapear los datos del frontend a las columnas correctas de la base de datos
            $updateData = [
                'activo' => isset($data['situacion_laboral']) ? (int)$data['situacion_laboral'] : (isset($data['activo']) ? (int)$data['activo'] : 0),
                'updated_at' => now()
            ];
            
            // Solo agregar campos si tienen valores
            if (isset($data['razon']) && !empty($data['razon'])) {
                $updateData['laborales_inactivo_id'] = $getValue($data['razon']);
            } else {
                // Si no se envía razón, limpiar el campo
                $updateData['laborales_inactivo_id'] = null;
            }
            
            if (isset($data['tipo_trabajo']) && !empty($data['tipo_trabajo'])) {
                // tipo_empleo_1 es string (ej: "Publica", "Privada", "Mixta")
                $tipoTrabajo = $data['tipo_trabajo'];
                // Si viene como objeto, extraer el valor
                if (is_array($tipoTrabajo)) {
                    $tipoTrabajo = $tipoTrabajo['valor'] ?? $tipoTrabajo['id'] ?? $tipoTrabajo;
                } elseif (is_object($tipoTrabajo)) {
                    $tipoTrabajo = $tipoTrabajo->valor ?? $tipoTrabajo->id ?? $tipoTrabajo;
                }
                $updateData['tipo_empleo_1'] = (string)$tipoTrabajo;
            } else {
                // Si no se envía tipo_trabajo, limpiar el campo
                $updateData['tipo_empleo_1'] = null;
            }
            
            // Guardar campo requiereayuda (necesitaayudaambito en la BD)
            if (isset($data['requiereayuda'])) {
                $updateData['necesitaayudaambito'] = $data['requiereayuda'];
            }
            
            \Log::info('postDataDatosLaborales - Datos a guardar:', [
                'personaId' => $personaId,
                'updateData' => $updateData,
                'requestData' => $data
            ]);
            
            if ($existingRecord) {
                // Si existe, actualizar el registro
                DB::table('datos_laborales')
                    ->where('personas_discapacidad_id', $personaId)
                    ->update($updateData);
                $id = $existingRecord->id;
                
                \Log::info('postDataDatosLaborales - Registro actualizado:', ['id' => $id]);
            } else {
                // Si no existe, crear nuevo registro
                $insertData = array_merge($updateData, [
                    'personas_discapacidad_id' => $personaId,
                    'created_at' => now()
                ]);
                $id = DB::table('datos_laborales')->insertGetId($insertData);
            }

            return response()->json([
                'id' => $id, 
                'message' => 'Datos laborales registrados exitosamente',
                'mensaje' => [
                    'id' => $id,
                    'msg' => 'Datos laborales registrados exitosamente'
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en postDataDatosLaborales: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error al registrar los datos laborales',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function postDataDatosEducativos(Request $request)
    {
        try {
            $data = $request->all();

            // Función helper para extraer valor de objeto o array
            $getValue = function($field) {
                if ($field === null || $field === '') {
                    return null;
                }
                if (is_array($field)) {
                    return isset($field['id']) ? $field['id'] : (isset($field[0]) ? $field[0] : null);
                }
                if (is_object($field)) {
                    return isset($field->id) ? $field->id : (isset($field->valor) ? $field->valor : null);
                }
                return $field;
            };

            // Resolver id de datos_laborales: el front a veces no tiene idDatoLaboral (menores o primer
            // guardado en Actividad Académica antes de Situación Laboral). Sin fila en datos_laborales
            // el grado de instrucción y el resto no se persistían aunque la API respondiera 200.
            $datosLaboralId = isset($data['datos_laboral_id']) && $data['datos_laboral_id'] !== '' && $data['datos_laboral_id'] !== null
                ? (int) $data['datos_laboral_id']
                : null;

            if (empty($datosLaboralId)) {
                $personaId = $data['persona_id'] ?? null;
                if (empty($personaId)) {
                    return response()->json(['error' => 'persona_id o datos_laboral_id es requerido'], 400);
                }
                $existing = DB::table('datos_laborales')
                    ->where('personas_discapacidad_id', $personaId)
                    ->first();
                if ($existing) {
                    $datosLaboralId = (int) $existing->id;
                } else {
                    $datosLaboralId = (int) DB::table('datos_laborales')->insertGetId([
                        'personas_discapacidad_id' => $personaId,
                        'activo' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
            
            // Los datos educativos se guardan directamente en datos_laborales
            $updateData = [
                'grados_instruccion_id' => $getValue($data['grado_instruccion_id'] ?? null),
                'area_o_mencion_id' => $getValue($data['especialidad_id'] ?? null),
                // Campos de estudio
                'graduado' => isset($data['graduado']) ? (int)$data['graduado'] : 0,
                'estudia_actualmente' => isset($data['estudia']) ? (int)$data['estudia'] : 0,
                'institucion' => $data['institucion'] ?? null,
                'le_gustaria_estudiar' => isset($data['gustariaestudia']) ? (int)$data['gustariaestudia'] : 0,
                'carreras_id' => $getValue($data['quegustariaestudiar'] ?? null),
                'educacion_especial' => isset($data['eduacionespecial']) ? (int)$data['eduacionespecial'] : 0,
                'institucion_especial' => $data['institucionespecial'] ?? null,
                // Campos de deporte
                'practicadeporte' => isset($data['practicadeporte']) ? (int)$data['practicadeporte'] : 0,
                'deporte_practica_id' => $getValue($data['deportequepractica'] ?? null),
                'gustariapracticardeporte' => isset($data['gustariapracticadeporte']) ? (int)$data['gustariapracticadeporte'] : 0,
                'deporte_gustaria_practicar_id' => $getValue($data['deportequegustariapractica'] ?? null),
                // Campos de actividad cultural
                'actividadcultural' => isset($data['actividadcultural']) ? (int)$data['actividadcultural'] : 0,
                'actividad_cultural_id' => $getValue($data['actividadculturalquehace'] ?? null),
                'gustariaactividadcultural' => isset($data['gustariaactividadcultural']) ? (int)$data['gustariaactividadcultural'] : 0,
                'actividadcultural_gustaria_id' => $getValue($data['actividadculturalquegustaria'] ?? null),
                'updated_at' => now()
            ];
            
            // Actualizar el registro de datos_laborales
            DB::table('datos_laborales')
                ->where('id', $datosLaboralId)
                ->update($updateData);

            return response()->json([
                'id' => $datosLaboralId,
                'datos_laboral_id' => $datosLaboralId,
                'message' => 'Datos educativos registrados exitosamente',
                'mensaje' => [
                    'msg' => 'Datos educativos registrados exitosamente',
                    'id' => $datosLaboralId,
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en postDataDatosEducativos: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error al registrar los datos educativos',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function postDataCapacitacionLaboral(Request $request)
    {
        try {
            $data = $request->all();
            
            // Validar campos requeridos
            if (!isset($data['datos_laboral_id']) || empty($data['datos_laboral_id'])) {
                return response()->json(['error' => 'datos_laboral_id es requerido'], 400);
            }
            if (!isset($data['tipo_competencia_id']) || empty($data['tipo_competencia_id'])) {
                return response()->json(['error' => 'tipo_competencia_id es requerido'], 400);
            }
            if (!isset($data['rango_dominio_id']) || empty($data['rango_dominio_id'])) {
                return response()->json(['error' => 'rango_dominio_id es requerido'], 400);
            }
            
            // Función helper para extraer valor de objeto o array
            $getValue = function($field) {
                if ($field === null || $field === '') {
                    return null;
                }
                if (is_array($field)) {
                    return isset($field['id']) ? $field['id'] : (isset($field[0]) ? $field[0] : null);
                }
                if (is_object($field)) {
                    return isset($field->id) ? $field->id : (isset($field->valor) ? $field->valor : null);
                }
                return $field;
            };
            
            // Verificar si la tabla existe, intentar con ambos nombres (singular y plural)
            $tableName = 'capacitaciones_laborales'; // Intentar primero con plural
            try {
                DB::table($tableName)->insert([
                    'datos_laboral_id' => $getValue($data['datos_laboral_id']),
                    'tipo_competencia_id' => $getValue($data['tipo_competencia_id']),
                    'rango_dominio_id' => $getValue($data['rango_dominio_id']),
                    'created_at' => now()
                ]);
            } catch (\Exception $e) {
                // Si falla con plural, intentar con singular
                if (strpos($e->getMessage(), "doesn't exist") !== false) {
                    $tableName = 'capacitacion_laboral';
                    DB::table($tableName)->insert([
                        'datos_laboral_id' => $getValue($data['datos_laboral_id']),
                        'tipo_competencia_id' => $getValue($data['tipo_competencia_id']),
                        'rango_dominio_id' => $getValue($data['rango_dominio_id']),
                        'created_at' => now()
                    ]);
                } else {
                    throw $e;
                }
            }

            return response()->json([
                'message' => 'Capacitación laboral registrada exitosamente',
                'mensaje' => [
                    'msg' => 'Capacitación laboral registrada exitosamente'
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en postDataCapacitacionLaboral: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error al registrar la capacitación laboral',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function postDataExperienciaLaboral(Request $request)
    {
        try {
            $data = $request->all();
            
            DB::table('experiencias_laborales')->insert([
                'datos_laboral_id' => $data['datos_laboral_id'],
                'cargo_id' => $data['cargo_id'],
                'empresa' => $data['empresa'],
                'fecha_inicio' => $data['fecha_inicio'],
                'fecha_fin' => $data['fecha_fin'] ?? null,
                'motivo_retiro_id' => $data['motivo_retiro_id'] ?? null,
                'created_at' => now()
            ]);

            return response()->json(['message' => 'Experiencia laboral registrada exitosamente']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al registrar la experiencia laboral'], 500);
        }
    }

    public function putDataGrupoFamiliar(Request $request)
    {
        try {
            $data = $request->all();
            
            // Validar que existe el id (id de persona_discapacidad)
            if (!isset($data['id']) || empty($data['id'])) {
                return response()->json(['error' => 'id es requerido'], 400);
            }
            
            // Función helper para extraer valor de objeto o array
            $getValue = function($field) {
                if ($field === null || $field === '') {
                    return null;
                }
                if (is_array($field)) {
                    return isset($field['id']) ? $field['id'] : (isset($field[0]) ? $field[0] : null);
                }
                if (is_object($field)) {
                    return isset($field->id) ? $field->id : (isset($field->valor) ? $field->valor : null);
                }
                return $field;
            };
            
            $personaId = $getValue($data['id']);
            
            // Buscar el registro de datos_laborales por personas_discapacidad_id
            $existingRecord = DB::table('datos_laborales')->where('personas_discapacidad_id', $personaId)->first();

            // Si no existe (caso de menores que no llenan situación laboral), crear un stub
            if (!$existingRecord) {
                $newId = DB::table('datos_laborales')->insertGetId([
                    'personas_discapacidad_id' => $personaId,
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
                $existingRecord = (object) ['id' => $newId];
            }
            
            // Mapear los campos del frontend a las columnas de la base de datos
            // Requisito: todos los campos numéricos por defecto en 0
            $asBool = function($v) { return isset($v) ? ($v ? 1 : 0) : 0; };
            $asInt = function($v) { return isset($v) && $v !== '' && $v !== null ? intval($v) : 0; };

            $updateData = [
                'jefe_de_hogar' => $asBool($data['jefe'] ?? null),
                'numero_personas_hogar' => $asInt($data['personas'] ?? null),
                'numero_hijos_menos_18' => $asInt($data['menos18'] ?? null),
                'numero_hijos_mas_18' => $asInt($data['mas18'] ?? null),
                'numero_dependientes_menos_18' => $asInt($data['dependienteMenos18'] ?? null),
                'numero_dependientes_mas_18' => $asInt($data['dependienteMas18'] ?? null),
                'numero_estudiantes_menos_18' => $asInt($data['estudiantesMenos18'] ?? null),
                'numero_estudiantes_mas_18' => $asInt($data['estudiantesMas18'] ?? null),
                'numero_personas_discapacidad_menos_18' => $asInt($data['discapacidadMenos18'] ?? null),
                'numero_personas_discapacidad_mas_18' => $asInt($data['discapacidadMas18'] ?? null),
                'reciben_atencion_profesional' => $asBool($data['atencion'] ?? null),
                'updated_at' => now()
            ];
            
            DB::table('datos_laborales')
                ->where('personas_discapacidad_id', $personaId)
                ->update($updateData);

            return response()->json([
                'message' => 'Datos del grupo familiar actualizados exitosamente',
                'mensaje' => [
                    'msg' => 'Datos del grupo familiar actualizados exitosamente'
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en putDataGrupoFamiliar: ' . $e->getMessage());
            return response()->json([
                'error' => 'Error al actualizar los datos del grupo familiar',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getDataLaboral($id)
    {
        try {
            $sql = "SELECT dl.id, 
                    li.id as idRazonInactividad,
                    dl.activo,
                    dl.tipo_empleo_1 as tipoEmpresa,
                    gi.id as gradoInstruccion,
                    e.id as areaOMencionId,
                    dl.graduado,
                    dl.estudia_actualmente as estudiaActualmente,
                    dl.institucion,
                    rw.id as word,
                    re.id as excel,
                    rp.id as powerpoint,
                    dl.domina_escritura_braile as dominaEscrituraBraile,
                    dl.domina_lenguaje_de_senas as dominaLenguajeDeSenas,
                    dl.habla_otro_idioma as hablaOtroIdioma,
                    COALESCE(dl.jefe_de_hogar, 0) as jefeDeHogar,
                    COALESCE(dl.numero_hijos_menos_18, 0) as numeroHijosMenos18,
                    COALESCE(dl.numero_hijos_mas_18, 0) as numeroHijosMas18,
                    COALESCE(dl.numero_personas_hogar, 0) as numeroPersonasHogar,
                    COALESCE(dl.numero_dependientes_menos_18, 0) as numeroDependientesMenos18,
                    COALESCE(dl.numero_dependientes_mas_18, 0) as numeroDependientesMas18,
                    COALESCE(dl.numero_estudiantes_menos_18, 0) as numeroEstudiantesMenos18,
                    COALESCE(dl.numero_estudiantes_mas_18, 0) as numeroEstudiantesMas18,
                    COALESCE(dl.numero_personas_discapacidad_menos_18, 0) as numeroPersonasDiscapacidadMenos18,
                    COALESCE(dl.numero_personas_discapacidad_mas_18, 0) as numeroPersonasDiscapacidadMas18,
                    COALESCE(dl.reciben_atencion_profesional, 0) as recibenAtencionProfesional,
                    dl.le_gustaria_estudiar as leGustariaEstudia,
                    dl.carreras_id as queGustariaEstudiar,
                    dl.educacion_especial as educacionEspecial,
                    dl.institucion_especial as institucionEspecial,
                    dl.practicadeporte as pactricaDeporte,
                    dl.deporte_practica_id as queDeportePractica,
                    dl.gustariapracticardeporte as gustariaPracticarDeporte,
                    dl.deporte_gustaria_practicar_id as queDeporteGustariaPractica,
                    dl.actividadcultural as actividadCultural,
                    dl.actividad_cultural_id as cualActividadCultural,
                    dl.gustariaactividadcultural as gustariaActividadCultural,
                    dl.actividadcultural_gustaria_id as queActividadCulturalGustaria,
                    dl.necesitaayudaambito as necesitaAyudaAmbito
                FROM datos_laborales dl
                LEFT JOIN laborales_inactivos li ON dl.laborales_inactivo_id = li.id
                LEFT JOIN grados_instrucciones gi ON dl.grados_instruccion_id = gi.id
                LEFT JOIN especialidades e ON dl.area_o_mencion_id = e.id
                LEFT JOIN rangos_dominios rw ON dl.dominio_de_word_id = rw.id
                LEFT JOIN rangos_dominios re ON dl.dominio_de_excel_id = re.id
                LEFT JOIN rangos_dominios rp ON dl.dominio_de_powerpoint_id = rp.id
                WHERE dl.personas_discapacidad_id = ?";

            $datosLaborales = DB::select($sql, [$id]);
            
            \Log::info('getDataLaboral - Consulta SQL ejecutada:', [
                'persona_id' => $id,
                'registros_encontrados' => count($datosLaborales)
            ]);

            if (count($datosLaborales) > 0) {
                $result = $datosLaborales[0];
                
                // Convertir stdClass a array para asegurar que todos los campos se incluyan
                $resultArray = (array) $result;
                
                // Log para debug - mostrar campos clave
                \Log::info('getDataLaboral - Campos clave:', [
                    'activo' => $resultArray['activo'] ?? 'NO_EXISTE',
                    'tipoEmpresa' => $resultArray['tipoEmpresa'] ?? 'NO_EXISTE',
                    'necesitaAyudaAmbito' => $resultArray['necesitaAyudaAmbito'] ?? 'NO_EXISTE'
                ]);
                
                return response()->json($resultArray);
            } else {
                return response()->json(['error' => 'No existen datos laborales registrados'], 404);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al obtener los datos laborales: ' . $e->getMessage()], 500);
        }
    }

    public function getDataLaboralCompetencias($idlaboral)
    {
        $sql = "SELECT cl.*,
                       tc.nombre as tipo_competencia,
                       rd.nombre as rango_dominio
                FROM capacitaciones_laborales cl
                INNER JOIN tipos_competencias tc ON cl.tipo_competencia_id = tc.id
                INNER JOIN rangos_dominios rd ON cl.rango_dominio_id = rd.id
                WHERE cl.datos_laboral_id = ?";

        $competencias = DB::select($sql, [$idlaboral]);

        return response()->json($competencias);
    }

    public function getDataLaboralCompetenciasCertificar($idlaboral)
    {
        $sql = "SELECT cl.*,
                       tc.nombre as tipo_competencia,
                       rd.nombre as rango_dominio
                FROM capacitaciones_laborales cl
                INNER JOIN tipos_competencias tc ON cl.tipo_competencia_id = tc.id
                INNER JOIN rangos_dominios rd ON cl.rango_dominio_id = rd.id
                WHERE cl.datos_laboral_id = ? AND cl.certificado = true";

        $competencias = DB::select($sql, [$idlaboral]);

        return response()->json($competencias);
    }

    public function getDataExperienciaLaboral($idlaboral)
    {
        $sql = "SELECT el.*,
                       c.nombre as cargo,
                       mr.nombre as motivo_retiro
                FROM experiencias_laborales el
                INNER JOIN cargos c ON el.cargo_id = c.id
                LEFT JOIN motivo_retiro mr ON el.motivo_retiro_id = mr.id
                WHERE el.datos_laboral_id = ?";

        $experiencias = DB::select($sql, [$idlaboral]);

        return response()->json($experiencias);
    }

    public function deleteExperienciaLaboral($idexperiencia)
    {
        try {
            DB::table('experiencias_laborales')
                ->where('id', $idexperiencia)
                ->delete();

            return response()->json(['message' => 'Experiencia laboral eliminada exitosamente']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar la experiencia laboral'], 500);
        }
    }

    public function getPersonaByCedula($cedula, $tipocedula)
    {
        $sql = "SELECT p.*
                FROM personas_discapacidades p
                WHERE p.cedula = ? AND p.tipos_cedula_id = ?
                AND p.deleted_at IS NULL";

        $persona = DB::select($sql, [$cedula, $tipocedula]);

        return response()->json($persona);
    }

    public function getCertificacionByBasicosIdCedula($cedula, $idempresa)
    {
        $sql = "SELECT c.*, pd.cedula, pd.nombres, pd.apellidos
                FROM certificados c
                INNER JOIN personas_discapacidades pd ON c.personas_certificadas_id = pd.id
                WHERE pd.cedula = ? AND c.empresa_id = ?
                AND pd.deleted_at IS NULL";

        $certificacion = DB::select($sql, [$cedula, $idempresa]);

        return response()->json($certificacion);
    }

    public function deleteCapacidad($idcapacidad)
    {
        try {
            DB::table('capacitaciones_laborales')
                ->where('id', $idcapacidad)
                ->delete();

            return response()->json(['message' => 'Capacidad eliminada exitosamente']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al eliminar la capacidad'], 500);
        }
    }

    public function getPersonaByEmail($email)
    {
        $sql = "SELECT p.*
                FROM personas_discapacidades p
                WHERE p.email = ?
                AND p.deleted_at IS NULL";

        $persona = DB::select($sql, [$email]);

        return response()->json($persona);
    }

    public function getPersonasForAutocomplete($search)
    {
        $personas = DB::select("
            SELECT DISTINCT 
                p.id as Id,
                p.cedula as Cedula,
                p.nombres as Nombres,
                p.apellidos as Apellidos,
                s.nombre as sexo,
                DATE_FORMAT(p.fecha_nacimiento,'%d/%m/%Y') as FechaNacimiento,
                p.tiposangre as TipoSangre,
                p.registro_medico AS registroMedico,
                p.telefono1 as telefono,
                
                p.pertenece_etnia,
                tc.nombre as documento,
                pa.nombre as pais,
                es.nombre as estado,
                m.nombre as municipio
            FROM personas_discapacidades p 
            LEFT JOIN sexos s ON p.sexo_id = s.id
            
            LEFT JOIN tipos_cedulas tc ON p.tipos_cedula_id = tc.id
            LEFT JOIN pais pa ON p.paisdireccion_id = pa.id
            LEFT JOIN estados es ON p.estado_id = es.id
            LEFT JOIN municipios m ON p.municipio_id = m.id
            WHERE CONVERT(p.cedula USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE CONVERT(? USING utf8mb4) COLLATE utf8mb4_unicode_ci
               OR CONVERT(p.nombres USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE CONVERT(? USING utf8mb4) COLLATE utf8mb4_unicode_ci
               OR CONVERT(p.apellidos USING utf8mb4) COLLATE utf8mb4_unicode_ci LIKE CONVERT(? USING utf8mb4) COLLATE utf8mb4_unicode_ci
            LIMIT 10
        ", ["%{$search}%", "%{$search}%", "%{$search}%"]);

        return response()->json($personas);
    }

    public function buscarPorCedula(Request $request)
    {
        $persona = PersonasDiscapacidade::where('cedula', $request->identity_card)
            ->with(['personaCertificada'])
            ->first();
    
        if (!$persona) {
            return response()->json(['persona' => null]);
        }

        $personaCertificada = $persona->personaCertificada;
        
        return response()->json([
            'persona' => [
                'first_name' => $persona['nombres'] ?? $persona->nombres ?? '',
                'last_name' => $persona['apellidos'] ?? $persona->apellidos ?? '',
                'sex_id' => $persona['sexo_id'] ?? $persona->sexo_id ?? null,
                'email' => $persona['correo_electronico'] ?? $persona->correo_electronico ?? '',
                'birthdate' => $persona['fecha_nacimiento'] ?? $persona->fecha_nacimiento ?? null,
                'phone_1' => $persona['telefono1'] ?? $persona->telefono1 ?? '',
                'phone_2' => $persona['telefono2'] ?? $persona->telefono2 ?? '',
                'certificate_number' => $personaCertificada ? $personaCertificada->numero_certificado : '',
            ]
        ]);
    }

    public function getDocumentos($id)
    {
        try {
            \Log::info('Obteniendo documentos para persona ID: ' . $id);
            
            // Validar que el ID sea válido
            $pcdId = (int) $id;
            if ($pcdId <= 0) {
                return response()->json(['error' => 'ID de persona inválido'], 400);
            }

            // Verificar que la persona existe
            $persona = DB::table('personas_discapacidades')->where('id', $pcdId)->first();
            if (!$persona) {
                return response()->json(['error' => 'Persona no encontrada'], 404);
            }

            // Obtener documentos existentes
            $documentos = DB::table('personas_discapacidad_documentos')
                ->where('personadiscapacidad_id', $pcdId)
                ->select('id', 'tipo', 'nombre', 'ruta', 'tamano', 'created_at')
                ->orderBy('tipo')
                ->get();

            \Log::info('Documentos encontrados: ' . $documentos->count());
            
            return response()->json([
                'success' => true,
                'documentos' => $documentos
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error al obtener documentos para persona ID ' . $id . ': ' . $e->getMessage());
            return response()->json(['error' => 'Error al obtener documentos: ' . $e->getMessage()], 500);
        }
    }

    public function downloadDocumento($documentoId)
    {
        try {
            \Log::info('Descargando documento ID: ' . $documentoId);
            \Log::info('Headers de la petición: ' . json_encode(request()->headers->all()));
            \Log::info('Usuario autenticado: ' . (auth()->check() ? 'Sí' : 'No'));
            
            // Validar que el ID sea válido
            $docId = (int) $documentoId;
            if ($docId <= 0) {
                return response()->json(['error' => 'ID de documento inválido'], 400);
            }
            
            // Validación básica de seguridad - verificar que el documento existe
            // y que pertenece a una persona válida
            $documento = DB::table('personas_discapacidad_documentos')
                ->where('id', $docId)
                ->first();
                
            if (!$documento) {
                return response()->json(['error' => 'Documento no encontrado'], 404);
            }
            
            // Verificar que la persona existe
            $persona = DB::table('personas_discapacidades')
                ->where('id', $documento->personadiscapacidad_id)
                ->whereNull('deleted_at')
                ->first();
                
            if (!$persona) {
                return response()->json(['error' => 'Persona no encontrada'], 404);
            }

            // Construir la ruta completa del archivo
            $filePath = storage_path('app/public/' . $documento->ruta);
           
            if (!file_exists($filePath)) {
                return response()->json(['error' => 'Archivo no encontrado en el servidor'], 404);
            }

            // Verificar que el archivo no esté vacío
            $fileSize = filesize($filePath);
            if ($fileSize === 0) {
                \Log::error('Archivo vacío detectado: ' . $filePath);
                return response()->json(['error' => 'El archivo está vacío o corrupto'], 500);
            }

            \Log::info('Archivo encontrado: ' . $filePath . ', Tamaño: ' . $fileSize . ' bytes');
            \Log::info('Documento tipo: ' . $documento->tipo . ', Nombre: ' . $documento->nombre);
            
            // Logging adicional para documentos de cédula
            if ($documento->tipo === 'cedula') {
                \Log::info('=== DEBUG CÉDULA ===');
                \Log::info('Ruta del archivo: ' . $filePath);
                \Log::info('Tamaño del archivo: ' . $fileSize . ' bytes');
                \Log::info('Nombre original: ' . $documento->nombre);
                \Log::info('Ruta en BD: ' . $documento->ruta);
                
                // Verificar permisos del archivo
                if (file_exists($filePath)) {
                    \Log::info('Permisos del archivo: ' . substr(sprintf('%o', fileperms($filePath)), -4));
                    \Log::info('Es legible: ' . (is_readable($filePath) ? 'Sí' : 'No'));
                }
                
                // Verificar contenido del archivo
                $fileContent = file_get_contents($filePath);
                \Log::info('Primeros 100 bytes del archivo: ' . bin2hex(substr($fileContent, 0, 100)));
                \Log::info('=== FIN DEBUG CÉDULA ===');
            }

            // Obtener la extensión del archivo
            $extension = strtolower(pathinfo($documento->nombre, PATHINFO_EXTENSION));
            
            // Mapeo manual de MIME types para mayor compatibilidad
            $mimeTypes = [
                'pdf' => 'application/pdf',
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png'
            ];
            
            // Intentar detectar MIME type del archivo
            $detectedMimeType = mime_content_type($filePath);
            \Log::info('MIME type detectado del archivo: ' . $detectedMimeType);
            
            // Usar MIME type mapeado o detectado
            $mimeType = $mimeTypes[$extension] ?? $detectedMimeType;
            
            \Log::info('Tipo de archivo: ' . $extension . ', MIME Type: ' . $mimeType);

            // Verificar que el MIME type sea válido
            if (!$mimeType || $mimeType === 'application/octet-stream') {
                \Log::warning('MIME type no detectado correctamente, usando tipo por defecto');
                $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
            }
            
            // Verificación adicional para archivos de imagen
            if (in_array($extension, ['jpg', 'jpeg', 'png']) && $mimeType === 'application/octet-stream') {
                \Log::warning('MIME type incorrecto para imagen, forzando tipo correcto');
                $mimeType = $mimeTypes[$extension];
            }

            // Headers adicionales para mejor compatibilidad
            $headers = [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . $documento->nombre . '"',
                'Content-Length' => $fileSize,
                'Cache-Control' => 'no-cache, must-revalidate',
                'Pragma' => 'no-cache',
                'X-Content-Type-Options' => 'nosniff'
            ];

            // Para archivos PDF, agregar headers específicos
            if ($extension === 'pdf') {
                $headers['Content-Type'] = 'application/pdf';
            }
            
            // Para archivos de imagen, agregar headers específicos
            if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                $headers['Content-Type'] = $mimeType;
                $headers['Accept-Ranges'] = 'bytes';
            }
            
            // Retornar el archivo para visualización inline en el navegador
            return response()->file($filePath, $headers);
            
        } catch (\Exception $e) {
            \Log::error('Error al descargar documento ID ' . $documentoId . ': ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Error al descargar documento: ' . $e->getMessage()], 500);
        }
    }

    public function uploadDocumentos(Request $request)
    {
        try {
            \Log::info('Iniciando uploadDocumentos - Request recibido');
            \Log::info('Headers: ' . json_encode($request->headers->all()));
            \Log::info('Files: ' . json_encode($request->allFiles()));
            
            // Validar que el ID sea válido
            $pcdId = (int) $request->input('id');
            \Log::info('ID de persona: ' . $pcdId);
            
            if ($pcdId <= 0) {
                return response()->json(['error' => 'ID de persona inválido'], 400);
            }

            // Verificar que la persona existe
            $persona = DB::table('personas_discapacidades')->where('id', $pcdId)->first();
            if (!$persona) {
                return response()->json(['error' => 'Persona no encontrada'], 404);
            }

            // Validar archivos
            try {
                $request->validate([
                    'id' => 'required|integer',
                    'cedula' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                    'informe_clasificacion.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                    'informe_medico.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                ]);
                \Log::info('Validación de archivos exitosa');
            } catch (\Illuminate\Validation\ValidationException $e) {
                \Log::error('Error de validación: ' . json_encode($e->errors()));
                return response()->json(['error' => 'Error de validación: ' . json_encode($e->errors())], 422);
            }

            if (
                !$request->hasFile('cedula')
                && !$request->hasFile('informe_clasificacion')
                && !$request->hasFile('informe_medico')
            ) {
                return response()->json([
                    'message' => 'Documentos procesados exitosamente',
                    'success' => true,
                ]);
            }

            $basePath = storage_path('app/public/uploads/pcd/doc');
            if (!is_dir($basePath)) {
                if (!mkdir($basePath, 0775, true)) {
                    return response()->json(['error' => 'No se pudo crear el directorio de documentos'], 500);
                }
            }

                         // Helper para guardar archivo
             $saveFile = function($file, $tipo) use ($pcdId, $basePath) {
                 // Verificar si ya existe un documento de este tipo para esta persona
                 $existingDoc = DB::table('personas_discapacidad_documentos')
                     ->where('personadiscapacidad_id', $pcdId)
                     ->where('tipo', $tipo)
                     ->first();
                 
                 if ($existingDoc) {
                     \Log::info('Documento de tipo ' . $tipo . ' ya existe, se actualizará');
                     // Eliminar el archivo anterior si existe
                     $oldFilePath = storage_path('app/public/' . $existingDoc->ruta);
                     if (file_exists($oldFilePath)) {
                         unlink($oldFilePath);
                     }
                     // Eliminar el registro anterior
                     DB::table('personas_discapacidad_documentos')
                         ->where('id', $existingDoc->id)
                         ->delete();
                 }
                try {
                    \Log::info('Procesando archivo de tipo: ' . $tipo);
                    
                    // Validar que el archivo sea válido
                    if (!$file) {
                        throw new \Exception('Archivo es null');
                    }
                    
                    if (!$file->isValid()) {
                        throw new \Exception('Archivo inválido - Error: ' . $file->getError());
                    }

                    $ext = strtolower($file->getClientOriginalExtension());
                    $originalName = $file->getClientOriginalName();
                    $fileSize = $file->getSize();
                    
                    \Log::info('Archivo: ' . $originalName . ', Extensión: ' . $ext . ', Tamaño: ' . $fileSize);
                    
                    // Validar extensión
                    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'])) {
                        throw new \Exception('Tipo de archivo no permitido: ' . $ext);
                    }

                    $safeName = uniqid($tipo.'_'.$pcdId.'_').'.'.$ext;
                    
                    // Validar tamaño
                    if ($fileSize > 2048 * 1024) { // 2MB en bytes
                        throw new \Exception('Archivo demasiado grande: ' . $fileSize . ' bytes');
                    }
                    
                    \Log::info('Intentando mover archivo a: ' . $basePath . '/' . $safeName);
                    
                    if (!$file->move($basePath, $safeName)) {
                        throw new \Exception('Error al mover el archivo');
                    }
                    
                    \Log::info('Archivo movido exitosamente');
                    
                    // Verificar que el archivo se movió correctamente
                    $finalPath = $basePath . '/' . $safeName;
                    if (!file_exists($finalPath)) {
                        throw new \Exception('El archivo no existe después de moverlo');
                    }
                    
                    $finalSize = filesize($finalPath);
                    $finalMimeType = mime_content_type($finalPath);
                    \Log::info('Archivo final - Ruta: ' . $finalPath . ', Tamaño: ' . $finalSize . ', MIME: ' . $finalMimeType);
                    
                    DB::table('personas_discapacidad_documentos')->insert([
                        'personadiscapacidad_id' => $pcdId,
                        'tipo' => $tipo,
                        'nombre' => $originalName,
                        'ruta' => 'uploads/pcd/doc/'.$safeName,
                        'tamano' => $fileSize,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    \Log::info('Archivo procesado exitosamente: ' . $originalName);
                } catch (\Exception $e) {
                    \Log::error('Error al procesar archivo ' . ($originalName ?? 'desconocido') . ': ' . $e->getMessage());
                    \Log::error('Stack trace: ' . $e->getTraceAsString());
                    throw new \Exception('Error al procesar el archivo: ' . ($originalName ?? 'desconocido') . ' - ' . $e->getMessage());
                }
            };

        // 1) Cédula (un solo archivo)
        if ($request->hasFile('cedula')) {
            \Log::info('Procesando archivo de cédula');
            $cedulaFile = $request->file('cedula');
            \Log::info('Cédula - Nombre original: ' . $cedulaFile->getClientOriginalName());
            \Log::info('Cédula - Tamaño: ' . $cedulaFile->getSize() . ' bytes');
            \Log::info('Cédula - MIME Type: ' . $cedulaFile->getMimeType());
            \Log::info('Cédula - Extensión: ' . $cedulaFile->getClientOriginalExtension());
            \Log::info('Cédula - Ruta temporal: ' . $cedulaFile->getPathname());
            \Log::info('Cédula - Es válido: ' . ($cedulaFile->isValid() ? 'Sí' : 'No'));
            $saveFile($cedulaFile, 'cedula');
        }

        // 2) Clasificación: múltiples imágenes -> un PDF; si vienen PDFs, uno solo PDF.
        if ($request->hasFile('informe_clasificacion')) {
            \Log::info('Procesando archivos de informe de clasificación');
            try {
                $files = $request->file('informe_clasificacion');
                if (!is_array($files)) {
                    $files = $files ? [$files] : [];
                }

                \Log::info('Número de archivos recibidos: ' . count($files));
                
                // Filtrar archivos válidos
                $validFiles = array_filter($files, function($f) {
                    $isValid = $f && $f->isValid();
                    if ($f) {
                        \Log::info('Archivo: ' . $f->getClientOriginalName() . ' - Válido: ' . ($isValid ? 'Sí' : 'No'));
                    }
                    return $isValid;
                });
                
                \Log::info('Archivos válidos: ' . count($validFiles));
                
                if (empty($validFiles)) {
                    throw new \Exception('No hay archivos válidos para procesar');
                }
                
                $onlyPdfs = collect($validFiles)->every(function($f){ 
                    return strtolower($f->getClientOriginalExtension()) === 'pdf'; 
                });
                
                if ($onlyPdfs) {
                    // Si todos son PDF, guardamos solo el primero
                    $saveFile($validFiles[0], 'clasificacion');
                } else {
                                         // Convertir a un solo PDF utilizando Dompdf (empaquetando imágenes)
                     $pdfName = uniqid('clasificacion_'.$pcdId.'_').'.pdf';
                     $html = '<html><body style="margin:0;padding:0;">';
                     
                     foreach ($validFiles as $f) {
                         $ext = strtolower($f->getClientOriginalExtension());
                         if (in_array($ext, ['jpg','jpeg','png'])) {
                             try {
                                 $tmpPath = $f->getPathName();
                                 if (!file_exists($tmpPath)) {
                                     \Log::warning('Archivo temporal no encontrado: ' . $f->getClientOriginalName());
                                     continue;
                                 }
                                 
                                 $data = base64_encode(file_get_contents($tmpPath));
                                 $mime = $f->getMimeType();
                                 $html .= '<div style="page-break-after:always;height:100vh;display:flex;align-items:center;justify-content:center;"><img style="max-width:100%;max-height:100%;object-fit:contain;" src="data:'.$mime.';base64,'.$data.'" /></div>';
                             } catch (\Exception $e) {
                                 \Log::warning('Error al procesar imagen para PDF: ' . $f->getClientOriginalName() . ' - ' . $e->getMessage());
                                 continue;
                             }
                         }
                     }
                     
                     $html .= '</body></html>';
                    
                                         try {
                         // Verificar si ya existe un documento de clasificación para esta persona
                         $existingDoc = DB::table('personas_discapacidad_documentos')
                             ->where('personadiscapacidad_id', $pcdId)
                             ->where('tipo', 'clasificacion')
                             ->first();
                         
                         if ($existingDoc) {
                             \Log::info('Documento de clasificación ya existe, se actualizará');
                             // Eliminar el archivo anterior si existe
                             $oldFilePath = storage_path('app/public/' . $existingDoc->ruta);
                             if (file_exists($oldFilePath)) {
                                 unlink($oldFilePath);
                             }
                             // Eliminar el registro anterior
                             DB::table('personas_discapacidad_documentos')
                                 ->where('id', $existingDoc->id)
                                 ->delete();
                         }
                         
                         $dompdf = app('dompdf.wrapper');
                         $dompdf->loadHTML($html)->setPaper('a4');
                         $pdfPath = $basePath.DIRECTORY_SEPARATOR.$pdfName;
                         $dompdf->save($pdfPath);
                         
                         if (!file_exists($pdfPath)) {
                             throw new \Exception('No se pudo crear el archivo PDF');
                         }
                         
                         DB::table('personas_discapacidad_documentos')->insert([
                             'personadiscapacidad_id' => $pcdId,
                             'tipo' => 'clasificacion',
                             'nombre' => $pdfName,
                             'ruta' => 'uploads/pcd/doc/'.$pdfName,
                             'tamano' => filesize($pdfPath),
                             'created_at' => now(),
                             'updated_at' => now(),
                         ]);
                    } catch (\Exception $e) {
                        \Log::error('Error al crear PDF de clasificación: ' . $e->getMessage());
                        throw new \Exception('Error al crear PDF de clasificación: ' . $e->getMessage());
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Error al procesar informe de clasificación: ' . $e->getMessage());
                throw new \Exception('Error al procesar informe de clasificación: ' . $e->getMessage());
            }
        }

        // 3) Médico: mismo criterio
        if ($request->hasFile('informe_medico')) {
            \Log::info('Procesando archivos de informe médico');
                            try {
                    $files = $request->file('informe_medico');
                    if (!is_array($files)) {
                        $files = $files ? [$files] : [];
                    }

                    \Log::info('Número de archivos médicos recibidos: ' . count($files));
                    
                    // Filtrar archivos válidos
                    $validFiles = array_filter($files, function($f) {
                        $isValid = $f && $f->isValid();
                        if ($f) {
                            \Log::info('Archivo médico: ' . $f->getClientOriginalName() . ' - Válido: ' . ($isValid ? 'Sí' : 'No'));
                        }
                        return $isValid;
                    });
                    
                    \Log::info('Archivos médicos válidos: ' . count($validFiles));
                    
                    if (empty($validFiles)) {
                        throw new \Exception('No hay archivos válidos para procesar');
                    }
                
                $onlyPdfs = collect($validFiles)->every(function($f){ 
                    return strtolower($f->getClientOriginalExtension()) === 'pdf'; 
                });
                
                if ($onlyPdfs) {
                    $saveFile($validFiles[0], 'medico');
                } else {
                                         $pdfName = uniqid('medico_'.$pcdId.'_').'.pdf';
                     $html = '<html><body style="margin:0;padding:0;">';
                     
                     foreach ($validFiles as $f) {
                         $ext = strtolower($f->getClientOriginalExtension());
                         if (in_array($ext, ['jpg','jpeg','png'])) {
                             try {
                                 $tmpPath = $f->getPathName();
                                 if (!file_exists($tmpPath)) {
                                     \Log::warning('Archivo temporal no encontrado: ' . $f->getClientOriginalName());
                                     continue;
                                 }
                                 
                                 $data = base64_encode(file_get_contents($tmpPath));
                                 $mime = $f->getMimeType();
                                 $html .= '<div style="page-break-after:always;height:100vh;display:flex;align-items:center;justify-content:center;"><img style="max-width:100%;max-height:100%;object-fit:contain;" src="data:'.$mime.';base64,'.$data.'" /></div>';
                             } catch (\Exception $e) {
                                 \Log::warning('Error al procesar imagen para PDF: ' . $f->getClientOriginalName() . ' - ' . $e->getMessage());
                                 continue;
                             }
                         }
                     }
                     
                     $html .= '</body></html>';
                    
                                         try {
                         // Verificar si ya existe un documento médico para esta persona
                         $existingDoc = DB::table('personas_discapacidad_documentos')
                             ->where('personadiscapacidad_id', $pcdId)
                             ->where('tipo', 'medico')
                             ->first();
                         
                         if ($existingDoc) {
                             \Log::info('Documento médico ya existe, se actualizará');
                             // Eliminar el archivo anterior si existe
                             $oldFilePath = storage_path('app/public/' . $existingDoc->ruta);
                             if (file_exists($oldFilePath)) {
                                 unlink($oldFilePath);
                             }
                             // Eliminar el registro anterior
                             DB::table('personas_discapacidad_documentos')
                                 ->where('id', $existingDoc->id)
                                 ->delete();
                         }
                         
                         $dompdf = app('dompdf.wrapper');
                         $dompdf->loadHTML($html)->setPaper('a4');
                         $pdfPath = $basePath.DIRECTORY_SEPARATOR.$pdfName;
                         $dompdf->save($pdfPath);
                         
                         if (!file_exists($pdfPath)) {
                             throw new \Exception('No se pudo crear el archivo PDF');
                         }
                         
                         DB::table('personas_discapacidad_documentos')->insert([
                             'personadiscapacidad_id' => $pcdId,
                             'tipo' => 'medico',
                             'nombre' => $pdfName,
                             'ruta' => 'uploads/pcd/doc/'.$pdfName,
                             'tamano' => filesize($pdfPath),
                             'created_at' => now(),
                             'updated_at' => now(),
                         ]);
                    } catch (\Exception $e) {
                        \Log::error('Error al crear PDF médico: ' . $e->getMessage());
                        throw new \Exception('Error al crear PDF médico: ' . $e->getMessage());
                    }
                }
            } catch (\Exception $e) {
                \Log::error('Error al procesar informe médico: ' . $e->getMessage());
                throw new \Exception('Error al procesar informe médico: ' . $e->getMessage());
            }
        }

        \Log::info('Documentos procesados exitosamente para persona ID: ' . $pcdId);
        return response()->json(['message' => 'Documentos procesados exitosamente']);
        } catch (\Exception $e) {
            \Log::error('Error en uploadDocumentos para persona ID ' . ($pcdId ?? 'desconocido') . ': ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Error al procesar los documentos: ' . $e->getMessage()], 500);
        }
    }

}

