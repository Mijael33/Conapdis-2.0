<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Currículum</title>
<style>
/* Page + base */
@page { margin:28px 26px 30px 26px; }
*{ box-sizing:border-box; }
body{ margin:0; font-family: DejaVu Sans, Arial, Helvetica, sans-serif; color:#1d2530; font-size:11.2px; line-height:1.4; }
/* Layout */
.cv-wrapper{ width:100%; }
.cv-header{ display:table; width:100%; background:#0d2642; color:#fff; padding:12px 16px; page-break-after: avoid; }
.hdr-left{ display:table-cell; width:100px; vertical-align:middle; }
.hdr-right{ display:table-cell; vertical-align:middle; padding-left:14px; }
.cv-photo{ width:88px; height:88px; border-radius:50%; overflow:hidden; background:#174876; display:flex; align-items:center; justify-content:center; font-size:28px; font-weight:700; border:4px solid #174876; }
.cv-photo img{ width:100%; height:100%; object-fit:cover; }
.cv-headings{ display:block; }
.cv-name{ margin:0 0 4px 0; font-size:22px; font-weight:800; letter-spacing:.5px; }
.cv-role{ margin:0 0 6px 0; font-size:12px; font-weight:600; color:#89c6ff; letter-spacing:.4px; }
.cv-summary{ margin:0; font-size:11px; color:#d8e7f5; }
/* Two column body (floats for DomPDF stability) */
.cv-body{ width:100%; margin-top:8px; page-break-before: avoid; }
.col-left{ float:left; width:28%; background:#154a86; color:#f5f9ff; padding:14px 16px 14px 16px; }
.col-right{ margin-left:30%; padding-left:18px; }
.cv-body:after{ content:""; display:block; clear:both; }
/* Blocks left */
.sb-block{ margin:0 0 18px 0; }
.sb-title{ margin:0 0 8px 0; font-size:11.3px; font-weight:700; letter-spacing:.6px; text-transform:uppercase; border-bottom:1px solid rgba(255,255,255,.25); padding-bottom:3px; }
.skill, .lang{ margin:0 0 8px 0; }
.skill-name, .lang-name{ font-weight:600; font-size:10.8px; display:flex; align-items:center; }
.icon{ width:12px; height:12px; margin-right:5px; display:inline-block; }
.bar-wrap{ margin-top:3px; height:5px; background:rgba(255,255,255,.22); border-radius:3px; overflow:hidden; }
.bar{ height:5px; background:#4fb2ff; }
.kv{ margin:0 0 5px 0; }
.kv-label{ font-size:9.2px; text-transform:uppercase; letter-spacing:.5px; opacity:.75; }
.kv-value{ font-weight:600; font-size:10.6px; }
.ref-item{ margin:0 0 5px 0; font-size:10.5px; }
.muted{ opacity:.55; }
/* Right sections */
.section{ margin:0 0 18px 0; page-break-inside:avoid; }
.section-title{ margin:4px 0 10px 0; font-size:12.6px; font-weight:700; letter-spacing:.5px; text-transform:uppercase; color:#0d2642; border-bottom:1px solid #d2dce6; padding-bottom:4px; }
.entry{ margin:0 0 12px 0; padding:10px 12px 8px 12px; border:1px solid #d9e2ec; border-radius:5px; page-break-inside:avoid; }
.entry-period{ display:inline-block; background:#155ea6; color:#fff; font-size:9.5px; font-weight:700; padding:2px 7px; border-radius:10px; letter-spacing:.4px; margin-bottom:6px; }
.entry-role{ margin:2px 0 2px 0; font-weight:700; font-size:12px; }
.entry-org{ font-size:10.6px; font-weight:600; color:#2a3d53; }
.entry-desc{ margin-top:3px; font-size:10.4px; color:#374e63; }
/* Page break handling */
.entry, .section{ overflow:hidden; }
/* Try to keep header with next block */
.cv-header, .cv-body { page-break-inside: avoid; }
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
@endphp
<div class="cv-wrapper">
  <div class="cv-header">
    <div class="hdr-left">
      <div class="cv-photo">
        @if($photoPath)
          <img src="file://{{ $photoPath }}" alt="" />
        @else
          {{ $initials }}
        @endif
      </div>
    </div>
    <div class="hdr-right">
      <div class="cv-headings">
        <h1 class="cv-name">{{ $fullName !== '' ? Str::upper($fullName) : 'PERFIL PCD' }}</h1>
        @if(!empty($cvLocal?->headline))<div class="cv-role">{{ Str::upper($cvLocal->headline) }}</div>@endif
        @if(!empty($cvLocal?->about))<p class="cv-summary">{{ $cvLocal->about }}</p>@endif
      </div>
    </div>
  </div>

  @php
      $addrParts = [];
      if(!empty($p?->av_o_calle)) $addrParts[] = $p->av_o_calle;
      if(!empty($p?->edif_o_casa)) $addrParts[] = $p->edif_o_casa;
      if(!empty($p?->sector_id)) $addrParts[] = 'Sector '.$p->sector_id;
      if(!empty($p?->municipio_id)) $addrParts[] = 'Municipio '.$p->municipio_id;
      if(!empty($p?->estado_id)) $addrParts[] = 'Estado '.$p->estado_id;
      $address = implode(', ', $addrParts);
  @endphp

  <div class="cv-body">
    <div class="col-left">
      @if(($cvLocal?->skills && $cvLocal->skills->count()))
        <div class="sb-block">
          <h3 class="sb-title">Habilidades</h3>
          @foreach($cvLocal->skills as $s)
            @php $pct = max(0, min(100, (int)round((($s->proficiency ?? 0)/5)*100))); @endphp
            <div class="skill">
              <div class="skill-name"><span class="icon"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="6" cy="6" r="5" stroke="#9fd4ff" stroke-width="2"/></svg></span>{{ $s->name }} <span style="margin-left:auto;font-size:9px;opacity:.65;">{{ $pct }}%</span></div>
              <div class="bar-wrap"><div class="bar" style="width:{{ $pct }}%"></div></div>
            </div>
          @endforeach
        </div>
      @endif

      @if(($cvLocal?->languages && $cvLocal->languages->count()))
        <div class="sb-block">
          <h3 class="sb-title">Idiomas</h3>
          @foreach($cvLocal->languages as $l)
            @php $pct = $levelMap[$l->level] ?? 55; @endphp
            <div class="lang">
              <div class="lang-name"><span class="icon"><svg width="12" height="12" viewBox="0 0 12 12" xmlns="http://www.w3.org/2000/svg"><path d="M1 6h10M6 1v10" stroke="#9fd4ff" stroke-width="2"/></svg></span>{{ $l->name }} <span style="margin-left:auto;font-size:9px;opacity:.65;">{{ $l->level }}</span></div>
              <div class="bar-wrap"><div class="bar" style="width:{{ $pct }}%"></div></div>
            </div>
          @endforeach
        </div>
      @endif

      @if(!empty($p?->telefono1) || !empty($p?->correo_electronico) || !empty($address))
        <div class="sb-block">
          <h3 class="sb-title">Contacto</h3>
          @if(!empty($p?->telefono1))<div class="kv"><div class="kv-label">Teléfono</div><div class="kv-value">{{ $p->telefono1 }}</div></div>@endif
          @if(!empty($p?->correo_electronico))<div class="kv"><div class="kv-label">Email</div><div class="kv-value">{{ $p->correo_electronico }}</div></div>@endif
          @if(!empty($address))<div class="kv"><div class="kv-label">Dirección</div><div class="kv-value">{{ $address }}</div></div>@endif
        </div>
      @endif

      @if(($cvLocal?->references && $cvLocal->references->count()))
        <div class="sb-block">
          <h3 class="sb-title">Referencias</h3>
          @foreach($cvLocal->references as $r)
            <div class="ref-item"><strong>{{ $r->name }}</strong>@if($r->relationship) <span class="muted"> ({{ $r->relationship }})</span>@endif @if($r->phone) • {{ $r->phone }}@endif</div>
          @endforeach
        </div>
      @endif
    </div>
    <div class="col-right">
      <main class="content">
  @if(($cvLocal?->academicRecords && $cvLocal->academicRecords->count()))
  <section class="section">
    <h2 class="section-title">Educación y Formación</h2>
    @foreach($cvLocal->academicRecords as $a)
      @php
        $period = [];
        if(!empty($a->start_date)) $period[] = \Carbon\Carbon::parse($a->start_date)->format('Y');
        if(!empty($a->end_date)) $period[] = \Carbon\Carbon::parse($a->end_date)->format('Y');
        elseif(!empty($a->in_progress)) $period[] = 'Actual';
      @endphp
      <div class="entry">
        @if(count($period))<div class="entry-period">{{ implode(' - ', $period) }}</div>@endif
        <div class="entry-role">{{ $a->level }}</div>
        @if($a->institution)<div class="entry-org">{{ $a->institution }}</div>@endif
        @if($a->degree_title)<div class="entry-desc">{{ $a->degree_title }}</div>@endif
      </div>
    @endforeach
  </section>
  @endif

  @if(($cvLocal?->workExperiences && $cvLocal->workExperiences->count()))
  <section class="section">
    <h2 class="section-title">Experiencia Laboral</h2>
    @foreach($cvLocal->workExperiences as $w)
      @php
        $period = [];
        if(!empty($w->start_date)) $period[] = \Carbon\Carbon::parse($w->start_date)->format('Y');
        if(!empty($w->current)) $period[] = 'Actual';
        elseif(!empty($w->end_date)) $period[] = \Carbon\Carbon::parse($w->end_date)->format('Y');
      @endphp
      <div class="entry">
        @if(count($period))<div class="entry-period">{{ implode(' - ', $period) }}</div>@endif
        <div class="entry-role">{{ $w->position }}</div>
        @if($w->company)<div class="entry-org">{{ $w->company }}</div>@endif
        @if($w->description)<div class="entry-desc">{{ $w->description }}</div>@endif
      </div>
    @endforeach
  </section>
  @endif

  @if(($cvLocal?->courses && $cvLocal->courses->count()))
  <section class="section">
    <h2 class="section-title">Cursos y Logros</h2>
    @foreach($cvLocal->courses as $c)
      <div class="entry">
        <div class="entry-role">{{ $c->name }}</div>
        @if($c->institution)<div class="entry-org">{{ $c->institution }}</div>@endif
        @if(!empty($c->duration) || !empty($c->has_certificate))
          <div class="entry-desc">
            @if(!empty($c->duration)) Duración: {{ $c->duration }}. @endif
            @if(!empty($c->has_certificate)) Certificado: Sí. @endif
          </div>
        @endif
      </div>
    @endforeach
  </section>
  @endif
      </main>
    </div>
  </div>
</div>
</body>
</html>
