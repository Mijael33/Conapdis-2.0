<?php

namespace App\Http\Controllers\Admin;

use App\Models\DocumentationOng;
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


class DocumentationOngController extends Controller
{
    
    protected $_table = "documentation_ongs";
    protected $_module = "admin/documentationong";
    protected $_model = DocumentationOng::class;
    protected $_title = "DocumentationOng";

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
        $documentationOng = new $this->_model();
        $relatedData = $this->getRelatedData($documentationOng);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('documentationOng', relatedData));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(DocumentationOng::$rules);

        try {
            $documentationOng = $this->_model::create($request->all());
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function show($id)
    {
        $documentationOng = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('documentationOng'));
    }

    
    public function edit($id)
    {
        $documentationOng = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($documentationOng);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('documentationOng','relatedData'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(DocumentationOng::$rules);

        try {
            $all = $request->all();
            $documentationOng = $this->_model::find($id)->fill($all);

            $documentationOng->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $documentationOng = $this->_model::findOrFail($id)->delete();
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
