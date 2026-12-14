<?php

namespace App\Http\Controllers\Admin;

use PDF;
use Gate;
use DateTime;
use Carbon\Carbon;
use App\Models\Expedient;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use App\Helpers\Paginate;
use App\Models\CertificateAbi;
use App\Models\OrderingBallot;
use App\Models\ActOfCompliance;
use App\Models\GuideInspection;
use App\Models\InspectionRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreActOfComplianceRequest;
use App\Http\Requests\UpdateActOfComplianceRequest;
use App\Http\Requests\MassDestroyActOfComplianceRequest;

class ActOfComplianceController extends Controller
{
    protected $_table = "act_of_compliances";
    protected $_module = "admin/act-of-compliances";
    protected $_model = ActOfCompliance::class;
    protected $_title = "Acta de Cumplimiento";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {
            try {
                $searchValue = trim($request->get('search')['value'] ?? '');
                $relationSearch = [
                    'busine'    => ['nombre', 'rif'],
                    'expedient' => 'num_expedient',
                    'guide'     => 'num_guia',
                ];

                if (Utilities::userIsRole('inspector')) {
                    $paginate = Paginate::get(
                        $this->_model,
                        $request,
                        $this->_table,
                        ['expedient', 'guide', 'certtificadoAbi', 'busine'],
                        function ($query) {
                            $query->where('user_id_inspector', Auth::user()->id);
                        },
                        false,
                        null,
                        $relationSearch
                    );
                } else {
                    $paginate = Paginate::get(
                        $this->_model,
                        $request,
                        $this->_table,
                        ['expedient', 'guide', 'certtificadoAbi', 'busine'],
                        null,
                        false,
                        null,
                        $relationSearch
                    );
                }
                return response()->json($paginate);
            } catch (\Exception $e) {
                \Log::error('Error en ActOfCompliance index: ' . $e->getMessage(), [
                    'trace' => $e->getTraceAsString(),
                    'request' => $request->all()
                ]);
                
                // Retornar respuesta de error amigable para DataTables
                return response()->json([
                    'draw' => $request->get('draw', 1),
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => [],
                    'error' => 'Ocurrió un error al realizar la búsqueda. Por favor, intente nuevamente.'
                ], 200);
            }
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function create()
    {
        abort_if(Gate::denies('act_of_compliance_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $expedients = Expedient::pluck('num_expedient', 'id')->prepend(trans('global.pleaseSelect'), '');

        $guides = GuideInspection::pluck('num_guia', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.act-of-compliances.create', compact('expedients', 'guides'));
    }

    public function store(StoreActOfComplianceRequest $request)
    {
       
        $actOfCompliance = ActOfCompliance::create($request->all());
        
        return redirect()->route('admin.act-of-compliances.index');
    }

    public function edit(ActOfCompliance $actOfCompliance)
    {
        abort_if(Gate::denies('act_of_compliance_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $expedients = Expedient::pluck('num_expedient', 'id')->prepend(trans('global.pleaseSelect'), '');

        $guides = GuideInspection::pluck('num_guia', 'id')->prepend(trans('global.pleaseSelect'), '');

        $actOfCompliance->load('expedient', 'guide');

        return view('admin.act-of-compliances.edit', compact('actOfCompliance', 'expedients', 'guides'));
    }

    public function update(UpdateActOfComplianceRequest $request, ActOfCompliance $actOfCompliance)
    {
        $actOfCompliance->update($request->all());

        return redirect()->route('admin.act-of-compliances.index');
    }

    public function show(ActOfCompliance $actOfCompliance)
    {
        abort_if(Gate::denies('act_of_compliance_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $actOfCompliance['boleta'] = OrderingBallot::where('guide_id', $actOfCompliance->guide_id)->first();

        $actOfCompliance->load('expedient', 'guide', 'busine', 'user_inspector');



        return view('admin.act-of-compliances.view', compact('actOfCompliance'));
    }

    public function destroy(ActOfCompliance $actOfCompliance)
    {
        abort_if(Gate::denies('act_of_compliance_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $actOfCompliance->delete();

        return back();
    }

    public function massDestroy(MassDestroyActOfComplianceRequest $request)
    {
        $actOfCompliances = ActOfCompliance::find(request('ids'));

        foreach ($actOfCompliances as $actOfCompliance) {
            $actOfCompliance->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function generarCertificado(Request $request)
    {
        //dd($request->all());

        $actOfCompl     =       ActOfCompliance::find($request->id);
        $inspectionReq  =       InspectionRequest::where('bussine_id', $actOfCompl->busine_id)->first();

        $date =  Carbon::parse(date('Y-m-d'))->addMonth(12)->format('Y-m-d');
        // dd( $actOfCompl->busine_id, $inspectionReq );
        if (!empty($inspectionReq->inspector) && isset($inspectionReq->inspector->inspection_request_id)) {
            CertificateAbi::create([
                'busine_id'                 =>      $actOfCompl->busine_id,
                'user_id_inspector_id'      =>      $inspectionReq->inspector->user_id,
                'date_certificate'          =>      date('Y-m-d'),
                'due_date'                  =>      Carbon::parse(date('Y-m-d'))->addMonth(12)->format('Y-m-d'),
                'number_certificate'        =>      $this->number_certificate(),
                'status'                    =>      CertificateAbi::Created
            ]);

            return response()->json(['data' => 1, 'message' => 'Certificado Generado con Éxito.', 'success' => true]);
        } else {
            return response()->json(['data' => 2, 'message' => 'NO existe inspector asociado.', 'success' => false]);
        }
    }

    public function number_certificate()
    {
        $number_certificate = CertificateAbi::whereNotNull('number_certificate')->get()->last();

        if (isset($number_certificate)) {
            return '0000' . $number_certificate->number_certificate + 1;
        } else {
            return '00001';
        }
    }

    public function pdfShow(ActOfCompliance $actOfCompliance, $id = null)
    {
        $actOfCompliance = ActOfCompliance::find($id);
        $actOfCompliance['boleta'] = OrderingBallot::where('guide_id', $actOfCompliance->guide_id)->first();
        $actOfCompliance->load('expedient', 'guide.occupation_type', 'busine', 'user_inspector');

        return PDF::loadView('admin.pdf.acta', compact('actOfCompliance'))->stream('archivo.pdf');
    }
}
