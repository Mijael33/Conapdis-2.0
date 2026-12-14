<?php

namespace App\Http\Controllers;

use App\Models\State;
use App\Models\Gender;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use App\Models\GsInterpreter;
use App\Models\RequestResponse;
use App\Models\TrainingRequest;
use App\Models\TipoDiscapacidad;
use App\Models\GradoDiscapacidad;
use App\Models\RequirementTraining;
use App\Models\TrainingAttendances;
use App\Http\Controllers\Controller;
use App\Models\FormationRequirement;
use App\Models\Gestion\GfamPcdAdvices;

class GsInterpreterReferenceController extends Controller
{

    protected $_table   = "gform_training_request";
    protected $_module  = "interpreters";
    protected $_model   = TrainingRequest::class;
    protected $_model_2 = RequestResponse::class;
    protected $_title  = "Listado de Interpretes";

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

        /*         if (\request()->ajax()) {

            $paginate = Paginate::get($this->_model, $request, $this->_table, ['workshop', 'attendances']);


            return response()->json($paginate);
        } */
       return redirect()->route('wizard.step2', 1);
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(GsInterpreter $interpreter)
    {
        dd("aca");
        return view('wizard.step2', compact('interpreter'));
        return view(strtolower($this->_module . "." . __FUNCTION__));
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
        $this->validate($request, $this->_getValidations('store'));

        try {

            $obj = $this->_model_2::create($request->all());
            if ($obj) {
                $trainingrequest = TrainingRequest::where('id', $request->gform_training_request_id)->first();
                $trainingrequest->update(['status' => $request->request_response]);
            }

            return response()->json(["data" => $obj, "success" => true]);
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

    public function register()
    {
        return view('interpreters.index');
    }
}
