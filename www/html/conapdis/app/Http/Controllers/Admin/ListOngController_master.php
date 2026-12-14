<?php

namespace App\Http\Controllers\Admin;

use PDF;
use Gate;
use DateTime;
use Carbon\Carbon;
use App\Models\Ong;
use App\Models\Role;
use App\Models\Sexo;
use App\Models\State;
use App\Models\Parish;
use App\Models\HelpOng;
use App\Helpers\Helpers;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use App\Helpers\FileUpload;
use Illuminate\Support\Str;
use App\Models\Municipality;
use Illuminate\Http\Request;
use App\Models\OngBeneficiary;
use App\Models\OngResponsible;
use App\Models\DocumentationOng;
use App\Models\TiposAyudaTecnica;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\TipoOrganizacionSocial;
use App\Models\TiposDiscapacidadGeneral;
use Symfony\Component\HttpFoundation\Response;

class ListOngController extends Controller
{
    protected $_table = "ong";
    protected $_module = "admin/list-ong";
    protected $_model = Ong::class;
    protected $_title = "Listado ONG";

    public function __construct()
    {
        parent::__construct();
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $roleuser = $user->role->name;
        if ($roleuser == 'ong') {
            $states    = State::all();
            $sexos     = Sexo::all();
            $tipodiscapacidadgeneral = TiposDiscapacidadGeneral::all();
            $typerif = DB::table('tipos_rif as tr')->select('tr.*')->get();
            $helps = $this->getSelectHelp();    
            $ong = Ong::find($user->ong_id);
            $responsible = OngResponsible::where('ong_id',$user->ong_id)->first();
            $documentationOng = DocumentationOng::where('ong_id',$user->ong_id)->first();
            $metodo = 'edit';
            $tipoOrganizacionSocial = TipoOrganizacionSocial::all();
            return view('admin.list-ong.ong.index', compact('states', 'tipodiscapacidadgeneral', 'typerif', 'helps', 'sexos', 'ong', 'metodo', 'responsible', 'documentationOng', 'roleuser', 'tipoOrganizacionSocial'));
        } else {
            if ($request->ajax()) {
                $paginate = Paginate::get($this->_model, $request, $this->_table, ['tipoOrganizacionSocial']);
                return response()->json($paginate);
            }
            return view(strtolower($this->_module . "." . __FUNCTION__));
        }
       
        
        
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
            $obj = OngResponsible::updateOrCreate(
                ['id' => $request->id],
                $request->all()
            );
            if (!$request->id) {
                $this->saveUserOng($request);
            }
            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

    }

    public function storeTabBeneficiary(Request $request)
    {
        try {
            $obj = OngBeneficiary::updateOrCreate(
                ['id' => $request->id],
                $request->all()
            );
            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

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
            if ($request->id != null) {
                $documents = DocumentationOng::where('id', $request->id)->update($dataToSave);
            } else {
                $documents = DocumentationOng::create($dataToSave);
            }
            return response()->json(["data" => $documents, "success" => true, 'message' => 'Archivos Guardados con éxito...']);
        } catch (\Exception $e) {
            \Log::error($e);
            return response()->json(['error' => 'An error occurred during upload and save.'], 500);
        }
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

    private function saveUserOng($request)
    {
        $currentong = Ong::where('id', $request->ong_id)->first();
        $role = Role::where('slug', 'ong')->first();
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
            "username_canonical"            => $request->full_name . rand(1, 100),
            "email_canonical"               => rand(1, 100) . $request->email,
            "password"                      => '$2y$10$1mqtnVFQ8eBTLskpu/BJNuW6dvdcohnoWRFu33ejKjV4ph7azA90y',
            "ong_id"                        => $request->ong_id
        ]);
        $data["email"]                      = $request->email;
        $data["title"]                      = $currentong->name . "Registrada.";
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
}
