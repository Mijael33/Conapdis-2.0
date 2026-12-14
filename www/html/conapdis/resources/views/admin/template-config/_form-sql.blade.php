<!-- Formulario SQL Personalizado -->
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="bi bi-code-slash me-2"></i>SQL Personalizado
                    </h4>
                </div>
                <div class="card-body">
                    <form id="reporteForm" method="POST" action="{{ $action }}">
                        @csrf
                        @if($method === 'PUT')
                            @method('PUT')
                        @endif
                        <input type="hidden" name="is_sql" value="1">

    <!-- Campos siempre visibles -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label for="reporte_nombre" class="form-label">Nombre del reporte <span class="text-danger">*</span></label>
            <input type="text" name="name" id="reporte_nombre" class="form-control" maxlength="255" required placeholder="Ej: Reporte de usuarios activos" value="{{ old('name', $reporte->name ?? '') }}">
        </div>
        <div class="col-md-6">
            <label for="modulo_id" class="form-label">Módulo/Gerencia <span class="text-danger">*</span></label>
            <select name="modulo_id" id="modulo_id" class="form-select form-control select2" required>
                <option value="">-- Selecciona --</option>
                @foreach($modulos as $modulo)
                    <option value="{{ $modulo->id }}" {{ old('modulo_id', $reporte->modulo_id ?? '') == $modulo->id ? 'selected' : '' }}>{{ $modulo->name }} @if($modulo->gerencia) ({{ $modulo->gerencia }}) @endif</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Panel SQL Personalizado -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-lg border-0 p-4">
                <div class="card-header d-flex align-items-center bg-dark text-white" style="border-radius: 1rem 1rem 0 0; min-height: 56px;">
                    <h6 class="mb-0"><i class="bi bi-code-slash me-2"></i>SQL Personalizado</h6>
                </div>
                <div class="card-body">
                    <label for="custom_sql" class="form-label fw-bold">Consulta SQL <span class="text-danger">*</span></label>
                    <div class="position-relative sql-editor-container">
                        <textarea name="custom_sql" id="custom_sql" class="form-control font-monospace" rows="7" placeholder="Escribe aquí tu consulta SQL...">{{ old('custom_sql', $reporte->custom_sql ?? '') }}</textarea>
                        <div id="sql-highlight" class="position-absolute" style="top: 0; left: 0; right: 0; bottom: 0; pointer-events: none; z-index: 1; background: transparent; font-family: 'Courier New', monospace; font-size: 14px; line-height: 1.4; padding: 0.375rem 0.75rem; overflow: hidden;"></div>
                    </div>
                    <small class="text-muted">Solo se permiten consultas SELECT. Puedes usar parámetros tipo <code>:param</code> para filtros dinámicos.</small>
                    
                 
                    
                    <!-- Contenedor para parámetros dinámicos -->
                    <div id="sql-params-container" class="mt-3">
                        <!-- Aquí se renderizarán los parámetros dinámicamente -->
                    </div>
                    
                    <div class="mt-3">
                        <label for="sql_description" class="form-label">Descripción (opcional)</label>
                        <textarea name="sql_description" id="sql_description" class="form-control" rows="2" placeholder="Descripción del propósito del SQL...">{{ old('sql_description', $reporte->sql_description ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

                        <!-- Estilos para resaltado de sintaxis SQL -->
                        <link rel="stylesheet" href="/css/sql-highlight.css">
                        <button type="submit" class="btn btn-primary">{{ $method === 'PUT' ? 'Actualizar' : 'Guardar' }} Reporte</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Datos necesarios para el generador SQL
@if(isset($reporte) && $reporte->id)
    window.existingSqlParameters = @json($reporte->sql_parameters ?? []);
@else
    window.existingSqlParameters = [];
@endif


// Cargar scripts necesarios para SQL personalizado
document.addEventListener('DOMContentLoaded', function() {
    // Cargar scripts de parámetros SQL
    const scripts = [
        '/js/modules/reporte-sql-highlight.js',
        '/js/modules/reporte-sql-params.js'
    ];
    
    let loadedScripts = 0;
    const totalScripts = scripts.length;
    
    
    scripts.forEach((script, index) => {
       
        const scriptElement = document.createElement('script');
        scriptElement.src = script;
        scriptElement.onload = function() {
            loadedScripts++;
            if (loadedScripts === totalScripts) {
                // Inicializar módulos
                if (typeof ReporteSQLHighlight !== 'undefined') {
                    ReporteSQLHighlight.init();
                }
                if (typeof ReporteSQLParams !== 'undefined') {
                    ReporteSQLParams.init();
                }
            }
        };
        scriptElement.onerror = function() {
            console.error(`❌ Error cargando script: ${script}`);
        };
        document.head.appendChild(scriptElement);
    });
});
</script> 