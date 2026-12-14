@extends('admin.mail.layouts.card')

@section('page_title', 'Reenvío de Certificado')
@section('header_title', 'CONSEJO NACIONAL PARA LAS PERSONAS CON DISCAPACIDAD')

@section('content')
    <p>Estimado/a {{ $certificado->Nombres }} {{ $certificado->Apellidos }},</p>
    <p>Se ha solicitado el reenvío de su certificado de discapacidad.</p>
    <p>Para reimprimir su certificado, haga clic en el siguiente botón o copie el enlace en su navegador:</p>

    @php
        $url = $frontendUrl . 'imprimir' . $certificado->id;
    @endphp

    <div class="center" style="margin:18px 0;">
        <a href="{{ $url }}" target="_blank" rel="noopener"
           style="display:inline-block; padding:10px 16px; background:#0c4474; color:#fff; text-decoration:none; border-radius:6px;">
            Reimprimir certificado
        </a>
        <div style="margin-top:8px; font-size:12px; color:#4b5563;">{{ $url }}</div>
    </div>

    <hr>
    <h4 style="margin:0 0 8px;">Datos del Certificado</h4>
    <ul>
        <li><strong>Número de Certificado:</strong> {{ $certificado->numero_certificado }}</li>
        <li><strong>Cédula:</strong> {{ $certificado->Cedula }}</li>
        <li><strong>Nombre:</strong> {{ $certificado->Nombres }} {{ $certificado->Apellidos }}</li>
        <li><strong>Fecha de Nacimiento:</strong> {{ $certificado->FechaNacimiento }}</li>
        <li><strong>Sexo:</strong> {{ $certificado->Sexo }}</li>
        <li><strong>Tipo de Sangre:</strong> {{ $certificado->TipoSangre }}</li>
        <li><strong>Teléfono:</strong> {{ $certificado->telefono }}</li>
        <li><strong>Correo electrónico:</strong> {{ $certificado->correo_electronico }}</li>
        <li><strong>Fecha de Emisión:</strong> {{ $certificado->fechaEmision }}</li>
        <li><strong>Fecha de Vencimiento:</strong> {{ $certificado->fechaVencimiento }}</li>
    </ul>
    <br>
    <p>Saludos cordiales,<br>CONAPDIS</p>
@endsection
