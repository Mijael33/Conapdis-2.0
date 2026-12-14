@extends('layout.default')

@section('content')

<style>
    .table th {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        color: #495057;
    }

    .table td {
        vertical-align: middle;
        padding: 0.75rem;
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 500;
    }

    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
    }

    .code-badge {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 0.375rem;
        padding: 0.25rem 0.5rem;
        font-family: 'Courier New', monospace;
        font-size: 0.875rem;
        color: #495057;
    }

    .filter-item, .order-item {
        background: #f8f9fa;
        border-radius: 0.375rem;
        padding: 0.25rem 0.5rem;
        margin-bottom: 0.25rem;
        border-left: 3px solid #007bff;
    }

    .order-item {
        border-left-color: #28a745;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
        transition: background-color 0.2s ease;
    }

    .card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border-radius: 0.5rem;
    }

    .card-body {
        padding: 1.5rem;
    }
</style>

<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Reportes Dinámicos</h4>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#tipoReporteModal">
                <i class="bi bi-plus-circle"></i> Nuevo Reporte
            </button>
        </div>
        @if($reportes->count())
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Módulo/Gerencia</th>
                        <th>Tabla principal</th>
                        <th>Campos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reportes as $reporte)
                    <tr>
                        <td>{{ $reporte->name }}</td>
                        <td>{{ $reporte->modulo->name ?? '-' }} @if($reporte->modulo && $reporte->modulo->gerencia) ({{ $reporte->modulo->gerencia }}) @endif</td>
                        <td>{{ $reporte->main_table }}</td>
                        <td>
                            @php
                                $cols = is_array($reporte->selected_columns) ? $reporte->selected_columns : json_decode($reporte->selected_columns, true);
                            @endphp
                            @if($cols)
                                <ul class="mb-0 ps-3">
                                @foreach($cols as $col)
                                    @if(is_array($col) && array_key_exists('column', $col))
                                        <li>{{ $col['column'] }} @if(!empty($col['alias'])) <span class="text-muted">as</span> <strong>{{ $col['alias'] }}</strong>@endif</li>
                                    @endif
                                @endforeach
                                </ul>
                                @if(!collect($cols)->filter(fn($col) => is_array($col) && array_key_exists('column', $col))->count())
                                    <span class="text-muted">-</span>
                                @endif
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.reportes.edit', $reporte->id) }}" class="btn btn-sm btn-primary me-1" title="Editar"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.reportes.destroy', $reporte->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('¿Seguro que deseas eliminar este reporte?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                No hay reportes configurados aún. 
                <button type="button" class="btn btn-sm btn-outline-info ms-2" data-bs-toggle="modal" data-bs-target="#tipoReporteModal">
                    Crear primer reporte
                </button>
            </div>
        @endif
    </div>
</div>
@endsection

<!-- Modal de Selección de Tipo de Reporte -->
<div class="modal fade" id="tipoReporteModal" tabindex="-1" aria-labelledby="tipoReporteModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient-primary text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 1rem 1rem 0 0;">
                <h5 class="modal-title" id="tipoReporteModalLabel">
                    <i class="bi bi-file-earmark-text me-2"></i>Elige el Tipo de Reporte
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body p-4">
                <p class="text-muted mb-4 text-center">
                    Selecciona el tipo de reporte que mejor se adapte a tus necesidades
                </p>
                
                <div class="row g-4">
                    <!-- Generador Visual -->
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm tipo-reporte-card" data-tipo="visual" style="cursor: pointer; transition: all 0.3s ease;">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="bi bi-easel text-primary" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="card-title text-primary mb-3">Generador Visual</h5>
                                <ul class="list-unstyled text-start">
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        <small>Interfaz gráfica intuitiva</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        <small>Selección visual de tablas y campos</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        <small>Filtros y ordenamiento visual</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        <small>Sin conocimientos de SQL</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        <small>Ideal para usuarios finales</small>
                                    </li>
                                </ul>
                                <button type="button" class="btn btn-primary btn-lg w-100 mt-3" onclick="seleccionarTipo('visual')">
                                    <i class="bi bi-arrow-right me-2"></i>Crear Reporte Visual
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- SQL Personalizado -->
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm tipo-reporte-card" data-tipo="sql" style="cursor: pointer; transition: all 0.3s ease;">
                            <div class="card-body text-center p-4">
                                <div class="mb-3">
                                    <i class="bi bi-code-slash text-success" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="card-title text-success mb-3">SQL Personalizado</h5>
                                <ul class="list-unstyled text-start">
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        <small>Consultas SQL directas</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        <small>Parámetros dinámicos (:param)</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        <small>Máximo control sobre la consulta</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        <small>Sintaxis highlighting</small>
                                    </li>
                                    <li class="mb-2">
                                        <i class="bi bi-check-circle-fill text-success me-2"></i>
                                        <small>Para desarrolladores y usuarios avanzados</small>
                                    </li>
                                </ul>
                                <button type="button" class="btn btn-success btn-lg w-100 mt-3" onclick="seleccionarTipo('sql')">
                                    <i class="bi bi-arrow-right me-2"></i>Crear Reporte SQL
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estilos para la modal -->
<style>
.tipo-reporte-card {
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.tipo-reporte-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
}

.tipo-reporte-card.selected {
    border-color: #667eea;
    background: linear-gradient(135deg, #f8f9ff 0%, #e8f4fd 100%);
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
}

.modal-content {
    border-radius: 1rem;
}

.modal-header {
    border-bottom: none;
}

.btn-close-white {
    filter: brightness(0) invert(1);
}
</style>

<script>
// Función para seleccionar tipo de reporte
function seleccionarTipo(tipo) {
    console.log('🎯 Tipo seleccionado:', tipo);
    
    // Marcar card seleccionada
    document.querySelectorAll('.tipo-reporte-card').forEach(card => {
        card.classList.remove('selected');
    });
    document.querySelector(`[data-tipo="${tipo}"]`).classList.add('selected');
    
    // Cerrar modal
    if (typeof bootstrap !== 'undefined') {
        const modal = bootstrap.Modal.getInstance(document.getElementById('tipoReporteModal'));
        if (modal) {
            modal.hide();
        }
    }
    
    // Redirigir a la página correspondiente
    const url = tipo === 'visual' ? 
        '{{ route("admin.reportes.create", ["type" => "visual"]) }}' : 
        '{{ route("admin.reportes.create", ["type" => "sql"]) }}';
    
    window.location.href = url;
}

// Prevenir que se cierre la modal al hacer clic fuera
document.getElementById('tipoReporteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        // No hacer nada, mantener modal abierta
        e.preventDefault();
        e.stopPropagation();
    }
});
</script>

@section('scripts')
<!-- Bootstrap Icons CDN (solo para los íconos de la tabla) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endsection