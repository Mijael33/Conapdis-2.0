<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Valida API key de cliente institucional y allowlist de Origin.
 * No confía en filtros del frontend externo.
 */
class EnsurePublicPcdClient
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!config('public_pcd_verify.enabled', true)) {
            return response()->json([
                'certificado' => false,
                'error' => 'servicio_no_disponible',
            ], 503);
        }

        $apiKey = (string) $request->header('X-Conapdis-Client-Key', '');
        if ($apiKey === '' || strlen($apiKey) < 16) {
            $this->denyLog($request, 'api_key_missing_or_short');
            return $this->unauthorized();
        }

        $client = $this->resolveClient($apiKey);
        if ($client === null) {
            $this->denyLog($request, 'api_key_invalid');
            return $this->unauthorized();
        }

        $origin = (string) $request->headers->get('Origin', '');
        $allowedOrigins = array_values(array_filter(array_map('strval', $client['origins'] ?? [])));
        $testMode = (bool) config('public_pcd_verify.test_mode', false);

        // Llamadas desde navegador siempre envían Origin: debe estar en allowlist
        // (salvo modo prueba con origins ["*"]).
        if ($origin !== '') {
            if (!$this->originAllowed($origin, $allowedOrigins, $testMode)) {
                $this->denyLog($request, 'origin_not_allowed', [
                    'origin' => $origin,
                    'client' => $client['id'] ?? null,
                    'test_mode' => $testMode,
                ]);
                return $this->unauthorized();
            }
        } elseif (!empty($allowedOrigins) && !$this->allowsAnyOrigin($allowedOrigins, $testMode)) {
            // Sin Origin = típico server-to-server / Postman. Permitido si la key es válida,
            // pero el Referer (si existe) también se valida contra allowlist.
            $referer = (string) $request->headers->get('Referer', '');
            if ($referer !== '') {
                $refererOrigin = $this->originFromUrl($referer);
                if ($refererOrigin && !$this->originAllowed($refererOrigin, $allowedOrigins, $testMode)) {
                    $this->denyLog($request, 'referer_not_allowed', [
                        'referer' => $refererOrigin,
                        'client' => $client['id'] ?? null,
                    ]);
                    return $this->unauthorized();
                }
            }
        }

        if ($testMode) {
            \Log::warning('public_pcd_verify.test_mode_active', [
                'client' => $client['id'] ?? null,
                'ip' => $request->ip(),
            ]);
        }

        $request->attributes->set('public_pcd_client', $client);

        /** @var Response $response */
        $response = $next($request);

        // CORS: allowlist normal, o eco de Origin en modo prueba con "*"
        if ($origin !== '' && $this->originAllowed($origin, $allowedOrigins, $testMode)) {
            $response->headers->set('Access-Control-Allow-Origin', $origin);
            $response->headers->set('Access-Control-Allow-Methods', 'POST, OPTIONS');
            $response->headers->set('Access-Control-Allow-Headers', 'Content-Type, X-Conapdis-Client-Key, Accept');
            $response->headers->set('Vary', 'Origin');
            $response->headers->set('Access-Control-Max-Age', '600');
        }

        // Evitar cacheo de respuestas de verificación
        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }

    /**
     * @return array{id:string,name:string,origins:array}|null
     */
    private function resolveClient(string $apiKey): ?array
    {
        $clients = config('public_pcd_verify.clients', []);
        if (!is_array($clients) || $clients === []) {
            return null;
        }

        foreach ($clients as $id => $cfg) {
            if (!is_array($cfg)) {
                continue;
            }
            $configuredKey = (string) ($cfg['key'] ?? '');
            if ($configuredKey === '') {
                continue;
            }
            if (hash_equals($configuredKey, $apiKey)) {
                return [
                    'id' => (string) $id,
                    'name' => (string) ($cfg['name'] ?? $id),
                    'origins' => array_values(array_filter(array_map('strval', $cfg['origins'] ?? []))),
                ];
            }
        }

        return null;
    }

    private function allowsAnyOrigin(array $allowedOrigins, bool $testMode): bool
    {
        if (!$testMode) {
            return false;
        }

        foreach ($allowedOrigins as $allowed) {
            if (trim((string) $allowed) === '*') {
                return true;
            }
        }

        return false;
    }

    private function originAllowed(string $origin, array $allowedOrigins, bool $testMode = false): bool
    {
        if ($this->allowsAnyOrigin($allowedOrigins, $testMode)) {
            return true;
        }

        $origin = rtrim(strtolower($origin), '/');
        foreach ($allowedOrigins as $allowed) {
            $allowed = rtrim(strtolower((string) $allowed), '/');
            if ($allowed === '*' || $allowed === '') {
                continue;
            }
            if (hash_equals($allowed, $origin)) {
                return true;
            }
        }

        return false;
    }

    private function originFromUrl(string $url): ?string
    {
        $parts = parse_url($url);
        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return null;
        }
        $origin = strtolower($parts['scheme'] . '://' . $parts['host']);
        if (!empty($parts['port'])) {
            $origin .= ':' . $parts['port'];
        }

        return $origin;
    }

    private function unauthorized(): Response
    {
        return response()->json([
            'certificado' => false,
            'error' => 'no_autorizado',
        ], 401);
    }

    private function denyLog(Request $request, string $reason, array $extra = []): void
    {
        \Log::warning('public_pcd_verify.denied', array_merge([
            'reason' => $reason,
            'ip' => $request->ip(),
            'ua' => substr((string) $request->userAgent(), 0, 180),
        ], $extra));
    }
}
