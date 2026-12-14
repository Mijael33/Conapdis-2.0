<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Log;
use Gate;

use App\Models\Ong;
use App\Models\Sexo;
use App\Models\User;
use App\Models\State;
use App\Models\HelpOng;
use App\Helpers\FileUpload;
use Illuminate\Http\Request;
use App\Models\OngBeneficiary;
use App\Models\OngResponsible;
use App\Models\DocumentationOng;
use App\Models\TiposAyudaTecnica;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\PersonasDiscapacidade;
use App\Models\TipoOrganizacionSocial;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\UpdateUserRequest;
use App\Models\TiposDiscapacidadGeneral;
use App\Http\Resources\Admin\UserResource;
use Symfony\Component\HttpFoundation\Response;

class OngApiController extends Controller
{
    public function index()
    {
        $perPage = (int) request()->input('per_page', 15);
        if ($perPage <= 0) { $perPage = 15; }

        $ong = Ong::with(['tipoOrganizacionSocial','statea'])
            ->orderByDesc('id')
            ->paginate($perPage);

        $ong->getCollection()
            ->transform(function ($ong) {
                return [
                    'Id'        => $ong->id,
                    'Nombre'    => $ong->name,
                    'RIF'       => $ong->rif,
                    'Telefono'  => $ong->phone_1,
                    'Tipo ONG'  => $ong->tipoOrganizacionSocial ? $ong->tipoOrganizacionSocial->nombre : null,
                    'Estado'    => $ong->statea ? $ong->statea->nombre : null,
                ];
            });
        return response()->json($ong);
    }

   

    public function gettechnicalhelps(Request $request, $ong_id)
    {
        $query = DB::table('help_ong as ho')
                    ->where('ho.ong_id', $ong_id)
                    ->whereNull('ho.deleted_at')
                    ->join('tipos_ayuda_tecnicas as tat', 'ho.tipo_ayuda_tecnica_id', '=', 'tat.id')
                    ->select('ho.id', 'tat.nombre')
                    ->get()
                    ->map(function ($help) {
                        return [
                            'id'    => $help->id,
                            'valor' => $help->nombre,
                        ];
                    });

        return response()->json($query);
    }


