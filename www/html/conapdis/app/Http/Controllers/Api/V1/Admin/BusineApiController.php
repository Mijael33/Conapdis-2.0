<?php

namespace App\Http\Controllers\Api\V1\Admin;

use PDF;
use Gate;
use Carbon\Carbon;
use App\Models\User;
use App\Models\State;
use App\Models\Busine;
use App\Models\Parish;
use App\Models\Expedient;
use App\Models\Municipality;
use Illuminate\Http\Request;
use App\Models\InspeccionUnit;
use App\Models\DocumentBussine;
use App\Mail\EmailRegisterBusine;
use App\Models\InspectionRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\DocumentRequirement;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\StoreBusineRequest;
use App\Http\Requests\UpdateBusineRequest;
use App\Http\Resources\Admin\StateResource;
use App\Http\Resources\Admin\BusineResource;
use App\Http\Resources\Admin\ParishResource;
use App\Models\PersonasDiscapacidadesEmpresa;
use Google\Service\MyBusinessLodging\Business;
use Spatie\MediaLibrary\MediaCollections\Exceptions\FileIsTooBig;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Resources\Admin\MunicipalityResource;

class BusineApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('busine_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new BusineResource(Busine::with(['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe'])->get());
    }

    public function getEmpresas(Request $request)
    {
        $perPage = (int) $request->input('per_page', 15);
        $empresas = Busine::query()
            ->where('status_id', '!=', 3)
            ->whereNull('deleted_at')
            ->paginate($perPage);
        $empresas->getCollection()->transform(function ($busine) {
          //->map(function($busine){
                            $status = "";
                            switch($busine->status_id){
                                case 0:
                                    $status = "Inactiva";
                                break;
                                case 1:
                                    $status = "Activa";
                                break;
                                case 3:
                                    $status = "Eliminada";
                                break;
                            }
                            
                            return [
                                'Id'                                =>  $busine->id,
                                'Nombre'                            =>  $busine->nombre,
                                'Rif'                               =>  $busine->rif,
                                'nombreResponsableAplicacion'       =>  $busine->nombres_responsable_aplicacion,
                                'apellidoResponsableAplicacion'     =>  $busine->apellidos_responsable_aplicacion,
                                'email'                             =>  $busine->correo_electronico_responsable_aplicacion,
                                'Estatus'                           =>  $status,
                                'Cese'                              =>  $busine->cesante,
                                'FR'                                =>  $busine->created_at ? $busine->created_at->format('d/m/Y') : null,
                                'FA'                                =>  $busine->fecha_activacion ? $busine->fecha_activacion->format('d/m/Y') : null,
                                'FC'                                =>  $busine->fecha_cese ? $busine->fecha_cese->format('d/m/Y') : null,

                            ];
                        });
        /*p.id as Id,
        p.rif as Rif, p.nombre as Nombre,
        p.nombresResponsableAplicacion as responsableAplicacion, 
        CASE p.statusId WHEN 1 THEN 'Activa' WHEN 0 THEN 'Inactiva' ELSE 'Eliminada' END as Estatus*/
        
        return response()->json($empresas);
    }

    
    public function getEmpresasSearch(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 15);

        // Siempre inicia como query builder
        $query = Busine::query()
            ->where('status_id', '!=', 3)
            ->whereNull('deleted_at');

        if ($search && trim($search) !== '') {
            $search = trim($search);
            $searchLower = mb_strtolower($search, 'UTF-8');

            $query->where(function ($q) use ($search, $searchLower) {
                // Búsqueda por columnas visibles en la grilla
                $q->where('nombre',  'like', "%{$search}%")
                  ->orWhere('rif',  'like', "%{$search}%")
                  ->orWhere('id',  'like', "%{$search}%")
                  ->orWhere('nombres_responsable_aplicacion',  'like', "%{$search}%")
                  ->orWhere('apellidos_responsable_aplicacion',  'like', "%{$search}%")
                  ->orWhere('correo_electronico_responsable_aplicacion',  'like', "%{$search}%")
                  // Fechas formateadas como se muestran (d/m/Y)
                  ->orWhereRaw("DATE_FORMAT(created_at, '%d/%m/%Y') LIKE ?", ["%{$search}%"]) 
                  ->orWhereRaw("DATE_FORMAT(fecha_activacion, '%d/%m/%Y') LIKE ?", ["%{$search}%"]) 
                  ->orWhereRaw("DATE_FORMAT(fecha_cese, '%d/%m/%Y') LIKE ?", ["%{$search}%"]);

                // Mapeo de texto de estatus a status_id
                if ($searchLower === 'activa') {
                    $q->orWhere('status_id', 1);
                } elseif ($searchLower === 'inactiva') {
                    $q->orWhere('status_id', 0);
                } elseif ($searchLower === 'eliminada') {
                    $q->orWhere('status_id', 3);
                }

                // Cese (cesante) como SI/NO comunes
                if (in_array($searchLower, ['si', 'sí'])) {
                    $q->orWhere(function ($qq) {
                        $qq->where('cesante', 1)
                           ->orWhere('cesante', true)
                           ->orWhere('cesante', 'SI')
                           ->orWhere('cesante', 'Si');
                    });
                } elseif ($searchLower === 'no') {
                    $q->orWhere(function ($qq) {
                        $qq->whereNull('cesante')
                           ->orWhere('cesante', 0)
                           ->orWhere('cesante', false)
                           ->orWhere('cesante', 'NO')
                           ->orWhere('cesante', 'No');
                    });
                }
            });
        }

        $empresas = $query->paginate($perPage);

        $empresas->getCollection()->transform(function ($busine) {
            $status = "";
            switch($busine->status_id){
                case 0: $status = "Inactiva"; break;
                case 1: $status = "Activa"; break;
                case 3: $status = "Eliminada"; break;
            }

            return [
                'Id'                                =>  $busine->id,
                'Nombre'                            =>  $busine->nombre,
                'Rif'                               =>  $busine->rif,
                'nombreResponsableAplicacion'       =>  $busine->nombres_responsable_aplicacion,
                'apellidoResponsableAplicacion'     =>  $busine->apellidos_responsable_aplicacion,
                'email'                             =>  $busine->correo_electronico_responsable_aplicacion,
                'Estatus'                           =>  $status,
                'Cese'                              =>  $busine->cesante,
                'FR'                                =>  $busine->created_at ? $busine->created_at->format('d/m/Y') : null,
                'FA'                                =>  $busine->fecha_activacion ? $busine->fecha_activacion->format('d/m/Y') : null,
                'FC'                                =>  $busine->fecha_cese ? $busine->fecha_cese->format('d/m/Y') : null,
            ];
        });

        return response()->json($empresas);
    }

    public function getInformacionBasica($id)
    {
        $sql="SELECT DISTINCT 	p.id as Id,
                        p.rif as Rif,
                        p.nombre as Nombre,
                        a.id  as codTipoRif,
                        a.nombre as descTipoRif, 
                        p.nombres_responsable_aplicacion as responsableAplicacion, 
                        p.apellidos_responsable_aplicacion as ApellidoResposanble, 
                        p.correo_electronico_responsable_aplicacion as EmailResponsable, 
                        p.registro_mercantil_tomo AS registroMercantilTomo,
                        p.registro_mercantil_numero as registroMercantilNumero,
                        p.registro_mercantil_folio AS registroMercantilFolio,
                        p.registro_mercantil_ano AS registroMercantilAno,
                        p.organismo_inscrito_a as organismoInscritoA,
                        p.pagina_web as paginaWeb ,
                        b.id as codSectorEmpresa, 
                        b.nombre as descripSectorEmpresa,
                        p.numero_patronal_ivss as numeroPatronalIvss,
                        p.objeto_empresa as objetoEmpresa,
                        c.id as codTipoEmpresa, 
                        c.nombre as descripTipoEmpresa,
                        d.id as codActividadEconomica, 
                        d.nombre as descripcionActividadEconomica,
                        p.telefono1,
                        p.telefono2,
                        p.telefono3,
                        p.fax,
                        p.correo_electronico as correoElectronico,
                        j.id as EstadoDireccion,
                        l.id as MunicipioDireccion,
                        k.id as SectorDireccion,
                        m.id as ParroquiaDireccion,
                        p.direccion,
                        s.id as CodigoTipoCedulaRepresentante,
                        s.nombre as DescripcionTipoCedulaRepresentante,
                        p.cedula_representante_legal as cedulaRepresentanteLegal,
                        p.nombres_representante_legal as nombresRepresentanteLegal,
                        p.apellidos_representante_legal as apellidosRepresentanteLegal,
                  p.correo_electronico_representante_legal as correoElectronicoRepresentanteLegal,
                    p.telefono1_representante_legal as telefonolocal1representante,
                        p.telefono2_representante_legal as telefonolocal2representante,
                  p.telefono3_representante_legal as telefonolocal3representante,
                        p.fax_representante_legal as faxRepresentanteLegal,
                        r.id as CodigoCargoRepresentante, 
                        r.nombre as DescripcionCargoRepresentante,
                        p.rampas,
                        p.accesibilidad,
                        p.acceso_directo as accesoDirecto,
                        p.transporte_publico as transportePublico,
                        p.transporte_empresa as transporteEmpresa,
                        p.viabilidad,
                        p.banos_acondicionados as banosAcondicionados,
                        p.escaleras,
                        p.pasamanos,
                        p.pasillos,
                        p.ascensores,
                        p.puertas_adaptadas as puertasAdaptadas,
                        p.buena_iluminacion as buenaIluminacion,
                        p.senalizaciones_luminosas as senalizacionesLuminosas,
                        p.puestos_de_estacionamiento as puestosDeEstacionamiento,
                        p.senalizacion,
                        p.herramientas_tecnologicas as herramientasTecnologicas,
                        p.observaciones,
                        p.hospital_center,
                        p.human_help,
                        p.maintenance_and_repair,
                        p.ortesis_protesis,
                        p.ortesis_laboratories,
                        p.has_workers_interpretes,
                        p.have_certificate,
                        p.is_educational_center,
                        p.has_delivered_homes,
                        p.username, 
                        CASE p.status_id WHEN 1 THEN 'Activa' WHEN 0 THEN 'Inactiva' ELSE 'Eliminada' END as Estatus,
                        j.nombre as nomEstado, 
                        l.nombre as nomMunicipio, 
                        m.nombre as nomParroquia 
        FROM empresas p
            LEFT JOIN tipos_rif a ON p.tipos_cedula_id = a.id
            LEFT JOIN tipos_sector_empresa b ON p.sectores_empresa_id = b.id 
            LEFT JOIN tipos_empresas c ON p.tipos_empresa_id = c.id
            LEFT JOIN actividades_economicas d ON p.actividades_economica_id = d.id
            LEFT JOIN estados j ON p.estado_id = j.id
            LEFT JOIN municipios l ON p.municipio_id = l.id
            LEFT JOIN parroquias m ON p.parroquia_id = m.id
            LEFT JOIN sectores k  ON p.sector_id = k.id
            LEFT JOIN tipos_cedulas s ON p.tipos_cedula_representante_legal_id = s.id
            LEFT JOIN cargos r ON p.cargo_representante_legal = r.id 
        where p.id = ? AND p.status_id != 3";

    
        $empresa = DB::select($sql, [$id]);
        
        return response()->json($empresa);
    }
    

    public function store(StoreBusineRequest $request)
    {
     
        $documentsPayload = $this->normalizeDocumentsPayload($request->documents);
        $this->ensureRequiredDocumentsPresent($documentsPayload);

        $expedientExit = Expedient::latest()->first();
        $username = $this->usernameFromRif($request->rif);
        $password = $this->generarPassword();
        $contactEmail = $request->input('email_r') ?: $request->input('email_rl');

        $expedient = Expedient::create(
            [
                'num_expedient' => ($expedientExit) ? $expedientExit->id + 1 : 1,
                //'busine_id'     => $busine->id,
                'state_id'      => $request->state_id,
            ]
        );

        $request['expedient_id'] = $expedient->id;


        $busine = Busine::create([
            "organismo_inscrito_a"                      =>  $request->attached_body,
            "objeto_empresa"                            =>  $request->comercial_designation,
            "nombre"                                    =>  $request->company_name,
            "tipos_empresa_id"                          =>  $request->company_types_id,
            "actividades_economica_id"                  =>  $request->economic_activity_id,
            "sectores_empresa_id"                       =>  $request->economic_sectors_id,
            "correo_electronico"                        =>  $contactEmail,
            "correo_electronico_responsable_aplicacion" =>  $contactEmail,
            "correo_electronico_representante_legal"    =>  $request->email_rl ?: $contactEmail,
            "numero_patronal_ivss"                      =>  $request->employer_number_ivss,
            "tipos_cedula_representante_legal_id"       =>  $request->type_identity_card,
            "nombres_responsable_aplicacion"            =>  $request->first_name,
            "nombres_representante_legal"               =>  $request->first_name_rl,
            "registro_mercantil_folio"                  =>  $request->folio,
            "cedula_representante_legal"                =>  $request->identity_card_rl,
            "apellidos_responsable_aplicacion"          =>  $request->last_name,
            "apellidos_representante_legal"             =>  $request->last_name_rl,
            "direccion"                                 =>  $request->location,
            "municipio_id"                              =>  $request->municipality_id,
            "registro_mercantil_ano"                    =>  $request->registro_mercantil_ano,
            "registro_mercantil_numero"                 =>  $request->number,
            "observaciones"                             =>  $request->observations,
            "parroquia_id"                              =>  $request->parishe_id,
            "pasillos"                                  =>  $request->pasillos,
            "password"                                  =>  Hash::make($password),
            "telefono1"                                 =>  $request->phone,
            "telefono2"                                 =>  $request->telefono2,
            "telefono3"                                 =>  $request->telefono3,
            "tipos_cedula_representante_legal_id"       =>  $request->type_identity_card,
            "telefono1_representante_legal"             =>  $request->telefono1_representante_legal,
            "telefono2_representante_legal"             =>  $request->telefono2_representante_legal,
            "telefono3_representante_legal"             =>  $request->telefono3_representante_legal,
            "cargo_representante_legal"                 =>  $request->cargo_representante_legal,
            "sector_id"                                 =>  $request->sector_id,
            "estado_id"                                 =>  $request->state_id,
            "registro_mercantil_tomo"                   =>  $request->tomo,
            "tipos_cedula_id"                           =>  $request->type_rif,
            "rif"                                       =>  $request->rif,
            "pagina_web"                                =>  $request->web,
            "created_by"                                =>  $request->first_name,
            "updated_by"                                =>  $request->first_name,
            "username"                                  =>  $this->usernameFromRif($request->rif),
            "expedient_id"                              =>  $expedient->id,
            "status_id"                                 =>  1,
            //campos nuevos (normalizados a 'Si'/'No')
            "hospital_center"                           =>  $this->siNo($request->input('hospital_center')),
            "human_help"                                =>  $this->siNo($request->input('human_help')),
            "maintenance_and_repair"                    =>  $this->siNo($request->input('maintenance_and_repair')),
            "ortesis_protesis"                          =>  $this->siNo($request->input('ortesis_protesis')),
            "ortesis_laboratories"                      =>  $this->siNo($request->input('ortesis_laboratories')),
            "has_workers_interpretes"                   =>  $this->siNo($request->input('has_workers_interpretes')),
            "have_certificate"                          =>  $this->siNo($request->input('have_certificate')),
            "is_educational_center"                     =>  $this->siNo($request->input('is_educational_center')),
            "has_delivered_homes"                       =>  $this->siNo($request->input('has_delivered_homes')),
            "is_notify"                                 =>  2,
        ]);

        // Insertar en SingleRegistration
        $singleRegistration = \App\Models\SingleRegistration::create([
            'busine_id'    => $busine->id,
            'company_name' => $busine->nombre,
            'rif'          => $busine->rif,
            'status'       => 'pending', //se guarda en paid para evitar que la empresa tenga que pagar el registro unico, al pasar a produccion debe estar en pending
            'total_amount' => 10, // este 10 representa la MMV del bcv , luego en el frontend sera multiplicada por la tasa de la MMV del dia
        ]);

        // Insertar en PendingPayment
        /* \App\Models\PendingPayment::create([ // se comenta temporalmente para evitar el cobro del registro unico
            'busine_id'    => $busine->id,
            'payable_type' => 'App\\Models\\SingleRegistration',
            'payable_id'   => $singleRegistration->id,
            'module_id'    => 1, // Asignar el ID del módulo correspondiente
            'description'  => 'Registro único de empresa',
            'amount'       => $singleRegistration->total_amount,
            'status'       => 'pending', //se guarda en paid para evitar que la empresa tenga que pagar el registro unico, al pasar a produccion debe estar en pending
        ]); */
        $savedocuments = $this->storeAllDocuments($documentsPayload, $busine);

        $user = DB::table('fos_user')->insert([
                                                "first_name"                    => $request->first_name,             
                                                "last_name"                     => $request->last_name,              
                                                "email"                         => $contactEmail,               
                                                "cedula"                        => $request->identity_card_rl,                                
                                                "position_id"                   => $request->cargo_representante_legal,             
                                                "id_estado"                     => $request->state_id,             
                                                "municipality_id"               => $request->municipality_id,         
                                                "parishe_id"                    => $request->parishe_id,           
                                                "colour"                        => '#D22330',              
                                                "providence_administrative"     => '',
                                                "inspection_unit_id"            => NULL,      
                                                "country_id"                    => 1,      
                                                "role_id"                       => 10,
                                                "roles"                         => 'NULL',
                                                "enabled"                       => 1,
                                                "username"                      => $username,
                                                "username_canonical"            => $username.rand(1,100),
                                                "email_canonical"               => rand(1,100).$contactEmail,
                                                "password"                      => Hash::make($password),
                                                "empresa_id"                    => $busine->id 
                                            ]);



        $busine_data = $busine->load(['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'expedient']);



        $data["email"]                      = $contactEmail;
        $data["title"]                      = "EMPRESA REGISTRADA";
        $data["type"]                       = "busine_register";
        $data["description"]                = "Bienvenido al Consejo Nacional para Las Personas con Discapacidad CONAPDIS, efectuando seguimiento a nuestro Sistema de Registro Único de Personas con Discapacidad (SIST-RUPDIS), observamos que usted no ha culminado su registro, ";
        $data["usuario"]                    = $username;
        $data["password"]                   = $password;
        $data["body"]                       = "para obtener su constancia debe concluir el proceso
                                               de vinculación de Trabajadores con Discapacidad. Recuerde que este documento
                                               debe estar visualizado en su Cartelera Fiscal";
        $data["busine"]                     = $busine_data;
        $data["document_requeriments"]      = DocumentRequirement::where('is_active', 1)->get();


        //$pdf = \PDF::loadView('admin.mail.busine_register', $data);

        //Mail::to($data)->send(new EmailRegisterBusine($data));

        // Validar que el email sea válido antes de enviar
        $email = $data["email"] ?? '';
        
        // Validar que el email no esté vacío y que cumpla con RFC 2822 usando validación de Laravel
        $validator = \Validator::make(['email' => $email], [
            'email' => 'required|email:rfc,dns|max:255'
        ]);
        
        if ($validator->fails()) {
            \Log::warning('Intento de enviar correo con email inválido en BusineApiController::store', [
                'email' => $email,
                'errors' => $validator->errors()->all(),
                'busine_id' => $busine->id ?? null,
                'username' => $request->username ?? null
            ]);
            // No enviar el correo si el email es inválido, pero continuar con el proceso
            // El registro se guarda correctamente, solo se omite el envío de correo
        } else {
            try {
                // Preparar el nombre para el destinatario (usar nombre de la empresa o responsable)
                $recipientName = $busine->nombre ?? 
                                ($request->first_name . ' ' . $request->last_name) ?? 
                                $email;
                $loginUrl = rtrim(config('app.vue_frontend_url', 'http://localhost:8080'), '/') . '/login';
                
                Mail::send('emails.users.credentials', [
                    'name' => $recipientName,
                    'username' => $username,
                    'email' => $email,
                    'password' => $password,
                    'loginUrl' => $loginUrl,
                ], function ($message) use ($data, $email, $recipientName) {
                    $message->to($email, $recipientName)
                        ->subject($data["title"]);
                });
            } catch (\Symfony\Component\Mime\Exception\RfcComplianceException $e) {
                \Log::error('Error de validación RFC 2822 al enviar correo en BusineApiController::store', [
                    'email' => $email,
                    'error' => $e->getMessage(),
                    'busine_id' => $busine->id ?? null
                ]);
                // Continuar con el proceso aunque falle el envío de correo
            } catch (\Exception $e) {
                \Log::error('Error al enviar correo en BusineApiController::store', [
                    'email' => $email,
                    'error' => $e->getMessage(),
                    'busine_id' => $busine->id ?? null
                ]);
                // Continuar con el proceso aunque falle el envío de correo
            }
        }

         /* codigo para enviar la notificación a la empresa */
        /* $notificationbusine = CompanyNotification::create([
            'empresa_id' => $busine->id,
            'user_id_fiscal' => $user->id,
        ]);

  
        if (! $notificationbusine || ! isset($notificationbusine->id)) {
            $e = new \Exception('CompanyNotification not created');
            $logId = Helpers::logError($e, $request);
            return response()->json([
                'success' => false,
                'message' => 'No se pudo crear el registro de notificación. (' . $logId . ')'
            ], 500);
        }

        $data["document_requeriments"]  =  DocumentRequirement::where('is_active', 1)->get();
        $pdfnotif = Pdf::loadView('admin.mail.notificaciones_empresas', compact('data', 'notificationbusine'))->output();
       
        Mail::send('admin.mail.bodyemailnotification', compact('data'), function ($message) use ($data, $request, $pdfnotif) {
            $message->to($data['busine']->correo_electronico_representante_legal)->subject('Notificación');
            $message->attachData($pdfnotif, 'Notificación.pdf', ['mime' => 'application/pdf']);
        }); */
        

        return response()->json(['data' => $busine])
            ->setStatusCode(Response::HTTP_CREATED);
    }

    private function generarPassword()
    {
        $str = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz1234567890";
        $password = "";
        for ($i = 0; $i < 6; $i++) {
            $password .= substr($str, rand(0, 62), 1);
        }
        return $password;
    }

    public function show(Busine $busine)
    {
        // abort_if(Gate::denies('busine_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new BusineResource($busine->load(['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'expedient']));
    }



    public function update(Request $request, Busine $busine)
    {
      
        
        $busine->update([
            "organismo_inscrito_a"                      =>  $request->attached_body,
            "objeto_empresa"                            =>  $request->comercial_designation,
            "nombre"                                    =>  $request->company_name,
            "tipos_empresa_id"                          =>  $request->company_types_id,
            "actividades_economica_id"                  =>  $request->economic_activity_id,
            "sectores_empresa_id"                       =>  $request->economic_sectors_id,
            "correo_electronico"                        =>  $request->email_r,
            "correo_electronico_responsable_aplicacion" =>  $request->email_r,
            "correo_electronico_representante_legal"    =>  $request->email_rl,
            "numero_patronal_ivss"                      =>  $request->employer_number_ivss,
            "tipos_cedula_representante_legal_id"       =>  $request->type_identity_card,
            "nombres_responsable_aplicacion"            =>  $request->first_name,
            "nombres_representante_legal"               =>  $request->first_name_rl,
            "registro_mercantil_folio"                  =>  $request->folio,
            "cedula_representante_legal"                =>  $request->identity_card_rl,
            "apellidos_responsable_aplicacion"          =>  $request->last_name,
            "apellidos_representante_legal"             =>  $request->last_name_rl,
            "direccion"                                 =>  $request->location,
            "municipio_id"                              =>  $request->municipality_id,
            "registro_mercantil_ano"                    =>  $request->registro_mercantil_ano,
            "registro_mercantil_numero"                 =>  $request->number,
            "observaciones"                             =>  $request->observations,
            "parroquia_id"                              =>  $request->parishe_id,
            "pasillos"                                  =>  $request->pasillos,
            // "password"                                  =>  '$2y$10$1mqtnVFQ8eBTLskpu/BJNuW6dvdcohnoWRFu33ejKjV4ph7azA90y',//$request->password,
            "telefono1"                                 =>  $request->phone,
            "telefono2"                                 =>  $request->telefono2,
            "telefono3"                                 =>  $request->telefono3,
            "tipos_cedula_representante_legal_id"       =>  $request->type_identity_card,
            "telefono1_representante_legal"             =>  $request->telefono1_representante_legal,
            "telefono2_representante_legal"             =>  $request->telefono2_representante_legal,
            "telefono3_representante_legal"             =>  $request->telefono3_representante_legal,
            "cargo_representante_legal"                 =>  $request->cargo_representante_legal,
            "sector_id"                                 =>  $request->sector_id,
            "estado_id"                                 =>  $request->state_id,
            "registro_mercantil_tomo"                   =>  $request->tomo,
            "tipos_cedula_id"                           =>  $request->type_rif,
            "rif"                                       =>  $request->rif,
            "pagina_web"                                =>  $request->web,
            "created_by"                                =>  $request->first_name,
            "updated_by"                                =>  $request->first_name,
            "username"                                  =>  $this->usernameFromRif($request->rif),
            // "expedient_id"                              =>  $expedient->id, // No se actualiza expediente aquí
            // "status_id"                                 =>  1, // No se actualiza status aquí
            //campos nuevos (normalizados a 'Si'/'No')
            "hospital_center"                           =>  $this->siNo($request->input('hospital_center')),
            "human_help"                                =>  $this->siNo($request->input('human_help')),
            "maintenance_and_repair"                    =>  $this->siNo($request->input('maintenance_and_repair')),
            "ortesis_protesis"                          =>  $this->siNo($request->input('ortesis_protesis')),
            "ortesis_laboratories"                      =>  $this->siNo($request->input('ortesis_laboratories')),
            "has_workers_interpretes"                   =>  $this->siNo($request->input('has_workers_interpretes')),
            "have_certificate"                          =>  $this->siNo($request->input('have_certificate')),
            "is_educational_center"                     =>  $this->siNo($request->input('is_educational_center')),
            "has_delivered_homes"                       =>  $this->siNo($request->input('has_delivered_homes')),
            "is_notify"                                 =>  2,
        ]);

       
        //$savedocuments = $this->storeAllDocuments($request->documents, $busine);

        $busine_data = $busine->load(['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'expedient']);

        return response()->json(['data' => new BusineResource($busine_data)])
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Normaliza distintos valores (boolean, 'Si'/'No', '1'/'0', 'true'/'false', 'on'/'off') a 'Si' o 'No'.
     */
    private function siNo($value): string
    {
        if (is_bool($value)) {
            return $value ? 'Si' : 'No';
        }
        if ($value === null) {
            return 'No';
        }
        $s = strtolower(trim((string) $value));
        $truthy = ['si', 'sí', '1', 'true', 'on', 'yes'];
        $falsy  = ['no', '0', 'false', 'off', ''];
        if (in_array($s, $truthy, true)) {
            return 'Si';
        }
        if (in_array($s, $falsy, true)) {
            return 'No';
        }
        // Por defecto, tratar cualquier otro valor no reconocido como 'No'
        return 'No';
    }

    private function usernameFromRif($rif): ?string
    {
        $username = preg_replace('/[\s-]+/', '', (string) $rif);
        $username = strtoupper(trim((string) $username));

        return $username !== '' ? $username : null;
    }

    public function updateBusine(Request $request, Busine $busine)
    {
      
        $busine = Busine::findOrFail($request->id);
        
        $busine->organismo_inscrito_a       =  $request->inscritoa;
        $busine->objeto_empresa             =  $request->objeto;
        $busine->nombre                     =  $request->razonsocial;
        $busine->tipos_empresa_id           =  ($request->tipoempresa) ? $request->tipoempresa['id'] : null;
        $busine->actividades_economica_id   =  ($request->actividadEconomica) ? $request->actividadEconomica['id'] : null;
        $busine->sectores_empresa_id        =  ($request->sectorempresa) ? $request->sectorempresa['id'] : null;
        $busine->numero_patronal_ivss       =  $request->nropatronal;
        $busine->registro_mercantil_folio   =  $request->folio;
        $busine->registro_mercantil_ano     =  $request->ano;
        $busine->registro_mercantil_numero  =  $request->numero;
        $busine->observaciones              =  $request->observations;
        //$busine->parroquia_id               =  $request->parroquiadireccion;
       // $busine->sector_id                  =  $request->economic_sectors_id;
        $busine->registro_mercantil_tomo    =  $request->tomo;
        $busine->tipos_cedula_id            =  ($request->tiporif) ? $request->tiporif['id'] : null;
        $busine->rif                        =  $request->rif;
        $busine->username                   =  $this->usernameFromRif($request->rif);
        $busine->pagina_web                 =  $request->web;
        $busine->save();
            
        
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $busine->id,
                ]
            ]
        ]);
    }

    public function destroy(Busine $busine)
    {
        abort_if(Gate::denies('busine_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $busine->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    /* public function getBusineStatus()
    {
        $user_busine = auth()->user()->busine;
        $busineStatus = ($user_busine) ? $user_busine[0]->busineStatus()->latest()->first() : '';
                  
        return response()->json(['data' => $busineStatus])
            ->setStatusCode(Response::HTTP_CREATED);
    } */

    public function getExistRif($value)
    {
        $existrif = Busine::where('rif', $value)->get();
        
        return response()->json($existrif);
    }
    public function getExistEmail($value)
    {
        $existEmail = User::where('email', $value)->get();
        return response()->json($existEmail);
    }


    private function storeAllDocuments($data,$bussine)
    {
      
        $documents = [];
        $data = $this->normalizeDocumentsPayload($data);

        if (empty($data)) {
            return $documents;
        }

        foreach($data as $key => $document){

            if (!is_array($document) || empty($document['id'])) {
                throw new \Exception('Formato de documento inválido. Verifique los requisitos antes de enviar.');
            }
 
            $documentBussine = DocumentBussine::create(
                [
                    'bussine_id' => $bussine->id,
                    'document_requirement_id' => $document['id'],
                    'registration_date' => date("Y-m-d"),//$document['registration_date'],
                    'status'          => 'pending'
                ]);
            
            $this->base64ToImage($document, $documentBussine);
            $documentBussine['file'] = $documentBussine->file->getUrl();
            
            array_push($documents, $documentBussine);
            
            //$documentBussine->addMedia(storage_path('storage/upload_documents/' . basename($document->file)))->toMediaCollection('file');
        }

        $busine_data = $bussine;

        $inspection_unit = InspeccionUnit::where('state_id', $busine_data->estado_id)
                                        //->where('municipality_id', $busine_data->municipio_id)
                                        ->first();
        if(!$inspection_unit){
            $inspection_unit = InspeccionUnit::first();
        }

        $year_current = date("Y");
        $inspExiste = InspectionRequest::where('bussine_id', $bussine->id)->whereYear('created_at', $year_current)->first();
        if(!$inspExiste){
            $inspectionRequest = InspectionRequest::create([
                'payroll_number'      => ($busine_data->expedient) ? $busine_data->expedient->num_expedient : '',
                'file_number'         => ($busine_data->expedient) ? $busine_data->expedient->num_expedient : '',
                'date'                => now(),
                'inspection_unit_id'  => ($inspection_unit) ? $inspection_unit->id : null,
                'bussine_id'          => $busine_data->id,
                'expedient_id'        => ($busine_data->expedient) ? $busine_data->expedient->id : null,
                'state_id'            => ($busine_data) ? $busine_data->estado_id : '',
                'country_id'          => 1,
                'municipality_id'     => ($busine_data) ? $busine_data->municipio_id : '',
                'parishe_id'          => ($busine_data) ? $busine_data->parroquia_id : '',
            ]);
        }

        return $documents;
    }

    private function ensureRequiredDocumentsPresent(array $documents): void
    {
        $requiredRequirements = DocumentRequirement::query()
            ->where('is_active', 1)
            ->where('visibility_in', 1)
            ->where('is_required', 1)
            ->get(['id', 'title']);

        if ($requiredRequirements->isEmpty()) {
            return;
        }

        $documentsByRequirement = collect($documents)
            ->filter(function ($document) {
                return is_array($document) && !empty($document['id']) && !empty($document['file']);
            })
            ->keyBy(function ($document) {
                return (int) $document['id'];
            });

        $missingRequirements = $requiredRequirements->filter(function ($requirement) use ($documentsByRequirement) {
            return !$documentsByRequirement->has((int) $requirement->id);
        });

        if ($missingRequirements->isNotEmpty()) {
            $titles = $missingRequirements
                ->pluck('title')
                ->filter()
                ->values()
                ->all();

            $message = 'Debe adjuntar los documentos requeridos para completar el registro.';
            if (!empty($titles)) {
                $message .= ' Faltan: ' . implode(', ', $titles) . '.';
            }

            throw new \Exception($message);
        }
    }

    private function normalizeDocumentsPayload($data): array
    {
        if (is_string($data)) {
            $decoded = json_decode($data, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $data = $decoded;
            }
        }

        if ($data instanceof \Illuminate\Support\Collection) {
            $data = $data->toArray();
        }

        if (!is_array($data)) {
            return [];
        }

        return array_values(array_filter($data, function ($document) {
            return is_array($document) && !empty($document['id']) && !empty($document['file']);
        }));
    }
    public function base64ToImage($request, $documentBussine) 
    {
        if (!isset($request['file']) || empty($request['file'])) {
            throw new \Exception('No se recibió el archivo base64 en la clave "file".');
        }

        $folderPath = 'storage/upload_documents/';
        $image_parts = explode(";base64,", $request['file']);
        if (count($image_parts) < 2) {
            throw new \Exception('El archivo recibido no tiene un formato base64 válido.');
        }
        $array1 = explode(';', $request['file']);
        $array2 = explode('/', $array1[0]);
        $image_type = $array2[1];
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = uniqid() . '.' . $image_type;
        $file = $folderPath . $fileName;

        try {
            $documentBussine->addMediaFromBase64($request['file'])->usingFileName($fileName)->usingName($fileName)->toMediaCollection('file');
        } catch (FileIsTooBig $e) {
            $maxFileSizeBytes = (int) config('media-library.max_file_size', 0);
            $maxFileSizeMb = $maxFileSizeBytes > 0 ? round($maxFileSizeBytes / 1024 / 1024, 2) : 0;
            throw new \Exception('El archivo excede el tamaño máximo permitido de ' . $maxFileSizeMb . ' MB. Debe disminuir el peso del archivo e intentarlo nuevamente.');
        }

        return $fileName;
    }

    //GUARDO EL METODO COMO ESTABA ANTES DE MI AJUSTE EULEMIS
    /* public function base64ToImage($request, $documentBussine) 
    {
        $folderPath = 'storage/upload_documents/';
        
        $image_parts = explode(";base64,", $request['file']);

        $array1 = explode(';', $request['file']);
        $array2 = explode('/', $array1[0]);

        $image_type = $array2[1];
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = uniqid() . '.'.$image_type;
        $file = $folderPath . $fileName;

        
        $documentBussine->addMediaFromBase64($request['file'])->usingFileName($fileName)->usingName($fileName)->toMediaCollection('file');

        return $fileName;
    } */

    public function storeStep1(Request $request)
    {
       
        $expedientExit = Expedient::latest()->first();

        $expedient = Expedient::create(
            [
                'num_expedient' => ($expedientExit) ? $expedientExit->id + 1 : 1,
                //'busine_id'     => $busine->id,
                'state_id'      => $request->state_id,
            ]
        );
        
        $request['expedient_id'] = $expedient->id;
        
        $busine = Busine::create(
            [
                
                
                "organismo_inscrito_a"                      =>  $request->inscritoa,
                "objeto_empresa"                            =>  $request->objeto,
                "nombre"                                    =>  $request->razonsocial,
                "tipos_empresa_id"                          =>  ($request->tipoempresa) ? $request->tipoempresa['id'] : null,
                "actividades_economica_id"                  =>  ($request->actividadEconomica) ? $request->actividadEconomica['id'] : null,
                "sectores_empresa_id"                       =>  ($request->sectorempresa) ? $request->sectorempresa['id'] : null,
                "numero_patronal_ivss"                      =>  $request->nropatronal,
                "registro_mercantil_folio"                  =>  $request->folio,
                "registro_mercantil_ano"                    =>  $request->ano,
                "registro_mercantil_numero"                 =>  $request->numero,
                "observaciones"                             =>  $request->observations,
                //"parroquia_id"                              =>  $request->parroquiadireccion,
                //"sector_id"                                 =>  ($request->sectorempresa) ? $request->sectorempresa['id'] : null,
                "registro_mercantil_tomo"                   =>  $request->tomo,
                "tipos_cedula_id"                           =>  ($request->tiporif) ? $request->tiporif['id'] : null,
                "rif"                                       =>  $request->rif,
                "username"                                  =>  $this->usernameFromRif($request->rif),
                "pagina_web"                                =>  $request->web,
                //"created_by"                                =>  auth()->user()->id,
                "expedient_id"                              =>  $expedient->id,
                "status_id"                                 =>  1,
                "fecha_registro"                            =>  Carbon::now()


                
            ]
        );

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Creado',
                    'id' => $busine->id,
                ]
            ]
        ]);

        
    }

    public function storeStep2(Request $request)
    {
        $busine = Busine::findOrfail($request->id);

        $rifUsername = $this->usernameFromRif($busine->rif);
    
        $empresa = $busine->update(
            [
                "nombres_responsable_aplicacion"              =>  $request->nombresresponsable,
                "apellidos_responsable_aplicacion"            =>  $request->apellidosresponsable,
                "correo_electronico_responsable_aplicacion"   =>  $request->emailresponsable,
                "username"                                    =>  $rifUsername,
            ]
        );

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $busine->id,
                ]
            ]
        ]);

        
    }

    public function storeStep3(Request $request)
    {
        $busine = Busine::findOrfail($request->id);

        $empresa = $busine->update(
            [
                "direccion"     =>  $request->direccion,
                "telefono1"     =>  $request->telefonolocal1,
                "telefono2"     =>  $request->telefonolocal2,
                "telefono3"     =>  $request->telefonolocal3,
                "estado_id"     => ( $request->estadodireccion) ?  $request->estadodireccion['id'] : null,
                "municipio_id"  =>  ($request->municipiodireccion) ? $request->municipiodireccion['id'] : null,
                "parroquia_id"  =>  ($request->parroquiadireccion) ? $request->parroquiadireccion['id'] : null,
                "sector_id"     =>  ($request->sectordireccion) ? $request->sectordireccion['id'] : null,
            ]
        );

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $busine->id,
                ]
            ]
        ]);
    }

    public function storeStep4(Request $request)
    {
        $busine = Busine::findOrfail($request->id);
    
        $empresa = $busine->update(
            [
                "nombres_representante_legal"               =>  $request->nombresrepresentante,
                "apellidos_representante_legal"             =>  $request->apellidosrepresentantes,
                "cargo_representante_legal"                 =>  ($request->cargo) ? $request->cargo['id'] : null,
                "cedula_representante_legal"                =>  $request->cedularepresentante,
                "correo_electronico_representante_legal"    =>  $request->emailrepresentante,
                "fax_representante_legal"                   =>  $request->fax,
                //"telefono1_representante_legal"             =>  $request->telefonolocal,
                "telefono1_representante_legal"             =>  $request->telefonolocal1representante,
                "telefono2_representante_legal"             =>  $request->telefonolocal2representante,
                "telefono3_representante_legal"             =>  $request->telefonolocal3representante,
                "tipos_cedula_representante_legal_id"       =>  ($request->tipocedula) ? $request->tipocedula['id'] : null
            ]
        );

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $busine->id,
                ]
            ]
        ]); 
    }

    public function storeStep5(Request $request)
    {
        $busine = Busine::findOrfail($request->id);
    
        $empresa = $busine->update(
            [
                "accesibilidad"                     =>  $request->accesibilidad,
                "acceso_directo"                    =>  $request->accesodirecto,
                "ascensores"                        =>  $request->ascensores,
                "banos_acondicionados"              =>  $request->banosacondicionados,
                "buena_iluminacion"                 =>  $request->buenailuminacion,
                "escaleras"                         =>  $request->escaleras,
                "puestos_de_estacionamiento"        =>  $request->estacionanimientos,
                "herramientas_tecnologicas"         =>  $request->herramienta,
                "pasamanos"                         =>  $request->pasamanos,
                "pasillos"                          =>  $request->pasillos,
                "puertas_adaptadas"                 =>  $request->puertasadaptadas,
                "rampas"                            =>  $request->rampas,
                "senalizacion"                      =>  $request->senalizacion,
                "senalizaciones_luminosas"          =>  $request->senalizacionesluminosas,
                "transporte_empresa"                =>  $request->transporteempresa,
                "transporte_publico"                =>  $request->transportepublico,
                "viabilidad"                        =>  $request->vialidad,
            ]
        );

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $busine->id,
                ]
            ]
        ]);
    }

    public function storeStep6(Request $request)
    {
        $busine = Busine::findOrfail($request->id);

        $empresa = $busine->update([
            "hospital_center"                => $request->hospital_center,
            "maintenance_and_repair"         => $request->maintenance_and_repair,
            "maintenance_and_repair_devices" => $request->maintenance_and_repair_devices,
            "ortesis_protesis"               => $request->ortesis_protesis,
            "ortesis_laboratories"           => $request->ortesis_laboratories,
            "has_workers_interpretes"        => $request->has_workers_interpretes,
            "have_certificate"               => $request->have_certificate,
            "is_educational_center"          => $request->is_educational_center,
            "has_delivered_homes"            => $request->has_delivered_homes,
        ]);

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $busine->id,
                ]
            ]
        ]);
    }

    public function getStates(Request $request)
    {
        return $request->all();
        $estados = State::where('pais_id', $request->id)->get();

        $estados->transform(function ($state) {
                return [
                    'id'            => $state->id,
                    'Pais'          => ($state->country) ? $state->country->nombre : '',
                    'codigoPais'    => $state->pais_id,
                    'valor'         => $state->nombre,
                ];
        });

        return response()->json($estados);
    }


    public function municipalitiesForState(Request $request)
    {
        //abort_if(Gate::denies('municipality_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $municipalities = Municipality::where('estado_id', $request->state_id)
                                    ->orderBy('nombre', 'asc')->get();
        //return $municipalities;

        return MunicipalityResource::collection($municipalities);
    }

    public function parishesForMunicipality(Request $request)
    {
        $parishes = Parish::where('municipio_id', $request->municipality_id)->orderBy('nombre', 'asc')->get();
        

        return ParishResource::collection($parishes);
    }

    public function sectorsForParishe(Request $request)
    {
        $sectors = DB::table('sectores as s')
                    ->where('s.parroquia_id',$request->parishe_id)
                    ->select('s.id','s.nombre as name')
                    ->get(); 
        return response()->json($sectors);
    }

    public function eliminarEmpresa($id)
    {
        $busine = Busine::where('id', $id)->whereNull('deleted_at')->first();

        if (!$busine) {
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'Empresa no encontrada o ya eliminada',
                        'id' => $id,
                    ]
                ]
            ], 404);
        }

        $busine->status_id = 3;
        $busine->deleted_at = now();
        $busine->save();

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Eliminado',
                    'id' => $busine->id,
                ]
            ]
        ]);
    }

    public function activarEmpresa(Request $request)
    {
        $busine = Busine::findOrFail($request->id);
        if ((int) $busine->status_id === 1) {
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-info',
                    'mensaje' => [
                        'msg' => 'La empresa ya esta activa.',
                        'id' => $busine->id,
                    ]
                ]
            ]);
        }

        $busine->status_id = 1;
        $busine->fecha_activacion = now();
        $busine->save();

        $defaultPassword = $this->generarPassword();
        $hashedPassword = Hash::make($defaultPassword);
        $empresaUser = DB::table('fos_user')->where('empresa_id', $busine->id)->first();

        if (!$empresaUser) {
            $username = $this->usernameFromRif($busine->rif);
            if (!$username) {
                return response()->json([
                    [
                        'mensajeTipo' => 'alert alert-danger',
                        'mensaje' => [
                            'msg' => 'No se puede activar la empresa porque no tiene RIF válido para crear el usuario.',
                            'id' => $busine->id,
                        ]
                    ]
                ], 422);
            }
            $email = $busine->correo_electronico_responsable_aplicacion ?: $busine->correo_electronico;
            $usernameCanonical = mb_strtolower(trim((string) $username));
            $emailCanonical = mb_strtolower(trim((string) $email));

            $empresaRoleId = 10;
            $empresaRoles = serialize(['user_empresa']);

            $userId = DB::table('fos_user')->insertGetId([
                'first_name' => $busine->nombres_responsable_aplicacion ?: $busine->nombres_representante_legal,
                'last_name' => $busine->apellidos_responsable_aplicacion ?: $busine->apellidos_representante_legal,
                'email' => $email,
                'cedula' => $busine->cedula_representante_legal,
                'position_id' => $busine->cargo_representante_legal,
                'id_estado' => $busine->estado_id,
                'municipality_id' => $busine->municipio_id,
                'parishe_id' => $busine->parroquia_id,
                'colour' => '#D22330',
                'providence_administrative' => '',
                'inspection_unit_id' => null,
                'country_id' => 1,
                'role_id' => $empresaRoleId,
                'roles' => $empresaRoles,
                'enabled' => 1,
                'username' => $username,
                'username_canonical' => $usernameCanonical,
                'email_canonical' => $emailCanonical,
                'password' => $hashedPassword,
                'empresa_id' => $busine->id,
                'deleted_at' => null,
            ]);

            $empresaUser = DB::table('fos_user')->where('id', $userId)->first();
        } else {
            $empresaRoleId = 10;
            $empresaRoles = serialize(['user_empresa']);
            DB::table('fos_user')
                ->where('id', $empresaUser->id)
                ->update([
                    'username' => $this->usernameFromRif($busine->rif) ?: $empresaUser->username,
                    'username_canonical' => mb_strtolower(trim((string) ($this->usernameFromRif($busine->rif) ?: $empresaUser->username))),
                    'password' => $hashedPassword,
                    'enabled' => 1,
                    'role_id' => $empresaRoleId,
                    'roles' => $empresaUser->roles ?? $empresaRoles,
                    'deleted_at' => null,
                ]);

            $empresaUser = DB::table('fos_user')->where('id', $empresaUser->id)->first();
        }

        $busine_data = $busine->load(['user_type', 'company_types', 'economic_activity', 'economic_sectors', 'state', 'country', 'municipality', 'parishe', 'expedient']);

        $data = [];
        $data["email"]                      = $busine->correo_electronico_responsable_aplicacion ?: ($empresaUser->email ?? null);
        $data["title"]                      = "EMPRESA ACTIVADA";
        $data["type"]                       = "busine_activated";
        $data["description"]                = "Su empresa ha sido activada. Use las credenciales indicadas para ingresar al sistema.";
        $data["usuario"]                    = $empresaUser->username ?? ($busine->username ?? null);
        $data["password"]                   = $defaultPassword;
        $data["body"]                       = "Por seguridad, debe cambiar su clave al ingresar.";
        $data["busine"]                     = $busine_data;
        $data["document_requeriments"]      = DocumentRequirement::where('is_active', 1)->get();

        $email = $data["email"] ?? '';
        $emailRule = app()->environment('local')
            ? 'required|email|max:255'
            : 'required|email:rfc,dns|max:255';

        $validator = \Validator::make(['email' => $email], [
            'email' => $emailRule
        ]);

        if ($validator->fails()) {
            \Log::warning('Intento de enviar correo con email invalido en BusineApiController::activarEmpresa', [
                'email' => $email,
                'errors' => $validator->errors()->all(),
                'busine_id' => $busine->id ?? null,
                'username' => $busine->username ?? null
            ]);
        } else {
            try {
                $recipientName = $busine->nombre ?? $email;
                $loginUrl = rtrim(config('app.vue_frontend_url', 'http://localhost:8080'), '/') . '/login';
                Mail::send('emails.users.credentials', [
                    'name' => $recipientName,
                    'email' => $email,
                    'password' => $defaultPassword,
                    'loginUrl' => $loginUrl,
                ], function ($message) use ($data, $email, $recipientName) {
                    $message->to($email, $recipientName)
                        ->subject($data["title"]);
                });
            } catch (\Symfony\Component\Mime\Exception\RfcComplianceException $e) {
                \Log::error('Error de validacion RFC 2822 al enviar correo en BusineApiController::activarEmpresa', [
                    'email' => $email,
                    'error' => $e->getMessage(),
                    'busine_id' => $busine->id ?? null
                ]);
            } catch (\Exception $e) {
                \Log::error('Error al enviar correo en BusineApiController::activarEmpresa', [
                    'email' => $email,
                    'error' => $e->getMessage(),
                    'busine_id' => $busine->id ?? null
                ]);
            }
        }
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Empresa Activada',
                    'id' => $busine->id,
                ]
            ]
        ]);
    }

    public function desactivarEmpresa(Request $request)
    {
        $busine = Busine::findOrFail($request->id);
        $busine->status_id = 0;
        $busine->save();
  
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Empresa Desactivada',
                    'id' => $busine->id,
                ]
            ]
        ]);
    }

    public function ceseEmpresa(Request $request)
    {
        // Permitir id en distintas formas: {id: 1}, {0: 1}, [1]
        $id = $request->input('id');
        if (!$id) {
            // Si viene como índice numérico 0
            $id = $request->input(0);
        }
        if (!$id) {
            // Tomar el primer valor del payload si solo viene un valor
            $payload = $request->all();
            if (is_array($payload) && count($payload) >= 1) {
                $id = array_values($payload)[0];
            }
        }

        if (!$id) {
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'ID de empresa no proporcionado',
                    ]
                ]
            ], 422);
        }

        $busine = Busine::find($id);
        if (!$busine) {
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'Empresa no encontrada',
                        'id' => $id,
                    ]
                ]
            ], 404);
        }

        $busine->cesante = 'SI';
        $busine->fecha_cese = now();
        $busine->save();

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $busine->id,
                ]
            ]
        ]);
    }

    public function search(Request $request)
    {
       $search = $request->search;

        /* $users = Busine::where('username', 'like', '%' . $search . '%')
                     ->orWhere('email', 'like', '%' . $search . '%')
                     ->orWhere('first_name', 'like', '%' . $search . '%')
                     ->orWhere('last_name', 'like', '%' . $search . '%')
                     ->paginate(15); */
        
        $sql="SELECT DISTINCT 	p.id as Id,
                        p.rif as Rif,
                        p.nombre as Nombre,
                        a.id  as codTipoRif,
                        a.nombre as descTipoRif, 
                        p.nombres_responsable_aplicacion as responsableAplicacion, 
                        p.apellidos_responsable_aplicacion as ApellidoResposanble, 
                        p.correo_electronico_responsable_aplicacion as EmailResponsable, 
                        p.registro_mercantil_tomo AS registroMercantilTomo,
                        p.registro_mercantil_numero as registroMercantilNumero,
                        p.registro_mercantil_folio AS registroMercantilFolio,
                        p.registro_mercantil_ano AS registroMercantilAno,
                        p.organismo_inscrito_a as organismoInscritoA,
                        p.pagina_web as paginaWeb ,
                        b.id as codSectorEmpresa, 
                        b.nombre as descripSectorEmpresa,
                        p.numero_patronal_ivss as numeroPatronalIvss,
                        p.objeto_empresa as objetoEmpresa,
                        c.id as codTipoEmpresa, 
                        c.nombre as descripTipoEmpresa,
                        d.id as codActividadEconomica, 
                        d.nombre as descripcionActividadEconomica,
                        p.telefono1,
                        p.telefono2,
                        p.telefono3,
                        p.fax,
                        p.correo_electronico as correoElectronico,
                        j.id as EstadoDireccion,
                        l.id as MunicipioDireccion,
                        k.id as SectorDireccion,
                        m.id as ParroquiaDireccion,
                        p.direccion,
                        s.id as CodigoTipoCedulaRepresentante,
                        s.nombre as DescripcionTipoCedulaRepresentante,
                        p.cedula_representante_legal as cedulaRepresentanteLegal,
                        p.nombres_representante_legal as nombresRepresentanteLegal,
                        p.apellidos_representante_legal as apellidosRepresentanteLegal,
                  p.correo_electronico_representante_legal as correoElectronicoRepresentanteLegal,
                    p.telefono1_representante_legal as telefono1RepresentanteLegal,
                        p.telefono2_representante_legal as telefono2RepresentanteLegal,
                  p.telefono3_representante_legal as telefono3RepresentanteLegal,
                        p.fax_representante_legal as faxRepresentanteLegal,
                        r.id as CodigoCargoRepresentante, 
                        r.nombre as DescripcionCargoRepresentante,
                        p.rampas,
                        p.accesibilidad,
                        p.acceso_directo as accesoDirecto,
                        p.transporte_publico as transportePublico,
                        p.transporte_empresa as transporteEmpresa,
                        p.viabilidad,
                        p.banos_acondicionados as banosAcondicionados,
                        p.escaleras,
                        p.pasamanos,
                        p.pasillos,
                        p.ascensores,
                        p.puertas_adaptadas as puertasAdaptadas,
                        p.buena_iluminacion as buenaIluminacion,
                        p.senalizaciones_luminosas assenalizacionesLuminosas,
                        p.puestos_de_estacionamiento as puestosDeEstacionamiento,
                        p.senalizacion,
                        p.herramientas_tecnologicas as herramientasTecnologicas,
                        p.observaciones,
                        p.username, 
                        CASE p.status_id WHEN 1 THEN 'Activa' WHEN 0 THEN 'Inactiva' ELSE 'Eliminada' END as Estatus,
                        j.nombre as nomEstado, 
                        l.nombre as nomMunicipio, 
                        m.nombre as nomParroquia 
        FROM empresas p
            LEFT JOIN tipos_rif a ON p.tipos_cedula_id = a.id
            LEFT JOIN tipos_sector_empresa b ON p.sectores_empresa_id = b.id 
            LEFT JOIN tipos_empresas c ON p.tipos_empresa_id = c.id
            LEFT JOIN actividades_economicas d ON p.actividades_economica_id = d.id
            LEFT JOIN estados j ON p.estado_id = j.id
            LEFT JOIN municipios l ON p.municipio_id = l.id
            LEFT JOIN parroquias m ON p.parroquia_id = m.id
            LEFT JOIN sectores k  ON p.sector_id = k.id
            LEFT JOIN tipos_cedulas s ON p.tipos_cedula_representante_legal_id = s.id
            LEFT JOIN cargos r ON p.cargo_representante_legal = r.id
        where (p.nombre like '%".$search."%'"
             . " or  p.rif like '%".$search."%'"
             . " or  p.id like '%".$search."%'"
             . " or  p.nombres_responsable_aplicacion like '%".$search."%') and p.status_id !=3
            ";

    
        $empresa = DB::select($sql);

        return response()->json($empresa);
        
    }

    public function declaracionesBusines($id = null)
    {
        $sql="SELECT  
                p.id, 
                a.cedula as Cedula,
                a.nombres as Nombres,
                a.apellidos as Apellidos,
                p.trabaja_actualmente as trabajaActualmente,
                DATE_FORMAT(p.trabaja_desde,'%d/%m/%Y')  as Ingreso,
                DATE_FORMAT(p.trabajo_hasta,'%d/%m/%Y') as Egreso
            FROM personas_discapacidades_empresas p 
            INNER JOIN empresas as b ON p.empresa_id = b.id  
            INNER JOIN personas_discapacidades as a ON  p.personas_discapacidad_id = a.id
            where b.id = ? ";
        
        $empresa = DB::select($sql);

        return response()->json($empresa);
    }

    public function unlinked(Request $request)
    {
        $unlinked = PersonasDiscapacidadesEmpresa::find($request->id);

        DB::table('personas_discapacidades_empresas')
            ->where('id', '=', $request->id)
            ->update([
                'trabajo_hasta' => $request->fechaegreso,
                'motivo'        => $request->motivo,
                'trabaja_actualmente'       => 'No'
            ]);

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Persona Desvinculada',
                    'id' => $unlinked,
                ]
            ]
        ]);
    }

    /* public function getEmpresasByUserName($username)
    {
         $sql=" SELECT DISTINCT p.id as Id,p.rif as Rif,p.nombre as Nombre,p.nombresResponsableAplicacion as responsableAplicacion, CASE p.statusId WHEN 1 THEN 'Activa' WHEN 0 THEN 'Inactiva' ELSE 'Eliminada' END as Estatus FROM empresas p where  p.username = ? ";
        
        $empresas = DB::select($sql, [$username]);


        return response()->json($empresas);
    } */

        /**
     * Listar estudiantes con discapacidad
     */
    public function indexStudents()
    {
        $students = \App\Models\StudentPcd::all();
        return response()->json(['data' => $students], 200);
    }

        /**
     * Guarda un estudiante con discapacidad
     */
    public function storeStudent(Request $request)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'address' => 'required|string',
            'dea_code' => 'required|string|max:255',
            'linked' => 'required|boolean',
            'student_card_number' => 'nullable|string|max:255',
            'student_ci' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'tipo_discapacidad_general_id' => 'required|integer|exists:tipos_discapacidad_general,id',
            'academic_level' => 'required|string',
            'academic_sublevel' => 'nullable|string',
            'estado_id' => 'nullable|integer',
            'municipio_id' => 'nullable|integer',
            'parroquia_id' => 'nullable|integer',
            'observation' => 'nullable|string',
            'busine_id' => 'nullable|integer|exists:empresas,id',
        ]);

        $student = \App\Models\StudentPcd::create($validated);

        return response()->json([
            'message' => 'Estudiante registrado exitosamente.',
            'student' => $student
        ], 201);
    }

        /**
     * Mostrar un estudiante por ID
     */
    public function showStudent($id)
    {
        $student = \App\Models\StudentPcd::find($id);
        if (!$student) {
            return response()->json(['message' => 'Estudiante no encontrado'], 404);
        }
        return response()->json(['data' => $student], 200);
    }

        /**
     * Actualizar un estudiante con discapacidad
     */
    public function updateStudent(Request $request, $id)
    {
        $validated = $request->validate([
            'school_name' => 'required|string|max:255',
            'address' => 'required|string',
            'dea_code' => 'required|string|max:255',
            'linked' => 'required|boolean',
            'student_card_number' => 'nullable|string|max:255',
            'student_ci' => 'nullable|string|max:255',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'tipo_discapacidad_general_id' => 'required|integer|exists:tipos_discapacidad_general,id',
            'academic_level' => 'required|string',
            'academic_sublevel' => 'nullable|string',
            'estado_id' => 'nullable|integer',
            'municipio_id' => 'nullable|integer',
            'parroquia_id' => 'nullable|integer',
            'observation' => 'nullable|string',
            'busine_id' => 'nullable|integer|exists:empresas,id',
        ]);

        $student = \App\Models\StudentPcd::find($id);
        if (!$student) {
            return response()->json(['message' => 'Estudiante no encontrado'], 404);
        }

        $student->update($validated);

        return response()->json([
            'message' => 'Estudiante actualizado exitosamente.',
            'student' => $student
        ], 201);
    }
    public function destroyStudent($id)
    {
        $student = \App\Models\StudentPcd::find($id);
        if (!$student) {
            return response()->json(['message' => 'Estudiante no encontrado'], 404);
        }

        $student->delete();

        return response()->json(['message' => 'Estudiante eliminado exitosamente.'], 200);  
    }
    //MÉTODOS PARA GUARDAR NIÑOS NACIDOS CON DISCAPACIDAD

    public function indexChildren()
    {
        $children = \App\Models\ChildrenBornWithDisabilities::all();
        return response()->json(['data' => $children], 200);
    }
    public function storeChild(Request $request)
    {
        $validated = $request->validate([
            'health_center_name' => 'required|string|max:255',
            'estado_id' => 'required|integer|exists:estados,id',
            'municipio_id' => 'required|integer|exists:municipios,id',
            'parroquia_id' => 'required|integer|exists:parroquias,id',
            'health_center_address' => 'required|string',
            'health_center_phone' => 'nullable|string|max:255',
            'health_center_director' => 'nullable|string|max:255',
            'tipo_cedula_id' => 'required|integer|exists:tipos_cedulas,id',
            'health_center_identity_number' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'mother_identity_type' => 'nullable|string|max:255',
            'mother_tipo_cedula_id' => 'required|integer|exists:tipos_cedulas,id',
            'mother_has_disability' => 'required|boolean',
            'tipo_discapacidad_general_id' => 'nullable|integer|exists:tipos_discapacidad_general,id',
            'child_name' => 'required|string|max:255',
            'child_birth_date' => 'required|date',
            'sexo_id' => 'required|integer|exists:sexos,id',
            'child_tipo_discapacidad_general_id' => 'required|integer|exists:tipos_discapacidad_general,id',
        ]);

        $child = \App\Models\ChildrenBornWithDisabilities::create($validated);

        return response()->json([
            'message' => 'Niño nacido con discapacidad registrado exitosamente.',
            'child' => $child
        ], 201);
    }
    public function showChild($id)
    {
        $child = \App\Models\ChildrenBornWithDisabilities::find($id);
        if (!$child) {
            return response()->json(['message' => 'Niño no encontrado'], 404);
        }
        return response()->json(['data' => $child], 200);
    }
    public function updateChild(Request $request, $id)
    {
        $validated = $request->validate([
            'health_center_name' => 'required|string|max:255',
            'estado_id' => 'required|integer|exists:estados,id',
            'municipio_id' => 'required|integer|exists:municipios,id',
            'parroquia_id' => 'required|integer|exists:parroquias,id',
            'health_center_address' => 'required|string',
            'health_center_phone' => 'nullable|string|max:255',
            'health_center_director' => 'nullable|string|max:255',
            'tipo_cedula_id' => 'required|integer|exists:tipos_cedulas,id',
            'health_center_identity_number' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'mother_identity_type' => 'nullable|string|max:255',
            'mother_tipo_cedula_id' => 'required|integer|exists:tipos_cedulas,id',
            'mother_has_disability' => 'required|boolean',
            'tipo_discapacidad_general_id' => 'nullable|integer|exists:tipos_discapacidad_general,id',
            'child_name' => 'required|string|max:255',
            'child_birth_date' => 'required|date',
            'sexo_id' => 'required|integer|exists:sexos,id',
            'child_tipo_discapacidad_general_id' => 'required|integer|exists:tipos_discapacidad_general,id',
        ]);

        $child = \App\Models\ChildrenBornWithDisabilities::find($id);
        if (!$child) {
            return response()->json(['message' => 'Niño no encontrado'], 404);
        }

        $child->update($validated);

        return response()->json([
            'message' => 'Niño actualizado exitosamente.',
            'child' => $child
        ], 201);
    }
    public function destroyChild($id)
    {
        $child = \App\Models\ChildrenBornWithDisabilities::find($id);
        if (!$child) {
            return response()->json(['message' => 'Niño no encontrado'], 404);
        }

        $child->delete();

        return response()->json(['message' => 'Niño eliminado exitosamente.'], 200);
    }

    // MÉTODOS PARA ORTESIS Y PROTESIS
    public function indexOrtesisProtesis()
    {
        $ortesisProtesis = \App\Models\OrtesisProtesis::with(['protesis', 'ortesis'])->get();
        return response()->json(['data' => $ortesisProtesis], 200);
    }

    public function storeOrtesisProtesis(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tipo' => 'required|in:fabricante,distribuidor,proveedor',
            'tipo_protesis_id' => 'nullable|integer|exists:protesis,id',
            'tipo_ortesis_id' => 'nullable|integer|exists:ortesis,id',
            'otros' => 'nullable|string|max:255',
            'busine_id' => 'nullable|integer|exists:empresas,id',
        ]);

        $ortesisProtesis = \App\Models\OrtesisProtesis::create($validated);

        return response()->json([
            'message' => 'Registro de Ortesis/Prótesis creado exitosamente.',
            'data' => $ortesisProtesis
        ], 201);
    }

    public function showOrtesisProtesis($id)
    {
        $ortesisProtesis = \App\Models\OrtesisProtesis::find($id);
        if (!$ortesisProtesis) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }
        return response()->json(['data' => $ortesisProtesis], 200);
    }

    public function updateOrtesisProtesis(Request $request, $id)
    {
         $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'tipo' => 'required|in:fabricante,distribuidor,proveedor',
            'tipo_protesis_id' => 'nullable|integer|exists:protesis,id',
            'tipo_ortesis_id' => 'nullable|integer|exists:ortesis,id',
            'otros' => 'nullable|string|max:255',
            'busine_id' => 'nullable|integer|exists:empresas,id',
        ]);

        $ortesisProtesis = \App\Models\OrtesisProtesis::find($id);
        if (!$ortesisProtesis) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $ortesisProtesis->update($validated);

        return response()->json([
            'message' => 'Ortesis o prótesis actualizada exitosamente.',
            'ortesis_protesis' => $ortesisProtesis
        ], 200);
    }

    public function destroyOrtesisProtesis($id)
    {
        $ortesisProtesis = \App\Models\OrtesisProtesis::find($id);
        if (!$ortesisProtesis) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $ortesisProtesis->delete();

        return response()->json(['message' => 'Ortesis o prótesis eliminada exitosamente.'], 200);
    }

    //MÉTODOS PARA ÓRTESIS LABORATORIO
    public function indexOrtesisLaboratories()
    {
        $ortesisLaboratories = \App\Models\OrtesisLaboratory::with(['protesis'])->get();
        return response()->json(['data' => $ortesisLaboratories], 200);
    }
    public function storeOrtesisLaboratory(Request $request)
    {
        $validated = $request->validate([
            'laboratory_name' => 'required|string|max:255',
            'laboratory_address' => 'required|string',
            'estado_id' => 'required|integer|exists:estados,id',
            'municipio_id' => 'required|integer|exists:municipios,id',
            'parroquia_id' => 'required|integer|exists:parroquias,id',
            'laboratory_phone' => 'nullable|string|max:255',
            'tipo_protesis_id' => 'required|integer|exists:protesis,id',
            'beneficiary_identity_number' => 'nullable|string|max:255',
            'busine_id' => 'nullable|integer|exists:empresas,id',
        ]);

        $ortesisLaboratory = \App\Models\OrtesisLaboratory::create($validated);

        return response()->json([
            'message' => 'Registro de Ortesis Laboratorio creado exitosamente.',
            'data' => $ortesisLaboratory
        ], 201);
    }
    public function showOrtesisLaboratory($id)
    {
        $ortesisLaboratory = \App\Models\OrtesisLaboratory::find($id);
        if (!$ortesisLaboratory) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }
        return response()->json(['data' => $ortesisLaboratory], 200);
    }
    public function updateOrtesisLaboratory(Request $request, $id)
    {
        $validated = $request->validate([
            'laboratory_name' => 'required|string|max:255',
            'laboratory_address' => 'required|string',
            'estado_id' => 'required|integer|exists:estados,id',
            'municipio_id' => 'required|integer|exists:municipios,id',
            'parroquia_id' => 'required|integer|exists:parroquias,id',
            'laboratory_phone' => 'nullable|string|max:255',
            'tipo_protesis_id' => 'required|integer|exists:protesis,id',
            'beneficiary_identity_number' => 'nullable|string|max:255',
            'busine_id' => 'nullable|integer|exists:empresas,id',
        ]);

        $ortesisLaboratory = \App\Models\OrtesisLaboratory::find($id);
        if (!$ortesisLaboratory) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $ortesisLaboratory->update($validated);

        return response()->json([
            'message' => 'Ortesis Laboratorio actualizado exitosamente.',
            'ortesis_laboratory' => $ortesisLaboratory
        ], 200);
    }
    public function destroyOrtesisLaboratory($id)
    {
        $ortesisLaboratory = \App\Models\OrtesisLaboratory::find($id);
        if (!$ortesisLaboratory) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $ortesisLaboratory->delete();

        return response()->json(['message' => 'Ortesis Laboratorio eliminado exitosamente.'], 200);
    }

    // MÉTODOS PARA MANTENIMIENTO Y REPARACIÓN DE AYUDAS TÉCNICAS
    public function indexWorkshopsTechnicalHelp()
    {
        $workshops = \App\Models\WorshopRepairTechnicalHelp::with(['estado', 'municipio', 'parroquia', 'technicalDevice'])->get();
        return response()->json(['data' => $workshops], 200);
    }
    public function storeWorkshopsTechnicalHelp(Request $request)
    {
        $validated = $request->validate([
            'workshop_name' => 'required|string|max:255',
            'workshop_address' => 'required|string',
            'estado_id' => 'required|integer|exists:estados,id',
            'municipio_id' => 'required|integer|exists:municipios,id',
            'parroquia_id' => 'required|integer|exists:parroquias,id',
            'workshop_phone' => 'nullable|string|max:255',
            'technical_device_id' => 'nullable|integer|max:10',
            'busine_id' => 'nullable|integer|exists:empresas,id',
        ]);

        $workshop = \App\Models\WorshopRepairTechnicalHelp::create($validated);

        return response()->json([
            'message' => 'Taller de Mantenimiento y Reparación de Ayudas Técnicas creado exitosamente.',
            'data' => $workshop
        ], 201);
    }
    public function showWorkshopsTechnicalHelp($id)
    {
        $workshop = \App\Models\WorshopRepairTechnicalHelp::find($id);
        if (!$workshop) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }
        return response()->json(['data' => $workshop], 200);
    }
    public function updateWorkshopsTechnicalHelp(Request $request, $id)
    {
  

        $workshop = \App\Models\WorshopRepairTechnicalHelp::find($id);
        if (!$workshop) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $workshop->update($request->all());

        return response()->json([
            'message' => 'Taller de Mantenimiento y Reparación de Ayudas Técnicas actualizado exitosamente.',
            'workshop' => $workshop
        ], 200);
    }
    public function destroyWorkshopsTechnicalHelp($id)
    {
        $workshop = \App\Models\WorshopRepairTechnicalHelp::find($id);
        if (!$workshop) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $workshop->delete();

        return response()->json(['message' => 'Taller de Mantenimiento y Reparación de Ayudas Técnicas eliminado exitosamente.'], 200);
    }

    //MÉTODOS PARA LSV INTERPRETER
    public function indexLsvInterpreter()
    {
        $interpreters = \App\Models\LsvInterpreter::all();
        return response()->json(['data' => $interpreters], 200);
    }
    public function storeLsvInterpreter(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'identity_card' => 'required|string|max:255',
            'interpreter_type' => 'required|string|max:255',
            'has_disability' => 'required|boolean',
            'tipo_discapacidad_general_id' => 'nullable|integer|max:10|exists:tipos_discapacidad_general,id',
            'accrediting_institute' => 'nullable|string|max:255',
            'busine_id' => 'nullable|integer|exists:empresas,id',
        ]);

        $interpreter = \App\Models\LsvInterpreter::create($validated);

        return response()->json([
            'message' => 'Intérprete LSV registrado exitosamente.',
            'data' => $interpreter
        ], 201);
    }
    public function showLsvInterpreter($id)
    {
        $interpreter = \App\Models\LsvInterpreter::find($id);
        if (!$interpreter) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }
        return response()->json(['data' => $interpreter], 200);
    }
    public function updateLsvInterpreter(Request $request, $id)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'identity_card' => 'required|string|max:255',
            'interpreter_type' => 'required|string|max:255',
            'has_disability' => 'required|boolean',
            'tipo_discapacidad_general_id' => 'nullable|integer|max:10|exists:tipos_discapacidad_general,id',
            'accrediting_institute' => 'nullable|string|max:255',
            'busine_id' => 'nullable|integer|exists:empresas,id',
        ]);

        $interpreter = \App\Models\LsvInterpreter::find($id);
        if (!$interpreter) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $interpreter->update($validated);

        return response()->json([
            'message' => 'Intérprete LSV actualizado exitosamente.',
            'data' => $interpreter
        ], 200);
    }
    public function destroyLsvInterpreter($id)
    {
        $interpreter = \App\Models\LsvInterpreter::find($id);
        if (!$interpreter) {
            return response()->json(['message' => 'Registro no encontrado'], 404);
        }

        $interpreter->delete();

        return response()->json(['message' => 'Intérprete LSV eliminado exitosamente.'], 200);
    }


    public function getOrtesisProtesis($busine_id)
    {
        $ortesis = \App\Models\OrtesisProtesis::where('busine_id', $busine_id)->paginate();

        $ortesis->getCollection()
            ->transform(function ($item) {
                return [
                    'Id'        => $item->id,
                    'Nombre'    => $item->company_name,
                    'Tipo'      => $item->tipo,
                    'Tipo de Protesis' => ($item->protesis && isset($item->protesis->name)) ? $item->protesis->name : 'N/A',
                    'Tipo de Otesis'   => ($item->ortesis && isset($item->ortesis->name)) ? $item->ortesis->name : 'N/A',
                    // Agrega aquí los campos relevantes de la tabla ortesis_protesis
                ];
            });

        return response()->json($ortesis);
    }
    public function getWorkshopsTechnicalHelp($busine_id)
    {
        $workshops = \App\Models\WorkshopRepairTechnicalHelp::with(['estado', 'municipio', 'parroquia', 'technicalDevice'])
            ->where('busine_id', $busine_id)
            ->paginate();

        $workshops->getCollection()
            ->transform(function ($item) {
                return [
                    'Id' => $item->id,
                    'Nombre del Taller' => $item->workshop_name,
                    'Dirección' => $item->workshop_address,
                    'Estado' => ($item->estado && isset($item->estado->nombre)) ? $item->estado->nombre : 'N/A',
                    'Municipio' => ($item->municipio && isset($item->municipio->nombre)) ? $item->municipio->nombre : 'N/A',
                    'Parroquia' => ($item->parroquia && isset($item->parroquia->nombre)) ? $item->parroquia->nombre : 'N/A',
                    'Teléfono' => $item->workshop_phone,
                    'Dispositivo Técnico' => ($item->technicalDevice && isset($item->technicalDevice->nombre)) ? $item->technicalDevice->nombre : 'N/A',
                    // Agrega aquí los campos relevantes de la tabla WorkshopRepairTechnicalHelp
                ];
            });

        return response()->json($workshops);
    }
    public function getOrtesisLaboratories($busine_id)
    {
        $labs = \App\Models\OrtesisLaboratory::with(['protesis'])
            ->where('busine_id', $busine_id)
            ->paginate();

        $labs->getCollection()
            ->transform(function ($item) {
                return [
                    'Id' => $item->id,
                    'Nombre del Laboratorio' => $item->laboratory_name,
                    'Dirección' => $item->laboratory_address,
                    'Estado' => ($item->estado && isset($item->estado->nombre)) ? $item->estado->nombre : 'N/A',
                    'Municipio' => ($item->municipio && isset($item->municipio->nombre)) ? $item->municipio->nombre : 'N/A',
                    'Parroquia' => ($item->parroquia && isset($item->parroquia->nombre)) ? $item->parroquia->nombre : 'N/A',
                    'Teléfono' => $item->laboratory_phone,
                    'Tipo de Prótesis' => ($item->protesis && isset($item->protesis->name)) ? $item->protesis->name : 'N/A',
                    'Cédula Beneficiario' => $item->beneficiary_identity_number,
                    // Agrega aquí los campos relevantes de la tabla OrtesisLaboratory
                ];
            });

        return response()->json($labs);
    }
    public function getLsvInterpreter($busine_id)
    {
        $interpreters = \App\Models\LsvInterpreter::where('busine_id', $busine_id)->paginate();

        $interpreters->getCollection()
            ->transform(function ($item) {
                return [
                    'Id' => $item->id,
                    'Nombre Completo' => $item->full_name,
                    'Cédula' => $item->identity_card,
                    'Tipo de Intérprete' => $item->interpreter_type,
                    '¿Tiene Discapacidad?' => $item->has_disability ? 'Sí' : 'No',
                    /* 'Tipo de Discapacidad' => ($item->tipoDiscapacidadGeneral && isset($item->tipoDiscapacidadGeneral->nombre)) ? $item->tipoDiscapacidadGeneral->nombre : 'N/A', */
                    'Instituto Acreditador' => $item->accrediting_institute,
                    // Agrega aquí los campos relevantes de la tabla LsvInterpreter
                ];
            });

        return response()->json($interpreters);
    }
    public function getChildrenWithDisabilities($busine_id)
    {
        $children = \App\Models\ChildrenBornWithDisabilities::with(['estado', 'municipio', 'parroquia', 'tipoDiscapacidadGeneral'])
            ->where('busine_id', $busine_id)
            ->paginate();

        $children->getCollection()
            ->transform(function ($item) {
                return [
                    'Id' => $item->id,
                    'Nombre del Niño' => $item->child_name,
                    'Fecha de Nacimiento' => $item->child_birth_date,
                    'Centro de Salud' => $item->health_center_name,
                    'Dirección Centro' => $item->health_center_address,
                    'Estado' => ($item->estado && isset($item->estado->nombre)) ? $item->estado->nombre : 'N/A',
                    'Municipio' => ($item->municipio && isset($item->municipio->nombre)) ? $item->municipio->nombre : 'N/A',
                    'Parroquia' => ($item->parroquia && isset($item->parroquia->nombre)) ? $item->parroquia->nombre : 'N/A',
                    'Teléfono Centro' => $item->health_center_phone,
                    'Director Centro' => $item->health_center_director,
                    /* 'Tipo de Discapacidad' => ($item->tipoDiscapacidadGeneral && isset($item->tipoDiscapacidadGeneral->nombre)) ? $item->tipoDiscapacidadGeneral->nombre : 'N/A', */
                    // Agrega aquí los campos relevantes de la tabla ChildrenBornWithDisabilities
                ];
            });

        return response()->json($children);
    }

}
