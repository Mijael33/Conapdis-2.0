@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <img src="/images/logo_cuadrado.png" alt="Logo" height="160">
    </div>
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="hero-2fa mb-4 p-4 text-white text-center">
                <h1 class="h4 mb-1">Verificación de seguridad</h1>
                <p class="mb-0 opacity-85">Introduce el código de 6 dígitos de tu app autenticadora.</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="POST" action="{{ route('2fa.verify.check') }}" autocomplete="off" class="row g-3">
                        @csrf
                        <div class="col-12">
                            <label class="form-label">Código 2FA</label>
                            <div class="otp-boxes" role="group" aria-label="Ingresar código 2FA">
                                <input class="otp-digit" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="Dígito 1" autofocus>
                                <input class="otp-digit" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="Dígito 2">
                                <input class="otp-digit" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="Dígito 3">
                                <input class="otp-digit" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="Dígito 4">
                                <input class="otp-digit" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="Dígito 5">
                                <input class="otp-digit" type="text" inputmode="numeric" pattern="[0-9]*" maxlength="1" aria-label="Dígito 6">
                            </div>
                            <input type="hidden" name="otp" id="otp" required>
                            @error('otp')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            <div class="form-text">Los códigos expiran cada 30 segundos.</div>
                        </div>
                        <div class="col-12 d-grid gap-2">
                            <div class="totp-timer d-inline-flex align-items-center gap-2 px-3 py-2 rounded">
                                <svg class="ring" width="32" height="32" viewBox="0 0 36 36" aria-hidden="true">
                                    <path class="ring-bg" d="M18 2.0845a15.9155 15.9155 0 1 1 0 31.831a15.9155 15.9155 0 1 1 0-31.831" fill="none" stroke-width="3"/>
                                    <path class="ring-fg" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-dasharray="100, 100" stroke-dashoffset="0" d="M18 2.0845a15.9155 15.9155 0 1 1 0 31.831a15.9155 15.9155 0 1 1 0-31.831"/>
                                </svg>
                                <span class="small"><strong>Se renueva en <span id="totpSeconds">30</span>s</strong></span>
                            </div>
                            <button type="submit" id="verifyBtn" class="btn btn-success btn-lg" disabled>Verificar</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <a href="{{ route('2fa.setup') }}" class="small">¿No lo has activado? Configúralo</a>
                <form method="POST" action="{{ route('2fa.disable') }}" onsubmit="return confirm('¿Seguro que deseas desactivar 2FA?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Desactivar 2FA</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    :root { --accent: var(--bs-primary, #3b82f6); }
    .card, .hero-2fa, .otp-digit, .totp-timer { border-radius: 16px !important; }
    .monospace { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; letter-spacing: 0.15em; text-align: center; }
    .hero-2fa { background: linear-gradient(135deg, var(--accent) 0%, #06b6d4 50%, #9333ea 100%); box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    .otp-boxes { display: grid; grid-template-columns: repeat(6, minmax(40px, 1fr)); gap: 10px; }
    .otp-digit { text-align: center; font-size: 1.5rem; padding: .5rem 0; border: 2px solid #e5e7eb; border-radius: .5rem; outline: none; transition: border-color .2s, box-shadow .2s; }
    .otp-digit:focus { border-color: var(--accent); box-shadow: 0 0 0 .25rem rgba(59,130,246,.15); }
    .totp-timer { background: #f8fafc; border: 1px solid #e5e7eb; color: var(--accent); display: inline-flex; }
    .ring .ring-bg { stroke: #e5e7eb; }
    .ring .ring-fg { stroke: var(--accent); transform: rotate(-90deg); transform-origin: center; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const otpHidden = document.getElementById('otp');
    const verifyBtn = document.getElementById('verifyBtn');
    const digits = Array.from(document.querySelectorAll('.otp-digit'));
    const totpSeconds = document.getElementById('totpSeconds');
    const ringFg = document.querySelector('.ring-fg');

    function updateHidden() {
        const val = digits.map(i => (i.value || '').replace(/\D+/g, '').slice(0,1)).join('');
        otpHidden.value = val;
        verifyBtn.disabled = val.length !== 6;
    }

    digits.forEach((el, idx) => {
        el.addEventListener('input', (e) => {
            e.target.value = (e.target.value || '').replace(/\D+/g, '').slice(0,1);
            if (e.target.value && idx < digits.length - 1) digits[idx+1].focus();
            updateHidden();
        });
        el.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && idx > 0) {
                digits[idx-1].focus();
                digits[idx-1].value = '';
                updateHidden();
                e.preventDefault();
            }
        });
        el.addEventListener('paste', (e) => {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData('text') || '';
            const only = text.replace(/\D+/g, '').slice(0,6).split('');
            digits.forEach((d,i) => d.value = only[i] || '');
            const last = only.length ? Math.min(only.length-1, digits.length-1) : 0;
            digits[last].focus();
            updateHidden();
        });
    });

    function startTotpTimer(period = 30) {
        let start = Date.now();
        function tick() {
            const now = Date.now();
            const elapsed = Math.floor((now - start)/1000);
            const remain = period - (elapsed % period);
            if (totpSeconds) totpSeconds.textContent = String(remain);
            const percent = (remain/period) * 100;
            if (ringFg) ringFg.setAttribute('stroke-dashoffset', String(100 - percent));
            requestAnimationFrame(tick);
        }
        tick();
    }
    startTotpTimer(30);
    updateHidden();
});
</script>
@endsection
