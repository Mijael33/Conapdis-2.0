@extends('admin.mail.layouts.card')

@section('page_title', 'Constancia electrónica de registro')

@section('content')
    <h3 style="margin-top:0; text-align:center;">CONSTANCIA ELECTRÓNICA DE REGISTRO ONG/ENTE/FUNDACIONES</h3>

    <p style="text-align:justify; margin:0 0 12px 0;">Se notifica a la Ong/Ente/Fundación: <strong>{{ $data['name'] }}</strong>, Rif: <strong>{{ $data['rif'] }}</strong>, domiciliada en: <strong>{{ $data['address'] }}</strong>, descargar el archivo adjunto a este correo electrónico, donde se encuentra el Certificado de Registro.</p>

    <table align="center" cellspacing="0" cellpadding="0" style="width:100%; margin-top:8px;" class="details">
        <tr>
            <td><strong>Usuario :</strong> {{ $data['usuario'] }}</td>
        </tr>
        <tr>
            <td><strong>Password :</strong>123456</td>
        </tr>
        <tr>
            <td>
                <p style="margin:8px 0 0 0;"><strong>Nota: </strong>Estas Credenciales le permitirán ingresar al Sistema, donde podrá actualizar sus datos y/o completar su registro.</p>
            </td>
        </tr>
    </table>

    <div style="margin-top:16px; font-size:12px; text-align:center;">
        <strong>Sede de la Gerencia de Fiscalización:</strong> Av Urdaneta Centro Financiero Latino Piso 25 Oficina de Fiscalización. fiscalizacionconapdis2023@gmail.com. /
        <strong>Sede de Presidencia Conapdis:</strong> Av Casanova con Calle Villaflor. Edificio Centro Profesional del Este. Piso Mezzanina. Sector el Recreo, Caracas Distrito Capital. Zona Postal 1050. Números Telefónicos: (0212) 762.00.39 / 762.96.45 www.conapdis.gob.ve/ presidenciaconapdis@gmail.com @conapdis
    </div>
@endsection
