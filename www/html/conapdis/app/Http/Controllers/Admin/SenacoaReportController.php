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
use App\Models\TypeInterpreter;
use App\Models\LevelInstruction;
use App\Models\TipoDiscapacidad;
use App\Models\GradoDiscapacidad;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SenacoaExport;



class SenacoaReportController extends Controller
{

    protected $_table   = "gs_interpreters";
    protected $_module  = "admin/senacoa";
    protected $_model   = GsInterpreter::class;
    protected $_title  = "Reporte de Interpretes";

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

            $paginate = Paginate::get($this->_model, $request, $this->_table);


            return response()->json($paginate);
        }


        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */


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
        $typeInterprete = TypeInterpreter::all();
        $levelinstruction = LevelInstruction::all();
        return view('admin.senacoa.report', compact('states', 'gender', 'gradosdiscapacidad', 'Tipodiscapacidad', 'workshop', 'titulo', 'typeInterprete', 'levelinstruction'));
    }
    /* public function filterSearch(Request $request)
    {

        $data = json_decode($request->data, true);

        $paginate = Paginate::get(
            $this->_model,
            $request,
            $this->_table,
            ['estado', 'educationals', 'performances', 'discapacidad'],
            function ($query) use ($data) {

                foreach ($data as $columna => $valor) {
                    if (!empty($valor)) {
                        $query->where($columna, $valor);
                    }
                }
                return $query;
            }
        );
        return response()->json($paginate);
    } */
    public function filterSearch(Request $request)
    {
        $data = json_decode($request->data, true);

        // Filtro de rango de fechas (ajusta el campo 'created_at' según tu tabla)
        
        $fechas = [
            'from' => $data['from'],
            'to' => $data['to'],
        ];
        unset($data['from'], $data['to']);

        $paginate = Paginate::get(
            $this->_model,
            $request,
            $this->_table,
            ['estado', 'performances', 'discapacidad'],
            function ($query) use ($data) {
                foreach ($data as $columna => $valor) {
                    if (!empty($valor)) {
                        $query->where($columna, $valor);
                    }
                }
                return $query;
            },
            null,
            $fechas
        );

        return response()->json($paginate);
    }

    public function export(Request $request)
    {

        if ($request->validate == 'excel')
            return Excel::download((new SenacoaExport)->estado($request->estado_id)->tipo_discapacidad($request->tipo_discapacidad_id)->grado_discapacidad($request->grado_discapacidad_id)->geographic_location($request->geographic_location)->type_interprete_id($request->type_interprete_id)->from($request->from)->to($request->to), 'Interpretes.xlsx');
        else
            return Excel::download((new SenacoaExport)->estado($request->estado_id)->tipo_discapacidad($request->tipo_discapacidad_id)->grado_discapacidad($request->grado_discapacidad_id)->geographic_location($request->geographic_location)->type_interprete_id($request->type_interprete_id)->from($request->from)->to($request->to), 'Interpretes.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
}
