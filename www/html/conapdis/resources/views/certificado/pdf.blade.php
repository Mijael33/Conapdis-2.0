<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .certificado {
            width: 100%;
            height: 100%;
            position: relative;
        }
        .frente {
            position: relative;
            width: 100%;
            height: 100%;
        }
        .foto {
            position: absolute;
            top: 20px;
            left: 20px;
            width: 100px;
            height: 100px;
        }
        .qr {
            position: absolute;
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
        }
        .datos {
            position: absolute;
            top: 20px;
            left: 140px;
            width: calc(100% - 160px);
        }
        .datos p {
            margin: 5px 0;
            font-size: 12px;
        }
        .datos .titulo {
            font-weight: bold;
            font-size: 14px;
        }
        .discapacidades {
            position: absolute;
            bottom: 20px;
            left: 20px;
            width: calc(100% - 160px);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 5px;
            text-align: center;
        }
        th {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>
    <div class="certificado">
        <div class="frente">
            <img class="foto" src="{{ $certificado['url_foto'] }}" alt="Foto">
            <div class="datos">
                <p class="titulo">CERTIFICADO DE DISCAPACIDAD</p>
                <p>N° D-{{ $certificado['numero_certificado'] }}</p>
                <p>NOMBRES: {{ $certificado['nombres'] }}</p>
                <p>APELLIDOS: {{ $certificado['apellidos'] }}</p>
                <p>CÉDULA: {{ $certificado['cedula'] }}</p>
                <p>FECHA DE NACIMIENTO: {{ $certificado['fecha_nacimiento'] }}</p>
                <p>SEXO: {{ $certificado['sexo'] }}</p>
                <p>TELÉFONO: {{ $certificado['telefono'] }}</p>
                <p>FECHA EMISIÓN: {{ $certificado['fecha_emision'] }}</p>
                <p>FECHA VENCIMIENTO: {{ $certificado['fecha_vencimiento'] }}</p>
            </div>
            <div class="discapacidades">
                <table>
                    <thead>
                        <tr>
                            <th>Discapacidad</th>
                            <th>Específica</th>
                            <th>Grado</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
            <img class="qr" src="data:image/png;base64,{{ $qr_code }}" alt="QR">
        </div>
    </div>
</body>
</html> 