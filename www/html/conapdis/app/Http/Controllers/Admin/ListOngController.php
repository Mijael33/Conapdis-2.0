<?php

namespace App\Http\Controllers\Admin;

use Log;
use PDF;
use Gate;
use DateTime;
use Carbon\Carbon;
use App\Models\Ong;
use App\Models\Sexo;
use App\Models\Role;
use App\Models\State;
use App\Models\Gender;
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
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\TipoOrganizacionSocial;
use App\Models\TiposDiscapacidadGeneral;
use App\Models\PersonasDiscapacidade;
use App\Models\TiposAyudaTecnica;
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
        $ong = $user->id;
        $metodo = 'edit';
       
        if ($roleuser == 'ong') {
            $states    = State::all();
            $sexos     = Sexo::all();
            $tipodiscapacidadgeneral = TiposDiscapacidadGeneral::all();
            $typerif = DB::table('tipos_rif as tr')->select('tr.*')->get();
            $helps = $this->getSelectHelp();
            $ong = Ong::find($user->ong_id);
            $responsible = OngResponsible::where('ong_id', $user->ong_id)->first();
            $documentationOng = DocumentationOng::where('ong_id', $user->ong_id)->first();
            
            $tipoOrganizacionSocial = TipoOrganizacionSocial::all();
            return view(strtolower('admin.list-ong.show'), compact('states', 'tipodiscapacidadgeneral', 'typerif', 'helps', 'sexos', 'ong', 'metodo', 'responsible', 'documentationOng', 'roleuser', 'tipoOrganizacionSocial'));
        } else {
            if (\request()->ajax()) {

                $paginate = Paginate::get($this->_model, $request, $this->_table,['tipoOrganizacionSocial']);

                return response()->json($paginate);
            }
            return view(strtolower($this->_module . "." . __FUNCTION__), compact('roleuser', 'ong', 'metodo'));
        }
    }


    public function create()
    {
        $typeEnte = new $this->_model();
        $relatedData = $this->getRelatedData($typeEnte);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('typeEnte', relatedData));
    }

    protected function _getValidations($action = null, $id = null)
    {
        return [];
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
            if (!$request->id) {
               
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
            if ($request->id != null) {
                $documents = DocumentationOng::where('id', $request->id)->update($dataToSave);
            } else {
                $documents = DocumentationOng::create($dataToSave);
            }


            return response()->json(["data" => $documents, "success" => true, 'message' => 'Archivos Guardados con éxito...']);
        } catch (\Exception $e) {

            \Log::error($e);
            return response()->json(['error' => 'An error occurred during upload and save.'], 500); // Return an error response
        }
    }


    public function show($id)
    {
        $user = Auth::user();
        $roleuser = $user->role->name;
        $states    = State::all();
        $sexos     = Sexo::all();
        $tipodiscapacidadgeneral = TiposDiscapacidadGeneral::all();
        $typerif = DB::table('tipos_rif as tr')->select('tr.*')->get();
        $helps = $this->getSelectHelp();
        $ong = Ong::find($id);
        $responsible = OngResponsible::where('ong_id', $id)->first();
        $documentationOng = DocumentationOng::where('ong_id', $id)->first();
    $tipoOrganizacionSocial = TipoOrganizacionSocial::all();
        $metodo = 'show';
    return view(strtolower('admin.list-ong.show'), compact('states', 'tipodiscapacidadgeneral', 'typerif', 'helps', 'sexos', 'ong', 'metodo', 'responsible', 'documentationOng', 'roleuser', 'tipoOrganizacionSocial'));
    }


    public function edit($id)
    {
        $typeEnte = $this->_model::findOrFail($id);
        $relatedData = $this->getRelatedData($typeEnte);
        return view(strtolower($this->_module . "." . __FUNCTION__), compact('typeEnte', 'relatedData'));
    }

    public function update(Request $request, $id)
    {

        request()->validate(TypeEnte::$rules);

        try {
            $all = $request->all();
            $typeEnte = $this->_model::find($id)->fill($all);

            $typeEnte->save();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, $request);
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }

        return redirect($this->_module)->with('success', __($this->_SUCCESS_MSG));
    }


    public function destroy($id)
    {
        try {
            $typeEnte = $this->_model::findOrFail($id)->delete();
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return back()->withErrors(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()]);
        }
        return back()->with('success', __($this->_SUCCESS_MSG));
    }

    protected function getRelatedData($model)
    {
        $relatedData = [];
        foreach ($model->getFillable() as $column) {
            if (Str::endsWith($column, '_id')) {
                $relationName = Str::before($column, '_id');
                $relatedModelClass = 'App\\Models\\' . Str::studly($relationName);
                if (class_exists($relatedModelClass)) {
                    $relatedData[Str::plural($relationName)] = $relatedModelClass::all();
                }
            }
        }
        return $relatedData;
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

    public function getBeneficaryByOng(Request $request, $ong_id)
    {

        $paginate = Paginate::get(
            OngBeneficiary::class,
            $request,
            'ong_beneficiary',
            null,
            function ($query) use ($ong_id) {
                return $query->where('ong_id', $ong_id);
            }
        );

        return response()->json($paginate);
        /*  $beneficiarys = OngBeneficiary::where('ong_id',$ong_id)->get();
        return response()->json($beneficiarys); */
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

    public function addHelp(Request $request)
    {
        try {
            $addhelp = new HelpOng();
            $addhelp->ong_id  = $request->ong_id;
            $addhelp->tipo_ayuda_tecnica_id = $request->tipo_ayuda_tecnica_id;
            $addhelp->save();

            return response()->json(["data" => $addhelp, "success" => true]);
        } catch (\Exception $e) {
            \Log::error('Error en addHelp:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getHelp($id)
    {
        try {
            $help = HelpOng::with('tipoAyuda')->findOrFail($id);
            return response()->json(['data' => $help]);
        } catch (\Exception $e) {
            \Log::error('Error en getHelp:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateHelp(Request $request, $id)
    {
        try {
            $help = HelpOng::findOrFail($id);
            $help->tipo_ayuda_tecnica_id = $request->tipo_ayuda_tecnica_id;
            $help->save();

            return response()->json(['success' => true, 'data' => $help]);
        } catch (\Exception $e) {
            \Log::error('Error en updateHelp:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteHelp($id)
    {
        try {
            $help = HelpOng::findOrFail($id);
            $help->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Error en deleteHelp:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function verificarBeneficiary(Request $request)
    {
        try {
            $campo = $request->campo;
            $valor = $request->valor;
            
            $existe = OngBeneficiary::where($campo, $valor)->exists();
            
            return response()->json(['existe' => $existe]);
        } catch (\Exception $e) {
            \Log::error('Error en verificarBeneficiary:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function verificarIdentityCardPcd(Request $request)
    {
        try {
            \Log::info('Búsqueda por cédula iniciada:', ['identity_card' => $request->valor]);
            
            // Buscar en la tabla personas_discapacidades
            $persona = PersonasDiscapacidade::where('cedula', $request->valor)->first();
            
            if (!$persona) {
                \Log::info('Persona no encontrada en personas_discapacidades para cédula:', ['identity_card' => $request->valor]);
                return response()->json(['data' => null]);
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
                return response()->json(['data' => null]);
            }
            
            $certificacion = $certificaciones->first();
            \Log::info('Certificación encontrada:', [
                'id' => $certificacion->id,
                'numero_certificado' => $certificacion->numero_certificado
            ]);
            
            // Solo devolver los datos básicos si está certificada
            $response = [
                'first_name' => $persona->nombres ?? '',
                'last_name' => $persona->apellidos ?? '',
                'sex_id' => $persona->sexo_id ?? null,
                'email' => $persona->correo_electronico ?? '',
                'birthdate' => $persona->fecha_nacimiento ? (is_string($persona->fecha_nacimiento) ? $persona->fecha_nacimiento : $persona->fecha_nacimiento->format('Y-m-d')) : null,
                'phone_1' => $persona->telefono1 ?? '',
                'phone_2' => $persona->telefono2 ?? '',
                'certificate_number' => $certificacion->numero_certificado ?? '',
            ];
            
            \Log::info('Persona certificada encontrada, enviando respuesta:', $response);
            return response()->json(['data' => $response]);
            
        } catch (\Exception $e) {
            \Log::error('Error en verificarIdentityCardPcd:', ['error' => $e->getMessage(), 'identity_card' => $request->valor]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteBeneficiary($id)
    {
        try {
            $obj = OngBeneficiary::findOrFail($id)->delete();
            return response()->json(["data" => $obj, "success" => true]);
        } catch (\Exception $e) {
            $logId = Helpers::logError($e, \request());
            return response()->json(['error' => __($this->_ERROR_MSG) . " ($logId): " . $e->getMessage()], 500);
        }
    }
}
