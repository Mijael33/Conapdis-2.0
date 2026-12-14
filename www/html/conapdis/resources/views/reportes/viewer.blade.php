@extends('layout.default')

<style>
    .report-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        border-radius: 15px;
        overflow: hidden;
    }
    .report-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
    }
    .report-card.selected {
        border: 2px solid #4caf50;
        box-shadow: 0 8px 25px rgba(76,175,80,0.3);
    }
    .report-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 1.5rem;
    }
    .filter-panel {
        background: #f8f9fa;
        border-radius: 10px;
        border: 1px solid #e9ecef;
    }
    .table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    .export-buttons {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }
    .btn-export {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    .btn-export:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .loading-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 9999;
    }
    .loading-spinner {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: white;
    }
    .stats-card {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
    }
    .pagination-wrapper {
        display: flex;
        justify-content: between;
        align-items: center;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 0 0 15px 15px;
    }
    .data-table {
        font-size: 0.9rem;
    }
    .data-table th {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        font-weight: 600;
        border: none;
        padding: 12px 8px;
    }
    .data-table td {
        padding: 10px 8px;
        border-bottom: 1px solid #e9ecef;
        vertical-align: middle;
    }
    .data-table tbody tr:hover {
        background-color: #f1f3f4;
    }
</style>

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="report-header">
                <h1 class="mb-0"><i class="fas fa-chart-bar me-3"></i>Centro de Reportes</h1>
                <p class="mb-0 opacity-80">Selecciona y visualiza reportes dinámicos de manera interactiva</p>
            </div>
        </div>
    </div>

    <!-- Filtro de Módulos -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <label for="moduloFilter" class="form-label fw-bold">
                        <i class="fas fa-filter me-2"></i>Filtrar por Módulo
                    </label>
                    <select class="form-select" id="moduloFilter">
                        <option value="">Todos los módulos</option>
                        @foreach($modulos as $modulo)
                            <option value="{{ $modulo->id }}">{{ $modulo->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="stats-card">
                <div class="row text-center">
                    <div class="col-4">
                        <h3 class="mb-1">{{ $reportes->count() }}</h3>
                        <small>Reportes Disponibles</small>
                    </div>
                    <div class="col-4">
                        <h3 class="mb-1" id="totalRecords">0</h3>
                        <small>Registros Totales</small>
                    </div>
                    <div class="col-4">
                        <h3 class="mb-1" id="currentPage">0</h3>
                        <small>Página Actual</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid de Reportes -->
    <div class="row mb-4" id="reportesGrid">
        @foreach($reportes as $reporte)
        <div class="col-lg-4 col-md-6 mb-3 reporte-item" data-modulo="{{ $reporte->modulo_id }}">
            <div class="card report-card h-100" data-reporte-id="{{ $reporte->id }}" role="button">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-1 fw-bold">{{ $reporte->name }}</h6>
                    <small class="opacity-80">{{ $reporte->modulo->name ?? 'Sin módulo' }}</small>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">{{ $reporte->description ?? 'Reporte dinámico basado en ' . $reporte->main_table }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-info">{{ $reporte->main_table }}</span>
                        <small class="text-muted">{{ count($reporte->selected_columns ?? []) }} columnas</small>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 text-center">
                    <button class="btn btn-primary btn-sm select-report" data-id="{{ $reporte->id }}">
                        <i class="fas fa-play me-2"></i>Ejecutar Reporte
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Panel de Filtros Dinámicos -->
    <div class="row mb-4" id="filtersSection" style="display: none;">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0"><i class="fas fa-sliders-h me-2"></i>Filtros Dinámicos</h6>
                </div>
                <div class="card-body filter-panel" id="dynamicFilters">
                    <!-- Los filtros se generarán dinámicamente aquí -->
                </div>
            </div>
        </div>
    </div>

    <!-- Botones de Exportación y Acciones -->
    <div class="row mb-3" id="actionsSection" style="display: none;">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div class="export-buttons">
                    <button class="btn btn-success btn-export" id="exportExcel">
                        <i class="fas fa-file-excel"></i>Exportar Excel
                    </button>
                    <button class="btn btn-danger btn-export" id="exportPdf">
                        <i class="fas fa-file-pdf"></i>Exportar PDF
                    </button>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <label for="recordsPerPage" class="form-label mb-0">Registros por página:</label>
                    <select class="form-select form-select-sm" id="recordsPerPage" style="width: auto;">
                        <option value="25">25</option>
                        <option value="50" selected>50</option>
                        <option value="100">100</option>
                        <option value="200">200</option>
                    </select>
                    <button class="btn btn-primary btn-sm" id="refreshData">
                        <i class="fas fa-sync me-2"></i>Actualizar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Resultados -->
    <div class="row" id="resultsSection" style="display: none;">
        <div class="col-12">
            <div class="table-container">
                <div class="table-responsive">
                    <table class="table table-striped data-table mb-0" id="dataTable">
                        <thead id="tableHeader">
                            <!-- Las columnas se generarán dinámicamente -->
                        </thead>
                        <tbody id="tableBody">
                            <!-- Los datos se cargarán dinámicamente -->
                        </tbody>
                    </table>
                </div>
                <div class="pagination-wrapper">
                    <div class="d-flex align-items-center">
                        <span class="text-muted" id="paginationInfo">Mostrando 0 de 0 registros</span>
                    </div>
                    <nav>
                        <ul class="pagination pagination-sm mb-0" id="pagination">
                            <!-- Paginación dinámica -->
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner">
        <div class="spinner-border spinner-border-lg text-light" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
        <div class="mt-3">
            <h5>Procesando reporte...</h5>
            <p class="mb-0">Por favor espera mientras se cargan los datos</p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let currentReportId = null;
let currentReport = null;
let currentPage = 1;
let currentFilters = {};
let currentParameters = {};

$(document).ready(function() {
    // Configurar CSRF token para todas las peticiones AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    // Filtro por módulo
    $('#moduloFilter').on('change', function() {
        const moduloId = $(this).val();
        $('.reporte-item').show();
        
        if (moduloId) {
            $('.reporte-item').each(function() {
                if ($(this).data('modulo') != moduloId) {
                    $(this).hide();
                }
            });
        }
    });

    // Selección de reporte
    $('.select-report').on('click', function(e) {
        e.stopPropagation();
        const reporteId = $(this).data('id');
        selectReport(reporteId);
    });

    // Click en card de reporte
    $('.report-card').on('click', function() {
        const reporteId = $(this).data('reporte-id');
        selectReport(reporteId);
    });

    // Botón de refrescar
    $('#refreshData').on('click', function() {
        if (currentReportId) {
            loadReportData(currentReportId, 1);
        }
    });

    // Cambio de registros por página
    $('#recordsPerPage').on('change', function() {
        if (currentReportId) {
            loadReportData(currentReportId, 1);
        }
    });

    // Exportación Excel
    $('#exportExcel').on('click', function() {
        if (currentReportId) {
            exportReport('excel');
        }
    });

    // Exportación PDF
    $('#exportPdf').on('click', function() {
        if (currentReportId) {
            exportReport('pdf');
        }
    });
});

function selectReport(reporteId) {
    currentReportId = reporteId;
    currentReport = null;
    
    // Actualizar UI
    $('.report-card').removeClass('selected');
    $(`.report-card[data-reporte-id="${reporteId}"]`).addClass('selected');
    
    // Mostrar secciones
    $('#filtersSection, #actionsSection, #resultsSection').show();

    // Primero cargar definición del reporte (para renderizar parámetros SQL antes de ejecutar)
    $('#dynamicFilters').html('<div class="text-center"><i class="fas fa-spinner fa-spin me-2"></i>Cargando configuración del reporte...</div>');
    $.ajax({
        url: `/reportes/${reporteId}`,
        method: 'GET',
        success: function(response) {
            let shouldAutoRun = true;
            const reportDef = (response && response.report) ? response.report : ((response && response.data) ? response.data : null);
            if (reportDef) {
                currentReport = reportDef;

                // Para reportes SQL: mostrar parámetros (y defaults) antes de ejecutar
                if (currentReport.is_sql && currentReport.sql_parameters && currentReport.sql_parameters.length > 0) {
                    generateReportSpecificFilters(currentReport, []);

                    // Si hay parámetros requeridos sin default, esperar a que el usuario los ingrese
                    const missingRequiredDefaults = currentReport.sql_parameters
                        .filter(p => p && p.required)
                        .filter(p => p.default_value === undefined || p.default_value === null || String(p.default_value).trim() === '')
                        .map(p => p.name);
                    if (missingRequiredDefaults.length > 0) {
                        shouldAutoRun = false;
                        showInfo(
                            `Ingrese los parámetros requeridos: ${missingRequiredDefaults.join(', ')}`,
                        );
                    }
                } else {
                    // Para visuales u otros: aún no tenemos columnas, mostrar mensaje.
                    $('#dynamicFilters').html('<p class="text-muted">Puedes ejecutar el reporte para ver filtros disponibles.</p>');
                }
            }

            // Ejecutar el reporte (si es SQL, se ejecutará con defaults si existen)
            if (shouldAutoRun) {
                loadReportData(reporteId, 1);
            }
        },
        error: function() {
            // Si falla obtener la definición, ejecutar igual (comportamiento actual)
            loadReportData(reporteId, 1);
        }
    });
}

function normalizeDateDefault(value) {
    if (!value) return '';
    const v = String(value).trim();
    // YYYY-MM-DD
    if (/^\d{4}-\d{2}-\d{2}$/.test(v)) return v;
    // DD-MM-YYYY o DD/MM/YYYY
    const m = v.match(/^(\d{2})[-\/](\d{2})[-\/](\d{4})$/);
    if (m) return `${m[3]}-${m[2]}-${m[1]}`;
    return '';
}

function loadReportData(reporteId, page = 1) {
    currentPage = page;
    const limit = $('#recordsPerPage').val();
    const offset = (page - 1) * limit;
    
    showLoading(true);
    
    // Recoger filtros dinámicos avanzados
    const filters = {};
    const parameters = {};
    
    $('#dynamicFilters .filter-container').each(function() {
        const field = $(this).data('field');
        const filterType = $(this).data('filter-type');
        
        let value = null;
        
        switch (filterType) {
            case 'daterange':
                const startDate = $(this).find('.date-start').val();
                const endDate = $(this).find('.date-end').val();
                if (startDate || endDate) {
                    value = { start: startDate, end: endDate, type: 'daterange' };
                }
                break;
                
            case 'numberrange':
                const minValue = $(this).find('.number-min').val();
                const maxValue = $(this).find('.number-max').val();
                if (minValue || maxValue) {
                    value = { min: minValue, max: maxValue, type: 'numberrange' };
                }
                break;
                
            case 'saved':
                const operator = $(this).find('.filter-operator').val();
                const inputValue = $(this).find('.filter-input').val();
                if (inputValue) {
                    value = { operator: operator, value: inputValue };
                }
                break;
                
            case 'date':
            case 'number':
            case 'boolean':
            case 'text':
            default:
                inputValue = $(this).find('.filter-input').val();
                if (inputValue) {
                    // Para parámetros SQL, usar el objeto parameters
                    if (filterType === 'date' || filterType === 'number' || filterType === 'boolean' || filterType === 'text') {
                        parameters[field] = inputValue;
                    } else {
                        filters[field] = inputValue;
                    }
                }
                break;
        }
        
        if (value && filterType !== 'date' && filterType !== 'number' && filterType !== 'boolean' && filterType !== 'text') {
            filters[field] = value;
        }
    });
    
    currentFilters = filters;
    currentParameters = parameters;
    
    $.ajax({
        url: `/reportes/${reporteId}/run`,
        method: 'POST',
        data: {
            filters: filters,
            parameters: parameters,
            limit: limit,
            offset: offset
        },
        success: function(response) {
            if (response.success) {
                // Debug: Mostrar información de debugging del backend
                if (response.debug_info) {
                    console.log('🔍 Debug Info del Backend:');
                    console.log('- Campos en primera fila:', response.debug_info.first_row_keys);
                    console.log('- Campos esperados:', response.debug_info.expected_fields);
                    console.log('- SQL generado:', response.generated_sql);
                }
                
                renderTable(response.data, response.columns);
                renderPagination(response.pagination);
                updateStats(response.pagination);
                generateDynamicFilters(response.columns);
                
                // Mostrar notificación de éxito
                showSuccess(`Reporte cargado exitosamente. ${response.pagination.total} registros encontrados.`);
            } else {
                let errorMessage = 'Error al cargar el reporte: ' + response.errors.join(', ');
                if (response.debug_sql) {
                    errorMessage += '\n\nSQL Debug:\n' + response.debug_sql;
                }
                showError(errorMessage);
            }
        },
        error: function(xhr) {
            console.error('Error AJAX:', xhr);
            let errorMessage = 'Error de conexión. Por favor intenta nuevamente.';
            
            if (xhr.status === 419) {
                errorMessage = 'Sesión expirada. Por favor recarga la página.';
            } else if (xhr.status === 403) {
                errorMessage = 'No tienes permisos para ejecutar este reporte.';
            } else if (xhr.status === 500) {
                errorMessage = 'Error interno del servidor. Contacta al administrador.';
            } else if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            }
            
            showError(errorMessage);
        },
        complete: function() {
            showLoading(false);
        }
    });
}

function renderTable(data, columns) {
    // Debug: Log para inspeccionar la estructura de datos
    console.log('📊 Debug renderTable:');
    console.log('- Columns:', columns);
    console.log('- Data (primera fila):', data[0]);
    console.log('- Campos disponibles en data[0]:', data[0] ? Object.keys(data[0]) : 'No data');
    
    // Debug específico para títulos
    console.log('🏷️ Debug Títulos de Columnas:');
    columns.forEach((col, index) => {
        console.log(`  [${index}] field: "${col.field}" | title: "${col.title}" | title isEmpty: ${!col.title || col.title.trim() === ''}`);
    });
    
    let headerHtml = '<tr>';
    columns.forEach(col => {
        const title = col.title || col.field || 'Sin título';
        headerHtml += `<th>${title}</th>`;
        
        // Debug adicional si el título está vacío
        if (!col.title || col.title.trim() === '') {
            console.warn(`⚠️ Título vacío para campo: ${col.field}`);
        }
    });
    headerHtml += '</tr>';
    
    console.log('🗂️ HTML de headers generado:', headerHtml);
    $('#tableHeader').html(headerHtml);
    
    let bodyHtml = '';
    data.forEach((row, rowIndex) => {
        bodyHtml += '<tr>';
        columns.forEach((col, colIndex) => {
            const value = row[col.field] || '';
            
            // Debug: Log para la primera fila
            if (rowIndex === 0) {
                console.log(`- Campo '${col.field}' -> Valor: '${value}' (existe: ${col.field in row})`);
            }
            
            bodyHtml += `<td>${escapeHtml(value)}</td>`;
        });
        bodyHtml += '</tr>';
    });
    
    $('#tableBody').html(bodyHtml);
    
    // Si la tabla está vacía, intentar renderizado alternativo
    if (bodyHtml.trim() === '' || !bodyHtml.includes('<td>')) {
        console.warn('⚠️ Tabla vacía detectada, intentando renderizado alternativo...');
        renderTableAlternative(data, columns);
    }
}

function renderTableAlternative(data, columns) {
    console.log('🔄 Intentando renderizado alternativo...');
    
    if (!data || data.length === 0) {
        $('#tableBody').html('<tr><td colspan="100%" class="text-center text-muted">No hay datos para mostrar</td></tr>');
        return;
    }
    
    // Método alternativo: usar todas las propiedades disponibles del primer objeto
    const firstRow = data[0];
    const availableFields = Object.keys(firstRow);
    console.log('📋 Campos disponibles:', availableFields);
    
    // Recrear headers con campos disponibles
    let headerHtml = '<tr>';
    availableFields.forEach(field => {
        const title = field.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        headerHtml += `<th>${title}</th>`;
    });
    headerHtml += '</tr>';
    $('#tableHeader').html(headerHtml);
    
    // Renderizar datos usando campos disponibles
    let bodyHtml = '';
    data.forEach(row => {
        bodyHtml += '<tr>';
        availableFields.forEach(field => {
            const value = row[field] || '';
            bodyHtml += `<td>${escapeHtml(value)}</td>`;
        });
        bodyHtml += '</tr>';
    });
    
    $('#tableBody').html(bodyHtml);
    console.log('✅ Renderizado alternativo aplicado');
}

function renderPagination(pagination) {
    const totalPages = pagination.pages;
    let paginationHtml = '';
    
    // Botón anterior
    if (currentPage > 1) {
        paginationHtml += `<li class="page-item"><a class="page-link" href="#" onclick="loadReportData(${currentReportId}, ${currentPage - 1})">Anterior</a></li>`;
    }
    
    // Números de página
    const startPage = Math.max(1, currentPage - 2);
    const endPage = Math.min(totalPages, currentPage + 2);
    
    for (let i = startPage; i <= endPage; i++) {
        const active = i === currentPage ? 'active' : '';
        paginationHtml += `<li class="page-item ${active}"><a class="page-link" href="#" onclick="loadReportData(${currentReportId}, ${i})">${i}</a></li>`;
    }
    
    // Botón siguiente
    if (currentPage < totalPages) {
        paginationHtml += `<li class="page-item"><a class="page-link" href="#" onclick="loadReportData(${currentReportId}, ${currentPage + 1})">Siguiente</a></li>`;
    }
    
    $('#pagination').html(paginationHtml);
    
    // Info de paginación
    const start = (currentPage - 1) * $('#recordsPerPage').val() + 1;
    const end = Math.min(currentPage * $('#recordsPerPage').val(), pagination.total);
    $('#paginationInfo').text(`Mostrando ${start} - ${end} de ${pagination.total} registros`);
}

function generateDynamicFilters(columns) {
    // Si no hay columnas, no generar filtros
    if (!columns || columns.length === 0) {
        $('#dynamicFilters').html('<p class="text-muted">No hay filtros disponibles.</p>');
        return;
    }
    
    // Mostrar mensaje de carga
    $('#dynamicFilters').html('<div class="text-center"><i class="fas fa-spinner fa-spin me-2"></i>Generando filtros específicos del reporte...</div>');
    
    // Obtener información del reporte para mostrar solo los filtros guardados
    $.ajax({
        url: `/reportes/${currentReportId}`,
        method: 'GET',
        success: function(response) {
            const reportDef = (response && response.report) ? response.report : ((response && response.data) ? response.data : null);
            if (reportDef) {
                generateReportSpecificFilters(reportDef, columns);
            } else {
                generateBasicFilters(columns);
            }
        },
        error: function() {
            console.warn('Error obteniendo información del reporte, usando filtros básicos');
            generateBasicFilters(columns);
        }
    });
}

function generateReportSpecificFilters(report, columns) {
    let filtersHtml = '<div class="row">';

    // Normalizar estructuras que pueden venir como JSON string
    if (report && typeof report.sql_parameters === 'string') {
        try { report.sql_parameters = JSON.parse(report.sql_parameters); } catch (e) { /* ignore */ }
    }
    if (report && typeof report.default_filters === 'string') {
        try { report.default_filters = JSON.parse(report.default_filters); } catch (e) { /* ignore */ }
    }
    
    // Si es un reporte SQL personalizado, mostrar parámetros dinámicos
    if (report.is_sql && report.sql_parameters && report.sql_parameters.length > 0) {
        filtersHtml += generateSQLParameterFilters(report.sql_parameters);
    } else if (report.default_filters && report.default_filters.length > 0) {
        // Si es un reporte visual, mostrar los filtros guardados
        filtersHtml += generateSavedFilters(report.default_filters, columns);
    } else {
        // Si no hay filtros guardados, mostrar mensaje
        $('#dynamicFilters').html('<p class="text-muted">Este reporte no tiene filtros configurados.</p>');
        return;
    }
    
    filtersHtml += generateFilterActions();
    filtersHtml += '</div>';
    
    $('#dynamicFilters').html(filtersHtml);
    
    // Inicializar date pickers si existen
    initializeDatePickers();
}

function generateSQLParameterFilters(parameters) {
    let filtersHtml = '';
    
    parameters.forEach(param => {
        const fieldId = `param_${param.name}`;
        const displayName = param.description || param.name.replace(/_/g, ' ').toUpperCase();
        const defaultValue = (param.default_value !== undefined && param.default_value !== null) ? String(param.default_value) : '';
        
        switch (param.type) {
            case 'date':
                const dateDefault = normalizeDateDefault(defaultValue);
                filtersHtml += `
                    <div class="col-md-4 mb-3">
                        <div class="filter-container" data-field="${param.name}" data-filter-type="date">
                            <label class="form-label fw-bold">
                                <i class="fas fa-calendar me-1 text-primary"></i>${displayName}
                                ${param.required ? '<span class="text-danger">*</span>' : ''}
                            </label>
                            <input type="date" class="form-control filter-input" id="${fieldId}" 
                                   value="${dateDefault}" ${param.required ? 'required' : ''}>
                            <small class="text-muted">${param.description || 'Fecha requerida'}</small>
                        </div>
                    </div>
                `;
                break;
                
            case 'number':
                filtersHtml += `
                    <div class="col-md-4 mb-3">
                        <div class="filter-container" data-field="${param.name}" data-filter-type="number">
                            <label class="form-label fw-bold">
                                <i class="fas fa-hashtag me-1 text-info"></i>${displayName}
                                ${param.required ? '<span class="text-danger">*</span>' : ''}
                            </label>
                            <input type="number" class="form-control filter-input" id="${fieldId}" 
                                   value="${escapeHtml(defaultValue)}" ${param.required ? 'required' : ''}>
                            <small class="text-muted">${param.description || 'Número requerido'}</small>
                        </div>
                    </div>
                `;
                break;
                
            case 'boolean':
                const boolDefault = (defaultValue === '1' || defaultValue === 'true') ? '1' : ((defaultValue === '0' || defaultValue === 'false') ? '0' : '');
                filtersHtml += `
                    <div class="col-md-4 mb-3">
                        <div class="filter-container" data-field="${param.name}" data-filter-type="boolean">
                            <label class="form-label fw-bold">
                                <i class="fas fa-toggle-on me-1 text-success"></i>${displayName}
                                ${param.required ? '<span class="text-danger">*</span>' : ''}
                            </label>
                            <select class="form-select filter-input" id="${fieldId}" ${param.required ? 'required' : ''}>
                                <option value="">Seleccionar...</option>
                                <option value="1" ${boolDefault === '1' ? 'selected' : ''}>Sí / Activo</option>
                                <option value="0" ${boolDefault === '0' ? 'selected' : ''}>No / Inactivo</option>
                            </select>
                            <small class="text-muted">${param.description || 'Estado requerido'}</small>
                        </div>
                    </div>
                `;
                break;
                
            default:
                filtersHtml += `
                    <div class="col-md-4 mb-3">
                        <div class="filter-container" data-field="${param.name}" data-filter-type="text">
                            <label class="form-label fw-bold">
                                <i class="fas fa-font me-1 text-warning"></i>${displayName}
                                ${param.required ? '<span class="text-danger">*</span>' : ''}
                            </label>
                            <input type="text" class="form-control filter-input" id="${fieldId}" 
                                   value="${escapeHtml(defaultValue)}" ${param.required ? 'required' : ''}>
                            <small class="text-muted">${param.description || 'Texto requerido'}</small>
                        </div>
                    </div>
                `;
                break;
        }
    });
    
    return filtersHtml;
}

function generateSavedFilters(filters, columns) {
    let filtersHtml = '';
    
    filters.forEach(filter => {
        const fieldId = `filter_${filter.campo}`;
        const displayName = getFieldDisplayName(filter.campo, columns);
        const operatorOptions = generateOperatorOptions(filter.operador);
        
        filtersHtml += `
            <div class="col-md-4 mb-3">
                <div class="filter-container" data-field="${filter.campo}" data-filter-type="saved">
                    <label class="form-label fw-bold">
                        <i class="fas fa-filter me-1 text-primary"></i>${displayName}
                    </label>
                    <div class="row">
                        <div class="col-md-6">
                            <select class="form-select filter-operator" data-field="${filter.campo}">
                                ${operatorOptions}
                            </select>
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control filter-input" 
                                   data-field="${filter.campo}" 
                                   placeholder="Valor" 
                                   value="${filter.valor || ''}">
                        </div>
                    </div>
                    <small class="text-muted">Filtro guardado en el reporte</small>
                </div>
            </div>
        `;
    });
    
    return filtersHtml;
}

function getFieldDisplayName(field, columns) {
    // Buscar el nombre amigable en las columnas
    const column = columns.find(col => col.field === field);
    if (column && column.title) {
        return column.title;
    }
    
    // Si no se encuentra, generar un nombre amigable
    return field.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
}

function generateOperatorOptions(selectedOperator = '=') {
    const operators = {
        '=': 'Igual a',
        '!=': 'Diferente a',
        '>': 'Mayor que',
        '<': 'Menor que',
        '>=': 'Mayor o igual que',
        '<=': 'Menor o igual que',
        'LIKE': 'Contiene',
        'NOT LIKE': 'No contiene',
        'IS NULL': 'Es nulo',
        'IS NOT NULL': 'No es nulo',
        'IN': 'Está en lista',
        'NOT IN': 'No está en lista'
    };
    
    let options = '';
    Object.entries(operators).forEach(([value, label]) => {
        const selected = value === selectedOperator ? 'selected' : '';
        options += `<option value="${value}" ${selected}>${label}</option>`;
    });
    
    return options;
}

function generateFilterByType(column) {
    const fieldId = `filter_${column.field}`;
    
    switch (column.filter_type) {
        case 'select':
            return `
                <div class="col-md-4 mb-3">
                    <div class="filter-container" data-field="${column.field}" data-filter-type="select">
                        <label class="form-label fw-bold">
                            <i class="fas fa-list me-1 text-primary"></i>${column.title}
                        </label>
                        <select class="form-select filter-input" id="${fieldId}">
                            <option value="">Todos los valores</option>
                            <option value="loading" disabled>Cargando opciones...</option>
                        </select>
                        <small class="text-muted">Selecciona un valor específico</small>
                    </div>
                </div>
            `;
            
        case 'autocomplete':
            return `
                <div class="col-md-4 mb-3">
                    <div class="filter-container" data-field="${column.field}" data-filter-type="autocomplete">
                        <label class="form-label fw-bold">
                            <i class="fas fa-search me-1 text-info"></i>${column.title}
                        </label>
                        <input type="text" class="form-control filter-input" id="${fieldId}" 
                               placeholder="Buscar..." list="${fieldId}_list">
                        <datalist id="${fieldId}_list">
                            <!-- Se cargará dinámicamente -->
                        </datalist>
                        <small class="text-muted">Escribe para ver sugerencias</small>
                    </div>
                </div>
            `;
            
        case 'daterange':
            return `
                <div class="col-md-6 mb-3">
                    <div class="filter-container" data-field="${column.field}" data-filter-type="daterange">
                        <label class="form-label fw-bold">
                            <i class="fas fa-calendar me-1 text-warning"></i>${column.title}
                        </label>
                        <div class="row">
                            <div class="col-6">
                                <input type="date" class="form-control date-start" placeholder="Desde">
                                <small class="text-muted">Fecha inicial</small>
                            </div>
                            <div class="col-6">
                                <input type="date" class="form-control date-end" placeholder="Hasta">
                                <small class="text-muted">Fecha final</small>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
        case 'numberrange':
            return `
                <div class="col-md-6 mb-3">
                    <div class="filter-container" data-field="${column.field}" data-filter-type="numberrange">
                        <label class="form-label fw-bold">
                            <i class="fas fa-calculator me-1 text-success"></i>${column.title}
                        </label>
                        <div class="row">
                            <div class="col-6">
                                <input type="number" class="form-control number-min" placeholder="Mínimo">
                                <small class="text-muted">Valor mínimo</small>
                            </div>
                            <div class="col-6">
                                <input type="number" class="form-control number-max" placeholder="Máximo">
                                <small class="text-muted">Valor máximo</small>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
        default: // text
            return `
                <div class="col-md-4 mb-3">
                    <div class="filter-container" data-field="${column.field}" data-filter-type="text">
                        <label class="form-label fw-bold">
                            <i class="fas fa-font me-1 text-secondary"></i>${column.title}
                        </label>
                        <input type="text" class="form-control filter-input" id="${fieldId}" 
                               placeholder="Filtrar por ${column.title}">
                        <small class="text-muted">Búsqueda por texto</small>
                    </div>
                </div>
            `;
    }
}

function generateFilterActions() {
    return `
        <div class="col-12">
            <div class="border-top pt-3 mt-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <button class="btn btn-primary" onclick="loadReportData(${currentReportId}, 1)">
                            <i class="fas fa-search me-2"></i>Aplicar Filtros
                        </button>
                        <button class="btn btn-outline-secondary ms-2" onclick="clearSmartFilters()">
                            <i class="fas fa-times me-2"></i>Limpiar Todo
                        </button>
                    </div>
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-lightbulb me-1"></i>Los filtros se adaptan automáticamente al tipo de dato
                        </small>
                    </div>
                </div>
            </div>
        </div>
    `;
}

function loadUniqueValues(field, filterType) {
    $.ajax({
        url: `/reportes/${currentReportId}/values`,
        method: 'GET',
        data: { column: field, limit: 200 },
        success: function(response) {
            if (response.values && response.values.length > 0) {
                if (filterType === 'select') {
                    populateSelectOptions(field, response.values);
                } else if (filterType === 'autocomplete') {
                    populateDatalist(field, response.values);
                }
            }
        },
        error: function() {
            console.warn(`Error cargando valores únicos para ${field}`);
        }
    });
}

function populateSelectOptions(field, values) {
    const selectId = `filter_${field}`;
    const select = $(`#${selectId}`);
    
    // Limpiar opciones de carga
    select.find('option[value="loading"]').remove();
    
    // Agregar valores únicos
    values.forEach(value => {
        if (value !== null && value !== '') {
            select.append(`<option value="${escapeHtml(value)}">${escapeHtml(value)}</option>`);
        }
    });
    
    // Si hay demasiados valores, convertir a autocomplete
    if (values.length > 50) {
        convertToAutocomplete(field, values);
    }
}

function populateDatalist(field, values) {
    const datalistId = `filter_${field}_list`;
    const datalist = $(`#${datalistId}`);
    
    // Agregar valores únicos al datalist
    values.forEach(value => {
        if (value !== null && value !== '') {
            datalist.append(`<option value="${escapeHtml(value)}">`);
        }
    });
}

function convertToAutocomplete(field, values) {
    const fieldId = `filter_${field}`;
    const container = $(`#${fieldId}`).closest('.filter-container');
    const label = container.find('label').html();
    
    const newHtml = `
        <label class="form-label fw-bold">${label}</label>
        <input type="text" class="form-control filter-input" id="${fieldId}" 
               placeholder="Buscar..." list="${fieldId}_list">
        <datalist id="${fieldId}_list">
            ${values.map(v => `<option value="${escapeHtml(v)}">`).join('')}
        </datalist>
        <small class="text-muted">Demasiados valores - convertido a búsqueda</small>
    `;
    
    container.html(newHtml);
    container.attr('data-filter-type', 'autocomplete');
}

function generateBasicFilters(columns) {
    let filtersHtml = '<div class="row">';
    
    columns.forEach((col, index) => {
        if (col.filterable) {
            filtersHtml += `
                <div class="col-md-4 mb-3">
                    <div class="filter-container" data-field="${col.field}" data-filter-type="text">
                        <label class="form-label">${col.title}</label>
                        <input type="text" class="form-control filter-input" placeholder="Filtrar por ${col.title}">
                        <small class="text-muted">Filtro básico de texto</small>
                    </div>
                </div>
            `;
        }
    });
    
    filtersHtml += generateFilterActions();
    filtersHtml += '</div>';
    
    $('#dynamicFilters').html(filtersHtml);
}

function initializeDatePickers() {
    // Configurar comportamiento de date inputs
    $('.date-start, .date-end').on('change', function() {
        const container = $(this).closest('.filter-container');
        const startDate = container.find('.date-start').val();
        const endDate = container.find('.date-end').val();
        
        // Validar rango de fechas
        if (startDate && endDate && startDate > endDate) {
            showError('La fecha inicial no puede ser mayor que la fecha final');
            $(this).val('');
        }
    });
}

function clearSmartFilters() {
    $('#dynamicFilters .filter-input').val('');
    $('#dynamicFilters select').prop('selectedIndex', 0);
    $('#dynamicFilters .date-start, #dynamicFilters .date-end').val('');
    $('#dynamicFilters .number-min, #dynamicFilters .number-max').val('');
    loadReportData(currentReportId, 1);
}

function clearFilters() {
    $('#dynamicFilters .filter-input').val('');
    loadReportData(currentReportId, 1);
}

function updateStats(pagination) {
    $('#totalRecords').text(pagination.total.toLocaleString());
    $('#currentPage').text(currentPage);
}

function exportReport(format) {
    if (!currentReportId) return;
    
    const params = new URLSearchParams(currentFilters).toString();
    const url = `/reportes/${currentReportId}/export/${format}?${params}`;
    
    window.open(url, '_blank');
}

function showLoading(show) {
    if (show) {
        $('#loadingOverlay').fadeIn();
    } else {
        $('#loadingOverlay').fadeOut();
    }
}

function showError(message) {
    // Usar SweetAlert si está disponible, sino alert normal
    if (typeof Swal !== 'undefined') {
        // Si el mensaje contiene SQL, mostrarlo en HTML para mejor formato
        if (message.includes('SQL Debug:')) {
            Swal.fire({
                icon: 'error',
                title: 'Error en el Reporte',
                html: '<div style="text-align: left;">' + 
                      message.replace(/\n/g, '<br>').replace('SQL Debug:', '<strong>SQL Debug:</strong>') + 
                      '</div>',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Entendido',
                width: '800px'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: message,
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Entendido'
            });
        }
    } else {
        alert(message);
    }
}

function showSuccess(message) {
    // Usar SweetAlert si está disponible
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: message,
            timer: 3000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    } else {
        alert(message);
    }
}

function showInfo(message) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            icon: 'info',
            title: 'Información',
            text: message,
            timer: 4000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    } else {
        alert(message);
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
@endsection 