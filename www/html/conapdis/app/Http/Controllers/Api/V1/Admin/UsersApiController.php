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
use Illuminate\Validation\Rule;

class UsersApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new UserResource(User::with(['roles', 'country', 'state', 'municipality', 'position', 'parishe'])->get());
    }

    

    /* public function store(StoreUserRequest $request)
    {
        $user = User::create($request->all());
        $user->roles()->sync($request->input('roles', []));

        return (new UserResource($user))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    } */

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

    public function storeForBussiness(Request $request)
    {
        //abort_if(Gate::denies('user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        
        $user = User::create($request->all());
        
        $user->roles()->sync($request->input('roles'));
        $authToken = $user->createToken('auth-token')->plainTextToken;

        $user = [
                'access_token'  => $authToken,
                'user'          => User::with(['busine','roles','position','country','state','municipality','parishe'])->find($user->id),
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

    public function updatePassword(Request $request)
    {
        $user = auth()->user();
        
        $user->password = $request->password;
        $user->save();

        return response()->json(['message' => 'Password updated successfully']);
    }

    public function getUsers(Request $request)
    {
        $perPage = (int) $request->get('per_page', 15);
        if ($perPage <= 0) { $perPage = 15; }

        $users = User::whereNotNull('roles')
                ->paginate($perPage);
        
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

    public function search(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $perPage = (int) $request->get('per_page', 15);
        if ($perPage <= 0) { $perPage = 15; }

        $searchLower = mb_strtolower($search, 'UTF-8');

        $users = User::query()
            ->when($search !== '', function ($q) use ($search, $searchLower) {
                $q->where(function ($qq) use ($search, $searchLower) {
                    $qq->where('username', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%")
                       ->orWhere('first_name', 'like', "%{$search}%")
                       ->orWhere('last_name', 'like', "%{$search}%")
                       ->orWhere('cedula', 'like', "%{$search}%");

                    if ($searchLower === 'activo') {
                        $qq->orWhere('enabled', 1);
                    } elseif ($searchLower === 'inactivo') {
                        $qq->orWhere('enabled', 0);
                    }
                });
            })
            ->paginate($perPage);
        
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

    public function getUserById($id)
    {
        $user = User::where('id', $id)
                    ->get()
                    ->map(function($user){
                        return[
                            'Id'        => $user->id,
                            'Nombres'   => $user->first_name,
                            'Iniciales' => $user->initials,
                            'Apellidos' => $user->last_name,
                            'Password'  => $user->password,
                            'Cedula'    => $user->cedula,
                            'Email'     => $user->email,
                            'UserName'  => $user->username,
                            'Estatus'   => $user->enabled == 1 ? true : false,
                            'estadodireccionid' => ($user->state) ? $user->state->id : '',
                            'nombre'    => ($user->state) ? $user->state->nombre : '',
                            'UnidadRegistroId' => $user->unidad_registro_id,
                            'Roles'     => $user->roles,
                        ];
                    });
        

        return response()->json($user);
    }

    /* public function getUsers(Request $request)
    {
        $totalUsers = User::whereNotNull('roles')->count();
        $users = User::whereNotNull('roles')->get();
        //->paginate(15);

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


        return response()->json([
            'data' => $users, // Existing data
            'total' => $totalUsers, 
            ]);
    } */

    public function getRoles()
    {
        $roles = User::find(auth()->user()->id)->roles;
        
        $rolesUser = [];
        foreach($roles as $rol){
            $rolesUser[] = [
                'rolNombre' => $rol,
            ];
        }
        return response()->json($rolesUser);
    }

    public function updateRegister(Request $request, $id=null)
    {
        $user = User::findOrFail($id);

        $username = trim((string) $request->username);
        $email = trim((string) $request->email);
        $usernameCanonical = mb_strtolower($username, 'UTF-8');
        $emailCanonical = mb_strtolower($email, 'UTF-8');

        $request->validate([
            'username' => [
                'required', 'string', 'max:150',
                Rule::unique('fos_user', 'username_canonical')
                    ->ignore($user->id)
                    ->whereNull('deleted_at')
                    ->where(fn($q) => $q->where('username_canonical', $usernameCanonical)),
            ],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('fos_user', 'email_canonical')
                    ->ignore($user->id)
                    ->whereNull('deleted_at')
                    ->where(fn($q) => $q->where('email_canonical', $emailCanonical)),
            ],
            'cedula' => ['nullable', 'max:50'],
        ], [
            'username.required' => 'El nombre de usuario es obligatorio.',
            'username.unique' => 'Ya existe un usuario con ese nombre.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El correo no es válido.',
            'email.unique' => 'Ya existe un usuario con ese correo.',
            'cedula.max' => 'La cédula debe tener máximo 50 caracteres.',
        ]);

        $user->username             = $username;
        $user->username_canonical   = $usernameCanonical;
        $user->first_name           = $request->nombres;
        $user->initials             = $request->initials;
        $user->last_name            = $request->apellidos;
        $user->email                = $email;
        $user->email_canonical      = $emailCanonical;
        $user->enabled              = $request->modStatus['id'];

        if ($request->filled('password')) {
            $user->password = $request->password;
        }

        $roles = [];
        foreach ($request['roles'] as $value) {
            $roles[] = $value["roleNombre"];
        }
       
        $user->roles = serialize($roles);

        $user->cedula               = $request->cedula;
        $user->id_estado            = $request->estadodireccion['id'];
        $user->unidad_registro_id   = $request->unidad_registro_id;
        $user->save();

        return response()->json([
            'user' => $user,
            'msg' => "Registro Actualizado"
        ]);
    }

    public function destroyRole($user_id, $role)
    {
        $user   = User::findOrFail($user_id);
        /* var_dump($user->roles);
        $roles = unserialize($user->roles); */
        
        $roles = array_filter($user->roles, function ($value) use ($role) {
            return $value !== $role;
        });

        $user->roles = serialize($roles);
        $user->save();
        return response()->json(['data' => [], 'mensaje' => 'Registro Eliminado con Éxito']);
        
    }

    public function storeRegister(Request $request)
    {
        $username = trim((string) $request->username);
        $email = trim((string) $request->email);
        $usernameCanonical = mb_strtolower($username, 'UTF-8');
        $emailCanonical = mb_strtolower($email, 'UTF-8');

        $request->validate([
            'username' => [
                'required', 'string', 'max:150',
                Rule::unique('fos_user', 'username_canonical')
                    ->whereNull('deleted_at')
                    ->where(fn($q) => $q->where('username_canonical', $usernameCanonical)),
            ],
            'email' => [
                'required', 'email', 'max:255',
                Rule::unique('fos_user', 'email_canonical')
                    ->whereNull('deleted_at')
                    ->where(fn($q) => $q->where('email_canonical', $emailCanonical)),
            ],
            'cedula' => ['nullable', 'max:50'],
        ], [
            'username.required' => 'El nombre de usuario es obligatorio.',
            'username.unique' => 'Ya existe un usuario con ese nombre.',
            'email.required' => 'El correo es obligatorio.',
            'email.email' => 'El correo no es válido.',
            'email.unique' => 'Ya existe un usuario con ese correo.',
            'cedula.max' => 'La cédula debe tener máximo 50 caracteres.',
        ]);

        $user = new User();

        $user->username             = $username;
        $user->username_canonical   = $usernameCanonical;
        $user->first_name           = $request->nombres;
        $user->initials             = $request->initials;
        $user->last_name            = $request->apellidos;
        $user->email                = $email;
        $user->email_canonical      = $emailCanonical;
        $user->enabled              = 1;

        if ($request->filled('password')) {
            $user->password = $request->password;
        }
        
        $roles = [];
        foreach ($request['roles'] as $value) {
            $roles[] = $value["roleNombre"];
        }
       
        $user->roles = serialize($roles);

        $user->cedula               = $request->cedula;
        $user->id_estado            = $request->estadodireccion['id'];
        $user->unidad_registro_id   = $request->unidad_registro_id;
        $user->save();

        return response()->json([
            'user' => $user,
            'msg' => "Registro Éxitoso"
        ]);
    }

    public function destroyUser($id)
    {
        $user   = User::findOrFail($id);
        $user->delete();
        return response()->json(['data' => [], 'mensaje' => 'Registro Eliminado con Éxito']);

    }
    
     
    
}
