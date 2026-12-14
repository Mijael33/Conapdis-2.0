<?php

namespace App\Http\Controllers\Admin\Gestion\Familia;

use App\Models\State;
use App\Models\Gender;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\BaseHelper;
use App\Models\Municipality;
use Illuminate\Http\Request;
use App\Models\TipoDiscapacidad;
use App\Models\GradoDiscapacidad;
use App\Http\Controllers\Controller;
use App\Models\Gestion\GfamPcdAdvices;
use App\Models\Gestion\GfamScheduleApoinment;

class GfamScheduleApoinmentController extends Controller
{

    protected $_table = "gfam_schedule_apoinments";
    protected $_module = "admin/gestion/familia/schedule_apoinments";
    protected $_model = GfamScheduleApoinment::class;
    protected $_title = "Asignación de Cita";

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

            //$paginate = Paginate::get($this->_model, $request, $this->_table);
            $data = GfamScheduleApoinment::with('pcd')->get();

            return response()->json($data);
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
        $gender    = Gender::all();
        $gradosdiscapacidad = GradoDiscapacidad::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj', 'states', 'gender', 'gradosdiscapacidad', 'Tipodiscapacidad'));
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
            $obj = $this->_model::create($request->all());

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {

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

    public function getScheduleApoinmentsByPcd($id)
    {
        if (\request()->ajax()) {
            $data = GfamScheduleApoinment::where('gfam_pcd_advices_id', $id)->get();
            return response()->json($data);
        }

        return view(strtolower($this->_module . "." . __FUNCTION__));
    }
}
