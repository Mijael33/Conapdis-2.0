<?php

namespace App\Http\Controllers\Admin;

use PDF;
use Gate;
use App\Models\User;
use App\Models\Busine;
use App\Models\Period;
use App\Models\Position;
use App\Helpers\Paginate;
use App\Models\Expedient;
use App\Helpers\Utilities;
use App\Models\Declaracione;
use Illuminate\Http\Request;
use App\Models\InspeccionUnit;
use App\Models\OccupationType;
use App\Models\OrderingBallot;
use App\Models\ActOfCompliance;
use App\Models\GuideInspection;
use App\Models\GuideObservation;
use App\Helpers\DatePeriodHelper;
use App\Models\InspectionRequest;
use Illuminate\Support\Facades\DB;
use App\Models\GuidelaborInsertion;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderingBallotsDetail;
use App\Models\GuideWorkerRegistration;
use App\Models\OrderingAccessibilities;
use Yajra\DataTables\Facades\DataTables;
use App\Models\GuidePreferentialAttention;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreOrderingBallotRequest;
use App\Http\Requests\UpdateOrderingBallotRequest;
use App\Http\Requests\MassDestroyOrderingBallotRequest;



class OrderingBallotController extends Controller
{

    protected $_table = "ordering_ballots";
    protected $_module = "admin/ordering-ballots";
    protected $_model = OrderingBallot::class;
    protected $_title = "Boletas de Ordenamiento";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {
            $searchValue = trim($request->get('search')['value'] ?? '');

            // Búsqueda por relación de empresa (busine)
            $relationSearch = [
                'busine' => ['nombre', 'rif', 'id'],
            ];

            if (Utilities::userIsRole('inspector')) {
                // Filtrar por el inspector conectado usando user_id_inspector
                $paginate = Paginate::get(
                    $this->_model,
                    $request,
                    $this->_table,
                    ['expedient', 'guide','busine'],
                    function ($query) {
                        return $query->where('user_id_inspector', Auth::id())
                                     ->orderBy('id', 'desc');
                    },
                    false,
                    null,
                    $relationSearch
                );
            } else {
                // Sin filtro por inspector
                $paginate = Paginate::get(
                    $this->_model,
                    $request,
                    $this->_table,
                    ['expedient', 'guide','busine'],
                    function ($query) {
                        return $query->orderBy('id', 'desc');
                    },
                    false,
                    null,
                    $relationSearch
                );
            }

            return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function create()
    {
        abort_if(Gate::denies('ordering_ballot_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $expedients = Expedient::pluck('num_expedient', 'id')->prepend(trans('global.pleaseSelect'), '');

        $guides = GuideInspection::pluck('num_guia', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.ordering-ballots.create', compact('expedients', 'guides'));
    }

    public function store(StoreOrderingBallotRequest $request)
    {
        $orderingBallot = OrderingBallot::create($request->all());

        return redirect()->route('admin.ordering-ballots.index');
    }

    public function edit(OrderingBallot $orderingBallot)
    {
        $guiaInspection                 =   GuideInspection::where('id', $orderingBallot->guide_id)->first();

        $busine                         =   Busine::with(['company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'position'])->find($guiaInspection->busine_id);

        $user                           =   User::where('empresa_id', $busine->id)->first();

        $periods                        =   Period::all();

        $inspectionReq                  =   InspectionRequest::where('bussine_id', $guiaInspection->busine_id)->first();

        $expedient                      =   ($busine) ? $busine->expedient : null;

        $inspectionUnit                 =   InspeccionUnit::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $positions                      =   Position::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $occupation_types               =   OccupationType::orderBy('name', 'asc')->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $GuidelaborInsertion            =   GuidelaborInsertion::where('guide_inspection_id', $orderingBallot->guide_id)->first();

        $GuidePreferentialAttention     =   GuidePreferentialAttention::where('guide_inspection_id', $orderingBallot->guide_id)->first();

        $GuideWorkerRegistration        =   GuideWorkerRegistration::where('guide_inspection_id', $orderingBallot->guide_id)->first();

        $orderingAccesibilities         =   OrderingAccessibilities::where('guide_inspection_id', $orderingBallot->guide_id)->first();

        $boleta_id                      =  $orderingBallot->id;

        $num_guia = $this->numGuia($orderingBallot->guide_id);

        $id_guide                       =   $orderingBallot->guide_id;

        $bussine_id                     =   $guiaInspection->busine_id;

        $inspection_unit = (Auth::user()->inspection_unit) ? Auth::user()->inspection_unit->id : null;

        return view('admin.orderingballot.create', compact(
            'positions',
            'periods',
            'occupation_types',
            'inspectionReq',
            'inspection_unit',
            'num_guia',
            'expedient',
            'busine',
            'inspectionUnit',
            'id_guide',
            'inspection_unit',
            'guiaInspection',
            'GuidelaborInsertion',
            'GuidePreferentialAttention',
            'GuideWorkerRegistration',
            'bussine_id',
            'orderingAccesibilities',
            'boleta_id'
        ));
    }

    public function update(UpdateOrderingBallotRequest $request, OrderingBallot $orderingBallot)
    {
        $orderingBallot->update($request->all());

        return redirect()->route('admin.ordering-ballots.index');
    }

    public function show(OrderingBallot $orderingBallot)
    {
        $busine     = Busine::with(['company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'position'])->find($orderingBallot->busine_id);
        $user       = User::where('empresa_id', $busine->id)->first();
        $periods    = Period::all();

        $inspectionReq                  =   InspectionRequest::where('bussine_id', $orderingBallot->busine_id)->first();

        $expedient                      =   ($busine) ? $busine->expedient : null;

        $inspectionUnit                 =   InspeccionUnit::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $positions                      =   Position::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $occupation_types               =   OccupationType::orderBy('name', 'asc')->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $guiaInspection                 =   GuideInspection::where('busine_id', $orderingBallot->busine_id)->first();

        $GuidelaborInsertion            = GuidelaborInsertion::where('guide_inspection_id', $orderingBallot->guide_id)->first();

        $GuidePreferentialAttention     = GuidePreferentialAttention::where('guide_inspection_id', $orderingBallot->guide_id)->first();

        $GuideWorkerRegistration        = GuideWorkerRegistration::where('guide_inspection_id', $orderingBallot->guide_id)->first();

        $num_guia = $this->numGuia($orderingBallot->guide_id);

        $id_guide                       =   $orderingBallot->guide_id;

        $bussine_id                     =  $orderingBallot->busine_id;

        $inspection_unit = (Auth::user()->inspection_unit) ? Auth::user()->inspection_unit->id : null;

        return view('admin.orderingballot.create', compact(
            'positions',
            'periods',
            'occupation_types',
            'inspectionReq',
            'inspection_unit',
            'num_guia',
            'expedient',
            'busine',
            'inspectionUnit',
            'id_guide',
            'inspection_unit',
            'guiaInspection',
            'GuidelaborInsertion',
            'GuidePreferentialAttention',
            'GuideWorkerRegistration',
            'bussine_id'
        ));
    }

    public function showNew($id)
    {
        $guiaInspection                 =   GuideInspection::where('id', $id)->first();

        $busine                         =   Busine::with(['company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'position'])->find($guiaInspection->busine_id);

        $user                           =   User::where('empresa_id', $busine->id)->first();

        $periods                        =   Period::all();

        $inspectionReq                  =   InspectionRequest::where('bussine_id', $guiaInspection->busine_id)->first();

        $expedient                      =   ($busine) ? $busine->expedient : null;

        $inspectionUnit                 =   InspeccionUnit::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $positions                      =   Position::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $occupation_types               =   OccupationType::orderBy('name', 'asc')->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $GuidelaborInsertion            =   GuidelaborInsertion::where('guide_inspection_id', $id)->first();

        $GuidePreferentialAttention     =   GuidePreferentialAttention::where('guide_inspection_id', $id)->first();

        $GuideWorkerRegistration        =   GuideWorkerRegistration::where('guide_inspection_id', $id)->first();

        $num_guia = $this->numGuia($id);

        $id_guide                       =   $id;

        $bussine_id                     =   $guiaInspection->busine_id;

        $inspection_unit = (Auth::user()->inspection_unit) ? Auth::user()->inspection_unit->id : null;

        return view('admin.orderingballot.create', compact(
            'positions',
            'periods',
            'occupation_types',
            'inspectionReq',
            'inspection_unit',
            'num_guia',
            'expedient',
            'busine',
            'inspectionUnit',
            'id_guide',
            'inspection_unit',
            'guiaInspection',
            'GuidelaborInsertion',
            'GuidePreferentialAttention',
            'GuideWorkerRegistration',
            'bussine_id'
        ));
    }

    public function destroy(OrderingBallot $orderingBallot)
    {
        abort_if(Gate::denies('ordering_ballot_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $orderingBallot->delete();

        return back();
    }

    public function massDestroy(MassDestroyOrderingBallotRequest $request)
    {
        $orderingBallots = OrderingBallot::find(request('ids'));

        foreach ($orderingBallots as $orderingBallot) {
            $orderingBallot->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function numGuia($id_guide)
    {
        return '0000' . $id_guide;
        /* $num_guia = GuideInspection::whereNotNull('num_guia')->get()->last();

        if(isset($num_guia)){
            return '0000'.$id_guide;
        }else{
            return '00001';
        } */
    }

    public function storeRules(Request $request)
    {
        unset($request['_token']);
        if ($request->id) {
            $data = OrderingAccessibilities::whereId($request->id)->update($request->all());
        } else {
            $data = OrderingAccessibilities::create($request->all());
            if ($data) {
                $ballot                        =      new OrderingBallot();
                $ballot->num_boleta           =      $this->numBoleta();
                $ballot->date                 =      date('Y-m-d');
                $ballot->hour                 =      date('H:i:s');
                $ballot->expedient_id         =      $request->expedient_id;
                $ballot->guide_id             =      $request->guide_inspection_id;
                $ballot->busine_id            =      $request->bussine_id;
                $ballot->user_id_inspector    =      Auth::user()->id;
                $ballot->save();
            }
        }



        return response()->json([
            'data'    => $data,
            'ballot'  => isset($ballot) ? $ballot : [],
            'success' => true,
            'message' => 'Registro Procesado con Éxito'
        ]);
    }

    public function generarBoleta($data)
    {
        return $data;
        $act                =       OrderingBallot::create([
            'num_boleta'    =>      $this->numBoleta(),
            'date'          =>      date('Y-m-d'),
            'hour'          =>      date('H:i:s'),
            'expedient_id'  =>      $data->expedient_id,
            'guide_id'      =>      $data->guide_inspection_id,
            'busine_id'     =>      $data->busine_id,
            'user_id_inspector' =>  Auth::user()->id
        ]);

        return $act;
    }
    public function numBoleta()
    {
        $num_boleta = OrderingBallot::whereNotNull('num_boleta')->get()->last();

        if (isset($num_boleta)) {
            return '0000' . $num_boleta->num_boleta + 1;
        } else {
            return '00001';
        }
    }

    public function pdfShow($id)
    {
        $orderingBallot = OrderingBallot::with('inspector')->where('id', $id)->first();
        $guide = GuideInspection::with('busine','user_id_inspector')->where('id', $orderingBallot->guide_id)->first();
        $orderingballotdetail = OrderingBallotsDetail::where('guide_inspection_id', $orderingBallot->guide_id)->first();
     
        $orderingBallot['guideAccessibilityReq']       = DB::table('ordering_accessibilities as toa')->where('toa.guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guidelaborInsertion']         = GuidelaborInsertion::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guideObservation']            = GuideObservation::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guidePreferentialAttention']  = GuidePreferentialAttention::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['guideWorkerRegistration']     = GuideWorkerRegistration::where('guide_inspection_id', $orderingBallot->guide_id)->first();
        $orderingBallot['bussines']                    = Busine::with(['guideInspection', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'position'])->find($orderingBallot->busine_id);
        $declaraciones = Declaracione::with('empresa')->where('empresa_id', $guide->busine_id)->get();
  
        if ($declaraciones && $declaraciones->isNotEmpty()) {
            foreach ($declaraciones as $declaracion) {
                // calcula el trimestre a partir de la fecha de registro
                $declaracion->trimestre = DatePeriodHelper::trimesterOf($declaracion->fecha_registro);
            }
        }

        return PDF::loadView('admin.pdf.ordering_ballot', compact('orderingBallot', 'guide', 'orderingballotdetail', 'declaraciones'))->stream('archivo.pdf');
    }
}
