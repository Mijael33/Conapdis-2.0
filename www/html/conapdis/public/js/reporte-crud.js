// --- Estado centralizado y helpers ---
const ReporteState = {
    selectedColumns: [],
    defaultFilters: window.defaultFilters || [],
    defaultSortBy: window.defaultSortBy || [],
    get tabla() { return $('#main_table').val(); },
    get camposPorTabla() { return window.camposPorTabla || {}; },
    get relaciones() { return window.relaciones || {}; },
    getAllCamposOptions() {
        let opts = [];
        let tabla = this.tabla;
        
        // Si no hay tabla seleccionada, mostrar un mensaje o retornar array vacío
        if (!tabla) {
            console.log('⚠️ No hay tabla seleccionada para obtener campos');
            return [];
        }
        
        if(this.camposPorTabla && tabla && this.camposPorTabla[tabla]) {
            this.camposPorTabla[tabla].forEach(c => {
                opts.push({value: tabla+'.'+c, label: tabla+'.'+c});
            });
        }
        // Agrega campos de relaciones
        if(this.relaciones && this.relaciones[tabla]) {
            this.relaciones[tabla].forEach(rel => {
                let relTabla = rel.tabla_relacionada;
                if(this.camposPorTabla[relTabla]) {
                    this.camposPorTabla[relTabla].forEach(c => {
                        opts.push({value: relTabla+'.'+c, label: relTabla+'.'+c});
                    });
                }
            });
        }
        return opts;
    }
};


const OPERADORES = [
    {value: '=', label: '='},
    {value: '!=', label: '≠'},
    {value: '>', label: '>'},
    {value: '<', label: '<'},
    {value: '>=', label: '≥'},
    {value: '<=', label: '≤'},
    {value: 'LIKE', label: 'Contiene'},
    {value: 'NOT LIKE', label: 'No contiene'},
];

// --- SISTEMA ANTIGUO DE FILTROS (COMENTADO/ELIMINADO) ---
/*
function renderFiltros() {
    let container = $('#filtrosContainer');
    container.find('.filtro-row').remove();
    let filtros = ReporteState.defaultFilters;
    let campos = ReporteState.getAllCamposOptions();
    filtros.forEach((filtro, idx) => {
        let campoOpts = campos.map(opt => `<option value="${opt.value}" ${filtro.columna===opt.value?'selected':''}>${opt.label}</option>`).join('');
        let opOpts = OPERADORES.map(op => `<option value="${op.value}" ${filtro.operador===op.value?'selected':''}>${op.label}</option>`).join('');
        container.append(`
            <div class="row align-items-center mb-2 filtro-row">
                <div class="col-md-5">
                    <select class="form-select form-select-sm filtro-campo">${campoOpts}</select>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm filtro-operador">${opOpts}</select>
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control form-control-sm filtro-valor" value="${filtro.valor||''}" placeholder="Valor">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-link btn-sm quitar-filtro" title="Quitar"><i class="bi bi-x-circle" style="color: #e53935 !important;"></i></button>
                </div>
            </div>
        `);
    });
}

$('#filtrosContainer').on('click', '.quitar-filtro', function(){
    let idx = $(this).closest('.filtro-row').index();
    ReporteState.defaultFilters.splice(idx,1);
    window.defaultFilters = ReporteState.defaultFilters; // Sincronizar
    renderFiltros();
});
$('#filtrosContainer').on('change input', '.filtro-campo, .filtro-operador, .filtro-valor', function(){
    let rows = $('#filtrosContainer .filtro-row');
    ReporteState.defaultFilters = [];
    rows.each(function(){
        ReporteState.defaultFilters.push({
            columna: $(this).find('.filtro-campo').val(),
            operador: $(this).find('.filtro-operador').val(),
            valor: $(this).find('.filtro-valor').val()
        });
    });
    console.log('🔄 Filtros actualizados:', ReporteState.defaultFilters);
    window.defaultFilters = ReporteState.defaultFilters;
    renderFiltros();
});
*/

function renderOrden() {
    let container = $('#ordenContainer');
    container.find('.orden-row').remove();
    let ordenes = ReporteState.defaultSortBy;
    let campos = ReporteState.getAllCamposOptions();
    ordenes.forEach((orden, idx) => {
        let campoOpts = campos.map(opt => `<option value="${opt.value}" ${orden.columna===opt.value?'selected':''}>${opt.label}</option>`).join('');
        container.append(`
            <div class="row align-items-center mb-2 orden-row">
                <div class="col-md-7">
                    <select class="form-select form-select-sm orden-campo select2">${campoOpts}</select>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm orden-dir">
                        <option value="ASC" ${orden.direccion==='ASC'?'selected':''}>Ascendente</option>
                        <option value="DESC" ${orden.direccion==='DESC'?'selected':''}>Descendente</option>
                    </select>
                </div>
                <div class="col-md-2 text-end">
                    <button type="button" class="btn btn-link btn-sm quitar-orden" title="Quitar"><i class="bi bi-x-circle" style="color: #e53935 !important;"></i></button>
                </div>
            </div>
        `);
    });
    
    // Inicializar Select2 en los selects de orden
    setTimeout(() => {
        $('.orden-campo.select2').select2({
            placeholder: 'Selecciona campo...',
            allowClear: true,
            width: '100%'
        });
    }, 100);
}

// --- Eventos de filtros y orden ---
// --- COMENTAR EVENTOS ANTIGUOS DE FILTROS ---
/*
$('#addFiltroBtn').on('click', function(){
    ReporteState.defaultFilters.push({columna:'',operador:'=',valor:''});
    window.defaultFilters = ReporteState.defaultFilters; // Sincronizar
    renderFiltros();
});
*/
$('#filtrosContainer').on('click', '.quitar-filtro', function(){
    let idx = $(this).closest('.filtro-row').index();
    ReporteState.defaultFilters.splice(idx,1);
    window.defaultFilters = ReporteState.defaultFilters; // Sincronizar
    renderFiltrosSimple();
});
$('#filtrosContainer').on('change input', '.filtro-campo, .filtro-operador, .filtro-valor', function(){
    let rows = $('#filtrosContainer .filtro-row');
    ReporteState.defaultFilters = [];
    rows.each(function(){
        ReporteState.defaultFilters.push({
            columna: $(this).find('.filtro-campo').val(),
            operador: $(this).find('.filtro-operador').val(),
            valor: $(this).find('.filtro-valor').val()
        });
    });
    console.log('🔄 Filtros actualizados:', ReporteState.defaultFilters);
    // Sincronizar con variable global para compatibilidad
    window.defaultFilters = ReporteState.defaultFilters;
});

$('#addOrdenBtn').on('click', function(){
    ReporteState.defaultSortBy.push({columna:'',direccion:'ASC'});
    window.defaultSortBy = ReporteState.defaultSortBy; // Sincronizar
    renderOrden();
});
$('#ordenContainer').on('click', '.quitar-orden', function(){
    let idx = $(this).closest('.orden-row').index();
    ReporteState.defaultSortBy.splice(idx,1);
    window.defaultSortBy = ReporteState.defaultSortBy; // Sincronizar
    renderOrden();
});
$('#ordenContainer').on('change', '.orden-campo, .orden-dir', function(){
    let rows = $('#ordenContainer .orden-row');
    ReporteState.defaultSortBy = [];
    rows.each(function(){
        ReporteState.defaultSortBy.push({
            columna: $(this).find('.orden-campo').val(),
            direccion: $(this).find('.orden-dir').val()
        });
    });
    console.log('🔄 Órdenes actualizados:', ReporteState.defaultSortBy);
    // Sincronizar con variable global para compatibilidad
    window.defaultSortBy = ReporteState.defaultSortBy;
});

// --- Guardar joins automáticamente ---
function getJoinsSeleccionados() {
    let tabla = $('#main_table').val();
    let joins = [];
    let tablasJoin = {};
    // Solo agrega joins de relaciones con campos seleccionados
    $("#campos-list input[type='checkbox']:checked, .campo-checkbox-rel:checked").each(function() {
        let campo = $(this).val();
        if (campo.indexOf('.') > -1) {
            let partes = campo.split('.');
            let relTabla = partes[0];
            let rel = (window.relaciones && window.relaciones[tabla]) ? window.relaciones[tabla].find(r => r.tabla_relacionada === relTabla) : null;
            if (rel && !tablasJoin[relTabla]) {
                joins.push(rel);
                tablasJoin[relTabla] = true;
            }
        }
    });
    return joins;
}

// --- Al enviar el formulario, empaquetar todo ---
$('#reporteForm').on('submit', function(e) {
    // ... tu lógica de campos seleccionados ...
    $('#default_filters_json').val(JSON.stringify(ReporteState.defaultFilters));
    $('#default_sort_by_json').val(JSON.stringify(ReporteState.defaultSortBy));
    $('#selected_joins_json').val(JSON.stringify(getJoinsSeleccionados()));
});
// resources/js/reporte-crud.js
// JS para el generador de reportes dinámicos (crear/editar)

