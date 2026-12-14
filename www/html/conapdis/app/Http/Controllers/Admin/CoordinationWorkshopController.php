<?php

namespace App\Http\Controllers\Admin;

use App\Models\CoordinationWorkshop;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PDF;
use Gate;
use DateTime;
use Carbon\Carbon;
use App\Helpers\Helpers;
use App\Helpers\Utilities;
use App\Helpers\Paginate;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class CoordinationWorkshopController extends Controller
{
    
    protected $_table = "coordination_workshops";
    protected $_module = "admin/coordination-workshop";
    protected $_model = CoordinationWorkshop::class;
    protected $_title = "Talleres  Coordinación";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        if (\request()->ajax()) {
            $query = $this->_model::query();
            
            $paginate = Paginate::get($query, $request, $this->_table,['coordinationModule']);
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

   
    public function create()
    {        
        $coordinationWorkshop = new $this->_model();
        $relatedData = $this->getRelatedData($coordinationWorkshop);
        $coordination_modules = \App\Models\CoordinationModule::all();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('coordinationWorkshop', 'relatedData', 'coordination_modules'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(CoordinationWorkshop::$rules);

        try {
            $coordinationWorkshop =  $this->_model::updateOrCreate(
                        ['id' => $request->id],
                        $request->all()
                    ); 
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return response()->json(['mensaje' => 'Datos Guardados con Éxito','data' => $coordinationWorkshop,'success' => true]); 
    }

    
    public function show($id)
    {
        $coordinationWorkshop = $this->_model::findOrFail($id);
        $coordination_modules = \App\Models\CoordinationModule::all();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('coordinationWorkshop', 'coordination_modules'));
    }

    
    public function edit($id)
    {
        $coordinationWorkshop = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($coordinationWorkshop);
        $coordination_modules = \App\Models\CoordinationModule::all();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('coordinationWorkshop','relatedData', 'coordination_modules'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(CoordinationWorkshop::$rules);

        try {
            $all = $request->all();
            $coordinationWorkshop = $this->_model::find($id)->fill($all);

            $coordinationWorkshop->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $coordinationWorkshop = $this->_model::findOrFail($id)->delete();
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
