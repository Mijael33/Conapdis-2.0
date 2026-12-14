<?php

namespace App\Http\Controllers\Admin;

use App\Models\TypeInterprete;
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


class TypeInterpreteController extends Controller
{
    
    protected $_table = "type_interpretes";
    protected $_module = "admin/type-interprete";
    protected $_model = TypeInterprete::class;
    protected $_title = "Tipo de Interprete";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        if (\request()->ajax()) {
            $query = $this->_model::query();
            
            // Cargar relaciones para campos que terminan en _id
            $relations = [];
            $model = new $this->_model();
            foreach ($model->getFillable() as $column) {
                if (Str::endsWith($column, '_id')) {
                    $relationName = Str::before($column, '_id');
                    $relations[] = $relationName;
                }
            }
            
            if (!empty($relations)) {
                $query->with($relations);
            }
            
            $paginate = Paginate::get($query, $request, $this->_table);
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

   
    public function create()
    {        
        $typeInterprete = new $this->_model();
        $relatedData = $this->getRelatedData($typeInterprete);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('typeInterprete', 'relatedData'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {   
        request()->validate(TypeInterprete::$rules);

        try {
            $obj =  $this->_model::updateOrCreate(
                ['id' => $request->id],
                $request->all()
            );
      
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return response()->json(['mensaje' => 'Datos Guardados con Éxito','data' => $obj,'success' => true]); 
    }

    
    public function show($id)
    {
        $typeInterprete = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('typeInterprete'));
    }

    
    public function edit($id)
    {
        $typeInterprete = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($typeInterprete);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('typeInterprete','relatedData'));
    }

    public function update(Request $request, $id)
    {
    
        request()->validate(TypeInterprete::$rules);

        try {
            $all = $request->all();
            $typeInterprete = $this->_model::find($id)->fill($all);

            $typeInterprete->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $typeInterprete = $this->_model::findOrFail($id)->delete();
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
