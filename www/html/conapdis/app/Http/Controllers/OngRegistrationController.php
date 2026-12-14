<?php

namespace App\Http\Controllers;

use Log;
use PDF;
use App\Models\Ong;
use App\Models\Role;
use App\Models\Sexo;
use App\Models\State;
use App\Models\Gender;
use App\Models\Parish;
use App\Models\HelpOng;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\FileUpload;
use App\Models\Municipality;
use Illuminate\Http\Request;
use App\Models\OngBeneficiary;
use App\Models\OngResponsible;
use App\Models\DocumentationOng;
use App\Models\TiposAyudaTecnica;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\FormationRequirement;
use Illuminate\Support\Facades\Mail;
use App\Models\TipoOrganizacionSocial;
use App\Models\TiposDiscapacidadGeneral;
use App\Models\PersonasDiscapacidade;
use App\Helpers\Utilities;
use App\Models\User;



class OngRegistrationController extends Controller
{

    protected $_table   = "ong";
    protected $_module  = "ong";
    protected $_model   = Ong::class;
    protected $_title   = "Registro de Organizaciones Sociales";

    public function __construct()
    {
        parent::__construct();
    }

  
    public function index(Request $request)
    {
        $states    = State::all();
        $sexos     = Sexo::all();
        $tipodiscapacidadgeneral = TiposDiscapacidadGeneral::all();
        $typerif = DB::table('tipos_rif as tr')->select('tr.*')->whereNull('tr.deleted_at')->get();
        $tipoOrganizacionSocial = TipoOrganizacionSocial::all();

        $helps = $this->getSelectHelp();
        
        $ong = [];
        $responsible = [];
        $metodo = 'save';

        return view('ong.index', compact('states','tipodiscapacidadgeneral','typerif','helps','sexos','ong','metodo','responsible','tipoOrganizacionSocial'));
    }
    public function show(Request $request)
    {
        /* abort_if(Gate::denies('company_type_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.company-types.show', compact('companyType')); */
    }
    public function store(Request $request)
    {
        try {
            \Log::info('Datos recibidos en store:', $request->all());

            $validated = $request->validate([
                'type_rif_id'                 => 'required|integer|exists:tipos_rif,id',
                'rif'                         => ['required', 'string', 'max:12', 'regex:/^[VEJGCP]-\d{8}-\d$/i'],
                'name'                        => 'required|string|max:255',
                'tipo_organizacion_social_id' => 'required|integer|exists:tipos_organizaciones_sociales,id',
                'company_name'                => 'required|string|max:255',
                'phone_1'                     => 'required|string|max:20',
                'phone_2'                     => 'nullable|string|max:20',
                'object'                      => 'required|string|max:2000',
                'state_id'                    => 'required|integer|exists:estados,id',
                'municipality_id'             => 'required|integer|exists:municipios,id',
                'parishe_id'                  => 'required|integer|exists:parroquias,id',
                'address'                     => 'required|string|max:2000',
                'number'                      => 'required|integer|min:0',
                'year'                        => 'required|string|max:10',
                'took'                        => 'required_unless:type_rif_id,6|integer|min:0',
                'folio'                       => 'required_unless:type_rif_id,6|integer|min:0',
                'official_gazette'            => 'required_if:type_rif_id,6|nullable|string|max:255',
            ], [
                'rif.regex' => 'El RIF debe tener el formato válido, por ejemplo V-12345678-0, E-12345678-0, J-12345678-0, G-12345678-0, C-12345678-0 o P-12345678-0.',
            ]);

            $data = $request->all();
            $data['rif'] = strtoupper(trim($validated['rif']));

            $obj = $this->_model::updateOrCreate(
                ['id' => $request->id],
                $data
            );
            
            \Log::info('ONG creada/actualizada:', $obj->toArray());
            
            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {
            \Log::error('Error en store:', ['error' => $e->getMessage()]);
            $logId = Helpers::logError($e, $request);
            return response()->json(['error' => $e->getMessage(), 'success' => false], 500);
        }
    }
    
    public function storeTabResponsible(Request $request)
    {
        try {
            \Log::info('Datos recibidos en storeTabResponsible:', $request->all());
            
            // Obtener ong_id del request o validar que exista
            $ongId = $request->input('ong_id') 
                ?? $request->input('id_ong')
                ?? null;
            
            // Validar que ong_id exista y sea válido
            if (empty($ongId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'El ID de la ONG (ong_id) es requerido. Asegúrese de guardar el Paso 1 primero.'
                ], 422);
            }
            
            $ongId = (int) $ongId;
            
            // Verificar que la ONG exista
            if ($ongId <= 0 || !Ong::where('id', $ongId)->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ID de ONG inválido o ausente. Debe referenciar una ONG existente.'
                ], 422);
            }
            
