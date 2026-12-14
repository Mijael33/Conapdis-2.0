<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CV</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Aquí definirás tus estilos para cada sección y elemento */

        body {
            font-family: 'Lato', sans-serif;
            margin: 20px;
        }


        header {
            text-align: center;
        }

        .resumen,
        .experiencia,
        .educacion,
        .habilidades {
            margin-bottom: 20px;
        }

        li {
            list-style: none;
        }

        h2 {
            background-color: #1BC5BD;
            color: white;
            border-radius: 4px;
            padding: 5px;
        }

        /* estilos tabla*/
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #D3D3D3;
            padding: 5px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        .page_break {
            page-break-before: always;
        }
    </style>
</head>

<body>

    <header>
        <!-- <img width="150" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTkx_2sch0DFwZPIVzE3mAnyBYCFsKQbxdZ-Q&s" alt=""> -->
        @if($interpreter && $interpreter->image)
        <img src="{{ asset('storage/interpretes/' . $interpreter->image) }}" alt="Imagen del intérprete" width="200" height="200">
        @else
        <p>No hay imagen disponible</p>
        @endif

        <h1 style="text-transform: uppercase;">{{ $interpreter ? ($interpreter->first_name . ' ' . $interpreter->last_name) : 'Nombre no disponible' }}</h1>
        <hr>
        <p style="font-size: 20px;">{{ $interpreter ? $interpreter->email : 'Email no disponible' }} | {{ $interpreter ? $interpreter->phone_1 : 'Teléfono no disponible' }} | Tu LinkedIn</p>
    </header>

    <section>
        <h2>Información Personal </h2>
        <ul>
            <li><strong>Tipo de Documento:</strong> {{ $interpreter ? $interpreter->document_type : 'No disponible' }}</li>
            <li><strong>Cédula:</strong> {{ $interpreter ? $interpreter->identity_card : 'No disponible' }}</li>
            <li><strong>Sexo:</strong> {{ $interpreter ? (($interpreter->sex == 1) ? 'Masculino' : 'Femenino') : 'No disponible' }}</li>
            <li><strong>Fecha de Nacimiento:</strong> {{ $interpreter && $interpreter->date_of_birth ? $interpreter->date_of_birth->format('d-m-Y') : 'No disponible' }}</li>
            <li><strong>Email:</strong> {{ $interpreter ? $interpreter->email : 'No disponible' }}</li>
            <li><strong>Teléfono:</strong> {{ $interpreter ? $interpreter->phone_1 : 'No disponible' }}</li>
        </ul>
    </section>

    <section>
        <h2>Información de Contacto</h2>
        <ul>
            <li><strong>Dirección:</strong> {{ $interpreter ? $interpreter->address : 'No disponible' }}</li>
            <li><strong>Ubicación Geográfica:</strong> {{ $interpreter ? $interpreter->geographic_location : 'No disponible' }}</li>
            <li><strong>Redes Sociales:</strong>

            <li><strong>Twitter:</strong> {{ $interpreter ? $interpreter->twitter : 'No disponible' }}</li>
            <li><strong>Instagram:</strong> {{ $interpreter ? $interpreter->instagram : 'No disponible' }}</li>

            </li>
        </ul>
    </section>
    <section>
        <h2>Referencias de personas Relacionadas</h2>
        @if($interpreter && $interpreter->references && $interpreter->references->isNotEmpty())
        <table>
            <thead>
                <th>Cédula</th>
                <th>Nombres y Apellidos</th>
                <th>Contacto</th>
            </thead>
            <tbody>
                @foreach($interpreter->references as $reference)
                <tr>
                    <td>{{ $reference->identity_card ?? 'No disponible' }}</td>
                    <td>{{ $reference->full_name ?? 'No disponible' }}</td>
                    <td>{{ $reference->contact ?? 'No disponible' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p>No hay referencias disponibles</p>
        @endif
    </section>
    <div class="page_break"></div>
    <section>
        <h2>Información Discapacidad</h2>
        <ul>
            <li><strong>Tipo Interprete:</strong> {{ $interpreter && $interpreter->typeInterpreter ? $interpreter->typeInterpreter->name : 'No definido' }}</li>
            <li><strong>Fecha de Registro:</strong> {{ $interpreter && $interpreter->date_register ? $interpreter->date_register->format('d-m-Y') : 'No disponible' }}</li>
        </ul>
        <table>
            <tr>
                <th>Campo</th>
                <th>Respuesta</th>
            </tr>
            <tr>
                <td style="width: 40%;">Presenta Alguna Discapacidad</td>
                <td>{{ $interpreter && $interpreter->tipo_discapacidad_id ? 'Si' : 'No' }}</td>
            </tr>
            <tr>
                <td>Nro Certificado</td>
                <td>{{ $interpreter ? $interpreter->number_certificate : 'No disponible' }}</td>
            </tr>
            <tr>
                <td>Discapacidad</td>
                <td>{{ $interpreter && $interpreter->discapacidad ? $interpreter->discapacidad->nombre : 'No disponible' }}</td>
            </tr>
            <tr>
                <td>Grado de Discapacidad</td>
                <td>{{ $interpreter && $interpreter->gradodiscapacidad ? $interpreter->gradodiscapacidad->nombre : 'No disponible' }}</td>
            </tr>
            <tr>
                <td>Ayuda Técnica o Elem. de Apoyo</td>
                <td>{{ $interpreter && $interpreter->have_ayuda_tecnica == 1 ? 'Si' : 'No' }}</td>
            </tr>
            <tr>
                <td>Técnica o Elemento</td>
                <td>{{ $interpreter ? $interpreter->technical_help : 'No disponible' }}</td>
            </tr>
            <tr>
                <td>Tiene algún familiar con discapacidad Auditiva, Sordo, Sordoceguera, o visual?</td>
                <td>{{ $interpreter && $interpreter->have_family_discapacity == 1 ? 'Si' : 'No' }}</td>
            </tr>
            <tr>
                <td>Parentezco</td>
                <td>{{ $interpreter ? $interpreter->relationship : 'No disponible' }}</td>
            </tr>
        </table>
    </section>
    <section>
        <h2>Datos Educativos y profesionales</h2>
        @if($interpreter && $interpreter->educationals && $interpreter->educationals->isNotEmpty())
        <table>
            <thead>
                <th>Nivel</th>
                <th>Título Obtenido</th>
                <th>Institución</th>
            </thead>
            <tbody>
                @foreach($interpreter->educationals as $education)
                <tr>
                    <td>{{ $education->levelInstruction->name ?? 'No disponible' }}</td>
                    <td>{{ $education->degree_obtained ?? 'No disponible' }}</td>
                    <td>{{ $education->name_institution ?? 'No disponible' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <p>No hay datos educativos disponibles</p>
        @endif
    </section>
    <section>
        <h2>Desempeño como Intérprete</h2>
        @if($interpreter && $interpreter->performances)
        <p><strong>¿Ha sido usted alguna vez certificado como: Intérprete, Traductor LSV, GI, GV ?:</strong></p>
        <p style="margin-left:30px">{{ $interpreter->performances->have_been_certified == 1 ? 'Si' : 'No' }}</p>
        <p><strong>¿Que nivel alcanzo en la ultima jornada de certificacion en la que participo?:</strong></p>
        <p style="margin-left:30px">{{ $interpreter->performances->level_reached ?? 'No disponible' }}</p>
        <p><strong>Organizacion que le otorgo el certificado:</strong></p>
        <p style="margin-left:30px">{{ $interpreter->performances->organization_awarded_certificate ?? 'No disponible' }}</p>
        <p><strong>Nro Certificado:</strong></p>
        <p style="margin-left:30px">{{ $interpreter->performances->number_certificate ?? 'No disponible' }}</p>
        <p><strong>Fecha Emision:</strong></p>
        <p style="margin-left:30px">
            {{ $interpreter->performances->issue_date ? $interpreter->performances->issue_date->format('d-m-Y') : 'No disponible' }}
        </p>
        <p><strong>En cuál de los siguientes Oficios usted se ha desempeñado:</strong></p>
        <p style="margin-left:30px">{{ $interpreter->performances->trades_performed ?? 'No disponible' }}</p>
        <p><strong>¿Estaria usted dispuesto a formarse profesionalmente como: Interprete, Traductor de Lengua de Señas , Guia
                Interprete, o Guia Vidente </strong></p>
        <p style="margin-left:30px">{{ $interpreter->performances->vocational_training == 1 ? 'Si' : 'No' }}</p>
        <p><strong>Sistema Alfabeticos</strong></p>
        @if($interpreter->performances->alphabetic_systems == 'dactilologico')
        <p style="margin-left:30px">Sistema Dactilológico</p>
        @elseif($interpreter->performances->alphabetic_systems == 'escritura_tactil')
        <p style="margin-left:30px">Escritura Táctil en letras Mayúsculas</p>
        @elseif($interpreter->performances->alphabetic_systems == 'braille')
        <p style="margin-left:30px">Braille Manual</p>
        @else
        <p style="margin-left:30px">Máquina Tell'a Touch</p>
        @endif
        <p><strong>Sistema NO Alfabeticos</strong></p>
        @if($interpreter->performances->no_alphabetic_systems == 'campo_visual')
        <p style="margin-left:30px">Lengua de Señas dentro del Campo Visual</p>
        @elseif($interpreter->performances->no_alphabetic_systems == 'corta_distancia')
        <p style="margin-left:30px">Lengua de señas a Corta Distancia</p>
        @else
        <p style="margin-left:30px">Lengua de señas Táctil o Apoyada</p>
        @endif
        <p><strong>Sistemas basados en la Lengua Oral</strong></p>
        @if($interpreter->performances->oral_language_systems == 'lengua_oral')
        <p style="margin-left:30px">Lengua Oral Adaptada</p>
        @elseif($interpreter->performances->oral_language_systems == 'tadoma')
        <p style="margin-left:30px">Método Tadoma</p>
        @else
        <p style="margin-left:30px">Bimodal (simultaneo)</p>
        @endif

        <p><strong>Contextos de desempeño:</strong></p>
        <p style="margin-left:30px">{{ $interpreter->performances->contexts_played ?? 'No disponible' }}</p>
        <p><strong>Experiencia (en años):</strong></p>
        <p style="margin-left:30px">{{ $interpreter->performances->experience_time ?? 'No disponible' }}</p>
        <p><strong>¿Cómo aprendió la Lengua de Señas Venezolana?:</strong></p>
        <p style="margin-left:30px"> {{ $interpreter->performances->how_learn ?? 'No disponible' }}</p>

        <p><strong>¿Habla otro idioma?:</strong></p>
        <p style="margin-left:30px">{{ $interpreter->performances->other_language == 1 ? 'Si' : 'No' }}</p>
        @if($interpreter->performances->other_language == 1)
        <p><strong>Indique Cual:</strong></p>
        <p style="margin-left:30px">{{ $interpreter->performances->which_language ?? 'No disponible' }}</p>
        @endif
        <p><strong>¿Habla Lengua de Señas de otro país?:</p>
        <p style="margin-left:30px">{{ $interpreter->performances->sign_language_other_country == 1 ? 'Si' : 'No' }}</p>
        @if($interpreter->performances->sign_language_other_country == 1)
        <p><strong>Indique Cual:</strong></p>
        <p style="margin-left:30px">{{ $interpreter->performances->which_language_sign ?? 'No disponible' }}</p>
        @endif
        @else
        <p>No hay datos de desempeño como interprete</p>
        @endif
    </section>
    <div class="page_break"></div>
    <section>
        <h2>Información Laboral</h2>
        @if($interpreter && $interpreter->employment)
        <table>
            <tr>
                <th>Campo</th>
                <th>Respuesta</th>
            </tr>
            <tr>
                <td style="width: 40%;"><strong>Estatus laboral</strong></td>
                <td>{{ $interpreter->employment->status ?? 'No disponible' }}</td>
            </tr>
            <tr>
                <td><strong>Situación laboral detallada</strong></td>
                <td>{{ $interpreter->employment->work_situation ?? 'No disponible' }}</td>
            </tr>
            <tr>
                <td><strong>Tipo de institución</strong></td>
                <td>{{ $interpreter->employment->institution ?? 'No disponible' }}</td>
            </tr>
            <tr>
                <td><strong>Institución donde labora</strong></td>
                <td>{{ $interpreter->employment->institution_work ?? 'No disponible' }}</td>
            </tr>
            <tr>
                <td><strong>Contexto Laboral</strong></td>
                <td>{{ $interpreter->employment->contexts_performed ?? 'No disponible' }}</td>
            </tr>
            <tr>
                <td><strong>Medio</strong></td>
                <td>{{ $interpreter->employment->canal_tv ?? 'No disponible' }}</td>
            </tr>
            <tr>
                <td><strong>Cargo</strong></td>
                <td>{{ $interpreter->employment->position_held ?? 'No disponible' }}</td>
            </tr>
            <tr>
                <td><strong>Años de Experiencia</strong></td>
                <td>{{ $interpreter->employment->time_service ?? 'No disponible' }}</td>
            </tr>
        </table>
        @else
        <p>No hay informacion Laboral.</p>
        @endif
    </section>
</body>

</html>