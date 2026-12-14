<?php

namespace Eulehdd\Bancamiga;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

/**
 * Servicio básico Bancamiga para interacción con la pasarela.
 * Extiende según necesidades reales: endpoints, autenticación, etc.
 */
class BancamigaService
{
    /**
     * Ejemplo de lectura de config vía helper setting (si existe) o config normal.
     */
    protected function getToken(): ?string
    {
        // Si tu proyecto tiene el helper setting() se puede usar, caso contrario config('bancamiga.api_token')
        if (function_exists('setting')) {
            return setting('bancamiga.api_token', config('bancamiga.api_token'));
        }
        return config('bancamiga.api_token');
    }

    /**
     * Ping simple para verificar wiring.
     */
    public function ping(): array
    {
        return [
            'ok' => true,
            'timestamp' => now()->toDateTimeString(),
            'token_present' => !empty($this->getToken()),
        ];
    }

    /**
     * Placeholder para una llamada a API real.
     */
    public function ejemploOperacion(array $payload): array
    {
        Log::info('BancamigaService ejemploOperacion', $payload);
        // Implementar lógica real con Http::post(...) si hay endpoint
        return [
            'ok' => true,
            'echo' => $payload,
        ];
    }
}
