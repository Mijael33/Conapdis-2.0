<?php

namespace App\Services\PublicPcd;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CaptchaVerifier
{
    public function verify(?string $token, string $remoteIp): bool
    {
        $required = (bool) config('public_pcd_verify.captcha_required', true);
        $driver = strtolower((string) config('public_pcd_verify.captcha_driver', 'recaptcha'));

        if (!$required || $driver === 'disabled') {
            return true;
        }

        if ($token === null || trim($token) === '') {
            return false;
        }

        try {
            return match ($driver) {
                'turnstile' => $this->verifyTurnstile($token, $remoteIp),
                'recaptcha' => $this->verifyRecaptcha($token, $remoteIp),
                default => false,
            };
        } catch (\Throwable $e) {
            Log::warning('public_pcd_verify.captcha_error', [
                'driver' => $driver,
                'message' => $e->getMessage(),
            ]);

            return false;
        }
    }

    private function verifyRecaptcha(string $token, string $remoteIp): bool
    {
        $secret = config('public_pcd_verify.recaptcha.secret');
        if (!$secret) {
            Log::error('public_pcd_verify.recaptcha_secret_missing');
            return false;
        }

        $response = Http::asForm()
            ->timeout(5)
            ->post(config('public_pcd_verify.recaptcha.verify_url'), [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $remoteIp,
            ]);

        if (!$response->ok()) {
            return false;
        }

        $payload = $response->json();
        if (!($payload['success'] ?? false)) {
            return false;
        }

        // reCAPTCHA v3 incluye score; v2 no.
        if (isset($payload['score'])) {
            $min = (float) config('public_pcd_verify.recaptcha.min_score', 0.5);
            if ((float) $payload['score'] < $min) {
                return false;
            }
        }

        return true;
    }

    private function verifyTurnstile(string $token, string $remoteIp): bool
    {
        $secret = config('public_pcd_verify.turnstile.secret');
        if (!$secret) {
            Log::error('public_pcd_verify.turnstile_secret_missing');
            return false;
        }

        $response = Http::asForm()
            ->timeout(5)
            ->post(config('public_pcd_verify.turnstile.verify_url'), [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $remoteIp,
            ]);

        if (!$response->ok()) {
            return false;
        }

        $payload = $response->json();

        return (bool) ($payload['success'] ?? false);
    }
}