$(document).ready(function() {
    // Al enviar el formulario, empaquetar los campos seleccionados con alias y orden
    $('#reporteForm').on('submit', function(e) {
        let selected = [];
        // Selecciona todos los campos marcados, tanto de la tabla principal como de las relacionadas, en el orden visual de la lista de "campos-reporte-item"
        $('#campos-reporte-list .campo-reporte-item').each(function(idx) {
            let checkboxId = $(this).data('checkbox-id');
            let checkbox = $('#' + checkboxId);
            let column = checkbox.val();
            let inputAlias = $(this).find('.alias-input').val() || '';
            let alias_sql = checkbox.data('alias-sql') || '';
            selected.push({
                column: column,
                alias: inputAlias,
                alias_sql: alias_sql,
                order: idx + 1
            });
        });
        if(selected.length === 0) {
            alert('Debes seleccionar al menos un campo para el reporte.');
            e.preventDefault();
            return false;
        }
        $('#selected_columns_json').val(JSON.stringify(selected.length ? selected : []));
        // Actualiza el estado global para que los checks y alias estén sincronizados
        window.selectedColumns = selected;
    });

    // Renderiza los campos en formato lista profesional
    function showOverlayLoading() {
        $("#reporteOverlayLoading").fadeIn(120);
    }
    function hideOverlayLoading() {
        $("#reporteOverlayLoading").fadeOut(120);
    }

    function renderCampos(tabla, filtro = '') {
        showOverlayLoading();
        let camposList = $('#campos-list');
        camposList.empty();
        let selectedColumns = window.selectedColumns || [];
        let selectedMap = {};
        // Mapear columnas seleccionadas por nombre para edición
        selectedColumns.forEach(function(col, idx) {
            selectedMap[col.column] = {alias: col.alias || '', alias_sql: col.alias_sql || '', order: col.order || (idx+1)};
        });
        // Renderizar campos de la tabla principal
        if(tabla && window.camposPorTabla && window.camposPorTabla[tabla] && window.camposPorTabla[tabla].length) {
            let campos = window.camposPorTabla[tabla].filter(c => c.toLowerCase().includes(filtro.toLowerCase()));
            if(campos.length === 0) {
                camposList.append('<li class="list-group-item text-muted bg-transparent"><small>No hay campos que coincidan.</small></li>');
            } else {
                campos.forEach(c => {
                    let icon = '';
                    let badge = '';
                    let checked = '';
                    let alias = '';
                    let alias_sql = '';
                    if (selectedMap[c]) {
                        checked = 'checked';
                        alias = selectedMap[c].alias;
                        alias_sql = selectedMap[c].alias_sql;
                    }
                    if (c.endsWith('_id')) {
                        icon = '<i class="bi bi-key-fill text-success" title="Clave foránea"></i>';
                        badge = '<span class="badge rounded-pill bg-success bg-opacity-75 ms-2">FK</span>';
                    } else if (c.startsWith('fecha') || c.endsWith('_at') || c.includes('fecha')) {
                        icon = '<i class="bi bi-calendar-event-fill text-warning" title="Fecha"></i>';
                        badge = '<span class="badge rounded-pill bg-warning bg-opacity-75 ms-2">Fecha</span>';
                    } else if (c.startsWith('is_') || c.startsWith('has_') || c.startsWith('tiene_')) {
                        icon = '<i class="bi bi-toggle2-on text-info" title="Booleano"></i>';
                        badge = '<span class="badge rounded-pill bg-info bg-opacity-75 ms-2">Bool</span>';
                    } else if (c.match(/(nombre|desc|texto|email|correo|direccion|observacion|comentario)/i)) {
                        icon = '<i class="bi bi-fonts text-primary"  title="Texto"></i>';
                        badge = '<span class="badge rounded-pill bg-primary bg-opacity-75 ms-2" style="color:#fff">Texto</span>';
                    } else if (c.match(/(monto|total|cantidad|numero|num|porcentaje|edad|anio|ano|valor|precio|telefono|rif|tomo|folio|codigo|zip|cp|id$)/i)) {
                        icon = '<i class="bi bi-123 text-danger" title="Numérico"></i>';
                        badge = '<span class="badge rounded-pill bg-danger bg-opacity-75 ms-2" style="color:#fff">Num</span>';
                    } else {
                        icon = '<i class="bi bi-card-text text-secondary" title="Campo"></i>';
                        badge = '';
                    }
                    camposList.append(`
                        <li class="list-group-item d-flex align-items-center bg-transparent" style="transition:background 0.2s; padding-top: 0.7rem; padding-bottom: 0.7rem;">
                          <div class="d-flex align-items-center" style="min-width: 48px; justify-content: center;">
                            <input class="form-check-input campo-checkbox" style="transform: scale(1.35); accent-color: #43a047; box-shadow: 0 0 0 2px #c8e6c9; margin-right: 1.1rem; margin-left: 0.5rem;" type="checkbox" name="campos[]" value="${c}" id="campo_${c}" ${checked} data-alias="${alias}" data-alias-sql="${alias_sql}" data-tabla="${tabla}">
                          </div>
                          <span class="me-3 fs-5">${icon}</span>
                          <label class="form-check-label flex-grow-1 fw-semibold" style="margin-left: 0.5%; font-size: 1.08rem; color: #222;" for="campo_${c}" title="${c}">${c.replace(/_/g, ' ')}</label>
                          <span class="ms-auto">${badge}</span>
                        </li>
                    `);
                });
                $('#campos-list .list-group-item').hover(
                  function() { $(this).css('background', '#e8f5e9'); },
                  function() { $(this).css('background', 'transparent'); }
                );
            }
        } else {
            camposList.append('<li class="list-group-item text-muted bg-transparent"><small>No hay campos disponibles.</small></li>');
        }
        // Si hay columnas seleccionadas y es edición, reordenar los checkboxes según el orden guardado
        if(selectedColumns.length > 0) {
            let ul = $('#campos-list');
            let items = ul.children('li').get();
            items.sort(function(a, b) {
                let ca = $(a).find('input[type="checkbox"]').val();
                let cb = $(b).find('input[type="checkbox"]').val();
                let oa = selectedMap[ca] ? selectedMap[ca].order : 9999;
                let ob = selectedMap[cb] ? selectedMap[cb].order : 9999;
                return oa - ob;
            });
            $.each(items, function(idx, li) { ul.append(li); });
        }
        // Renderizar acordeón de relaciones
        setTimeout(function() {
            renderRelacionesAccordion(tabla, filtro);
            renderCamposReporte();
            hideOverlayLoading();
        }, 10); // Permite que el overlay se muestre antes de procesar
    }

    // Renderiza el acordeón de tablas relacionadas y sus campos (mejor visual)
    function renderRelacionesAccordion(tabla, filtro = '') {
        let relacionesAccordion = $('#relacionesAccordion');
        relacionesAccordion.empty();
        if(!tabla || !window.relaciones || !window.relaciones[tabla]) return;
        let relaciones = window.relaciones[tabla];
        // Título y espacio
        if(relaciones.length > 0) {
            relacionesAccordion.append('<div class="mb-3"></div><h5 class="mb-3 mt-4" style="font-weight:700;color:#4527a0;letter-spacing:0.5px;">Tablas Relacionadas</h5>');
        }
        relaciones.forEach(function(rel, idx) {
            let relTabla = rel.tabla_relacionada;
            if(!window.camposPorTabla[relTabla]) return;
            let campos = window.camposPorTabla[relTabla].filter(c => c.toLowerCase().includes(filtro.toLowerCase()));
            // Panel superior grande con el JOIN y acordeón funcional
            let collapseId = 'relacionCollapse_' + idx;
            let joinPanel = `<button class="accordion-button py-2 px-3 d-flex align-items-center gap-2" type="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}" aria-expanded="${idx === 0 ? 'true' : 'false'}" aria-controls="${collapseId}" style="background:#ede7f6;border-radius:1.2rem 1.2rem 0 0;border:2px solid #b39ddb;box-shadow:0 2px 8px #ede7f6;font-size:1.08rem;color:#4527a0;font-weight:600;min-height:48px;">
                <i class="bi bi-diagram-3" style="font-size:1.25rem;color:#7c4dff;"></i>
                <span class="fw-bold" style="font-size:1.08rem;color:#4527a0;">${relTabla}</span>
                <span class="badge join-type ms-2" style="background:#7c4dff;color:#fff;font-size:0.98rem;padding:0.25em 0.9em;">${rel.tipo ?? 'LEFT JOIN'}</span>
            </button>`;
            let card = `<div class="accordion-item border-0 shadow-sm mb-4" style="border-radius:1.5rem;overflow:hidden;">
                <h2 class="accordion-header" id="heading${idx}">
                  ${joinPanel}
                </h2>
                <div id="${collapseId}" class="accordion-collapse collapse${idx === 0 ? ' show' : ''}" aria-labelledby="heading${idx}" data-bs-parent="#relacionesAccordion" style="background: #f3e5f5;">
                  <div class="accordion-body p-0" style="background: #f3e5f5;">
                    <ul class="list-group list-group-flush" id="campos-list-${relTabla}" style="background: transparent;">
                      ${campos.length === 0 ? '<li class="list-group-item text-muted bg-transparent"><small>No hay campos.</small></li>' : campos.map(c => {
                        let icon = '';
                        let badge = '';
                        let checked = '';
                        let alias = '';
                        let alias_sql = '';
                        let colKey = relTabla + '.' + c;
                        if (window.selectedColumns && window.selectedColumns.find(col => col.column === colKey)) {
                            checked = 'checked';
                            alias = window.selectedColumns.find(col => col.column === colKey).alias || '';
                            alias_sql = window.selectedColumns.find(col => col.column === colKey).alias_sql || '';
                        }
                        if (c.endsWith('_id')) {
                            icon = '<i class="bi bi-key-fill text-success" title="Clave foránea"></i>';
                            badge = '<span class="badge rounded-pill bg-success bg-opacity-75 ms-2">FK</span>';
                        } else if (c.startsWith('fecha') || c.endsWith('_at') || c.includes('fecha')) {
                            icon = '<i class="bi bi-calendar-event-fill text-warning" title="Fecha"></i>';
                            badge = '<span class="badge rounded-pill bg-warning bg-opacity-75 ms-2">Fecha</span>';
                        } else if (c.startsWith('is_') || c.startsWith('has_') || c.startsWith('tiene_')) {
                            icon = '<i class="bi bi-toggle2-on text-info" title="Booleano"></i>';
                            badge = '<span class="badge rounded-pill bg-info bg-opacity-75 ms-2">Bool</span>';
                        } else if (c.match(/(nombre|desc|texto|email|correo|direccion|observacion|comentario)/i)) {
                            icon = '<i class="bi bi-fonts text-primary"  title="Texto"></i>';
                            badge = '<span class="badge rounded-pill bg-primary bg-opacity-75 ms-2" style="color:#fff">Texto</span>';
                        } else if (c.match(/(monto|total|cantidad|numero|num|porcentaje|edad|anio|ano|valor|precio|telefono|rif|tomo|folio|codigo|zip|cp|id$)/i)) {
                            icon = '<i class="bi bi-123 text-danger" title="Numérico"></i>';
                            badge = '<span class="badge rounded-pill bg-danger bg-opacity-75 ms-2" style="color:#fff">Num</span>';
                        } else {
                            icon = '<i class="bi bi-card-text text-secondary" title="Campo"></i>';
                            badge = '';
                        }
                        return `<li class="list-group-item d-flex align-items-center bg-transparent border-0" style="transition:background 0.2s; padding-top: 0.7rem; padding-bottom: 0.7rem; border-radius:0.5rem;">
                          <div class="d-flex align-items-center" style="min-width: 48px; justify-content: center;">
                            <input class="form-check-input campo-checkbox-rel" style="transform: scale(1.25); accent-color: #4527a0; box-shadow: 0 0 0 2px #d1c4e9; margin-right: 1.1rem; margin-left: 0.5rem;" type="checkbox" name="campos_rel[]" value="${relTabla}.${c}" id="campo_${relTabla}_${c}" ${checked} data-alias="${alias}" data-alias-sql="${alias_sql}" data-tabla="${relTabla}">
                          </div>
                          <span class="me-3 fs-5">${icon}</span>
                          <label class="form-check-label flex-grow-1 fw-semibold" style="margin-left: 0.5%; font-size: 1.08rem; color: #222;" for="campo_${relTabla}_${c}" title="${c}">${c.replace(/_/g, ' ')}</label>
                          <span class="ms-auto">${badge}</span>
                        </li>`;
                      }).join('')}
                    </ul>
                  </div>
                </div>
              </div>`;
            relacionesAccordion.append(card);
        });
    }

function renderCamposReporte() {
    // Selecciona todos los campos marcados, tanto de la tabla principal como de las relacionadas
    let camposSeleccionados = $("#campos-list input[type='checkbox']:checked, .campo-checkbox-rel:checked");
    let lista = $('#campos-reporte-list');
    lista.empty();
    if(camposSeleccionados.length === 0) {
        lista.append('<li class="list-group-item text-muted bg-transparent"><small>No hay campos seleccionados.</small></li>');
    } else {
        camposSeleccionados.each(function(idx) {
            let id = $(this).attr('id');
            let label = $("label[for='"+id+"']").text();
            let icon = $(this).closest('li').find('span.fs-5').html();
            let badge = $(this).closest('li').find('span.ms-auto').html();
            let alias = $(this).data('alias') || '';
    lista.append(`
        <li class="list-group-item d-flex align-items-center bg-transparent campo-reporte-item" data-idx="${idx}" data-checkbox-id="${id}" style="transition:background 0.2s; padding-top: 0.6rem; padding-bottom: 0.6rem; cursor:grab;">
            <span class="me-3 fs-5">${icon}</span>
            <span class="fw-semibold" style="font-size: 1.05rem; color: #222;">${label}</span>
            <input type="text" class="form-control form-control-sm ms-2 alias-input" placeholder="Título" value="${alias}" style="width: 110px; min-width: 60px;" title="Título de columna (para mostrar)">
            <span class="ms-2">${badge ? badge : ''}</span>
            <button type="button" class="btn btn-link btn-sm ms-2 quitar-campo" title="Quitar"><i class="bi bi-x-circle" style="color:#e53935 !important; font-size:1.35em !important;"></i></button>
            <span class="handle ms-2" title="Arrastrar para reordenar"><i class="bi bi-arrows-move" style="color:#43a047 !important; background:#e8f5e9 !important; border-radius:50% !important; padding:2px 6px 2px 6px !important; font-size:1.35em !important;"></i></span>
        </li>
    `);
        });
    }
    makeCamposReporteSortable();
}

    $(document).on('click', '.quitar-campo', function() {
        // Buscar el checkbox correspondiente por el id del input
        let checkboxId = $(this).closest('.campo-reporte-item').data('checkbox-id');
        let checkbox = $('#' + checkboxId);
        if (checkbox.length) {
            checkbox.prop('checked', false).trigger('change');
        }
    });

    $(document).on('input', '.alias-input', function() {
        let checkboxId = $(this).closest('.campo-reporte-item').data('checkbox-id');
        let checkbox = $('#' + checkboxId);
        let titulo = $(this).val();
        let aliasSQL = titulo
            .toLowerCase()
            .replace(/á/g, 'a').replace(/é/g, 'e').replace(/í/g, 'i').replace(/ó/g, 'o').replace(/ú/g, 'u')
            .replace(/ñ/g, 'n')
            .replace(/[^a-z0-9_]/g, '_')
            .replace(/_+/g, '_')
            .replace(/^_+|_+$/g, '');
        if (!aliasSQL.match(/^[a-z_][a-z0-9_]*$/)) {
            aliasSQL = 'col_' + Date.now();
        }
        if (checkbox.length) {
            checkbox.data('alias', titulo).data('alias-sql', aliasSQL);
        }
        $(this).attr('title', `Título: ${titulo} | Alias SQL: ${aliasSQL}`);
    });

    function makeCamposReporteSortable() {
        if ($.fn.sortable) {
            if ($('#campos-reporte-list').data('ui-sortable')) {
                $('#campos-reporte-list').sortable('destroy');
            }
            $('#campos-reporte-list').sortable({
                handle: '.handle',
                helper: 'clone',
                cursor: 'move',
                placeholder: 'sortable-placeholder',
                forcePlaceholderSize: true,
                update: function(event, ui) {
                    let orden = [];
                    $('#campos-reporte-list .campo-reporte-item').each(function() {
                        orden.push($(this).data('idx'));
                    });
                    let checkboxes = $("#campos-list input[type='checkbox']:checked");
                    let newOrder = [];
                    orden.forEach(i => newOrder.push(checkboxes.eq(i)));
                    checkboxes.each(function(i) {
                        let parent = $(this).closest('li');
                        parent.detach();
                    });
                    let ul = $('#campos-list');
                    newOrder.forEach(cb => ul.append(cb.closest('li')));
                    renderCamposReporte();
                }
            });
        }
    }

    // Al cambiar la tabla principal, seleccionar todos los campos automáticamente y pasarlos a camposReporte
    $('#main_table').on('change', function() {
        let tabla = this.value;
        renderCampos(tabla);
        // Selecciona todos los campos de la tabla principal automáticamente
        setTimeout(function() {
            // Selecciona todos los checkboxes de la tabla principal
            $('#campos-list input[type="checkbox"]').prop('checked', true);
            renderCamposReporte();
            renderFiltrosSimple();
            renderOrden();
        }, 100);
    });

    // Botón "Todos": seleccionar todos los campos y pasarlos a camposReporte
    $('#selectAllCampos').on('click', function() {
        $('#campos-list input[type="checkbox"]').prop('checked', true).trigger('change');
    });
    // Botón "Ninguno": deseleccionar todos los campos y limpiar camposReporte
    $('#deselectAllCampos').on('click', function() {
        $('#campos-list input[type="checkbox"]').prop('checked', false).trigger('change');
    });
    // Cuando se cambia el check de cualquier campo, actualizar la sección de campos del reporte y los selects de filtros/orden
    $(document).on('change', '#campos-list input[type="checkbox"], .campo-checkbox-rel', function() {
        renderCamposReporte();
        // Actualiza el estado global de selectedColumns para mantener sincronía
        let selected = [];
        $('#campos-reporte-list .campo-reporte-item').each(function(idx) {
            let checkboxId = $(this).data('checkbox-id');
            let checkbox = $('#' + checkboxId);
            let column = checkbox.val();
            let inputAlias = $(this).find('.alias-input').val() || '';
            let alias_sql = checkbox.data('alias-sql') || '';
            selected.push({
                column: column,
                alias: inputAlias,
                alias_sql: alias_sql,
                order: idx + 1
            });
        });
        window.selectedColumns = selected;
        renderFiltrosSimple();
        renderOrden();
    });

    $('#verSqlBtn').on('click', function(e) {
        e.preventDefault();
        let tabla = $('#main_table').val();
        if (!tabla) return alert('Selecciona una tabla principal.');
        let campos = [];
        let joins = [];
        let tablasJoin = {};
        let nombresColumnas = {};
        // Recoge todos los campos seleccionados (principal y relaciones)
        $("#campos-list input[type='checkbox']:checked, .campo-checkbox-rel:checked").each(function() {
            let campo = $(this).val(); // puede ser "tabla.columna" o solo "columna"
            let aliasSQL = $(this).data('alias-sql');
            let label = $(this).data('alias') || '';
            let nombreCol = '';
            let aliasFinal = '';
            if (campo.indexOf('.') > -1) {
                // Campo de relación
                let partes = campo.split('.');
                let relTabla = partes[0];
                let relCampo = partes[1];
                nombreCol = aliasSQL && aliasSQL !== relCampo ? aliasSQL : relCampo;
                // Buscar el tipo de JOIN y la relación en window.relaciones
                let rel = (window.relaciones && window.relaciones[tabla]) ? window.relaciones[tabla].find(r => r.tabla_relacionada === relTabla) : null;
                let joinType = rel && rel.tipo ? rel.tipo : 'LEFT JOIN';
                // Usar el campo_local real de la relación
                let campoLocal = rel && rel.campo_local ? rel.campo_local : `${relTabla}_id`;
                let onCond = `${tabla}.${campoLocal} = ${relTabla}.id`;
                // Evitar duplicados
                if (!tablasJoin[relTabla]) {
                    joins.push(`${joinType} ${relTabla} ON ${onCond}`);
                    tablasJoin[relTabla] = true;
                }
                // Autogenerar alias si hay duplicados
                if (nombresColumnas[nombreCol]) {
                    aliasFinal = relTabla + '_' + relCampo;
                    campos.push(`${relTabla}.${relCampo} AS ${aliasFinal}`);
                } else {
                    campos.push(aliasSQL && aliasSQL !== relCampo ? `${relTabla}.${relCampo} AS ${aliasSQL}` : `${relTabla}.${relCampo}`);
                }
                nombresColumnas[nombreCol] = (nombresColumnas[nombreCol] || 0) + 1;
            } else {
                // Campo de la tabla principal
                nombreCol = aliasSQL && aliasSQL !== campo ? aliasSQL : campo;
                if (nombresColumnas[nombreCol]) {
                    aliasFinal = tabla + '_' + campo;
                    campos.push(`${tabla}.${campo} AS ${aliasFinal}`);
                } else {
                    campos.push(aliasSQL && aliasSQL !== campo ? `${tabla}.${campo} AS ${aliasSQL}` : `${tabla}.${campo}`);
                }
                nombresColumnas[nombreCol] = (nombresColumnas[nombreCol] || 0) + 1;
            }
        });

        // --- Aplicar filtros por defecto ---
        let filtros = ReporteState.defaultFilters || [];
        console.log('🔍 Filtros a aplicar:', filtros);
        let where = '';
        if (filtros.length > 0) {
            let condiciones = [];
            filtros.forEach((f, idx) => {
                console.log(`🔍 Procesando filtro ${idx + 1}:`, f);
                if(f.campo && f.operador) {
                    let val = f.valor || '';
                    let col = f.campo;
                    
                    // Manejar diferentes tipos de operadores
                    switch(f.operador.toUpperCase()) {
                        case 'LIKE':
                            val = `'%${val}%'`;
                            break;
                        case 'LIKE %...%':
                            val = `'${val}%'`;
                            break;
                        case 'LIKE %...':
                            val = `'%${val}'`;
                            break;
                        case 'BETWEEN':
                        case 'NOT BETWEEN':
                            if(val.includes(',')) {
                                let [val1, val2] = val.split(',').map(v => v.trim());
                                val = `'${val1}' AND '${val2}'`;
                            }
                            break;
                        case 'IN':
                        case 'NOT IN':
                            if(val.includes(',')) {
                                let valores = val.split(',').map(v => `'${v.trim()}'`).join(', ');
                                val = `(${valores})`;
                            }
                            break;
                        case 'TODAY':
                            val = 'CURDATE()';
                            break;
                        case 'THIS_WEEK':
                            val = 'YEARWEEK(CURDATE())';
                            col = `YEARWEEK(${col})`;
                            break;
                        case 'THIS_MONTH':
                            val = 'MONTH(CURDATE())';
                            col = `MONTH(${col})`;
                            break;
                        case 'THIS_YEAR':
                            val = 'YEAR(CURDATE())';
                            col = `YEAR(${col})`;
                            break;
                        case 'IS NULL':
                        case 'IS NOT NULL':
                            val = '';
                            break;
                        default:
                            // Para operadores básicos (=, !=, >, <, >=, <=)
                            if(isNaN(val) && val !== '') {
                                val = `'${val.replace(/'/g, "''")}'`;
                            }
                            break;
                    }
                    
                    let condicion = '';
                    if(f.operador.toUpperCase() === 'IS NULL' || f.operador.toUpperCase() === 'IS NOT NULL') {
                        condicion = `${col} ${f.operador}`;
                    } else {
                        condicion = `${col} ${f.operador} ${val}`;
                    }
                    
                    console.log(`✅ Condición generada: ${condicion}`);
                    condiciones.push(condicion);
                } else {
                    console.log(`❌ Filtro ${idx + 1} inválido:`, f);
                }
            });
            if(condiciones.length > 0) {
                where = '\nWHERE ' + condiciones.join(' AND ');
                console.log('✅ WHERE generado:', where);
            } else {
                console.log('⚠️ No se generaron condiciones válidas');
            }
        } else {
            console.log('ℹ️ No hay filtros para aplicar');
        }

        // --- Aplicar orden por defecto ---
        let ordenes = ReporteState.defaultSortBy || [];
        let order = '';
        if (ordenes.length > 0) {
            let ordenSql = ordenes.filter(o => o.columna).map(o => `${o.columna} ${o.direccion}`).join(', ');
            if(ordenSql) {
                order = '\nORDER BY ' + ordenSql;
            }
        }

        let sql = 'SELECT\n    ' + (campos.length ? campos.join(',\n    ') : '*') +
            '\nFROM ' + tabla +
            (joins.length ? '\n    ' + joins.join('\n    ') : '') +
            where +
            order +
            ';';
            
        // Agregar comentarios sobre los filtros aplicados si existen
        if (filtros.length > 0) {
            let comentariosFiltros = '\n\n-- Filtros aplicados:';
            filtros.forEach((f, idx) => {
                comentariosFiltros += `\n-- ${idx + 1}. ${f.campo} ${f.operador} ${f.valor || '(sin valor)'}`;
            });
            sql += comentariosFiltros;
        }
        
        // Mostrar el SQL en el modal con formato y resaltado
        let sqlPreview = document.getElementById('sqlPreview');
        if(sqlPreview) {
            // Limpiar el contenido anterior
            sqlPreview.innerHTML = '';
            
            // Crear el elemento code de manera consistente
            let codeElement = document.createElement('code');
            codeElement.className = 'language-sql';
            codeElement.textContent = sql;
            
            // Insertar en el elemento pre
            sqlPreview.appendChild(codeElement);
            
            // Aplicar resaltado de sintaxis si está disponible
            if (window.Prism && Prism.highlightElement) {
                Prism.highlightElement(codeElement);
            } else if (window.Prism && Prism.highlightAll) {
                Prism.highlightAll();
            }
            // Forzar mostrar el modal si Bootstrap 5
            setTimeout(function() {
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('sqlModal'));
                    modal.show();
                } else {
                    $('#sqlModal').modal('show'); // fallback para Bootstrap 4
                }
                // Fix para botones de cerrar en Bootstrap 5
                var closeBtns = document.querySelectorAll('#sqlModal [data-bs-dismiss="modal"]');
                closeBtns.forEach(function(btn) {
                    btn.onclick = function() {
                        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                            var modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('sqlModal'));
                            modal.hide();
                        } else {
                            $('#sqlModal').modal('hide');
                        }
                    };
                });
            // Configurar el botón copiar SQL directamente
            configurarBotonCopiar();
            }, 100);
        } else {
            alert('No se encontró el contenedor para mostrar el SQL.');
        }
    });

    // Función simplificada para configurar el botón copiar SQL
    function configurarBotonCopiar() {
        console.log('Configurando botón copiar SQL...');
        
        // Esperar a que el modal esté disponible
        setTimeout(function() {
            var botonCopiar = document.getElementById('copySqlBtn');
            console.log('Buscando botón copiar SQL:', botonCopiar);
            
            if (botonCopiar) {
                // Remover eventos anteriores
                botonCopiar.removeEventListener('click', copiarSQLAlPortapapeles);
                // Agregar nuevo evento
                botonCopiar.addEventListener('click', copiarSQLAlPortapapeles);
                console.log('✓ Botón copiar SQL configurado correctamente');
            } else {
                console.warn('⚠️ No se encontró el botón copiar SQL');
                // Configurar evento delegado como backup
                $(document).off('click', '#copySqlBtn').on('click', '#copySqlBtn', function(e) {
                    console.log('🔄 Usando evento delegado de backup');
                    copiarSQLAlPortapapeles(e);
                });
                console.log('✓ Evento delegado configurado como backup');
            }
        }, 200);
    }
    
    // Función simplificada para copiar SQL al portapapeles
    function copiarSQLAlPortapapeles(event) {
        event.preventDefault();
        event.stopPropagation();
        
        console.log('🔄 Copiando SQL al portapapeles...');
        
        var sqlText = '';
        var sqlPreview = document.getElementById('sqlPreview');
        
        if (sqlPreview) {
            // Obtener el texto SQL del elemento code
            var codeElement = sqlPreview.querySelector('code');
            if (codeElement) {
                sqlText = codeElement.textContent;
            } else {
                sqlText = sqlPreview.textContent;
            }
        }
        
        if (!sqlText) {
            console.error('❌ No se encontró texto SQL para copiar');
            alert('No hay SQL para copiar. Genera primero la consulta.');
            return;
        }
        
        // Usar método simple y confiable
        try {
            // Crear un elemento temporal
            var textArea = document.createElement('textarea');
            textArea.value = sqlText;
            textArea.style.position = 'fixed';
            textArea.style.left = '-999999px';
            textArea.style.top = '-999999px';
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            
            var resultado = document.execCommand('copy');
            document.body.removeChild(textArea);
            
            if (resultado) {
                console.log('✅ SQL copiado exitosamente');
                mostrarFeedback(event.target, true);
            } else {
                console.error('❌ Error al copiar con execCommand');
                mostrarFeedback(event.target, false);
            }
        } catch (err) {
            console.error('❌ Error al copiar:', err);
            mostrarFeedback(event.target, false);
        }
    }
    
    function mostrarFeedback(boton, exito) {
        var textoOriginal = boton.innerHTML;
        
        if (exito) {
            boton.innerHTML = '<i class="bi bi-check-circle"></i> Copiado!';
            boton.className = 'btn btn-success btn-sm shadow-none';
        } else {
            boton.innerHTML = '<i class="bi bi-x-circle"></i> Error';
            boton.className = 'btn btn-danger btn-sm shadow-none';
        }
        
        // Restaurar después de 2 segundos
        setTimeout(function() {
            boton.innerHTML = textoOriginal;
            boton.className = 'btn btn-outline-secondary btn-sm shadow-none';
        }, 2000);
    }

    // Render inicial si ya hay tabla seleccionada
    if($('#main_table').val()) {
        renderCampos($('#main_table').val());
    }
    
    // Debugging: mostrar datos cargados
    console.log('📊 Datos iniciales cargados:');
    console.log('- selectedColumns:', window.selectedColumns);
    console.log('- defaultFilters:', window.defaultFilters);
    console.log('- defaultSortBy:', window.defaultSortBy);
    console.log('- ReporteState.defaultFilters:', ReporteState.defaultFilters);
    console.log('- ReporteState.defaultSortBy:', ReporteState.defaultSortBy);
    
    // Renderizar filtros y órdenes guardados (para edición)
    if(ReporteState.defaultFilters.length > 0 || ReporteState.defaultSortBy.length > 0) {
        console.log('🔄 Renderizando filtros y órdenes guardados...');
        setTimeout(function() {
            renderFiltrosSimple();
            renderOrden();
        }, 500);
    } else {
        console.log('ℹ️ No hay filtros ni órdenes guardados para renderizar');
    }
    
    // Configurar el botón copiar SQL desde el inicio
    configurarBotonCopiar();

    // Evento para cuando se seleccione una tabla principal
    const mainTableSelect = document.getElementById('main_table');
    if (mainTableSelect) {
        mainTableSelect.addEventListener('change', function() {
            console.log('📋 Tabla seleccionada:', this.value);
            // Actualizar filtros cuando se selecciona una tabla
            renderFiltrosSimple();
        });
    }

    // Botón Ver todas las tablas -> abre modal con datos de table_settings
    const btnVerTablas = document.getElementById('btnVerTablas');
    if (btnVerTablas) {
        btnVerTablas.addEventListener('click', async function() {
            try {
                const res = await fetch('/admin/table-settings/api/all', { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                if (!data || !data.ok) throw new Error('Respuesta inválida');
                const ulP = document.getElementById('listaPrincipales');
                const ulS = document.getElementById('listaSecundarias');
                if (ulP) ulP.innerHTML = '';
                if (ulS) ulS.innerHTML = '';
                const makeItem = (nombre) => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item d-flex justify-content-between align-items-center';
                    li.textContent = nombre;
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn btn-sm btn-primary';
                    btn.textContent = 'Usar';
                    btn.addEventListener('click', () => {
                        const select = document.getElementById('main_table');
                        if (select) {
                            // Si usa Select2, setear valor y disparar change
                            if ($(select).hasClass('select2')) {
                                $(select).val(nombre).trigger('change');
                            } else {
                                select.value = nombre;
                                select.dispatchEvent(new Event('change'));
                            }
                        }
                        // Cerrar modal
                        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                            const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('tablasModal'));
                            modal.hide();
                        } else {
                            $('#tablasModal').modal('hide');
                        }
                    });
                    li.appendChild(btn);
                    return li;
                };
                (data.principales_nombres || []).forEach(n => ulP && ulP.appendChild(makeItem(n)));
                (data.secundarias_nombres || []).forEach(n => ulS && ulS.appendChild(makeItem(n)));
                // Abrir modal
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('tablasModal'));
                    modal.show();
                } else {
                    $('#tablasModal').modal('show');
                }
            } catch (err) {
                console.error('Error cargando table_settings:', err);
                alert('No se pudieron cargar las tablas.');
            }
        });
    }
    
    // Evento para sincronizar filtros antes de enviar el formulario
    const reporteForm = document.getElementById('reporteForm');
    if (reporteForm) {
        reporteForm.addEventListener('submit', function(e) {
            console.log('📝 Enviando formulario - sincronizando filtros...');
            sincronizarFiltros();
        });
    }
    
    console.log('🎯 Inicialización completada');

    // Evento para sincronizar columnas cuando se seleccionen
    $(document).on('change', '.campo-checkbox', function() {
        setTimeout(function() {
            sincronizarColumnasSeleccionadas();
        }, 100);
    });

    // Evento para sincronizar cuando se cambie la tabla principal
    $('#main_table').on('change', function() {
        setTimeout(function() {
            sincronizarColumnasSeleccionadas();
        }, 500);
    });
});