    public function store(Request $request)
    {
        $user = User::create($request->validated());
        $user->roles()->sync($request->input('roles'));
        $authToken = $user->createToken('auth-token')->plainTextToken;

       $user = [
            'access_token'  => $authToken,
            'user'          => $user
        ];
        
        return (new UserResource($user))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    

    public function show($id)
    {
        //abort_if(Gate::denies('user_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
       $ong = Ong::with([
            'beneficiary',
            'responsible',
            'tipoOrganizacionSocial',
            'state',
            'municipality',
            'parishe',
            'helpOngs',
            'helps',
            'helpSpecifics',
        ])->where([    
        ])->findOrFail($id);

        $states    = State::all();
        $sexos     = Sexo::all();
        $tipodiscapacidadgeneral = TiposDiscapacidadGeneral::all();
        $typerif = DB::table('tipos_rif as tr')->select('tr.*')->get(); 
        $helps = $this->getSelectHelp();

        
        return response()->json([
            'states'    => $states,
            'sexos'     => $sexos,
            'tipodiscapacidadgeneral' => $tipodiscapacidadgeneral,
            'typerif'   => $typerif,
            'helps'     => $helps,
            'ong'       => $ong,
        ]);
    }

    public function getInformationBasica($id)
    {
        //abort_if(Gate::denies('user_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

       $ong = Ong::with([
            'beneficiary',
            'responsible',
            'tipoOrganizacionSocial',
            'state',
            'municipality',
            'parishe',
            'helpOngs',
            'helps',
            'helpSpecifics',
        ])->where([    
        ])->findOrFail($id);

        $states    = State::all();
        $sexos     = Sexo::all();
        $tipoOrganizacionSocial = TipoOrganizacionSocial::pluck('nombre', 'id');
        $tipodiscapacidadgeneral = TiposDiscapacidadGeneral::all();
        $typerif = DB::table('tipos_rif as tr')->select('tr.*')->get(); 
        $helps = $this->getSelectHelp();

        return response()->json([
            'states'    => $states,
            'sexos'     => $sexos,
            'tipodiscapacidadgeneral' => $tipodiscapacidadgeneral,
            'tipoOrganizacionSocial' => $tipoOrganizacionSocial,
            'typerif'   => $typerif,
            'helps'     => $helps,
            'ong'       => $ong,
        ]);
    }

    private function getSelectHelp()
    {
        $helps =  DB::table('helps as h')
            ->where('h.status', 'ACTIVO')
            ->orderBy('h.descripcion', 'asc')
            ->select(
                'h.id as help_id',
                'h.descripcion as help_descripcion',
            )
            ->get();
 
        return $helps;
    }

    public function update(Request $request, $id)
    {
       $ong = Ong::findOrFail($id);

        // Valida los datos según tus reglas
        $validated = $request->validate([
            'type_rif_id' => 'required|integer',
            'rif' => 'required|string|max:20',
            'name' => 'required|string|max:255',
            'tipo_organizacion_social_id' => 'required|integer',
            'company_name' => 'required|string|max:255',
            'took' => 'nullable|integer',
            'folio' => 'nullable|integer',
            'number' => 'nullable|integer',
            'year' => 'nullable|integer',
            'state_id' => 'required|integer',
            'municipality_id' => 'required|integer',
            'parishe_id' => 'required|integer',
            'address' => 'required|string',
            'phone_1' => 'required|string|max:20',
            'phone_2' => 'nullable|string|max:20',
            'object' => 'nullable|string|max:255',
        ]);

        $ong->update($validated);

        return response()->json([
            'message' => 'ONG actualizada correctamente',
            'ong' => $ong
        ]);
    }

    public function updateResponsable(Request $request)
    {
        $responsable = OngResponsible::findOrFail($request->id);

        $validated = $request->validate([
            'full_name' => 'required|string',
            'identity_card' => 'required|numeric',
            'email' => 'required|email',
            'phone_1' => 'required|string',
            'phone_2' => 'nullable|string',
        ]);

        $responsable->update($validated);

        return response()->json($responsable);
    }

    public function getResponsable($id)
    {
        $responsable = OngResponsible::with('ong')->where('ong_id', $id)->first();

        if ($responsable) {
            return response()->json(['responsable' => $responsable]);
        } else {
            return response()->json(['responsable' => null]);
        }
    }

    public function storeBeneficiary(Request $request, $ong_id)
    {
        $validated = $request->validate([
            'identity_card'                  => 'required|numeric',
            'first_name'                     => 'required|string|max:100',
            'last_name'                      => 'required|string|max:100',
            'sex_id'                         => 'required|integer|exists:sexos,id',
            'email'                          => 'required|email|max:255',
            'birthdate'                      => 'required|date',
            'phone_1'                        => 'required|string|max:20',
            'phone_2'                        => 'nullable|string|max:20',
            'tipo_discapacidad_general_id'   => 'nullable|integer|exists:tipos_discapacidad_general,id',
            'certificate_number'             => 'nullable',
            'technical_help_id'              => 'nullable|integer',
        ]);
        $validated['ong_id'] = $ong_id;

        $beneficiary = OngBeneficiary::create($validated);

        return response()->json([
            'message' => 'Beneficiario creado correctamente',
            'beneficiary' => $beneficiary
        ]);
    }

    public function getBeneficiaries($ong_id)
    {
        $beneficiaries = OngBeneficiary::where('ong_id', $ong_id)->get();

        return response()->json(['beneficiaries' => $beneficiaries]);
    }

    public function destroyBeneficiary($id)
    {
        $beneficiary = OngBeneficiary::findOrFail($id);
        $beneficiary->delete();
        return response()->json(['message' => 'Beneficiario eliminado']);
    }

    public function updateBeneficiary(Request $request, $id)
    {
        $beneficiary = OngBeneficiary::findOrFail($id);
        $beneficiary->update($request->all());
        return response()->json(['beneficiary' => $beneficiary]);
    }

    public function destroy(User $user)
    {
        abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }


    public function search(Request $request, $search = null)
    {
        $term = trim((string) $request->input('search',''));
        $perPage = (int) $request->input('per_page', 15);
        if ($perPage <= 0) { $perPage = 15; }

        $query = Ong::query()
            ->with(['tipoOrganizacionSocial','statea']);

        if ($term !== '') {
            $like = '%'.$term.'%';
            $query->where(function($q) use ($like, $term){
                $q->orWhere('name','like',$like)
                  ->orWhere('company_name','like',$like)
                  ->orWhere('rif','like',$like)
                  ->orWhere('phone_1','like',$like)
                  ->orWhere('phone_2','like',$like)
                  ->orWhereHas('tipoOrganizacionSocial', function($r) use ($like){ $r->where('nombre','like',$like); })
                  ->orWhereHas('statea', function($r) use ($like){ $r->where('nombre','like',$like); });
            });
        }

        $ong = $query->orderByDesc('id')->paginate($perPage);

        // Si no hay resultados, la colección estará vacía, pero no lanzará excepción
        $ong->getCollection()->transform(function ($ong) {
            return [
                'Id'        => $ong->id,
                'Nombre'    => $ong->name,
                'RIF'       => $ong->rif,
                'Telefono'  => $ong->phone_1,
                'Tipo ONG'  => $ong->tipoOrganizacionSocial ? $ong->tipoOrganizacionSocial->nombre : null,
                'Estado'    => $ong->statea ? $ong->statea->nombre : null,
            ];
        });

        // Si la colección está vacía, devolver paginación vacía
        if ($ong->isEmpty()) {
            $ong->setCollection(collect([]));
        }

        return response()->json($ong);
    }

    // Obtener ayudas asignadas a una ONG
    public function getAyudasAsignadas($ong_id)
    {
        $ayudas = HelpOng::where('ong_id', $ong_id)
                        ->with('tipoAyuda')
                        ->get()
                        ->map(function($a) {
                            return [
                                'id' => $a->id,
                                'tipo_ayuda_tecnica_id' => $a->tipo_ayuda_tecnica_id,
                                'valor' => $a->tipoAyuda ? $a->tipoAyuda->nombre : null,
                                'editing' => false
                            ];
        });
    return response()->json(['ayudas' => $ayudas]);
    }

    // Agregar una ayuda técnica a una ONG
    public function agregarAyuda(Request $request, $ong_id)
    {
        
        $request->validate([
            'tipo_ayuda_tecnica_id' => 'required|exists:tipos_ayuda_tecnicas,id',
        ]);
        

        $ayuda = HelpOng::create([
            'ong_id' => $ong_id,
            'tipo_ayuda_tecnica_id' => $request->tipo_ayuda_tecnica_id,
        ]);
    
        $tipoAyuda = TiposAyudaTecnica::find($request->tipo_ayuda_tecnica_id);

        return response()->json([
            'ayuda' => [
                'id' => $ayuda->id,
                'tipo_ayuda_tecnica_id' => $tipoAyuda->id,
                'valor' => $tipoAyuda->nombre,
                'editing' => false
            ]
        ]);
    }

    // Actualizar una ayuda técnica asignada a una ONG
    public function actualizarAyuda(Request $request, $ong_id, $ayudaAsignada_id)
    {
        $request->validate([
            'tipo_ayuda_tecnica_id' => 'required|exists:tipos_ayuda_tecnicas,id',
        ]);

        $ayuda = HelpOng::where('ong_id', $ong_id)->where('id', $ayudaAsignada_id)->firstOrFail();
        $ayuda->tipo_ayuda_tecnica_id = $request->tipo_ayuda_tecnica_id;
        $ayuda->save();

        $tipoAyuda = TiposAyudaTecnica::find($request->tipo_ayuda_tecnica_id);

        return response()->json([
            'ayuda' => [
                'id' => $ayuda->id,
                'tipo_ayuda_tecnica_id' => $tipoAyuda->id,
                'valor' => $tipoAyuda->nombre,
                'editing' => false
            ]
        ]);
    }

    // Eliminar una ayuda técnica asignada a una ONG
    public function eliminarAyuda($ayudaAsignada_id)
    {
        $ayuda = HelpOng::findOrFail($ayudaAsignada_id);
        $ayuda->delete();
        return response()->json(['success' => true]);
    }

    public function getDocumentacion($ongId)
    {
        $documentacion = DocumentationOng::where('ong_id', $ongId)->first();

        return response()->json([
            'documentacion' => [
                'id' => $documentacion ? $documentacion->id : null,
                'rif' => $documentacion && $documentacion->rif ? asset('storage/uploads/ong/' . $documentacion->rif) : null,
                'acta' => $documentacion && $documentacion->acta ? asset('storage/uploads/ong/' . $documentacion->acta) : null,
                
            ]
        ]);
    }

    // Guardar o actualizar documentación
    public function guardarDocumentacion(Request $request, $ongId)
    {
        try {
            $dataToSave = [];
            $documentacion = DocumentationOng::firstOrNew(['ong_id' => $ongId]);
    
            if ($request->hasFile('rif')) {
                if ($documentacion->rif) {
                    Storage::disk('public')->delete('uploads/ong/' . $documentacion->rif);
                }

                $originalFilename = $request->file('rif')->getClientOriginalName();
                $dataToSave['rif'] = $originalFilename;
                FileUpload::storeImage($request, 'app/public/uploads/ong', 'rif');
            }

            if ($request->hasFile('acta')) {
                if ($documentacion->acta) {
                    Storage::disk('public')->delete('uploads/ong/' . $documentacion->acta);
                }

                $originalFilename = $request->file('acta')->getClientOriginalName();
                $dataToSave['acta'] = $originalFilename;
                FileUpload::storeImage($request, 'app/public/uploads/ong', 'acta');
            }


            $dataToSave['ong_id'] = $ongId;
            if ($request->id != null) {
                $documents = DocumentationOng::where('id', $request->id)->update($dataToSave);
            } else {
                $documents = DocumentationOng::create($dataToSave);
            }

            return response()->json(['success' => true, 'documentacion' => $documents]);
        } catch (\Exception $e) {

            //Log::error($e);
            return response()->json(['error' => 'An error occurred during upload and save.'], 500); 
        }
    }
}
