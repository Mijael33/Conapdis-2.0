<?php

/**
 * Verificación pública de certificación PCD (páginas institucionales externas).
 *
 * Clientes: JSON en PUBLIC_PCD_CLIENTS_JSON
 *
 * Modo prueba temporal (PUBLIC_PCD_TEST_MODE=true):
 * - Permite origins: ["*"] (cualquier Origin) para pruebas sin dominio final.
 * - Desactivar CAPTCHA con PUBLIC_PCD_CAPTCHA_REQUIRED=false y DRIVER=disabled.
 * - NO dejar esto activo de forma permanente en producción.
 */
$clientsJson = env('PUBLIC_PCD_CLIENTS_JSON', '{}');
$clients = json_decode($clientsJson, true);
if (!is_array($clients)) {
    $clients = [];
}

return [

    'enabled' => (bool) env('PUBLIC_PCD_VERIFY_ENABLED', true),

    /*
    | Modo prueba temporal: permite origins ["*"] y relaja CORS.
    | Debe ser false cuando ya tengan dominio + CAPTCHA.
    */
    'test_mode' => (bool) env('PUBLIC_PCD_TEST_MODE', false),

    'require_vigente' => (bool) env('PUBLIC_PCD_REQUIRE_VIGENTE', true),

    /*
    | CAPTCHA: recaptcha | turnstile | disabled
    */
    'captcha_driver' => env('PUBLIC_PCD_CAPTCHA_DRIVER', 'recaptcha'),
    'captcha_required' => (bool) env('PUBLIC_PCD_CAPTCHA_REQUIRED', true),

    'recaptcha' => [
        'secret' => env('PUBLIC_PCD_RECAPTCHA_SECRET'),
        'min_score' => (float) env('PUBLIC_PCD_RECAPTCHA_MIN_SCORE', 0.5),
        'verify_url' => 'https://www.google.com/recaptcha/api/siteverify',
    ],

    'turnstile' => [
        'secret' => env('PUBLIC_PCD_TURNSTILE_SECRET'),
        'verify_url' => 'https://challenges.cloudflare.com/turnstile/v0/siteverify',
    ],

    'rate_limit' => [
        'ip_per_minute' => (int) env('PUBLIC_PCD_RL_IP_PER_MINUTE', 5),
        'key_per_minute' => (int) env('PUBLIC_PCD_RL_KEY_PER_MINUTE', 30),
        'cedula_per_hour' => (int) env('PUBLIC_PCD_RL_CEDULA_PER_HOUR', 3),
    ],

    'timing_pad_min_ms' => (int) env('PUBLIC_PCD_TIMING_PAD_MIN_MS', 80),
    'timing_pad_max_ms' => (int) env('PUBLIC_PCD_TIMING_PAD_MAX_MS', 180),

    'clients' => $clients,
];
