@extends('admin.mail.layouts.card')

@section('page_title', 'Registro Único Nacional')

@section('content')
    <div style="text-align:center; margin-bottom:8px;">
        <strong>CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD</strong>
    </div>

    <div style="text-align:center; margin-bottom:16px;">
        <strong style="text-decoration:underline;">REGISTRO ÚNICO NACIONAL</strong>
    </div>

    <p style="margin:0 0 8px 0;"><strong>Usuario:</strong> {{ $data['usuario'] }}</p>
    <p style="margin:0 0 8px 0;"><strong>Password:</strong> {{ $data['password'] }}</p>

    <p style="margin:12px 0 16px 0;"><strong>Nota:</strong> Estas Credenciales le permitirán ingresar al Sistema. Por seguridad, debe cambiar su clave al ingresar.</p>

    <div style="text-align:center; text-decoration:underline; margin:16px 0 8px 0;">
        <strong>ANUNCIO / NOTIFICACIÓN:</strong>
    </div>
    <p style="text-align:justify; margin:0 0 12px 0;">
        Para obtener su Constancia Final del Registro Único Nacional <strong>(RUN)</strong> debe concluir el proceso
        de vinculación de Trabajadores con Discapacidad desde el sistema. Recuerde que este documento
        debe estar visualizado en su Cartelera Fiscal.
    </p>
@endsection