// =============================
// OPERADORES AVANZADOS DE FILTRO
// =============================
const OPERADORES_AVANZADOS = {
    basic: [
        {value: '=', label: 'Igual a', icon: '='},
        {value: '!=', label: 'Diferente de', icon: '≠'},
        {value: '>', label: 'Mayor que', icon: '>'},
        {value: '<', label: 'Menor que', icon: '<'},
        {value: '>=', label: 'Mayor o igual', icon: '≥'},
        {value: '<=', label: 'Menor o igual', icon: '≤'},
    ],
    text: [
        {value: 'LIKE', label: 'Contiene', icon: '⊃'},
        {value: 'NOT LIKE', label: 'No contiene', icon: '⊅'},
        {value: 'LIKE %...%', label: 'Empieza con', icon: '⇝'},
        {value: 'LIKE %...', label: 'Termina con', icon: '⇜'},
        {value: '=', label: 'Exacto', icon: '='},
    ],
    range: [
        {value: 'BETWEEN', label: 'Entre valores', icon: '↔'},
        {value: 'NOT BETWEEN', label: 'Fuera del rango', icon: '↮'},
        {value: 'IN', label: 'En lista', icon: '∈'},
        {value: 'NOT IN', label: 'No en lista', icon: '∉'},
    ],
    date: [
        {value: '=', label: 'Fecha exacta', icon: '📅'},
        {value: '>=', label: 'Desde', icon: '≥'},
        {value: '<=', label: 'Hasta', icon: '≤'},
        {value: 'BETWEEN', label: 'Entre fechas', icon: '↔'},
        {value: 'TODAY', label: 'Hoy', icon: '📅'},
        {value: 'THIS_WEEK', label: 'Esta semana', icon: '🗓️'},
        {value: 'THIS_MONTH', label: 'Este mes', icon: '🗓️'},
        {value: 'THIS_YEAR', label: 'Este año', icon: '📅'},
    ],
    null: [
        {value: 'IS NULL', label: 'Está vacío', icon: '∅'},
        {value: 'IS NOT NULL', label: 'No está vacío', icon: '∅'},
    ]
};

