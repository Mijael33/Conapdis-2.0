<?php

namespace App\Http\Controllers\Api\V1\Admin;

use Gate;
use App\Models\User;
use App\Models\AdRole;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\Admin\UserResource;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\StoreUserBussinesRequest;
use App\Models\Pais;

class PaisController extends Controller
{
    public function index()
    {
        $paises = Pais::all()->map(function($pais){
            return [
                'id'    => $pais->id,
                'valor' => $pais->nombre
            ];
        });

        return response()->json($paises);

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

    

    public function show(User $user)
    {
        abort_if(Gate::denies('user_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new UserResource($user->load(['roles', 'country', 'state', 'municipality', 'position', 'parishe']));
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $user->update($request->all());
        $user->roles()->sync($request->input('roles', []));

        return (new UserResource($user))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(User $user)
    {
        abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }


    public function search(Request $request)
    {
        $search = $request->search;

        $users = User::where('username', 'like', '%' . $search . '%')
                     ->orWhere('email', 'like', '%' . $search . '%')
                     ->orWhere('first_name', 'like', '%' . $search . '%')
                     ->orWhere('last_name', 'like', '%' . $search . '%')
                     ->paginate(15);
        
        $users->transform(function ($user) {
                return [
                    'Id'        => $user->id,
                    'Nombres'   => $user->first_name,
                    'Apellidos' => $user->last_name,
                    'Cedula'    => $user->cedula,
                    'Email'     => $user->email,
                    'Usuario'   => $user->username,
                    'Estatus'   => $user->enabled == 1 ? 'Activo' : 'Inactivo',
                ];
        });

        return response()->json($users);
    }
     
    
}
