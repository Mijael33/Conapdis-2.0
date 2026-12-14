<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Currículum</title>
<style>
/* Página y base */
@page { margin: 26px 24px 28px 24px; }
* { box-sizing: border-box; }
body { margin:0; font-family: DejaVu Sans, Arial, Helvetica, sans-serif; color:#1a2230; font-size:11.2px; line-height:1.4; }

/* Encabezado estable (sin posiciones absolutas) */
.hdr { background:#0d2642; color:#fff; padding:12px 16px;  border-radius:15px 15px 0px 0px; }
.hdr-table { width:100%; border-collapse:collapse; }
.hdr-table td { vertical-align:middle; }
.hdr-photo { width:120px;margin-right:12px; }
.avatar { width:80px; height:80px; border-radius:50%; overflow:hidden; background:#174876; border:4px solid #174876; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:28px; }
.avatar img { width:100%; height:100%; object-fit:cover; }
.hdr-name { font-size:22px; font-weight:800; letter-spacing:.4px; margin:0 0 4px 0; }
.hdr-role { font-size:12px; font-weight:600; color:#89c6ff; margin:0 0 4px 0; }
.hdr-summary { color:#d8e7f5; margin:0; }

/* Grid de dos columnas basado en tabla (muy estable en DomPDF) */
.grid { width:100%; border-collapse:collapse; border-spacing:0 0; margin-top:0px; }
.left { width:220px; background:#154a86; color:#f5f9ff; padding:14px 14px 14px 14px;border-radius:0px 0px 0px 15px; }
.right { padding-left:18px; padding-right:18px; border-right:1px solid #d2dce6; border-bottom:1px solid #d2dce6;  }

/* Bloques de la izquierda */
.sb { margin:0 0 16px 0; }
.sb h3 { margin:0 0 8px 0; font-size:11.2px; font-weight:700; letter-spacing:.6px; text-transform:uppercase; border-bottom:1px solid rgba(255,255,255,.25); padding-bottom:3px; }
.bar-wrap { margin-top:3px; height:5px; background:rgba(255,255,255,.22); border-radius:3px; overflow:hidden; }
.bar { height:5px; background:#4fb2ff; }
.line { margin:0 0 8px 0; }
.kv { margin:0 0 5px 0; }
.kv .k { font-size:9.2px; text-transform:uppercase; letter-spacing:.5px; opacity:.75; }
.kv .v { font-weight:600; font-size:10.6px; }
.ref { margin:0 0 5px 0; font-size:10.5px; }

/* Secciones derecha */
.section { page-break-inside: avoid; margin:0 0 16px 0; }
.section h2 { margin:6px 0 8px 0; font-size:12.6px; font-weight:700; letter-spacing:.5px; text-transform:uppercase; color:#0d2642; border-bottom:1px solid #d2dce6; padding-bottom:4px; }
.card { page-break-inside: avoid; margin:0 0 10px 0; padding:9px 11px 7px 11px; border:1px solid #d9e2ec; border-radius:5px; }
.period { display:inline-block; background:#155ea6; color:#fff; font-size:9.5px; font-weight:700; padding:2px 7px; border-radius:10px; letter-spacing:.4px; margin-bottom:6px; }
.title { margin:2px 0 2px 0; font-weight:700; font-size:12px; }
.org { font-size:10.6px; font-weight:600; color:#2a3d53; }
.desc { margin-top:3px; font-size:10.4px; color:#374e63; }

/* Utilidades */
.muted { opacity:.6; }

</style>
</head>
<body>
@php
    use Illuminate\Support\Str;
    $p = $persona ?? null;
    $cvLocal = $pcd_cv ?? null;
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

<div class="hdr">
  <table class="hdr-table">
    <tr>
      <td class="hdr-photo">
        <div class="avatar">
          @if($photoPath)
            <img src="file://{{ $photoPath }}" alt="" />
          @else
            {{ $initials }}
          @endif
        </div>
      </td>
      <td>
        <div class="hdr-name">{{ $fullName !== '' ? Str::upper($fullName) : 'PERFIL PCD' }}</div>
        @if(!empty($cvLocal?->headline))<div class="hdr-role">{{ Str::upper($cvLocal->headline) }}</div>@endif
        @if(!empty($cvLocal?->about))<p class="hdr-summary">{{ $cvLocal->about }}</p>@endif
      </td>
    </tr>
  </table>
  </div>

<table class="grid">
  <tr>
    <td class="left">
      @if(($cvLocal?->skills && $cvLocal->skills->count()))
        <div class="sb">
          <h3>Habilidades</h3>
          @foreach($cvLocal->skills as $s)
            @php $pct = max(0, min(100, (int)round((($s->proficiency ?? 0)/5)*100))); @endphp
            <div class="line">
              <div style="display:flex;align-items:center;justify-content:space-between;font-weight:600;font-size:10.6px;">
                <span>{{ $s->name }}</span>
                <span class="muted" style="font-size:9px;">{{ $pct }}%</span>
              </div>
              <div class="bar-wrap"><div class="bar" style="width:{{ $pct }}%"></div></div>
            </div>
          @endforeach
        </div>
      @endif

      @if(($cvLocal?->languages && $cvLocal->languages->count()))
        <div class="sb">
          <h3>Idiomas</h3>
          @foreach($cvLocal->languages as $l)
            @php $pct = $levelMap[$l->level] ?? 55; @endphp
            <div class="line">
              <div style="display:flex;align-items:center;justify-content:space-between;font-weight:600;font-size:10.6px;">
                <span>{{ $l->name }}</span>
                <span class="muted" style="font-size:9px;">{{ $l->level }}</span>
              </div>
              <div class="bar-wrap"><div class="bar" style="width:{{ $pct }}%"></div></div>
            </div>
          @endforeach
        </div>
      @endif

      @if(!empty($p?->telefono1) || !empty($p?->correo_electronico) || !empty($address))
        <div class="sb">
          <h3>Contacto</h3>
          @if(!empty($p?->telefono1))<div class="kv"><div class="k">Teléfono</div><div class="v">{{ $p->telefono1 }}</div></div>@endif
          @if(!empty($p?->correo_electronico))<div class="kv"><div class="k">Email</div><div class="v">{{ $p->correo_electronico }}</div></div>@endif
          @if(!empty($address))<div class="kv"><div class="k">Dirección</div><div class="v">{{ $address }}</div></div>@endif
        </div>
      @endif

      @if(($cvLocal?->references && $cvLocal->references->count()))
        <div class="sb">
          <h3>Referencias</h3>
          @foreach($cvLocal->references as $r)
            <div class="ref"><strong>{{ $r->name }}</strong>@if($r->relationship) <span class="muted"> ({{ $r->relationship }})</span>@endif @if($r->phone) • {{ $r->phone }}@endif</div>
          @endforeach
        </div>
      @endif
    </td>
    <td class="right">
      @if(($cvLocal?->academicRecords && $cvLocal->academicRecords->count()))
        <div class="section">
          <h2>Educación y Formación</h2>
          @foreach($cvLocal->academicRecords as $a)
            @php
              $period = [];
              if(!empty($a->start_date)) $period[] = \Carbon\Carbon::parse($a->start_date)->format('Y');
              if(!empty($a->end_date)) $period[] = \Carbon\Carbon::parse($a->end_date)->format('Y');
              elseif(!empty($a->in_progress)) $period[] = 'Actual';
            @endphp
            <div class="card">
              @if(count($period))<div class="period">{{ implode(' - ', $period) }}</div>@endif
              <div class="title">{{ $a->level }}</div>
              @if($a->institution)<div class="org">{{ $a->institution }}</div>@endif
              @if($a->degree_title)<div class="desc">{{ $a->degree_title }}</div>@endif
            </div>
          @endforeach
        </div>
      @endif

      @if(($cvLocal?->workExperiences && $cvLocal->workExperiences->count()))
        <div class="section">
          <h2>Experiencia Laboral</h2>
          @foreach($cvLocal->workExperiences as $w)
            @php
              $period = [];
              if(!empty($w->start_date)) $period[] = \Carbon\Carbon::parse($w->start_date)->format('Y');
              if(!empty($w->current)) $period[] = 'Actual';
              elseif(!empty($w->end_date)) $period[] = \Carbon\Carbon::parse($w->end_date)->format('Y');
            @endphp
            <div class="card">
              @if(count($period))<div class="period">{{ implode(' - ', $period) }}</div>@endif
              <div class="title">{{ $w->position }}</div>
              @if($w->company)<div class="org">{{ $w->company }}</div>@endif
              @if($w->description)<div class="desc">{{ $w->description }}</div>@endif
            </div>
          @endforeach
        </div>
      @endif

      @if(($cvLocal?->courses && $cvLocal->courses->count()))
        <div class="section">
          <h2>Cursos y Logros</h2>
          @foreach($cvLocal->courses as $c)
            <div class="card">
              <div class="title">{{ $c->name }}</div>
              @if($c->institution)<div class="org">{{ $c->institution }}</div>@endif
              @if(!empty($c->duration) || !empty($c->has_certificate))
                <div class="desc">
                  @if(!empty($c->duration)) Duración: {{ $c->duration }}. @endif
                  @if(!empty($c->has_certificate)) Certificado: Sí. @endif
                </div>
              @endif
            </div>
          @endforeach
        </div>
      @endif
    </td>
  </tr>
</table>

</body>
</html>
