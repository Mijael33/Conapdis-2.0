<?php

namespace App\Http\Controllers\Admin;

use Gate;
use update;
use App\Models\Role;
use App\Models\User;
use App\Models\State;
use App\Models\Parish;
use App\Models\Country;
use App\Models\Position;
use App\Helpers\Paginate;
use App\Helpers\Utilities;
use App\Helpers\FileUpload;
use App\Models\Municipality;
use Illuminate\Http\Request;
use App\Models\InspeccionUnit;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\Admin\UserResource;
use App\Http\Requests\MassDestroyUserRequest;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Module;
use App\Models\Modulo;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UsersController extends Controller
{
    protected $_table = "users";
    protected $_module = "admin/users";
    protected $_model = User::class;
    protected $_title = "Usuarios del Sistema";

    public function __construct()
    {
        parent::__construct();
    }
    public function index(Request $request)
    {
        if (\request()->ajax()) {

            $role = Utilities::roleConect();

            if (Utilities::userIsRole('super_admin')) {

                $paginate = Paginate::get($this->_model, $request, $this->_table, ['role', 'country', 'state', 'municipality', 'position', 'parishe', 'modulo']);


                return response()->json($paginate);
            }

            $moduloId = explode(',', $role->modulo_id);

            $paginate = Paginate::get(
                $this->_model,
                $request,
                $this->_table,
                ['role', 'country', 'state', 'municipality', 'position', 'parishe', 'modulo'],
                function ($query) use ($moduloId) {
                    return $query->where('modulo_id', $moduloId);
                }
            );

            return response()->json($paginate);

            // return response()->json($paginate);
        }
        return view(strtolower($this->_module . "." . __FUNCTION__));
    }

    public function create()
    {
        //abort_if(Gate::denies('user_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $currentUser = Auth::user();
        $currentRole = $currentUser->role;

        // Si es super_admin, obtener todos los roles
    if (Utilities::userIsRole('super_admin', $currentUser)) {
            // Super Admin: ver todos los roles excepto user_empresa
            $roles = Role::where('slug', '!=', 'user_empresa')
                ->orderBy('title', 'asc')
                ->pluck('title', 'id');
        } else {
            // No Super Admin: ocultar 'presidenta' y filtrar por módulo
            $roles = Role::where('slug', '!=', 'user_empresa')
                ->where('slug', '!=', 'presidenta')
                ->where('modulo_id', $currentUser->modulo_id)
                ->orderBy('title', 'asc')
                ->pluck('title', 'id');
        }

        $countries = Country::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::where('pais_id', 1)->orderBy('nombre', 'asc')->pluck('nombre', 'id');

        $municipalities = Municipality::orderBy('nombre', 'asc')->pluck('nombre', 'id');

        $positions = Position::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parishes = Parish::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $inspectionUnit = InspeccionUnit::pluck('name', 'id');

        // Si es super_admin, obtener todos los módulos
    if (Utilities::userIsRole('super_admin', $currentUser)) {
            $modules = Modulo::orderBy('name', 'asc')->pluck('name', 'id');
        } else {
            $modules = null;
        }

        // Verificar si el usuario pertenece al módulo de fiscalización
        $isFiscalizacion = $currentUser->modulo_id == 4; // Asumiendo que 4 es el ID del módulo de fiscalización

        return view('admin.users.create', compact(
            'countries',
            'municipalities',
            'parishes',
            'positions',
            'roles',
            'states',
            'inspectionUnit',
            'modules',
            'currentRole',
            'isFiscalizacion'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $currentRole = $user->role;

        // Determinar el módulo_id basado en el rol
        $modulo_id = Utilities::userIsRole('super_admin', $user)
            ? $request->modulo_id
            : $user->modulo_id;

        // Validación: solo Super Admin puede asignar Presidenta y debe ser única activa
        $selectedRoleId = (int) ($request['roles'] ?? 0);
        $presidentaRole = Role::where('slug', 'presidenta')->first();
        if ($presidentaRole && $selectedRoleId === (int) $presidentaRole->id) {
            if (!Utilities::userIsRole('super_admin', $user)) {
                return back()->withErrors(['roles' => 'Solo el Super Admin puede asignar el rol Presidenta.']);
            }
            $exists = DB::table('fos_user')
                ->where('role_id', $presidentaRole->id)
                ->where('enabled', 1)
                ->whereNull('deleted_at')
                ->exists();
            if ($exists) {
                return back()->withErrors(['roles' => 'Ya existe una usuaria activa con el rol Presidenta.']);
            }
        }

        // Determinar contraseña
        // - En entornos de desarrollo ('local' o 'development'): usar "123456"
        // - En otros: usar la provista o generar una segura
        $isDev = app()->environment('local', 'development');
        $plainPassword = $isDev
            ? '123456'
            : ($request->filled('password') ? (string) $request->password : $this->generarPassword());
        $hashedPassword = app('hash')->needsRehash($plainPassword) ? Hash::make($plainPassword) : $plainPassword;

        // Canonical del email
        $emailCanonical = Str::lower((string) $request->email);
        $email = (string) $request->email;
        
        // Verificar si el email ya existe (verificar tanto email como email_canonical)
        $emailExists = DB::table('fos_user')
            ->where(function($query) use ($email, $emailCanonical) {
                $query->where('email', $email)
                      ->orWhere('email_canonical', $emailCanonical);
            })
            ->whereNull('deleted_at')
            ->exists();
        
        if ($emailExists) {
            return back()->withErrors(['email' => 'El correo electrónico ya está registrado. Por favor, use otro correo.'])->withInput();
        }
        
        // Verificar si el username_canonical ya existe y generar uno único si es necesario
        $usernameCanonical = $emailCanonical;
        $counter = 1;
        while (DB::table('fos_user')->where('username_canonical', $usernameCanonical)->whereNull('deleted_at')->exists()) {
            $usernameCanonical = $emailCanonical . $counter;
            $counter++;
        }

        try {
            $newId = DB::table('fos_user')->insertGetId([
            "first_name"                    => $request->first_name,
            "last_name"                     => $request->last_name,
            "email"                         => $request->email,
            "cedula"                        => $request->cedula,
            //"roles"                         => $request->roles,                  
            "position_id"                   => $request->position_id,
            "id_estado"                     => $request->id_estado,
            "municipality_id"               => $request->municipality_id,
            "parishe_id"                    => $request->parishe_id,
            "colour"                        => $request->colour,
            "providence_administrative"     => $request->providence_administrative,
            "providence_date"               => $request->providence_date,
            "telefono"                      => $request->telefono,
            "inspection_unit_id"            => $request->inspection_unit_id,
            "country_id"                    => 1,
            "role_id"                       => $request['roles'],
            "roles"                         => 'NULL',
            "modulo_id"                     => $modulo_id,
            "enabled"                       => 1,
            "username"                      => $request->email,
            "username_canonical"            => $usernameCanonical,
            "email_canonical"               => $emailCanonical,
            "password"                      => $hashedPassword,
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            // Capturar específicamente errores de duplicado
            if ($e->getCode() == 23000 && (strpos($e->getMessage(), 'Duplicate entry') !== false || strpos($e->getMessage(), 'UNIQ_957A6479A0D96FBF') !== false)) {
                return back()->withErrors(['email' => 'El correo electrónico ya está registrado. Por favor, use otro correo.'])->withInput();
            }
            throw $e; // Re-lanzar si no es un error de duplicado
        }

        // Persistir configuración global de Presidenta
        if ($presidentaRole && $selectedRoleId === (int) $presidentaRole->id) {
            Utilities::set('presidenta_user_id', (string) $newId);
        }

        // Enviar correo con credenciales (si el usuario tiene email)
        if (!empty($request->email)) {
            try {
                $loginUrl = rtrim(config('app.vue_frontend_url', 'http://localhost:8080'), '/') . '/login';
                $toName = trim(($request->first_name ?? '') . ' ' . ($request->last_name ?? '')) ?: $request->email;
                Mail::send('emails.users.credentials', [
                    'name' => $toName,
                    'email' => $request->email,
                    'password' => $plainPassword,
                    'loginUrl' => $loginUrl,
                ], function ($message) use ($request) {
                    $message->to($request->email)
                            ->subject('Credenciales de acceso - CONAPDIS');
                });
            } catch (\Throwable $e) {
                // No interrumpir el flujo si el correo falla; mostrar aviso
                return redirect()->route('admin.users.index')
                    ->with('error', 'Usuario creado, pero no se pudo enviar el correo de credenciales: ' . $e->getMessage());
            }
        }

        return redirect()->route('admin.users.index')
            ->with('status', 'Usuario creado y credenciales enviadas a ' . ($request->email ?? '')); 
    }

    private function generarPassword()
    {
        // Genera una contraseña segura (12 chars) con letras, números y símbolos básicos
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789@#$%';
        $len = strlen($alphabet) - 1;
        $pass = '';
        for ($i = 0; $i < 12; $i++) {
            $pass .= $alphabet[random_int(0, $len)];
        }
        return $pass;
    }

    public function edit(User $user)
    {
        //abort_if(Gate::denies('user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $currentUser = Auth::user();
        $currentRole = $currentUser->role;

        // Si es super_admin, obtener todos los roles
    if (Utilities::userIsRole('super_admin', $currentUser)) {
            // Super Admin: ver todos los roles excepto user_empresa
            $roles = Role::where('slug', '!=', 'user_empresa')
                ->orderBy('title', 'asc')
                ->pluck('title', 'id');
        } else {
            // No Super Admin: ocultar 'presidenta' y filtrar por módulo
            $roles = Role::where('slug', '!=', 'user_empresa')
                ->where('slug', '!=', 'presidenta')
                ->where('modulo_id', $currentUser->modulo_id)
                ->orderBy('title', 'asc')
                ->pluck('title', 'id');
        }

        $countries = Country::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $states = State::where('pais_id', 1)->orderBy('nombre', 'asc')->pluck('nombre', 'id');

        $municipalities = Municipality::orderBy('nombre', 'asc')->pluck('nombre', 'id');

        $positions = Position::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $parishes = Parish::orderBy('nombre', 'asc')->pluck('nombre', 'id')->prepend(trans('global.pleaseSelect'), '');

        $user->load('role', 'country', 'state', 'municipality', 'position', 'parishe');

        $inspectionUnit = InspeccionUnit::pluck('name', 'id');

        // Si es super_admin, obtener todos los módulos
    if (Utilities::userIsRole('super_admin', $currentUser)) {
            $modules = Modulo::orderBy('name', 'asc')->pluck('name', 'id');
        } else {
            $modules = null;
        }

        // Verificar si el usuario pertenece al módulo de fiscalización
        $isFiscalizacion = $currentUser->modulo_id == 4; // Asumiendo que 4 es el ID del módulo de fiscalización

        return view('admin.users.edit', compact(
            'countries',
            'municipalities',
            'parishes',
            'positions',
            'roles',
            'states',
            'user',
            'inspectionUnit',
            'modules',
            'currentRole',
            'isFiscalizacion'
        ));
    }

    public function update(Request $request, User $user)
    {
        $currentUser = Auth::user();
        $currentRole = $currentUser->role;

        // Determinar el módulo_id basado en el rol
        $modulo_id = Utilities::userIsRole('super_admin', $currentUser)
            ? $request->modulo_id
            : $currentUser->modulo_id;

        // Validación: solo Super Admin puede asignar Presidenta y debe ser única activa
        $selectedRoleId = (int) ($request['roles'] ?? 0);
        $presidentaRole = Role::where('slug', 'presidenta')->first();
        if ($presidentaRole && $selectedRoleId === (int) $presidentaRole->id) {
            if (!Utilities::userIsRole('super_admin', $currentUser)) {
                return back()->withErrors(['roles' => 'Solo el Super Admin puede asignar el rol Presidenta.']);
            }
            $exists = DB::table('fos_user')
                ->where('role_id', $presidentaRole->id)
                ->where('enabled', 1)
                ->whereNull('deleted_at')
                ->where('id', '!=', $user->id)
                ->exists();
            if ($exists) {
                return back()->withErrors(['roles' => 'Ya existe una usuaria activa con el rol Presidenta.']);
            }
        }

        DB::table('fos_user')
            ->where('id', $user->id)
            ->update([
                "first_name"                    => $request->first_name,
                "last_name"                     => $request->last_name,
                "email"                         => $request->email,
                "cedula"                        => $request->cedula,
                "roles"                         => $request->roles,
                "position_id"                   => $request->position_id,
                "id_estado"                     => $request->id_estado,
                "municipality_id"               => $request->municipality_id,
                "parishe_id"                    => $request->parishe_id,
                "colour"                        => $request->colour,
                "providence_administrative"     => $request->providence_administrative,
                "providence_date"               => $request->providence_date,
                "telefono"                      => $request->telefono,
                "inspection_unit_id"            => $request->inspection_unit_id,
                "country_id"                    => 1,
                "role_id"                       => $request['roles'],
                "modulo_id"                     => $modulo_id,
                "roles"                         => 'NULL',
                /* "enabled"                       => 1,
            "username"                      => $request->first_name, */
                /*  "username_canonical"            => $request->first_name.rand(1,100),
            "email_canonical"               => $request->email.rand(1,100),  */
            ]);

        // Persistir/limpiar configuración de Presidenta
        if ($presidentaRole) {
            if ($selectedRoleId === (int) $presidentaRole->id && (int)($request->enabled ?? 1) === 1) {
                Utilities::set('presidenta_user_id', (string) $user->id);
            } else {
                $currentSetting = Utilities::get('presidenta_user_id');
                if ((int)$currentSetting === (int)$user->id) {
                    Utilities::set('presidenta_user_id', '');
                }
            }
        }


        return redirect()->route('admin.users.index');
    }

    public function show(User $user)
    {
        abort_if(Gate::denies('user_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user->load('role', 'country', 'state', 'municipality', 'position', 'parishe', 'userUserAlerts');

        return view('admin.users.show', compact('user'));
    }

    public function destroy(User $user)
    {
        abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $user->delete();

        return back();
    }

    public function massDestroy(MassDestroyUserRequest $request)
    {
        User::whereIn('id', request('ids'))->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function addFirma(Request $request)
    {
        $file = FileUpload::store($request->firma, 'firmas');
        $user = User::find($request->user_id);

        if ($user->signature_path) {
            FileUpload::deleteSignature($user->signature_path);
        }

        $user->signature_path = $file["url"];
        $user->save();

        return response()->json($user);
    }

    /**
     * Impersonate a user (super_admin only).
     */
    public function impersonate(Request $request, User $user)
    {
        $currentUser = Auth::user();
        $currentRole = $currentUser->role;

        // Permitir solo a super_admin
        if (!$currentRole || $currentRole->slug !== 'super_admin') {
            abort(403, 'No autorizado');
        }

        // Evitar impersonar al mismo usuario
        if ($currentUser->id === $user->id) {
            return redirect()->back()->with('status', 'Ya estás en esta sesión.');
        }

        // Guardar usuario original si no existe en sesión
        if (!session()->has('impersonate_original_user')) {
            session([
                'impersonate_original_user' => $currentUser->id,
                'impersonate_original_name' => trim(($currentUser->first_name ?? '').' '.($currentUser->last_name ?? '')) ?: ($currentUser->email ?? 'Usuario')
            ]);
        }

        // Guardar a quién estamos impersonando (opcional)
        session(['impersonating_user_id' => $user->id]);
    // Guardar a dónde volver al salir de impersonación (users index por requerimiento)
    session(['impersonate_return_to' => route('admin.users.index')]);

        // Iniciar sesión como el usuario objetivo
        Auth::loginUsingId($user->id);

        // Audit log
        try {
            AuditLog::create([
                'description' => 'impersonation_started',
                'subject_id' => $user->id,
                'subject_type' => 'user',
                'user_id' => $currentUser->id,
                'properties' => [
                    'original_user' => [
                        'id' => $currentUser->id,
                        'email' => $currentUser->email,
                        'name' => trim(($currentUser->first_name ?? '').' '.($currentUser->last_name ?? ''))
                    ],
                    'target_user' => [
                        'id' => $user->id,
                        'email' => $user->email,
                        'name' => trim(($user->first_name ?? '').' '.($user->last_name ?? ''))
                    ],
                ],
                'host' => $request->ip(),
            ]);
        } catch (\Throwable $t) {
            // noop
        }

        return redirect()->route('admin.home')->with('status', 'Estás navegando como '.$user->first_name.' '.$user->last_name.'.');
    }

    /**
     * Impersonate a user in the Vue.js frontend (super_admin only).
     * Generates a one-time token, stores it in cache, and redirects to the Vue SPA.
     */
    public function impersonateVue(Request $request, User $user)
    {
        $currentUser = Auth::user();
        $currentRole = $currentUser->role;

        if (!$currentRole || $currentRole->slug !== 'super_admin') {
            abort(403, 'No autorizado');
        }

        // Generar token Sanctum para el usuario objetivo
        $sanctumToken = $user->createToken('impersonate-token')->plainTextToken;

        // Crear código de un solo uso (60 segundos de vida)
        $oneTimeCode = bin2hex(random_bytes(32));
        \Cache::put("impersonate_code:{$oneTimeCode}", [
            'sanctum_token' => $sanctumToken,
            'user_id'       => $user->id,
            'issued_by'     => $currentUser->id,
            'admin_url'     => url('/admin/users'),
        ], now()->addSeconds(60));

        // Audit log
        try {
            AuditLog::create([
                'description'  => 'impersonation_vue_started',
                'subject_id'   => $user->id,
                'subject_type' => 'user',
                'user_id'      => $currentUser->id,
                'properties'   => [
                    'original_user' => ['id' => $currentUser->id, 'email' => $currentUser->email],
                    'target_user'   => ['id' => $user->id, 'email' => $user->email],
                ],
                'host' => $request->ip(),
            ]);
        } catch (\Throwable $t) {
            // noop
        }

        $frontendUrl = rtrim(config('app.vue_frontend_url', 'http://localhost:8080'), '/');
        $targetUrl = $frontendUrl . '/?impersonate_code=' . $oneTimeCode;

        \Log::info('Impersonate Vue redirect', [
            'target_user' => $user->id,
            'frontend_url' => $frontendUrl,
            'full_url' => $targetUrl,
        ]);

        // Usar JS redirect para evitar que middleware Blade intercepte la redirección
        // Headers no-cache para que el navegador no sirva respuesta cacheada en intentos posteriores
        return response(
            '<html><head><meta http-equiv="Cache-Control" content="no-store"></head>'
            . '<body><p>Redirigiendo al frontend Vue...</p>'
            . '<script>window.location.replace(' . json_encode($targetUrl) . ');</script>'
            . '<noscript><a href="' . e($targetUrl) . '">Click aquí si no redirige</a></noscript>'
            . '</body></html>',
            200,
            [
                'Content-Type'  => 'text/html',
                'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
                'Pragma'        => 'no-cache',
                'Expires'       => '0',
            ]
        );
    }
}
