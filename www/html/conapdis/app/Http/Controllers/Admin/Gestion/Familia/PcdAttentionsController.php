<?php

namespace App\Http\Controllers\Admin\Gestion\Familia;

use PDF;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use App\Helpers\BaseHelper;
use Illuminate\Http\Request;
use App\Models\TipoDiscapacidad;
use App\Models\GradoDiscapacidad;
use App\Http\Controllers\Controller;
use App\Models\Gestion\GfActionPlan;
use Illuminate\Support\Facades\Auth;
use App\Models\Gestion\GfSpecialistCases;
use App\Models\Gestion\GfAttentionMedical;
use App\Models\Gestion\GfAttentionPsicological;
use App\Models\Gestion\GfAttentionSpeechTherapist;
use App\Models\Gestion\GfAttentionPsicopedagogical;
use App\Models\Gestion\GfAttentionOcupationalTherapist;

class PcdAttentionsController extends Controller
{

    protected $_table = "gf_specialist_cases";
    protected $_module = "admin/gestion/familia/attentions";
    protected $_model = GfSpecialistCases::class;
    protected $_model_2 = GfActionPlan::class;
    protected $_title = "Datos de PCD que requiere la Atención";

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
        $userId = Auth::id();
       

        if (\request()->ajax()) {
            $query = GfSpecialistCases::join('gf_result_cases as gf', 'gf_result_case_id', '=', 'gf.id')
            ->join('gfam_pcd_advices as gfa', 'gf.gfam_pcd_advice_id', '=', 'gfa.id')
            ->leftJoin('gf_action_plans as pl', function ($join) {
                $join->on('gfa.id', '=', 'pl.gfam_pcd_advices_id')
                    ->where('pl.user_id', auth()->id());
            })
            ->select('gfa.*', 'pl.gfam_pcd_advices_id as have_plan', 'pl.user_id as assigned_to_user_id')
            ->where('assigned_to_user_id', auth()->id())
            ->get();
            
            
              // dd($advices);                       
            
            /* $advices = GfSpecialistCases::where('assigned_to_user_id', auth()->id())
                ->with('gfResultCase.gfamPcdAdvice')
                ->paginate(10)
                ->pluck('gfResultCase.gfamPcdAdvice'); */
           
          
            return response()->json(['data' =>$query]);

        }

        return view(strtolower($this->_module . "." . __FUNCTION__),compact('userId'));
        
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $obj = new $this->_model();

        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj'));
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
        //dd($request->all());
    // Use stable role code mapping; fall back to slug for legacy roles
    $current = Auth::user();
    $rolename = optional($current->role)->slug ?: '';

