<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Support\Facades\Gate;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\QueryException;
use PDOException;

class AuthGates
{
    public function handle($request, Closure $next)
    {
        try {
            // Intentar obtener el usuario autenticado
            // Si hay error de conexión a la BD, auth()->user() puede lanzar excepción
            try {
                $user = auth()->user();
            } catch (QueryException $e) {
                // Si hay error de conexión al obtener el usuario, continuar sin definir gates
                \Log::warning('Error de conexión al obtener usuario en AuthGates: ' . $e->getMessage());
                return $next($request);
            } catch (PDOException $e) {
                // Si hay error PDO al obtener el usuario, continuar sin definir gates
                \Log::warning('Error PDO al obtener usuario en AuthGates: ' . $e->getMessage());
                return $next($request);
            }
            
            if (!$user) {
                return $next($request);
            }

            // Si el usuario no tiene rol asignado, continuar sin definir gates
            $roleId = $user->role_id ?? null;
            if (!$roleId) {
                return $next($request);
            }

            // Buscar el rol con sus permisos; si no existe o no tiene permisos, continuar
            // Capturar errores de conexión a la base de datos
            try {
                $role = Role::with('permissions')->find($roleId);
            } catch (QueryException $e) {
                // Si hay error de conexión a la BD, continuar sin definir gates
                // Log del error pero no interrumpir el flujo de la aplicación
                \Log::warning('Error de conexión a la base de datos en AuthGates: ' . $e->getMessage());
                return $next($request);
            } catch (PDOException $e) {
                // Si hay error PDO (conexión), continuar sin definir gates
                \Log::warning('Error PDO en AuthGates: ' . $e->getMessage());
                return $next($request);
            }

            if (!$role || !$role->permissions || $role->permissions->isEmpty()) {
                return $next($request);
            }

            $permissionsArray = [];
            foreach ($role->permissions as $permission) {
                $permissionsArray[$permission->title][] = $role->id;
            }

            foreach ($permissionsArray as $title => $arrRole) {
                Gate::define($title, function ($user) use ($role) {
                    return ((int) $user->role_id === (int) $role->id);
                });
            }
        } catch (QueryException $e) {
            // Capturar cualquier error de consulta a la BD y continuar
            \Log::warning('Error de consulta en AuthGates: ' . $e->getMessage());
            return $next($request);
        } catch (PDOException $e) {
            // Capturar cualquier error PDO y continuar
            \Log::warning('Error PDO en AuthGates: ' . $e->getMessage());
            return $next($request);
        } catch (\Exception $e) {
            // Capturar cualquier otro error inesperado y continuar
            \Log::warning('Error inesperado en AuthGates: ' . $e->getMessage());
            return $next($request);
        }

        return $next($request);
    }
}
