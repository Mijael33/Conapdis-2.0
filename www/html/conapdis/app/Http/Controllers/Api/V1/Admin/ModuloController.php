<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\AdRole;
use App\Models\Country;
use App\Models\AdModulo;
use App\Models\Declaracione;
use Illuminate\Http\Request;
use App\Models\AdRolesModulo;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class ModuloController extends Controller
{
    public function index()
    {
        $modulos = AdModulo::select('ad_modulos.mod_id as Id', 
                                'ad_modulos.mod_nombre as Nombre', 
                                'ad_modulos.mod_dir as Ruta', 
                                'ad_modulos.mod_imagen as Imagen', 
                                'ad_status.es_descripcion as Estatus', 
                                'ad_modulos.mod_nombre as ModuloSuperior')
                        ->leftJoin('ad_status', 'ad_modulos.mod_status', '=', 'ad_status.id')
                        ->leftJoin('ad_modulos as modulos_padre', 'ad_modulos.padre_id', '=', 'modulos_padre.mod_id')
                        ->whereNull('ad_modulos.deleted_at')
                        ->distinct()
                        ->get();

        return response()->json($modulos);
    }

    public function store(Request $request)
    {
        $request['mod_nombre'] = $request->modNombre;
        $request['mod_descripcion'] = $request->modDescripcion;
        $request['mod_dir'] = $request->modDir;
        $request['mod_imagen'] = $request->modImagen;
        $request['mod_status'] = $request->modStatus ?? 1; 
        
        $request->validate([
            'mod_nombre' => 'required|string|max:30|unique:ad_modulos',
            'mod_descripcion' => 'required|string',
            'mod_dir' => 'nullable|string',
            'mod_imagen' => 'nullable|string', 
        ]);

        $modulo = new AdModulo();
        
        
        $modulo->mod_nombre = $request->mod_nombre;
        $modulo->mod_descripcion = $request->mod_descripcion;
        $modulo->mod_dir = $request->mod_dir;
        $modulo->mod_imagen = $request->mod_imagen;
        $modulo->mod_status = $request->mod_status ?? null; 
        $modulo->mod_fecha_crea = now();
        $modulo->mod_fecha_mod = now();

        if ($request->padreId) {
            $modulo->padre_id = $request->padreId['Id']; 
        }

        $modulo->save();

        if (isset($request->roles) && is_array($request->roles)) {
            $roles = AdRole::whereIn('rol_nombre', array_column($request->roles, 'roleNombre'))->get();
            $modulo->roles()->sync($roles->pluck('rol_id'));
        }

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Éxitoso',
                    'id' => $modulo,
                ]
            ]
        ]);
    }

    public function edit($id)
    {
        //abort_if(Gate::denies('country_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        $modulo = AdModulo::select(
                    'ad_modulos.mod_id', // Asegurar que se incluya la clave primaria sin alias
                    'ad_modulos.mod_nombre as modNombre', 
                    'ad_modulos.mod_descripcion as modDescripcion', 
                    'ad_status.id as statusId', 
                    'ad_status.es_descripcion as esDescripcion', 
                    'ad_modulos.mod_dir as modDir', 
                    'ad_modulos.mod_imagen as modImagen', 
                    'modulos_padre.mod_id as padreId'
                    )
                    ->leftJoin('ad_status', 'ad_modulos.mod_status', '=', 'ad_status.id')
                    ->leftJoin('ad_modulos as modulos_padre', 'ad_modulos.padre_id', '=', 'modulos_padre.mod_id')
                    ->where('ad_modulos.mod_id', $id)
                    ->first();

        if ($modulo) {
            $modulo->load('roles'); 
        }

        return response()->json($modulo);
    }

    public function getModuloPadre()
    {
        $modulos = DB::table('ad_modulos as p')
            ->select('p.mod_id as Id', 'p.mod_nombre as Nombre')
            /*      ->leftJoin('p.mod_status', 'q') // se comentan estas lineas ya que parece no tener sentido son campos de la misma tabla que se esta consultando
            ->leftJoin('p.padre_id', 'r') */
            ->where('p.mod_status', 1)
            ->distinct()
            ->get();

        return response()->json($modulos);
    }

    public function search(Request $search)
    {
        $search = $search->search;

        $modulos = AdModulo::select('ad_modulos.mod_id as Id', 
                                'ad_modulos.mod_nombre as Nombre', 
                                'ad_status.es_descripcion as Estatus', 
                                'ad_modulos.mod_dir as Ruta', 
                                'ad_modulos.mod_imagen as Imagen',
                                'modulos_padre.mod_id as PadreId', 
                                'modulos_padre.mod_nombre as ModuloSuperior')
                    ->leftJoin('ad_status', 'ad_modulos.mod_status', '=', 'ad_status.id')
                    ->leftJoin('ad_modulos as modulos_padre', 'ad_modulos.padre_id', '=', 'modulos_padre.mod_id')
                    ->where('ad_modulos.mod_nombre', 'like', '%' . $search . '%')
                    ->orWhere('ad_status.es_descripcion', 'like', '%' . $search . '%')
                    ->orWhere('ad_modulos.mod_dir', 'like', '%' . $search . '%')
                    ->orWhere('ad_modulos.mod_id', 'like', '%' . $search . '%') 
                    ->orWhere('modulos_padre.mod_nombre', 'like', '%' . $search . '%')
                    ->get();

        return response()->json($modulos);
    }

    public function update(Request $request, $id)
    {
        $request['mod_nombre'] = $request->modNombre;
        $request['mod_descripcion'] = $request->modDescripcion;
        $request['mod_dir'] = $request->modDir;
        $request['mod_imagen'] = $request->modImagen;
        $request['mod_status'] = $request->modStatus ?? 1; 
        
        $request->validate([
            'mod_nombre' => 'required|string|max:30|unique:ad_modulos,mod_nombre,' . $id . ',mod_id',
            'mod_descripcion' => 'required|string',
            'mod_dir' => 'nullable|string',
            'mod_imagen' => 'nullable|string', 
        ]);

        $modulo = AdModulo::find($id);
        
        if (!$modulo) {
            return response()->json([
                [
                    'mensajeTipo' => 'alert alert-danger',
                    'mensaje' => [
                        'msg' => 'Módulo no encontrado',
                    ]
                ]
            ], 404);
        }
        
        $modulo->mod_nombre = $request->mod_nombre;
        $modulo->mod_descripcion = $request->mod_descripcion;
        $modulo->mod_dir = $request->mod_dir;
        $modulo->mod_imagen = $request->mod_imagen;
        $modulo->mod_status = $request->mod_status ?? null; 
        $modulo->mod_fecha_mod = now();

        if ($request->padreId) {
            $modulo->padre_id = $request->padreId['Id']; 
        } else {
            $modulo->padre_id = null;
        }

        $modulo->save();

        if (isset($request->roles) && is_array($request->roles)) {
            $roles = AdRole::whereIn('rol_nombre', array_column($request->roles, 'roleNombre'))->get();
            $modulo->roles()->sync($roles->pluck('rol_id'));
        }

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $modulo,
                ]
            ]
        ]);
    }

    public function destroy($id)
    {
        $adModulo = AdModulo::find($id); 
        //abort_if(Gate::denies('country_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $adModulo->delete();

        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Eliminado',
                    'id' => $adModulo,
                ]
            ]
        ]);

    }

    public function destroyByRole($mod_id, $rol)
    {
        $rol_id = AdRole::where('rol_nombre', $rol)->first('rol_id');

        $adModulo = AdModulo::find($mod_id); 

        $adModulo->roles()->detach($rol_id);


        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Eliminado',
                    'id' => $adModulo,
                ]
            ]
        ]);

    }
    
    
        

        
}