// Función para obtener operadores según tipo de campo
function getOperadoresPorTipo(tipoCampo) {
    switch (tipoCampo) {
        case 'string':
        case 'text':
        case 'varchar':
        case 'char':
            return [...OPERADORES_AVANZADOS.basic, ...OPERADORES_AVANZADOS.text, ...OPERADORES_AVANZADOS.null];
        case 'int':
        case 'integer':
        case 'float':
        case 'double':
        case 'decimal':
        case 'number':
            return [...OPERADORES_AVANZADOS.basic, ...OPERADORES_AVANZADOS.range, ...OPERADORES_AVANZADOS.null];
        case 'date':
        case 'datetime':
        case 'timestamp':
            return [...OPERADORES_AVANZADOS.date, ...OPERADORES_AVANZADOS.range, ...OPERADORES_AVANZADOS.null];
        case 'boolean':
            return [
                {value: '=', label: 'Sí', icon: '✔️'},
                {value: '!=', label: 'No', icon: '❌'},
                ...OPERADORES_AVANZADOS.null
            ];
        default:
            return [...OPERADORES_AVANZADOS.basic, ...OPERADORES_AVANZADOS.null];
    }
}

// Función para renderizar el select de operadores en el filtro visual
function renderSelectOperadores(tipoCampo, selectedValue) {
    const operadores = getOperadoresPorTipo(tipoCampo);
    let html = '<select class="form-select form-select-sm operador-filtro" style="min-width:120px;">';
    operadores.forEach(op => {
        html += `<option value="${op.value}" ${selectedValue === op.value ? 'selected' : ''}>${op.icon ? op.icon + ' ' : ''}${op.label}</option>`;
    });
    html += '</select>';
    return html;
}