        $this->validate($request, $this->_getValidations('store'));
        $datarequest = $request->except('tab');
        try {
            if ($request->tab == 'tab1')
                $data =  $this->_model_2::updateOrCreate(['id' => $request->id],$datarequest);
            else
                switch ($rolename) {
                    case 'psicologia';
                        $request['is_pregnant'] = ($request->is_pregnant == 'on' || $request->is_pregnant == 1) ?   1 : 0;
                        $request['has_disability'] = ($request->has_disability == 'on' || $request->has_disability == 1) ?  1 : 0;
                        $request['sphincter_control'] = ($request->sphincter_control == 'on' || $request->sphincter_control == 1) ?  1 : 0;

                        $data =  GfAttentionPsicological::updateOrCreate(['id' => $request->id],$request->except('tab'));
                        break;
                    case 'psicopedagogia';
                        $request['is_studying'] = ($request->is_studying == 'on' || $request->is_studying == 1) ?   1 : 0;
                        $data =  GfAttentionPsicopedagogical::updateOrCreate(['id' => $request->id],$request->except('tab'));
                    case 'terapista_de_lenguaje';
                        $request['articulation_disorders'] = ($request->articulation_disorders == 'on' || $request->articulation_disorders == 1) ?   1 : 0;
                        $request['language_development_delay'] = ($request->language_development_delay == 'on' || $request->language_development_delay == 1) ?   1 : 0;
                        $request['language_disorders'] = ($request->language_disorders == 'on' || $request->language_disorders == 1) ?   1 : 0;
                        $request['requires_exam'] = ($request->requires_exam == 'on') ?   1 : 0;

                        $data =  GfAttentionSpeechTherapist::updateOrCreate(['id' => $request->id],$request->except('tab'));
                        break;
                    case 'terapista_ocupacional';
                        $data =  GfAttentionOcupationalTherapist::updateOrCreate(['id' => $request->id],$request->except('tab'));
                        break;
                    case 'medico';
                        $request['has_diagnosis'] = ($request->has_diagnosis == 'on' || $request->has_diagnosis == 1) ?   1 : 0;
                        $request['medical_treatment'] = ($request->medical_treatment == 'on' || $request->medical_treatment == 1) ?   1 : 0;

                        $data =  GfAttentionMedical::updateOrCreate(['id' => $request->id],$request->except('tab'));
                        break;
                }

            return response()->json(["data" => $data, "success" => true]);
        } catch (\Exception $e) {
            dd($e);
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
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
        $obj = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $obj = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj'));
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
            $obj = $this->_model::find($id)->fill($all);

            $obj->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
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

    public function getActionPlan($id)
    {
        $obj = [];
   
        $userId = Auth::id();
    $current = Auth::user();
    $rolename = optional($current->role)->slug ?: '';
       
            switch ($rolename) {
                case 'psicologia';
                    $actionplan = GfActionPlan::with('psicological')->where('gfam_pcd_advices_id',$id)->where('user_id',$userId)->first();
                break;
                case 'psicopedagogia';
                    $actionplan = GfActionPlan::with('psicopedagogical')->where('gfam_pcd_advices_id',$id)->where('user_id',$userId)->first();
                break;
                case 'terapista_de_lenguaje';
                    $actionplan = GfActionPlan::with('terapista')->where('gfam_pcd_advices_id',$id)->where('user_id',$userId)->first();
                break;
                case 'terapista_ocupacional';
                    $actionplan = GfActionPlan::with('ocupacional')->where('gfam_pcd_advices_id',$id)->where('user_id',$userId)->first();
                break;
                case 'medico';
                    $actionplan = GfActionPlan::with('medical')->where('gfam_pcd_advices_id',$id)->where('user_id',$userId)->first();
                break;
            }

        return view('admin.gestion.familia.attentions.actionplan', compact('id', 'obj', 'rolename','userId','actionplan'));
    }

    public function pdfShow($id)
    {
        
        $userId = Auth::id();
        $rolename = Utilities::roleConect()->slug;

            switch ($rolename) {
                case 'psicologia';
                    $actionplan = GfActionPlan::with('psicological','pcdAdvices')->where('gfam_pcd_advices_id',$id)->where('user_id',$userId)->first();
                break;
                case 'psicopedagogia';
                    $actionplan = GfActionPlan::with('psicopedagogical','pcdAdvices')->where('gfam_pcd_advices_id',$id)->where('user_id',$userId)->first();
                break;
                case 'terapista_de_lenguaje';
                    $actionplan = GfActionPlan::with('terapista','pcdAdvices')->where('gfam_pcd_advices_id',$id)->where('user_id',$userId)->first();
                 
                break;
                case 'terapista_ocupacional';
                    $actionplan = GfActionPlan::with('ocupacional','pcdAdvices')->where('gfam_pcd_advices_id',$id)->where('user_id',$userId)->first();
                    //dd($actionplan);
                break;
                case 'medico';
                    $actionplan = GfActionPlan::with('medical','pcdAdvices')->where('gfam_pcd_advices_id',$id)->where('user_id',$userId)->first();
                break;
            }
       

        return PDF::loadView('admin.gestion.familia.attentions.pdfattentions', compact('id', 'rolename','userId','actionplan'))->stream('Informe Individual.pdf');
    }
}
