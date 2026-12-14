@extends('admin.mail.layouts.card')

@section('page_title', 'Credenciales de Acceso')
@section('header_title', 'CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD')

@section('content')
    @php($appUrl = config('app.url'))
    <p>Estimado/a {{ $nombres }} {{ $apellidos }},</p>
    <p>Se ha creado su cuenta de acceso. A continuación encontrará sus credenciales:</p>

    <div style="background:#f8f9fb; border-radius:8px; padding:12px; margin:12px 0;">
        <div style="margin-bottom:8px;"><strong>Usuario:</strong> <span>{{ $username }}</span></div>
        <div style="margin-bottom:8px;"><strong>Contraseña temporal:</strong> <span>{{ $password }}</span></div>
    </div>

    <p style="margin:16px 0;">Le recomendamos iniciar sesión y cambiar su contraseña la primera vez que acceda.</p>

    <div class="center" style="margin:18px 0;">
        <a href="{{ $appUrl }}" target="_blank" rel="noopener"
           style="display:inline-block; padding:10px 16px; background:#0c4474; color:#fff; text-decoration:none; border-radius:6px;">
            Ingresar al portal
        </a>
    </div>

    <p style="color:#4b5563; font-size:12px;">Si usted no solicitó esta cuenta, puede ignorar este mensaje.</p>
    <p style="color:#4b5563; font-size:12px;">Este es un correo automático, por favor no responda.</p>
@endsection
