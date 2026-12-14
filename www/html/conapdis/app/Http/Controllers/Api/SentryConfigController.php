<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App as AppFacade;

class SentryConfigController
{
    /**
     * Return Sentry frontend configuration. Only enables in production.
     */
    public function __invoke(Request $request): JsonResponse
    {
    $isProd = AppFacade::environment('production');
    // Solo producción y solo SENTRY_LARAVEL_DSN
    $dsn = $isProd ? env('SENTRY_LARAVEL_DSN') : '';

        return response()->json([
            'enabled' => $isProd && !empty($dsn),
            'dsn' => $dsn,
            'environment' => $isProd ? 'legacy-angular-prod' : 'legacy-angular-local',
            'tracesSampleRate' => $isProd ? (float) (env('SENTRY_TRACES_SAMPLE_RATE', 0.0)) : 0.0,
            'replaysSessionSampleRate' => $isProd ? (float) (env('SENTRY_REPLAYS_SESSION_SAMPLE_RATE', 0.0)) : 0.0,
            'replaysOnErrorSampleRate' => $isProd ? (float) (env('SENTRY_REPLAYS_ON_ERROR_SAMPLE_RATE', 1.0)) : 0.0,
        ]);
    }
}