// --- INTEGRACIÓN ---
// Usar SIEMPRE ReporteState.defaultFilters como fuente de verdad
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 DOM Content Loaded - Inicializando filtros...');
    
    // Inicializar filtros cuando el DOM esté listo
    try {
        // Usar el nuevo sistema de filtros simple
        renderFiltrosSimple();
        console.log('✅ Filtros simples inicializados correctamente');
    } catch (error) {
        console.error('❌ Error al inicializar filtros:', error);
    }
    
    // También inicializar orden si existe
    if (typeof renderOrden === 'function') {
        try {
            renderOrden();
            console.log('✅ Orden inicializado correctamente');
        } catch (error) {
            console.error('❌ Error al inicializar orden:', error);
        }
    }
    
    // Evento para cuando se seleccione una tabla principal
    const mainTableSelect = document.getElementById('main_table');
    if (mainTableSelect) {
        mainTableSelect.addEventListener('change', function() {
            console.log('📋 Tabla seleccionada:', this.value);
            // Actualizar filtros cuando se selecciona una tabla
            renderFiltrosSimple();
        });
    }
    
    // Evento para sincronizar filtros antes de enviar el formulario
    const reporteForm = document.getElementById('reporteForm');
    if (reporteForm) {
        reporteForm.addEventListener('submit', function(e) {
            console.log('📝 Enviando formulario - sincronizando filtros...');
            sincronizarFiltros();
        });
    }
    
    console.log('🎯 Inicialización completada');
});

