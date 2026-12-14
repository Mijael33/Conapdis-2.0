@extends('layout.default')

@section('title','Currículum | CONAPDIS')
@section('styles')
<style>
:root{
  --cv-dark:#0b1222; --cv-blue:#214f9b; --cv-blue-600:#1a4390; --cv-accent:#2b6cb0; --cv-surface:#ffffff;
  --cv-muted:#64748b; --cv-border:#e2e8f0; --cv-good:#22c55e; --cv-pill:#e5eefc;
}
.cv-wrap{max-width:980px;margin:2rem auto;background:var(--cv-surface);box-shadow:0 10px 30px rgba(2,6,23,.15);border-radius:1rem;overflow:hidden}
.cv-head{background:linear-gradient(135deg,var(--cv-dark) 0%, #0f1a33 70%, #0b1222 100%);color:#fff;padding:2rem}
.cv-name{font-weight:900;font-size:2.4rem;letter-spacing:.5px;margin:0}
.cv-role{font-weight:700;color:#c7d2fe;margin-top:.25rem}
.cv-grid{display:grid;grid-template-columns:320px 1fr}
.cv-left{background:#1f3b6c;color:#fff;padding:2rem}
.cv-photo{width:150px;height:150px;border-radius:50%;overflow:hidden;border:6px solid rgba(255,255,255,.15);background:#102447;display:flex;align-items:center;justify-content:center;margin-bottom:1.25rem}
.cv-photo img{width:100%;height:100%;object-fit:cover}
.cv-initials{font-size:3rem;font-weight:800;color:#fff}
.cv-block{margin:1.25rem 0}
.cv-block h3{font-size:1.05rem;text-transform:uppercase;letter-spacing:.5px;margin:0 0 .8rem 0;color:#e8eeff;display:flex;align-items:center;gap:.5rem}
.cv-block h3 i{color:#bcd0ff}
.cv-kv{margin:.35rem 0}
.cv-kv .k{display:block;font-size:.8rem;color:#c7d2fe}
.cv-kv .v{font-weight:600;color:#fff}
.cv-skill, .cv-lang{margin:.5rem 0}
.cv-meter{height:8px;background:rgba(255,255,255,.25);border-radius:999px;overflow:hidden}
.cv-bar{height:8px;background:#5fb3ff;border-radius:999px;width:0}
.cv-section{padding:2rem}
.cv-section h3{margin:0 0 1rem 0;font-size:1.1rem;color:#0b1222;display:flex;align-items:center;gap:.6rem}
.cv-section h3 i{color:#214f9b}
.cv-timeline{display:flex;flex-direction:column;gap:1rem}
.cv-item{background:#fff;border:1px solid var(--cv-border);border-radius:.75rem;padding:1rem}
.cv-item .period{display:inline-flex;align-items:center;gap:.5rem;background:var(--cv-pill);color:#1e3a8a;border-radius:999px;padding:.25rem .6rem;font-weight:700;font-size:.85rem}
.cv-item .title{font-weight:800;margin:.5rem 0 .25rem 0;color:#0b1222}
.cv-item .sub{color:#334155;font-weight:600}
.cv-item .desc{color:#334155;margin-top:.35rem}
@media print{ body{background:#fff} .cv-wrap{box-shadow:none;margin:0;max-width:100%} .no-print{display:none!important} .cv-head{padding:1.2rem} .cv-section{padding:1rem 1.2rem} }
</style>
@endsection

@section('content')
@php
    use Illuminate\Support\Str;
    $p = $persona ?? null;
    $cvLocal = $cv ?? null;
    $fullName = trim((string)($p->nombres ?? '') . ' ' . (string)($p->apellidos ?? ''));
    $initials = Str::upper(Str::substr($p->nombres ?? '', 0, 1) . Str::substr($p->apellidos ?? '', 0, 1));
    if ($initials === '') { $initials = 'PCD'; }
@endphp

<div class="no-print" style="max-width:980px;margin:0 auto;display:flex;justify-content:flex-end;padding:1rem;gap:.5rem">
  <a href="{{ route('admin.pcd_cv.index') }}" class="btn btn-secondary">Volver</a>
  <button class="btn btn-primary" onclick="window.print()"><i class="fas fa-print me-2" aria-hidden="true"></i>Imprimir</button>
</div>

<div class="cv-wrap">
  <div class="cv-head">
    <div class="cv-name">{{ $fullName !== '' ? Str::upper($fullName) : 'PERFIL PCD' }}</div>
    @if(!empty($cvLocal?->headline))
      <div class="cv-role">{{ Str::upper($cvLocal->headline) }}</div>
    @endif
    @if(!empty($cvLocal?->about))
      <p style="max-width:900px;margin:.6rem 0 0 0;color:#e7eaf6">{{ $cvLocal->about }}</p>
    @endif
  </div>
  <div class="cv-grid">
    <aside class="cv-left">
      <div class="cv-photo">
        @if($cvLocal && !empty($cvLocal->photo_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($cvLocal->photo_path))
          <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($cvLocal->photo_path) }}" alt="Foto de {{ $fullName }}" />
        @else
          <div class="cv-initials" role="img" aria-label="Iniciales de {{ $fullName }}">{{ $initials }}</div>
        @endif
      </div>

      @if(($cvLocal?->skills && $cvLocal->skills->count() > 0))
      <div class="cv-block">
        <h3><i class="fas fa-wand-magic-sparkles" aria-hidden="true"></i> Habilidades</h3>
        @foreach($cvLocal->skills as $s)
          @php $pct = max(0, min(100, (int)round((($s->proficiency ?? 0)/5)*100))); @endphp
          <div class="cv-skill">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:.5rem"><span>{{ $s->name }}</span><span style="font-size:.85rem;color:#dbeafe">{{ $pct }}%</span></div>
            <div class="cv-meter"><div class="cv-bar" style="width: {{ $pct }}%"></div></div>
          </div>
        @endforeach
      </div>
      @endif

      @if(($cvLocal?->languages && $cvLocal->languages->count() > 0))
      <div class="cv-block">
        <h3><i class="fas fa-language" aria-hidden="true"></i> Idiomas</h3>
        @foreach($cvLocal->languages as $l)
          @php
            $map = [ 'Básico'=>35, 'Intermedio'=>65, 'Avanzado'=>85, 'Nativo'=>100 ];
            $pct = $map[$l->level] ?? 60;
          @endphp
          <div class="cv-lang">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:.5rem"><span>{{ $l->name }}</span><span style="font-size:.85rem;color:#dbeafe">{{ $l->level }}</span></div>
            <div class="cv-meter"><div class="cv-bar" style="width: {{ $pct }}%"></div></div>
          </div>
        @endforeach
      </div>
      @endif

      @if(!empty($p?->telefono1) || !empty($p?->correo_electronico) || !empty($p?->estado_id))
      <div class="cv-block">
        <h3><i class="fas fa-address-book" aria-hidden="true"></i> Contacto</h3>
        @if(!empty($p?->telefono1))
          <div class="cv-kv"><span class="k">Teléfono</span><span class="v">{{ $p->telefono1 }}</span></div>
        @endif
        @if(!empty($p?->correo_electronico))
          <div class="cv-kv"><span class="k">Email</span><span class="v">{{ $p->correo_electronico }}</span></div>
        @endif
        @php
          $addr = [];
          if(!empty($p?->av_o_calle)) $addr[] = $p->av_o_calle;
          if(!empty($p?->edif_o_casa)) $addr[] = $p->edif_o_casa;
          if(!empty($p?->sector_id)) $addr[] = 'Sector: '.$p->sector_id;
          if(!empty($p?->municipio_id)) $addr[] = 'Municipio: '.$p->municipio_id;
          if(!empty($p?->estado_id)) $addr[] = 'Estado: '.$p->estado_id;
        @endphp
        @if(count($addr) > 0)
          <div class="cv-kv"><span class="k">Dirección</span><span class="v">{{ implode(', ', $addr) }}</span></div>
        @endif
      </div>
      @endif

      @if(($cvLocal?->references && $cvLocal->references->count() > 0))
      <div class="cv-block">
        <h3><i class="fas fa-id-badge" aria-hidden="true"></i> Referencias</h3>
        @foreach($cvLocal->references as $r)
          <div class="cv-kv"><span class="k">{{ $r->relationship ?? 'Referencia' }}</span><span class="v">{{ $r->name }}@if(!empty($r->phone)) • {{ $r->phone }}@endif</span></div>
        @endforeach
      </div>
      @endif

    </aside>
    <main class="cv-section">
      @if(($cvLocal?->academicRecords && $cvLocal->academicRecords->count() > 0))
      <section class="cv-section-block">
        <h3><i class="fas fa-graduation-cap" aria-hidden="true"></i> Educación y Formación</h3>
        <div class="cv-timeline">
          @foreach($cvLocal->academicRecords as $a)
            <article class="cv-item">
              @php
                $period = [];
                if(!empty($a->start_date)) $period[] = \Carbon\Carbon::parse($a->start_date)->format('Y');
                if(!empty($a->end_date)) $period[] = \Carbon\Carbon::parse($a->end_date)->format('Y');
                elseif(!empty($a->in_progress)) $period[] = 'Actual';
              @endphp
              @if(count($period)>0)
                <div class="period"><i class="far fa-calendar" aria-hidden="true"></i> {{ implode(' - ', $period) }}</div>
              @endif
              <div class="title">{{ $a->level }}</div>
              @if(!empty($a->institution))<div class="sub">{{ $a->institution }}</div>@endif
              @if(!empty($a->degree_title))<div class="desc">{{ $a->degree_title }}</div>@endif
            </article>
          @endforeach
        </div>
      </section>
      @endif

      @if(($cvLocal?->workExperiences && $cvLocal->workExperiences->count() > 0))
      <section class="cv-section-block" style="margin-top:1.25rem">
        <h3><i class="fas fa-briefcase" aria-hidden="true"></i> Experiencia Laboral</h3>
        <div class="cv-timeline">
          @foreach($cvLocal->workExperiences as $w)
            <article class="cv-item">
              @php
                $period = [];
                if(!empty($w->start_date)) $period[] = \Carbon\Carbon::parse($w->start_date)->format('Y');
                if(!empty($w->current)) $period[] = 'Actual';
                elseif(!empty($w->end_date)) $period[] = \Carbon\Carbon::parse($w->end_date)->format('Y');
              @endphp
              @if(count($period)>0)
                <div class="period"><i class="far fa-calendar" aria-hidden="true"></i> {{ implode(' - ', $period) }}</div>
              @endif
              <div class="title">{{ $w->position }}</div>
              @if(!empty($w->company))<div class="sub">{{ $w->company }}</div>@endif
              @if(!empty($w->description))<div class="desc">{{ $w->description }}</div>@endif
            </article>
          @endforeach
        </div>
      </section>
      @endif

      @if(($cvLocal?->courses && $cvLocal->courses->count() > 0))
      <section class="cv-section-block" style="margin-top:1.25rem">
        <h3><i class="fas fa-trophy" aria-hidden="true"></i> Logros y Cursos</h3>
        <div class="cv-timeline">
          @foreach($cvLocal->courses as $c)
            <article class="cv-item">
              <div class="title">{{ $c->name }}</div>
              @if(!empty($c->institution))<div class="sub">{{ $c->institution }}</div>@endif
              @if(!empty($c->duration) || !empty($c->has_certificate))
                <div class="desc">
                  @if(!empty($c->duration)) Duración: {{ $c->duration }}. @endif
                  @if(!empty($c->has_certificate)) Certificado: Sí. @endif
                </div>
              @endif
            </article>
          @endforeach
        </div>
      </section>
      @endif

    </main>
  </div>
</div>
@endsection
