<!DOCTYPE html>
<html>

<head>
    <title>Informe General Integral</title>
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
</style>

<body>
    <div class="logo">
        <img style="object-fit: cover;" src="<?php echo public_path('images/cabecera.png'); ?>" width="700" alt="">
    </div>


    <section slot="pdf-content" class="form_contacto">
        <section style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
            <h1 style="text-decoration: underline;">INFORME INTEGRAL</h1>
        </section>
        <div class="page_break"></div>
        <section class="pdf-item">
            <h3>DATOS BÁSICOS</h3>
            <table>
                <thead>
                    <tr>
                        <th>Decripción</th>
                        <th>Valor</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Fecha de Asistencia:</strong></td>
                        <td><span>{{ optional(optional($gfampcdadvices)->attendances)->date_of_request ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Nombres y Apellidos:</strong></td>
                        <td><span>{{ optional(optional($gfampcdadvices)->attendances)->first_name ?? '' }} {{ optional(optional($gfampcdadvices)->attendances)->last_name ?? '' }}</span>
                    </tr>
                    <tr>
                        <td><strong>Cédula:</strong></td>
                        <td><span>{{ optional(optional($gfampcdadvices)->attendances)->identity_card ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Sexo:</strong></td>
                        <td><span>{{ optional($gfampcdadvices->sexo)->nombre ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Fecha de Nac:</strong></td>
                        <td><span>{{ optional(optional($gfampcdadvices)->attendances)->birthdate ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Discapacidad:</strong></td>
                        <td>{{ optional($gfampcdadvices->discapacidad)->nombre ?? 'No Registrado' }} </td>
                    </tr>
                    <tr>
                        <td><strong>Grado Discapacidad:</strong></td>
                        <td> {{ optional($gfampcdadvices->gradodiscapacidad)->nombre ?? 'No Registrado' }} </td>
                    </tr>
                    <tr>
                        <td><strong>Dirección:</strong></td>
                        <td> <span>{{ optional(optional($gfampcdadvices)->attendances)->addres ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Estado:</strong></td>
                        <td> <span>{{ optional($gfampcdadvices->state)->nombre ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Municipio:</strong></td>
                        <td> <span>{{ optional($gfampcdadvices->municipality)->nombre ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Parroquia:</strong></td>
                        <td> <span>{{ optional($gfampcdadvices->parishes)->nombre ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Ubicación:</strong></td>
                        <td> <span>{{ optional(optional($gfampcdadvices)->attendances)->geographic_location ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Teléfono:</strong></td>
                        <td> <span>{{ optional(optional($gfampcdadvices)->attendances)->phone_number ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Correo:</strong></td>
                        <td> <span>{{ optional(optional($gfampcdadvices)->attendances)->email ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Referido Por:</strong></td>
                        <td> <span>{{ optional(optional($gfampcdadvices)->attendances)->referred_by ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Tipo de Solicitud:</strong></td>
                        <td> <span>{{ (optional(optional($gfampcdadvices)->attendances)->is_family == 1) ? 'Personal' : 'Familiar' ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Indique:</strong> </td>
                        <td></td>
                    </tr>
                    <tr>
                        <td><strong>Interprete:</strong></span> </td>
                        <td> <span>{{ (optional(optional($gfampcdadvices)->attendances)->require_interpreter == 1) ? 'Si' : 'No' ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Indique:</strong></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </section>
        <section>
            <h3>DATOS PACIENTE</h3>
            <table width="100%">
                <thead>
                    <tr>
                        <th>Decripción</th>
                        <th>Valor</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="width: 30%;"><strong>nombres y apellidos:</strong></td>
                        <td><span>{{ optional($gfampcdadvices)->first_name ?? '' }} {{ optional($gfampcdadvices)->last_name ?? '' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Cédula:</strong></td>
                        <td><span>{{ optional($gfampcdadvices)->identity_card ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Sexo:</strong></td>
                        <td><span>{{ optional($gfampcdadvices->sexo)->nombre ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Fecha de Nac:</strong></td>
                        <td><span>{{ optional($gfampcdadvices)->birthdate ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Discapacidad:</strong></td>
                        <td>{{ optional($gfampcdadvices->discapacidad)->nombre ?? 'No Registrado' }} </td>
                    </tr>
                    <tr>
                        <td><strong>Grado Discapaqcidad:</strong></td>
                        <td>{{ optional($gfampcdadvices->gradodiscapacidad)->nombre ?? 'No Registrado' }} </td>
                    </tr>
                    <tr>
                        <td><strong>Dirección:</strong></td>
                        <td><span>{{ optional($gfampcdadvices)->addres ?? 'No Registrado' }}</span> </td>
                    </tr>
                </tbody>
            </table>
        </section>
        <div class="page_break"></div>
        <section>
            <h3>DATOS MÉDICOS</h3>
            <table width="100%">
                <thead>
                    <tr>
                        <th>Decripción</th>
                        <th>Valor</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="width: 30%;"><strong>Diagnóstico:</strong></td>
                        <td><span>{{ optional($medical)->medical_diagnosis ?? 'No Registrado' }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Tratamiento:</strong></td>
                        <td><span>{{ optional($medical)->medical_treatment ?? 'No Registrado' }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Rehabilitación:</strong></td>
                        <td><span>{{ optional($medical)->place_rehabilitation ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Certificado:</strong></td>
                        <td><span>{{ optional($medical)->certificate_number ?? 'No Registrado' }}</span> </td>
                    </tr>
                    <tr>
                        <td><strong>Antecedentes de la Situación:</strong></td>
                        <td><span>{{ optional($medical)->background_situation ?? 'No Registrado' }}</span> </td>
                    </tr>
                </tbody>
            </table>
        </section>
        <section>
            @if(!empty($familygroup))
            <h3>ANTECEDENTES ETIOLÓGICOS</h3>
            <table width="100%">
                <thead>
                    <tr>
                        <th>Revisión</th>
                        <th>Fecha</th>
                        <th>Especialista</th>
                        <th>Institución</th>
                        <th>Conclusiones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($etilogical as $eti)
                    <tr>
                        <td>{{ $eti->review_reporrts ?? 'No Registrado' }}</td>
                        <td>{{ $eti->date ?? 'No Registrado' }}</td>
                        <td>{{ $eti->specialist ?? 'No Registrado' }}</td>
                        <td>{{ $eti->institution ?? 'No Registrado' }}</td>
                        <td>{{ $eti->conclusion ?? 'No Registrado' }}</td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="5">No hay antecedentes etiológicos registrados.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @endif
        </section>

        <section>
            <h3>DATOS SOCIO-FAMILIARES</h3>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>ASPECTOS IMPORTANTES A RESALTAR EN LAS RELACIONES FAMILIARES</strong></label>
                <p>{{ optional($sociofamily)->important_aspects ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>¿ REQUIERE ENLACES INTERINSTITUCIONAL, EDUCATIVA Y/O COMUNITARIA ?</strong></label>
                <p>{{ (optional($sociofamily)->is_required_institution == 1) ? 'Si' : 'No' ?? 'No Registrado' }}</p>
            </div>
            @if(!empty($familygroup))
            <h5>Grupo Familiar</h5>
            <table width="100%">
                <thead>
                    <tr>
                        <th>Nombres</th>
                        <th>Edad</th>
                        <th>Sexo</th>
                        <th>Parentesco</th>
                        <th>Discapacidad</th>
                        <th>Nivel Educ.</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($familygroup as $group)
                    <tr>
                        <td>{{ $group->first_name ?? '' }} {{ $group->last_name ?? '' }}</td>
                        <td>{{ $group->age ?? 'No Registrado' }}</td>
                        <td>{{ optional($group->sexo)->nombre ?? 'No Registrado' }}</td>
                        <td>{{ $group->relationship ?? 'No Registrado' }}</td>
                        <td>{{ optional($group->discapacidad)->nombre ?? 'No Registrado'}}</td>
                        <td>{{ $group->educational_level ?? 'No Registrado' }}</td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="6">No hay grupo familiar registrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @endif
        </section>
        <div class="page_break"></div>
        <section>
            <h3>INFORME SOCIOECONÓMICO</h3>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>Fecha de Evaluación</strong></label>
                <p>{{ optional($socioeconomic)->evaluation_date ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>Motivo</strong></label>
                <p>{{ optional($socioeconomic)->reason_referral ?? 'No Registrado' }}</p>
            </div><br>
            <table width="100%">
                <thead>
                    <tr>
                        <th>Ingresos</th>
                        <th>Egresos</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="text-align: center;">{{ optional($socioeconomic)->total_income ?? '0' }}</td>
                        <td style="text-align: center;">{{ optional($socioeconomic)->total_expense ?? '0' }}</td>
                        <td style="text-align: center;">{{ (optional($socioeconomic)->total_income ?? 0) - (optional($socioeconomic)->total_expense ?? 0) }}</td>
                    </tr>
                </tbody>
            </table><br>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>Area Socio-Familiar</strong></label>
                <p>{{ optional($socioeconomic)->socio_family_area ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>Area Medico/ Social </strong></label>
                <p>{{ optional($socioeconomic)->socio_medical_area ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>Area Socio-Economica</strong></label>
                <p>{{ optional($socioeconomic)->socio_economic_area ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>Área Físico Ambiental </strong></label>
                <p>{{ optional($socioeconomic)->socio_physical_environmental ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>Conclusiones</strong></label>
                <p>{{ optional($socioeconomic)->conclusion ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>Recomendaciones</strong></label>
                <p>{{ optional($socioeconomic)->recommendations ?? 'No Registrado' }}</p>
            </div>
        </section>
        <div class="page_break"></div>
        <section>
            <h3>INFORME SOCIAL</h3>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>DIMENSIÓN FAMILIAR</strong></label>
                <p>{{ optional($socialreport)->dimensions_familiar ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>DIMENSIÓN DE SALUD</strong></label>
                <p>{{ optional($socialreport)->dimensions_salud ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>DIMENSIÓN EDUCATIVA</strong></label>
                <p>{{ optional($socialreport)->dimensions_educativa ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>DIMENSIÓN HABITACIONAL</strong></label>
                <p>{{ optional($socialreport)->dimensions_habitacional ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>DIMENSIÓN ECONÓMICA</strong></label>
                <p>{{ optional($socialreport)->dimensions_economica ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>RECOMENDACIONES</strong></label>
                <p>{{ optional($socialreport)->recommendations ?? 'No Registrado' }}</p>
            </div>
            <h5>GRUPO FAMILIAR</h5>

            @if(!empty($socialreportfamilygroup))

            <table width="100%">
                <thead>
                    <tr>
                        <th>Nombres</th>
                        <th>Edad</th>
                        <th>Sexo</th>
                        <th>Parentesco</th>
                        <th>Discapacidad</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($socialreportfamilygroup as $groupfamily)
                    <tr>
                        <td>{{ $groupfamily->first_name ?? '' }} {{ $groupfamily->last_name ?? '' }}</td>
                        <td>{{ $groupfamily->age ?? 'No Registrado' }}</td>
                        <td>{{ optional($groupfamily->sexo)->nombre ?? 'No Registrado' }}</td>
                        <td>{{ $groupfamily->relationship ?? 'No Registrado' }}</td>
                        <td>{{ optional($groupfamily->discapacidad)->nombre ?? 'No Registrado'}}</td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="5">No hay grupo familiar registrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            @endif
        </section>
        <div class="page_break"></div>
        <section>
            <h3>VISITA DOMICILIARIA</h3>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>Requiere Visita ?</strong></label>
                <p>No Registrado</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>Fecha Visita</strong></label>
                <p>No Registrado</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>Motivo</strong></label>
                <p>No Registrado</p>
            </div>

        </section>

        <section>
            <h3>DISCUSIÓN POR EL EQUIPO INTERDISCIPLINARIO</h3>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>EL CASO SERÁ LLEVADO A DISCUSIÓN POR EL EQUIPO INTERDISCIPLINARIO ?</strong></label>
                <p>{{ (optional($resultcase)->is_required_team_discussion == 1) ? 'Si' : 'No' ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>MOTIVO</strong></label>
                <p>{{ optional($resultcase)->motive_interdisciplinario ?? 'No Registrado' }}</p>
            </div>
            <div style="border:1px solid lightgray;padding:15px;line-height:0.5;height:20px">
                <label for=""><strong>CONCLUSIONES Y RECOMENDACIONES</strong></label>
                <p>{{ optional($resultcase)->conclusion ?? 'No Registrado' }}</p>
            </div>
        </section>
    </section>


    <footer>

    </footer>
</body>

</html>
