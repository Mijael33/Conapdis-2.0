@extends('admin.mail.layouts.card')

@section('page_title', 'Notificación')

@section('content')
    <p style="text-align:justify; margin:0 0 12px 0;">Se notifica a la empresa : <strong>{{ $data['busine']->nombre }}</strong>, Rif: <strong>{{ $data['busine']->rif }}</strong>, domiciliada en: <strong>{{ $data['busine']->direccion }}</strong>, debe descargar el archivo adjunto a este correo electrónico.</p>

   
@endsection