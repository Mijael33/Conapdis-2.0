<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ofert;
use App\Models\Estado;
use App\Models\Municipio;
use App\Models\Parroquia;
use App\Models\OfertPostulation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class OfertasController extends Controller
{
    protected $_table = "oferts";
    protected $_module = "admin/ofertas";
    protected $_model = Ofert::class;
    protected $_title = "Ofertas Laborales";
 

    public function index()
    {
        return view('admin.ofertas.index');
    }

    private function resolveOfertasColumns(): array
    {
        $cargoColumn = Schema::hasColumn('cargos', 'nombre') ? 'pc.nombre' : 'pc.description';
        $professionColumn = Schema::hasColumn('oferts_profession', 'description') ? 'pp.description' : 'pp.nombre';
        $ofertDescriptionColumn = Schema::hasColumn('oferts', 'description') ? 'of.description' : 'of.requirements';

        return [$cargoColumn, $professionColumn, $ofertDescriptionColumn];
    }

    /**
     * Obtiene las ofertas laborales filtradas
     */
    public function getOfertas(Request $request)
    {
        [$cargoColumn, $professionColumn, $ofertDescriptionColumn] = $this->resolveOfertasColumns();
        
        $query = DB::table('oferts as of')
            ->join('cargos as pc', 'of.ofert_position_id', '=', 'pc.id')
            ->join('oferts_profession as pp', 'of.ofert_profession_id', '=', 'pp.id')
            ->join('empresas as e', 'of.empresa_id', '=', 'e.id')
            ->select('of.*', DB::raw("{$cargoColumn} as cargo"), DB::raw("{$professionColumn} as profesion"), 'e.nombre as razon_social', 'e.rif as rif');

                // Solo ofertas activas (ocultar inactivas de búsqueda y consulta)
                $query->where(function($q){
                        $q->where('of.status', '=', 'activa')
                            ->orWhere('of.status', '=', 'Activa');
                });

        // Aplicar filtros
        if ($request->has('estado_id') && $request->estado_id) {
            $query->where('e.estado_id', $request->estado_id);
        }

        if ($request->has('municipio_id') && $request->municipio_id) {
            $query->where('e.municipio_id', $request->municipio_id);
        }

        if ($request->has('parroquia_id') && $request->parroquia_id) {
            $query->where('e.parroquia_id', $request->parroquia_id);
        }

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                [$cargoColumn, $professionColumn, $ofertDescriptionColumn] = $this->resolveOfertasColumns();
                $q->where($cargoColumn, 'LIKE', "%{$search}%")
                  ->orWhere($professionColumn, 'LIKE', "%{$search}%")
                  ->orWhere('e.nombre', 'LIKE', "%{$search}%")
                  ->orWhere($ofertDescriptionColumn, 'LIKE', "%{$search}%");
            });
        }

        // Paginación
        $page = $request->has('page') ? $request->page : 1;
        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $total = $query->count();
        $oferts = $query->orderBy('of.created_at', 'desc')
                        ->offset($offset)
                        ->limit($perPage)
                        ->get();

        // Añadir flag is_postulado si hay usuario autenticado (evitar N+1 con una sola consulta)
        $user = Auth::user();
        if ($user) {
            $ofertIds = $oferts->pluck('id')->toArray();
            $userPostulations = OfertPostulation::where('user_id', $user->id)
                ->whereIn('ofert_id', $ofertIds)
                ->get(['ofert_id','status'])
                ->keyBy('ofert_id');

            foreach ($oferts as $of) {
                $post = $userPostulations->get($of->id);
                $of->is_postulado = $post !== null;
                $of->post_status = $post->status ?? null;
            }
        } else {
            foreach ($oferts as $of) {
                $of->is_postulado = false;
                $of->post_status = null;
            }
        }

        return response()->json([
            'data' => $oferts,
            'total' => $total,
            'current_page' => (int)$page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ]);
    }

    /**
     * Obtiene los detalles de una oferta laboral
     */
    public function show($id)
    {
        [$cargoColumn, $professionColumn] = $this->resolveOfertasColumns();
        $oferta = DB::table('oferts as of')
            ->join('cargos as pc', 'of.ofert_position_id', '=', 'pc.id')
            ->join('oferts_profession as pp', 'of.ofert_profession_id', '=', 'pp.id')
            ->join('empresas as e', 'of.empresa_id', '=', 'e.id')
            ->select('of.*', DB::raw("{$cargoColumn} as cargo"), DB::raw("{$professionColumn} as profesion"), 'e.nombre as razon_social', 'e.rif as rif')
            ->where('of.id', $id)
            ->first();

    $usuarioAutenticado = Auth::user();
    $estaPostulado = false;
    $estadoPostulacion = null;

        if ($usuarioAutenticado) {
            $postulacion = OfertPostulation::where('user_id', $usuarioAutenticado->id)
                ->where('ofert_id', $oferta->id)
                ->first();

            if ($postulacion) {
                $estaPostulado = true;
                $estadoPostulacion = $postulacion->status ?? null;
            }
        }


        if (!$oferta) {
            return response()->json(['error' => 'Oferta no encontrada'], 404);
        }

    return view('admin.ofertas.show', compact('oferta','estaPostulado','estadoPostulacion'));
    }

    /**
     * Obtiene todos los estados
     */
    public function getEstados()
    {
        $estados = Estado::where('pais_id', 1)->select('id', 'nombre')->orderBy('nombre')->get();
        return response()->json($estados);
    }

    /**
     * Obtiene los municipios por estado
     */
    public function getMunicipios($estado_id)
    {
        $municipios = Municipio::select('id', 'nombre')
            ->where('estado_id', $estado_id)
            ->orderBy('nombre')
            ->get();
        return response()->json($municipios);
    }

    /**
     * Obtiene las parroquias por municipio
     */
    public function getParroquias($municipio_id)
    {
        $parroquias = Parroquia::select('id', 'nombre')
            ->where('municipio_id', $municipio_id)
            ->orderBy('nombre')
            ->get();
        return response()->json($parroquias);
    }

    /**
     * Maneja la postulación a una oferta laboral
     */
    public function postular($id)
    {
        try {
            // Verificar si el usuario está autenticado
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Debe iniciar sesión para postularse'
                ], 401);
            }

            $user = Auth::user();

            // Verificar si el usuario ya se postuló (incluyendo registros eliminados lógicamente)
            $postulacionExistente = OfertPostulation::withTrashed()
                ->where('user_id', $user->id)
                ->where('ofert_id', $id)
                ->first();

            if ($postulacionExistente) {
                // Si estaba eliminada lógicamente, restaurar y reestablecer a pendiente
                if ($postulacionExistente->trashed()) {
                    $postulacionExistente->restore();
                    $postulacionExistente->status = 'pending';
                    $postulacionExistente->save();
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Ya te has postulado a esta oferta'
                    ], 400);
                }
            } else {
                // Crear la postulación si no existe ningún registro previo
                OfertPostulation::create([
                    'user_id' => $user->id,
                    'ofert_id' => $id,
                    'status' => 'pending'
                ]);
            }

            // Verificar si la oferta existe y está activa
            $oferta = Ofert::find($id);
            
            if (!$oferta || $oferta->status !== 'activa') {
                return response()->json([
                    'success' => false,
                    'message' => 'La oferta no está disponible'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Te has postulado exitosamente a esta oferta'
            ]);

        } catch (\Exception $e) {
            Log::error('Error al postular a oferta: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al procesar tu postulación'
            ], 500);
        }
    }

    /**
     * Permite retirar la postulación del usuario autenticado para una oferta
     */
    public function retirar($id)
    {
        try {
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Debe iniciar sesión para retirar su postulación'
                ], 401);
            }

            $user = Auth::user();

            $postulacion = OfertPostulation::where('user_id', $user->id)
                ->where('ofert_id', $id)
                ->first();

            if (!$postulacion) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontró una postulación para retirar'
                ], 404);
            }

            // Política: permitir retirar si está en estado pendiente; si deseas permitir siempre, elimina esta verificación
            if (isset($postulacion->status) && $postulacion->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'No es posible retirar una postulación en este estado'
                ], 422);
            }

            $postulacion->delete();

            return response()->json([
                'success' => true,
                'message' => 'Se retiró tu postulación correctamente'
            ]);
        } catch (\Exception $e) {
            Log::error('Error al retirar postulación: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Ocurrió un error al retirar la postulación'
            ], 500);
        }
    }
} 