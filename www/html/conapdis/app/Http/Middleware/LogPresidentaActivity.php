<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PresidentaActivityLog;

class LogPresidentaActivity
{
    private function isPresidenta($user): bool
    {
        if (!$user) return false;
        // 1) Spatie roles relation
        if (method_exists($user, 'roles')) {
            try {
                if ($user->roles()->where('name', 'presidenta')->exists()) {
                    return true;
                }
            } catch (\Throwable $e) {}
        }
        // 2) Custom role relation
        if (method_exists($user, 'role')) {
            try {
                $roleObj = $user->relationLoaded('role') ? $user->role : $user->role()->first();
                if ($roleObj) {
                    $roleName = strtolower((string) ($roleObj->name ?? $roleObj->title ?? ''));
                    if ($roleName === 'presidenta') return true;
                }
            } catch (\Throwable $e) {}
        }
        // 3) Attribute fallback
        if (isset($user->roles)) {
            $attr = $user->roles;
            if (is_array($attr)) {
                $lower = array_map(fn($r) => strtolower((string) $r), $attr);
                return in_array('presidenta', $lower, true);
            } elseif (is_string($attr)) {
                $decoded = json_decode($attr, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $lower = array_map(fn($r) => strtolower((string) $r), $decoded);
                    return in_array('presidenta', $lower, true);
                }
                return stripos($attr, 'presidenta') !== false;
            }
        }
        return false;
    }

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if (Auth::check()) {
            $user = Auth::user();
            if ($this->isPresidenta($user)) {
                try {
                    $payload = $request->except([
                        'password', 'password_confirmation', '_token', '_method', 'otp'
                    ]);
                    // Limitar tamaño
                    $payloadJson = json_encode($payload, JSON_UNESCAPED_UNICODE);
                    if (strlen($payloadJson) > 4000) {
                        $payloadJson = substr($payloadJson, 0, 4000) . '...TRUNCATED';
                    }

                    PresidentaActivityLog::create([
                        'user_id'     => $user->id,
                        'method'      => $request->method(),
                        'route_name'  => optional($request->route())->getName(),
                        'url'         => $request->fullUrl(),
                        'ip'          => $request->ip(),
                        'user_agent'  => substr((string)$request->userAgent(), 0, 500),
                        'payload'     => $payloadJson,
                        'status_code' => method_exists($response, 'getStatusCode') ? $response->getStatusCode() : null,
                    ]);
                } catch (\Throwable $e) {
                    // Evitar romper flujo si falla el logging
                    \Log::warning('Fallo logging presidenta: '.$e->getMessage());
                }
            }
        }

        return $response;
    }
}
