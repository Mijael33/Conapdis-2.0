<?php

namespace App\Http\Controllers\Admin;

use PDF;
use Gate;
use DateTime;
use Carbon\Carbon;
use App\Models\Modulo;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\CoordinationModule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class CoordinationModuleController extends Controller
{
    
    protected $_table = "coordination_modules";
    protected $_module = "admin/coordination-module";
    protected $_model = CoordinationModule::class;
    protected $_title = "Coordinaciones por Módulo";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        if (\request()->ajax()) {
            $query = $this->_model::query();
       
            
            $paginate = Paginate::get($query, $request, $this->_table,['modulo']);
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

   
    public function create()
    {        
        $coordinationModule = new $this->_model();
        $modules = Modulo::all();
        $relatedData = $this->getRelatedData($coordinationModule);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('coordinationModule', 'relatedData', 'modules'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(CoordinationModule::$rules);

        try {
             $coordinationModule =  $this->_model::updateOrCreate(
                        ['id' => $request->id],
                        $request->all()
                    ); 
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return response()->json(['mensaje' => 'Datos Guardados con Éxito','data' => $coordinationModule,'success' => true]); 
    }

    
    public function show($id)
    {
        $coordinationModule = $this->_model::findOrFail($id);
        $modules = Modulo::all();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('coordinationModule', 'modules'));
    }

    
    public function edit($id)
    {
        $coordinationModule = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($coordinationModule);
        $modules = Modulo::all();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('coordinationModule','relatedData', 'modules'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(CoordinationModule::$rules);

        try {
            $all = $request->all();
            $coordinationModule = $this->_model::find($id)->fill($all);

            $coordinationModule->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $coordinationModule = $this->_model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return back()->with('success', __($this->_SUCCESS_MSG));
    }

    protected function getRelatedData($model)
    {
        $relatedData = [];
        foreach ($model->getFillable() as $column) {
            if (Str::endsWith($column, '_id')) {
                $relationName = Str::before($column, '_id');
                $relatedModelClass = 'App\\Models\\' . Str::studly($relationName);
                if (class_exists($relatedModelClass)) {
                     $relatedData[Str::plural($relationName)] = $relatedModelClass::all();
                }
            }
        }
        return $relatedData;
    }

    
    
}