// Función de prueba para verificar que los filtros funcionan
function testFiltros() {
    console.log('🧪 Probando sistema de filtros...');
    console.log('ReporteState:', ReporteState);
    console.log('defaultFilters:', ReporteState.defaultFilters);
    console.log('Tabla seleccionada:', ReporteState.tabla);
    console.log('Campos por tabla:', ReporteState.camposPorTabla);
    
    const container = document.getElementById('filtrosContainer');
    console.log('Container encontrado:', container);
    
    if (container) {
        console.log('Contenido del container:', container.innerHTML);
        
        // Limpiar y probar renderizado
        container.innerHTML = '';
        renderFiltrosSimple();
        console.log('✅ Función renderFiltrosChips ejecutada');
        
        // Probar agregar un filtro de prueba
        const campos = ReporteState.getAllCamposOptions();
        console.log('Campos disponibles para filtros:', campos);
        
        if (campos.length > 0) {
            console.log('✅ Hay campos disponibles para crear filtros');
        } else {
            console.log('⚠️ No hay campos disponibles - selecciona una tabla primero');
        }
    } else {
        console.error('❌ No se encontró el contenedor filtrosContainer');
    }
}

// Función alternativa para agregar filtros de forma más simple
function renderFiltrosSimple() {
    const container = document.getElementById('filtrosContainer');
    if (!container) {
        console.error('No se encontró el contenedor filtrosContainer');
        return;
    }
    
    // Limpiar el contenedor
    container.innerHTML = '';
    
    // Mostrar filtros existentes
    if (ReporteState.defaultFilters && ReporteState.defaultFilters.length > 0) {
        ReporteState.defaultFilters.forEach((filtro, idx) => {
            const filtroDiv = document.createElement('div');
            filtroDiv.className = 'row align-items-center mb-2 filtro-existente';
            filtroDiv.innerHTML = `
                <div class="col-md-4">
                    <input type="text" class="form-control form-control-sm" value="${filtro.campo || ''}" placeholder="Campo (ej: usuarios.nombre)" readonly>
                </div>
                <div class="col-md-3">
                    <select class="form-select form-select-sm">
                        <option value="=" ${filtro.operador === '=' ? 'selected' : ''}>=</option>
                        <option value="!=" ${filtro.operador === '!=' ? 'selected' : ''}>≠</option>
                        <option value=">" ${filtro.operador === '>' ? 'selected' : ''}>></option>
                        <option value="<" ${filtro.operador === '<' ? 'selected' : ''}><</option>
                        <option value=">=" ${filtro.operador === '>=' ? 'selected' : ''}>≥</option>
                        <option value="<=" ${filtro.operador === '<=' ? 'selected' : ''}>≤</option>
                        <option value="LIKE" ${filtro.operador === 'LIKE' ? 'selected' : ''}>Contiene</option>
                        <option value="NOT LIKE" ${filtro.operador === 'NOT LIKE' ? 'selected' : ''}>No contiene</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="text" class="form-control form-control-sm" value="${filtro.valor || ''}" placeholder="Valor">
                </div>
                <div class="col-md-2 text-end">
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="eliminarFiltro(${idx})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
            container.appendChild(filtroDiv);
        });
    }
    
    // Botón para agregar nuevo filtro
    const btnAgregar = document.createElement('button');
    btnAgregar.type = 'button';
    btnAgregar.className = 'btn btn-primary btn-sm mt-2';
    btnAgregar.innerHTML = '<i class="bi bi-plus-circle me-1"></i>Agregar filtro avanzado';
    btnAgregar.onclick = function() {
        agregarFiltroAvanzado();
    };
    container.appendChild(btnAgregar);
    
    // Mensaje informativo
    const infoDiv = document.createElement('div');
    infoDiv.className = 'alert alert-info mt-2';
    infoDiv.innerHTML = `
        <small>
            <i class="bi bi-info-circle me-1"></i>
            <strong>Filtros Avanzados - Sistema Híbrido:</strong><br>
            • <strong>Campo:</strong> Selecciona de la lista o escribe manualmente<br>
            • <strong>Operador:</strong> Elige el tipo de comparación<br>
            • <strong>Valor:</strong> Escribe el valor a filtrar<br><br>
            <strong>Ventajas del sistema:</strong><br>
            ✅ <strong>Lista de campos:</strong> Evita errores de escritura<br>
            ✅ <strong>Modo manual:</strong> Permite campos personalizados<br>
            ✅ <strong>Validación automática:</strong> Formato correcto según operador<br><br>
            <strong>Ejemplos de uso:</strong><br>
            • <code>usuarios.nombre LIKE Juan</code> - Contiene "Juan"<br>
            • <code>expedients.id IN 1,2,3</code> - ID en lista<br>
            • <code>act_of_compliances.created_at BETWEEN 2024-01-01,2024-12-31</code> - Entre fechas<br>
            • <code>usuarios.email IS NOT NULL</code> - Email no vacío
        </small>
    `;
    container.appendChild(infoDiv);
}

function agregarFiltroAvanzado() {
    const container = document.getElementById('filtrosContainer');
    const filtroDiv = document.createElement('div');
    filtroDiv.className = 'row align-items-center mb-2 filtro-avanzado';
    
    // Obtener campos disponibles si hay tabla seleccionada
    const camposDisponibles = ReporteState.getAllCamposOptions();
    const tieneCampos = camposDisponibles && camposDisponibles.length > 0;
    
    let campoHTML = '';
    if (tieneCampos) {
        // Si hay campos disponibles, mostrar select con opción de escribir manualmente
        campoHTML = `
            <div class="col-md-4">
                <select class="form-select form-select-sm campo-filtro-select select2" onchange="cambiarModoCampo(this)">
                    <option value="">Selecciona un campo</option>
                    <option value="__MANUAL__">✏️ Escribir manualmente</option>
                    ${camposDisponibles.map(campo => `<option value="${campo.value}">${campo.label}</option>`).join('')}
                </select>
                <input type="text" class="form-control form-control-sm campo-filtro-manual mt-1" 
                       placeholder="Campo manual (ej: usuarios.nombre)" style="display:none;"
                       onchange="actualizarTipoInputManual(this)">
            </div>
        `;
    } else {
        // Si no hay campos, solo mostrar input manual
        campoHTML = `
            <div class="col-md-4">
                <input type="text" class="form-control form-control-sm campo-filtro-manual" 
                       placeholder="Campo (ej: usuarios.nombre)"
                       onchange="actualizarTipoInputManual(this)">
            </div>
        `;
    }
    
    filtroDiv.innerHTML = `
        ${campoHTML}
        <div class="col-md-3">
            <select class="form-select form-select-sm operador-filtro select2" onchange="actualizarOperadoresAvanzados(this)">
                <option value="">Selecciona operador</option>
                <optgroup label="Básicos">
                    <option value="=">=</option>
                    <option value="!=">≠</option>
                    <option value=">">></option>
                    <option value="<"><</option>
                    <option value=">=">≥</option>
                    <option value="<=">≤</option>
                </optgroup>
                <optgroup label="Texto">
                    <option value="LIKE">Contiene</option>
                    <option value="NOT LIKE">No contiene</option>
                    <option value="LIKE %...%">Empieza con</option>
                    <option value="LIKE %...">Termina con</option>
                </optgroup>
                <optgroup label="Rango">
                    <option value="BETWEEN">Entre valores</option>
                    <option value="NOT BETWEEN">Fuera del rango</option>
                    <option value="IN">En lista</option>
                    <option value="NOT IN">No en lista</option>
                </optgroup>
                <optgroup label="Fechas">
                    <option value="TODAY">Hoy</option>
                    <option value="THIS_WEEK">Esta semana</option>
                    <option value="THIS_MONTH">Este mes</option>
                    <option value="THIS_YEAR">Este año</option>
                </optgroup>
                <optgroup label="Nulos">
                    <option value="IS NULL">Está vacío</option>
                    <option value="IS NOT NULL">No está vacío</option>
                </optgroup>
            </select>
        </div>
        <div class="col-md-3">
            <div class="valor-filtro-container">
                <!-- El contenido se generará dinámicamente cuando se seleccione un operador -->
            </div>
        </div>
        <div class="col-md-2 text-end">
            <button type="button" class="btn btn-success btn-sm me-1" onclick="guardarFiltroAvanzado(this)">
                <i class="bi bi-check"></i>
            </button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="cancelarFiltro(this)">
                <i class="bi bi-x"></i>
            </button>
        </div>
    `;
    
    // Insertar antes del botón de agregar
    const btnAgregar = container.querySelector('.btn-primary');
    container.insertBefore(filtroDiv, btnAgregar);
    
    // Inicializar Select2 en los nuevos selects
    setTimeout(() => {
        $(filtroDiv).find('.select2').select2({
            placeholder: 'Selecciona...',
            allowClear: true,
            width: '100%'
        });
    }, 100);
}

function cambiarModoCampo(select) {
    const valor = select.value;
    const inputManual = select.parentElement.querySelector('.campo-filtro-manual');
    
    if (!inputManual) {
        console.warn('No se encontró el input manual');
        return;
    }
    
    if (valor === '__MANUAL__') {
        // Mostrar input manual
        inputManual.style.display = 'block';
        inputManual.focus();
        select.style.display = 'none';
    } else if (valor) {
        // Campo seleccionado de la lista
        inputManual.style.display = 'none';
        select.style.display = 'block';
        
        // Actualizar el tipo de input basado en el campo seleccionado
        const operadorSelect = select.closest('.filtro-avanzado').querySelector('.operador-filtro');
        if (operadorSelect && operadorSelect.value) {
            actualizarOperadoresAvanzados(operadorSelect);
        }
    }
}

// Actualizar tipo de input cuando se cambia el campo manual
function actualizarTipoInputManual(input) {
    const filtroDiv = input.closest('.filtro-avanzado');
    const operadorSelect = filtroDiv.querySelector('.operador-filtro');
    if (operadorSelect && operadorSelect.value) {
        actualizarOperadoresAvanzados(operadorSelect);
    }
}

// Detectar tipo de campo basado en el nombre del parámetro (para reporteador)
function detectFieldTypeReporteador(paramName) {
    const lowerParam = paramName.toLowerCase();
    
    // Patrones para detectar campos de fecha
    const datePatterns = [
        'fecha', 'date', 'fecha_inicio', 'fecha_fin', 'fecha_final', 'fecha_inicial',
        'created_at', 'updated_at', 'deleted_at', 'fecha_creacion', 'fecha_actualizacion',
        'fecha_nacimiento', 'fecha_vencimiento', 'fecha_emision', 'fecha_expedicion',
        'fecha_ingreso', 'fecha_salida', 'fecha_entrada', 'fecha_salida',
        'inicio', 'fin', 'desde', 'hasta', 'start_date', 'end_date',
        'dia', 'mes', 'año', 'year', 'month', 'day', 'fecha_creado',
        'fecha_modificado', 'fecha_eliminado', 'fecha_registro', 'fecha_ingreso',
        'fecha_egreso', 'fecha_entrada', 'fecha_salida', 'fecha_inicio_periodo',
        'fecha_fin_periodo', 'fecha_desde', 'fecha_hasta', 'fecha_emision',
        'fecha_vencimiento', 'fecha_caducidad', 'fecha_autorizacion'
    ];
    
    // Patrones para detectar campos numéricos
    const numberPatterns = [
        'id', 'numero', 'num', 'cantidad', 'cant', 'total', 'suma', 'promedio',
        'precio', 'costo', 'valor', 'monto', 'importe', 'saldo', 'balance',
        'edad', 'años', 'meses', 'dias', 'horas', 'minutos', 'segundos',
        'peso', 'altura', 'longitud', 'ancho', 'alto', 'profundidad',
        'porcentaje', 'ratio', 'indice', 'score', 'puntuacion', 'calificacion'
    ];
    
    // Patrones para detectar campos booleanos
    const booleanPatterns = [
        'enabled', 'active', 'activo', 'status', 'estado', 'is_active', 'is_enabled',
        'visible', 'public', 'publico', 'verified', 'verificado', 'confirmed',
        'approved', 'aprobado', 'locked', 'bloqueado', 'deleted', 'eliminado',
        'archived', 'archivado', 'featured', 'destacado', 'premium', 'vip'
    ];
    
    // Verificar si el parámetro contiene patrones de fecha
    for (const pattern of datePatterns) {
        if (lowerParam.includes(pattern)) {
            return 'date';
        }
    }
    
    // Verificar si el parámetro contiene patrones numéricos
    for (const pattern of numberPatterns) {
        if (lowerParam.includes(pattern)) {
            return 'number';
        }
    }
    
    // Verificar si el parámetro contiene patrones booleanos
    for (const pattern of booleanPatterns) {
        if (lowerParam.includes(pattern)) {
            return 'boolean';
        }
    }
    
    // Por defecto, usar text
    return 'text';
}

function actualizarOperadoresAvanzados(select) {
    const valor = select.value;
    const filtroDiv = select.closest('.filtro-avanzado');
    const valorContainer = filtroDiv.querySelector('.valor-filtro-container');
    const campoSelect = filtroDiv.querySelector('.campo-filtro-select');
    const campoManual = filtroDiv.querySelector('.campo-filtro-manual');
    
    // Verificar que el contenedor existe
    if (!valorContainer) {
        console.error('No se encontró .valor-filtro-container');
        return;
    }
    
    // Si no hay operador seleccionado, limpiar el contenedor y salir
    if (!valor || valor === '') {
        valorContainer.innerHTML = '';
        return;
    }
    
    // Determinar el campo seleccionado para detectar el tipo
    let campoSeleccionado = '';
    if (campoSelect && campoSelect.value && campoSelect.value !== '__MANUAL__') {
        campoSeleccionado = campoSelect.value;
    } else if (campoManual && campoManual.value) {
        campoSeleccionado = campoManual.value;
    }
    
    // Detectar tipo de campo
    const tipoCampo = campoSeleccionado ? detectFieldTypeReporteador(campoSeleccionado) : 'text';
    
    // Limpiar completamente el contenedor antes de agregar nuevo contenido
    valorContainer.innerHTML = '';
    
    // Generar input apropiado según el tipo de campo y operador
    let inputHTML = '';
    
    if (['TODAY', 'THIS_WEEK', 'THIS_MONTH', 'THIS_YEAR'].includes(valor)) {
        // Operadores automáticos de fecha
        inputHTML = `
            <input type="text" class="form-control form-control-sm valor-filtro" 
                   placeholder="Automático" readonly>
        `;
    } else if (['IS NULL', 'IS NOT NULL'].includes(valor)) {
        // Operadores de nulos
        inputHTML = `
            <input type="text" class="form-control form-control-sm valor-filtro" 
                   placeholder="No aplica" readonly>
        `;
    } else if (tipoCampo === 'date') {
        // Campo de fecha
        inputHTML = `
            <input type="date" class="form-control form-control-sm valor-filtro" 
                   placeholder="Selecciona una fecha">
        `;
    } else if (tipoCampo === 'number') {
        // Campo numérico
        inputHTML = `
            <input type="number" class="form-control form-control-sm valor-filtro" 
                   placeholder="Ingresa un número" step="any">
        `;
    } else if (tipoCampo === 'boolean') {
        // Campo booleano
        inputHTML = `
            <select class="form-select form-select-sm valor-filtro">
                <option value="">Selecciona...</option>
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
                <option value="true">Verdadero</option>
                <option value="false">Falso</option>
            </select>
        `;
    } else {
        // Campo de texto (por defecto)
        let placeholder = 'Valor';
        if (['BETWEEN', 'NOT BETWEEN'].includes(valor)) {
            placeholder = 'Valor1,Valor2 (ej: 1,10)';
        } else if (['IN', 'NOT IN'].includes(valor)) {
            placeholder = 'Valor1,Valor2,Valor3 (ej: 1,2,3)';
        }
        
        inputHTML = `
            <input type="text" class="form-control form-control-sm valor-filtro" 
                   placeholder="${placeholder}">
        `;
    }
    
    // Reemplazar el contenido del contenedor
    valorContainer.innerHTML = inputHTML;
}

function guardarFiltroAvanzado(btn) {
    const row = btn.closest('.filtro-avanzado');
    const selectCampo = row.querySelector('.campo-filtro-select');
    const inputManual = row.querySelector('.campo-filtro-manual');
    const operador = row.querySelector('.operador-filtro').value;
    const valor = row.querySelector('.valor-filtro').value;
    
    // Determinar el campo seleccionado
    let campo = '';
    if (selectCampo && selectCampo.style.display !== 'none') {
        campo = selectCampo.value;
    } else if (inputManual) {
        campo = inputManual.value;
    }
    
    if (!campo || !operador) {
        alert('Por favor completa el campo y el operador');
        return;
    }
    
    // Validaciones especiales según el operador
    if (['BETWEEN', 'NOT BETWEEN'].includes(operador) && !valor.includes(',')) {
        alert('Para operadores de rango, usa el formato: valor1,valor2');
        return;
    }
    
    if (['IN', 'NOT IN'].includes(operador) && !valor.includes(',')) {
        alert('Para operadores de lista, usa el formato: valor1,valor2,valor3');
        return;
    }
    
    // Agregar a la lista de filtros
    if (!ReporteState.defaultFilters) {
        ReporteState.defaultFilters = [];
    }
    
    ReporteState.defaultFilters.push({
        campo: campo,
        operador: operador,
        valor: valor
    });
    
    // Sincronizar con el formulario
    sincronizarFiltros();
    
    // Actualizar la vista
    renderFiltrosSimple();
    
    console.log('Filtro avanzado guardado:', {campo, operador, valor});
    console.log('Filtros totales:', ReporteState.defaultFilters);
}

function cancelarFiltro(btn) {
    btn.closest('.filtro-avanzado, .filtro-nuevo').remove();
}

function eliminarFiltro(idx) {
    if (ReporteState.defaultFilters && ReporteState.defaultFilters[idx]) {
        ReporteState.defaultFilters.splice(idx, 1);
        sincronizarFiltros();
        renderFiltrosSimple();
        console.log('Filtro eliminado, índice:', idx);
    }
}

// Función para sincronizar filtros con el formulario
function sincronizarFiltros() {
    if (ReporteState.defaultFilters && ReporteState.defaultFilters.length > 0) {
        // Actualizar el campo hidden del formulario
        const filtrosJson = document.getElementById('default_filters_json');
        if (filtrosJson) {
            filtrosJson.value = JSON.stringify(ReporteState.defaultFilters);
            console.log('Filtros sincronizados con el formulario:', ReporteState.defaultFilters);
        }
    }
}

// Función para sincronizar columnas seleccionadas
function sincronizarColumnasSeleccionadas() {
    if (window.selectedColumns && window.selectedColumns.length > 0) {
        ReporteState.selectedColumns = window.selectedColumns;
        console.log('🔄 Columnas sincronizadas con ReporteState:', window.selectedColumns);
    }
}

// Sincronizar datos antes del envío del formulario
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('reporteForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            console.log('🔄 Sincronizando datos antes del envío...');
            
            // Sincronizar columnas seleccionadas desde window.selectedColumns
            sincronizarColumnasSeleccionadas();
            
            if (window.selectedColumns && window.selectedColumns.length > 0) {
                document.getElementById('selected_columns_json').value = JSON.stringify(window.selectedColumns);
                console.log('✅ Columnas sincronizadas:', window.selectedColumns);
            } else {
                console.warn('⚠️ No hay columnas seleccionadas');
                document.getElementById('selected_columns_json').value = '[]';
            }
            
            // Sincronizar joins
            if (ReporteState.selectedJoins && ReporteState.selectedJoins.length > 0) {
                document.getElementById('selected_joins_json').value = JSON.stringify(ReporteState.selectedJoins);
                console.log('✅ Joins sincronizados:', ReporteState.selectedJoins);
            } else {
                document.getElementById('selected_joins_json').value = '[]';
                console.log('✅ Joins vacíos sincronizados');
            }
            
            // Sincronizar filtros
            sincronizarFiltros();
            
            // Sincronizar orden
            if (ReporteState.defaultSortBy && ReporteState.defaultSortBy.length > 0) {
                document.getElementById('default_sort_by_json').value = JSON.stringify(ReporteState.defaultSortBy);
                console.log('✅ Orden sincronizado:', ReporteState.defaultSortBy);
            } else {
                document.getElementById('default_sort_by_json').value = '[]';
                console.log('✅ Orden vacío sincronizado');
            }
            
            // Generar y guardar SQL personalizado
            generarYSincronizarSQL();
            
            console.log('🎯 Formulario enviado con todos los datos sincronizados');
        });
    }
});

// Función para generar SQL personalizado
function generarSQL() {
    try {
        console.log('🔄 Generando SQL personalizado...');
        
        // Verificar que haya tabla principal
        if (!ReporteState.tabla) {
            console.warn('⚠️ No hay tabla principal seleccionada');
            return '-- No hay tabla principal seleccionada';
        }
        
        // Usar window.selectedColumns en lugar de ReporteState.selectedColumns
        const columnasSeleccionadas = window.selectedColumns || [];
        if (columnasSeleccionadas.length === 0) {
            console.warn('⚠️ No hay columnas seleccionadas');
            return '-- No hay columnas seleccionadas';
        }
        
        let sql = 'SELECT ';
        
        // Agregar columnas
        const columnas = columnasSeleccionadas.map(col => {
            // Si col es un objeto con propiedad column
            if (typeof col === 'object' && col.column) {
                return col.column;
            }
            // Si col es un string
            if (typeof col === 'string') {
                if (col.includes('.')) {
                    return col; // Ya tiene tabla.campo
                } else {
                    return ReporteState.tabla + '.' + col;
                }
            }
            return col;
        });
        sql += columnas.join(', ');
        
        // Agregar FROM
        sql += '\nFROM ' + ReporteState.tabla;
        
        // Agregar JOINs si existen
        if (ReporteState.selectedJoins && ReporteState.selectedJoins.length > 0) {
            ReporteState.selectedJoins.forEach(join => {
                if (join.tabla && join.campo_local && join.campo_foraneo) {
                    sql += `\nLEFT JOIN ${join.tabla} ON ${join.campo_local} = ${join.campo_foraneo}`;
                }
            });
        }
        
        // Agregar WHERE si hay filtros
        if (ReporteState.defaultFilters && ReporteState.defaultFilters.length > 0) {
            const condiciones = [];
            ReporteState.defaultFilters.forEach((f, index) => {
                if (f.campo && f.operador) {
                    let col = f.campo.includes('.') ? f.campo : ReporteState.tabla + '.' + f.campo;
                    
                    // Generar nombre de parámetro basado en el campo
                    const paramName = f.campo.replace(/[^a-zA-Z0-9_]/g, '_').toLowerCase();
                    const paramKey = `:${paramName}_${index}`;
                    
                    // Procesar operadores especiales
                    switch(f.operador.toUpperCase()) {
                        case 'LIKE': 
                            condiciones.push(`${col} ${f.operador} :${paramName}_like_${index}`);
                            break;
                        case 'LIKE %...%': 
                            condiciones.push(`${col} LIKE :${paramName}_contains_${index}`);
                            break;
                        case 'LIKE %...': 
                            condiciones.push(`${col} LIKE :${paramName}_starts_${index}`);
                            break;
                        case 'BETWEEN': case 'NOT BETWEEN': 
                            condiciones.push(`${col} ${f.operador} :${paramName}_from_${index} AND :${paramName}_to_${index}`);
                            break;
                        case 'IN': case 'NOT IN': 
                            condiciones.push(`${col} ${f.operador} (:${paramName}_in_${index})`);
                            break;
                        case 'TODAY': 
                            condiciones.push(`${col} = CURDATE()`);
                            break;
                        case 'THIS_WEEK': 
                            condiciones.push(`YEARWEEK(${col}) = YEARWEEK(CURDATE())`);
                            break;
                        case 'THIS_MONTH': 
                            condiciones.push(`MONTH(${col}) = MONTH(CURDATE())`);
                            break;
                        case 'THIS_YEAR': 
                            condiciones.push(`YEAR(${col}) = YEAR(CURDATE())`);
                            break;
                        case 'IS NULL': case 'IS NOT NULL': 
                            condiciones.push(`${col} ${f.operador}`);
                            break;
                        default: 
                            if (f.operador === '=' || f.operador === '!=' || f.operador === '>' || f.operador === '<' || f.operador === '>=' || f.operador === '<=') {
                                condiciones.push(`${col} ${f.operador} :${paramName}_${index}`);
                            } else {
                                condiciones.push(`${col} ${f.operador} :${paramName}_${index}`);
                            }
                            break;
                    }
                }
            });
            
            if (condiciones.length > 0) {
                sql += '\nWHERE ' + condiciones.join(' AND ');
            }
        }
        
        // Agregar ORDER BY si hay orden
        if (ReporteState.defaultSortBy && ReporteState.defaultSortBy.length > 0) {
            const ordenes = [];
            ReporteState.defaultSortBy.forEach((orden, index) => {
                if (orden.columna) {
                    let col = orden.columna.includes('.') ? orden.columna : ReporteState.tabla + '.' + orden.columna;
                    ordenes.push(`${col} ${orden.direccion || 'ASC'}`);
                }
            });
            
            if (ordenes.length > 0) {
                sql += '\nORDER BY ' + ordenes.join(', ');
            }
        }
        
        // Agregar LIMIT por defecto
        sql += '\nLIMIT 1000';
        
        console.log('✅ SQL generado exitosamente con parámetros dinámicos');
        return sql;
        
    } catch (error) {
        console.error('❌ Error al generar SQL:', error);
        return '-- Error al generar SQL: ' + error.message;
    }
}

// Función para generar y sincronizar SQL personalizado
function generarYSincronizarSQL() {
    try {
        // Generar SQL usando la lógica existente
        let sql = generarSQL();
        
        // Agregar comentarios con información del reporte
        const columnasSeleccionadas = window.selectedColumns || [];
        sql += '\n\n-- Reporte generado automáticamente';
        sql += '\n-- Tabla principal: ' + (ReporteState.tabla || 'No seleccionada');
        sql += '\n-- Columnas: ' + columnasSeleccionadas.length + ' seleccionadas';
        sql += '\n-- Filtros: ' + (ReporteState.defaultFilters ? ReporteState.defaultFilters.length : 0) + ' aplicados';
        sql += '\n-- Orden: ' + (ReporteState.defaultSortBy ? ReporteState.defaultSortBy.length : 0) + ' criterios';
        
        // Guardar en campo oculto
        const customSqlInput = document.getElementById('custom_sql');
        if (customSqlInput) {
            customSqlInput.value = sql;
            console.log('✅ SQL personalizado guardado:', sql.substring(0, 100) + '...');
        } else {
            console.warn('⚠️ No se encontró el campo custom_sql');
        }
    } catch (error) {
        console.error('❌ Error al generar SQL personalizado:', error);
    }
}