            // Validar campos requeridos
            $validated = $request->validate([
                'full_name'         => 'required|string|max:255',
                'identity_card'     => 'required|string|max:30',
                'email'             => 'required|email|max:255',
                'phone_1'           => 'nullable|string|max:20',
                'phone_2'           => 'nullable|string|max:20',
            ]);

            // Preparar datos asegurando que ong_id esté presente
            $data = [
                'ong_id'        => $ongId,
                'full_name'     => $validated['full_name'],
                'identity_card' => $validated['identity_card'],
                'email'         => $validated['email'],
                'phone_1'       => $validated['phone_1'] ?? null,
                'phone_2'       => $validated['phone_2'] ?? null,
            ];
            
            $obj = OngResponsible::updateOrCreate(
                ['id' => $request->id],
                $data
            );
            
            if($obj){
                // Asegurar que ong_id esté en el request para saveUserOng
                $request->merge(['ong_id' => $ongId]);
                $this->saveUserOng($request);
            } 

            \Log::info('Responsable creado/actualizado:', $obj->toArray());
            
            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación en los datos del responsable',
                'errors'  => $ve->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error en storeTabResponsible:', ['error' => $e->getMessage()]);
            $logId = Helpers::logError($e, $request);
            return response()->json(['error' => $e->getMessage(), 'success' => false], 500);
        }

    }
    public function storeTabBeneficiary(Request $request)
    {
        try {
            \Log::info('Datos recibidos en storeTabBeneficiary:', $request->all());
            
            $obj =  OngBeneficiary::updateOrCreate(              
                        ['id' => $request->id],
                        $request->all()
                    ); 
            
            \Log::info('Beneficiario creado/actualizado:', $obj->toArray());
           
            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {
            \Log::error('Error en storeTabBeneficiary:', ['error' => $e->getMessage()]);
            $logId = Helpers::logError($e, $request);
            return response()->json(['error' => $e->getMessage(), 'success' => false], 500);
        }

    }

    public function getBeneficaryByOng(Request $request,$ong_id)
    {

        $paginate = Paginate::get(OngBeneficiary::class, $request, 'ong_beneficiary', null, function ($query) use($ong_id){
                                        return $query->where('ong_id', $ong_id);
                                    }
                                );

        return response()->json($paginate);
       /*  $beneficiarys = OngBeneficiary::where('ong_id',$ong_id)->get();
        return response()->json($beneficiarys); */
    }

    
    public function deleteBeneficiary($id)
    {
        try {
            $obj = OngBeneficiary::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return response()->json(["data" => $obj, "success" => true]);
    }

    public function getMunicipios($id)
    {
        $municipalitybystate = Municipality::where('estado_id', $id)->get();
        return response()->json($municipalitybystate);
    }

    public function getParishes($id)
    {
        $parishes = Parish::where('municipio_id', $id)->get();
        return response()->json($parishes);
    }
    private function getSelectHelp()
    {
       $helps = TiposAyudaTecnica::all()->map(function ($help) {
            return [
                'id'    => $help->id,
                'valor' => $help->nombre
            ];
        });

        return $helps;
        
    }
    public function addHelp(Request $request)
    {

        $addhelp = new HelpOng();
        $addhelp->ong_id  = $request->ong_id;
        $addhelp->tipo_ayuda_tecnica_id = $request->tipo_ayuda_tecnica_id;
        $addhelp->save();


        return response()->json(["data" => $addhelp, "success" => true]);
    }
    public function getHelpByOng(Request $request, $ong_id)
    {
        try {
            \Log::info('getHelpByOng llamado con ong_id:', ['ong_id' => $ong_id]);
            
            $helps = HelpOng::where('ong_id', $ong_id)
            ->with('tipoAyuda')
            ->get()
            ->map(function($a) {
                return [
                    'id' => $a->id,
                    'tipo_ayuda_tecnica_id' => $a->tipo_ayuda_tecnica_id,
                    'valor' => $a->tipoAyuda ? $a->tipoAyuda->nombre : null,
                ];
            });

            \Log::info('Helps encontrados:', ['count' => $helps->count()]);
            
            return response()->json($helps);
        } catch (\Exception $e) {
            \Log::error('Error en getHelpByOng:', ['error' => $e->getMessage(), 'ong_id' => $ong_id]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function getHelpByOngSelect(Request $request, $ong_id)
    {
        try {
            \Log::info('getHelpByOngSelect llamado con ong_id:', ['ong_id' => $ong_id]);
            
            $ayudas = HelpOng::where('ong_id', $ong_id)
                            ->with('tipoAyuda')
                            ->get()
                            ->map(function($a) {
                                return [
                                    'id' => $a->id,
                                    'tipo_ayuda_tecnica_id' => $a->tipo_ayuda_tecnica_id,
                                    'valor' => $a->tipoAyuda ? $a->tipoAyuda->nombre : null,
                                ];
            });

            \Log::info('Ayudas encontradas:', ['count' => $ayudas->count()]);
            
            return response()->json($ayudas);
        } catch (\Exception $e) {
            \Log::error('Error en getHelpByOngSelect:', ['error' => $e->getMessage(), 'ong_id' => $ong_id]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function storeTabDocumentation(Request $request)
    {

        try {
            $dataToSave = [];


            if ($request->hasFile('rif')) {
                $originalFilename = $request->file('rif')->getClientOriginalName();
                $dataToSave['rif'] = $originalFilename;
                FileUpload::storeImage($request, 'app/public/uploads/ong', 'rif');
            }

            if ($request->hasFile('acta')) {
                $originalFilename = $request->file('acta')->getClientOriginalName();
                $dataToSave['acta'] = $originalFilename;
                FileUpload::storeImage($request, 'app/public/uploads/ong', 'acta');
            }

            
            $dataToSave['ong_id'] = $request->ong_id;
            //If you have an id, you must update, if not you must create
            if($request->id != null){
                $documents = DocumentationOng::where('id',$request->id)->update($dataToSave);
            }else{
                $documents = DocumentationOng::create($dataToSave);
            }
        

            return response()->json(["data" => $documents, "success" => true,'message' => 'Archivos Guardados con éxito...']);

        } catch (\Exception $e) {
            
            \Log::error('Error en storeTabDocumentation:', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'An error occurred during upload and save.'], 500); // Return an error response
        }

    }
    private function saveUserOng($request)
    {
        $currentong = Ong::with('tipoOrganizacionSocial','state','municipality','parishe')->where('id', $request->ong_id)->first();

        $role = Role::where('slug','ong')->first();

        $user = DB::table('fos_user')->insert([
            "first_name"                    => $request->full_name,             
            "last_name"                     => '',              
            "email"                         => $request->email,               
            "cedula"                        => $request->identity_card,                                
            "position_id"                   => '',             
            "id_estado"                     => $currentong->state_id,             
            "municipality_id"               => $currentong->municipality_id,         
            "parishe_id"                    => $currentong->parishe_id,           
            "colour"                        => '#D22330',              
            "providence_administrative"     => '',
            "inspection_unit_id"            => NULL,      
            "country_id"                    => 1,      
            "role_id"                       => $role->id,
            "roles"                         => 'NULL',
            "enabled"                       => 1,
            "username"                      => $request->full_name,
            "username_canonical"            => $request->full_name.rand(1,100),
            "email_canonical"               => rand(1,100).$request->email,
            "password"                      => '$2y$10$1mqtnVFQ8eBTLskpu/BJNuW6dvdcohnoWRFu33ejKjV4ph7azA90y',//$password,
            "ong_id"                        => $request->ong_id
        ]);

        $data["email"]                      = $request->email;
        $data["title"]                      = $currentong->name ."Registrada.";
        $data["type"]                       = "ong_register";
        $data["description"]                = "Bienvenido al Consejo Nacional para Las Personas con Discapacidad CONAPDIS";
        $data["usuario"]                    = $request->email;
        $data["password"]                   = "123456";
        $data["body"]                       = "";
        $data['name']                       = $currentong->name;
        $data['rif']                        = $currentong->rif;
        $data['address']                    = $currentong->address;
        $data['id']                         = $currentong->id;
        $data['tipo_organizacion_social']   = $currentong->tipoOrganizacionSocial ? $currentong->tipoOrganizacionSocial->nombre : '';
        $data['fecha_registro']            = date('d-m-Y', strtotime($currentong->created_at));
        $data['state']                      = $currentong->state ? $currentong->state->nombre : '';
        $data['municipality']               = $currentong->municipality ? $currentong->municipality->nombre : '';
        $data['parishe']                    = $currentong->parishe ? $currentong->parishe->nombre : '';
        $data['phone_1']                    = $currentong->phone_1;
        $data['phone_2']                    = $currentong->phone_2;
        $data['object']                     = $currentong->object;

         // Enviar el correo electrónico con el PDF de la boleta adjunto a la empresa
        /*     $pdf = Pdf::loadView('admin.mail.certificado_registro_ong', compact('data'))->output();

            Mail::send('ong_register', compact('data'), function ($message) use ($data) {
                $message->to($data["email"], $data["email"])
                    ->subject($data["title"]);
            }); */
        
        // Se deshabilita el envío automático por correo del certificado.
        // Ahora el usuario ONG podrá visualizar e imprimir su certificado desde el sistema
        // a través de la ruta protegida: route('ong.certificado').
        // $this->sendMailRUN($data);
    }

    private function sendMailRUN($data)
    {
 
        $pdf = Pdf::loadView('admin.mail.certificado_registro_ong', compact('data'))->output();

        Mail::send('admin.mail.bodyemailcertificadoong', compact('data'), function ($message) use ($pdf,$data) {
            $message->to($data["email"], $data["email"])->subject('CERTIFICADO REGISTRO ONG');
            $message->attachData($pdf, 'Certificado.pdf', ['mime' => 'application/pdf']);
        });
        //end codigo de envio de correo electronico a la empresa
    }

    // Visualización/impresión del certificado para el usuario ONG autenticado
    public function certificado(Request $request)
    {
        try {
            // Se asume autenticación estándar y que el usuario tiene asociado un ong_id
            $user = \Auth::user();

            if (!$user) {
                abort(401, 'No autenticado.');
            }

            // Si existe relación de rol, permitimos sólo a rol 'ong'
            if (method_exists($user, 'role') && $user->role) {
                $roleName = $user->role->name ?? null;
                if ($roleName && strtolower($roleName) !== 'ong') {
                    abort(403, 'Solo disponible para usuarios ONG.');
                }
            }

            if (empty($user->ong_id)) {
                abort(403, 'Su usuario no tiene una ONG asociada.');
            }

            $currentong = Ong::with('tipoOrganizacionSocial','state','municipality','parishe')
                ->where('id', $user->ong_id)
                ->firstOrFail();

            $data = [];
            $data['email']                     = $user->email ?? '';
            $data['title']                     = ($currentong->name ?? '') . ' Registrada.';
            $data['type']                      = 'ong_register';
            $data['description']               = 'Bienvenido al Consejo Nacional para Las Personas con Discapacidad CONAPDIS';
            $data['usuario']                   = $user->email ?? '';
            $data['password']                  = '';
            $data['body']                      = '';
            $data['name']                      = $currentong->name ?? '';
            $data['rif']                       = $currentong->rif ?? '';
            $data['address']                   = $currentong->address ?? '';
            $data['id']                        = $currentong->id ?? '';
            $data['tipo_organizacion_social']  = $currentong->tipoOrganizacionSocial ? $currentong->tipoOrganizacionSocial->nombre : '';
            $data['fecha_registro']            = $currentong->created_at ? date('d-m-Y', strtotime($currentong->created_at)) : '';
            $data['state']                     = $currentong->state ? $currentong->state->nombre : '';
            // Asegurar nombres de municipio y parroquia según relaciones corregidas
            $data['municipality']              = optional($currentong->municipality)->nombre ?? '';
            $data['parishe']                   = optional($currentong->parishe)->nombre ?? '';
            $data['phone_1']                   = $currentong->phone_1 ?? '';
            $data['phone_2']                   = $currentong->phone_2 ?? '';
            $data['object']                    = $currentong->object ?? '';

            // Datos dinámicos de Presidenta desde settings
            
            try {
                $presidentaId = Utilities::get('presidenta_user_id');
                $presidenta = null;
                if (!empty($presidentaId)) {
                    $presidenta = User::find($presidentaId);
                } else {
                    // Fallback: buscar primer usuario activo con rol presidenta
                    $presidenta = User::where('enabled', 1)
                        ->whereNull('deleted_at')
                        ->whereHas('role', function($q){ $q->where('slug','presidenta'); })
                        ->first();
                }
                
                if ($presidenta) {
                    
                    $fullName = trim(($presidenta->first_name ?? '').' '.($presidenta->last_name ?? ''));
                    $data['presidenta_nombre'] = $fullName !== '' ? $fullName : ($presidenta->email ?? '');
                    
                    $data['presidenta_profesion'] = 'Sociologa'; 
                    $data['presidenta_decreto'] = $presidenta->providence_administrative;
                    //$data['presidenta_gaceta'] = 'Gaceta Oficial N. º 40.567 de fecha 22/12/2014';
                   
                    // Firma: usar signature_path si existe, convirtiéndolo a data URL para DomPDF
                    if (!empty($presidenta->signature_path)) {
                        $rel = ltrim($presidenta->signature_path, '/');
                        $candidates = [
                            public_path('storage/uploads/' . $rel), // donde guarda FileUpload::store
                            public_path($rel),                        // por si guardaron con ruta pública
                        ];
                        $foundPath = null;
                        foreach ($candidates as $p) {
                            if (is_string($p) && file_exists($p)) { $foundPath = $p; break; }
                        }
                        if ($foundPath) {
                            $mime = mime_content_type($foundPath) ?: 'image/png';
                            $data['presidenta_signature'] = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($foundPath));
                        } else {
                            \Log::warning('Firma Presidenta no encontrada en disco', ['tried' => $candidates, 'signature_path' => $presidenta->signature_path]);
                        }
                    }
                    
                }
                
            } catch (\Throwable $t) {
                \Log::warning('No se pudieron cargar datos de Presidenta: '.$t->getMessage());
            }

            // Generar un QR dinámico como base64 (no se guarda en disco)
            // Contiene: RIF, Teléfono, Razón Social y Dirección de la ONG
            try {
                // Usar comillas dobles para que \n sea interpretado como salto de línea real
                $qrPayload = sprintf(
                    "RIF:%s\nTEL:%s\nNOMBRE:%s\nDIRECCION:%s",
                    $data['rif'] ?? '',
                    $data['phone_1'] ?? '',
                    $data['name'] ?? '',
                    $data['address'] ?? ''
                );
                // Librería instalada: simplesoftwareio/simple-qrcode
                $qrPng = \QrCode::format('png')
                    ->size(160)
                    ->margin(1)
                    ->errorCorrection('M')
                    ->generate($qrPayload);
                $data['qr_base64'] = 'data:image/png;base64,' . base64_encode($qrPng);
            } catch (\Throwable $e) {
                \Log::warning('No se pudo generar el QR para certificado ONG: '.$e->getMessage());
                $data['qr_base64'] = null;
            }

            // Modo vista previa en HTML para diagnóstico (agregar ?preview=1)
            if ($request->boolean('preview')) {
                return view('admin.mail.certificado_registro_ong', compact('data'));
            }

            // Generar PDF y hacer stream para visualización en el navegador
            $pdf = \PDF::loadView('admin.mail.certificado_registro_ong', compact('data'));
            $pdf->setPaper('A4', 'portrait');
            return $pdf->stream('certificado_ong.pdf');
        } catch (\Exception $e) {
            \Log::error('Error generando certificado ONG: '.$e->getMessage(), [
                'user_id' => optional(\Auth::user())->id,
                'ong_id' => optional(\Auth::user())->ong_id ?? null,
                'trace' => $e->getTraceAsString()
            ]);
            return back()->withErrors(['error' => 'No fue posible generar el certificado.']);
        }
    }

    public function getHelp($id)
    {
        $help = HelpOng::with('tipoAyuda')->findOrFail($id);
        return response()->json(['data' => $help]);
    }

    public function updateHelp(Request $request, $id)
    {
        $help = HelpOng::findOrFail($id);
        $help->tipo_ayuda_tecnica_id = $request->tipo_ayuda_tecnica_id;
        $help->save();

        return response()->json(['success' => true, 'data' => $help]);
    }

    public function deleteHelp($id)
    {
        $help = HelpOng::findOrFail($id);
        $help->delete();

        return response()->json(['success' => true]);
    }

    public function buscarPorCedula(Request $request)
    {
        try {
            \Log::info('Búsqueda por cédula iniciada:', ['identity_card' => $request->identity_card]);
            
            // Buscar en la tabla personas_discapacidades
            $persona = PersonasDiscapacidade::where('cedula', $request->identity_card)->first();
            
            if (!$persona) {
                \Log::info('Persona no encontrada en personas_discapacidades para cédula:', ['identity_card' => $request->identity_card]);
                return response()->json(['persona' => null]);
            }
            
            \Log::info('Persona encontrada en personas_discapacidades:', [
                'id' => $persona->id,
                'cedula' => $persona->cedula,
                'nombres' => $persona->nombres,
                'apellidos' => $persona->apellidos
            ]);
            
            // Buscar certificaciones para esta persona
            $certificaciones = $persona->certificaciones;
            \Log::info('Certificaciones encontradas:', ['count' => $certificaciones->count()]);
            
            if ($certificaciones->count() == 0) {
                \Log::info('Persona encontrada pero no tiene certificaciones');
                return response()->json(['persona' => null]);
            }
            
            $certificacion = $certificaciones->first();
            \Log::info('Certificación encontrada:', [
                'id' => $certificacion->id,
                'numero_certificado' => $certificacion->numero_certificado,
                'fecha_emision' => $certificacion->fecha_emision,
                'fecha_vencimiento' => $certificacion->fecha_vencimiento
            ]);
            
            $response = [
                'persona' => [
                    'first_name' => $persona->nombres ?? '',
                    'last_name' => $persona->apellidos ?? '',
                    'sex_id' => $persona->sexo_id ?? null,
                    'email' => $persona->correo_electronico ?? '',
                    'birthdate' => $persona->fecha_nacimiento ? $persona->fecha_nacimiento->format('Y-m-d') : null,
                    'phone_1' => $persona->telefono1 ?? '',
                    'phone_2' => $persona->telefono2 ?? '',
                    'certificate_number' => $certificacion->numero_certificado ?? '',
                ]
            ];
            
            \Log::info('Persona certificada encontrada, enviando respuesta:', $response);
            return response()->json($response);
            
        } catch (\Exception $e) {
            \Log::error('Error en buscarPorCedula:', ['error' => $e->getMessage(), 'identity_card' => $request->identity_card]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    // Método temporal para debugging directo en base de datos
    public function debugCedula(Request $request)
    {
        try {
            $cedula = $request->identity_card ?? '9463027';
            
            // Verificar si la cédula existe en la tabla personas_discapacidades
            $persona = PersonasDiscapacidade::where('cedula', $cedula)->first();
            
            // Buscar con LIKE para ver si hay variaciones
            $personasLike = PersonasDiscapacidade::where('cedula', 'LIKE', '%' . $cedula . '%')
                ->select('id', 'cedula', 'nombres', 'apellidos')
                ->limit(10)
                ->get();
            
            // Verificar certificaciones
            $certificaciones = \App\Models\PersonasCertificada::with('personasDiscapacidad')
                ->limit(5)
                ->get();
            
            return response()->json([
                'cedula_buscada' => $cedula,
                'persona_exacta' => $persona ? [
                    'id' => $persona->id,
                    'cedula' => $persona->cedula,
                    'nombres' => $persona->nombres,
                    'apellidos' => $persona->apellidos
                ] : null,
                'personas_similares' => $personasLike,
                'certificaciones_ejemplo' => $certificaciones->map(function($cert) {
                    return [
                        'id' => $cert->id,
                        'persona_id' => $cert->personas_discapacidad_id,
                        'numero_certificado' => $cert->numero_certificado,
                        'persona_cedula' => $cert->personasDiscapacidad ? $cert->personasDiscapacidad->cedula : 'N/A',
                        'persona_nombres' => $cert->personasDiscapacidad ? $cert->personasDiscapacidad->nombres : 'N/A'
                    ];
                }),
                'total_personas' => PersonasDiscapacidade::count(),
                'total_certificaciones' => \App\Models\PersonasCertificada::count()
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}

