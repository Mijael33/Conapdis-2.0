@extends('layouts.app')
@section('content')
<style>
    /* Login responsive tweaks: targets mobile, tablet and desktop */
    .login-logo { text-align: center; margin-bottom: 10px; }
    .login-logo img { height: 180px; max-width: 100%; width: auto; }

    .login-card { border-radius: 10px; padding: 20px; height: auto; max-width: 460px; margin: 0 auto; box-shadow: 0 6px 18px rgba(0,0,0,.08); }
    .login-card .card-body { padding: 1rem; }

    .login-card .form-control { height: 44px; }
    .login-card .btn { border-radius: 16px; font-weight: 700; }

    @media (max-width: 767.98px) {
        .login-logo img { height: 140px; }
        .login-card { max-width: 360px; padding: 16px; }
    }

    @media (min-width: 768px) and (max-width: 1024px) {
        /* Tablet */
        .login-logo img { height: 200px; }
        .login-card { max-width: 520px; padding: 24px; }
    }
</style>

<div class="login-logo">
    <img src="/images/logo_cuadrado.png" alt="">
</div>
<div class="row justify-content-center">

    <div class="col-12 col-sm-10 col-md-8 col-lg-6">

        <div class="card mx-4 login-card">
            <div class="card-body p-4">

                @if(session('message'))
                <div class="alert alert-info" role="alert">
                    {{ session('message') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <h4 style="font-weight: bold; font-family: 'Roboto', sans-serif; text-align: center; color: #000; padding-bottom: 20px">INICIAR SESIÓN</h4>
                    <div class="input-group mb-3">
                        <!-- <div class="input-group-prepend">
                            <span class="input-group-text">
                                <i class="fa fa-user"></i>
                            </span>
                        </div> -->

                        <input id="email" name="email" type="text" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" required autocomplete="email" autofocus placeholder="{{ trans('global.login_email') }}" value="{{ old('email', null) }}">

                        @if($errors->has('email'))
                        <div class="invalid-feedback">
                            {{ $errors->first('email') }}
                        </div>
                        @endif
                    </div>

                    <div class="input-group mb-3">
                        <!-- <div class="input-group-prepend">
                            <span class="input-group-text"><i class="fa fa-lock"></i></span>
                        </div> -->

                        <input id="password" name="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" required placeholder="{{ trans('global.login_password') }}">

                        @if($errors->has('password'))
                        <div class="invalid-feedback">
                            {{ $errors->first('password') }}
                        </div>
                        @endif
                    </div>

                    <!-- <div class="input-group mb-4">
                        <div class="form-check checkbox">
                            <input class="form-check-input" name="remember" type="checkbox" id="remember" style="vertical-align: middle;" />
                            <label class="form-check-label" for="remember" style="vertical-align: middle;">
                                {{ trans('global.remember_me') }}
                            </label>
                        </div>
                    </div> -->

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary w-100" style="background-color: #4caf50 ; border-color: #4caf50;">
                                <i class="fa fa-sign-in"></i> INICIAR SESIÓN
                            </button>
                        </div>
                        <div class="col-12 mt-1">
                            <a class="btn btn-light-danger font-weight-bold w-100" href="{{ route('interpreters.index') }}" style="background-color: #e0a627 ; border-color: #e0a627; color:white">
                                REGISTRO DE INTERPRETE
                                <i class="fa fa-user"></i></a><br>
                        </div>
                        <div class="col-12 mt-1">
                            <a class="btn btn-light-warning font-weight-bold w-100" href="{{ route('ong.index') }}" style="background-color: #203961 ; border-color: #203961; color:white">
                                REGISTRO DE ORGANIZACIONES SOCIALES
                                <i class="fab fa-medrt"></i></a><br>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Quitar cualquier fragmento (#...) en /login para evitar arrastrar anclas de otras pantallas
    (function(){
        try {
            if (window.location.hash) {
                if (history.replaceState) {
                    history.replaceState(null, document.title, window.location.pathname + window.location.search);
                } else {
                    // Fallback navegadores antiguos
                    window.location.hash = '';
                }
            }
        } catch (e) {}
    })();

    (function() {
        // Config: tiempo de sesión en minutos desde backend
        var lifetimeMinutes = {{ (int) config('session.lifetime', 120) }};
        // Avisar 1 minuto antes del vencimiento
        var warnMs = Math.max(1, lifetimeMinutes - 1) * 60 * 1000;
        var warned = false;

        function showWarning() {
            if (warned) return;
            warned = true;
            try {
                var alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-warning mt-3';
                alertDiv.role = 'alert';
                alertDiv.innerText = 'Tu sesión está por expirar por inactividad. La página se actualizará para renovar el token.';
                var container = document.querySelector('.card-body') || document.body;
                container.insertBefore(alertDiv, container.firstChild);
            } catch (e) {}
        }

        function refreshPage() {
            // Recarga dura para asegurar nuevo token CSRF
            window.location.reload();
        }

        // Programa aviso y recarga justo antes del vencimiento para evitar 419 al enviar el formulario
        setTimeout(showWarning, warnMs);
        setTimeout(refreshPage, Math.max(1, lifetimeMinutes) * 60 * 1000);
    })();
</script>
@endsection