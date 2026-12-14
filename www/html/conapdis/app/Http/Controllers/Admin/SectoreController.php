<?php

namespace App\Http\Controllers\Admin;

use App\Models\Sectore;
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


class SectoreController extends Controller
{
    
    protected $_table = "sectores";
    protected $_module = "admin/sectore";
    protected $_model = Sectore::class;
    protected $_title = "sectores";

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
        $sectore = new $this->_model();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('sectore'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

   
    public function store(Request $request)
    {
         request()->validate(Sectore::$rules);

        try {
            $sectore = $this->_model::create($request->all());
        } catch (\Exception $e) {

            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function show($id)
    {
        $sectore = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('sectore'));
    }

    
    public function edit($id)
    {
        $sectore = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('sectore'));
    }

    public function update(Request $request, $id)
    {
        
        request()->validate(Sectore::$rules);

        try {
            $all = $request->all();
            $sectore = $this->_model::find($id)->fill($all);

            $sectore->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    
    public function destroy($id)
    {
        try {
            $sectore = $this->_model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return back()->with('success', __($this->_SUCCESS_MSG));
    }

    
    
}
