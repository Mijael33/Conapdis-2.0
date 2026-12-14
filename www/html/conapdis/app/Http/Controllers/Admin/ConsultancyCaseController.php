<?php

namespace App\Http\Controllers\Admin;

use PDF;
use Gate;
use DateTime;
use Carbon\Carbon;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Support\Str;
use App\Models\Declaracione;
use Illuminate\Http\Request;
use App\Models\ConsultancyCase;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class ConsultancyCaseController extends Controller
{
    
    protected $_table = "consultancy_cases";
    protected $_module = "admin/consultancy-cases";
    protected $_model = ConsultancyCase::class;
    protected $_title = "Consultorías";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        if (\request()->ajax()) {
            
            $paginate = Paginate::get( $this->_model, $request, $this->_table,['busine', 'fosUser', 'guideInspection']);
            
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
        
        
    }

   
    public function create()
    {        
        $consultancyCase = new $this->_model();
        $relatedData = $this->getRelatedData($consultancyCase);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('consultancyCase', 'relatedData'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(ConsultancyCase::$rules);

        try {
            $consultancyCase = $this->_model::create($request->all());
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function show($id)
    {
        $consultancyCase = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('consultancyCase'));
    }

    
    public function edit($id)
    {
        $consultancyCase = $this->_model::with(['guideInspection', 'busine'])->findOrFail($id);
        $relatedData = $this->getRelatedData($consultancyCase);

        // Obtener datos de la guía y empresa
        $guideData     = $consultancyCase->guideInspection ?? null;
        $busineData    = $consultancyCase->busine ?? null;
     
        $declaraciones = Declaracione::with('empresa')->where('empresa_id', $busineData->id)->get();

        return view(strtolower($this->_module . "." . __FUNCTION__), compact('consultancyCase', 'relatedData', 'guideData', 'busineData', 'declaraciones'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(ConsultancyCase::$rules);

        try {
            $all = $request->all();
            $consultancyCase = $this->_model::find($id)->fill($all);

            $consultancyCase->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $consultancyCase = $this->_model::findOrFail($id)->delete();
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
