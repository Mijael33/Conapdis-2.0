<?php

namespace App\Http\Controllers\Admin;

use PDF;
use App\Models\State;
use App\Models\Gender;
use App\Helpers\Helpers;
use App\Models\Workshop;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use App\Models\GsInterpreter;
use App\Models\RequestResponse;
use App\Models\TipoDiscapacidad;
use App\Models\GradoDiscapacidad;
use App\Http\Controllers\Controller;




class SenacoaController extends Controller
{

    protected $_table   = "gs_interpreters";
    protected $_module  = "admin/senacoa";
    protected $_model   = GsInterpreter::class;
    protected $_title  = "Lista Registro de Interpretes";

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {

        if (\request()->ajax()) {

            $paginate = Paginate::get($this->_model, $request, $this->_table, ['typeInterpreter']);


            return response()->json($paginate);
        }

        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function approvedInterpreter($id)
    {

        $findinterpreterbyId = GsInterpreter::find($id);
        $findinterpreterbyId->approved = 1; // 1 esta aprobado
        $findinterpreterbyId->save();

        return response()->json(['data' => $findinterpreterbyId, 'success' => true]);
    }
    public function denyInterpreter($id)
    {

        $findinterpreterbyId = GsInterpreter::find($id);
        $findinterpreterbyId->approved = 2; //esta rechazado
        $findinterpreterbyId->save();

        return response()->json(['data' => $findinterpreterbyId, 'success' => true]);
    }


    public function getPdfCV($id)
    {

        $interpreter = GsInterpreter::with(
            'typeInterpreter',
            'estado',
            'municipio',
            'parroquia',
            'references',
            'educationals',
            'courses',
            'performances',
            'employment',
            'communityParticipations',
            'discapacidad',
            'gradodiscapacidad'
        )->where('id', $id)->first();
        //dd($interpreter);
        return PDF::loadView('admin.senacoa.pdfcv', compact('interpreter'))->stream('curriculo.pdf');
    }

    public function getReportAll()
    {

        $titulo = 'Reporte de Interpretes';
        $states    = State::all();
        $gender    = Gender::all();
        $workshop  = Workshop::all();
        $gradosdiscapacidad = GradoDiscapacidad::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        return view('admin.senacoa.report', compact('states', 'gender', 'gradosdiscapacidad', 'Tipodiscapacidad', 'workshop', 'titulo'));
    }
}
