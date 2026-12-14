<?php

namespace App\Http\Middleware;

use App\Helpers\Utilities;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Ensure2FAIsVerified
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Solo aplica a rol 'presidenta'
        // Permitir desactivar 2FA globalmente desde settings
        $require2FA = Utilities::getBool('security.presidenta_2fa_required', true);
        if (!$require2FA) {
            return $next($request);
        }
        // NOTA: Evitamos hasRole() porque el atributo 'roles' en el modelo puede
        // sombrear la relación de Spatie y causar contains() sobre array.
        $isPresidenta = false;

        // 1) Intentar por relación de Spatie directamente vía consulta
        if (method_exists($user, 'roles')) {
            try {
                $isPresidenta = (bool) $user->roles()->where('name', 'presidenta')->exists();
            } catch (\Throwable $e) {
                $isPresidenta = false;
            }
        }

        // 2) Fallback: relación personalizada 'role' si existe
        if (!$isPresidenta && method_exists($user, 'role')) {
            try {
                $roleObj = $user->relationLoaded('role') ? $user->role : $user->role()->first();
                if ($roleObj) {
                    $roleName = strtolower((string) ($roleObj->name ?? $roleObj->title ?? ''));
                    $isPresidenta = ($roleName === 'presidenta');
                }
            } catch (\Throwable $e) {
                // ignore
            }
        }

        // 3) Fallback: atributo 'roles' (array/json/string)
        if (!$isPresidenta && isset($user->roles)) {
            $attr = $user->roles;
            if (is_array($attr)) {
                $lower = array_map(fn($r) => strtolower((string) $r), $attr);
                $isPresidenta = in_array('presidenta', $lower, true);
            } elseif (is_string($attr)) {
                $decoded = json_decode($attr, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $lower = array_map(fn($r) => strtolower((string) $r), $decoded);
                    $isPresidenta = in_array('presidenta', $lower, true);
                } else {
                    $isPresidenta = stripos($attr, 'presidenta') !== false;
                }
            }
        }

        if (!$isPresidenta) {
            return $next($request);
        }

        // Si todavía no ha configurado 2FA redirigir a setup
        if (!$user->google2fa_enabled || empty($user->google2fa_secret)) {
            if (!$request->routeIs('2fa.setup') && !$request->routeIs('2fa.setup.save')) {
                return redirect()->route('2fa.setup');
            }
            return $next($request);
        }

        // Ya configurado: verificar si la sesión actual pasó 2FA y no expiró
        $passedUserId = session('2fa_passed');
        $passedAt     = session('2fa_passed_at');
        $expired = true;
        if ($passedUserId === $user->id && $passedAt) {
            $expired = now()->diffInMinutes(\Carbon\Carbon::parse($passedAt)) >= 15; // 15 minutos
        }

        if (!$passedUserId || $passedUserId !== $user->id || $expired) {
            if ($expired) {
                session()->forget(['2fa_passed','2fa_passed_at']);
            }
            if (!$request->routeIs('2fa.verify') && !$request->routeIs('2fa.verify.check')) {
                return redirect()->route('2fa.verify');
            }
        }

        return $next($request);
    }
}
