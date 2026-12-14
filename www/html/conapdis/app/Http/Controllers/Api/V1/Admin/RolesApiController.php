<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\Role;
use App\Models\User;
use App\Models\AdRole;
use App\Models\AdModulo;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\Admin\RoleResource;
use Symfony\Component\HttpFoundation\Response;

class RolesApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('role_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RoleResource(Role::with(['permissions'])->get());
    }

    public function store(StoreRoleRequest $request)
    {
        $role = Role::create($request->all());
        $role->permissions()->sync($request->input('permissions', []));

        return (new RoleResource($role))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Role $role)
    {
        abort_if(Gate::denies('role_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new RoleResource($role->load(['permissions']));
    }

    public function update(UpdateRoleRequest $request, Role $role)
    {
        $role->update($request->all());
        $role->permissions()->sync($request->input('permissions', []));

        return (new RoleResource($role))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(Role $role)
    {
        abort_if(Gate::denies('role_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $role->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function getRoles()
    {
        $roles = AdRole::all()
                    ->map(function ($role) {
                        return [
                            'Id'        => $role->rol_id,  
                            'rolNombre' => $role->rol_nombre];
                    });

        return response()->json($roles);
    }
    //Metodos para api roles de certificacion
    public function searchModulos(Request $request, $id)
    {
        $adModulo = AdModulo::find($id);
        $adModulo->update($request->all());
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $adModulo,
                ]
            ]
        ]);
        
    }

    public function deleteModulo(Request $request, $id)
    {
        $adModulo = AdModulo::find($id);
        $adModulo->update($request->all());
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $adModulo,
                ]
            ]
        ]);
        
    }

    public function updateModulo(Request $request, $id)
    {
        $adModulo = AdModulo::find($id);
        $adModulo->update($request->all());
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $adModulo,
                ]
            ]
        ]);
        
    }

    public function indexModulos(Request $request, $id)
    {
        $adModulo = AdModulo::find($id);
        $adModulo->update($request->all());
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $adModulo,
                ]
            ]
        ]);
        
    }

    public function storeModulo(Request $request, $id)
    {
        $adModulo = AdModulo::find($id);
        $adModulo->update($request->all());
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $adModulo,
                ]
            ]
        ]);
        
    }
    
    public function search(Request $request, $id)
    {
        $adModulo = AdModulo::find($id);
        $adModulo->update($request->all());
        
        return response()->json([
            [
                'mensajeTipo' => 'alert alert-success',
                'mensaje' => [
                    'msg' => 'Registro Actualizado',
                    'id' => $adModulo,
                ]
            ]
        ]);
        
    }

    public function searchRegistro(Request $request)
    {
        $search = $request->search;
        $roles = AdRole::where('rol_nombre', 'like', '%' . $search . '%')
            ->orWhere('rol_id', 'like', '%' . $search . '%')
            ->get()
            ->map(function ($role) {
                return [
                    'Id'        => $role->rol_id,
                    'rolNombre' => $role->rol_nombre
                ];
            });

        return response()->json($roles);
    }
}
