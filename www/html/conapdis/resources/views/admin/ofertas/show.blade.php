@extends('layout.default')
@section('content')
<div class="oferta-hero mb-4">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <a href="{{ route('admin.ofertas.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa fa-arrow-left"></i> Volver a ofertas
            </a>
            <div class="text-end">
                <span class="badge px-3 py-2 badge-status {{ strtolower($oferta->status) === 'activa' ? 'bg-success' : 'bg-secondary' }}">
                    <i class="fa {{ strtolower($oferta->status) === 'activa' ? 'fa-check-circle' : 'fa-minus-circle' }} me-1"></i>
                    {{ strtoupper($oferta->status) }}
                </span>
            </div>
        </div>
        <h1 class="display-6 fw-bold mt-3 mb-1">
            <i class="fa fa-briefcase me-2"></i>{{ $oferta->cargo }}
        </h1>
        <div class="text-muted">
            <i class="fa fa-building me-1"></i><strong>{{ $oferta->razon_social }}</strong>
            <span class="mx-2">•</span>
            <i class="fa fa-id-card me-1"></i>RIF: {{ $oferta->rif }}
        </div>
    </div>
    <div class="chips mt-3">
        <span class="chip"><i class="fa fa-user-tie me-1"></i> Profesión: <strong>{{ $oferta->profesion }}</strong></span>
        <span class="chip"><i class="fa fa-users me-1"></i> Vacantes: <strong>{{ $oferta->quantity }}</strong></span>
        <span class="chip"><i class="fa fa-hourglass-half me-1"></i> Experiencia: <strong>{{ $oferta->experience }} años</strong></span>
        <span class="chip"><i class="fa fa-calendar me-1"></i> Publicada: <strong>{{ \Carbon\Carbon::parse($oferta->created_at)->format('d/m/Y') }}</strong></span>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-0 pb-0">
                <h3 class="section-title"><i class="fa fa-align-left me-2"></i>Descripción del cargo</h3>
            </div>
            <div class="card-body">
                {!! nl2br(e($oferta->description)) !!}
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-0 pb-0">
                <h3 class="section-title"><i class="fa fa-list-check me-2"></i>Requisitos</h3>
            </div>
            <div class="card-body">
                {!! nl2br(e($oferta->requirements)) !!}
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white border-0 pb-0">
                <h3 class="section-title"><i class="fa fa-gift me-2"></i>Beneficios</h3>
            </div>
            <div class="card-body">
                {!! nl2br(e($oferta->benefits)) !!}
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3"><i class="fa fa-info-circle me-2"></i>Resumen</h5>
                <ul class="list-unstyled small mb-0">
                    <li class="mb-2"><i class="fa fa-briefcase me-2 text-primary"></i> Cargo: <strong>{{ $oferta->cargo }}</strong></li>
                    <li class="mb-2"><i class="fa fa-user-tie me-2 text-primary"></i> Profesión: <strong>{{ $oferta->profesion }}</strong></li>
                    <li class="mb-2"><i class="fa fa-users me-2 text-primary"></i> Vacantes: <strong>{{ $oferta->quantity }}</strong></li>
                    <li class="mb-2"><i class="fa fa-hourglass-half me-2 text-primary"></i> Experiencia: <strong>{{ $oferta->experience }} años</strong></li>
                    <li class="mb-2"><i class="fa fa-calendar me-2 text-primary"></i> Publicada: <strong>{{ \Carbon\Carbon::parse($oferta->created_at)->format('d/m/Y') }}</strong></li>
                    <li class="mb-2"><i class="fa fa-toggle-on me-2 text-primary"></i> Estado: <span class="badge {{ strtolower($oferta->status) === 'activa' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($oferta->status) }}</span></li>
                </ul>
            </div>
        </div>

        <div class="card shadow-sm sticky-actions mt-4">
            <div class="card-body text-center">
                <button id="btnPostularse" class="btn btn-primary btn-lg w-100 {{ $estaPostulado ? 'disabled' : '' }}"
                        @if ($estaPostulado) disabled @endif>
                    <i class="fa {{ $estaPostulado ? 'fa-check' : 'fa-paper-plane' }} me-2"></i>
                    {{ $estaPostulado ? 'Ya te has postulado' : 'Postular a esta oferta' }}
                </button>
                @if(isset($cvCompleteness) && !($cvCompleteness['is_complete'] ?? true) && !$estaPostulado)
                    <small class="text-danger d-block mt-2">
                        <i class="fa fa-exclamation-circle me-1"></i>
                        Debes completar tu CV al 100% para poder postularte.
                        <a class="ms-1" href="{{ route('admin.pcd_cv.edit') }}">Completar ahora</a>
                    </small>
                @endif
                @if ($estaPostulado)
                    <small class="text-muted d-block mt-2">
                        <i class="fa fa-info-circle me-1"></i>
                        Ya estás postulado en esta oferta.
                        @if ($estadoPostulacion)
                            @php
                                $st = strtolower($estadoPostulacion);
                                $label = $estadoPostulacion;
                                $cls = 'bg-secondary';
                                if ($st === 'pending') { $label = 'Pendiente'; $cls = 'bg-warning text-dark'; }
                                elseif ($st === 'accepted') { $label = 'Aceptado'; $cls = 'bg-success'; }
                                elseif ($st === 'rejected') { $label = 'Rechazado'; $cls = 'bg-danger'; }
                            @endphp
                            <span class="badge {{ $cls }} ms-1">{{ $label }}</span>
                        @endif
                    </small>
                    @if ($estadoPostulacion === 'pending')
                        <button id="btnRetirar" class="btn btn-outline-danger btn-sm w-100 mt-2">
                            <i class="fa fa-times-circle me-1"></i> Retirar postulación
                        </button>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .oferta-hero {
        background: linear-gradient(180deg, #f6f9ff 0%, #ffffff 100%);
        border: 1px solid #eef2f7;
        border-radius: 12px;
        padding: 20px 20px 10px 20px;
    }
    .badge-status {
        border-radius: 999px;
        font-weight: 600;
    }
    .chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .chip {
        background: #fff;
        border: 1px solid #e8eef6;
        border-radius: 999px;
        padding: 6px 12px;
        font-size: .85rem;
        color: #334155;
        box-shadow: 0 1px 2px rgba(0,0,0,.04);
    }
    .section-title {
        font-size: 1.05rem;
        color: #0d6efd;
        margin-bottom: 0.75rem;
        font-weight: 700;
    }
    .card { border: 1px solid #eef2f7; border-radius: 12px; }
    .card .card-body { padding: 18px; }
    .sticky-actions { position: sticky; top: 90px; }
    .me-1 { margin-right: .25rem; }
    .me-2 { margin-right: .5rem; }
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    window.cvComplete = {!! json_encode(($cvCompleteness['is_complete'] ?? true)) !!};
    window.cvPercent = {!! json_encode(($cvCompleteness['percent'] ?? 0)) !!};
    const btnPostularse = document.getElementById('btnPostularse');
    const btnRetirar = document.getElementById('btnRetirar');

    if (btnPostularse && !btnPostularse.classList.contains('disabled')) {
        btnPostularse.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Si el CV no está completo, bloquear flujo y sugerir completarlo
        if (!window.cvComplete) {
            Swal.fire({
                icon: 'warning',
                title: 'Completa tu CV',
                text: 'Debes completar tu CV al 100% para poder postularte. Avance actual: ' + (window.cvPercent || 0) + '%',
                showCancelButton: true,
                confirmButtonText: 'Ir a mi CV',
                cancelButtonText: 'Cancelar'
            }).then((r)=>{
                if (r.isConfirmed) {
                    window.location.href = '{{ route('admin.pcd_cv.edit') }}';
                }
            });
            return;
        }

        Swal.fire({
            title: '¿Deseas postularte a esta oferta?',
            text: "Tu perfil será enviado a la empresa",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, postularme',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar loading
                Swal.fire({
                    title: 'Procesando...',
                    text: 'Por favor espera',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    willOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Enviar solicitud
                fetch('{{ url('admin/ofertas/'.$oferta->id.'/postular') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(async response => {
                    let data;
                    try { data = await response.json(); } catch (e) { data = { success: false, message: 'Respuesta inválida del servidor' }; }
                    if (response.ok && data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Postulación exitosa!',
                            text: data.message
                        });
                        // Deshabilitar el botón
                        btnPostularse.disabled = true;
                        btnPostularse.classList.add('disabled');
                        btnPostularse.textContent = 'Ya te has postulado';
                        // Crear/actualizar elementos de estado y retirar (asumiendo estado 'pending' tras postular)
                        const wrap = btnPostularse.closest('.card-body');
                        // Eliminar posible estado previo duplicado
                        const existingStatus = document.getElementById('postulacionStatus');
                        if (existingStatus) existingStatus.remove();

                        // Agregar mensaje de estado
                        const small = document.createElement('small');
                        small.id = 'postulacionStatus';
                        small.className = 'text-muted d-block mt-2';
                        small.innerHTML = '<i class="fa fa-info-circle me-1"></i>Ya estás postulado en esta oferta. <span class="badge bg-warning text-dark ms-1">Pendiente</span>';
                        wrap.appendChild(small);

                        // Agregar botón retirar si no existe
                        if (!document.getElementById('btnRetirar')) {
                            const btn = document.createElement('button');
                            btn.id = 'btnRetirar';
                            btn.className = 'btn btn-outline-danger btn-sm w-100 mt-2';
                            btn.innerHTML = '<i class="fa fa-times-circle me-1"></i> Retirar postulación';
                            wrap.appendChild(btn);
                            attachWithdraw(btn);
                        }
                    } else {
                        // Mensaje más claro cuando el servidor deniega por CV incompleto u otra razón
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: (data && data.message) ? data.message : 'Debes completar tu CV al 100% para poder postularte.'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error al procesar tu postulación'
                    });
                });
            }
        });
    });
    
    }

    function attachWithdraw(button){
        if (!button) return;
        button.addEventListener('click', function(e){
            e.preventDefault();
            Swal.fire({
                title: '¿Retirar postulación?',
                text: 'Si retiras tu postulación, podrás volver a postularte luego.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, retirar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Procesando...',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        willOpen: () => Swal.showLoading()
                    });
                    fetch('{{ url('admin/ofertas/'.$oferta->id.'/retirar') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({ icon: 'success', title: 'Listo', text: data.message });
                            // Habilitar botón postular
                            if (btnPostularse) {
                                btnPostularse.disabled = false;
                                btnPostularse.classList.remove('disabled');
                                btnPostularse.innerHTML = '<i class="fa fa-paper-plane me-2"></i> Postular a esta oferta';
                            }
                            // Eliminar mensaje de estado si existe y ocultar botón retirar
                            const statusEl = document.getElementById('postulacionStatus');
                            if (statusEl) statusEl.remove();
                            button.remove();
                        } else {
                            Swal.fire({ icon: 'error', title: 'Error', text: data.message });
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        Swal.fire({ icon: 'error', title: 'Error', text: 'No se pudo retirar la postulación' });
                    });
                }
            });
        });
    }

    if (btnRetirar) attachWithdraw(btnRetirar);
});
</script>
@endsection 