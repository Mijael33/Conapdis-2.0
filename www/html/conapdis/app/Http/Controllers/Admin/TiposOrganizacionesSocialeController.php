<?php

namespace App\Http\Controllers\Admin;

use App\Models\TipoOrganizacionSocial;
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


class TiposOrganizacionesSocialeController extends Controller
{
    
    protected $_table = "tipos_organizaciones_sociales";
    protected $_module = "admin/tiposOrganizacionesSociales";
    protected $_model = TipoOrganizacionSocial::class;
    protected $_title = "Tipos Organizaciones Sociales";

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
        $tiposOrganizacionesSociale = new $this->_model();
        $relatedData = $this->getRelatedData($tiposOrganizacionesSociale);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('tiposOrganizacionesSociale', 'relatedData'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(TipoOrganizacionSocial::$rules);

        try {
            $tiposOrganizacionesSociale = $this->_model::create($request->all());
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function show($id)
    {
        $tiposOrganizacionesSociale = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('tiposOrganizacionesSociale'));
    }

    
    public function edit($id)
    {
        $tiposOrganizacionesSociale = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($tiposOrganizacionesSociale);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('tiposOrganizacionesSociale','relatedData'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(TipoOrganizacionSocial::$rules);

        try {
            $all = $request->all();
            $tiposOrganizacionesSociale = $this->_model::find($id)->fill($all);

            $tiposOrganizacionesSociale->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $tiposOrganizacionesSociale = $this->_model::findOrFail($id)->delete();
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
