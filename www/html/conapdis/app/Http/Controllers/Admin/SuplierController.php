<?php

namespace App\Http\Controllers\Admin;

use PDF;
use Gate;
use DateTime;
use Carbon\Carbon;
use App\Models\State;
use App\Models\Suplier;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\TipoDiscapacidad;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


class SuplierController extends Controller
{
    
    protected $_table = "supliers";
    protected $_module = "admin/supliers";
    protected $_model = Suplier::class;
    protected $_title = "Proveedores";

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
        $suplier = new $this->_model();
        $relatedData = $this->getRelatedData($suplier);
        $states    = State::where('pais_id', 1)->get(); // Assuming pais_id 1 is for Venezuela
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        $typerif = DB::table('tipos_rif as tr')->select('tr.*')->get();
        $metodo  = 'save';

        return view(strtolower($this->_module . "." . __FUNCTION__), compact('suplier', 'relatedData','states','Tipodiscapacidad','typerif','metodo'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {

        try {
            $suplier =  $this->_model::updateOrCreate(
                ['id' => $request->id],
                $request->all()
            ); 

        } catch (\Exception $e) {
            dd($e);
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return response()->json(["data" => $suplier,'mensaje' => 'Proveedor Registrado con Éxito', "success" => true]);
    }

    
    public function show($id)
    {
        $suplier = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($suplier);
        $relatedData = $this->getRelatedData($suplier);
        $states    = State::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        $typerif = DB::table('tipos_rif as tr')->select('tr.*')->get();
        $metodo  = 'show';

        return view(strtolower($this->_module . "." . __FUNCTION__), compact('suplier','relatedData','states','Tipodiscapacidad','typerif','metodo'));
    }

    
    public function edit($id)
    {
        $suplier = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($suplier);
        $relatedData = $this->getRelatedData($suplier);
        $states    = State::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        $typerif = DB::table('tipos_rif as tr')->select('tr.*')->get();
        $metodo  = 'edit';

        return view(strtolower($this->_module . "." . __FUNCTION__), compact('suplier','relatedData','states','Tipodiscapacidad','typerif','metodo'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(Suplier::$rules);

        try {
            $all = $request->all();
            $suplier = $this->_model::find($id)->fill($all);

            $suplier->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $suplier = $this->_model::findOrFail($id)->delete();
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
