<!DOCTYPE html>
<html>

<head>
    <title>Informe Individual</title>
    <link rel="stylesheet" href="styles.css">
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        line-height: 1.6;
        margin: 10px;
    }

    header {
        text-align: center;
    }

    main {
        padding: 10px;
    }

    section {
        margin-bottom: 20px;
    }

    table {
        border-collapse: collapse;
        width: 100%;
    }

    th,
    td {
        border: 1px solid black;
        text-align: left;
        max-width: 100%;
        font-size: 14px;
        /* Ajusta el ancho máximo según tus necesidades */
        /* display: block; */

    }

    th {
        background-color: #f2f2f2;
        text-align: center;
    }

    h3 {
        text-align: center;
        text-decoration: underline;
    }

    .page_break {
        page-break-before: always;
    }

    label {
        font-size: 14px;
    }
    textarea{
        border-radius :10px;
    }

</style>

<body>
    <div class="logo">
        <img style="object-fit: cover;" src="<?php echo public_path('images/cabecera.png'); ?>" width="700" alt="">
    </div>


    <section slot="pdf-content" class="form_contacto">
        <section style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
            <h1 style="text-decoration: underline;">INFORME INDIVIDUAL</h1>
        </section>
        <div class="page_break"></div>
        <section class="pdf-item">
            <h3>DATOS BÁSICOS</h3>
            <table>
       
                <tbody>
                    <tr>
                        <td><strong>Fecha de Asistencia:</strong></td>
                        <td><span></span>{{ optional($actionplan)->created_at ? optional($actionplan)->created_at->format('d/m/Y') : '' }} </td>
                    </tr>
                    <tr>
                        <td><strong>Nombres y Apellidos:</strong></td>
                        <td><span><span>{{ $actionplan && $actionplan->pcdAdvices ? optional($actionplan->pcdAdvices)->first_name : '' }} {{ $actionplan && $actionplan->pcdAdvices ? optional($actionplan->pcdAdvices)->last_name : '' }}</span></span>
                    </tr>
                    <tr>
                        <td><strong>Cédula:</strong></td>
                        <td><span>{{ $actionplan && $actionplan->pcdAdvices ? optional($actionplan->pcdAdvices)->identity_card : '' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Sexo:</strong></td>
                        <td><span>{{ $actionplan && $actionplan->pcdAdvices && $actionplan->pcdAdvices->sexo ? optional($actionplan->pcdAdvices->sexo)->nombre : '' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Fecha de Nac:</strong></td>
                        <td><span>{{ $actionplan && $actionplan->pcdAdvices ? optional($actionplan->pcdAdvices)->birthdate : '' }}</span> </td>
                    </tr>
                </tbody>
            </table>
        </section>
        <section>
            <h3>PLAN DE ACCIÓN</h3>
                @switch($rolename)
                    @case('psicologia')
                    @include($_module_route.'.actionplan.psicology')
                    @break
                    @case('psicopedagogia')
                    @include($_module_route.'.actionplan.psicopedagogical')
                    @break
                    @case('terapista_de_lenguaje')
                    @include($_module_route.'.actionplan.therapist_language')
                    @break
                    @case('terapista_ocupacional')
                    @include($_module_route.'.actionplan.ocupational_therapist')
                    @break
                    @case('medico')
                    @include($_module_route.'.actionplan.attention_medical')
                    @break
                    @default
                @endswitch
        </section>
        <div class="page_break"></div>
        <section>
            <h3>ATENCIÓN ESPECIALIZADA</h3>
                @switch($rolename)
                    @case('psicologia')
                    @include($_module_route.'.specialistattention.psicology')
                    @break
                    @case('psicopedagogia')
                    @include($_module_route.'.specialistattention.psicopedagogical')
                    @break
                    @case('terapista_de_lenguaje')
                    @include($_module_route.'.specialistattention.therapist_language')
                    @break
                    @case('terapista_ocupacional')
                    @include($_module_route.'.specialistattention.ocupational_therapist')
                    @break
                    @case('medico')
                    @include($_module_route.'.specialistattention.attention_medical')
                    @break
                    @default
                @endswitch
        </section>
    </section>
    <footer>

    </footer>
</body>

</html>