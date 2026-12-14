<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Models\User;
use App\Helpers\Utilities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\Admin\UserResource;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        $user->roles()->attach(2); // Simple user role
        dd("register api", $user);
        return response()->json($user);
    }

    public function login(Request $request)
    {
        try {
            \Log::info('Intento de login:', [
                'email' => $request->email,
                'headers' => $request->headers->all()
            ]);

            $validator = Validator::make($request->all(), [
                'email' => 'required',
                'password' => 'required'
            ]);

            if ($validator->fails()) {
                \Log::error('Validación fallida:', $validator->errors()->toArray());
                return response()->json([
                    'message' => 'Hubo un Problema al Iniciar Sesión.',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Bloquear inmediatamente usuarios inactivos
            $candidate = User::query()
                ->where('email', $request->email)
                ->orWhere('username', $request->email)
                ->first();

            if ($candidate && !$candidate->enabled) {
                
                return response()->json([
                    'success' => false,
                    'code' => 403,
                    'message' => 'Su usuario se encuentra inactivo. No puede iniciar sesión.',
                    'errors' => 'user_inactivo'
                ], 403);
            }

            // Intentar autenticar con email
            $credentials = ['email' => $request->email, 'password' => $request->password];
            \Log::info('Intentando autenticar con email:', $credentials);
            
            if (auth()->attempt($credentials)) {
                \Log::info('Autenticación exitosa con email');
                $user = User::with(['busine', 'role', 'position', 'country', 'state', 'municipality', 'parishe'])
                    ->where('email', $request->email)
                    ->first();
            } else {
                // Si falla con email, intentar con username
                $credentials = ['username' => $request->email, 'password' => $request->password];
                \Log::info('Intentando autenticar con username:', $credentials);
                
                if (auth()->attempt($credentials)) {
                    \Log::info('Autenticación exitosa con username');
                    $user = User::with(['busine', 'role', 'position', 'country', 'state', 'municipality', 'parishe'])
                        ->where('username', $request->email)
                        ->first();
                } else {
                    \Log::error('Autenticación fallida con ambos métodos');
                }
            }

            if (isset($user)) {
                \Log::info('Usuario encontrado:', ['user_id' => $user->id, 'is_busine' => $user->is_busine]);
                $roles = $user->roles;
                $rolesString = is_array($roles) ? implode(',', $roles) : (string) $roles;
                $rolesIsEmpty = is_null($roles) || trim($rolesString) === '';
                
                if (!$request->has('jornada')){
                    if (!$user->is_busine) {
                        \Log::warning('Usuario no es de tipo empresa');
                        return response()->json([
                            'success' => false,
                            'code' => 403,
                            'message' => 'Sus Credenciales no son validas para este entorno',
                            'errors' => "invalid_credentials_entorno"
                        ], 403);
                    }
                }

                if ($request->has('jornada') && $rolesIsEmpty) {
                    $backendDomain = app()->environment('local') ? 'http://conapdis.test' : 'https://web.conapdis.gob.ve/';
                    $backendDomainLink = '<a href="' . $backendDomain . '" target="_blank" rel="noopener noreferrer">' . $backendDomain . '</a>';
                    \Log::warning('Usuario sin roles intenta ingresar por certificaciones', [
                        'user_id' => $user->id,
                        'email' => $user->email,
                    ]);
                    return response()->json([
                        'success' => false,
                        'code' => 403,
                        'message' => 'Tu usuario no puede ingresar por este portal. Debes ingresar por el dominio: ' . $backendDomainLink,
                        'errors' => 'invalid_credentials_portal_roles'
                    ], 403);
                }

                // Validar que la empresa esté activa
                if ($user->busine && $user->busine->status_id == 0) {
                    \Log::warning('Empresa inactiva:', ['empresa_id' => $user->empresa_id]);
                    return response()->json([
                        'success' => false,
                        'code' => 403,
                        'message' => 'Su empresa se encuentra inactiva. No puede iniciar sesión.',
                        'errors' => "empresa_inactiva"
                    ], 403);
                }

                $authToken = $user->createToken('auth-token')->plainTextToken;
                \Log::info('Token generado exitosamente');

                return response()->json([
                    'access_token'  => $authToken,
                    'user'          => new UserResource($user),
                ]);
            }

            \Log::error('Usuario no encontrado');
            return response()->json([
                'message' => 'Los datos proporcionados no son válidos.',
                'errors' => [
                    'password' => [
                        'Invalid credentials'
                    ],
                ]
            ], 422);

        } catch (\Throwable $th) {
            \Log::error('Error en login:', [
                'message' => $th->getMessage(),
                'trace' => $th->getTraceAsString()
            ]);
            return response()->json([
                'message' => 'Error en el servidor',
                'error' => $th->getMessage()
            ], 500);
        }
    }


    public function logout(Request $request)
    {
        if ($request->user()) {
            $request->user()->currentAccessToken()->delete();
        }

        return [
            'message' => 'Deslogueado'
        ];
    }

    public function changePassword(Request $request)
    {
        # Validation
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);


        #Match The Old Password
        if (!Hash::check($request->old_password, auth()->user()->password)) {
            /* return [
                'message' => 'Error la clave antigua no corresponde a la guardada'
            ]; */
            return response()->json([
                'success' => false,
                'code' => 422,
                'message' => 'Error la clave antigua no corresponde a la guardada',
                'errors' => "clave_invalida"
            ], 422);
        }


        #Update the new Password
        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);


        return [
            'message' => 'Contraseña cambiada con éxito!'
        ];
    }
    
    /**
     * Exchange a one-time impersonation code for a Sanctum token + user data.
     * This endpoint does NOT require authentication.
     */
    public function exchangeImpersonateCode(Request $request)
    {
        $code = $request->query('code', '');

        if (!$code) {
            return response()->json(['message' => 'Código no proporcionado.'], 400);
        }

        $cacheKey = "impersonate_code:{$code}";
        $data = \Cache::get($cacheKey);

        if (!$data) {
            return response()->json(['message' => 'Código inválido o expirado.'], 403);
        }

        // Eliminar inmediatamente para que sea de un solo uso
        \Cache::forget($cacheKey);

        $user = User::with(['busine', 'role', 'position', 'country', 'state', 'municipality', 'parishe'])
            ->find($data['user_id']);

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado.'], 404);
        }

        return response()->json([
            'access_token' => $data['sanctum_token'],
            'user'         => new UserResource($user),
            'impersonated' => true,
            'admin_url'    => $data['admin_url'] ?? url('/admin/users'),
        ]);
    }

    public function getUsuarioRolesByUseName(Request $request)
    {   
        $res=[];
        $encontro =0;
        
        // Validar que el username no esté vacío
        if (empty($request->username) || trim($request->username) === '') {
            return response()->json([
                'res' => 'no',
                'message' => 'Username vacío o inválido'
            ]);
        }
        
        $sql = "SELECT DISTINCT u.roles FROM users u where u.username = ?";
        
        $data = DB::select($sql, [$request->username]); 

        // Validar que la consulta haya devuelto resultados
        if (empty($data) || !isset($data[0])) {
            return response()->json([
                'res' => 'no',
                'message' => 'Usuario no encontrado'
            ]);
        }

        // Verificar que el primer resultado tenga la propiedad 'roles'
        if (!isset($data[0]->roles)) {
            return response()->json([
                'res' => 'no',
                'message' => 'Usuario sin roles asignados'
            ]);
        }

        // Obtener los roles (pueden ser un JSON string o un array)
        $roles = $data[0]->roles;
        
        // Si es un string JSON, decodificarlo
        if (is_string($roles)) {
            $rolesArray = json_decode($roles, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($rolesArray)) {
                $roles = $rolesArray;
            } else {
                // Si no es JSON válido, tratarlo como string único
                $roles = [$roles];
            }
        }
        
        // Asegurar que sea un array
        if (!is_array($roles)) {
            $roles = [$roles];
        }
        
        // Buscar el rol ROLE_USUARIO_EMPRESA
        foreach ($roles as $value) {
            if ($value === "ROLE_USUARIO_EMPRESA" || (is_string($value) && strpos($value, "ROLE_USUARIO_EMPRESA") !== false)) {
                $encontro=1;
                break;
            }
        }
       
        if ($encontro){
            $res=array("res"=>"si");
        }else{
            $res=array("res"=>"no");
        }
        
        return response()->json($res);
    }

}
