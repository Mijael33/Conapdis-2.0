<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Ong;
use App\Models\Busine;
use App\Models\Workshop;
use Illuminate\Http\Request;
use App\Models\GsInterpreter;
use App\Models\OrderingBallot;
use App\Models\ActOfCompliance;
use App\Models\GuideInspection;
use App\Models\TrainingRequest;
use App\Models\SanctioningTicket;
use Illuminate\Support\Facades\DB;
use App\Models\PersonasCertificada;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Gestion\GfamAttendance;
use App\Models\Gestion\GfamPcdAdvices;
use PwsBackendBundle\Entity\PersonasCertificadas;
use LaravelDaily\LaravelCharts\Classes\LaravelChart;

class HomeController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {

        $user = Auth::user();
        $data = [];

        // Map using stable codes via Utilities
        switch (true) {
            case \App\Helpers\Utilities::userIsRole('pcd', $user):
                // Dashboard específico para usuarios con rol PCD
                return view('admin.home.pcd');
            case \App\Helpers\Utilities::userIsRole('super_admin', $user):
                $data = $this->getSuperAdminData();
                return view('admin.home.super_admin', compact('data'));
            case \App\Helpers\Utilities::userIsRole('presidenta', $user):
                $data = $this->getSuperAdminData();
                return view('admin.home.super_admin', compact('data'));
            case \App\Helpers\Utilities::userIsRole('gerencia_gestion', $user):
                $data = $this->getGerenteGestionData();
                return view('admin.home.gerente_gestion', compact('data'));
            case \App\Helpers\Utilities::userIsRole('coordinador_familia', $user):
                $data = $this->getGerenteGestionData();
                return view('admin.home.gerente_gestion', compact('data'));
            case \App\Helpers\Utilities::userIsRole('coordinador_formacion', $user):
                $data = $this->getGerenteGestionData();
                return view('admin.home.gerente_gestion', compact('data'));
            case \App\Helpers\Utilities::userIsRole('administracion', $user):
                $data = $this->getGerenteGestionData();
                return view('admin.home.gerente_gestion', compact('data'));
            case \App\Helpers\Utilities::userIsRole('gerente_fiscalizacion', $user):
                $data = $this->getGerenteFiscalizacionData();
                return view('admin.home.gerente_fiscalizacion', compact('data'));
            case \App\Helpers\Utilities::userIsRole('coord_nac_fiscalizacion', $user):
                $data = $this->getGerenteFiscalizacionData();
                return view('admin.home.gerente_fiscalizacion', compact('data'));
            case \App\Helpers\Utilities::userIsRole('inspector', $user):
                $data = $this->getGerenteFiscalizacionData();
                return view('admin.home.gerente_fiscalizacion', compact('data'));
            default:
                $data = $this->getGerenteGestionData();
                return view('admin.home.gerente_gestion', compact('data'));
        }
    }

    public function getSuperAdminData()
    {
        $title = 'SUPERADMIN';
    }

    public function getGerenteGestionData()
    {
        $title = 'Probando strated';
        //return view('gestion.index', compact('_title'));
    }

    public function getGerenteFiscalizacionData()
    {
        $data = []; // Un arreglo vacío

        try {
            // Usar consultas directas de DB en lugar de modelos Eloquent para evitar cargar relaciones
            // Esto reduce significativamente el uso de memoria
            $data['empresas_registradas'] = DB::table('empresas')->whereNull('deleted_at')->count();
            $data['empresas_notificadas'] = DB::table('empresas')->whereNull('deleted_at')->count();
            $data['inspecciones']         = DB::table('guide_inspections')->whereNull('deleted_at')->count();
            $data['ordenamiento']         = DB::table('ordering_ballots')->whereNull('deleted_at')->count();
            $data['actas']                = DB::table('act_of_compliances')->whereNull('deleted_at')->count();
            $data['boleta_1']             = DB::table('sanctioning_tickets')->where('ticket_type', 'boleta 1')->whereNull('deleted_at')->count();
            $data['boleta_2']             = DB::table('sanctioning_tickets')->where('ticket_type', 'boleta 2')->whereNull('deleted_at')->count();
        } catch (\Exception $e) {
            \Log::error('Error al obtener datos de fiscalización en HomeController::getGerenteFiscalizacionData', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Retornar valores por defecto en caso de error para evitar que la aplicación crashee
            $data['empresas_registradas'] = 0;
            $data['empresas_notificadas'] = 0;
            $data['inspecciones']         = 0;
            $data['ordenamiento']         = 0;
            $data['actas']                = 0;
            $data['boleta_1']             = 0;
            $data['boleta_2']             = 0;
        }

        return $data;
    }
    /*
    public function getCoordFamiliaData()
    {
        $_title = 'Probando strated';
        return view('gestion.index', compact('_title'));
    } */

    public function started()
    {
        $_title = 'Probando strated';
        return view('gestion.index', compact('_title'));
    }

    public function getPersonasDiscapacitadas(Request $request)
    {
        $results = DB::table('personas_discapacidades as p')
            ->join('sexos as a', 'p.sexo_id', '=', 'a.id')
            ->selectRaw('count(case when a.id = 1 then 1 else 0 end) as masculinos,
                         count(case when a.id = 2 then 1 else 0 end) as femeninos')
            ->get();

        $masculinos = $results[0]->masculinos;
        $femeninos = $results[0]->femeninos;

        return response()->json(['masculino' => $masculinos, 'femenino' => $femeninos]);

        //return $results;
    }

    public function getPersonRegister(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $results = DB::table('personas_discapacidades as p')
            ->join('sexos as s', 'p.sexo_id', '=', 's.id')
            ->selectRaw('
                count(p.id) as totalregistradas,
                COUNT(CASE WHEN s.id = 1 THEN 1 END) AS masculinos,
                COUNT(CASE WHEN s.id = 3 THEN 1 END) AS femeninos,
                COUNT(CASE WHEN p.embarazada = "si" THEN 1 END) AS embarazadas,
                COUNT(CASE WHEN p.encamado = "si" THEN 1 END) AS encamados,
                COUNT(CASE WHEN p.calificada = "si" THEN 1 END) AS calificadas,
                COUNT(CASE WHEN p.calificada = "no" THEN 1 END) AS nocalificadas
            ');

        if ($startDate && $endDate) {
            $results->whereBetween('p.created_at', [$startDate, $endDate]);
        }

        $results = $results->get();

        $totalcertificadas = DB::table('personas_certificadas as p');

        if ($startDate && $endDate) {
            $totalcertificadas->whereBetween('p.created_at', [$startDate, $endDate]);
        }
        $totalcertificadas = $totalcertificadas->selectRaw('count(p.id) as total')
            ->get();

        // Acceder a los resultados
        $masculinos     = $results[0]->masculinos;
        $femeninos      = $results[0]->femeninos;
        $embarazadas    = $results[0]->embarazadas;
        $encamados      = $results[0]->encamados;
        $calificadas    = $results[0]->calificadas;
        $nocalificadas  = $results[0]->nocalificadas;
        $total          = $results[0]->totalregistradas;

        return response()->json([
            'totalregistradas' => $total,
            'masculinos'    => $masculinos,
            'femeninos'     => $femeninos,
            'embarazadas'   => $embarazadas,
            'encamados'     => $encamados,
            'calificadas'   => $calificadas,
            'nocalificadas' => $nocalificadas,
            'certificadas'  => $totalcertificadas[0]->total
        ]);
    }

    public function obtenerEstadisticasGenerales(Request $request)
    {
        $fechaInicio = $request->input('from');
        $fechaFin = $request->input('to');

        $query = DB::table('personas_certificadas')
            ->join('personas_discapacidades', 'personas_certificadas.personas_discapacidad_id', '=', 'personas_discapacidades.id')
            ->join('sexos as s', 'personas_discapacidades.sexo_id', '=', 's.id')
            ->selectRaw('
                count(personas_certificadas.id) as total_certificadas,
                sum(CASE WHEN s.id = 1 THEN 1 ELSE 0 END) as total_masculinos,
                sum(CASE WHEN personas_discapacidades.sexo_id = 3 THEN 1 ELSE 0 END) as total_femeninos,
                sum(CASE WHEN TIMESTAMPDIFF(YEAR, personas_discapacidades.fecha_nacimiento, CURDATE()) BETWEEN 0 AND 18 THEN 1 ELSE 0 END) as total_0_18,
                sum(CASE WHEN TIMESTAMPDIFF(YEAR, personas_discapacidades.fecha_nacimiento, CURDATE()) BETWEEN 19 AND 50 THEN 1 ELSE 0 END) as total_19_50,
                sum(CASE WHEN TIMESTAMPDIFF(YEAR, personas_discapacidades.fecha_nacimiento, CURDATE()) > 50 THEN 1 ELSE 0 END) as total_mas_50
            ');

        if ($fechaInicio && $fechaFin) {
            $query->whereBetween('personas_certificadas.fecha_emision', [Carbon::parse($fechaInicio)->toDateString(), Carbon::parse($fechaFin)->toDateString()]);
        }

        $estadisticas = $query->first();

        return response()->json($estadisticas);
    }

    public function getCertificadosPorEstado(Request $request, $estado_id = null)
    {
        $estadoId = $estado_id;

        $query = DB::table('personas_certificadas')
            ->join('personas_discapacidades', 'personas_certificadas.personas_discapacidad_id', '=', 'personas_discapacidades.id')
            ->join('estados', 'personas_discapacidades.estado_id', '=', 'estados.id')
            ->selectRaw('count(personas_certificadas.id) as total, estados.nombre, estados.id as estado_id');

        if ($estadoId) {
            $query->where('personas_discapacidades.estado_id', $estadoId);
        }

        $results = $query->groupBy('personas_discapacidades.estado_id')
            ->orderBy('total', 'desc')
            ->get();

        return response()->json($results);
    }

    public function getPersonByState(Request $request)
    {
        $estadoId = $request->input('estado_id');

        $query = DB::table('personas_discapacidades');

        if ($estadoId) {
            $query->where('personas_discapacidades.estado_id', $estadoId);
        }

        $results = $query->orderBy('nombres', 'desc')
            ->get();

        return response()->json($results);
    }


    public function getPersonCertificateByState()
    {
        $results = DB::table('personas_certificadas')

            ->join('estados', 'personas_certificadas.estado_id', '=', 'estados.id')
            ->selectRaw('count(*) as total, estados.nombre')
            ->groupBy('personas_certificadas.estado_id')
            ->orderBy('total', 'desc')
            ->get();
        return response()->json($results);
    }
    public function getBonus()
    {
        $results = DB::table('personas_discapacidades as p')
            ->selectRaw('count(*) as total, COALESCE(p.bonoJose, "Sin Registrar") as bonoJose')
            ->groupBy('p.bonoJose')
            ->get();
        return response()->json($results);
    }



    public function getRangeAge()
    {
        $edades = [];

        $today = Carbon::now();

        $edades[] = [
            "tipo" => "Menores de 18 años",
            "Total" => DB::table('personas_discapacidades')
                ->where(DB::raw('YEAR(CURDATE()) - YEAR(fecha_nacimiento)'), '<', 18)
                ->count()/* DB::table('personas_discapacidades AS p')
                ->where('p.fecha_nacimiento', '>', $today->subYears(18))
                ->count() */
        ];

        $edades[] = [
            "tipo" => "Adulto 18 a 35 años",
            "Total" => DB::table('personas_discapacidades')
                ->whereBetween(DB::raw('YEAR(CURDATE()) - YEAR(fecha_nacimiento)'), [18, 35])
                ->count()
        ];

        $edades[] = [
            "tipo" => "Adulto Mayor 36 a 60 años",
            "Total" => DB::table('personas_discapacidades')
                ->whereBetween(DB::raw('YEAR(CURDATE()) - YEAR(fecha_nacimiento)'), [36, 60])
                ->count()
        ];

        $edades[] = [
            "tipo" => "Tercera Edad más de 50 años",
            "Total" => DB::table('personas_discapacidades')
                ->where(DB::raw('YEAR(CURDATE()) - YEAR(fecha_nacimiento)'), '>', 50)
                ->count()
        ];

        // Combine "Tercera Edad" categories (optional)
        if (array_key_exists('Tercera Edad más de 50 años', $edades)) {
            $edades[] = [
                "tipo" => "Tercera Edad",
                "Total" => $edades['Tercera Edad más de 50 años']['Total'] + $edades['Tercera Edad mas de 60 años']['Total']
            ];
            unset($edades['Tercera Edad mas de 60 años']);
        }
        return $edades;
    }
    public function getSpecificDisability(Request $request)
    {
        $results = DB::table('personas_discapacidades_tipos_discapacidades as p')
            ->selectRaw('count(e.id) as total, e.nombre as valorDiscapacidadEspecifica')
            ->join('tipos_discapacidad_general as e', 'p.tipos_discapacidad_general_id', '=', 'e.id')
            ->groupBy('e.nombre')
            ->orderBy('total', 'desc')
            ->get();

        return response()->json($results);
    }
    public function getGeneralDisability(Request $request)
    {
        $results = DB::table('personas_discapacidades_tipos_discapacidades as p')
            ->selectRaw('count(f.id) as total, f.nombre as valorDiscapacidadGeneral')
            ->join('tipos_discapacidad_especifica as f', 'p.tipos_discapacidad_especifica_id', '=', 'f.id')
            ->groupBy('f.nombre')
            ->orderBy('total', 'desc')
            ->get();

        return response()->json($results);
    }

    public function getEmpresasRegister(Request $request)
    {
        $fechaInicio = $request->input('from');
        $fechaFin = $request->input('to');

        $query = DB::table('empresas as e')
            ->join('tipos_empresas as te', 'e.tipos_empresa_id', '=', 'te.id')
            ->join('actividades_economicas as ae', 'e.actividades_economica_id', '=', 'ae.id')
            ->join('estados', 'e.estado_id', '=', 'estados.id')
            ->select(
                'e.id',
                'e.nombre',
                'e.rif',
                'e.telefono1',
                'e.telefono2',
                'e.telefono3',
                DB::raw('e.created_at as fecha_reg'), // Usamos DB::raw para el alias
                'e.objeto_empresa',
                'e.correo_electronico',
                DB::raw('CASE e.status_id WHEN 1 THEN "Empresa Activa" WHEN 0 THEN "Empresa Inactiva" ELSE "Eliminada" END as status'),
                'ae.nombre as actividad_economica',
                'te.nombre as tipo_empresa',
                'estados.nombre as estado'
            );

        if ($fechaInicio && $fechaFin) {
            $query->whereBetween('e.created_at', [Carbon::parse($fechaInicio)->toDateString(), Carbon::parse($fechaFin)->toDateString()]);
        }

        $results = $query->get();



        return response()->json(["data" => $results]);
    }
    public function getPcdCertificadas(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        // ── Base query (lean SQL, sin Eloquent) ──
        $baseQuery = DB::table('personas_certificadas as pc')
            ->join('personas_discapacidades as pd', 'pc.personas_discapacidad_id', '=', 'pd.id')
            ->leftJoin('sexos as s', 'pd.sexo_id', '=', 's.id')
            ->leftJoin('tipos_cedulas as tc', 'pd.tipos_cedula_id', '=', 'tc.id')
            ->leftJoin('estados as est', 'pd.estado_id', '=', 'est.id')
            ->leftJoin('municipios as mun', 'pd.municipio_id', '=', 'mun.id')
            ->leftJoin('parroquias as par', 'pd.parroquia_id', '=', 'par.id');

        if ($startDate && $endDate) {
            $baseQuery->whereBetween('pc.created_at', [
                Carbon::parse($startDate)->startOfDay(),
                Carbon::parse($endDate)->endOfDay(),
            ]);
        }

        $selectColumns = [
            'pc.numero_certificado as num_certf',
            DB::raw("IFNULL(tc.nombre, 'Sin especificar') as tipo_doc"),
            'pd.cedula',
            'pd.nombres',
            'pd.apellidos',
            DB::raw("IFNULL(s.nombre, 'Sin especificar') as sexo"),
            'pd.fecha_nacimiento as fech_nac',
            DB::raw("TIMESTAMPDIFF(YEAR, pd.fecha_nacimiento, CURDATE()) as edad"),
            DB::raw("IFNULL(est.nombre, 'Sin especificar') as estado"),
            DB::raw("IFNULL(mun.nombre, 'Sin especificar') as municipio"),
            DB::raw("IFNULL(par.nombre, 'Sin especificar') as parroquia"),
            'pd.correo_electronico',
            'pd.telefono1',
            'pd.telefono2',
            DB::raw("DATE_FORMAT(pc.created_at, '%d-%m-%Y') as fech_certf"),
            DB::raw("DATE_FORMAT(pc.created_at, '%d-%m-%Y') as fecha_certificacion"),
            DB::raw("DATE_FORMAT(pc.created_at, '%d-%m-%Y') as emision"),
            DB::raw("DATE_FORMAT(DATE_ADD(pc.created_at, INTERVAL 10 YEAR), '%d-%m-%Y') as vencimiento"),
            'pc.created_by as certf_por',
            'pd.created_by as registrado_por',
            DB::raw("DATE_FORMAT(pd.created_at, '%d-%m-%Y') as fecha_registro"),
        ];

        // ── DataTables server-side processing ──
        $draw = (int) $request->input('draw', 0);

        if ($draw > 0) {
            // Total sin filtrar (con rango de fechas si aplica)
            $recordsTotal = (clone $baseQuery)->count();

            // Búsqueda global de DataTables
            $searchValue = $request->input('search.value', '');
            $filteredQuery = clone $baseQuery;
            if ($searchValue !== '') {
                $filteredQuery->where(function ($q) use ($searchValue) {
                    $q->where('pd.cedula', 'LIKE', "%{$searchValue}%")
                      ->orWhere('pd.nombres', 'LIKE', "%{$searchValue}%")
                      ->orWhere('pd.apellidos', 'LIKE', "%{$searchValue}%")
                      ->orWhere('pc.numero_certificado', 'LIKE', "%{$searchValue}%");
                });
            }

            $recordsFiltered = (clone $filteredQuery)->count();

            // Ordenamiento
            $orderColumnIndex = (int) $request->input('order.0.column', 0);
            $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
            $orderableColumns = ['fech_certf', 'nombres', 'apellidos', 'cedula'];
            $orderColumn = $orderableColumns[$orderColumnIndex] ?? 'pc.created_at';
            // Para ordenar por fecha real (no formateada)
            if (in_array($orderColumn, ['fech_certf', 'fecha_certificacion'])) {
                $orderColumn = 'pc.created_at';
            }
            $filteredQuery->orderBy($orderColumn, $orderDir);

            // Paginación
            $start = (int) $request->input('start', 0);
            $length = (int) $request->input('length', 50);
            $length = min($length, 500); // máximo 500 por página

            $data = $filteredQuery->select($selectColumns)
                ->offset($start)
                ->limit($length)
                ->get();

            return response()->json([
                'draw' => $draw,
                'recordsTotal' => $recordsTotal,
                'recordsFiltered' => $recordsFiltered,
                'data' => $data,
            ]);
        }

        // ── Fallback: sin server-side (limitar a 1000 para evitar OOM) ──
        $resultados = (clone $baseQuery)->select($selectColumns)
            ->orderBy('pc.created_at', 'desc')
            ->limit(1000)
            ->get();

        return response()->json(['data' => $resultados]);
    }


    public function getPcdNoCertificadas(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = DB::table('personas_discapacidades as pd')
            ->leftJoin('personas_certificadas as pc', 'pd.id', '=', 'pc.personas_discapacidad_id')
            ->whereNull('pc.id')
            ->select(
                'pd.nombres',
                'pd.apellidos',
                'pd.cedula',
                'pd.created_at as fecha_registro',

            );

        if ($startDate && $endDate) {
            $query->whereBetween('pd.created_at', [Carbon::parse($startDate)->toDateString(), Carbon::parse($endDate)->toDateString()]);
        }

        $resultados = $query->get();

        return response()->json(['data' => $resultados]);
    }

    public function getDataGestion(Request $request)
    {
        $atenciones = GfamAttendance::all()->count();
        $formaciones = TrainingRequest::all()->count();
        $interpretes = GsInterpreter::all()->count();
        $ong = Ong::all()->count();

        return response()->json([
            'atenciones' => $atenciones,
            'formaciones' => $formaciones,
            'interpretes' => $interpretes,
            'ong' => $ong
        ]);
    }

    public function getTrainingRequestByWorkshop(Request $request)
    {
        $trainingCounts = DB::table('gform_workshops as w')
            ->join('gform_training_request as tr', 'w.id', '=', 'tr.workshop_id')
            ->select('w.description as name', DB::raw('count(*) as value'))
            ->groupBy('w.description')
            ->get();
        return response()->json($trainingCounts);
    }

    public function getInterpretesRegister(Request $request)
    {
        $interpreter = GsInterpreter::with('typeInterpreter', 'estado', 'municipio', 'parroquia')->get();
        return response()->json(['data' => $interpreter]);

        // return response()->json($trainingCounts);

    }

    public function getResumenGestion(Request $request)
    {



        $trades_performed = DB::table('gs_interpreters as gsi')
            ->join('gs_interpreter_performances as gsip', 'gsi.id', '=', 'gsip.gs_interpreter_id')
            ->where('gsip.trades_performed', 'guia_interprete')->count();
        $alphabetic_systems = DB::table('gs_interpreters as gsi')
            ->join('gs_interpreter_performances as gsip', 'gsi.id', '=', 'gsip.gs_interpreter_id')
            ->where('gsip.alphabetic_systems', 'braille')->count();
        $masculino = DB::table('gs_interpreters as gsi')
            ->join('gs_interpreter_performances as gsip', 'gsi.id', '=', 'gsip.gs_interpreter_id')
            ->where('gsi.sex', 1)
            ->where('gsip.level_reached', 'consolidado')->count();
        $femenino = DB::table('gs_interpreters as gsi')
            ->join('gs_interpreter_performances as gsip', 'gsi.id', '=', 'gsip.gs_interpreter_id')
            ->where('gsi.sex', 2)
            ->where('gsip.level_reached', 'consolidado')->count();

        $con_discapacidad = GfamPcdAdvices::where('have_a_disability', 1)->count();

        $sin_discapacidad = GfamPcdAdvices::where('have_a_disability', 0)->count();





        return response()->json([
            'trades_performed' => $trades_performed,
            'alphabetic_systems' => $alphabetic_systems,
            'masculinos' => $masculino,
            'femeninos' => $femenino,
            'con_discapacidad' => $con_discapacidad,
            'sin_discapacidad' => $sin_discapacidad
        ]);
    }
}
