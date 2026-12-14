<?php

namespace App\Http\Controllers\Admin\Gestion\Familia;


use App\Models\State;
use App\Models\Gender;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\BaseHelper;
use Illuminate\Http\Request;
use App\Models\TipoDiscapacidad;
use App\Models\GradoDiscapacidad;
use App\Models\Gestion\GfInterview;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Gestion\GfamAttendance;
use App\Models\Gestion\GfamPcdAdvices;
use App\Models\Gestion\GfMedical;

class MedicalController extends Controller
{
    protected $_table = "gf_medicals";
    protected $_module = "admin/gestion/familia/medical";
    protected $_model = GfMedical::class;
    protected $_title = "Datos Medicos";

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

        if (\request()->ajax()) {

            $paginate = Paginate::get($this->_model, $request, $this->_table);


            return response()->json($paginate);
        }

        return view(strtolower($this->_module . "." . __FUNCTION__));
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
        $genders    = Gender::all();

        $gradosdiscapacidad = GradoDiscapacidad::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj', 'gradosdiscapacidad', 'Tipodiscapacidad', 'genders'));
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
            $request['receive_medical_treatment']  = ($request->receive_medical_treatment == 'on' || $request->receive_medical_treatment == 1) ? 1 : 0;
            $request['receive_rehabilitation']     = ($request->receive_rehabilitation == 'on' || $request->receive_rehabilitation == 1) ? 1 : 0;
            $request['has_pcd_certificate']        = ($request->has_pcd_certificate == 'on' || $request->has_pcd_certificate == 1) ? 1 : 0;

            $obj =  $this->_model::updateOrCreate(
                ['id' => $request->id],
                $request->all()
            );

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return response()->json(['mjs' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage(), 'error' => true]);
        }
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
}
