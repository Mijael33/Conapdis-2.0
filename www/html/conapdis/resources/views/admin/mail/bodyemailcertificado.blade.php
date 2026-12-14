@extends('admin.mail.layouts.card')

@section('page_title', 'Certificado de Registro Único Nacional')

@section('content')
    <p style="text-align:justify; margin:0;">Se notifica a la empresa: <strong>{{ $data['busine']->nombre }}</strong>, Rif: <strong>{{ $data['busine']->rif }}</strong>, domiciliada en: <strong>{{ $data['busine']->direccion }}</strong>, descargar el archivo adjunto a este correo electrónico, donde se encuentra el Certificado de Registro Único Nacional.</p>

    <div style="margin-top:16px; font-size:12px; text-align:center;">
        <strong>Sede de la Gerencia de Fiscalización:</strong> Av Urdaneta Centro Financiero Latino Piso 25 Oficina de Fiscalización. fiscalizacionconapdis2023@gmail.com. /
        <strong>Sede de Presidencia Conapdis:</strong> Av Casanova con Calle Villaflor. Edificio Centro Profesional del Este. Piso Mezzanina. Sector el Recreo, Caracas Distrito Capital. Zona Postal 1050. Números Telefónicos: (0212) 762.00.39 / 762.96.45 www.conapdis.gob.ve/ presidenciaconapdis@gmail.com @conapdis
    </div>
@endsection