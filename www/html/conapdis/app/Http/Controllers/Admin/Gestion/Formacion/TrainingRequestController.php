<?php

namespace App\Http\Controllers\Admin\Gestion\Formacion;

use App\Models\State;
use App\Models\Gender;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use Illuminate\Http\Request;
use App\Models\RequestResponse;
use App\Models\TrainingRequest;
use App\Models\TipoDiscapacidad;
use App\Models\GradoDiscapacidad;
use App\Models\RequirementTraining;
use App\Models\TrainingAttendances;
use App\Http\Controllers\Controller;
use App\Models\FormationRequirement;
use Illuminate\Support\Facades\Auth;
use App\Models\Gestion\AttendancesCertificate;
use App\Models\Gestion\GfamPcdAdvices;


class TrainingRequestController extends Controller
{

    protected $_table   = "gform_training_request";
    protected $_module  = "admin/gestion/formacion/trainingrequest";
    protected $_model   = TrainingRequest::class;
    protected $_model_2 = RequestResponse::class;
    protected $_title   = "Solicitudes de Formación";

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
        $user = Auth::user();
        $roleuser = $user->role->name;

        if (\request()->ajax()) {

            $paginate = Paginate::get($this->_model, $request, $this->_table, ['workshop.coordinationWorkshop', 'attendances', 'busine']);


            return response()->json($paginate);
        }

        $requeriments = RequirementTraining::all();

        return view(strtolower($this->_module . "." . __FUNCTION__), compact('requeriments', 'roleuser'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $obj = new $this->_model();
        $states    = State::all();
        $gender    = Gender::all();
        $gradosdiscapacidad = GradoDiscapacidad::all();
        $Tipodiscapacidad   = TipoDiscapacidad::all();
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj', 'states', 'gender', 'gradosdiscapacidad', 'Tipodiscapacidad'));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, $this->_getValidations('store'));

        try {

            $obj = $this->_model_2::create($request->all());
            if ($obj) {
                $trainingrequest = TrainingRequest::where('id', $request->gform_training_request_id)->first();
                $trainingrequest->update(['status' => 'Pago Pendiente', 'proposed_date' => $request->confirmation_date]);

                // Insertar en PendingPayment
                \App\Models\PendingPayment::create([
                    'busine_id'    => $trainingrequest->empresa_id,
                    'payable_type' => 'App\\Models\\TrainingRequest',
                    'payable_id'   => $request->gform_training_request_id,
                    'module_id'    => 10, // Asignar el ID del módulo correspondiente
                    'description'  => 'Solicitud de Formación',
                    'amount'       => $trainingrequest->workshop_amount,
                    'status'       => 'pending',
                ]);
            }

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {
            dd($e);
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        //return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $obj = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $obj = $this->_model::findOrFail($id);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('obj'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, $this->_getValidations('update', $id));

        try {
            $all = $request->all();
            $obj = $this->_model::find($id)->fill($all);

            $obj->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $obj = $this->_model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return back()->with('success', __($this->_SUCCESS_MSG));
    }

    public function getReports()
    {
        return view('admin.gestion.formacion.trainingrequest.reports');
    }
    public function getAttendancesByTrainingRequest($id)
    {
        $data = TrainingAttendances::where('gform_training_request_id', $id)->get();
        return response()->json($data);
    }
    public function validateCertificate(Request $request)
    {

        $attendancesData = $request->attendances;
        $trainingrequestid = $request->gform_training_request_id;

        $updateAvailabledownload = TrainingRequest::with('state')->find($trainingrequestid);
        //$stateName = substr($updateAvailabledownload->state->nombre, 0, 3);
        $stateName = $this->abreviarEstado($updateAvailabledownload->state->nombre);
        $updateAvailabledownload->available_download = 1;
        $updateAvailabledownload->save();

        foreach ($attendancesData as $att) {


            $attendance = TrainingAttendances::with('workshop.coordinationModule')->find($att['id']);
            $slug = null;
            if ($attendance && $attendance->workshop && $attendance->workshop->coordinationModule) {
                $slug = $attendance->workshop->coordinationModule->slug;
            }
   

            if ($attendance) {
                $attendance->download = ($att['checked'] == 'true') ? 1 : 0;
                $attendance->save();
            }

            if ($att['checked'] == 'true') {
                // Crear un nuevo registro en attendances_certificate
                $certificate = new AttendancesCertificate();
                $certificate->gform_attendance_id = $att['id'];

                // Lógica para el correlativo (ajustar según tu implementación)
                $correlative = $this->getNextCorrelative(); // Función para obtener el siguiente correlativo
                $certificate->correlative = $correlative;

                // Generar el número de certificado
                $enteAdscrito = 'GGS'; // Reemplaza con el ente adscrito real
                $year = date('Y');
                $certificateNumber = $enteAdscrito . '/' . $slug . '/' . $stateName . '/' . 'CER' . '/' . sprintf('%04d', $correlative) . '/' . $year;
                $certificate->certificate_number = $certificateNumber;

                $certificate->save();
            }
        }

        return response()->json(['data' => $attendancesData, 'success' => true]);
    }
    public function getNextCorrelative()
    {
        $lastCertificate = AttendancesCertificate::orderBy('correlative', 'desc')->first();

        if ($lastCertificate) {
            // Si existe un registro, incrementa el correlativo
            $nextCorrelative = $lastCertificate->correlative + 1;
        } else {
            // Si no hay registros, inicia en 1
            $nextCorrelative = 1;
        }

        return $nextCorrelative;
    }
    public function getRequerimentTrainingById($id)
    {
        $requerimientos = RequirementTraining::all();
        $requerimientosSeleccionados = FormationRequirement::where('gform_training_request_id', $id)->get();
        //$requirement = FormationRequirement::where('gform_training_request_id', $id)->get();

        return response()->json(['requerimientos' => $requerimientos, 'requerimientosSeleccionados' => $requerimientosSeleccionados]);
    }
    public function approvedPayment($id)
    {
        $approvedpayment = TrainingRequest::find($id);
        $approvedpayment->payment_proccesed = 1;
        $approvedpayment->save();

        return response()->json(['data' => $approvedpayment, 'success' => true]);
    }
    private function abreviarEstado($nombreEstado)
    {
        $abrev = [
            'Amazonas' => 'AMZ',
            'Anzoategui' => 'ANZ',
            'Apure' => 'APU',
            'Aragua' => 'ARG',
            'Barinas' => 'BAR',
            'Bolivar' => 'BOL',
            'Carabobo' => 'CAR',
            'Cojedes' => 'COJ',
            'Delta Amacuro' => 'DEL',
            'Distrito Capital' => 'DTT',
            'Falcon' => 'FAL',
            'Guarico' => 'GRA',
            'Lara' => 'LAR',
            'La Guaira' => 'LG',
            'Merida' => 'MER',
            'Miranda' => 'MIR',
            'Monagas' => 'MON',
            'Nueva Esparta' => 'NVA',
            'Portuguesa' => 'POR',
            'Sucre' => 'SUC',
            'Tachira' => 'TAC',
            'Trujillo' => 'TRU',
            'Yaracuy' => 'YAR',
            'Zulia' => 'ZUL'
        ];
        return $abrev[$nombreEstado] ?? $nombreEstado;
    }
}
