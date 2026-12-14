<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currículum</title>
    <style>
        body { font-family: 'Lato', sans-serif; margin: 20px; color: #222 }
        header { text-align: center; margin-bottom: 10px }
        .section { margin-bottom: 18px }
        h1 { margin: 4px 0 8px 0; text-transform: uppercase }
        h2 { background-color: #003363; box-shadow: 0 10px 30px rgba(2, 6, 23, .35); color: white; border-radius: 4px; padding: 6px; font-size: 16px }
        ul { padding-left: 18px; margin: 6px 0 }
        li { margin-bottom: 4px }
    table { border-collapse: collapse; width: 100%; margin-top: 6px }
        th, td { border: 1px solid #D3D3D3; padding: 6px; text-align: left; vertical-align: top }
        th { background: #f2f2f2 }
        .muted { color: #666; font-size: 13px }
    /* Evitar páginas en blanco y cortes indeseados */
    .section { page-break-inside: avoid; }
    table { page-break-inside: auto; }
    thead { display: table-header-group; }
    tbody { display: table-row-group; }
    tr { page-break-inside: avoid; page-break-after: auto; }
    /* Salto manual si es necesario */
    .page_break { page-break-before: always }
        .photo { border-radius: 6px; object-fit: cover }
        .avatar { width:140px; height:140px; border-radius:6px; background:#e6e6e6; display:flex; align-items:center; justify-content:center; font-size:42px; color:#555; font-weight:700; margin: 0 auto }
    </style>
</head>

<body>
    <header>
        <div style="display:flex; flex-direction:column; align-items:center; gap:8px">
            @if(isset($pcd_cv->photo_path) && $pcd_cv->photo_path)
                <img src="{{ asset('storage/' . $pcd_cv->photo_path) }}" alt="Foto" width="140" height="140" class="photo">
            @else
                @php
                    $full = trim(($persona->nombres ?? '') . ' ' . ($persona->apellidos ?? ''));
                    $parts = preg_split('/\s+/', $full, -1, PREG_SPLIT_NO_EMPTY);
                    $initials = '';
                    if(count($parts)) {
                        $initials .= mb_substr($parts[0], 0, 1);
                        if(count($parts) > 1) $initials .= mb_substr($parts[1], 0, 1);
                    }
                @endphp
                <div class="avatar">{{ $initials ?: '?' }}</div>
            @endif

            <h1>{{ strtoupper(trim(($persona->nombres ?? '') . ' ' . ($persona->apellidos ?? ''))) ?: 'NOMBRE NO DISPONIBLE' }}</h1>
            <h1 style="text-align:center; font-weight:700">{{ $pcd_cv->headline ?? 'Título NO Suministrado' }}</h1>
            <div style="text-align:center; font-weight:700; font-size:18px">C.I: {{ $persona->cedula ?? 'Cédula no disponible' }}</div>

            @php
                // Soporte flexible para diferentes nombres de campo de teléfono
                $tel1 = $persona->telefono1 ?? $persona->telefono_1 ?? $persona->phone_1 ?? $persona->phone1 ?? null;
                $tel2 = $persona->telefono2 ?? $persona->telefono_2 ?? $persona->phone_2 ?? $persona->phone2 ?? null;
            @endphp

            @if($tel1 || $tel2)
                <div style="text-align:center; font-weight:700; font-size:20px; margin-top:6px">
                    @if($tel1) <span>{{ $tel1 }}</span> @endif
                    @if($tel1 && $tel2) <span style="margin:0 8px">|</span> @endif
                    @if($tel2) <span>{{ $tel2 }}</span> @endif
                </div>
            @endif

           
        </div>
    </header>

    <section class="section">
        <h2>Resumen / Perfil</h2>
            @if(!empty($pcd_cv->about))
                <p class="muted" style="margin-top:6px;">{{ $pcd_cv->about }}</p>
            @else
                <p class="muted">No hay resumen disponible.</p>
            @endif
    </section>

    <section class="section">
        <h2>Habilidades</h2>
        @if(!empty($pcd_cv->skills) && count($pcd_cv->skills))
            <ul>
                @foreach($pcd_cv->skills as $skill)
                    <li>
                        <strong>{{ ucfirst($skill->name) }}</strong>
                        @php
                            $level = isset($skill->proficiency) ? $skill->proficiency : null;
                            $levelText = 'No definido';
                            if($level === 1) $levelText = 'Básico';
                            elseif($level === 2) $levelText = 'Intermedio';
                            elseif($level === 3) $levelText = 'Avanzado';
                        @endphp
                        <span class="muted"> — {{ $levelText }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="muted">No hay habilidades registradas.</p>
        @endif
    </section>

    <section class="section">
        <h2>Idiomas</h2>
        @if(!empty($pcd_cv->languages) && count($pcd_cv->languages))
            <ul>
                @foreach($pcd_cv->languages as $lang)
                    <li><strong>{{ ucfirst($lang->name) }}</strong> <span class="muted">— {{ $lang->level ?? 'Nivel no especificado' }}</span></li>
                @endforeach
            </ul>
        @else
            <p class="muted">No hay idiomas registrados.</p>
        @endif
    </section>

    <section class="section">
        <h2>Formación Académica</h2>
        @php
            /**
             * Helper local para formatear fechas a dd/mm/yyyy si es posible.
             * Acepta strings en formatos ISO (YYYY-MM-DD), timestamps, o strings ya formateados.
             */
            $fmtDate = function ($d) {
                if (empty($d)) return null;
                // Si ya parece dd/mm/yyyy déjalo
                if (preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $d)) return $d;
                // Intentar convertir desde YYYY-MM-DD o Y-m-d H:i:s
                try {
                    $ts = strtotime($d);
                    if ($ts === false || $ts === -1) return $d;
                    return date('d/m/Y', $ts);
                } catch (\Throwable $e) {
                    return $d;
                }
            };
        @endphp

        @if(!empty($pcd_cv->academic) && count($pcd_cv->academic))
            <ul>
                @foreach($pcd_cv->academic as $rec)
                    <li>
                        <strong>{{ $rec->level }}</strong> — {{ $rec->institution ?? 'No disponible' }} ({{ $rec->degree_title ?? 'No disponible' }})
                        @php
                            $start = $fmtDate($rec->start_date ?? null);
                            $end = $fmtDate($rec->end_date ?? null);
                        @endphp
                        <div class="muted">
                            @if($start || $end)
                                {{ $start ?? 'Inicio' }} — {{ $end ?? (!empty($rec->in_progress) ? 'Actual' : 'Fin') }}
                            @else
                                Periodo no disponible
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="muted">No hay registros académicos.</p>
        @endif
    </section>
    {{-- Insertar salto solo si el registro explícitamente lo pide (evita páginas en blanco por heurísticas imperfectas) --}}
    @if(!empty($pcd_cv->force_page_break))
        <div class="page_break"></div>
    @endif

    <section class="section">
        <h2>Experiencia laboral</h2>
        @if(!empty($pcd_cv->experiences) && count($pcd_cv->experiences))
            <table>
                <thead>
                    <tr>
                        <th>Cargo</th>
                        <th>Empresa</th>
                        <th>Periodo</th>
                        <th>Descripción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pcd_cv->experiences as $work)
                        @php
                            $wstart = $fmtDate($work->start_date ?? null);
                            $wend = $fmtDate($work->end_date ?? null);
                            $period = ($wstart || $wend) ? ($wstart ?? 'Inicio') . ' — ' . ($wend ?? (!empty($work->current) ? 'Actual' : 'Fin')) : 'Periodo no disponible';
                        @endphp
                        <tr>
                            <td>{{ $work->position ?? 'Cargo no disponible' }}</td>
                            <td class="muted">{{ $work->company ?? 'Empresa no disponible' }}</td>
                            <td class="muted">{{ $period }}</td>
                            <td>{{ $work->description ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="muted">No hay experiencia laboral registrada.</p>
        @endif
    </section>
 
    <section class="section">
        <h2>Cursos y certificaciones</h2>
        @if(!empty($pcd_cv->courses) && count($pcd_cv->courses))
            <table>
                <thead>
                    <tr><th>Nombre</th><th>Institución</th><th>Duración</th><th>Certificado</th></tr>
                </thead>
                <tbody>
                    @foreach($pcd_cv->courses as $c)
                        <tr>
                            <td>{{ $c->name ?? 'No disponible' }}</td>
                            <td>{{ $c->institution ?? 'No disponible' }}</td>
                            <td>{{ $c->duration ?? 'No disponible' }}</td>
                            <td>{{ !empty($c->has_certificate) && $c->has_certificate ? 'Sí' : 'No' }} @if(!empty($c->certificate_url)) — <a href="{{ $c->certificate_url }}">ver</a>@endif</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="muted">No hay cursos registrados.</p>
        @endif
    </section>
 
    <section class="section">
        <h2>Referencias</h2>
        @if(!empty($pcd_cv->references) && count($pcd_cv->references))
            <table>
                <thead>
                    <tr><th>Nombre</th><th>Teléfono</th><th>Relación</th><th>Email</th></tr>
                </thead>
                <tbody>
                    @foreach($pcd_cv->references as $ref)
                        <tr>
                            <td>{{ $ref->name ?? 'No disponible' }}</td>
                            <td>{{ $ref->phone ?? 'No disponible' }}</td>
                            <td>{{ $ref->relationship ?? 'No disponible' }}</td>
                            <td>{{ $ref->email ?? 'No disponible' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="muted">No hay referencias registradas.</p>
        @endif
    </section>

</body>

</html>