<?php

namespace App\Http\Controllers\Admin\Gestion\Familia;

use PDF;
use App\Models\State;
use App\Models\Gender;
use App\Models\Parish;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\BaseHelper;
use App\Models\Municipality;
use App\Models\Relationship;
use Illuminate\Http\Request;
use App\Models\TypeInterpreter;
use App\Models\TipoDiscapacidad;
use App\Models\Gestion\GfBalance;
use App\Models\Gestion\GfMedical;
use App\Models\GradoDiscapacidad;
use Illuminate\Support\Facades\DB;
use App\Models\Gestion\GfInterview;
use App\Http\Controllers\Controller;
use App\Models\Gestion\GfActionPlan;
use Illuminate\Support\Facades\Auth;
use App\Models\Gestion\GfEtiological;
use App\Models\Gestion\GfInstitution;
use App\Models\Gestion\GfResultCases;
use App\Models\Gestion\GfSocioFamily;
use App\Models\Gestion\GfamAttendance;
use App\Models\Gestion\GfamPcdAdvices;
use App\Models\Gestion\GfSocialReport;
use App\Models\Gestion\GfSocioEconomic;
use App\Models\Gestion\GfAttentionMedical;
use App\Models\Gestion\GfSocioFamilyGroup;
use App\Models\Gestion\GfamScheduleApoinment;
use App\Models\Gestion\GfSocialReportFamilyGroup;


class AttendancesController extends Controller
{

