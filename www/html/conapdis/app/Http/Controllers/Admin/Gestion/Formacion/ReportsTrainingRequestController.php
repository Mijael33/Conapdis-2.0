<?php

namespace App\Http\Controllers\Admin\Gestion\Formacion;

use App\Models\State;
use App\Models\Gender;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use App\Models\Workshop;
use App\Models\TrainingRequest;
use App\Models\TipoDiscapacidad;
use App\Models\GradoDiscapacidad;
use App\Models\TrainingAttendances;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TrainingAttendancesExport;
use Barryvdh\DomPDF\Facade\Pdf;



class ReportsTrainingRequestController extends Controller
{

    protected $_table   = "gform_attendances";
    protected $_module  = "admin/gestion/formacion/trainingrequest/reports";
    protected $_model   = TrainingRequest::class;
    protected $_model_2 = TrainingAttendances::class;
    protected $_title   = "Reportes de Formación";

    public function __construct()
    {
        parent::__construct();
    }

    public function getReports()
    {
        $states    = State::all();
        $gender    = Gender::all();
        $workshop  = Workshop::all();
        $gradosdiscapacidad = GradoDiscapacidad::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();

        return view('admin.gestion.formacion.trainingrequest.reports', compact('states', 'gender', 'gradosdiscapacidad', 'Tipodiscapacidad', 'workshop'));
    }

    public function filterSearch(Request $request)
    {
        $data = json_decode($request->data, true);

        $paginate = Paginate::get(
            $this->_model_2,
            $request,
            $this->_table,
            ['trainingrequest', 'workshop'],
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
    }

    public function export(Request $request)
    {
        if ($request->validate == 'excel')
            return Excel::download((new TrainingAttendancesExport)->estado($request->estado_id)->tipo_discapacidad($request->tipo_discapacidad_id)->grado_discapacidad($request->grado_discapacidad_id)->workshop($request->workshop_id)->sexo($request->sexo_id), 'Asistencias.xlsx');
        else
            return Excel::download((new TrainingAttendancesExport)->estado($request->estado_id)->tipo_discapacidad($request->tipo_discapacidad_id)->grado_discapacidad($request->grado_discapacidad_id)->workshop($request->workshop_id)->sexo($request->sexo_id), 'invoices.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }

    public function generateCertificates(Request $request)
    {

        $data = json_decode($request->data, true);

        // Iterar sobre los filtros y agregar condiciones a la consulta
        foreach ($data as $columna => $valor) {
            if (!empty($valor)) {
                $query = TrainingAttendances::where($columna, $valor);
            }
        }

        // Obtener los resultados
        $results = $query->get();


        return pdf::loadView('admin.gestion.formacion.trainingrequest.certificado', compact('results'))
            ->setPaper('a4', 'landscape')
            //->setOptions(['defaultFont' => 'sans-serif'])
            ->stream('certificado.pdf');






        // Obtener los resultados
        /*  $results = TrainingAttendances::find($id);

        return PDF::loadView('admin.gestion.formacion.trainingrequest.certificado', compact('results'))
                ->setPaper('a4', 'landscape')
                ->stream('certificado.pdf'); */

        /* foreach ($results as $result) {
            
        } */

        // return PDF::loadView('admin.gestion.formacion.trainingrequest.certificado', compact('results'))->stream('archivo.pdf');
        // Si deseas retornar una respuesta al usuario, puedes hacerlo aquí
        // return response()->json(['message' => 'Certificados generados correctamente']);
    }
}
