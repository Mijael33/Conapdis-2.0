<?php

namespace App\Http\Controllers\Admin;

use App\Models\TypeEnte;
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


class TypeEnteController extends Controller
{
    
    protected $_table = "TypeEnte";
    protected $_module = "admin/TypeEntes";
    protected $_model = TypeEnte::class;
    protected $_title = "Listado Tipos de Entes";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        if (\request()->ajax()) {
            
            $paginate = Paginate::get( $this->_model, $request, $this->_table);
            
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
        
        
    }

   
    public function create()
    {        
        $typeEnte = new $this->_model();
        $relatedData = $this->getRelatedData($typeEnte);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('typeEnte', relatedData));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(TypeEnte::$rules);

        try {
            $typeEnte = $this->_model::create($request->all());
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function show($id)
    {
        $typeEnte = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('typeEnte'));
    }

    
    public function edit($id)
    {
        $typeEnte = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($typeEnte);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('typeEnte','relatedData'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(TypeEnte::$rules);

        try {
            $all = $request->all();
            $typeEnte = $this->_model::find($id)->fill($all);

            $typeEnte->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $typeEnte = $this->_model::findOrFail($id)->delete();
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
