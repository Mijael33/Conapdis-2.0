<?php

namespace App\Http\Controllers\Admin;

use PDF;
use Gate;
use App\Models\State;
use App\Models\Busine;
use App\Models\Parish;
use App\Models\Country;
use App\Models\Empresa;
use App\Models\UserType;
use App\Helpers\Paginate;
use App\Models\Expedient;
use App\Helpers\Utilities;
use App\Models\CompanyType;
use App\Models\Municipality;
use Illuminate\Http\Request;
use App\Models\EconomicActivy;
use App\Models\EconomicSector;
use App\Models\DocumentBussine;
use Illuminate\Support\Collection;
use App\Models\CompanyNotification;
use App\Models\DocumentRequirement;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\StoreBusineRequest;
use App\Http\Requests\UpdateBusineRequest;
use App\Http\Resources\Admin\BusineResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\MassDestroyBusineRequest;

class BusineController extends Controller
{
    protected $_table = "empresas";
    protected $_module = "admin/busines";
    protected $_model = Busine::class;
    protected $_title = "Empresas";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        abort_if(Gate::denies('busine_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        if (\request()->ajax()) {
            $searchValue = trim($request->get('search')['value'] ?? '');

            // Definir mapeo de columnas de relaciones para búsqueda (no afecta otros módulos)
            $relationSearch = [
                'state'        => 'nombre',
                'municipality' => 'nombre',
                'parishe'      => 'nombre',
                // 'country' => 'nombre', // omitido: FK pais_id no existe en empresas
            ];

            if (Utilities::userIsRole('inspector')) {
                $paginate = Paginate::get(
                    $this->_model,
                    $request,
                    $this->_table,
                    ['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'expedient', 'document_bussines'],
                    function ($query) {
                        $query->where('status_id', 1)
                            ->whereIn('id', Utilities::busineForInspectorAsigned());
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
                    ['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'expedient', 'user', 'document_bussines'],
                    function ($query) {
                        $query->where('status_id', 1);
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

    /* public function index()
    {
        
        
        if(Utilities::userIsRole('inspector')){
            $busines = Busine::with(['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe','expedient'])
                            ->where('status_id', 1)
                            ->whereIn('id', Utilities::busineForInspectorAsigned() )->get();
        }else{
            $busines = Busine::with(['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe','expedient', 'user'])->where('status_id', 1)->get();
        }

         //$busines = BusineResource::collection($business);
        
        return view('admin.busines.index', compact('busines'));
    } */

    public function create()
    {
        abort_if(Gate::denies('busine_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $typeRif = \DB::table('tipos_rif')->select('id', 'nombre')->get();

        $company_types = CompanyType::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $economic_activities = EconomicActivy::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $economic_sectors = EconomicSector::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $countries = Country::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parishes = Parish::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.busines.create', compact('company_types', 'countries', 'economic_activities', 'economic_sectors', 'municipalities', 'parishes', 'states', 'typeRif'));
    }

    public function store(Request $request)
    {
        $busine = Busine::create(
            [
                "accesibilidad"                             =>  $request->accesibilidad,
                "acceso_directo"                            =>  $request->acceso_directo,
                "ascensores"                                =>  $request->ascensores,
                "organismo_inscrito_a"                      =>  $request->attached_body,
                "banos_acondicionados"                      =>  $request->banos_acondicionados,
                "buena_iluminacion"                         =>  $request->buena_iluminacion,
                "objeto_empresa"                            =>  $request->comercial_designation,
                "nombre"                                    =>  $request->company_name,
                "tipos_empresa_id"                          =>  $request->company_types_id,
                "actividades_economica_id"                  =>  $request->economic_activity_id,
                "sectores_empresa_id"                       =>  $request->economic_sectors_id,
                "correo_electronico"                        =>  $request->email,
                "correo_electronico_responsable_aplicacion" =>  $request->email_r,
                "correo_electronico_representante_legal"    =>  $request->email_rl,
                "numero_patronal_ivss"                      =>  $request->employer_number_ivss,
                "escaleras"                                 =>  $request->escaleras,
                "nombres_responsable_aplicacion"            =>  $request->first_name,
                "nombres_representante_legal"               =>  $request->first_name_rl,
                "registro_mercantil_folio"                  =>  $request->folio,
                "herramientas_tecnologicas"                 =>  $request->herramientas_tecnologicas,
                "cedula_representante_legal"                =>  $request->identity_card_rl,
                "apellidos_responsable_aplicacion"          =>  $request->last_name,
                "apellidos_representante_legal"             =>  $request->last_name_rl,
                "direccion"                                 =>  $request->location,
                "municipio_id"                              =>  $request->municipality_id,
                "registro_mercantil_numero"                 =>  $request->number,
                "observaciones"                             =>  $request->observations,
                "parroquia_id"                              =>  $request->parishe_id,
                "pasamanos"                                 =>  $request->pasamanos,
                "pasillos"                                  =>  $request->pasillos,
                "password"                                  =>  $request->password,
                "telefono1"                                 =>  $request->phone,
                "telefono2"                                 =>  $request->telefono2,
                "telefono3"                                 =>  $request->telefono3,
                "tipos_cedula_representante_legal_id"       =>  $request->type_identity_card,
                "telefono1_representante_legal"             =>  $request->telefono1_representante_legal,
                "telefono2_representante_legal"             =>  $request->telefono2_representante_legal,
                "telefono3_representante_legal"             =>  $request->telefono3_representante_legal,
                "cargo_representante_legal"                 =>  $request->cargo_representante_legal,
                "sector_id"                                 =>  $request->sector_id,
                "puertas_adaptadas"                         =>  $request->puertas_adaptadas,
                "puestos_de_estacionamiento"                =>  $request->puestos_de_estacionamiento,
                "rampas"                                    =>  $request->rampas,
                "senalizacion"                              =>  $request->senalizacion,
                "senalizaciones_luminosas"                  =>  $request->senalizaciones_luminosas,
                "estado_id"                                 =>  $request->state_id,
                "registro_mercantil_tomo"                   =>  $request->tomo,
                "transporte_empresa"                        =>  $request->transporte_empresa,
                "transporte_publico"                        =>  $request->transporte_publico,
                "tipos_cedula_id"                           =>  $request->type_rif,
                "rif"                                       =>  $request->rif,
                "vialidad"                                  =>  $request->vialidad,
                "pagina_web"                                =>  $request->web,
                "created_by"                                =>  $request->first_name,
                "updated_by"                                =>  $request->first_name,
                //"username"                                  =>  $request->username,

            ]
        );

        return redirect()->route('admin.busines.index');
    }

    public function edit(Busine $busine)
    {
        abort_if(Gate::denies('busine_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user_types = UserType::orderBy('name', 'asc')->pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $company_types = CompanyType::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $economic_activities = EconomicActivy::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $economic_sectors = EconomicSector::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $countries = Country::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $municipalities = Municipality::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parishes = Parish::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $busine->load('user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe');

        $busine = $this->transformeData($busine);

        return view('admin.busines.edit', compact('busine', 'company_types', 'countries', 'economic_activities', 'economic_sectors', 'municipalities', 'parishes', 'states', 'user_types'));
    }

    private function transformeData($busine)
    {
        $collection = new Collection();


        return $collection->push((object)[
            "id"                            =>  $busine->id,
            "accesibilidad"                 =>  $busine->accesibilidad,
            "acceso_directo"                =>  $busine->acceso_directo,
            "ascensores"                    =>  $busine->ascensores,
            "attached_body"                 =>  $busine->organismo_inscrito_a,
            "banos_acondicionados"          =>  $busine->banos_acondicionados,
            "buena_iluminacion"             =>  $busine->buena_iluminacion,
            "comercial_designation"         =>  $busine->objeto_empresa,
            "company_name"                  =>  $busine->nombre,
            "company_types_id"              =>  $busine->tipos_empresa_id,
            'company_types'                 =>  $busine->company_types,
            "economic_activity_id"          =>  $busine->actividades_economica_id,
            'economic_activity'             => $busine->economic_activity,
            "economic_sectors_id"           =>  $busine->sectores_empresa_id,
            'economic_sectors'              => $busine->economic_sectors,
            "email"                         =>  $busine->correo_electronico,
            "email_r"                       =>  $busine->correo_electronico_responsable_aplicacion,
            "email_rl"                      =>  $busine->correo_electronico_representante_legal,
            "employer_number_ivss"          =>  $busine->numero_patronal_ivss,
            "escaleras"                     =>  $busine->escaleras,
            "first_name"                    =>  $busine->nombres_responsable_aplicacion,
            "first_name_rl"                 =>  $busine->nombres_representante_legal,
            "folio"                         =>  $busine->registro_mercantil_folio,
            "herramientas_tecnologicas"     =>  $busine->herramientas_tecnologicas,
            "identity_card_rl"              =>  $busine->cedula_representante_legal,
            "last_name"                     =>  $busine->apellidos_responsable_aplicacion,
            "last_name_rl"                  =>  $busine->apellidos_representante_legal,
            "location"                      =>  $busine->direccion,
            "municipality_id"               =>  $busine->municipio_id,
            'municipality'                  =>  $busine->municipality,
            "number"                        =>  $busine->registro_mercantil_numero,
            "observations"                  =>  $busine->observaciones,
            "parishe_id"                    =>  $busine->parroquia_id,
            'parishe'                       =>  $busine->parishe,
            "pasamanos"                     =>  $busine->pasamanos,
            "pasillos"                      =>  $busine->pasillos,
            "password"                      =>  $busine->password,
            "phone"                         =>  $busine->telefono1,
            "telefono2"                     =>  $busine->telefono2,
            "telefono3"                     =>  $busine->telefono3,
            "tipos_cedula_representante_legal_id" => $busine->tipos_cedula_representante_legal_id,
            "telefono1_representante_legal" =>  $busine->telefono1_representante_legal,
            "telefono2_representante_legal" =>  $busine->telefono2_representante_legal,
            "telefono3_representante_legal" =>  $busine->telefono3_representante_legal,
            "cargo_representante_legal"     =>  $busine->cargo_representante_legal,
            "sector_id"                     =>  $busine->sector_id,
            "puertas_adaptadas"             =>  $busine->puertas_adaptadas,
            "puestos_de_estacionamiento"    =>  $busine->puestos_de_estacionamiento,
            "rampas"                        =>  $busine->rampas,
            "senalizacion"                  =>  $busine->senalizacion,
            "senalizaciones_luminosas"      =>  $busine->senalizaciones_luminosas,
            "state_id"                      =>  $busine->estado_id,
            'state'                         =>  $busine->state,
            "tomo"                          =>  $busine->registro_mercantil_tomo,
            "transporte_empresa"            =>  $busine->transporte_empresa,
            "transporte_publico"            =>  $busine->transporte_publico,
            "rif"                           =>  $busine->rif,
            "vialidad"                      =>  $busine->vialidad,
            "web"                           =>  $busine->pagina_web,
            "created_by"                    =>  $busine->created_by,
            "updated_by"                    =>  $busine->updated_by,
            "username"                      =>  $busine->username,
            "type_rif"                      =>  $busine->tipos_cedula_id,
        ])->first();
    }

    public function update(Request $request, Busine $busine)
    {

        $busine->update([
            'correo_electronico_responsable_aplicacion' => $request->email_r
        ]);

        /* $busine_data = $busine->load(['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'expedient']);

        $data["email"]                      = 'eulemisalfredo@gmail.com';
        $data["username"]                      = "eulemis";
        $data["title"]                      = "EMPRESA REGISTRADA";
        $data["type"]                       = "busine_register";
        $data["description"]                = "Bienvenido al Consejo Nacional para Las Personas con Discapacidad CONAPDIS, efectuando seguimiento a nuestro Sistema de Registro Único de Personas con Discapacidad (SIST-RUPDIS), observamos que usted no ha culminado su registro, ";
        $data["usuario"]                    = 'eulemisalfredo@gmail.com';
        $data["password"]                   = "$2y$10$1mqtnVFQ8eBTLskpu/BJNuW6dvdcohnoWRFu33ejKjV4ph7azA90y";
        $data["body"]                       = "para obtener su constancia debe concluir el proceso
                                               de vinculación de Trabajadores con Discapacidad. Recuerde que este documento
                                               debe estar visualizado en su Cartelera Fiscal";
        $data["busine"]                     = $busine_data;
        $data["document_requeriments"]      = DocumentRequirement::where('is_active', 1)->get();


        Mail::send('busine_register', compact('data'), function ($message) use ($data) {
            $message->to($data["email"], $data["email"])
                ->subject($data["title"]);
        }); */
        


        return redirect()->route('admin.busines.index');
    }

    public function show(Busine $busine)
    {
        abort_if(Gate::denies('busine_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $busine->load('user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe');

        return view('admin.busines.show', compact('busine'));
    }

    public function destroy(Busine $busine)
    {
        abort_if(Gate::denies('busine_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $busine->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return back();
    }

    public function massDestroy(MassDestroyBusineRequest $request)
    {
        Busine::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function getDocuments($busine_id)
    {

        $busine         =   Busine::find($busine_id);
        $documentsReq   =   DocumentRequirement::where('is_active', 1)->get();
  
        return view('admin.busines.documents', compact('documentsReq', 'busine_id', 'busine'));
    }

    public function changeStatus(Request $request)
    {
        try {
            $documentBuss   =   DocumentBussine::where('document_requirement_id', $request->id)->where('bussine_id', $request->busine_id)->first();
            $documentBuss->status = $request->status;
            $documentBuss->motivo = $request->motivo;

            if ($request->status == 'refused') {
                $documentBuss->deleted_at = now();
            }

            $documentBuss->update();

            $busine = Busine::find($request->busine_id);
            $user = $busine->user()->orderBy('id', 'desc')->first();
        } catch (\Exception $e) {
        }

        return response()->json(['data' => $documentBuss, 'success' => true]);
    }

    public function changeStatusMassive(Request $request)
    {

        $documentBussines = DocumentBussine::whereIn('id', request('ids'))->get();

        foreach ($documentBussines as $documentBussine) {

            if ($documentBussine) {

                if ($documentBussine->status == 'approved') {

                    $status =   'refused';
                } else {

                    $status =   'approved';
                }

                $documentBussine->status    =   $status;

                if ($status == 'refused') {
                    $documentBussine->deleted_at = now();
                }
                $documentBussine->save();
            }
        }


        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function notificar($id)
    {  
        try {
            \DB::beginTransaction();
            $empresa = Empresa::findOrFail($id);
        
            // Preparar datos para el correo y PDF sin modificar el modelo

            $data = [];
            $data["document_requeriments"] =  DocumentRequirement::where('is_active', 1)->where('visibility_in', 2)->get();
            $data['busine'] = $empresa;
        

            $notificationbusine = CompanyNotification::create([
                'user_id_fiscal' => Auth()->user()->id,
                'empresa_id' => $id,
            ]);
         
            $pdf = Pdf::loadView('admin.mail.notificaciones_empresas', ['data' => $data, 'notificationbusine' => $notificationbusine])->output();

            Mail::send('admin.mail.bodyemailnotification', ['data' => $data], function ($message) use ($pdf, $empresa) {
                $message->to($empresa->correo_electronico_representante_legal)->subject('Notificación de Registro de Empresa');
                $message->attachData($pdf, 'Notificación.pdf', ['mime' => 'application/pdf']);
            });

            $empresa->is_notify = 1;
            $empresa->save();

         
            \DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Error al enviar notificación de empresa: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'error' => 'No se pudo enviar el correo de notificación. No se realizaron cambios en la base de datos.',
                'detalle' => $e->getMessage()
            ], 500);
        }
    }
}
