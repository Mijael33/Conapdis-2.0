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
use Illuminate\Http\Request;
use App\Models\TiposDiscapacidad;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\TiposDiscapacidadGeneral;
use Symfony\Component\HttpFoundation\Response;


class TiposDiscapacidadGeneralController extends Controller
{
    
    protected $_table = "tipos_discapacidad_general";
    protected $_module = "admin/disability_general";
    protected $_model = TiposDiscapacidadGeneral::class;
    protected $_title = "Discapacidad General";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        if (\request()->ajax()) {
             
            $paginate = Paginate::get( $this->_model, $request, $this->_table, (['tipoDiscapacidad']) );

           
            
            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
        
        
    }

   
    public function create()
    {        
        $tiposDiscapacidadGeneral = new $this->_model();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('tiposDiscapacidadGeneral'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(TiposDiscapacidadGeneral::$rules);

        try {
            $tiposDiscapacidadGeneral = $this->_model::create($request->all());
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function show($id)
    {
        $disability_general = $this->_model::with(['tipoDiscapacidad'])->findOrFail($id);
        //$disability_general->tipoDiscapacidad;
        
        $tipo_discapacidads = TiposDiscapacidad::all();
       
        /* 
        dd($tipo_discapacidads); */
        //TiposDiscapacidad::find($disability_general->tipo_discapacidad_id);
        
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('disability_general','tipo_discapacidads'));
    }

    
    public function edit($id)
    {
        $disability_general = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('disability_general','tipo_discapacidads'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(TiposDiscapacidadGeneral::$rules);

        try {
            $all = $request->all();
            $tiposDiscapacidadGeneral = $this->_model::find($id)->fill($all);

            $tiposDiscapacidadGeneral->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $tiposDiscapacidadGeneral = $this->_model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return back()->with('success', __($this->_SUCCESS_MSG));
    }

    
    
}
