<?php

namespace App\Http\Controllers\Api\V1\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublicPcdCertificationStatusRequest;
use App\Services\PublicPcd\CaptchaVerifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class PcdCertificationStatusController extends Controller
{
    public function __construct(private CaptchaVerifier $captchaVerifier)
    {
    }

    /**
     * Verifica si una cédula corresponde a una PCD certificada.
     * Respuesta mínima: { "certificado": true|false }
     */
    public function __invoke(PublicPcdCertificationStatusRequest $request): JsonResponse
    {
        $started = microtime(true);
        $client = $request->attributes->get('public_pcd_client', []);
        $clientId = (string) ($client['id'] ?? 'unknown');
        $ip = (string) $request->ip();
        $cedula = (string) $request->input('cedula');
        $cedulaHash = hash('sha256', $cedula);

        // Rate limits en capas (IP, cliente, cédula)
        $ipLimit = (int) config('public_pcd_verify.rate_limit.ip_per_minute', 5);
        $keyLimit = (int) config('public_pcd_verify.rate_limit.key_per_minute', 30);
        $cedulaLimit = (int) config('public_pcd_verify.rate_limit.cedula_per_hour', 3);

        $ipKey = 'pcd_pub:ip:' . sha1($ip);
        $clientKey = 'pcd_pub:client:' . sha1($clientId);
        $cedulaKey = 'pcd_pub:ced:' . $cedulaHash;

        if (RateLimiter::tooManyAttempts($ipKey, $ipLimit)
            || RateLimiter::tooManyAttempts($clientKey, $keyLimit)
            || RateLimiter::tooManyAttempts($cedulaKey, $cedulaLimit)
        ) {
            $this->audit($request, $clientId, $cedulaHash, false, 'rate_limited');
            $this->applyTimingPad($started);

            return response()->json([
                'certificado' => false,
                'error' => 'demasiados_intentos',
            ], Response::HTTP_TOO_MANY_REQUESTS);
        }

        RateLimiter::hit($ipKey, 60);
        RateLimiter::hit($clientKey, 60);
        RateLimiter::hit($cedulaKey, 3600);

        // CAPTCHA (verificado en backend aunque el front no lo haga bien)
        $captchaOk = $this->captchaVerifier->verify(
            $request->input('captcha_token'),
            $ip
        );

        if (!$captchaOk) {
            $this->audit($request, $clientId, $cedulaHash, false, 'captcha_failed');
            $this->applyTimingPad($started);

            return response()->json([
                'certificado' => false,
                'error' => 'captcha_invalido',
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $certificado = $this->isCertified($cedula);

        $this->audit($request, $clientId, $cedulaHash, $certificado, 'ok');
        $this->applyTimingPad($started);

        return response()->json([
            'certificado' => $certificado,
        ], Response::HTTP_OK);
    }

    /**
     * Preflight CORS para páginas externas.
     */
    public function options(): JsonResponse
    {
        return response()->json([], 204);
    }

    private function isCertified(string $cedula): bool
    {
        try {
            $query = DB::table('personas_discapacidades as pd')
                ->join('personas_certificadas as pc', 'pd.id', '=', 'pc.personas_discapacidad_id')
                ->where('pd.cedula', $cedula);

            // tipo_cedula es opcional informativo en el request; la cédula es el identificador de consulta.

            if (config('public_pcd_verify.require_vigente', true)) {
                $query->where(function ($q) {
                    $q->whereNull('pc.fecha_vencimiento')
                        ->orWhereDate('pc.fecha_vencimiento', '>=', now()->toDateString());
                });
            }

            // exists() no proyecta columnas sensibles
            return $query->exists();
        } catch (\Throwable $e) {
            Log::error('public_pcd_verify.query_error', [
                'message' => $e->getMessage(),
            ]);

            // Fallar cerrado: no certificado
            return false;
        }
    }

    private function applyTimingPad(float $started): void
    {
        $min = (int) config('public_pcd_verify.timing_pad_min_ms', 80);
        $max = (int) config('public_pcd_verify.timing_pad_max_ms', 180);
        if ($max < $min) {
            $max = $min;
        }

        $targetMs = random_int($min, $max);
        $elapsedMs = (microtime(true) - $started) * 1000;
        $remain = (int) round($targetMs - $elapsedMs);
        if ($remain > 0) {
            usleep($remain * 1000);
        }
    }

    private function audit($request, string $clientId, string $cedulaHash, bool $certificado, string $result): void
    {
        Log::info('public_pcd_verify.audit', [
            'client' => $clientId,
            'ip' => $request->ip(),
            'cedula_sha256' => $cedulaHash,
            'certificado' => $certificado,
            'result' => $result,
            'ua' => substr((string) $request->userAgent(), 0, 180),
        ]);
    }
}
