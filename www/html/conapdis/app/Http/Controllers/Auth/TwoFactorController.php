<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use PragmaRX\Google2FAQRCode\Google2FA;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cache;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TwoFactorController extends Controller
{
    private function isPresidenta($user): bool
    {
        // 1) Intentar vía relación Spatie roles()
        if (method_exists($user, 'roles')) {
            try {
                if ($user->roles()->where('name', 'presidenta')->exists()) {
                    return true;
                }
            } catch (\Throwable $e) {}
        }

        // 2) Fallback relación 'role' (custom)
        if (method_exists($user, 'role')) {
            try {
                $roleObj = $user->relationLoaded('role') ? $user->role : $user->role()->first();
                if ($roleObj) {
                    $roleName = strtolower((string) ($roleObj->name ?? $roleObj->title ?? ''));
                    if ($roleName === 'presidenta') {
                        return true;
                    }
                }
            } catch (\Throwable $e) {}
        }

        // 3) Fallback atributo 'roles' (array/json/string)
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
    public function showSetup(Request $request)
    {
        $user = Auth::user();
        // Verificación robusta de rol 'presidenta' (evita hasRole() por conflicto con atributo roles)
        if (!$this->isPresidenta($user)) {
            return redirect()->route('admin.home');
        }

        if ($user->google2fa_enabled && $user->google2fa_secret) {
            return redirect()->route('2fa.verify');
        }

        $google2fa = app(Google2FA::class);
        $secret = $google2fa->generateSecretKey();

        // Guardamos secret temporal en cache hasta confirmar
        Cache::put('2fa_secret_'.$user->id, $secret, now()->addMinutes(10));

        // Intentar generar QR inline con google2fa-qrcode; si falta backend, usar simple-qrcode
        $company = config('app.name');
        $holder = $user->email ?? $user->username;
        try {
            $qrImage = $google2fa->getQRCodeInline($company, $holder, $secret);
        } catch (\PragmaRX\Google2FAQRCode\Exceptions\MissingQrCodeServiceException $e) {
            $qrUrl = $google2fa->getQRCodeUrl($company, $holder, $secret);
            $qrImage = QrCode::format('svg')->size(200)->generate($qrUrl);
        }

        return view('auth.2fa.setup', compact('secret', 'qrImage'));
    }

    public function saveSetup(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);
        $user = Auth::user();
    if (!$this->isPresidenta($user)) {
            return redirect()->route('admin.home');
        }

        $secret = Cache::get('2fa_secret_'.$user->id);
        if (!$secret) {
            return redirect()->route('2fa.setup')->withErrors('La sesión de configuración expiró, intente de nuevo.');
        }

        $google2fa = app(Google2FA::class);
        \Log::info('2FA DEBUG', [
            'secret' => $secret,
            'otp' => $request->otp,
            'server_time' => now()->toDateTimeString(),
            'user_id' => $user->id,
        ]);
        $valid = $google2fa->verifyKey($secret, $request->otp);
        if (!$valid) {
            return back()->withErrors(['otp' => 'Código inválido']);
        }

        $user->google2fa_secret = Crypt::encryptString($secret);
        $user->google2fa_enabled = true;
        $user->save();
        Cache::forget('2fa_secret_'.$user->id);

    session(['2fa_passed' => $user->id, '2fa_passed_at' => now()->toDateTimeString()]);

        return redirect()->route('admin.home')->with('status', 'Autenticación de dos factores activada.');
    }

    public function showVerify()
    {
        $user = Auth::user();
    if (!$this->isPresidenta($user)) {
            return redirect()->route('admin.home');
        }

        if (!$user->google2fa_enabled) {
            return redirect()->route('2fa.setup');
        }

        return view('auth.2fa.verify');
    }

    public function verify(Request $request)
    {
        $request->validate(['otp' => 'required|digits:6']);
        $user = Auth::user();

    if (!$this->isPresidenta($user)) {
            return redirect()->route('admin.home');
        }

        if (!$user->google2fa_enabled) {
            return redirect()->route('2fa.setup');
        }

        $secret = \Illuminate\Support\Facades\Crypt::decryptString($user->google2fa_secret);
        $google2fa = app(Google2FA::class);
        \Log::info('2FA VERIFY', [
            'secret' => $secret,
            'otp' => $request->otp,
            'server_time' => now()->toDateTimeString(),
            'user_id' => $user->id,
        ]);
        if (!$google2fa->verifyKey($secret, $request->otp)) {
            return back()->withErrors(['otp' => 'Código inválido']);
        }

    session(['2fa_passed' => $user->id, '2fa_passed_at' => now()->toDateTimeString()]);
        return redirect()->intended(route('admin.home'));
    }

    public function disable(Request $request)
    {
        $user = Auth::user();
    if (!$this->isPresidenta($user)) {
            abort(403);
        }
        $user->google2fa_secret = null;
        $user->google2fa_enabled = false;
        $user->save();
    session()->forget(['2fa_passed','2fa_passed_at']);
        return redirect()->route('admin.home')->with('status', '2FA desactivado');
    }
}
