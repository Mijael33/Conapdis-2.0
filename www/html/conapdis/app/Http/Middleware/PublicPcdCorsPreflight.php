<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Responde preflight CORS solo si Origin está en alguna allowlist de clientes.
 */
class PublicPcdCorsPreflight
{
    public function handle(Request $request, Closure $next): Response
    {
        if (strtoupper($request->getMethod()) !== 'OPTIONS') {
            return $next($request);
        }

        $origin = (string) $request->headers->get('Origin', '');
        if ($origin === '' || !$this->isAllowedOrigin($origin)) {
            return response()->json(['error' => 'no_autorizado'], 403);
        }

        return response()->noContent(204)->withHeaders([
            'Access-Control-Allow-Origin' => $origin,
            'Access-Control-Allow-Methods' => 'POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, X-Conapdis-Client-Key, Accept',
            'Access-Control-Max-Age' => '600',
            'Vary' => 'Origin',
            'Cache-Control' => 'no-store',
        ]);
    }

    private function isAllowedOrigin(string $origin): bool
    {
        $testMode = (bool) config('public_pcd_verify.test_mode', false);
        $origin = rtrim(strtolower($origin), '/');
        $clients = config('public_pcd_verify.clients', []);
        if (!is_array($clients)) {
            return false;
        }

        foreach ($clients as $cfg) {
            if (!is_array($cfg)) {
                continue;
            }
            foreach (($cfg['origins'] ?? []) as $allowed) {
                $allowedRaw = trim((string) $allowed);
                if ($testMode && $allowedRaw === '*') {
                    return true;
                }
                $allowed = rtrim(strtolower($allowedRaw), '/');
                if ($allowed !== '' && $allowed !== '*' && hash_equals($allowed, $origin)) {
                    return true;
                }
            }
        }

        return false;
    }
}
