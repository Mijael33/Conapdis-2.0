<?php

namespace App\Http\Controllers\Admin;
use PDF;
use Gate;
use App\Models\User;
use App\Models\State;
use App\Models\Busine;
use App\Models\Parish;
use App\Models\Country;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use App\Models\Municipality;
use Illuminate\Http\Request;
use App\Models\InspeccionUnit;
use App\Models\InspectionRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\InspectionRequestUser;
use App\Models\AdministrativeProvidence;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Admin\MunicipalityResource;
use App\Http\Requests\StoreInspectionRequestRequest;
use App\Http\Requests\UpdateInspectionRequestRequest;
use App\Http\Requests\MassDestroyInspectionRequestRequest;

class InspectionRequestsController extends Controller
{

    protected $_table = "inspection_requests";
    protected $_module = "admin/inspection-requests";
    protected $_model = InspectionRequest::class;
    protected $_title = "Solicitudes de Inspección";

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
                    'bussine' => ['nombre', 'rif'],
                    'inspection_unit' => 'name',
                    'country' => 'nombre',
                    'state' => 'nombre',
                    'municipality' => 'nombre',
                    'parishe' => 'nombre',
                    'inspector.user' => ['first_name', 'last_name', 'email', 'cedula'],
                ];
                
                if(!Utilities::userIsRole(['super_admin','coord_nac_fiscalizacion','gerente_fiscalizacion'])){
                    // Para roles que no son super_admin, coord_nac_fiscalizacion ni gerente_fiscalizacion
                    $paginate = Paginate::get(
                        $this->_model, 
                        $request, 
                        $this->_table, 
                        ['country', 'state', 'municipality', 'parishe', 'inspection_unit', 'bussine', 'inspector', 'inspector.user'],
                        function ($query) {
                            $userId = Auth::user()->id;
                            $query->select('inspection_requests.*')
                                ->whereExists(function ($query) use ($userId) {
                                    $query->select(DB::raw(1))
                                          ->from('inspection_request_user')
                                          ->whereRaw('inspection_request_user.inspection_request_id = inspection_requests.id')
                                          ->where('inspection_request_user.user_id', $userId);
                                })
                                ->whereHas('bussine', function ($query) {
                                    $query->where('status_id', 1);
                                });
                        }
                    , false, null, $relationSearch);
                } else {
                    // Para roles super_admin, coord_nac_fiscalizacion y gerente_fiscalizacion
                    $paginate = Paginate::get(
                        $this->_model, 
                        $request, 
                        $this->_table, 
                        ['country', 'state', 'municipality', 'parishe', 'inspection_unit', 'bussine', 'inspector', 'inspector.user'],
                        function ($query) {
                            $query->select('inspection_requests.*')
                                ->whereHas('bussine', function ($query) {
                                    $query->where('status_id', 1);
                                });
                        }
                    , false, null, $relationSearch);
                }

                return response()->json($paginate);
            } catch (\Exception $e) {
                \Log::error('Error en InspectionRequests index: ' . $e->getMessage(), [
                    'trace' => $e->getTraceAsString(),
                    'request' => $request->all()
                ]);
                
                return response()->json([
                    'draw' => $request->get('draw', 1),
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => [],
                    'error' => 'Ocurrió un error al realizar la búsqueda. Por favor, intente nuevamente.'
                ], 200);
            }
        }

    $states = State::where('pais_id', 1)->orderBy('nombre', 'asc')->pluck('nombre', 'id');
    $isCoordOAdmin = Utilities::userIsRole(['super_admin','coord_nac_fiscalizacion','gerente_fiscalizacion']);
    $userRole = optional(Auth::user()->role)->slug; // legacy var for blades
    return view(strtolower($this->_module . "." . __FUNCTION__), compact('states', 'isCoordOAdmin', 'userRole'));
    }

    public function create()
    {
        abort_if(Gate::denies('inspection_request_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $countries = Country::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::where('pais_id', 1)->orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parishes = Parish::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inspection_units = InspeccionUnit::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $bussines = Busine::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.inspection-requests.create', compact('bussines', 'countries', 'inspection_units', 'municipalities', 'parishes', 'states'));
    }

    public function store(StoreInspectionRequestRequest $request)
    {
        $inspectionRequest = InspectionRequest::create($request->all());

        return redirect()->route('admin.inspection-requests.index');
    }

    public function edit(InspectionRequest $inspectionRequest)
    {
        abort_if(Gate::denies('inspection_request_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $countries = Country::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::where('pais_id', 1)->orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parishes = Parish::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inspection_units = InspeccionUnit::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $bussines = Busine::pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inspectionRequest->load('country', 'state', 'municipality', 'parishe', 'inspection_unit', 'bussine');

        

        return view('admin.inspection-requests.edit', compact('bussines', 'countries', 'inspectionRequest', 'inspection_units', 'municipalities', 'parishes', 'states'));
    }

    public function update(UpdateInspectionRequestRequest $request, InspectionRequest $inspectionRequest)
    {
        $inspectionRequest->update($request->all());

        return redirect()->route('admin.inspection-requests.index');
    }

    public function show(InspectionRequest $inspectionRequest)
    {
        abort_if(Gate::denies('inspection_request_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspectionRequest->load('country', 'state', 'municipality', 'parishe', 'inspection_unit', 'bussine','expedient');

        return view('admin.inspection-requests.view', compact('inspectionRequest'));
    }

    public function destroy(InspectionRequest $inspectionRequest)
    {
        abort_if(Gate::denies('inspection_request_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $inspectionRequest->delete();

        return back();
    }

    public function massDestroy(MassDestroyInspectionRequestRequest $request)
    {
        InspectionRequest::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function getMunicipios(Request $request)
    {

        $municipalities = Municipality::orderBy('nombre', 'asc')->where('estado_id', $request->state_id)->get();

        return response()->json( MunicipalityResource::collection($municipalities));
    }

    public function getUsers(Request $request)
    {
        $role = \App\Models\Role::where('slug', 'inspector')->first();

        $users = User::where('id_estado', $request->state)
                    ->where('municipality_id', $request->municipality)
                    ->where('role_id', $role->id)
                    ->where('enabled', 1)
                    ->get();

        return response()->json($users);
    }

    public function getMunicipality($id)
    {
        $municipalitybystate = Municipality::where('estado_id', $id)->get();
        return response()->json($municipalitybystate);
    }

    public function saveInspector(Request $request)
    {
        try {
            // Obtener la solicitud de inspección
            $inspectionRequest = InspectionRequest::with(['bussine'])->find($request->inspection_request_id);
            
            if (!$inspectionRequest) {
                return response()->json(['error' => 'No se encontró la solicitud de inspección'], 404);
            }

            // Obtener el usuario inspector
            $user = User::find($request->user_id);
            
            if (!$user) {
                return response()->json(['error' => 'No se encontró el usuario inspector'], 404);
            }
     
            $saveinspector = InspectionRequestUser::updateOrCreate(
                ['inspection_request_id' => $request->inspection_request_id],
                [
                    'user_id' => $request->user_id,
                    'inspection_request_id' => $request->inspection_request_id,
                ]
            );

            // Obtener el correlativo incrementable
            $lastProvidence = AdministrativeProvidence::orderBy('correlativo', 'desc')->first();
            $correlativo_num = $lastProvidence ? ($lastProvidence->correlativo + 1) : 1;

            // Guardar el registro en la tabla administrative_providences
            AdministrativeProvidence::create([
                'correlativo' => $correlativo_num,
                'user_id' => $user->id,
                'busine_id' => $inspectionRequest->bussine->id,
                'current_date' => date('Y-m-d'),
            ]);

            return response()->json(['data' => $saveinspector, 'success' => true]);
        } catch (\Exception $e) {
            \Log::error('Error en saveInspector: ' . $e->getMessage());
            return response()->json(['error' => 'Error al guardar el inspector: ' . $e->getMessage()], 500);
        }
    }

    public function getUserEdit(Request $request)
    {
        try {
            \Log::info('Buscando solicitud de inspección con ID: ' . $request->inspection_id);
            
            $inspectionReq = InspectionRequest::with(['inspector.user', 'inspector.user.state', 'inspector.user.municipality'])
                ->find($request->inspection_id);

            if (!$inspectionReq) {
                \Log::error('No se encontró la solicitud de inspección con ID: ' . $request->inspection_id);
                return response()->json(['error' => 'No se encontró la solicitud de inspección'], 404);
            }

            if (!$inspectionReq->inspector) {
                \Log::error('La solicitud no tiene inspector asignado. ID: ' . $request->inspection_id);
                return response()->json(['error' => 'No se encontró el inspector asignado'], 404);
            }

            \Log::info('Solicitud encontrada correctamente. Inspector: ' . $inspectionReq->inspector->user->first_name);
            return response()->json($inspectionReq->inspector->user);
        } catch (\Exception $e) {
            \Log::error('Error en getUserEdit: ' . $e->getMessage());
            return response()->json(['error' => 'Error al procesar la solicitud: ' . $e->getMessage()], 500);
        }
    }

    public function pdfShow(InspectionRequest $inspectionRequest, $id=null)
    {
        $inspectionRequest = InspectionRequest::with('country', 'state', 'municipality', 'parishe', 'inspection_unit', 'bussine','expedient')->find($id);
        
        ///dd($inspectionRequest->bussine->direccion);
          return PDF::loadView('admin.pdf.inspection_request',compact('inspectionRequest'))
        ->stream('archivo.pdf');
    }

    public function removeInspector(Request $request)
    {
        try {
            $inspectionReq = InspectionRequest::findOrFail($request->inspection_id);
            
            // Eliminar la relación en la tabla pivot
            if ($inspectionReq->inspector) {
                $inspectionReq->inspector->delete();
            }

            return response()->json(['success' => true, 'message' => 'Asignación eliminada correctamente']);
        } catch (\Exception $e) {
            \Log::error('Error al eliminar asignación: ' . $e->getMessage());
            return response()->json(['error' => 'Error al eliminar la asignación'], 500);
        }
    }
}
