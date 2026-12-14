@extends('layout.default')

@section('title','Mi CV | CONAPDIS')
@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<style>
    :root { --cv-bg:#0f172a; --cv-surface:#ffffff; --cv-primary:#1d4ed8; --cv-primary-600:#2563eb; --cv-accent:#f59e0b; --cv-muted:#475569; --cv-border:#e2e8f0; --cv-success:#16a34a; --cv-danger:#dc2626; }
    .cv-hero{background:linear-gradient(135deg,var(--cv-bg) 0%,#111827 60%,#0b1222 100%);color:#fff;border-radius:1.25rem;box-shadow:0 10px 30px rgba(2,6,23,.35);padding:2rem}
    .cv-hero .avatar{width:64px;height:64px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:rgba(255,255,255,.08);color:#fff;font-weight:700;font-size:1.25rem;border:1px solid rgba(255,255,255,.18)}
    .cv-hero .badge-status{display:inline-flex;align-items:center;gap:.5rem;border-radius:999px;padding:.4rem .9rem;font-weight:700;font-size:.92rem;background:#0b1222;border:1px solid rgba(255,255,255,.25)}
    .cv-hero .badge-status.valid{color:#e2f7e2;border-color:#22c55e}
    .cv-hero .badge-status.expired{color:#fee2e2;border-color:#ef4444}
    .cv-actions .btn{transition:transform .15s ease,box-shadow .2s ease,background-color .2s ease;border-radius:.8rem}.cv-actions .btn:hover{transform:translateY(-1px);box-shadow:0 8px 24px rgba(2,6,23,.15)}.cv-actions .btn:focus{outline:3px solid #fff;outline-offset:2px}
    .cv-card{background:var(--cv-surface);border-radius:1rem;border:1px solid var(--cv-border);box-shadow:0 6px 18px rgba(2,6,23,.06);transition:box-shadow .2s ease,transform .12s ease}.cv-card:hover{box-shadow:0 10px 24px rgba(2,6,23,.10);transform:translateY(-1px)}
    .cv-card .cv-card-header{padding:1rem 1.25rem;border-bottom:1px solid var(--cv-border);display:flex;align-items:center;gap:.75rem}
    .cv-card .cv-card-title{margin:0;font-weight:700;font-size:1.05rem;color:#0f172a}.cv-card .cv-card-body{padding:1rem 1.25rem;color:#111827}
    .cv-section-icon{color:var(--cv-primary);font-size:1.05rem}.cv-muted{color:var(--cv-muted)!important}
    .cv-chip{position:relative;display:inline-flex;align-items:center;gap:.4rem;padding:.3rem 1.6rem .3rem .6rem;border-radius:999px;border:1px solid var(--cv-border);background:#f8fafc;margin:.2rem;max-width:100%}
    .cv-chip .level{font-size:.8rem;color:var(--cv-muted)}
    .cv-chip .chip-remove{position:absolute;right:.2rem;top:50%;transform:translateY(-50%);border:none;background:transparent;color:var(--cv-muted);line-height:1;padding:.2rem;border-radius:50%}
    .cv-chip .chip-remove:hover{color:#b91c1c;background:#fee2e2}
    .cv-chip .chip-remove:focus{outline:2px solid #2563eb;outline-offset:2px}
    .cv-chips{display:flex;flex-wrap:wrap;gap:.25rem}
    .empty-state{display:flex;align-items:center;gap:.75rem;padding:.9rem 1rem;border-radius:.9rem;background:#f8fafc;border:1px dashed var(--cv-border);color:#334155}
    .empty-state i{color:var(--cv-muted)}.kvp{margin:0 0 .4rem}.kvp .k{color:#334155;font-weight:600;width:140px;display:inline-block}.kvp .v{color:#111827}
    .table-responsive{border-radius:.75rem;border:1px solid var(--cv-border)}.table thead th{background:#f1f5f9;color:#0f172a;font-weight:700;border-bottom:1px solid var(--cv-border)}.table td,.table th{vertical-align:middle}
    .visually-hidden{position:absolute!important;height:1px;width:1px;overflow:hidden;clip:rect(1px,1px,1px,1px);white-space:nowrap}
    .gap-2{gap:.5rem}.gap-3{gap:1rem}.g-3{gap:1rem}.g-4{gap:1.5rem}.ms-auto{margin-left:auto!important}.me-1{margin-right:.25rem!important}.me-2{margin-right:.5rem!important}.mb-6{margin-bottom:3.5rem!important}.mb-8{margin-bottom:4.5rem!important}.bg-success{background-color:#16a34a!important;color:#fff!important}.bg-light{background-color:#f8f9fa!important}.text-dark{color:#111827!important}
    /* Prevent .row negative margins from overflowing card edges in tight panels */
    .cv-row-tight{margin-left:0!important;margin-right:0!important}
    /* Chip radios (modern, accessible, responsive) */
    .cv-chip-group{display:flex;gap:.5rem;flex-wrap:wrap;align-items:center}
    .cv-chip-group--numbers .cv-chip-radio label{min-width:44px;justify-content:center;font-weight:700}
    .cv-chip-group--text .cv-chip-radio label{min-width:unset}
    .cv-chip-radio{position:relative}
    .cv-chip-radio input{position:absolute;opacity:0;inset:0;pointer-events:none}
    .cv-chip-radio label{
        display:inline-flex;align-items:center;justify-content:center;gap:.25rem;
        padding:.45rem .8rem;border-radius:999px;border:1px solid var(--cv-border);
        background:#f8fafc;cursor:pointer;user-select:none;white-space:nowrap;
        color:#0f172a;transition:background-color .15s ease,border-color .15s ease,box-shadow .15s ease,color .15s ease;
        box-shadow:0 1px 0 rgba(2,6,23,.04);
    }
    .cv-chip-radio label:hover{background:#f1f5f9}
    .cv-chip-radio input:focus + label{outline:0;box-shadow:0 0 0 3px rgba(37,99,235,.35)}
    .cv-chip-radio input:checked + label{border-color:var(--cv-primary-600);background:var(--cv-primary);color:#fff;box-shadow:0 6px 14px rgba(37,99,235,.25)}
    @media (max-width:576px){
        .cv-chip-group{gap:.4rem}
        .cv-chip-group--numbers .cv-chip-radio label{min-width:40px;padding:.4rem .6rem}
    }
    @media (prefers-reduced-motion:reduce){
        .cv-chip-radio label{transition:none}
    }
    /* Inline, responsive form for skills */
    .cv-inline-form{display:flex;flex-wrap:wrap;align-items:flex-end;gap:.5rem}
    .cv-inline-form .cv-field{flex:1 1 240px;min-width:220px}
    .cv-inline-form .cv-level{flex:1 1 180px;min-width:140px}
    .cv-inline-form .cv-submit{flex:0 0 auto}
    @media (max-width:576px){
        .cv-inline-form{gap:.5rem}
        .cv-inline-form .cv-field{flex:1 1 100%;min-width:0}
        .cv-inline-form .cv-level{flex:1 1 100%;min-width:0}
        .cv-inline-form .cv-submit{flex:1 1 100%;min-width:0}
    }
    @media (max-width:576px){.cv-hero{padding:1.25rem}.kvp .k{width:120px}}
    /* CV completeness progress */
    .cv-progress-card{border:1px solid var(--cv-border);border-radius:1rem;background:#fff;box-shadow:0 6px 18px rgba(2,6,23,.06)}
    .cv-progress-wrap{display:flex;flex-direction:column;gap:.5rem}
    .cv-progress{width:100%;height:12px;border-radius:999px;background:#f1f5f9;overflow:hidden;border:1px solid var(--cv-border)}
    .cv-progress-bar{height:100%;background:linear-gradient(90deg,var(--cv-primary) 0%,var(--cv-primary-600) 100%)}
    .cv-progress-meta{display:flex;align-items:center;justify-content:space-between;color:#334155}
    .cv-missing-list{margin:0;padding-left:1.25rem;color:#475569}
</style>
@endsection

@section('content')
<div id="main-content" class="container" role="main" aria-labelledby="cv-title">
    @php
        use Illuminate\Support\Str;
        $p = $persona ?? null;
        $fullName = trim((string)($p->nombres ?? '') . ' ' . (string)($p->apellidos ?? ''));
        $initials = Str::upper(Str::substr($p->nombres ?? '', 0, 1) . Str::substr($p->apellidos ?? '', 0, 1));
        if ($initials === '') { $initials = 'PCD'; }
        $cedula = $p->cedula ?? '—';
        $telefono = $p->telefono1 ?? null;
        $email = $p->correo_electronico ?? null;
        $cvLocal = $cv ?? null;
        $certLocal = $p ? (data_get($p, 'personaCertificada') ?? null) : null;
        $emision = ($certLocal && !empty($certLocal->fecha_emision)) ? (\Carbon\Carbon::parse($certLocal->fecha_emision)) : null;
        $venc    = ($certLocal && !empty($certLocal->fecha_vencimiento)) ? (\Carbon\Carbon::parse($certLocal->fecha_vencimiento)) : null;
        $isValid = $venc ? $venc->isFuture() : false;
        $downloadUrl = \Illuminate\Support\Facades\Route::has('admin.pcd_cv.download') ? route('admin.pcd_cv.download') : null;
    @endphp
    @php
        // Completeness: compute locally if not shared
        try {
            $comp = $cvCompleteness ?? app(\App\Services\CvCompletenessService::class)->compute($cvLocal);
        } catch (\Throwable $e) {
            $comp = ['percent' => 0, 'missing' => [], 'is_complete' => false, 'threshold' => 100];
        }
    @endphp

    @if(session('success'))
        <div class="alert alert-success mb-6" role="status" aria-live="polite" aria-atomic="true">{{ session('success') }}</div>
    @endif

    <section class="cv-hero mb-8" aria-label="Encabezado de perfil">
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                @if($cvLocal && !empty($cvLocal->photo_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($cvLocal->photo_path))
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($cvLocal->photo_path) }}" class="avatar" alt="Foto de {{ $fullName }}" />
                @else
                    <div class="avatar" role="img" aria-label="Avatar de {{ $fullName }}">{{ $initials }}</div>
                @endif
                <div>
                    <h1 id="cv-title" class="mb-1" style="font-weight:800;">{{ $fullName !== '' ? $fullName : 'Perfil PCD' }}</h1>
                    <div class="cv-muted">Cédula: {{ $cedula }} @if($telefono) • Tel: {{ $telefono }} @endif @if($email) • {{ $email }} @endif</div>
                    <div class="mt-2" role="status" aria-live="polite">
                        @if($certLocal && !empty($certLocal->numero_certificado))
                            <span class="badge-status {{ $isValid ? 'valid' : 'expired' }}" aria-label="Certificado {{ $isValid ? 'vigente' : 'vencido' }}">
                                <i class="fas fa-certificate" aria-hidden="true"></i>
                                Certificado: {{ $certLocal->numero_certificado }}
                                @if($emision) • Emisión: {{ $emision->format('d/m/Y') }} @endif
                                @if($venc) • Vence: {{ $venc->format('d/m/Y') }} @endif
                            </span>
                        @else
                            <span class="badge-status" aria-label="Certificado no registrado">
                                <i class="far fa-id-card" aria-hidden="true"></i> Sin certificado registrado
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Herramientas de accesibilidad -->
            <div class="cv-actions d-flex gap-2">
                <div id="voice-status" class="visually-hidden" aria-live="polite"></div>
                <button type="button" id="cv-voice-toggle" role="switch" aria-checked="true" class="btn btn-sm btn-info text-white" aria-label="Alternar voz: activada" title="Voz activada" aria-describedby="voice-status">
                    <i class="fas fa-bullhorn me-2" aria-hidden="true"></i> Voz: Activada
                </button>
                @php
                    $previewUrl = \Illuminate\Support\Facades\Route::has('admin.pcd_cv.preview')
                        ? route('admin.pcd_cv.preview')
                        : (\Illuminate\Support\Facades\Route::has('pcd_cv.preview') ? route('pcd_cv.preview') : null);
                    $pdfUrl = \Illuminate\Support\Facades\Route::has('admin.pcd_cv.pdf_modern')
                        ? route('admin.pcd_cv.pdf_modern')
                        : (\Illuminate\Support\Facades\Route::has('admin.pcd_cv.pdf')
                            ? route('admin.pcd_cv.pdf')
                            : (\Illuminate\Support\Facades\Route::has('pcd_cv.pdf') ? route('pcd_cv.pdf') : null));
                @endphp
                @if($previewUrl)
                    <a href="{{ $previewUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success" aria-label="Ver currículum en una nueva pestaña">
                        <i class="fas fa-file-alt me-2" aria-hidden="true"></i> Ver currículum
                    </a>
                @endif
                @if($pdfUrl)
                    <a href="{{ $pdfUrl }}" class="btn btn-sm btn-outline-warning" aria-label="Descargar CV en PDF">
                        <i class="fas fa-file-pdf me-2" aria-hidden="true"></i> Descargar PDF
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- Estado de completitud del CV -->
    <section class="mb-4" aria-label="Estado de tu CV">
        <div class="cv-card cv-progress-card p-3" role="region" aria-labelledby="cv-progress-title">
            <div class="cv-card-header">
                <i class="fas fa-clipboard-check cv-section-icon" aria-hidden="true"></i>
                <h2 id="cv-progress-title" class="cv-card-title">Estado del CV</h2>
                <span class="ms-auto badge {{ $comp['is_complete'] ? 'bg-success' : 'bg-light text-dark border' }}">
                    {{ $comp['is_complete'] ? 'Completo' : 'Incompleto' }}
                </span>
            </div>
            <div class="cv-card-body">
                <div class="cv-progress-wrap" role="status" aria-live="polite">
                    <div class="cv-progress" aria-label="Progreso de completitud del CV">
                        <div class="cv-progress-bar" style="width: {{ max(0, min(100, (int)($comp['percent'] ?? 0))) }}%" role="progressbar" aria-valuenow="{{ (int)($comp['percent'] ?? 0) }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    <div class="cv-progress-meta">
                        <span>Completitud: <strong>{{ (int)($comp['percent'] ?? 0) }}%</strong> (umbral: {{ (int)($comp['threshold'] ?? 100) }}%)</span>
                        @if(!$comp['is_complete'])
                            <a href="#cv-sections" class="btn btn-sm btn-primary"><i class="fas fa-edit me-1" aria-hidden="true"></i> Completar ahora</a>
                        @endif
                    </div>
                    @if(!$comp['is_complete'] && !empty($comp['missing']))
                        <div class="mt-2">
                            <div class="fw-semibold mb-1">Te falta:</div>
                            <ul class="cv-missing-list">
                                @foreach($comp['missing'] as $m)
                                    <li>{{ $m }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <div id="cv-sections" class="row g-4">
        <div class="col-12">
            <article class="cv-card h-100" role="region" aria-labelledby="headline-title">
                <header class="cv-card-header">
                    <i class="fas fa-user-tie cv-section-icon" aria-hidden="true"></i>
                    <h2 id="headline-title" class="cv-card-title">Titular y Perfil</h2>
                </header>
                <div class="cv-card-body">
                    @php
                        $profileUpdateRoute = \Illuminate\Support\Facades\Route::has('admin.pcd_cv.profile.update')
                            ? route('admin.pcd_cv.profile.update')
                            : (\Illuminate\Support\Facades\Route::has('pcd_cv.profile.update') ? route('pcd_cv.profile.update') : '#');
                    @endphp
                    <form action="{{ $profileUpdateRoute }}" method="POST" enctype="multipart/form-data" aria-describedby="profile-help">
                        @csrf
                        @method('PUT')
                        <p id="profile-help" class="visually-hidden">Actualiza tu titular, perfil y archivos desde este formulario.</p>
                        <div class="mb-3">
                            <label for="headline" class="form-label">Titular profesional</label>
                            <input type="text" id="headline" name="headline" class="form-control" value="{{ old('headline', optional($cvLocal)->headline) }}" aria-describedby="headline-help">
                            <div id="headline-help" class="form-text">Ejemplo: Desarrollador Frontend con 5+ años.</div>
                        </div>
                        <div class="mb-3">
                            <label for="about" class="form-label">Perfil profesional</label>
                            <textarea id="about" name="about" class="form-control" rows="4">{{ old('about', optional($cvLocal)->about) }}</textarea>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="photo" class="form-label">Foto de perfil</label>
                                <input type="file" id="photo" name="photo" class="form-control" accept="image/*">
                            </div>
                            <div class="col-12 col-md-6">
                                <label for="attached_pdf" class="form-label">CV en PDF</label>
                                <input type="file" id="attached_pdf" name="attached_pdf" class="form-control" accept="application/pdf">
                                @if($cvLocal && !empty($cvLocal->attached_pdf_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($cvLocal->attached_pdf_path))
                                    <div class="form-text">
                                        Archivo actual:
                                        <a
                                            href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($cvLocal->attached_pdf_path) }}"
                                            target="_blank"
                                            rel="noopener"
                                            aria-label="Abrir el CV actual en PDF en una nueva pestaña"
                                        >Ver CV PDF</a>
                                        @if(!empty($downloadUrl))
                                            • <a href="{{ $downloadUrl }}" aria-label="Descargar el CV en PDF">Descargar</a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="mt-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary" aria-label="Guardar cambios de perfil"><i class="fas fa-save me-1" aria-hidden="true"></i> Guardar</button>
                            <a href="#" class="btn btn-outline-secondary" onclick="this.closest('form').reset();return false;">Cancelar</a>
                        </div>
                    </form>
                </div>
            </article>
        </div>

        <div class="col-12">
            <div class="row g-8 align-items-stretch">
                <div class="col-12 col-sm-6">
            <article id="skills" class="cv-card h-100" role="region" aria-labelledby="skills-title">
                <header class="cv-card-header">
                    <i class="fas fa-list-check cv-section-icon" aria-hidden="true"></i>
                    <h2 id="skills-title" class="cv-card-title" tabindex="-1">Habilidades</h2>
                </header>
                <div class="cv-card-body">
                    <div id="skills-status" class="visually-hidden" role="status" aria-live="polite" aria-atomic="true">
                        @if(session('success')) {{ session('success') }} @endif
                    </div>
                    @if($cvLocal && $cvLocal->skills && $cvLocal->skills->count())
                        <div class="cv-chips" role="list" aria-live="polite">
                            @foreach($cvLocal->skills as $skill)
                                @php
                                    $skillDeleteRoute = \Illuminate\Support\Facades\Route::has('admin.pcd_cv.skills.destroy')
                                        ? route('admin.pcd_cv.skills.destroy', $skill->id)
                                        : (\Illuminate\Support\Facades\Route::has('pcd_cv.skills.destroy') ? route('pcd_cv.skills.destroy', $skill->id) : '#');
                                @endphp
                                <span class="cv-chip" role="listitem" aria-label="Habilidad {{ $skill->name }}" data-skill-id="{{ $skill->id }}">
                                    <i class="fas fa-check" aria-hidden="true"></i>
                                    <span class="text-truncate js-skill-name">{{ $skill->name }}</span>
                                    @if($skill->proficiency)
                                        <span class="level js-skill-prof">• {{ $skill->proficiency }}/5</span>
                                    @endif
                                    <button type="button" class="chip-remove me-4 js-skill-edit" title="Editar" aria-label="Editar habilidad {{ $skill->name }}" style="right:1.6rem"><i class="fas fa-pen" aria-hidden="true"></i></button>
                                    <form action="{{ $skillDeleteRoute }}" method="POST" class="d-inline js-skill-delete" data-endpoint="{{ $skillDeleteRoute }}" data-confirm="¿Eliminar habilidad {{ $skill->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="chip-remove" aria-label="Eliminar habilidad {{ $skill->name }}" title="Eliminar">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </form>
                                    <form class="d-none js-skill-edit-form" data-endpoint-update="{{ route('admin.pcd_cv.skills.update', $skill->id) }}" style="margin-left:.5rem">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" class="form-control form-control-sm d-inline-block" value="{{ $skill->name }}" style="width:140px" aria-label="Nombre habilidad">
                                        <select name="proficiency" class="form-select form-select-sm d-inline-block" style="width:90px" aria-label="Nivel">
                                            <option value="">Nivel</option>
                                            @for($i=1;$i<=5;$i++)
                                                <option value="{{$i}}" {{ (int)$skill->proficiency === $i ? 'selected' : '' }}>{{$i}}</option>
                                            @endfor
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary js-cancel-edit">Cancelar</button>
                                    </form>
                                </span>
                            @endforeach
                        </div>
                        @php
                            $skillStoreRoute = \Illuminate\Support\Facades\Route::has('admin.pcd_cv.skills.store')
                                ? route('admin.pcd_cv.skills.store')
                                : (\Illuminate\Support\Facades\Route::has('pcd_cv.skills.store') ? route('pcd_cv.skills.store') : '#');
                        @endphp
                        <hr class="my-3" aria-hidden="true" />
                        <form action="{{ $skillStoreRoute }}" method="POST" class="cv-inline-form cv-row-tight js-skill-add" role="form" aria-labelledby="add-skill-title" data-endpoint="{{ $skillStoreRoute }}">
                            @csrf
                            <h3 id="add-skill-title" class="visually-hidden">Agregar nueva habilidad</h3>
                            <div class="cv-field">
                                <label for="skill_name" class="form-label">Nueva habilidad</label>
                                <input type="text" id="skill_name" name="name" class="form-control" placeholder="Ej: JavaScript" aria-required="true" />
                            </div>
                            <div class="cv-level">
                                <span class="form-label d-block">Nivel</span>
                                <div id="skill_level_help" class="visually-hidden">1 Principiante, 2 Básico, 3 Intermedio, 4 Avanzado, 5 Experto</div>
                                <div class="cv-chip-group cv-chip-group--numbers" role="radiogroup" aria-label="Nivel de dominio" aria-describedby="skill_level_help">
                                    @for($i=1;$i<=5;$i++)
                                        @php
                                            $descId = 'skill_level_desc_'.$i;
                                            $descText = match($i){
                                                1 => 'Principiante',
                                                2 => 'Básico',
                                                3 => 'Intermedio',
                                                4 => 'Avanzado',
                                                5 => 'Experto',
                                            };
                                        @endphp
                                        <span class="cv-chip-radio">
                                            <span id="{{$descId}}" class="visually-hidden">{{$descText}}</span>
                                            <input type="radio" id="skill_prof_{{$i}}" name="proficiency" value="{{$i}}" aria-describedby="{{$descId}}">
                                            <label for="skill_prof_{{$i}}">{{$i}}</label>
                                        </span>
                                    @endfor
                                </div>
                            </div>
                            <div class="cv-submit">
                                <button type="submit" class="btn btn-primary" aria-label="Agregar habilidad"><i class="fas fa-plus me-1" aria-hidden="true"></i> Agregar</button>
                            </div>
                        </form>
                    @else
                        <div class="empty-state flex-column align-items-stretch" role="alert" aria-live="polite">
                            <i class="far fa-lightbulb" aria-hidden="true"></i>
                            <div class="mb-2">Aún no has agregado habilidades.</div>
                            @php
                                $skillStoreRoute = \Illuminate\Support\Facades\Route::has('admin.pcd_cv.skills.store')
                                    ? route('admin.pcd_cv.skills.store')
                                    : (\Illuminate\Support\Facades\Route::has('pcd_cv.skills.store') ? route('pcd_cv.skills.store') : '#');
                            @endphp
                            <form action="{{ $skillStoreRoute }}" method="POST" class="cv-inline-form cv-row-tight js-skill-add" role="form" aria-label="Agregar primera habilidad" data-endpoint="{{ $skillStoreRoute }}">
                                @csrf
                                <div class="cv-field">
                                    <label for="skill_name_empty" class="visually-hidden">Habilidad</label>
                                    <input type="text" id="skill_name_empty" name="name" class="form-control" placeholder="Ej: Comunicación" aria-required="true" />
                                </div>
                                <div class="cv-level">
                                    <span class="visually-hidden">Nivel</span>
                                    <div id="skill_level_help_empty" class="visually-hidden">1 Principiante, 2 Básico, 3 Intermedio, 4 Avanzado, 5 Experto</div>
                                    <div class="cv-chip-group cv-chip-group--numbers" role="radiogroup" aria-label="Nivel de dominio" aria-describedby="skill_level_help_empty">
                                        @for($i=1;$i<=5;$i++)
                                            @php
                                                $descId = 'skill_level_empty_desc_'.$i;
                                                $descText = match($i){
                                                    1 => 'Principiante',
                                                    2 => 'Básico',
                                                    3 => 'Intermedio',
                                                    4 => 'Avanzado',
                                                    5 => 'Experto',
                                                };
                                            @endphp
                                            <span class="cv-chip-radio">
                                                <span id="{{$descId}}" class="visually-hidden">{{$descText}}</span>
                                                <input type="radio" id="skill_prof_empty_{{$i}}" name="proficiency" value="{{$i}}" aria-describedby="{{$descId}}">
                                                <label for="skill_prof_empty_{{$i}}">{{$i}}</label>
                                            </span>
                                        @endfor
                                    </div>
                                </div>
                                <div class="cv-submit">
                                    <button type="submit" class="btn btn-primary" aria-label="Guardar habilidad"><i class="fas fa-plus" aria-hidden="true"></i> Agregar</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </article>
        </div>

    <!-- Idiomas junto a Habilidades -->
        <div class="col-12 col-sm-6">
            <section class="cv-card h-100" role="region" aria-labelledby="languages-title">
                <header class="cv-card-header">
                    <i class="fas fa-language cv-section-icon" aria-hidden="true"></i>
                    <h2 id="languages-title" class="cv-card-title">Idiomas</h2>
                </header>
                <div class="cv-card-body">
                    <div id="languages-status" class="visually-hidden" role="status" aria-live="polite" aria-atomic="true"></div>
                    @php
                        $langStoreRoute = \Illuminate\Support\Facades\Route::has('admin.pcd_cv.languages.store')
                            ? route('admin.pcd_cv.languages.store')
                            : (\Illuminate\Support\Facades\Route::has('pcd_cv.languages.store') ? route('pcd_cv.languages.store') : '#');
                    @endphp
                    @if($cvLocal && optional($cvLocal->languages)->count())
                        <div class="cv-chips" role="list" aria-live="polite">
                            @foreach($cvLocal->languages as $lang)
                                @php
                                    $langDeleteRoute = \Illuminate\Support\Facades\Route::has('admin.pcd_cv.languages.destroy')
                                        ? route('admin.pcd_cv.languages.destroy', $lang->id)
                                        : (\Illuminate\Support\Facades\Route::has('pcd_cv.languages.destroy') ? route('pcd_cv.languages.destroy', $lang->id) : '#');
                                @endphp
                                <span class="cv-chip" role="listitem" aria-label="Idioma {{ $lang->name }}" data-language-id="{{ $lang->id }}">
                                    <i class="fas fa-globe" aria-hidden="true"></i>
                                    <span class="text-truncate js-lang-name">{{ $lang->name }}</span>
                                    @if(!empty($lang->level))
                                        <span class="level js-lang-level">• {{ $lang->level }}</span>
                                    @endif
                                    <button type="button" class="chip-remove me-4 js-language-edit" title="Editar" aria-label="Editar idioma {{ $lang->name }}" style="right:1.6rem"><i class="fas fa-pen" aria-hidden="true"></i></button>
                                    <form action="{{ $langDeleteRoute }}" method="POST" class="d-inline js-language-delete" data-endpoint="{{ $langDeleteRoute }}" data-confirm="¿Eliminar idioma {{ $lang->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="chip-remove" aria-label="Eliminar idioma {{ $lang->name }}" title="Eliminar">
                                            <span aria-hidden="true">×</span>
                                        </button>
                                    </form>
                                    <form class="d-none js-language-edit-form" data-endpoint-update="{{ route('admin.pcd_cv.languages.update', $lang->id) }}" style="margin-left:.5rem">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" class="form-control form-control-sm d-inline-block" value="{{ $lang->name }}" style="width:140px" aria-label="Idioma">
                                        <select name="level" class="form-select form-select-sm d-inline-block" style="width:140px" aria-label="Nivel">
                                            @php $levels = ['Básico','Intermedio','Avanzado','Nativo']; @endphp
                                            @foreach($levels as $lvl)
                                                <option value="{{$lvl}}" {{ $lang->level === $lvl ? 'selected' : '' }}>{{$lvl}}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary js-cancel-edit">Cancelar</button>
                                    </form>
                                </span>
                            @endforeach
                        </div>
                        <hr class="my-3" aria-hidden="true" />
                        <form action="{{ $langStoreRoute }}" method="POST" class="cv-inline-form cv-row-tight js-language-add" role="form" aria-labelledby="add-language-title" data-endpoint="{{ $langStoreRoute }}">
                            @csrf
                            <h3 id="add-language-title" class="visually-hidden">Agregar nuevo idioma</h3>
                            <div class="cv-field">
                                <label for="language_name_select" class="form-label">Idioma</label>
                                <select id="language_name_select" name="name" class="form-select" aria-required="true">
                                    <option value="">Seleccione…</option>
                                    <option value="Español" selected>Español</option>
                                    <option value="Inglés">Inglés</option>
                                    <option value="Portugués">Portugués</option>
                                    <option value="Francés">Francés</option>
                                    <option value="Italiano">Italiano</option>
                                    <option value="Alemán">Alemán</option>
                                    <option value="Chino (Mandarín)">Chino (Mandarín)</option>
                                    <option value="Japonés">Japonés</option>
                                    <option value="Coreano">Coreano</option>
                                    <option value="Quechua">Quechua</option>
                                    <option value="Guaraní">Guaraní</option>
                                    <option value="Aymara">Aymara</option>
                                    <option value="Otro">Otro</option>
                                </select>
                                <input type="text" id="language_name_custom" class="form-control mt-2 d-none" placeholder="Especifique idioma" aria-label="Especifique idioma manualmente">
                            </div>
                            <div class="cv-level">
                                <span class="form-label d-block">Nivel</span>
                                <div class="cv-chip-group cv-chip-group--text" role="radiogroup" aria-label="Nivel de dominio">
                                    @php $levels = ['Básico','Intermedio','Avanzado','Nativo']; @endphp
                                    @foreach($levels as $idx => $lvl)
                                        <span class="cv-chip-radio">
                                            <input type="radio" id="language_level_{{$idx}}" name="level" value="{{$lvl}}">
                                            <label for="language_level_{{$idx}}">{{$lvl}}</label>
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="cv-submit">
                                <button type="submit" class="btn btn-primary" aria-label="Agregar idioma"><i class="fas fa-plus me-1" aria-hidden="true"></i> Agregar</button>
                            </div>
                        </form>
                    @else
                        <div class="empty-state flex-column align-items-stretch" role="alert" aria-live="polite">
                            <i class="fas fa-language" aria-hidden="true"></i>
                            <div class="mb-2">Aún no has agregado idiomas.</div>
                            <form action="{{ $langStoreRoute }}" method="POST" class="cv-inline-form cv-row-tight js-language-add" role="form" aria-label="Agregar primer idioma" data-endpoint="{{ $langStoreRoute }}">
                                @csrf
                                <div class="cv-field">
                                    <label for="language_name_select" class="visually-hidden">Idioma</label>
                                    <select id="language_name_select" name="name" class="form-select" aria-required="true">
                                        <option value="">Seleccione…</option>
                                        <option value="Español" selected>Español</option>
                                        <option value="Inglés">Inglés</option>
                                        <option value="Portugués">Portugués</option>
                                        <option value="Francés">Francés</option>
                                        <option value="Italiano">Italiano</option>
                                        <option value="Alemán">Alemán</option>
                                        <option value="Chino (Mandarín)">Chino (Mandarín)</option>
                                        <option value="Japonés">Japonés</option>
                                        <option value="Coreano">Coreano</option>
                                        <option value="Quechua">Quechua</option>
                                        <option value="Guaraní">Guaraní</option>
                                        <option value="Aymara">Aymara</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                    <input type="text" id="language_name_custom" class="form-control mt-2 d-none" placeholder="Especifique idioma" aria-label="Especifique idioma manualmente">
                                </div>
                                <div class="cv-level">
                                    <span class="visually-hidden">Nivel</span>
                                    <div class="cv-chip-group cv-chip-group--text" role="radiogroup" aria-label="Nivel de dominio">
                                        @php $levels = ['Básico','Intermedio','Avanzado','Nativo']; @endphp
                                        @foreach($levels as $idx => $lvl)
                                            <span class="cv-chip-radio">
                                                <input type="radio" id="language_level_empty_{{$idx}}" name="level" value="{{$lvl}}">
                                                <label for="language_level_empty_{{$idx}}">{{$lvl}}</label>
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="cv-submit">
                                    <button type="submit" class="btn btn-primary" aria-label="Guardar idioma"><i class="fas fa-plus" aria-hidden="true"></i> Agregar</button>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </section>
                </div>
            </div>
        </div>

        <!-- Secciones de 12 columnas -->
        <div class="col-12">
            <article class="cv-card" role="region" aria-labelledby="academic-title">
                <header class="cv-card-header">
                    <i class="fas fa-graduation-cap cv-section-icon" aria-hidden="true"></i>
                    <h2 id="academic-title" class="cv-card-title">Formación académica</h2>
                </header>
                <div class="cv-card-body">
                    <div id="academic-status" class="visually-hidden" aria-live="polite"></div>
                    <form class="cv-inline-form js-academic-add" action="{{ route('admin.pcd_cv.academic.store') }}" method="POST" data-endpoint="{{ route('admin.pcd_cv.academic.store') }}" aria-describedby="academic-help">
                        @csrf
                        <p id="academic-help" class="visually-hidden">Agrega un registro académico de forma rápida.</p>
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-md-3">
                                <label for="academic_level" class="form-label">Nivel</label>
                                <select id="academic_level" name="level" class="form-select" required>
                                    <option value="">Selecciona</option>
                                    <option>Primaria</option>
                                    <option>Secundaria</option>
                                    <option>Técnico</option>
                                    <option>TSU</option>
                                    <option>Universitario</option>
                                    <option>Especialización</option>
                                    <option>Maestría</option>
                                    <option>Doctorado</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-3">
                                <label for="academic_institution" class="form-label">Institución</label>
                                <input type="text" id="academic_institution" name="institution" class="form-control" required />
                            </div>
                            <div class="col-12 col-md-3">
                                <label for="academic_title" class="form-label">Título (opcional)</label>
                                <input type="text" id="academic_title" name="degree_title" class="form-control" />
                            </div>
                            <div class="col-6 col-md-1">
                                <label for="academic_start" class="form-label">Inicio</label>
                                <input type="date" id="academic_start" name="start_date" class="form-control" required />
                            </div>
                            <div class="col-6 col-md-1">
                                <label for="academic_end" class="form-label">Fin</label>
                                <input type="date" id="academic_end" name="end_date" class="form-control" />
                            </div>
                            <div class="col-6 col-md-1 form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="academic_in_progress" name="in_progress" />
                                <label class="form-check-label" for="academic_in_progress">En curso</label>
                            </div>
                            <div class="col-6 col-md-1 d-grid">
                                <button type="submit" class="btn btn-primary" aria-label="Agregar formación"><i class="fas fa-plus" aria-hidden="true"></i> Agregar</button>
                            </div>
                        </div>
                    </form>
                    <div class="table-responsive mt-3" role="region" aria-label="Tabla formación académica">
                        <table class="table table-striped table-borderless mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Nivel</th>
                                    <th scope="col">Institución</th>
                                    <th scope="col">Título</th>
                                    <th scope="col">Inicio</th>
                                    <th scope="col">Fin</th>
                                    <th scope="col" class="text-end">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="academic-tbody">
                                @if($cvLocal && $cvLocal->academicRecords)
                                    @foreach($cvLocal->academicRecords as $ar)
                                        <tr data-academic-id="{{ $ar->id }}" class="js-academic-row">
                                            <td class="js-academic-level">{{ $ar->level }}</td>
                                            <td class="js-academic-institution">{{ $ar->institution }}</td>
                                            <td class="js-academic-title">{{ $ar->degree_title }}</td>
                                            <td class="js-academic-start">{{ optional($ar->start_date)->format('d/m/Y') }}</td>
                                            <td class="js-academic-end">{{ $ar->in_progress ? 'En curso' : optional($ar->end_date)->format('d/m/Y') }}</td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-outline-primary me-1 js-academic-edit-toggle" aria-expanded="false" aria-controls="academic-edit-{{ $ar->id }}" title="Editar"><i class="fas fa-pen" aria-hidden="true"></i></button>
                                                <form action="{{ route('admin.pcd_cv.academic.destroy', $ar->id) }}" method="POST" class="d-inline js-academic-delete" data-endpoint="{{ route('admin.pcd_cv.academic.destroy', $ar->id) }}" data-confirm="¿Eliminar formación?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar formación de {{ $ar->institution }}"><i class="fas fa-trash" aria-hidden="true"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                        <tr id="academic-edit-{{ $ar->id }}" class="d-none js-academic-edit-row" aria-hidden="true">
                                            <td colspan="6">
                                                <form class="cv-inline-form js-academic-edit-form" data-endpoint-update="{{ route('admin.pcd_cv.academic.update', $ar->id) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="row g-2 align-items-end">
                                                        <div class="col-12 col-md-3">
                                                            <label class="form-label">Nivel</label>
                                                            <select name="level" class="form-select" required>
                                                                @php $levels = ['Primaria','Secundaria','Técnico','TSU','Universitario','Especialización','Maestría','Doctorado']; @endphp
                                                                <option value="">Selecciona</option>
                                                                @foreach($levels as $lvl)
                                                                    <option value="{{ $lvl }}" {{ $ar->level === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-12 col-md-3">
                                                            <label class="form-label">Institución</label>
                                                            <input type="text" name="institution" class="form-control" value="{{ $ar->institution }}" required />
                                                        </div>
                                                        <div class="col-12 col-md-3">
                                                            <label class="form-label">Título (opcional)</label>
                                                            <input type="text" name="degree_title" class="form-control" value="{{ $ar->degree_title }}" />
                                                        </div>
                                                        <div class="col-6 col-md-1">
                                                            <label class="form-label">Inicio</label>
                                                            <input type="date" name="start_date" class="form-control" value="{{ optional($ar->start_date)->format('Y-m-d') }}" required />
                                                        </div>
                                                        <div class="col-6 col-md-1">
                                                            <label class="form-label">Fin</label>
                                                            <input type="date" name="end_date" class="form-control" value="{{ optional($ar->end_date)->format('Y-m-d') }}" />
                                                        </div>
                                                        <div class="col-6 col-md-1 form-check mt-2">
                                                            <input class="form-check-input" type="checkbox" value="1" id="academic_in_progress_{{ $ar->id }}" name="in_progress" {{ $ar->in_progress ? 'checked' : '' }} />
                                                            <label class="form-check-label" for="academic_in_progress_{{ $ar->id }}">En curso</label>
                                                        </div>
                                                        <div class="col-12 col-md-12 col-xl-1 d-grid">
                                                            <button type="submit" class="btn btn-sm btn-primary" aria-label="Guardar"><i class="fas fa-save me-1" aria-hidden="true"></i>Guardar</button>
                                                            <button type="button" class="btn btn-sm btn-outline-secondary mt-2 js-academic-cancel">Cancelar</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </article>
        </div>

        <div class="col-12">
            <article class="cv-card" role="region" aria-labelledby="courses-title">
                <header class="cv-card-header">
                    <i class="fas fa-book-open cv-section-icon" aria-hidden="true"></i>
                    <h2 id="courses-title" class="cv-card-title">Cursos realizados</h2>
                </header>
                <div class="cv-card-body">
                    <div id="courses-status" class="visually-hidden" aria-live="polite"></div>
                    <form class="cv-inline-form js-course-add" action="{{ route('admin.pcd_cv.courses.store') }}" method="POST" data-endpoint="{{ route('admin.pcd_cv.courses.store') }}" aria-describedby="courses-help">
                        @csrf
                        <p id="courses-help" class="visually-hidden">Agrega cursos de forma rápida.</p>
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-md-3">
                                <label for="course_name" class="form-label">Nombre</label>
                                <input type="text" id="course_name" name="name" class="form-control" required />
                            </div>
                            <div class="col-12 col-md-3">
                                <label for="course_institution" class="form-label">Institución</label>
                                <input type="text" id="course_institution" name="institution" class="form-control" />
                            </div>
                            <div class="col-6 col-md-2">
                                <label for="course_duration" class="form-label">Duración</label>
                                <input type="text" id="course_duration" name="duration" class="form-control" placeholder="40h" />
                            </div>
                            <div class="col-6 col-md-2 form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="course_has_certificate" name="has_certificate" />
                                <label class="form-check-label" for="course_has_certificate">Certificado</label>
                            </div>
                            <div class="col-12 col-md-2">
                                <label for="course_cert_url" class="form-label">URL certificado</label>
                                <input type="url" id="course_cert_url" name="certificate_url" class="form-control" />
                            </div>
                            <div class="col-12 col-md-12 col-xl-1 d-grid">
                                <button type="submit" class="btn btn-primary" aria-label="Agregar curso"><i class="fas fa-plus" aria-hidden="true"></i> Agregar</button>
                            </div>
                        </div>
                    </form>
                    <ul id="courses-list" class="list-unstyled mb-0 mt-3">
                        @if($cvLocal && $cvLocal->courses)
                            @foreach($cvLocal->courses as $co)
                                <li class="mb-2 p-3 border rounded js-course-item" style="border-color: var(--cv-border);" data-course-id="{{ $co->id }}">
                                    <div class="d-flex flex-wrap align-items-center gap-2 js-course-view">
                                        <span class="fw-bold js-course-name">{{ $co->name }}</span>
                                        @if($co->institution)
                                            <span class="cv-muted js-course-inst">• {{ $co->institution }}</span>
                                        @else
                                            <span class="cv-muted js-course-inst d-none"></span>
                                        @endif
                                        @if($co->duration)
                                            <span class="ms-3 cv-muted js-course-duration"><i class="far fa-clock me-1" aria-hidden="true"></i> {{ $co->duration }}</span>
                                        @else
                                            <span class="ms-3 cv-muted js-course-duration d-none"><i class="far fa-clock me-1" aria-hidden="true"></i> </span>
                                        @endif
                                        <span class="badge bg-success js-course-cert {{ $co->has_certificate ? '' : 'd-none' }}"><i class="fas fa-award me-1" aria-hidden="true"></i> Certificado</span>
                                        <button type="button" class="btn btn-sm btn-outline-primary ms-auto js-course-edit-toggle" aria-expanded="false" aria-controls="course-edit-{{ $co->id }}" title="Editar"><i class="fas fa-pen" aria-hidden="true"></i></button>
                                        <form action="{{ route('admin.pcd_cv.courses.destroy', $co->id) }}" method="POST" class="ms-2 js-course-delete" data-endpoint="{{ route('admin.pcd_cv.courses.destroy', $co->id) }}" data-confirm="¿Eliminar curso?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar curso {{ $co->name }}"><i class="fas fa-trash" aria-hidden="true"></i></button>
                                        </form>
                                    </div>
                                    <form id="course-edit-{{ $co->id }}" class="cv-inline-form mt-2 d-none js-course-edit-form" data-endpoint-update="{{ route('admin.pcd_cv.courses.update', $co->id) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="row g-2 align-items-end">
                                            <div class="col-12 col-md-3">
                                                <label class="form-label">Nombre</label>
                                                <input type="text" name="name" class="form-control" value="{{ $co->name }}" required />
                                            </div>
                                            <div class="col-12 col-md-3">
                                                <label class="form-label">Institución</label>
                                                <input type="text" name="institution" class="form-control" value="{{ $co->institution }}" />
                                            </div>
                                            <div class="col-6 col-md-2">
                                                <label class="form-label">Duración</label>
                                                <input type="text" name="duration" class="form-control" value="{{ $co->duration }}" placeholder="40h" />
                                            </div>
                                            <div class="col-6 col-md-2 form-check mt-2">
                                                <input class="form-check-input" type="checkbox" value="1" id="course_has_certificate_{{ $co->id }}" name="has_certificate" {{ $co->has_certificate ? 'checked' : '' }} />
                                                <label class="form-check-label" for="course_has_certificate_{{ $co->id }}">Certificado</label>
                                            </div>
                                            <div class="col-12 col-md-2">
                                                <label class="form-label">URL certificado</label>
                                                <input type="url" name="certificate_url" class="form-control" value="{{ $co->certificate_url }}" />
                                            </div>
                                            <div class="col-12 col-md-12 col-xl-1 d-grid">
                                                <button type="submit" class="btn btn-sm btn-primary" aria-label="Guardar curso"><i class="fas fa-save me-1" aria-hidden="true"></i>Guardar</button>
                                                <button type="button" class="btn btn-sm btn-outline-secondary mt-2 js-course-cancel">Cancelar</button>
                                            </div>
                                        </div>
                                    </form>
                                </li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </article>
        </div>

        <div class="col-12">
            <article class="cv-card" role="region" aria-labelledby="work-title">
                <header class="cv-card-header">
                    <i class="fas fa-briefcase cv-section-icon" aria-hidden="true"></i>
                    <h2 id="work-title" class="cv-card-title">Experiencia laboral</h2>
                </header>
                <div class="cv-card-body">
                    <div id="work-status" class="visually-hidden" aria-live="polite"></div>
                    <form class="cv-inline-form js-experience-add" action="{{ route('admin.pcd_cv.experiences.store') }}" method="POST" data-endpoint="{{ route('admin.pcd_cv.experiences.store') }}" aria-describedby="work-help" data-mode="add">
                        @csrf
                        <p id="work-help" class="visually-hidden">Agrega experiencia laboral de forma rápida.</p>
                        <div class="alert alert-info d-none js-exp-edit-banner" role="status"></div>
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-md-3">
                                <label for="work_company" class="form-label">Empresa</label>
                                <input type="text" id="work_company" name="company" class="form-control" required />
                                <div class="invalid-feedback d-block js-error-company"></div>
                            </div>
                            <div class="col-12 col-md-3">
                                <label for="work_position" class="form-label">Cargo</label>
                                <input type="text" id="work_position" name="position" class="form-control" required />
                                <div class="invalid-feedback d-block js-error-position"></div>
                            </div>
                            <div class="col-6 col-md-2">
                                <label for="work_start" class="form-label">Inicio</label>
                                <input type="date" id="work_start" name="start_date" class="form-control" required />
                                <div class="invalid-feedback d-block js-error-start_date"></div>
                            </div>
                            <div class="col-6 col-md-2">
                                <label for="work_end" class="form-label">Fin</label>
                                <input type="date" id="work_end" name="end_date" class="form-control" />
                                <div class="invalid-feedback d-block js-error-end_date"></div>
                            </div>
                            <div class="col-6 col-md-1 form-check mt-2">
                                <input class="form-check-input" type="checkbox" value="1" id="work_current" name="current" />
                                <label class="form-check-label" for="work_current">Actual</label>
                            </div>
                            <div class="col-12 col-md-12">
                                <label for="work_description" class="form-label">Descripción (opcional)</label>
                                <textarea id="work_description" name="description" class="form-control" rows="2"></textarea>
                                <div class="invalid-feedback d-block js-error-description"></div>
                            </div>
                            <div class="col-12 col-md-12 col-xl-1 d-grid">
                                <button type="submit" class="btn btn-primary js-exp-submit" aria-label="Agregar experiencia"><i class="fas fa-plus" aria-hidden="true"></i> Agregar</button>
                                <button type="button" class="btn btn-outline-secondary mt-2 d-none js-exp-cancel-edit">Cancelar</button>
                            </div>
                        </div>
                    </form>
                    <div class="row g-3 mt-2" id="work-list">
                        @if($cvLocal && $cvLocal->workExperiences)
                            @foreach($cvLocal->workExperiences as $we)
                                <div class="col-12 col-md-6 col-xl-4">
                                    <div class="p-3 border rounded h-100 js-exp-item" data-experience-id="{{ $we->id }}" data-update-url="{{ route('admin.pcd_cv.experiences.update', $we->id) }}" data-company="{{ e($we->company) }}" data-position="{{ e($we->position) }}" data-start="{{ optional($we->start_date)->format('Y-m-d') }}" data-end="{{ optional($we->end_date)->format('Y-m-d') }}" data-current="{{ $we->current ? '1' : '0' }}" data-description="{{ e($we->description) }}" style="border-color: var(--cv-border);">
                                        <div class="d-flex align-items-center justify-content-between mb-2 js-exp-view">
                                            <span class="badge bg-light text-dark border js-exp-dates"><i class="far fa-calendar-alt me-1" aria-hidden="true"></i>{{ optional($we->start_date)->format('m/Y') }} - {{ $we->current ? 'Actual' : optional($we->end_date)->format('m/Y') }}</span>
                                            <span class="text-primary fw-bold js-exp-position">{{ $we->position }}</span>
                                        </div>
                                        <div class="cv-muted js-exp-company">{{ $we->company }}</div>
                                        <p class="mb-2 mt-2 js-exp-desc {{ $we->description ? '' : 'd-none' }}">{{ $we->description }}</p>
                                        <div class="d-flex justify-content-between align-items-center mt-2">
                                            <button type="button" class="btn btn-sm btn-outline-primary js-exp-edit-toggle" aria-expanded="false" aria-controls="exp-edit-{{ $we->id }}" title="Editar"><i class="fas fa-pen" aria-hidden="true"></i></button>
                                            <form action="{{ route('admin.pcd_cv.experiences.destroy', $we->id) }}" method="POST" class="js-experience-delete ms-2" data-endpoint="{{ route('admin.pcd_cv.experiences.destroy', $we->id) }}" data-confirm="¿Eliminar experiencia?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar experiencia en {{ $we->company }}"><i class="fas fa-trash" aria-hidden="true"></i></button>
                                            </form>
                                        </div>
                                        <form id="exp-edit-{{ $we->id }}" class="cv-inline-form mt-2 d-none js-exp-edit-form" data-endpoint-update="{{ route('admin.pcd_cv.experiences.update', $we->id) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="row g-2 align-items-end">
                                                <div class="col-12 col-md-3">
                                                    <label class="form-label">Empresa</label>
                                                    <input type="text" name="company" class="form-control" value="{{ $we->company }}" required />
                                                </div>
                                                <div class="col-12 col-md-3">
                                                    <label class="form-label">Cargo</label>
                                                    <input type="text" name="position" class="form-control" value="{{ $we->position }}" required />
                                                </div>
                                                <div class="col-6 col-md-2">
                                                    <label class="form-label">Inicio</label>
                                                    <input type="date" name="start_date" class="form-control" value="{{ optional($we->start_date)->format('Y-m-d') }}" required />
                                                </div>
                                                <div class="col-6 col-md-2">
                                                    <label class="form-label">Fin</label>
                                                    <input type="date" name="end_date" class="form-control" value="{{ optional($we->end_date)->format('Y-m-d') }}" />
                                                </div>
                                                <div class="col-6 col-md-1 form-check mt-2">
                                                    <input class="form-check-input" type="checkbox" value="1" id="exp_current_{{ $we->id }}" name="current" {{ $we->current ? 'checked' : '' }} />
                                                    <label class="form-check-label" for="exp_current_{{ $we->id }}">Actual</label>
                                                </div>
                                                <div class="col-12 col-md-12">
                                                    <label class="form-label">Descripción (opcional)</label>
                                                    <textarea name="description" class="form-control" rows="2">{{ $we->description }}</textarea>
                                                </div>
                                                <div class="col-12 col-md-12 col-xl-1 d-grid">
                                                    <button type="submit" class="btn btn-sm btn-primary" aria-label="Guardar experiencia"><i class="fas fa-save me-1" aria-hidden="true"></i>Guardar</button>
                                                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2 js-exp-cancel">Cancelar</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </article>
        </div>

        <div class="col-12">
            <article class="cv-card" role="region" aria-labelledby="references-title">
                <header class="cv-card-header">
                    <i class="fas fa-people-group cv-section-icon" aria-hidden="true"></i>
                    <h2 id="references-title" class="cv-card-title">Referencias</h2>
                </header>
                <div class="cv-card-body">
                    <div id="references-status" class="visually-hidden" aria-live="polite"></div>
                    <form class="cv-inline-form js-reference-add" action="{{ route('admin.pcd_cv.references.store') }}" method="POST" data-endpoint="{{ route('admin.pcd_cv.references.store') }}" aria-describedby="ref-help" data-mode="add">
                        @csrf
                        <p id="ref-help" class="visually-hidden">Agrega referencias de forma rápida.</p>
                        <div class="alert alert-info d-none js-ref-edit-banner" role="status"></div>
                        <div class="row g-2 align-items-end">
                            <div class="col-12 col-md-3">
                                <label for="ref_name" class="form-label">Nombre</label>
                                <input type="text" id="ref_name" name="name" class="form-control" required />
                                <div class="invalid-feedback d-block js-error-name"></div>
                            </div>
                            <div class="col-12 col-md-3">
                                <label for="ref_relationship" class="form-label">Relación</label>
                                <input type="text" id="ref_relationship" name="relationship" class="form-control" />
                                <div class="invalid-feedback d-block js-error-relationship"></div>
                            </div>
                            <div class="col-6 col-md-2">
                                <label for="ref_phone" class="form-label">Teléfono</label>
                                <input type="text" id="ref_phone" name="phone" class="form-control" />
                                <div class="invalid-feedback d-block js-error-phone"></div>
                            </div>
                            <div class="col-6 col-md-3">
                                <label for="ref_email" class="form-label">Correo</label>
                                <input type="email" id="ref_email" name="email" class="form-control" />
                                <div class="invalid-feedback d-block js-error-email"></div>
                            </div>
                            <div class="col-12 col-md-12 col-xl-2 d-grid">
                                <button type="submit" class="btn btn-primary w-100 js-ref-submit" aria-label="Agregar referencia"><i class="fas fa-plus" aria-hidden="true"></i> Agregar</button>
                                <button type="button" class="btn btn-outline-secondary w-100 mt-2 d-none js-ref-cancel-edit">Cancelar</button>
                            </div>
                        </div>
                    </form>
                    <div class="row g-3 mt-2" id="references-list">
                        @if($cvLocal && $cvLocal->references)
                            @foreach($cvLocal->references as $ref)
                                <div class="col-12 col-md-6 col-xl-4">
                                    <div class="p-3 border rounded h-100 js-ref-item" data-reference-id="{{ $ref->id }}" data-update-url="{{ route('admin.pcd_cv.references.update', $ref->id) }}" data-name="{{ e($ref->name) }}" data-relationship="{{ e($ref->relationship) }}" data-phone="{{ e($ref->phone) }}" data-email="{{ e($ref->email) }}" style="border-color: var(--cv-border);">
                                        <div class="d-flex justify-content-between align-items-start js-ref-view">
                                            <div>
            									<div class="fw-bold js-ref-name">{{ $ref->name }}</div>
                                                <div class="cv-muted small js-ref-rel {{ $ref->relationship ? '' : 'd-none' }}">{{ $ref->relationship }}</div>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-primary js-ref-edit-toggle" aria-label="Editar referencia" title="Editar referencia"><i class="fas fa-pen" aria-hidden="true"></i></button>
                                            <form action="{{ route('admin.pcd_cv.references.destroy', $ref->id) }}" method="POST" class="ms-2 js-reference-delete" data-endpoint="{{ route('admin.pcd_cv.references.destroy', $ref->id) }}" data-confirm="¿Eliminar referencia?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar referencia {{ $ref->name }}"><i class="fas fa-trash" aria-hidden="true"></i></button>
                                            </form>
                                        </div>
                                        <div class="mt-2 small">
                                            <div class="kvp js-ref-phone {{ $ref->phone ? '' : 'd-none' }}"><span class="k"><i class="fas fa-phone me-1" aria-hidden="true"></i> Teléfono</span><span class="v">{{ $ref->phone }}</span></div>
                                            <div class="kvp js-ref-email {{ $ref->email ? '' : 'd-none' }}"><span class="k"><i class="fas fa-envelope me-1" aria-hidden="true"></i> Correo</span><span class="v">{{ $ref->email }}</span></div>
                                        </div>
                                        
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </article>
        </div>
                

                
        </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Global voice toggle state
    const VOICE_KEY = 'cv_voice_enabled';
    const voiceBtn = document.getElementById('cv-voice-toggle');
    const voiceLive = document.getElementById('voice-status');
    function setVoiceEnabled(enabled){
        try{ localStorage.setItem(VOICE_KEY, enabled ? '1' : '0'); }catch(_){ }
        window.cvVoiceEnabled = !!enabled;
        if(voiceBtn){
            voiceBtn.setAttribute('aria-checked', enabled ? 'true' : 'false');
            voiceBtn.classList.remove('btn-outline-info','btn-outline-secondary','btn-outline-dark','btn-primary','btn-secondary','btn-info','text-white','btn-outline-light');
            if(enabled){
                voiceBtn.classList.add('btn','btn-sm','btn-info','text-white');
                voiceBtn.innerHTML = '<i class="fas fa-bullhorn me-2" aria-hidden="true"></i> Voz: Activada';
                voiceBtn.setAttribute('aria-label', 'Alternar voz: activada');
                voiceBtn.setAttribute('title', 'Voz activada');
            }else{
                voiceBtn.classList.add('btn','btn-sm','btn-outline-light');
                voiceBtn.innerHTML = '<i class="fas fa-volume-xmark me-2" aria-hidden="true"></i> Voz: Desactivada';
                voiceBtn.setAttribute('aria-label', 'Alternar voz: desactivada');
                voiceBtn.setAttribute('title', 'Voz desactivada');
            }
        }
        try{ if(!enabled && 'speechSynthesis' in window){ window.speechSynthesis.cancel(); } }catch(_){ }
        if(voiceLive){ voiceLive.textContent=''; voiceLive.textContent = enabled ? 'Voz activada' : 'Voz desactivada'; }
    }
    (function initVoice(){
        let enabled = true;
        try{ const v = localStorage.getItem(VOICE_KEY); if(v !== null){ enabled = v === '1'; } }catch(_){ }
        setVoiceEnabled(enabled);
        if(voiceBtn){ voiceBtn.addEventListener('click', function(){ setVoiceEnabled(!window.cvVoiceEnabled); }); }
    })();
    if (window.location.hash === '#skills') {
        var h = document.getElementById('skills-title');
        if (h) {
            h.focus({ preventScroll: false });
        }
    }
    // Progressive enhancement: AJAX add/delete for skills
    const status = document.getElementById('skills-status');
    function speak(msg){
        if(!window.cvVoiceEnabled) return;
        try{
            if('speechSynthesis' in window){
                const utter = new SpeechSynthesisUtterance(msg);
                utter.lang = document.documentElement.lang || 'es-ES';
                window.speechSynthesis.cancel();
                window.speechSynthesis.speak(utter);
            }
        }catch(e){/* ignore */}
    }
    function announce(msg){
        if(status){
            status.textContent=''; status.textContent=msg;
            status.setAttribute('tabindex','-1');
            try{ status.focus({preventScroll:true}); }catch(_){ }
            setTimeout(()=>{ status.blur(); status.removeAttribute('tabindex'); }, 250);
        }
    speak(msg);
    }

    // Add handlers for add skill forms
    document.querySelectorAll('form.js-skill-add').forEach(function(form){
        form.addEventListener('submit', async function(e){
            if(!window.fetch) return; // fallback to normal submit
            e.preventDefault();
            const endpoint = form.getAttribute('data-endpoint') || form.action;
            const fd = new FormData(form);
            // Client-side validation: require name and level
            const nameVal = (fd.get('name')||'').toString().trim();
            const levelVal = (fd.get('proficiency')||'').toString().trim();
            if(!nameVal || !levelVal){
                const msg = !nameVal && !levelVal
                    ? 'Debes escribir una habilidad y seleccionar el nivel.'
                    : (!nameVal ? 'Debes escribir una habilidad.' : 'Debes seleccionar el nivel.');
                announce(msg);
                try {
                    if (window.Swal) {
                        await Swal.fire({
                            icon: 'warning',
                            title: 'Campos obligatorios',
                            text: msg,
                            confirmButtonText: 'Entendido'
                        });
                    } else {
                        alert(msg);
                    }
                } catch(_) {}
                // Focus first invalid
                if(!nameVal){ const nameEl = form.querySelector('[name="name"]'); if(nameEl){ nameEl.focus(); } }
                else { const lvlEl = form.querySelector('[name="proficiency"]'); if(lvlEl){ lvlEl.focus(); } }
                return;
            }
            try{
                const resp = await fetch(endpoint, { method:'POST', headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, body: fd });
                if(!resp.ok){ announce('No se pudo agregar la habilidad.'); return; }
                const data = await resp.json();
                if(!(data && data.ok)) { announce('No se pudo agregar la habilidad.'); return; }
                // Ensure chips container exists
                const body = form.closest('.cv-card-body');
                let chips = body.querySelector('.cv-chips');
                if(!chips){
                    const empty = body.querySelector('.empty-state'); if(empty) empty.remove();
                    chips = document.createElement('div'); chips.className='cv-chips'; chips.setAttribute('role','list'); chips.setAttribute('aria-live','polite');
                    body.prepend(chips);
                }
                // Create chip
                const chip = document.createElement('span'); chip.className='cv-chip'; chip.setAttribute('role','listitem'); chip.setAttribute('aria-label','Habilidad '+(data.skill.name||''));
                const level = data.skill.proficiency ? (function(){ const s = document.createElement('span'); s.className='level'; s.textContent = '• ' + (data.skill.proficiency) + '/5'; return s; })() : null;
                // Build chip content safely without template literals to avoid syntax issues
                const icon = document.createElement('i'); icon.className = 'fas fa-check'; icon.setAttribute('aria-hidden','true');
                const text = document.createElement('span'); text.className = 'text-truncate'; text.textContent = data.skill.name || '';
                chip.appendChild(icon);
                chip.appendChild(text);
                if(level) chip.appendChild(level);
                const delForm = document.createElement('form'); delForm.action = data.skill.delete_url; delForm.method = 'POST'; delForm.className = 'd-inline js-skill-delete'; delForm.dataset.endpoint = data.skill.delete_url;
                const tokenInput = document.createElement('input'); tokenInput.type='hidden'; tokenInput.name='_token'; tokenInput.value='{{ csrf_token() }}';
                const methodInput = document.createElement('input'); methodInput.type='hidden'; methodInput.name='_method'; methodInput.value='DELETE';
                const btn = document.createElement('button'); btn.type='submit'; btn.className='chip-remove'; btn.setAttribute('aria-label','Eliminar habilidad ' + (data.skill.name||'')); btn.title='Eliminar'; btn.innerHTML = '<span aria-hidden="true">×</span>';
                delForm.appendChild(tokenInput); delForm.appendChild(methodInput); delForm.appendChild(btn);
                chip.appendChild(delForm);
                chips.appendChild(chip);
                // Wire delete handler for the new form
                const delFormExisting = chip.querySelector('form.js-skill-delete'); if(delFormExisting){ wireDelete(delFormExisting); }
                // Reset and focus
                form.reset(); const name = form.querySelector('[name="name"]'); if(name) name.focus();
                announce('Habilidad agregada.');
            }catch(err){ announce('No se pudo agregar la habilidad.'); }
        });
    });

    function wireDelete(form){
        form.addEventListener('submit', async function(e){
            if(!window.fetch) return; // fallback
            if(form.dataset.confirm){
                e.preventDefault();
                try{
                    if(window.Swal){
                        const res = await Swal.fire({
                            icon:'question',
                            title:'Confirmar',
                            text: form.dataset.confirm,
                            showCancelButton:true,
                            confirmButtonText:'Sí',
                            cancelButtonText:'No'
                        });
                        if(!res.isConfirmed) return;
                    }else{
                        if(!confirm(form.dataset.confirm)) return;
                    }
                }catch(_){ return; }
            }
            e.preventDefault();
            const endpoint = form.getAttribute('data-endpoint') || form.action;
            const fd = new FormData(form);
            try{
                const resp = await fetch(endpoint, { method:'POST', headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, body: fd });
                if(!resp.ok){ announce('No se pudo eliminar la habilidad.'); return; }
                const data = await resp.json();
                if(!(data && data.ok)){ announce('No se pudo eliminar la habilidad.'); return; }
                const chip = form.closest('.cv-chip'); if(chip) chip.remove();
                announce('Habilidad eliminada.');
            }catch(err){ announce('No se pudo eliminar la habilidad.'); }
        });
    }
    document.querySelectorAll('form.js-skill-delete').forEach(wireDelete);

    // Inline edit: Skills
    document.querySelectorAll('.js-skill-edit').forEach(function(btn){
        btn.addEventListener('click', function(){
            const chip = btn.closest('.cv-chip');
            const form = chip.querySelector('.js-skill-edit-form');
            if(form){ form.classList.remove('d-none'); btn.classList.add('d-none'); }
        });
    });
    document.querySelectorAll('.js-skill-edit-form').forEach(function(form){
        form.addEventListener('submit', async function(e){
            if(!window.fetch) return; e.preventDefault();
            const endpoint = form.getAttribute('data-endpoint-update');
            const fd = new FormData(form);
            try{
                const resp = await fetch(endpoint, { method: 'POST', headers: {'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}, body: fd });
                if(!resp.ok){ announce('No se pudo actualizar la habilidad.'); return; }
                const data = await resp.json();
                if(!(data && data.ok)){ announce('No se pudo actualizar la habilidad.'); return; }
                const chip = form.closest('.cv-chip');
                if(chip){
                    chip.querySelector('.js-skill-name').textContent = data.skill.name;
                    const prof = chip.querySelector('.js-skill-prof');
                    if(prof){ prof.textContent = data.skill.proficiency ? '• '+data.skill.proficiency+'/5' : ''; }
                    form.classList.add('d-none');
                    const editBtn = chip.querySelector('.js-skill-edit'); if(editBtn){ editBtn.classList.remove('d-none'); }
                }
                announce('Habilidad actualizada.');
            }catch(_){ announce('No se pudo actualizar la habilidad.'); }
        });
        const cancelBtn = form.querySelector('.js-cancel-edit');
        if(cancelBtn){ cancelBtn.addEventListener('click', function(){ form.classList.add('d-none'); const chip=form.closest('.cv-chip'); const editBtn = chip && chip.querySelector('.js-skill-edit'); if(editBtn){ editBtn.classList.remove('d-none'); } }); }
    });

    // Languages: add/delete handlers and inline edit
    const langStatus = document.getElementById('languages-status');
    function announceLang(msg){
        if(langStatus){
            langStatus.textContent=''; langStatus.textContent=msg;
            langStatus.setAttribute('tabindex','-1');
            try{ langStatus.focus({preventScroll:true}); }catch(_){ }
            setTimeout(()=>{ langStatus.blur(); langStatus.removeAttribute('tabindex'); }, 250);
        }
    speak(msg);
    }

    // Inline edit: Languages
    document.querySelectorAll('.js-language-edit').forEach(function(btn){
        btn.addEventListener('click', function(){
            const chip = btn.closest('.cv-chip');
            const form = chip.querySelector('.js-language-edit-form');
            if(form){ form.classList.remove('d-none'); btn.classList.add('d-none'); }
        });
    });
    document.querySelectorAll('.js-language-edit-form').forEach(function(form){
        form.addEventListener('submit', async function(e){
            if(!window.fetch) return; e.preventDefault();
            const endpoint = form.getAttribute('data-endpoint-update');
            const fd = new FormData(form);
            try{
                const resp = await fetch(endpoint, { method: 'POST', headers: {'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}, body: fd });
                if(!resp.ok){ announceLang('No se pudo actualizar el idioma.'); return; }
                const data = await resp.json();
                if(!(data && data.ok)){ announceLang('No se pudo actualizar el idioma.'); return; }
                const chip = form.closest('.cv-chip');
                if(chip){
                    chip.querySelector('.js-lang-name').textContent = data.language.name;
                    const lvl = chip.querySelector('.js-lang-level');
                    if(lvl){ lvl.textContent = '• ' + data.language.level; }
                    form.classList.add('d-none');
                    const editBtn = chip.querySelector('.js-language-edit'); if(editBtn){ editBtn.classList.remove('d-none'); }
                }
                announceLang('Idioma actualizado.');
            }catch(_){ announceLang('No se pudo actualizar el idioma.'); }
        });
        const cancelBtn = form.querySelector('.js-cancel-edit');
        if(cancelBtn){ cancelBtn.addEventListener('click', function(){ form.classList.add('d-none'); const chip=form.closest('.cv-chip'); const editBtn = chip && chip.querySelector('.js-language-edit'); if(editBtn){ editBtn.classList.remove('d-none'); } }); }
    });

    // Add language
    document.querySelectorAll('form.js-language-add').forEach(function(form){
        // Toggle custom input if "Otro" is selected
        const select = form.querySelector('#language_name_select');
        const custom = form.querySelector('#language_name_custom');
        if(select && custom){
            const syncVisibility = ()=>{
                if(select.value === 'Otro'){
                    custom.classList.remove('d-none');
                    custom.setAttribute('name','name');
                    select.removeAttribute('name');
                    custom.focus();
                }else{
                    custom.classList.add('d-none');
                    custom.removeAttribute('name');
                    select.setAttribute('name','name');
                }
            };
            select.addEventListener('change', syncVisibility);
            // Initialize state
            syncVisibility();
        }
        form.addEventListener('submit', async function(e){
            if(!window.fetch) return; // fallback
            e.preventDefault();
            const endpoint = form.getAttribute('data-endpoint') || form.action;
            const fd = new FormData(form);
            // If using custom input, ensure FormData contains it under 'name'
            if(select && custom && select.value === 'Otro'){
                fd.delete('name');
                fd.append('name', (custom.value||'').toString());
            }
            const nameVal = (fd.get('name')||'').toString().trim();
            const levelVal = (fd.get('level')||'').toString().trim();
            if(!nameVal || !levelVal){
                const msg = !nameVal && !levelVal ? 'Debes escribir un idioma y seleccionar el nivel.' : (!nameVal ? 'Debes escribir un idioma.' : 'Debes seleccionar el nivel.');
                announceLang(msg);
                try{ if(window.Swal){ await Swal.fire({icon:'warning',title:'Campos obligatorios',text:msg,confirmButtonText:'Entendido'}); } else { alert(msg); } } catch(_){ }
                if(!nameVal){ const el=form.querySelector(select && select.value==='Otro' ? '#language_name_custom' : '#language_name_select'); if(el){ el.focus(); } } else { const el=form.querySelector('[name="level"]'); if(el){ el.focus(); } }
                return;
            }
            try{
                const resp = await fetch(endpoint, { method:'POST', headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, body: fd });
                if(!resp.ok){ announceLang('No se pudo agregar el idioma.'); return; }
                const data = await resp.json();
                if(!(data && data.ok)){ announceLang('No se pudo agregar el idioma.'); return; }
                const body = form.closest('.cv-card-body');
                let chips = body.querySelector('.cv-chips');
                if(!chips){ const empty = body.querySelector('.empty-state'); if(empty) empty.remove(); chips = document.createElement('div'); chips.className='cv-chips'; chips.setAttribute('role','list'); chips.setAttribute('aria-live','polite'); body.prepend(chips); }
                const chip = document.createElement('span'); chip.className='cv-chip'; chip.setAttribute('role','listitem'); chip.setAttribute('aria-label','Idioma '+(data.language.name||''));
                const level = data.language.level ? (function(){ const s = document.createElement('span'); s.className='level'; s.textContent = '• ' + data.language.level; return s; })() : null;
                const icon = document.createElement('i'); icon.className = 'fas fa-globe'; icon.setAttribute('aria-hidden','true');
                const text = document.createElement('span'); text.className = 'text-truncate'; text.textContent = data.language.name || '';
                chip.appendChild(icon);
                chip.appendChild(text);
                if(level) chip.appendChild(level);
                const delFormLang = document.createElement('form'); delFormLang.action = data.language.delete_url; delFormLang.method = 'POST'; delFormLang.className = 'd-inline js-language-delete'; delFormLang.dataset.endpoint = data.language.delete_url;
                const tok2 = document.createElement('input'); tok2.type='hidden'; tok2.name='_token'; tok2.value='{{ csrf_token() }}';
                const meth2 = document.createElement('input'); meth2.type='hidden'; meth2.name='_method'; meth2.value='DELETE';
                const btn2 = document.createElement('button'); btn2.type='submit'; btn2.className='chip-remove'; btn2.setAttribute('aria-label','Eliminar idioma ' + (data.language.name||'')); btn2.title='Eliminar'; btn2.innerHTML = '<span aria-hidden="true">×</span>';
                delFormLang.appendChild(tok2); delFormLang.appendChild(meth2); delFormLang.appendChild(btn2);
                chip.appendChild(delFormLang);
                chips.appendChild(chip);
                const delForm = chip.querySelector('form.js-language-delete'); if(delForm){ wireLangDelete(delForm); }
                form.reset();
                // Reset select/custom visibility after reset
                if(select && custom){
                    select.setAttribute('name','name');
                    custom.removeAttribute('name');
                    custom.classList.add('d-none');
                    // Keep Español preselected (do not blank)
                    if(select.querySelector('option[selected]')){
                        const pre = select.querySelector('option[selected]');
                        select.value = pre.value;
                    }
                    select.focus();
                }
                announceLang('Idioma agregado.');
            }catch(err){ announceLang('No se pudo agregar el idioma.'); }
        });
    });

    function wireLangDelete(form){
        form.addEventListener('submit', async function(e){
            if(!window.fetch) return; // fallback
            if(form.dataset.confirm){
                e.preventDefault();
                try{
                    if(window.Swal){
                        const res = await Swal.fire({
                            icon:'question',
                            title:'Confirmar',
                            text: form.dataset.confirm,
                            showCancelButton:true,
                            confirmButtonText:'Sí',
                            cancelButtonText:'No'
                        });
                        if(!res.isConfirmed) return;
                    }else{
                        if(!confirm(form.dataset.confirm)) return;
                    }
                }catch(_){ return; }
            }
            e.preventDefault();
            const endpoint = form.getAttribute('data-endpoint') || form.action;
            const fd = new FormData(form);
            try{
                const resp = await fetch(endpoint, { method:'POST', headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}, body: fd });
                if(!resp.ok){ announceLang('No se pudo eliminar el idioma.'); return; }
                const data = await resp.json();
                if(!(data && data.ok)){ announceLang('No se pudo eliminar el idioma.'); return; }
                const chip = form.closest('.cv-chip'); if(chip) chip.remove();
                announceLang('Idioma eliminado.');
            }catch(err){ announceLang('No se pudo eliminar el idioma.'); }
        });
    }
    document.querySelectorAll('form.js-language-delete').forEach(wireLangDelete);

    // Inline Academic: add/delete
    const academicStatus = document.getElementById('academic-status');
    function announceAcademic(msg){
        if(academicStatus){
            academicStatus.textContent=''; academicStatus.textContent=msg;
            academicStatus.setAttribute('tabindex','-1');
            try{ academicStatus.focus({preventScroll:true}); }catch(_){ }
            setTimeout(()=>{ academicStatus.blur(); academicStatus.removeAttribute('tabindex'); }, 250);
        }
        speak(msg);
    }
    document.querySelectorAll('form.js-academic-add').forEach(function(form){
        form.addEventListener('submit', async function(e){
            if(!window.fetch) return; e.preventDefault();
            const fd = new FormData(form);
            const level=(fd.get('level')||'').toString().trim();
            const inst=(fd.get('institution')||'').toString().trim();
            const start=(fd.get('start_date')||'').toString().trim();
            if(!level || !inst || !start){
                const msg='Completa nivel, institución e inicio.'; announceAcademic(msg);
                try{ if(window.Swal){ await Swal.fire({icon:'warning',title:'Campos obligatorios',text:msg}); } else { alert(msg); } }catch(_){ }
                if(!level){ const el=form.querySelector('[name="level"]'); if(el) el.focus(); }
                else if(!inst){ const el=form.querySelector('[name="institution"]'); if(el) el.focus(); }
                else { const el=form.querySelector('[name="start_date"]'); if(el) el.focus(); }
                return;
            }
            try{
                const resp = await fetch(form.dataset.endpoint||form.action,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:fd});
                if(!resp.ok){ announceAcademic('No se pudo agregar formación.'); return; }
                const data = await resp.json();
                if(!(data&&data.ok&&data.item)){ announceAcademic('No se pudo agregar formación.'); return; }
                const tbody=document.getElementById('academic-tbody');
                if(tbody){
                    const tr=document.createElement('tr');
                    tr.innerHTML=`<td></td><td></td><td></td><td></td><td></td><td class="text-end"></td>`;
                    tr.children[0].textContent=data.item.level||'';
                    tr.children[1].textContent=data.item.institution||'';
                    tr.children[2].textContent=data.item.degree_title||'';
                    tr.children[3].textContent=data.item.start_date_formatted||'';
                    tr.children[4].textContent=data.item.in_progress? 'En curso' : (data.item.end_date_formatted||'');
                    const actions=tr.children[5];
                    const formHtml=`<form action="${data.item.delete_url}" method="POST" class="d-inline js-academic-delete" data-endpoint="${data.item.delete_url}" data-confirm="¿Eliminar formación?">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar formación de ${(data.item.institution||'')}"><i class="fas fa-trash" aria-hidden="true"></i></button>
                    </form>`;
                    actions.innerHTML=formHtml;
                    tbody.prepend(tr);
                    const del=tr.querySelector('form.js-academic-delete'); if(del){ wireAcademicDelete(del); }
                }
                form.reset(); const first=form.querySelector('[name="level"]'); if(first) first.focus();
                announceAcademic('Formación agregada.');
            }catch(_){ announceAcademic('No se pudo agregar formación.'); }
        });
    });
    function wireAcademicDelete(form){
        form.addEventListener('submit', async function(e){
            if(!window.fetch) return; e.preventDefault();
            if(form.dataset.confirm){
                try{ if(window.Swal){ const r=await Swal.fire({icon:'question',title:'Confirmar',text:form.dataset.confirm,showCancelButton:true,confirmButtonText:'Sí',cancelButtonText:'No'}); if(!r.isConfirmed) return; } else { if(!confirm(form.dataset.confirm)) return; } }catch(_){ return; }
            }
            try{
                const fd=new FormData(form);
                const resp=await fetch(form.dataset.endpoint||form.action,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:fd});
                if(!resp.ok){ announceAcademic('No se pudo eliminar la formación.'); return; }
                const data=await resp.json(); if(!(data&&data.ok)){ announceAcademic('No se pudo eliminar la formación.'); return; }
                const tr=form.closest('tr'); if(tr) tr.remove(); announceAcademic('Formación eliminada.');
            }catch(_){ announceAcademic('No se pudo eliminar la formación.'); }
        });
    }
    document.querySelectorAll('form.js-academic-delete').forEach(wireAcademicDelete);

    // Inline Courses: add/delete
    const courseStatus=document.getElementById('courses-status');
    function announceCourse(msg){ if(courseStatus){ courseStatus.textContent=''; courseStatus.textContent=msg; courseStatus.setAttribute('tabindex','-1'); try{ courseStatus.focus({preventScroll:true}); }catch(_){ } setTimeout(()=>{ courseStatus.blur(); courseStatus.removeAttribute('tabindex'); },250);} speak(msg); }
    document.querySelectorAll('form.js-course-add').forEach(function(form){
        form.addEventListener('submit', async function(e){ if(!window.fetch) return; e.preventDefault();
            const fd=new FormData(form);
            const name=(fd.get('name')||'').toString().trim(); if(!name){ const msg='El nombre del curso es obligatorio.'; announceCourse(msg); try{ if(window.Swal){ await Swal.fire({icon:'warning',title:'Campos obligatorios',text:msg}); } else { alert(msg);} }catch(_){ } const el=form.querySelector('[name="name"]'); if(el) el.focus(); return; }
            try{
                const resp=await fetch(form.dataset.endpoint||form.action,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:fd});
                if(!resp.ok){ announceCourse('No se pudo agregar el curso.'); return; }
                const data=await resp.json(); if(!(data&&data.ok&&data.item)){ announceCourse('No se pudo agregar el curso.'); return; }
                const ul=document.getElementById('courses-list'); if(ul){
                    const li=document.createElement('li'); li.className='mb-2 p-3 border rounded'; li.style.borderColor='var(--cv-border)';
                    li.innerHTML=`<div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="fw-bold"></span>
                        <span class="cv-muted inst"></span>
                        <span class="ms-3 cv-muted dur"></span>
                        <span class="badge bg-success cert d-none"><i class="fas fa-award me-1" aria-hidden="true"></i> Certificado</span>
                        <form action="${data.item.delete_url}" method="POST" class="ms-auto js-course-delete" data-endpoint="${data.item.delete_url}" data-confirm="¿Eliminar curso?">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar curso ${(data.item.name||'')}"><i class="fas fa-trash" aria-hidden="true"></i></button>
                        </form>
                    </div>`;
                    li.querySelector('.fw-bold').textContent=data.item.name||'';
                    const inst=li.querySelector('.inst'); if(data.item.institution){ inst.textContent='• '+data.item.institution; inst.classList.remove('d-none'); } else { inst.classList.add('d-none'); }
                    const dur=li.querySelector('.dur'); if(data.item.duration){ dur.innerHTML='<i class="far fa-clock me-1" aria-hidden="true"></i> '+data.item.duration; dur.classList.remove('d-none'); } else { dur.classList.add('d-none'); }
                    const cert=li.querySelector('.cert'); if(data.item.has_certificate){ cert.classList.remove('d-none'); } else { cert.classList.add('d-none'); }
                    ul.prepend(li);
                    const del=li.querySelector('form.js-course-delete'); if(del){ wireCourseDelete(del); }
                }
                form.reset(); const el=form.querySelector('[name="name"]'); if(el) el.focus(); announceCourse('Curso agregado.');
            }catch(_){ announceCourse('No se pudo agregar el curso.'); }
        });
    });
    function wireCourseDelete(form){ form.addEventListener('submit', async function(e){ if(!window.fetch) return; e.preventDefault(); if(form.dataset.confirm){ try{ if(window.Swal){ const r=await Swal.fire({icon:'question',title:'Confirmar',text:form.dataset.confirm,showCancelButton:true,confirmButtonText:'Sí',cancelButtonText:'No'}); if(!r.isConfirmed) return; } else { if(!confirm(form.dataset.confirm)) return; } }catch(_){ return; } } try{ const fd=new FormData(form); const resp=await fetch(form.dataset.endpoint||form.action,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:fd}); if(!resp.ok){ announceCourse('No se pudo eliminar el curso.'); return; } const data=await resp.json(); if(!(data&&data.ok)){ announceCourse('No se pudo eliminar el curso.'); return; } const li=form.closest('li'); if(li) li.remove(); announceCourse('Curso eliminado.'); }catch(_){ announceCourse('No se pudo eliminar el curso.'); } }); }
    document.querySelectorAll('form.js-course-delete').forEach(wireCourseDelete);

    // Inline Work Experiences: add/delete
    const workStatus=document.getElementById('work-status');
    function announceWork(msg){ if(workStatus){ workStatus.textContent=''; workStatus.textContent=msg; workStatus.setAttribute('tabindex','-1'); try{ workStatus.focus({preventScroll:true}); }catch(_){ } setTimeout(()=>{ workStatus.blur(); workStatus.removeAttribute('tabindex'); },250);} speak(msg); }
    document.querySelectorAll('form.js-experience-add').forEach(function(form){
        form.addEventListener('submit', async function(e){
            // If enhanced handler is active (edit-mode capable), skip legacy add-only handler
            if(form.dataset.enhanced === '1') return;
            if(!window.fetch) return;
            e.preventDefault();
            const fd=new FormData(form); const company=(fd.get('company')||'').toString().trim(); const position=(fd.get('position')||'').toString().trim(); const start=(fd.get('start_date')||'').toString().trim(); if(!company||!position||!start){ const msg='Empresa, cargo e inicio son obligatorios.'; announceWork(msg); try{ if(window.Swal){ await Swal.fire({icon:'warning',title:'Campos obligatorios',text:msg}); } else { alert(msg);} }catch(_){ } if(!company){ const el=form.querySelector('[name="company"]'); if(el) el.focus(); } else if(!position){ const el=form.querySelector('[name="position"]'); if(el) el.focus(); } else { const el=form.querySelector('[name="start_date"]'); if(el) el.focus(); } return; } try{ const resp=await fetch(form.dataset.endpoint||form.action,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:fd}); if(!resp.ok){ announceWork('No se pudo agregar la experiencia.'); return; } const data=await resp.json(); if(!(data&&data.ok&&data.item)){ announceWork('No se pudo agregar la experiencia.'); return; } const row=document.createElement('div'); row.className='col-12 col-md-6 col-xl-4'; row.innerHTML=`<div class="p-3 border rounded h-100" style="border-color: var(--cv-border);">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="badge bg-light text-dark border"><i class="far fa-calendar-alt me-1" aria-hidden="true"></i>${data.item.period}</span>
                            <span class="text-primary fw-bold"></span>
                        </div>
                        <div class="cv-muted company"></div>
                        <p class="mb-2 mt-2 desc d-none"></p>
                        <form action="${data.item.delete_url}" method="POST" class="mt-2 js-experience-delete" data-endpoint="${data.item.delete_url}" data-confirm="¿Eliminar experiencia?">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar experiencia en ${(data.item.company||'')}"><i class="fas fa-trash" aria-hidden="true"></i></button>
                        </form>
                    </div>`; const card=row.querySelector('div.p-3'); card.querySelector('.fw-bold').textContent=data.item.position||''; card.querySelector('.company').textContent=data.item.company||''; const d=card.querySelector('.desc'); if(data.item.description){ d.textContent=data.item.description; d.classList.remove('d-none'); }
                    const list=document.getElementById('work-list'); if(list){ list.prepend(row); const del=row.querySelector('form.js-experience-delete'); if(del){ wireExperienceDelete(del); } }
                    form.reset(); const el=form.querySelector('[name="company"]'); if(el) el.focus(); announceWork('Experiencia agregada.');
                }catch(_){ announceWork('No se pudo agregar la experiencia.'); }
        });
    });
    function wireExperienceDelete(form){ form.addEventListener('submit', async function(e){ if(!window.fetch) return; e.preventDefault(); if(form.dataset.confirm){ try{ if(window.Swal){ const r=await Swal.fire({icon:'question',title:'Confirmar',text:form.dataset.confirm,showCancelButton:true,confirmButtonText:'Sí',cancelButtonText:'No'}); if(!r.isConfirmed) return; } else { if(!confirm(form.dataset.confirm)) return; } }catch(_){ return; } } try{ const fd=new FormData(form); const resp=await fetch(form.dataset.endpoint||form.action,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:fd}); if(!resp.ok){ announceWork('No se pudo eliminar la experiencia.'); return; } const data=await resp.json(); if(!(data&&data.ok)){ announceWork('No se pudo eliminar la experiencia.'); return; } const card=form.closest('.col-12'); if(card) card.remove(); announceWork('Experiencia eliminada.'); }catch(_){ announceWork('No se pudo eliminar la experiencia.'); } }); }
    document.querySelectorAll('form.js-experience-delete').forEach(wireExperienceDelete);

    // Inline References: add/delete
    const refStatus=document.getElementById('references-status');
    function announceRef(msg){ if(refStatus){ refStatus.textContent=''; refStatus.textContent=msg; refStatus.setAttribute('tabindex','-1'); try{ refStatus.focus({preventScroll:true}); }catch(_){ } setTimeout(()=>{ refStatus.blur(); refStatus.removeAttribute('tabindex'); },250);} speak(msg); }
    document.querySelectorAll('form.js-reference-add').forEach(function(form){ form.addEventListener('submit', async function(e){ if(!window.fetch) return; 
        // If enhanced handler (edit-mode) is active, skip this legacy add-only listener
        if(form.dataset.enhanced === '1') return;
        e.preventDefault(); const fd=new FormData(form); const name=(fd.get('name')||'').toString().trim(); if(!name){ const msg='El nombre es obligatorio.'; announceRef(msg); try{ if(window.Swal){ await Swal.fire({icon:'warning',title:'Campos obligatorios',text:msg}); } else { alert(msg);} }catch(_){ } const el=form.querySelector('[name="name"]'); if(el) el.focus(); return; } try{ const resp=await fetch(form.dataset.endpoint||form.action,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:fd}); if(!resp.ok){ announceRef('No se pudo agregar la referencia.'); return; } const data=await resp.json(); if(!(data&&data.ok&&data.item)){ announceRef('No se pudo agregar la referencia.'); return; } const row=document.createElement('div'); row.className='col-12 col-md-6 col-xl-4'; row.innerHTML=`<div class="p-3 border rounded h-100" style="border-color: var(--cv-border);">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="fw-bold name"></div>
                            <div class="cv-muted small rel d-none"></div>
                        </div>
                        <form action="${data.item.delete_url}" method="POST" class="ms-2 js-reference-delete" data-endpoint="${data.item.delete_url}" data-confirm="¿Eliminar referencia?">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar referencia ${(data.item.name||'')}"><i class="fas fa-trash" aria-hidden="true"></i></button>
                        </form>
                    </div>
                    <div class="mt-2 small">
                        <div class="kvp tel d-none"><span class="k"><i class="fas fa-phone me-1" aria-hidden="true"></i> Teléfono</span><span class="v"></span></div>
                        <div class="kvp mail d-none"><span class="k"><i class="fas fa-envelope me-1" aria-hidden="true"></i> Correo</span><span class="v"></span></div>
                    </div>
                </div>`; const card=row.querySelector('div.p-3'); card.querySelector('.name').textContent=data.item.name||''; const rel=card.querySelector('.rel'); if(data.item.relationship){ rel.textContent=data.item.relationship; rel.classList.remove('d-none'); } const tel=card.querySelector('.tel'); if(data.item.phone){ tel.querySelector('.v').textContent=data.item.phone; tel.classList.remove('d-none'); } const mail=card.querySelector('.mail'); if(data.item.email){ mail.querySelector('.v').textContent=data.item.email; mail.classList.remove('d-none'); }
                const list=document.getElementById('references-list'); if(list){ list.prepend(row); const del=row.querySelector('form.js-reference-delete'); if(del){ wireReferenceDelete(del); } }
                form.reset(); const el=form.querySelector('[name="name"]'); if(el) el.focus(); announceRef('Referencia agregada.');
            }catch(_){ announceRef('No se pudo agregar la referencia.'); }
        }); });
    function wireReferenceDelete(form){ form.addEventListener('submit', async function(e){ if(!window.fetch) return; e.preventDefault(); if(form.dataset.confirm){ try{ if(window.Swal){ const r=await Swal.fire({icon:'question',title:'Confirmar',text:form.dataset.confirm,showCancelButton:true,confirmButtonText:'Sí',cancelButtonText:'No'}); if(!r.isConfirmed) return; } else { if(!confirm(form.dataset.confirm)) return; } }catch(_){ return; } } try{ const fd=new FormData(form); const resp=await fetch(form.dataset.endpoint||form.action,{method:'POST',headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:fd}); if(!resp.ok){ announceRef('No se pudo eliminar la referencia.'); return; } const data=await resp.json(); if(!(data&&data.ok)){ announceRef('No se pudo eliminar la referencia.'); return; } const card=form.closest('.col-12'); if(card) card.remove(); announceRef('Referencia eliminada.'); }catch(_){ announceRef('No se pudo eliminar la referencia.'); } }); }
    document.querySelectorAll('form.js-reference-delete').forEach(wireReferenceDelete);

    // Inline edit toggles and submissions for Academic, Courses, Experience, References
    function toggleRow(el, show){ if(!el) return; el.classList.toggle('d-none', !show); el.setAttribute('aria-hidden', show ? 'false' : 'true'); }
    function focusFirstInput(container){ if(!container) return; const first = container.querySelector('input,select,textarea,button'); if(first) first.focus(); }
    function setBusy(form, busy){ if(!form) return; form.setAttribute('aria-busy', busy ? 'true' : 'false'); form.querySelectorAll('button, input, select, textarea').forEach(c => { if(c.type !== 'button') c.disabled = !!busy; }); }
    function showFormError(form, message){ if(!form) return; let box = form.querySelector('.js-form-error'); if(!box){ box = document.createElement('div'); box.className = 'alert alert-danger js-form-error'; box.setAttribute('role','alert'); form.prepend(box); } box.textContent = message; box.tabIndex = -1; try{ box.focus({preventScroll:true}); }catch(_){ } }

    // Academic
    document.querySelectorAll('.js-academic-edit-toggle').forEach(btn => {
        btn.addEventListener('click', function(){
            const tr = this.closest('tr.js-academic-row');
            const id = tr?.dataset.academicId;
            if(!id) return;
            const editRow = document.getElementById('academic-edit-'+id);
            const expanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            toggleRow(editRow, expanded ? false : true);
            if(!expanded) focusFirstInput(editRow);
        });
    });
    document.querySelectorAll('form.js-academic-edit-form').forEach(form => {
        form.addEventListener('submit', async function(e){
            e.preventDefault();
            const endpoint = this.dataset.endpointUpdate;
            const trEdit = this.closest('tr.js-academic-edit-row');
            const displayTr = trEdit?.previousElementSibling;
            if(!endpoint || !displayTr) return;
            const fd = new FormData(this);
            setBusy(this, true);
            try{
                const res = await fetch(endpoint, { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest' }, body: fd });
                if(res.status === 422){ await res.json().catch(()=>null); showFormError(this, 'Revisa los campos requeridos.'); return; }
                if(!res.ok) throw new Error('Error al guardar');
                const data = await res.json().catch(()=>null);
                const get = (k, fallback='') => data && data[k] !== undefined ? data[k] : fallback;
                displayTr.querySelector('.js-academic-level').textContent = get('level', this.level?.value || '');
                displayTr.querySelector('.js-academic-institution').textContent = get('institution', this.institution?.value || '');
                displayTr.querySelector('.js-academic-title').textContent = get('degree_title', this.degree_title?.value || '');
                displayTr.querySelector('.js-academic-start').textContent = get('start_date_formatted', '');
                const endCell = displayTr.querySelector('.js-academic-end');
                endCell.textContent = get('in_progress', this.querySelector('input[name="in_progress"]').checked) ? 'En curso' : get('end_date_formatted','');
                announce('Formación actualizada');
                toggleRow(trEdit, false);
                const toggle = displayTr.querySelector('.js-academic-edit-toggle'); if(toggle) toggle.focus();
            }catch(err){ announce('No se pudo guardar la formación'); }
            finally{ setBusy(this, false); }
        });
    });
    document.querySelectorAll('.js-academic-cancel').forEach(btn => {
        btn.addEventListener('click', function(){
            const tr = this.closest('tr.js-academic-edit-row');
            if(tr){ toggleRow(tr, false); const toggle = tr.previousElementSibling?.querySelector('.js-academic-edit-toggle'); if(toggle) toggle.focus(); }
        });
    });

    // Disable end_date when in progress/current for edit forms
    function wireToggleDisables(scope){
        scope.querySelectorAll('input[name="in_progress"], input[name="current"]').forEach(chk => {
            const form = chk.closest('form');
            const end = form ? form.querySelector('input[name="end_date"]') : null;
            const sync = () => { if(!end) return; const on = chk.checked; end.disabled = on; end.setAttribute('aria-disabled', on ? 'true' : 'false'); if(on) end.value=''; };
            chk.addEventListener('change', sync);
            sync();
        });
    }
    wireToggleDisables(document);

    // Courses
    document.querySelectorAll('.js-course-edit-toggle').forEach(btn => {
        btn.addEventListener('click', function(){
            const item = this.closest('.js-course-item');
            const id = item?.dataset.courseId;
            if(!id) return;
            const form = item.querySelector('#course-edit-'+id);
            const expanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', expanded ? 'false' : 'true');
            form.classList.toggle('d-none', expanded);
            if(!expanded) focusFirstInput(form);
        });
    });
    document.querySelectorAll('form.js-course-edit-form').forEach(form => {
        form.addEventListener('submit', async function(e){
            e.preventDefault();
            const endpoint = this.dataset.endpointUpdate;
            const item = this.closest('.js-course-item');
            if(!endpoint || !item) return;
            const fd = new FormData(this);
            setBusy(this, true);
            try{
                const res = await fetch(endpoint, { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest' }, body: fd });
                if(res.status === 422){ await res.json().catch(()=>null); showFormError(this, 'Revisa los campos requeridos.'); return; }
                if(!res.ok) throw new Error('Error al guardar curso');
                const data = await res.json().catch(()=>null);
                const get = (k, fallback='') => data && data[k] !== undefined ? data[k] : fallback;
                item.querySelector('.js-course-name').textContent = get('name', this.name?.value || '');
                const instEl = item.querySelector('.js-course-inst');
                const instVal = get('institution', this.institution?.value || '');
                if(instVal){ instEl.textContent = '• '+instVal; instEl.classList.remove('d-none'); } else { instEl.textContent=''; instEl.classList.add('d-none'); }
                const durEl = item.querySelector('.js-course-duration');
                const durVal = get('duration', this.duration?.value || '');
                if(durVal){ durEl.innerHTML = '<i class="far fa-clock me-1" aria-hidden="true"></i> '+durVal; durEl.classList.remove('d-none'); } else { durEl.innerHTML = '<i class="far fa-clock me-1" aria-hidden="true"></i> '; durEl.classList.add('d-none'); }
                const certEl = item.querySelector('.js-course-cert');
                const hasCert = !!(data ? data.has_certificate : this.querySelector('input[name="has_certificate"]').checked);
                certEl.classList.toggle('d-none', !hasCert);
                announce('Curso actualizado');
                this.classList.add('d-none');
                const toggle = item.querySelector('.js-course-edit-toggle'); if(toggle) toggle.focus();
            }catch(err){ announce('No se pudo guardar el curso'); }
            finally{ setBusy(this, false); }
        });
    });
    document.querySelectorAll('.js-course-cancel').forEach(btn => {
        btn.addEventListener('click', function(){
            const form = this.closest('form.js-course-edit-form');
            if(form) form.classList.add('d-none');
        });
    });

    // Experience: edit using the add form in edit mode
    (function(){
    const addForm = document.querySelector('form.js-experience-add');
        if(!addForm) return;
        if(typeof window.setBusy !== 'function'){
            window.setBusy = function(form, busy){
                if(!form) return; form.setAttribute('aria-busy', busy ? 'true' : 'false');
                form.querySelectorAll('button, input, select, textarea').forEach(c => { if(c.type !== 'button') c.disabled = !!busy; });
            };
        }
    // mark enhanced handler active
    addForm.dataset.enhanced = '1';
        const banner = addForm.querySelector('.js-exp-edit-banner');
        const submitBtn = addForm.querySelector('.js-exp-submit');
        const cancelBtn = addForm.querySelector('.js-exp-cancel-edit');
        const endpointAdd = addForm.dataset.endpoint || addForm.action;
        function clearErrors(){ addForm.querySelectorAll('.js-error-company,.js-error-position,.js-error-start_date,.js-error-end_date,.js-error-description').forEach(el=> el.textContent=''); }
        function setMode(mode, context){
            addForm.dataset.mode = mode;
            if(mode === 'edit' && context){
                banner.classList.remove('d-none');
                banner.textContent = `Editando experiencia en ${context.company || ''}`;
                submitBtn.innerHTML = '<i class="fas fa-save" aria-hidden="true"></i> Guardar';
                submitBtn.setAttribute('aria-label','Guardar experiencia');
                cancelBtn.classList.remove('d-none');
            } else {
                banner.classList.add('d-none');
                banner.textContent = '';
                submitBtn.innerHTML = '<i class="fas fa-plus" aria-hidden="true"></i> Agregar';
                submitBtn.setAttribute('aria-label','Agregar experiencia');
                cancelBtn.classList.add('d-none');
            }
        }
        function populateFromItem(item){
            addForm.querySelector('#work_company').value = item.dataset.company || '';
            addForm.querySelector('#work_position').value = item.dataset.position || '';
            addForm.querySelector('#work_start').value = item.dataset.start || '';
            const end = addForm.querySelector('#work_end'); end.value = item.dataset.end || '';
            const cur = addForm.querySelector('#work_current'); cur.checked = (item.dataset.current === '1');
            addForm.querySelector('#work_description').value = item.dataset.description || '';
            // ensure end date disabled logic applies
            const evt = new Event('change'); cur.dispatchEvent(evt);
        }
        function updateItemDom(item, data, fd){
            item.querySelector('.js-exp-position').textContent = data?.position || fd.get('position') || '';
            item.querySelector('.js-exp-company').textContent = data?.company || fd.get('company') || '';
            const dates = data?.dates_compact || null;
            const start = fd.get('start_date') || '';
            const end = fd.get('end_date') || '';
            const current = fd.get('current');
            item.querySelector('.js-exp-dates').innerHTML = '<i class="far fa-calendar-alt me-1" aria-hidden="true"></i>' + (dates || (start ? (start.substring(5,7)+'/'+start.substring(0,4)) : '') + ' - ' + (current ? 'Actual' : (end ? (end.substring(5,7)+'/'+end.substring(0,4)) : '')));
            const descEl = item.querySelector('.js-exp-desc');
            const descVal = data?.description || fd.get('description') || '';
            if(descVal){ descEl.textContent = descVal; descEl.classList.remove('d-none'); } else { descEl.textContent=''; descEl.classList.add('d-none'); }
        }
        document.querySelectorAll('.js-exp-edit-toggle').forEach(btn => {
            btn.addEventListener('click', function(){
                const item = this.closest('.js-exp-item'); if(!item) return;
                setMode('edit', { company: item.dataset.company });
                addForm.dataset.updateUrl = item.dataset.updateUrl || '';
                addForm.dataset.targetId = item.dataset.experienceId || '';
                clearErrors();
                populateFromItem(item);
                addForm.scrollIntoView({behavior:'smooth', block:'start'});
                const first = addForm.querySelector('#work_company'); if(first) first.focus();
            });
        });
        if(cancelBtn){ cancelBtn.addEventListener('click', function(){ addForm.reset(); setMode('add'); clearErrors(); addForm.removeAttribute('data-update-url'); addForm.removeAttribute('data-target-id'); submitBtn.disabled=false; }); }
        addForm.addEventListener('submit', async function(e){
            if(!window.fetch) return; e.preventDefault(); clearErrors();
            const fd = new FormData(addForm);
            const mode = addForm.dataset.mode || 'add';
            const endpoint = (mode === 'edit' && addForm.dataset.updateUrl) ? addForm.dataset.updateUrl : (addForm.dataset.endpoint || addForm.action);
            if(mode === 'edit' && !fd.has('_method')){ fd.append('_method','PUT'); }
            setBusy(addForm, true);
            try{
                const res = await fetch(endpoint, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}, body: fd });
                if(res.status === 422){
                    const json = await res.json().catch(()=>({errors:{}}));
                    const errors = json.errors || {};
                    Object.keys(errors).forEach(k=>{ const el = addForm.querySelector('.js-error-'+k); if(el){ el.textContent = Array.isArray(errors[k]) ? errors[k][0] : errors[k]; }});
                    showFormError(addForm, 'Revisa los campos requeridos.');
                    return;
                }
                if(!res.ok) throw new Error('Error');
                const data = await res.json().catch(()=>null);
                if(mode === 'edit'){
                    // update DOM of the target item
                    const id = addForm.dataset.targetId; const card = id ? document.querySelector(`.js-exp-item[data-experience-id="${id}"]`) : null;
                    if(card){ updateItemDom(card, data, fd); announceWork('Experiencia actualizada'); }
                    addForm.reset(); setMode('add'); addForm.removeAttribute('data-update-url'); addForm.removeAttribute('data-target-id');
                }else{
                    // keep existing add flow - let server response drive list update if desired
                    announceWork('Experiencia agregada'); addForm.reset();
                }
                const first = addForm.querySelector('#work_company'); if(first) first.focus();
            }catch(_){ announceWork('No se pudo guardar la experiencia.'); }
            finally{ setBusy(addForm, false); }
        });
    })();

    // References: legacy inline edit removed; editing handled by top form
    // Keep only delete wiring elsewhere; edit button now scrolls and loads top form (see script below)
});
 </script>
 @endpush

 @push('scripts')
 <script>
     // References: edit using the add form in edit mode
     (function(){
    const addForm = document.querySelector('form.js-reference-add');
        if(!addForm) return;
    if(typeof window.setBusy !== 'function'){
        window.setBusy = function(form, busy){
            if(!form) return; form.setAttribute('aria-busy', busy ? 'true' : 'false');
            form.querySelectorAll('button, input, select, textarea').forEach(c => { if(c.type !== 'button') c.disabled = !!busy; });
        };
    }
    // mark enhanced handler to bypass legacy add-only listener
    addForm.dataset.enhanced = '1';
        const banner = addForm.querySelector('.js-ref-edit-banner');
        const submitBtn = addForm.querySelector('.js-ref-submit');
        const cancelBtn = addForm.querySelector('.js-ref-cancel-edit');
        // fallback announceRef if not present yet
        if(typeof window.announceRef !== 'function'){
            const refStatus = document.getElementById('references-status');
            window.announceRef = function(msg){
                if(refStatus){
                    refStatus.textContent = '';
                    refStatus.textContent = msg;
                    refStatus.setAttribute('tabindex','-1');
                    try{ refStatus.focus({preventScroll:true}); }catch(_){ }
                    setTimeout(()=>{ refStatus.blur(); refStatus.removeAttribute('tabindex'); },250);
                }
                if(typeof window.speak === 'function') speak(msg);
            };
        }
        function clearErrors(){ addForm.querySelectorAll('.js-error-name,.js-error-relationship,.js-error-phone,.js-error-email').forEach(el=> el.textContent=''); }
        function setMode(mode, context){
            addForm.dataset.mode = mode;
            if(mode === 'edit' && context){
                banner.classList.remove('d-none');
                banner.textContent = `Editando referencia: ${context.name || ''}`;
                submitBtn.innerHTML = '<i class="fas fa-save" aria-hidden="true"></i> Guardar';
                submitBtn.setAttribute('aria-label','Guardar referencia');
                cancelBtn.classList.remove('d-none');
            }else{
                banner.classList.add('d-none'); banner.textContent='';
                submitBtn.innerHTML = '<i class="fas fa-plus" aria-hidden="true"></i> Agregar';
                submitBtn.setAttribute('aria-label','Agregar referencia');
                cancelBtn.classList.add('d-none');
            }
        }
        function populateFromItem(item){
            addForm.querySelector('#ref_name').value = item.dataset.name || '';
            addForm.querySelector('#ref_relationship').value = item.dataset.relationship || '';
            addForm.querySelector('#ref_phone').value = item.dataset.phone || '';
            addForm.querySelector('#ref_email').value = item.dataset.email || '';
        }
        function updateItemDom(item, data, fd){
            item.querySelector('.js-ref-name').textContent = data?.name || fd.get('name') || '';
            const relEl = item.querySelector('.js-ref-rel'); const relVal = data?.relationship || fd.get('relationship') || '';
            if(relVal){ relEl.textContent = relVal; relEl.classList.remove('d-none'); } else { relEl.textContent=''; relEl.classList.add('d-none'); }
            const phoneEl = item.querySelector('.js-ref-phone .v'); const phoneWrap = item.querySelector('.js-ref-phone'); const phoneVal = data?.phone || fd.get('phone') || '';
            if(phoneVal){ phoneEl.textContent = phoneVal; phoneWrap.classList.remove('d-none'); } else { phoneEl.textContent=''; phoneWrap.classList.add('d-none'); }
            const emailEl = item.querySelector('.js-ref-email .v'); const emailWrap = item.querySelector('.js-ref-email'); const emailVal = data?.email || fd.get('email') || '';
            if(emailVal){ emailEl.textContent = emailVal; emailWrap.classList.remove('d-none'); } else { emailEl.textContent=''; emailWrap.classList.add('d-none'); }
        }
        document.querySelectorAll('.js-ref-item .js-ref-edit-toggle').forEach(btn => {
            btn.addEventListener('click', function(){
                const item = this.closest('.js-ref-item'); if(!item) return;
                setMode('edit', { name: item.dataset.name });
                addForm.dataset.updateUrl = item.dataset.updateUrl || '';
                addForm.dataset.targetId = item.dataset.referenceId || '';
                clearErrors();
                populateFromItem(item);
                addForm.scrollIntoView({behavior:'smooth', block:'start'});
                const first = addForm.querySelector('#ref_name'); if(first) first.focus();
            });
        });
        if(cancelBtn){ cancelBtn.addEventListener('click', function(){ addForm.reset(); setMode('add'); clearErrors(); addForm.removeAttribute('data-update-url'); addForm.removeAttribute('data-target-id'); submitBtn.disabled=false; }); }
        addForm.addEventListener('submit', async function(e){
            if(!window.fetch) return; e.preventDefault(); clearErrors();
            const fd = new FormData(addForm); const mode = addForm.dataset.mode || 'add';
            const endpoint = (mode === 'edit' && addForm.dataset.updateUrl) ? addForm.dataset.updateUrl : (addForm.dataset.endpoint || addForm.action);
            if(mode === 'edit' && !fd.has('_method')){ fd.append('_method','PUT'); }
            setBusy(addForm, true);
            try{
                const res = await fetch(endpoint, { method:'POST', headers:{'X-Requested-With':'XMLHttpRequest','Accept':'application/json'}, body: fd });
                if(res.status === 422){ const json = await res.json().catch(()=>({errors:{}})); const errors=json.errors||{}; Object.keys(errors).forEach(k=>{ const el=addForm.querySelector('.js-error-'+k); if(el){ el.textContent=Array.isArray(errors[k])?errors[k][0]:errors[k]; }}); showFormError(addForm,'Revisa los campos requeridos.'); return; }
                if(!res.ok) throw new Error('Error');
                const data = await res.json().catch(()=>null);
                if(mode === 'edit'){
                    const id = addForm.dataset.targetId; const card = id ? document.querySelector(`.js-ref-item[data-reference-id="${id}"]`) : null;
                    if(card){ updateItemDom(card, data, fd); announceRef('Referencia actualizada'); }
                    addForm.reset(); setMode('add'); addForm.removeAttribute('data-update-url'); addForm.removeAttribute('data-target-id');
                }else{ announceRef('Referencia agregada'); addForm.reset(); }
                const first = addForm.querySelector('#ref_name'); if(first) first.focus();
            }catch(_){ announceRef('No se pudo guardar la referencia.'); }
            finally{ setBusy(addForm, false); }
        });
    })();
 </script>
 @endpush
