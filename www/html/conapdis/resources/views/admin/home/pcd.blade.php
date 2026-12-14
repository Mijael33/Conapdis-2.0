@extends('layout.default')

@section('title', 'Mi Tablero PCD | CONAPDIS')

@section('content')
<main id="main-content" class="container-xxl py-7" role="main" aria-labelledby="pcd-dashboard-title">
  

  <header class="pcd-hero mb-6 position-relative overflow-hidden" aria-describedby="pcd-hero-desc">
    <div class="pcd-hero-bg" aria-hidden="true"></div>
    <h1 id="pcd-dashboard-title" class="fw-bold">Mi Tablero PCD</h1>
    <p id="pcd-hero-desc" class="mb-0">Recursos y enlaces útiles basados en la normativa venezolana vigente (2025) y orientación general.</p>
  </header>

  <div id="pcd-status" class="visually-hidden" aria-live="polite"></div>

  <div class="row g-4">
    <!-- Derechos y Normativa -->
    <div class="col-12 col-xl-6">
      <section class="card h-100 pcd-card pcd-accent-legal reveal" role="region" aria-labelledby="normativa-title">
        <div class="card-header d-flex align-items-center">
          <i class="fas fa-scale-balanced me-2 text-primary" aria-hidden="true"></i>
          <h2 id="normativa-title" class="h5 mb-0">Derechos y Normativa (2025)</h2>
        </div>
        <div class="card-body">
          <ul class="mb-0">
            <li class="mb-2">
              <strong>Constitución de la República Bolivariana de Venezuela</strong> — Principios de igualdad, no discriminación y protección a las personas con discapacidad (Arts. 21, 81, 86).
            </li>
            <li class="mb-2">
              <strong>Ley para las Personas con Discapacidad</strong> (reformas y normativa vigente a 2025):
              acceso a la salud, rehabilitación, educación inclusiva, trabajo digno, accesibilidad universal, y participación social. Consagra el rol del CONAPDIS.
            </li>
            <li class="mb-2">
              <strong>Ley Orgánica del Trabajo, los Trabajadores y las Trabajadoras (LOTTT)</strong> — Medidas de inserción laboral, ajustes razonables y protección contra despidos discriminatorios.
            </li>
            <li class="mb-2">
              <strong>Normas de Accesibilidad</strong> en espacios públicos, transporte y servicios digitales: obligación de ajustes razonables y accesibilidad progresiva.
            </li>
            <li class="mb-2">
              <strong>Convención sobre los Derechos de las Personas con Discapacidad (ONU)</strong> — Marco internacional que respalda la normativa nacional.
            </li>
          </ul>
          <p class="small text-muted mt-3">
            Nota: Este módulo es informativo. Para asesoría legal personalizada, comunícate con nuestros canales oficiales.
          </p>
        </div>
      </section>
    </div>

    <!-- Trámites y Certificación -->
    <div class="col-12 col-xl-6">
      <section class="card h-100 pcd-card pcd-accent-id reveal" role="region" aria-labelledby="tramites-title">
        <div class="card-header d-flex align-items-center">
          <i class="fas fa-id-card me-2 text-primary" aria-hidden="true"></i>
          <h2 id="tramites-title" class="h5 mb-0">Trámites y Certificación</h2>
        </div>
        <div class="card-body">
          <ul class="mb-0">
            <li class="mb-2">Información sobre <strong>certificación PCD</strong> (requisitos, pasos, citas, documentos).</li>
            <li class="mb-2">Canales de atención: presencial y en línea, con <strong>ajustes razonables</strong> para la atención.</li>
            <li class="mb-2">Recordatorios sobre <strong>renovación</strong> y cuidado de documentación.</li>
          </ul>
          <div class="mt-3 d-flex flex-wrap gap-2">
            @if(Route::has('admin.certificaciones.index'))
              <a href="{{ route('admin.certificaciones.index') }}" class="btn btn-sm btn-primary" aria-label="Ir a certificaciones">
                <i class="fas fa-file-signature me-2" aria-hidden="true"></i> Certificaciones
              </a>
            @endif
            @if(Route::has('admin.pcd_cv.index'))
              <a href="{{ route('admin.pcd_cv.index') }}" class="btn btn-sm btn-outline-primary" aria-label="Editar mi CV">
                <i class="fas fa-user-tie me-2" aria-hidden="true"></i> Mi CV
              </a>
            @endif
          </div>
        </div>
      </section>
    </div>

    <!-- Empleo y Formación -->
    <div class="col-12 col-xl-6">
      <section class="card h-100 pcd-card pcd-accent-work reveal" role="region" aria-labelledby="empleo-title">
        <div class="card-header d-flex align-items-center">
          <i class="fas fa-briefcase me-2 text-primary" aria-hidden="true"></i>
          <h2 id="empleo-title" class="h5 mb-0">Empleo y Formación</h2>
        </div>
        <div class="card-body">
          <ul class="mb-0">
            <li class="mb-2">Buenas prácticas para <strong>búsqueda de empleo</strong> inclusiva y preparación de entrevistas.</li>
            <li class="mb-2">Derecho a <strong>ajustes razonables</strong> y accesibilidad en el puesto de trabajo.</li>
            <li class="mb-2">Ruta de <strong>formación y certificaciones</strong> (cursos cortos, talleres, educación continua).</li>
          </ul>
        </div>
      </section>
    </div>

    <!-- Salud, Rehabilitación y Apoyos -->
    <div class="col-12 col-xl-6">
      <section class="card h-100 pcd-card pcd-accent-health reveal" role="region" aria-labelledby="salud-title">
        <div class="card-header d-flex align-items-center">
          <i class="fas fa-heartbeat me-2 text-primary" aria-hidden="true"></i>
          <h2 id="salud-title" class="h5 mb-0">Salud, Rehabilitación y Apoyos</h2>
        </div>
        <div class="card-body">
          <ul class="mb-0">
            <li class="mb-2">Acceso a <strong>servicios de salud</strong> y rehabilitación, con prioridad para la accesibilidad.</li>
            <li class="mb-2"><strong>Apoyos técnicos</strong> (sillas, prótesis, ayudas auditivas) y rutas de solicitud.</li>
            <li class="mb-2">Red de <strong>organizaciones</strong> y líneas de atención para orientación y asistencia.</li>
          </ul>
        </div>
      </section>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script>
  // Anuncio accesible al cargar el tablero
  document.addEventListener('DOMContentLoaded', function(){
    var s = document.getElementById('pcd-status');
    if(s){ s.textContent=''; s.textContent='Tablero PCD cargado'; }

    // Reveal-on-scroll con respeto a reduced motion
    try {
      var prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (!prefersReduced && 'IntersectionObserver' in window) {
        var io = new IntersectionObserver(function(entries){
          entries.forEach(function(entry){
            if(entry.isIntersecting){ entry.target.classList.add('reveal-in'); io.unobserve(entry.target); }
          });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal').forEach(function(el){ io.observe(el); });
      }
    } catch(e) {}
  });
</script>
@endpush

@push('styles')
<style>
  /* Hero con gradiente accesible y wave decorativa */
  .pcd-hero { padding: 2rem 1.25rem; border-radius: .75rem; background: linear-gradient(135deg, rgba(29,78,216,.08), rgba(14,165,233,.08)); }
  .pcd-hero .pcd-hero-bg { position:absolute; inset:0; opacity:.15; background-image: radial-gradient(ellipse at 20% 10%, rgba(29,78,216,.35) 0, transparent 40%), radial-gradient(circle at 80% 20%, rgba(14,165,233,.35) 0, transparent 35%); }
  .pcd-hero h1 { font-size: clamp(1.75rem, 1.2vw + 1.2rem, 2.5rem); line-height: 1.15; }
  .pcd-hero p { font-size: clamp(.95rem, .2vw + .85rem, 1.05rem); }
  @media (prefers-reduced-motion: no-preference) {
    .pcd-hero { animation: pcdFadeIn .8s ease-out both; }
  }

  /* Tarjetas con acentos sutiles y elevación accesible */
  .pcd-card { position: relative; transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; border-left: 6px solid transparent; --pcd-accent: #3b82f6; }
  .pcd-card:focus-within, .pcd-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(2,6,23,.08); }
  .pcd-accent-legal { --pcd-accent: #8b5cf6; border-left-color: var(--pcd-accent); }
  .pcd-accent-id    { --pcd-accent: #06b6d4; border-left-color: var(--pcd-accent); }
  .pcd-accent-work  { --pcd-accent: #f59e0b; border-left-color: var(--pcd-accent); }
  .pcd-accent-health{ --pcd-accent: #10b981; border-left-color: var(--pcd-accent); }

  /* Decoración sutil por tarjeta (no interactiva) */
  .pcd-card::after { content: ""; position: absolute; top: -8px; right: -8px; width: 110px; height: 110px; background:
    radial-gradient(60px 60px at 70% 30%, color-mix(in oklab, var(--pcd-accent) 18%, transparent), transparent 60%),
    radial-gradient(45px 45px at 30% 70%, color-mix(in oklab, var(--pcd-accent) 12%, transparent), transparent 60%);
    opacity: .7; pointer-events: none; }

  /* Títulos más llamativos y íconos en acento */
  .pcd-card .card-header h2 { font-size: clamp(1.08rem, 0.6vw + 0.95rem, 1.35rem); }
  .pcd-card .card-header i { font-size: 1.25rem; }
  .pcd-accent-legal .card-header i,
  .pcd-accent-id .card-header i,
  .pcd-accent-work .card-header i,
  .pcd-accent-health .card-header i { color: var(--pcd-accent) !important; }

  /* Reveal on scroll */
  .reveal { opacity: 0; transform: translateY(8px); }
  .reveal-in { opacity: 1; transform: none; transition: opacity .5s ease, transform .5s ease; }
  @media (prefers-reduced-motion: reduce) {
    .pcd-card, .reveal, .reveal-in { transition: none !important; transform: none !important; }
  }

  /* Pequeños ajustes de contraste en hero subtítulo */
  .text-white-50 { color: rgba(255,255,255,.82) !important; }

  @keyframes pcdFadeIn { from { opacity: 0; transform: translateY(6px);} to { opacity: 1; transform: none; } }
</style>
@endpush
