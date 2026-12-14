<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\User;
use App\Models\AdRole;
use App\Models\AdModulo;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use App\Models\AdRolesModulo;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\Admin\UserResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreUserBussinesRequest;

class AdModuleApiController extends Controller
{

    public function getModulesByRoles(Request $request)
    {
        $user = auth()->user();
        $roles = $user->roles;

        $roleIds = AdRole::whereIn('rol_nombre', array_values($roles))->pluck('rol_id');

        $moduleIds = AdRolesModulo::whereIn('rol_id', $roleIds)->pluck('mod_id');

        // Obtener los módulos
        $modules = AdModulo::whereIn('mod_id', $moduleIds)
            ->whereNull('padre_id')
            ->where('mod_status', 1)
            ->get()
            ->map(function ($module) {
                return [
                    'modDescripcion'    => $module->mod_descripcion,
                    'modDir'            => $module->mod_dir,
                    'modFechaCrea'      => $module->mod_fecha_crea,
                    'modFechaMod'       => $module->mod_fecha_mod,
                    'modId'             => $module->mod_id,
                    'modImagen'         => $module->mod_imagen,
                    'modNombre'         => $module->mod_nombre,
                    'modUser'           => $module->mod_user
                ];
            });

        return response()->json($modules);
    }

    public function getModulosChildByIdAndRol(Request $request, $moduleId = null)
    {

        $submodules = AdModulo::where('padre_id', $moduleId)
            ->where('mod_status', 1)
            ->get()
            ->map(function ($module) {
                return [
                    'modDescripcion'    => $module->mod_descripcion,
                    'modDir'            => $module->mod_dir,
                    'modFechaCrea'      => $module->mod_fecha_crea,
                    'modFechaMod'       => $module->mod_fecha_mod,
                    'modId'             => $module->mod_id,
                    'modImagen'         => $module->mod_imagen,
                    'modNombre'         => $module->mod_nombre,
                    'modUser'           => $module->mod_user
                ];
            });

        return response()->json($submodules);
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
}
