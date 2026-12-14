@extends('layout.default')

@section('title', 'Editar Reporte')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header _back">
                    <h4 class="card-title mb-0">
                        <i class="bi bi-pencil-square me-2"></i>Editar Reporte
                    </h4>
                    <a href="javascript:history.back()" class="btn btn-light-danger font-weight-bold btn-sm btn-pill">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
                <div class="card-body">
                    <!-- Checkbox para cambiar tipo de reporte -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="alert alert-info border-0 shadow-sm">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="cambiarTipoReporte" style="transform: scale(1.5);">
                                    <label class="form-check-label fw-bold text-primary" for="cambiarTipoReporte" style="font-size: 1.1rem;">
                                        <i class="bi bi-arrow-repeat me-2"></i>¿Desea cambiar el tipo de reporte?
                                    </label>
                                    <small class="d-block text-muted mt-1">
                                        Marque esta opción si desea cambiar de "{{ $reporte->is_sql ? 'SQL Personalizado' : 'Generador Visual' }}" a "{{ $reporte->is_sql ? 'Generador Visual' : 'SQL Personalizado' }}"
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenedor para el formulario -->
                    <div id="formContainer">
                        @if($reporte->is_sql)
                            @include('admin.template-config._form-sql', [
                                'action' => route('admin.reportes.update', $reporte->id),
                                'method' => 'PUT',
                                'reporte' => $reporte,
                                'modulos' => $modulos,
                            ])
                        @else
                            @include('admin.template-config._form-visual', [
                                'action' => route('admin.reportes.update', $reporte->id),
                                'method' => 'PUT',
                                'reporte' => $reporte,
                                'modulos' => $modulos,
                                'tablasPrincipales' => $tablasPrincipales,
                                'camposPorTabla' => $camposPorTabla,
                                'relaciones' => $relaciones,
                            ])
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación para cambiar tipo -->
<div class="modal fade" id="confirmarCambioTipoModal" tabindex="-1" aria-labelledby="confirmarCambioTipoModalLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="confirmarCambioTipoModalLabel">
                    <i class="bi bi-exclamation-triangle me-2"></i>Confirmar Cambio de Tipo
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center mb-3">¿Está seguro de que desea cambiar el tipo de reporte?</h6>
                <div class="alert alert-warning">
                    <strong>Advertencia:</strong> Al cambiar el tipo de reporte, se perderán todos los datos específicos del tipo actual.
                </div>
                <ul class="list-unstyled">
                    <li><i class="bi bi-check-circle text-success me-2"></i>Se cargará el formulario correspondiente al nuevo tipo</li>
                    <li><i class="bi bi-check-circle text-success me-2"></i>Los campos comunes se preservarán</li>
                    <li><i class="bi bi-x-circle text-danger me-2"></i>Se perderán los datos específicos del tipo actual</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i>Cancelar
                </button>
                <button type="button" class="btn btn-warning" id="confirmarCambioBtn">
                    <i class="bi bi-check-circle me-2"></i>Confirmar Cambio
                </button>
            </div>
        </div>
    </div>
</div>

<style>
i {
    margin-right: 1rem;
    color: #fff !important
}
#sqlModalLabel {
    color: #fff !important;
    font-weight: bold;
}
._back {
    font-size: x-large;
    font-weight: 600;
    color: #ffffff;
    background: #ffa800 !important;
}
.form-check-input:checked {
    background-color: #ffa800;
    border-color: #ffa800;
}
</style>

@endsection

@section('scripts')
<!-- jQuery UI para drag & drop -->
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<!-- Bootstrap Icons para los íconos -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- Bootstrap 5 JS Bundle (para acordeón y componentes dinámicos) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<script>
// Variables globales
window.tablas = @json($tablasPrincipales);
window.reporteActual = {
    id: {{ $reporte->id }},
    isSql: {{ $reporte->is_sql ? 'true' : 'false' }},
    tipoActual: '{{ $reporte->is_sql ? "SQL Personalizado" : "Generador Visual" }}',
    tipoNuevo: '{{ $reporte->is_sql ? "Generador Visual" : "SQL Personalizado" }}'
};

// Función para manejar el cambio de tipo de reporte
document.getElementById('cambiarTipoReporte').addEventListener('change', function() {
    if (this.checked) {
        // Mostrar modal de confirmación
        if (typeof bootstrap !== 'undefined') {
            const modal = new bootstrap.Modal(document.getElementById('confirmarCambioTipoModal'));
            modal.show();
        } else {
            console.error('Bootstrap no está disponible');
        }
    }
});

// Función para confirmar el cambio de tipo
document.getElementById('confirmarCambioBtn').addEventListener('click', function() {
    const nuevoTipo = window.reporteActual.isSql ? 'visual' : 'sql';
    const url = `{{ route('admin.reportes.edit', $reporte->id) }}?type=${nuevoTipo}`;
    
    // Recargar la página con el nuevo tipo
    window.location.href = url;
});

// Cerrar modal y desmarcar checkbox si se cancela
document.getElementById('confirmarCambioTipoModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('cambiarTipoReporte').checked = false;
});
</script>
@endsection
