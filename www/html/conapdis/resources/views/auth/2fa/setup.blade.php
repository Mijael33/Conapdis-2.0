@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <img src="/images/logo_cuadrado.png" alt="Logo" height="160">
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="hero-2fa mb-4 p-4 p-md-5 text-white d-flex align-items-center gap-3">
                <div class="hero-icon" aria-hidden="true">
                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 1a5 5 0 00-5 5v3H6a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2v-8a2 2 0 00-2-2h-1V6a5 5 0 00-5-5zm-3 8V6a3 3 0 116 0v3H9z" fill="currentColor"/>
                    </svg>
                </div>
                <div>
                    <h1 class="h4 mb-1">Protege tu cuenta con 2FA</h1>
                    <p class="mb-0 opacity-85">Activa la verificación en dos pasos para mayor seguridad. Es rápido y recomendado.</p>
                </div>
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

            <div class="row g-4 align-items-stretch">
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white d-flex align-items-center gap-2">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" class="text-primary"><path d="M3 3h8v8H3V3zm10 0h8v4h-8V3zM3 13h4v8H3v-8zm6 0h4v8H9v-8zm6 4h8v4h-8v-4zm0-6h8v4h-8V11z"/></svg>
                            <strong>1) Escanea el código QR</strong>
                        </div>
                        <div class="card-body text-center">
                            <div class="d-inline-block p-3 rounded border bg-white mb-3">
                                {!! $qrImage !!}
                            </div>
                            <div class="small text-muted">Compatible con Google Authenticator, Microsoft/1Password, Authy y otros.</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" class="text-primary"><path d="M12 2a5 5 0 00-5 5v3H6a2 2 0 00-2 2v6a2 2 0 002 2h12a2 2 0 002-2v-6a2 2 0 00-2-2h-1V7a5 5 0 00-5-5z"/></svg>
                                <strong>2) O ingresa la clave manual</strong>
                            </div>
                            <span class="badge bg-primary-soft text-primary">Guárdala en lugar seguro</span>
                        </div>
                        <div class="card-body">
                            <label class="form-label">Clave secreta</label>
                            <div class="input-group mb-2">
                                <input id="secretInput" type="password" class="form-control" value="{{ $secret }}" readonly>
                                <button type="button" id="toggleSecret" class="btn btn-outline-secondary" aria-label="Mostrar/Ocultar">
                                    <span class="d-inline-flex align-items-center gap-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5C7 5 2.73 8.11 1 12c1.73 3.89 6 7 11 7s9.27-3.11 11-7c-1.73-3.89-6-7-11-7zm0 12a5 5 0 110-10 5 5 0 010 10z"/></svg> Mostrar</span>
                                </button>
                                <button type="button" id="copySecret" class="btn btn-primary" aria-label="Copiar">
                                    <span class="d-inline-flex align-items-center gap-1"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M16 1H4a2 2 0 00-2 2v12h2V3h12V1zm3 4H8a2 2 0 00-2 2v14a2 2 0 002 2h11a2 2 0 002-2V7a2 2 0 00-2-2zm0 16H8V7h11v14z"/></svg> Copiar</span>
                                </button>
                            </div>
                            <div class="form-text">Si tu app no permite escanear, copia esta clave y añádela manualmente.</div>

                            <hr class="my-4">
                            <div>
                                <div class="fw-semibold mb-2">Consejos:</div>
                                <ul class="small text-muted mb-0">
                                    <li>Activa la sincronización horaria del dispositivo para evitar códigos inválidos.</li>
                                    <li>No compartas tu clave; quien la tenga podrá generar códigos válidos.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <form method="POST" action="{{ route('2fa.setup.save') }}" autocomplete="off" class="row g-4 align-items-center">
                        @csrf
                        <div class="col-lg-7">
                            <label class="form-label">Código de 6 dígitos</label>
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
                            <div class="form-text">Introduce el código visible ahora mismo en tu app de autenticación.</div>
                        </div>
                        <div class="col-lg-5 d-flex flex-column flex-sm-row align-items-stretch gap-2">
                            <button type="submit" id="activateBtn" class="btn btn-primary btn-lg flex-grow-1" disabled>Activar 2FA</button>
                            <a href="{{ route('2fa.verify') }}" class="btn btn-outline-secondary btn-lg">Ya lo tengo activo</a>
                        </div>
                        <div class="col-12">
                            <div class="totp-timer d-inline-flex align-items-center gap-2 px-3 py-2 rounded">
                                <svg class="ring" width="32" height="32" viewBox="0 0 36 36" aria-hidden="true">
                                    <path class="ring-bg" d="M18 2.0845a15.9155 15.9155 0 1 1 0 31.831a15.9155 15.9155 0 1 1 0-31.831" fill="none" stroke-width="3"/>
                                    <path class="ring-fg" stroke="currentColor" stroke-width="3" fill="none" stroke-linecap="round" stroke-dasharray="100, 100" stroke-dashoffset="0" d="M18 2.0845a15.9155 15.9155 0 1 1 0 31.831a15.9155 15.9155 0 1 1 0-31.831"/>
                                </svg>
                                <span class="small"><strong>El código se renueva en <span id="totpSeconds">30</span>s</strong></span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="text-center text-muted small mt-3">Una vez activado, te pediremos el código 2FA cuando ingreses como presidenta.</div>
        </div>
    </div>
