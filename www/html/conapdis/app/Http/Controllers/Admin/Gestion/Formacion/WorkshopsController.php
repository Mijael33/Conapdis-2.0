<?php

namespace App\Http\Controllers\Admin\Gestion\Formacion;

// ...existing code...

use App\Models\State;
use App\Models\Gender;
use App\Helpers\Helpers;
use App\Models\Workshop;
use App\Helpers\Paginate;
use App\Helpers\FileUpload;
use Illuminate\Http\Request;
use App\Models\RequestResponse;
use App\Models\TrainingContent;
use App\Models\TipoDiscapacidad;
use App\Models\GradoDiscapacidad;
use App\Models\TrainingAttendances;
use App\Http\Controllers\Controller;
use App\Models\FormationRequirement;
use App\Models\Gestion\GfamPcdAdvices;
use Illuminate\Support\Facades\Storage;


class WorkshopsController extends Controller
{


    protected $_table   = "gform_workshops";
    protected $_table2  = "gform_training_content";
    protected $_module  = "admin/gestion/formacion/workshop";
    protected $_model   = Workshop::class;
    protected $_model2  = TrainingContent::class;
    protected $_title  = "Talleres";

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

            $paginate = Paginate::get($this->_model, $request, $this->_table,[
                'coordinationModule',
                'coordinationWorkshop',
            ]);


            return response()->json($paginate);
        }

        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function getData(Request $request, $id)
    {
        $paginate = Paginate::get(
            $this->_model2,
            $request,
            $this->_table2,
            null,
            function ($query) use ($request, $id) {
                return $query->where('workshop_id', $id);
            }
        );

        return response()->json($paginate);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $obj = new $this->_model();
        $coordination_modules = \App\Models\CoordinationModule::all();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj', 'coordination_modules'));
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
        $request->validate([
            'format' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'format_reverse' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $dataToSave = $request->all();

        try {

            if ($request->hasFile('format')) {
                $originalFilename = $request->file('format')->getClientOriginalName();
                $dataToSave['format'] = $originalFilename;
                FileUpload::storeImage($request, 'app/public/images/fondos', 'format');
            }
            if ($request->hasFile('format_reverse')) {
                $originalFilename = $request->file('format_reverse')->getClientOriginalName();
                $dataToSave['format_reverse'] = $originalFilename;
                FileUpload::storeImage($request, 'app/public/images/fondos', 'format_reverse');
            }
            $obj = $this->_model::create($dataToSave);
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    public function contentWorkshop($id)
    {
        $obj = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj'));
    }

    public function storeContent(Request $request)
    {
        try {

            $obj = $this->_model2::updateOrCreate(
                ['id' => $request->id],
                $request->all()
            );
            //$obj = $this->_model2::create($request->all());

        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);

            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return response()->json(["data" => $obj, "success" => true]);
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
        $coordination_modules = \App\Models\CoordinationModule::all();
        $content = TrainingContent::where('workshop_id', $obj->id)->get();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj', 'content', 'coordination_modules'));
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
        $coordination_modules = \App\Models\CoordinationModule::all();
        $coordination_workshops = [];
        if ($obj->coordination_module_id) {
            $coordination_workshops = \App\Models\CoordinationWorkshop::where('coordination_module_id', $obj->coordination_module_id)->get();
        }
        
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj', 'coordination_modules', 'coordination_workshops'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */

    public static function storeFondo($request, $obj)
    {
        //$path = storage_path('app/public/images/fondos');
        $path = storage_path('app/public/fondos');

        try {
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
        } catch (\Exception $e) {
            dd("catch error");
        }

        $nombreOriginal = $request->file('format')->getClientOriginalName();
        $request->file('format')->move($path, $nombreOriginal);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'format' => 'image|mimes:jpeg,png,jpg|max:2048',
            'format_reverse' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $data = $request->all();

        try {


            if ($request->hasFile('format')) {
                $originalFilename = $request->file('format')->getClientOriginalName();
                $data['format'] = $originalFilename;
                FileUpload::storeImage($request, 'app/public/images/fondos', 'format');
            }

            if ($request->hasFile('format_reverse')) {
                $originalFilename = $request->file('format_reverse')->getClientOriginalName();
                $data['format_reverse'] = $originalFilename;
                FileUpload::storeImage($request, 'app/public/images/fondos', 'format_reverse');
            }

            $obj = $this->_model::find($id)->fill($data);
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
    public function deleteContentWorkshop($id)
    {
        try {
            $obj = $this->_model2::findOrFail($id);
            $obj->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return response()->json(["success" => true]);
    }

    public function getWorkshopsByCoordinationModule($coordination_module_id)
    {
        $workshops = \App\Models\CoordinationWorkshop::where('coordination_module_id', $coordination_module_id)->get();
        return response()->json($workshops);
    }
}
