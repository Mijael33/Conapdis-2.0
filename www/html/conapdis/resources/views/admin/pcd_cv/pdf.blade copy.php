<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Currículum</title>
  <style>
    /* Inspired CV layout: left sidebar (blue) + right content with timeline entries */
       @page { margin:18mm 12mm; }
    *{ box-sizing:border-box; }
    html,body{ margin:0; padding:0; }

    :root{
      --sidebar: #0b4da6; /* deep blue */
      --sidebar-accent: #2b8cff; /* bright blue */
      --accent: #06b6d4; /* teal */
      --muted: #6b7280;
      --text: #07102a;
      --white: #ffffff;
      --radius: 10px;
      --gutter: 16px;
    }

    body{ font-family: DejaVu Sans, Arial, Helvetica, sans-serif; color:var(--text); background:var(--white); font-size:12.8px; }
    .cv-wrapper{ max-width:920px; margin:10px auto; padding:8px; }
    .cv{ display:grid; grid-template-columns: 34% 66%; gap:18px; background:var(--white); border-radius:var(--radius); overflow:hidden; border:1px solid rgba(7,16,42,0.05); }

    /* Left sidebar */
    .sidebar{ background:var(--sidebar); color:var(--white); padding:20px 18px; display:flex; flex-direction:column; align-items:center; gap:18px; }
    .photo-wrap{ width:120px; height:120px; border-radius:999px; overflow:hidden; border:6px solid var(--sidebar-accent); background:var(--white); display:flex; align-items:center; justify-content:center; }
    .photo-wrap img{ width:100%; height:100%; object-fit:cover; display:block; }
    .initials{ font-size:36px; color:var(--sidebar); font-weight:900; }

    .sidebar .section{ width:100%; }
    .sidebar h4{ margin:8px 0 10px 0; font-size:13px; letter-spacing:0.6px; color:rgba(255,255,255,0.95); }

    .skill{ display:flex; gap:10px; align-items:center; margin-bottom:10px; }
    .skill .label{ width:110px; font-weight:700; font-size:12px; color:rgba(255,255,255,0.95); }
    .skill .bar{ flex:1; height:8px; background:rgba(255,255,255,0.12); border-radius:6px; overflow:hidden; }
    .skill .bar > i{ display:block; height:100%; background:var(--sidebar-accent); }

    .lang{ display:flex; gap:10px; align-items:center; margin-bottom:8px; }
    .contact-item{ color:rgba(255,255,255,0.95); font-size:12px; margin-bottom:8px; }

    .sidebar .small{ color:rgba(255,255,255,0.8); font-size:12px; }

    /* Right content */
    .content{ padding:18px 22px; background:var(--white); }
    .header-right{ background:#08203f; color:var(--white); padding:22px; border-radius:8px; display:flex; align-items:flex-start; gap:18px; }
    .name-big{ margin:0; font-size:28px; font-weight:900; letter-spacing:0.6px; }
    .role-small{ margin:6px 0 0 0; color:var(--accent); font-weight:800; font-size:12px; }
    .summary{ margin-top:12px; color:var(--muted); font-size:13px; }

    /* Timeline-like entries */
    .section{ margin-top:16px; }
    .section h3{ margin:0 0 12px 0; font-size:15px; color:var(--sidebar); }

    .timeline-item{ display:flex; gap:14px; align-items:flex-start; padding:12px 0; border-bottom:1px dashed rgba(7,16,42,0.04); }
    .timeline-year{ min-width:80px; background:var(--sidebar-accent); color:#fff; padding:8px 10px; border-radius:6px; font-weight:800; font-size:12px; text-align:center; }
    .timeline-content{ flex:1; }
    .timeline-title{ font-weight:900; font-size:13px; margin:0; }
    .timeline-sub{ color:var(--muted); font-size:12px; margin-top:6px; }

    /* small tweaks */
    @media (max-width:840px){ .cv{ grid-template-columns: 1fr; } .sidebar{ flex-direction:row; gap:12px; padding:14px; } .photo-wrap{ width:84px; height:84px; border-width:4px; } .header-right{ padding:16px; } }
    @media print{ .cv{ border:0; } .sidebar{ background:var(--sidebar); } }
  </style>
</head>
<body>
@php
    use Illuminate\Support\Str;
    $p = $persona ?? null;
    $cvLocal = $cv ?? null;
    $fullName = trim((string)($p->nombres ?? '') . ' ' . (string)($p->apellidos ?? ''));
    $initials = Str::upper(Str::substr($p->nombres ?? '', 0, 1) . Str::substr($p->apellidos ?? '', 0, 1));
    if ($initials === '') { $initials = 'PCD'; }
    $photoPath = ($cvLocal && !empty($cvLocal->photo_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($cvLocal->photo_path))
        ? \Illuminate\Support\Facades\Storage::disk('public')->path($cvLocal->photo_path)
        : null;
    $levelMap = [ 'Básico'=>30, 'Intermedio'=>60, 'Avanzado'=>80, 'Nativo'=>100 ];

    $addrParts = [];
    if(!empty($p?->av_o_calle)) $addrParts[] = $p->av_o_calle;
    if(!empty($p?->edif_o_casa)) $addrParts[] = $p->edif_o_casa;
    if(!empty($p?->sector_id)) $addrParts[] = 'Sector '.$p->sector_id;
    if(!empty($p?->municipio_id)) $addrParts[] = 'Municipio '.$p->municipio_id;
    if(!empty($p?->estado_id)) $addrParts[] = 'Estado '.$p->estado_id;
    $address = implode(', ', $addrParts);
@endphp

<div class="cv-wrapper">
  <div class="cv">
    <div class="sidebar">
      <div class="photo-wrap">
        @if($photoPath)
          <img src="file://{{ $photoPath }}" alt="{{ $fullName }}" />
        @else
          <div class="initials">{{ $initials }}</div>
        @endif
      </div>

      @if(!empty($fullName) || !empty($cvLocal?->headline))
        <div style="text-align:center">
          <div style="font-weight:900;font-size:16px; text-transform:uppercase">{{ $fullName !== '' ? $fullName : 'Perfil PCD' }}</div>
          @if(!empty($cvLocal?->headline))<div class="small" style="margin-top:6px">{{ $cvLocal->headline }}</div>@endif
        </div>
      @endif

      @if(($cvLocal?->skills && $cvLocal->skills->count()))
        <div class="section">
          <h4>Work Skills</h4>
          <div style="width:100%">
            @foreach($cvLocal->skills as $s)
              @php $pct = max(0, min(100, (int)round((($s->proficiency ?? 0)/5)*100))); @endphp
              <div class="skill">
                <div class="label">{{ $s->name }}</div>
                <div class="bar"><i style="width:{{ $pct }}%"></i></div>
              </div>
            @endforeach
          </div>
        </div>
      @endif

      @if(($cvLocal?->languages && $cvLocal->languages->count()))
        <div class="section">
          <h4>Languages</h4>
          <div style="width:100%">
            @foreach($cvLocal->languages as $l)
              @php $pct = $levelMap[$l->level] ?? 55; @endphp
              <div class="lang">
                <div class="label">{{ $l->name }}</div>
                <div class="bar"><i style="width:{{ $pct }}%"></i></div>
              </div>
            @endforeach
          </div>
        </div>
      @endif

      @if(!empty($p?->telefono1) || !empty($p?->correo_electronico) || !empty($address))
        <div class="section">
          <h4>Contact</h4>
          @if(!empty($p?->telefono1))<div class="contact-item">PHONE: {{ $p->telefono1 }}</div>@endif
          @if(!empty($p?->correo_electronico))<div class="contact-item">EMAIL: {{ $p->correo_electronico }}</div>@endif
          @if(!empty($address))<div class="contact-item">ADDRESS: {{ $address }}</div>@endif
        </div>
      @endif

      @if(($cvLocal?->references && $cvLocal->references->count()))
        <div class="section">
          <h4>Reference</h4>
          @foreach($cvLocal->references as $r)
            <div class="small" style="text-align:center;margin-bottom:8px"><strong>{{ $r->name }}</strong>@if($r->relationship) <div class="small">{{ $r->relationship }}</div>@endif @if($r->phone)<div class="small">{{ $r->phone }}</div>@endif</div>
          @endforeach
        </div>
      @endif
    </div>

    <div class="content">
      <div class="header-right">
        <div style="flex:1">
          <h2 class="name-big">{{ $fullName !== '' ? Str::upper($fullName) : 'PERFIL PCD' }}</h2>
          @if(!empty($cvLocal?->headline))<div class="role-small">{{ Str::upper($cvLocal->headline) }}</div>@endif
          @if(!empty($cvLocal?->about))<p class="summary">{{ $cvLocal->about }}</p>@endif
        </div>
      </div>

      @if(($cvLocal?->academicRecords && $cvLocal->academicRecords->count()))
        <div class="section">
          <h3>Education And Qualification</h3>
          @foreach($cvLocal->academicRecords as $a)
            @php
              $period = [];
              if(!empty($a->start_date)) $period[] = \Carbon\Carbon::parse($a->start_date)->format('Y');
              if(!empty($a->end_date)) $period[] = \Carbon\Carbon::parse($a->end_date)->format('Y');
              elseif(!empty($a->in_progress)) $period[] = 'Present';
            @endphp
            <div class="timeline-item">
              <div class="timeline-year">{{ count($period) ? implode(' - ', $period) : '' }}</div>
              <div class="timeline-content">
                <h4 class="timeline-title">{{ $a->level }}</h4>
                @if($a->institution)<div class="timeline-sub">{{ $a->institution }}</div>@endif
                @if($a->degree_title)<div class="desc">{{ $a->degree_title }}</div>@endif
              </div>
            </div>
          @endforeach
        </div>
      @endif

      @if(($cvLocal?->workExperiences && $cvLocal->workExperiences->count()))
        <div class="section">
          <h3>Work Experience</h3>
          @foreach($cvLocal->workExperiences as $w)
            @php
              $period = [];
              if(!empty($w->start_date)) $period[] = \Carbon\Carbon::parse($w->start_date)->format('Y');
              if(!empty($w->current)) $period[] = 'Present';
              elseif(!empty($w->end_date)) $period[] = \Carbon\Carbon::parse($w->end_date)->format('Y');
            @endphp
            <div class="timeline-item">
              <div class="timeline-year">{{ count($period) ? implode(' - ', $period) : '' }}</div>
              <div class="timeline-content">
                <h4 class="timeline-title">{{ $w->position }}</h4>
                @if($w->company)<div class="timeline-sub">{{ $w->company }}</div>@endif
                @if($w->description)<div class="desc">{{ $w->description }}</div>@endif
              </div>
            </div>
          @endforeach
        </div>
      @endif

      @if(($cvLocal?->courses && $cvLocal->courses->count()))
        <div class="section">
          <h3>Courses & Achievements</h3>
          @foreach($cvLocal->courses as $c)
            <div class="timeline-item">
              <div class="timeline-year">&nbsp;</div>
              <div class="timeline-content">
                <h4 class="timeline-title">{{ $c->name }}</h4>
                @if($c->institution)<div class="timeline-sub">{{ $c->institution }}</div>@endif
                @if(!empty($c->duration) || !empty($c->has_certificate))
                  <div class="desc">@if(!empty($c->duration)) Duration: {{ $c->duration }}. @endif @if(!empty($c->has_certificate)) Certificate: Yes. @endif</div>
                @endif
              </div>
            </div>
          @endforeach
        </div>
      @endif

    </div>
  </div>
</div>

</body>
</html>