</div>

<style>
    :root { --accent: var(--bs-primary, #3b82f6); --accent-2: #9333ea; --accent-3: #06b6d4; --soft-bg: rgba(59, 130, 246, 0.1); }
    .card, .hero-2fa, .otp-digit, .totp-timer { border-radius: 16px !important; }
    .row.g-4 { position: relative; z-index: 2; }
    .card { background: #fff; overflow: hidden; box-shadow: 0 2px 16px rgba(0,0,0,0.06); }
    .card-header { background: #fff !important; z-index: 2; position: relative; }
    .container { position: relative; z-index: 1; }
    body, .container { background: #203961 !important; }
    .monospace { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace; letter-spacing: 0.15em; text-align: center; }
    .card svg { max-width: 100%; height: auto; }
    .input-group .btn { white-space: nowrap; }
    .badge.text-muted { color: #6c757d !important; }
    @media (max-width: 576px) { #activateBtn { font-size: 1rem; } }
    .bg-primary-soft { background: var(--soft-bg); }
    .hero-2fa { background: linear-gradient(135deg, var(--accent) 0%, var(--accent-3) 50%, var(--accent-2) 100%); box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    .hero-icon { background: rgba(255,255,255,0.15); border-radius: 10px; padding: 10px; display: inline-flex; }
    .otp-boxes { display: grid; grid-template-columns: repeat(6, minmax(40px, 1fr)); gap: 10px; max-width: 420px; }
    .otp-digit { text-align: center; font-size: 1.5rem; padding: .5rem 0; border: 2px solid #e5e7eb; border-radius: .5rem; outline: none; transition: border-color .2s, box-shadow .2s; }
    .otp-digit:focus { border-color: var(--accent); box-shadow: 0 0 0 .25rem rgba(59,130,246,.15); }
    .totp-timer { background: #f8fafc; border: 1px solid #e5e7eb; color: var(--accent); }
    .ring .ring-bg { stroke: #e5e7eb; }
    .ring .ring-fg { stroke: var(--accent); transform: rotate(-90deg); transform-origin: center; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const otpHidden = document.getElementById('otp');
    const activateBtn = document.getElementById('activateBtn');
    const digits = Array.from(document.querySelectorAll('.otp-digit'));
    const secretInput = document.getElementById('secretInput');
    const toggleBtn = document.getElementById('toggleSecret');
    const copyBtn = document.getElementById('copySecret');
    const totpSeconds = document.getElementById('totpSeconds');
    const ringFg = document.querySelector('.ring-fg');

    function updateHidden() {
        const val = digits.map(i => (i.value || '').replace(/\D+/g, '').slice(0,1)).join('');
        otpHidden.value = val;
        activateBtn.disabled = val.length !== 6;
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

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            if (secretInput.type === 'password') {
                secretInput.type = 'text';
                toggleBtn.textContent = 'Ocultar';
            } else {
                secretInput.type = 'password';
                toggleBtn.textContent = 'Mostrar';
            }
        });
    }

    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            let copied = false;
            // Intentar API moderna
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(secretInput.value).then(function() {
                    copyBtn.textContent = 'Copiado';
                    copied = true;
                    setTimeout(() => (copyBtn.textContent = 'Copiar'), 1500);
                }, function() {
                    fallbackCopy();
                });
            } else {
                fallbackCopy();
            }
            function fallbackCopy() {
                try {
                    secretInput.type = 'text';
                    secretInput.select();
                    document.execCommand('copy');
                    copyBtn.textContent = 'Copiado';
                    setTimeout(() => (copyBtn.textContent = 'Copiar'), 1500);
                    secretInput.type = 'password';
                } catch (e) {
                    copyBtn.textContent = 'Error';
                    setTimeout(() => (copyBtn.textContent = 'Copiar'), 1500);
                }
            }
        });
    }

    function startTotpTimer(period = 30) {
        let start = Date.now();
        function tick() {
            const now = Date.now();
            const elapsed = Math.floor((now - start)/1000);
            const remain = period - (elapsed % period);
            if (totpSeconds) totpSeconds.textContent = String(remain);
            const percent = (remain/period) * 100; // 0..100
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