    protected $_table  = "gfam_attendances";
    protected $_module = "admin/gestion/familia/attendances";
    protected $_model  = GfamAttendance::class;
    protected $_model2 = GfamPcdAdvices::class;
    protected $_model3 = GfamScheduleApoinment::class;
    protected $_title  = "Solicitantes";

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {

        $user = Auth::user();
        $roleuser = $user->role->name;
        $socialWorkerId = $user->id;

        if (\request()->ajax()) {
            $baseQuery = $this->_model::query();
            $relationsToLoad = ['pcd', 'pcd.interview', 'pcd.appointments', 'pcd.resultcase'];

            if ($roleuser === 'trabajo_social') {
                $baseQuery->whereHas('pcd.appointments', function ($query) use ($socialWorkerId) {
                    $query->where('social_worker_id', $socialWorkerId);
                });
            }

            //$paginate = Paginate::get($this->_model, $request, $this->_table, ['pcd', 'pcd.interview']);
            $paginate = Paginate::get($baseQuery, $request, $this->_table, $relationsToLoad);


            return response()->json($paginate);
        }

        $socialworker = DB::table('fos_user as fu')->join('roles as r', 'fu.role_id', '=', 'r.id')
            ->select('fu.id', 'fu.first_name', 'fu.last_name')
            ->where('r.slug', 'trabajo_social')
            ->get();

        $tipointerpretes    = TypeInterpreter::all();
        
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('socialworker', 'roleuser', 'tipointerpretes'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $obj = new $this->_model();
        $states    = State::all();
        $gender    = Gender::all();
        $gradosdiscapacidad = GradoDiscapacidad::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        $metodo = 'create';

        $socialworker = DB::table('fos_user as fu')->join('roles as r', 'fu.role_id', '=', 'r.id')
            ->select('fu.id', 'fu.first_name', 'fu.last_name')
            ->where('r.slug', 'trabajo_social')
            ->get();

        $relationship       = Relationship::all();

        $tipointerpretes    = TypeInterpreter::all();

        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj', 'states', 'gender', 'gradosdiscapacidad', 'Tipodiscapacidad', 'metodo', 'socialworker', 'relationship', 'tipointerpretes'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $this->validate($request, $this->_getValidations('store'));

        try {

            $data = $request->except('tab');
            $id = $request->input('id');
            switch ($request->tab) {
                case 'tab1':
                    $obj = $this->_model::updateOrCreate(
                        ['id' => $id],
                        $data
                    );
                    break;
                case 'tab2':

                    $obj = $this->_model2::updateOrCreate(
                        ['id' => $id],
                        $data
                    );
                    break;
                case 'tab3':
                    $obj = $this->_model3::updateOrCreate(
                        ['id' => $id],
                        $data
                    );
                    break;
            }


            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return response()->json(['data' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage(), "success" => false, 'error' => true]);
        }
        //return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {

        $obj = $this->_model::with('pcd')->where('id', $id)->firstOrFail();

        $states    = State::all();
        $gender    = Gender::all();
        $gradosdiscapacidad = GradoDiscapacidad::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        $metodo = 'show';
        $socialworker = DB::table('fos_user as fu')->join('roles as r', 'fu.role_id', '=', 'r.id')
            ->select('fu.id', 'fu.first_name', 'fu.last_name')
            ->where('r.slug', 'trabajo_social')
            ->get();

        $relationship       = Relationship::all();
        $tipointerpretes    = TypeInterpreter::all();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj', 'states', 'gender', 'gradosdiscapacidad', 'Tipodiscapacidad', 'metodo', 'socialworker', 'relationship', 'tipointerpretes'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $obj = $this->_model::with('pcd')->where('id', $id)->firstOrFail();
        $states    = State::all();
        $gender    = Gender::all();
        $gradosdiscapacidad = GradoDiscapacidad::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        $metodo = 'edit';

        $socialworker = DB::table('fos_user as fu')->join('roles as r', 'fu.role_id', '=', 'r.id')
            ->select('fu.id', 'fu.first_name', 'fu.last_name')
            ->where('r.slug', 'trabajo_social')
            ->get();


        $relationship       = Relationship::all();

        $tipointerpretes    = TypeInterpreter::all();

        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj', 'states', 'gender', 'gradosdiscapacidad', 'Tipodiscapacidad', 'metodo', 'socialworker', 'relationship', 'tipointerpretes'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, $this->_getValidations('update', $id));

        try {

            $all = $request->all();
            $obj = GfamScheduleApoinment::find($id)->fill($all);
            $obj->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return response()->json(["data" => $obj, "success" => true]);
        }

        return response()->json(["data" => $obj, "success" => true]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $obj = $this->_model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return back()->with('success', __($this->_SUCCESS_MSG));
    }

    public function destroyCita($id)
    {
        try {
            $obj = GfamScheduleApoinment::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return response()->json(["error" => __($this->_ERROR_MSG)]);
        }
        response()->json(["data" => $obj, "success" => true]);
    }

    public function getMunicipios($id)
    {
        $municipalitybystate = Municipality::where('estado_id', $id)->get();
        return response()->json($municipalitybystate);
    }

    public function getParishes($id)
    {
        $parishes = Parish::where('municipio_id', $id)->get();
        return response()->json($parishes);
    }

    public function getInitialInterview($id)
    {

        $gfampcdadvices     = GfamPcdAdvices::with('sexo', 'gradodiscapacidad')->where('gfam_attendance_id', $id)->first();
        $gfamattendance     = GfamAttendance::where('id', $id)->first();
        $gradosdiscapacidad = GradoDiscapacidad::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        $states             = State::all();
        $genders            = Gender::all();
        //edit code initial interview
        $initialinterview = GfInterview::where('gfam_pcd_advice_id', $gfampcdadvices->id)->first();
        //dd($initialinterview);
        $medical = GfMedical::where('gfam_pcd_advice_id', $gfampcdadvices->id)->first();
        $etilogical = GfEtiological::where('gfam_pcd_advice_id', $gfampcdadvices->id)->first();
        $sociofamily = GfSocioFamily::where('gfam_pcd_advice_id', $gfampcdadvices->id)->first();
        if ($sociofamily)
            $institución = GfInstitution::where('gfam_socio_family_id', $sociofamily->id)->first();
        else
            $institución = null;
        $socioeconomic = GfSocioEconomic::where('gfam_pcd_advice_id', $gfampcdadvices->id)->first();
        $socialreport  = GfSocialReport::where('gfam_pcd_advice_id', $gfampcdadvices->id)->first();
        //dd($socialreport);
        $resultcase  = GfResultCases::where('gfam_pcd_advice_id', $gfampcdadvices->id)->first();


        $especialidades     = [
            /* 'trabajo_social'            => 'Trabajo Social', */
            'psicopedagogia'            => 'Psicopedagogía',
            'docente_regular'           => 'Docente Regular',
            'terapista_de_lenguaje'     => 'Terapista de Lenguaje',
            'terapista_ocupacional'     => 'Terapista Ocupacional',
            'psicologia'                => 'Psicología',
            'medico'                    => 'Médico',
            'terapia_de_lenguaje'       => 'Terapia de Lenguaje',
        ];

        return view('admin.gestion.familia.attendances.initialinterview', compact(
            'gfampcdadvices',
            'gradosdiscapacidad',
            'Tipodiscapacidad',
            'states',
            'genders',
            'especialidades',
            'initialinterview',
            'medical',
            'etilogical',
            'sociofamily',
            'socioeconomic',
            'socialreport',
            'resultcase',
            'institución',
            'gfamattendance'
        ));
    }

    public function pdfShowInformeIntegral($id)
    {

        $gfampcdadvices     = GfamPcdAdvices::with('sexo', 'discapacidad', 'gradodiscapacidad', 'state', 'municipality', 'parishes', 'attendances')->find($id);

        $actionplan = GfActionPlan::where('gfam_pcd_advices_id', $id)->first();

        if ($actionplan) {
            $atentionmedical = GfAttentionMedical::where('gf_action_plan_id', $actionplan->id)->first();
        }

        //dd($gfampcdadvices);
        $gradosdiscapacidad = GradoDiscapacidad::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        $states             = State::all();
        $genders            = Gender::all();
        //edit code initial interview
        $initialinterview   = GfInterview::where('gfam_pcd_advice_id', $id)->first();
        $medical            = GfMedical::where('gfam_pcd_advice_id', $id)->first();

        $etilogical         = GfEtiological::where('gfam_pcd_advice_id', $id)->get();

        $sociofamily        = GfSocioFamily::where('gfam_pcd_advice_id', $id)->first();

        if ($sociofamily) {
            $institucion    = GfInstitution::where('gfam_socio_family_id', $sociofamily->id)->first();
            $familygroup    = GfSocioFamilyGroup::with('sexo', 'discapacidad')->where('gfam_socio_family_id', $sociofamily->id)->get();
            //dd($familygroup);
        } else {
            $institucion = null;
            $familygroup = null;
        }

        $socioeconomic      = GfSocioEconomic::where('gfam_pcd_advice_id', $id)->first();
        if ($sociofamily) {
            $balance        = GfBalance::where('gf_socioeconomic_id', $socioeconomic->id)->get();
        } else {
            $balance = null;
        }
        $socialreport       = GfSocialReport::where('gfam_pcd_advice_id', $id)->first();
        if ($socialreport) {
            $socialreportfamilygroup = GfSocialReportFamilyGroup::with('sexo', 'discapacidad')->where('gf_social_report_id', $socialreport->id)->get();
        } else {
            $socialreportfamilygroup = null;
        }
        $resultcase  = GfResultCases::where('gfam_pcd_advice_id', $id)->first();
        return PDF::loadView('admin.gestion.familia.attendances.pdf.informeintegral', compact(
            'id',
            'gfampcdadvices',
            'gradosdiscapacidad',
            'Tipodiscapacidad',
            'states',
            'genders',
            'initialinterview',
            'medical',
            'etilogical',
            'sociofamily',
            'socioeconomic',
            'socialreport',
            'resultcase',
            'institucion',
            'familygroup',
            'balance',
            'socialreportfamilygroup'
        ))->setOption('page.size', 'letter')->stream('informeintegral.pdf');
    }

    public function getDiscapacidadEspecificaById($id)
    {
        $discapacidadespecifica = DB::table('tipos_discapacidad_especifica as tde')
            ->where('tde.tipo_discapacidad_general_id', $id)
            ->get();

        return response()->json($discapacidadespecifica);
    }

    public function CloseCase($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $closecase = $this->_model::find($id);
                if ($closecase) {
                    $this->_model::where('id', $id)->update(['status' => 'cerrado']);

                    $closecasepcd = $this->_model2::where('gfam_attendance_id', $id)->first();
                    if ($closecasepcd) {
                        $this->_model2::where('gfam_attendance_id', $id)->update(['status' => 'cerrado']);
                    }
                }
            });

            return response()->json(['message' => 'Caso cerrado con éxito.', 'success' => true], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al cerrar el caso: ' . $e->getMessage()], 500);
        }
    }
    public function CloseCaseTemp($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $closecase = $this->_model::find($id);
                if ($closecase) {
                    $this->_model::where('id', $id)->update(['status' => 'abordado']);

                    $closecasepcd = $this->_model2::where('gfam_attendance_id', $id)->first();
                    if ($closecasepcd) {
                        $this->_model2::where('gfam_attendance_id', $id)->update(['status' => 'abordado']);
                    }
                }
            });

            return response()->json(['message' => 'Caso Propuesto para Cierre temporalmente.', 'success' => true], 200);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error al cerrar el caso: ' . $e->getMessage()], 500);
        }
    }
    // ...existing code...
}
