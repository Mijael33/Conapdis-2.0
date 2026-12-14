<?php

namespace App\Http\Controllers;

use Log;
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



class OngRegistrationController extends Controller
{

    protected $_table   = "ong";
    protected $_module  = "ong";
    protected $_model   = Ong::class;
    protected $_title   = "Registro de ONG";

    public function __construct()
    {
        parent::__construct();
    }

  
    public function index(Request $request)
    {
        $states    = State::all();
        $sexos     = Sexo::all();
        $tipodiscapacidadgeneral = TiposDiscapacidadGeneral::all();
        $typerif = DB::table('tipos_rif as tr')->select('tr.*')->get();

        $helps = $this->getSelectHelp();
        
        $ong = [];
        $responsible = [];
        $metodo = 'save';

        return view('ong.index', compact('states','tipodiscapacidadgeneral','typerif','helps','sexos','ong','metodo','responsible'));
    }
    public function show(Request $request)
    {
        /* abort_if(Gate::denies('company_type_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.company-types.show', compact('companyType')); */
    }
    public function store(Request $request)
    {
        try {
            $obj =  $this->_model::updateOrCreate(
                        ['id' => $request->id],
                        $request->all()
                    ); 
            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {
            
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
    }
    
    public function storeTabResponsible(Request $request)
    {
        try {
            $obj =  OngResponsible::updateOrCreate(
                        ['id' => $request->id],
                        $request->all()
                    );
            if($obj){
                $this->saveUserOng($request);
            } 

            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {
            dd($e);
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

    }
    public function storeTabBeneficiary(Request $request)
    {
        try {                         
            $obj =  OngBeneficiary::updateOrCreate(              
                        ['id' => $request->id],
                        $request->all()
                    ); 
           
            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {
            dd($e);
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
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

        return response()->json($helps);

       /*  $query = HelpOng::where('ong_id', $ong_id)->with('tipoAyuda');

        // 2. Pagina usando el helper
        $paginate = Paginate::get(
            $query,
            $request,
            'help_ong'
        );

        // 3. Transforma los items paginados
        $paginate['aaData'] = collect($paginate['aaData'])->map(function($a) {
            if (is_object($a)) {
                $a = $a->toArray();
            }
            
            return [
                'id' => $a['id'],
                'tipo_ayuda_tecnica_id' => $a['tipo_ayuda_tecnica_id'],
                'valor' => isset($a['tipo_ayuda']) && $a['tipo_ayuda'] ? $a['tipo_ayuda']['nombre'] : null,
            ];
        })->toArray();

        return response()->json($paginate); */
    }
    public function getHelpByOngSelect(Request $request, $ong_id)
    {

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

        return response()->json($ayudas);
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
            
            \Log::error($e);
            return response()->json(['error' => 'An error occurred during upload and save.'], 500); // Return an error response
        }

    }
    private function saveUserOng($request)
    {
        $currentong = Ong::where('id', $request->ong_id)->first();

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

        Mail::send('ong_register', compact('data'), function ($message) use ($data) {
            $message->to($data["email"], $data["email"])
                ->subject($data["title"]);
        });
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
}

