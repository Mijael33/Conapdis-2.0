<form id="reporteForm" method="POST" action="{{ $action }}">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif
    <input type="hidden" name="selected_columns" id="selected_columns_json">
    <input type="hidden" name="selected_joins" id="selected_joins_json">
    <input type="hidden" name="default_filters" id="default_filters_json">
    <input type="hidden" name="default_sort_by" id="default_sort_by_json">

      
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
    <div class="row mb-4">
      <div class="col-12">
        <!-- Panel de selección de tabla principal (card independiente) -->
        <div class="card shadow-lg border-0 p-4" style="background: linear-gradient(90deg, #e3f2fd 0%, #e8f5e9 100%);">
          <div class="card-header d-flex align-items-center" style="background: #1976d2; border-radius: 1rem 1rem 0 0; min-height: 56px;">
            <h6 class="mb-0 me-auto text-white" style="font-weight: 600;"><i class="bi bi-table me-2"></i>Selecciona la tabla principal</h6>
          </div>
          <div class="card-body py-3">
            <div class="row mb-0">
              <div class="col-md-6">
                <label for="main_table" class="form-label">Tabla principal:</label>
                <select name="main_table" id="main_table" class="form-select select2" required>
                    <option value="">-- Selecciona --</option>
                    @foreach($tablasPrincipales as $tabla)
                        <option value="{{ is_array($tabla) ? $tabla['nombre_tabla'] : (is_object($tabla) ? $tabla->nombre_tabla : $tabla) }}" {{ old('main_table', $reporte->main_table ?? '') == (is_array($tabla) ? $tabla['nombre_tabla'] : (is_object($tabla) ? $tabla->nombre_tabla : $tabla)) ? 'selected' : '' }}>
                            {{ is_array($tabla) ? $tabla['nombre_tabla'] : (is_object($tabla) ? $tabla->nombre_tabla : $tabla) }}
                        </option>
                    @endforeach
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-12">
        <!-- Panel de Filtros por defecto (card independiente) -->
        <div class="card shadow-lg border-0 p-4">
          <div class="card-header d-flex align-items-center" style="background: #02b4d1 !important; border-radius: 1rem 1rem 0 0; min-height: 56px;">
            <h6 class="mb-0 text-white"><i class="bi bi-funnel me-2"></i>Filtros por defecto</h6>
            <button type="button" class="btn btn-sm btn-light ms-auto" id="addFiltroBtn" aria-label="Añadir filtro"><i class="bi bi-plus" style="color: #02b4d1 !important;"></i> Añadir filtro</button>
          </div>
          <div class="card-body p-3" id="filtrosContainer">
            <!-- Aquí se agregan los filtros dinámicamente -->
          </div>
        </div>
      </div>
    </div>

    <div class="row mb-4">
      <div class="col-12">
        <!-- Panel de Ordenamiento por defecto (card independiente) -->
        <div class="card shadow-lg border-0 p-4">
          <div class="card-header d-flex align-items-center" style="background: #6d4c41 !important; border-radius: 1rem 1rem 0 0; min-height: 56px;">
            <h6 class="mb-0 text-white"><i class="bi bi-sort-alpha-down me-2"></i>Orden por defecto</h6>
            <button type="button" class="btn btn-sm btn-light ms-auto" id="addOrdenBtn" aria-label="Añadir orden"><i class="bi bi-plus" style="color: #6d4c41 !important;"></i> Añadir orden</button>
          </div>
          <div class="card-body p-3" id="ordenContainer">
            <!-- Aquí se agregan los ordenamientos dinámicamente -->
          </div>
        </div>
      </div>
    </div>

     <!-- Aquí va el resto del generador de campos, relaciones, etc. Puedes copiar el contenido de tu formulario actual aquí -->
    <div class="row mb-3">
      <div class="col-md-7">
        <div id="camposSeleccionados">
          <div class="card mb-3 shadow border-0" style="background: linear-gradient(90deg, #f1f8e9 0%, #e8f5e9 100%);">
            <div class="card-header d-flex align-items-center" style="background: #43a047; border-radius: 1rem 1rem 0 0; min-height: 56px;">
              <h6 class="mb-0 me-auto text-white" style="font-weight: 600;"><i class="bi bi-list-check me-2"></i>Campos a mostrar</h6>
              <input type="text" class="form-control form-control-sm w-auto ms-3 me-1" id="campoSearch" placeholder="Buscar campo..." style="min-width: 180px; border-radius: 0.5rem; border: 1px solid #c8e6c9;">
              <button type="button" class="btn btn-white btn-sm ms-2 me-1 border" id="selectAllCampos" style="border-radius: 0.5rem; background: #fff;"><i class="bi bi-check2-all text-success"></i> <span class="d-none d-md-inline">Todos</span></button>
              <button type="button" class="btn btn-white btn-sm border" id="deselectAllCampos" style="border-radius: 0.5rem; background: #fff;"><i class="bi bi-x-lg text-danger"></i> <span class="d-none d-md-inline">Ninguno</span></button>
            </div>
            <div class="card-body p-0" style="max-height: 260px; overflow-y: auto;">
              <ul class="list-group list-group-flush" id="campos-list" style="background: transparent;">
                <li class="list-group-item text-muted bg-transparent"><small>Selecciona una tabla principal para ver los campos disponibles.</small></li>
              </ul>
            </div>
          </div>
          <!-- Acordeón de tablas relacionadas -->
          <div class="accordion mt-2" id="relacionesAccordion">
            <!-- Aquí se insertarán dinámicamente las tablas relacionadas y sus campos -->
          </div>
        </div>
      </div>
      <div class="col-md-5">
        <div id="camposReporte">
          <div class="card mb-3 shadow border-0" style="background: linear-gradient(90deg, #fffde7 0%, #e1f5fe 100%);">
            <div class="card-header d-flex align-items-center" style="background: #ffa000; border-radius: 1rem 1rem 0 0; min-height: 56px;">
              <h6 class="mb-0 me-auto text-white" style="font-weight: 600;"><i class="bi bi-eye me-2"></i>Campos del reporte</h6>
            </div>
            <div class="card-body p-0" style="min-height: 80px; max-height: 260px; overflow-y: auto;">
              <ul class="list-group list-group-flush" id="campos-reporte-list" style="background: transparent;">
                <li class="list-group-item text-muted bg-transparent"><small>No hay campos seleccionados.</small></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Visualización moderna de JOINs activos -->
    <div id="joins-container" class="joins-container mb-3"></div>

    <!-- Overlay de loading para el generador de reportes -->
    <link rel="stylesheet" href="/css/reporte-overloading.css">
    <div id="reporteOverlayLoading" style="display:none;">
      <div class="text-center w-100">
        <div class="spinner-border" role="status"></div>
        <div class="loading-text">Cargando campos y relaciones...</div>
      </div>
    </div>

    <button type="button" class="btn btn-secondary" id="verSqlBtn" data-bs-toggle="modal" data-bs-target="#sqlModal">
        <i class="fa fa-code"></i> Ver SQL
    </button>

    <!-- Modal para mostrar el SQL generado -->
    <div class="modal fade" id="sqlModal" tabindex="-1" aria-labelledby="sqlModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="sqlModalLabel"><i class="fa fa-code me-2"></i>SQL generado</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body bg-light position-relative">
            <div class="d-flex justify-content-end align-items-center mb-2" style="position:relative; z-index:10;">
              <button type="button" id="copySqlBtn" class="btn btn-outline-secondary btn-sm shadow-none" title="Copiar SQL al portapapeles" style="background:transparent;">
                <i class="bi bi-clipboard" style="font-size:1.3em; color:#222; filter: brightness(0.7);"></i>
              </button>
            </div>
            <style>
              #sqlPreview code.language-sql {
                color: #fff !important;
                background: none !important;
                text-shadow: none !important;
              }
              #sqlPreview {
                background: #23272e !important;
                color: #fff !important;
                border: 1px solid #222 !important;
              }
            </style>
            <pre id="sqlPreview" class="p-3 rounded border mt-2" style="font-size:1.1em; white-space:pre-wrap; min-height:120px; overflow-x:auto; background: #23272e !important; color: #fff !important; border: 1px solid #222 !important;"></pre>
            <script src="/js/prism-sql-autoload.js"></script>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
    <button type="submit" class="btn btn-primary">{{ $method === 'PUT' ? 'Actualizar' : 'Guardar' }} Reporte</button>
</form>

<script>
// Inicializar datos para edición
@if(isset($reporte) && $reporte->id)
    window.selectedColumns = @json($reporte->selected_columns ?? []);
    window.defaultFilters = @json($reporte->default_filters ?? []);
    window.defaultSortBy = @json($reporte->default_sort_by ?? []);
@else
    window.selectedColumns = [];
    window.defaultFilters = [];
    window.defaultSortBy = [];
@endif

// Datos necesarios para el generador
window.camposPorTabla = @json($camposPorTabla ?? []);
window.relaciones = @json($relaciones ?? []);
</script>
