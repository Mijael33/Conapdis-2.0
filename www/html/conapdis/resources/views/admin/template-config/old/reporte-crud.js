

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
                    <select class="form-select form-select-sm orden-campo">${campoOpts}</select>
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
}

// --- Eventos de filtros y orden ---
$('#addFiltroBtn').on('click', function(){
    ReporteState.defaultFilters.push({columna:'',operador:'=',valor:''});
    window.defaultFilters = ReporteState.defaultFilters; // Sincronizar
    renderFiltros();
});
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
            renderFiltros();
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
        renderFiltros();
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
        let where = '';
        if (filtros.length > 0) {
            let condiciones = [];
            filtros.forEach(f => {
                if(f.columna && f.operador) {
                    let val = f.valor || '';
                    let col = f.columna;
                    if(f.operador.toUpperCase().includes('LIKE')) {
                        val = `'%${val}%'`;
                    } else if(isNaN(val)) {
                        val = `'${val.replace(/'/g, "''")}'`;
                    }
                    condiciones.push(`${col} ${f.operador} ${val}`);
                }
            });
            if(condiciones.length > 0) {
                where = '\nWHERE ' + condiciones.join(' AND ');
            }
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
    
    // Función principal para copiar SQL al portapapeles
    function copiarSQLAlPortapapeles(event) {
        event.preventDefault();
        event.stopPropagation(); // Evitar propagación
        
        // Evitar ejecución múltiple
        if (window.copiandoSQL) {
            console.log('⚠️ Ya se está copiando, ignorando clic duplicado');
            return;
        }
        window.copiandoSQL = true;
        
        console.log('🔄 Botón copiar SQL clickeado');
        
        var sqlText = '';
        var sqlPreview = document.getElementById('sqlPreview');
        
        if (sqlPreview) {
            // Intentar obtener el texto del SQL de múltiples maneras
            var codeElement = sqlPreview.querySelector('code');
            if (codeElement) {
                sqlText = codeElement.textContent || codeElement.innerText || '';
                console.log('📝 Texto obtenido del elemento code');
            } else {
                sqlText = sqlPreview.textContent || sqlPreview.innerText || '';
                console.log('📝 Texto obtenido del elemento pre');
            }
            
            console.log('📊 Longitud del SQL:', sqlText.length);
            console.log('📄 Primeros 100 caracteres:', sqlText.substring(0, 100) + '...');
        } else {
            console.error('❌ No se encontró el elemento sqlPreview');
        }
        
        if (!sqlText || sqlText.trim() === '') {
            alert('No se encontró el SQL para copiar. Asegúrate de haber generado el SQL primero.');
            window.copiandoSQL = false; // Resetear flag
            return;
        }
        
        // Intentar copiar usando diferentes métodos
        copiarTextoAlPortapapeles(sqlText, event.target);
    }
    
    // Función robusta para copiar texto al portapapeles
    function copiarTextoAlPortapapeles(texto, boton) {
        console.log('🔄 Intentando copiar texto al portapapeles...');
        console.log('🔒 isSecureContext:', window.isSecureContext);
        console.log('📋 navigator.clipboard disponible:', !!navigator.clipboard);
        
        // Método 1: Usar la API moderna del portapapeles si está disponible
        if (navigator.clipboard && window.isSecureContext) {
            console.log('✨ Usando navigator.clipboard API');
            navigator.clipboard.writeText(texto).then(function() {
                console.log('✅ Copiado exitosamente con navigator.clipboard');
                mostrarFeedback(boton, true);
            }).catch(function(err) {
                console.warn('❌ Error con navigator.clipboard:', err);
                // Usar método alternativo
                copiarConMetodoAlternativo(texto, boton);
            });
        } else {
            console.log('⚠️ navigator.clipboard no disponible, usando método alternativo');
            // Método 2: Usar método alternativo
            copiarConMetodoAlternativo(texto, boton);
        }
    }
    
    // Método alternativo para copiar usando textarea
    function copiarConMetodoAlternativo(texto, boton) {
        console.log('🔄 Usando método alternativo para copiar (textarea + execCommand)...');
        
        // Método 1: Textarea tradicional
        var exito = false;
        try {
            var textarea = document.createElement('textarea');
            textarea.value = texto;
            textarea.style.position = 'fixed';
            textarea.style.left = '-9999px';
            textarea.style.top = '-9999px';
            textarea.style.opacity = '0';
            textarea.style.pointerEvents = 'none';
            textarea.style.zIndex = '-1';
            textarea.setAttribute('readonly', '');
            textarea.setAttribute('contenteditable', 'true');
            
            document.body.appendChild(textarea);
            
            // Múltiples intentos de selección
            textarea.focus();
            textarea.select();
            
            // Intentar diferentes métodos de selección
            if (textarea.setSelectionRange) {
                textarea.setSelectionRange(0, textarea.value.length);
            }
            
            // Método adicional para iOS
            if (textarea.createTextRange) {
                var range = textarea.createTextRange();
                range.select();
            }
            
            exito = document.execCommand('copy');
            console.log('📋 Resultado de execCommand:', exito);
            
            document.body.removeChild(textarea);
            
        } catch (err) {
            console.error('❌ Error con método textarea:', err);
        }
        
        // Método 2: Si el anterior falla, intentar con input
        if (!exito) {
            console.log('🔄 Intentando método alternativo con input...');
            try {
                var input = document.createElement('input');
                input.type = 'text';
                input.value = texto;
                input.style.position = 'fixed';
                input.style.left = '-9999px';
                input.style.top = '-9999px';
                input.style.opacity = '0';
                
                document.body.appendChild(input);
                input.focus();
                input.select();
                
                exito = document.execCommand('copy');
                console.log('📋 Resultado de execCommand (input):', exito);
                
                document.body.removeChild(input);
                
            } catch (err) {
                console.error('❌ Error con método input:', err);
            }
        }
        
        // Método 3: Solución manual como última opción
        if (!exito) {
            console.log('⚠️ Métodos automáticos fallaron, mostrando solución manual');
            mostrarSolucionManual(texto, boton);
            // Nota: El flag se resetea cuando se cierra el modal manual
            return;
        }
        
        // Verificar si realmente se copió
        setTimeout(function() {
            verificarCopiado(texto, exito, boton);
        }, 100);
    }
    
    // Función para verificar si el texto realmente se copió
    function verificarCopiado(textoOriginal, exitoReportado, boton) {
        console.log('🔍 Verificando si el texto se copió realmente...');
        
        // Solo podemos verificar con navigator.clipboard si está disponible
        if (navigator.clipboard && navigator.clipboard.readText) {
            navigator.clipboard.readText().then(function(textoPortapapeles) {
                var realmenteCopiado = textoPortapapeles === textoOriginal;
                console.log('✅ Verificación real:', realmenteCopiado);
                
                if (!realmenteCopiado) {
                    console.log('❌ El texto no se copió realmente, mostrando solución manual');
                    mostrarSolucionManual(textoOriginal, boton);
                } else {
                    console.log('✅ Texto verificado en portapapeles');
                    mostrarFeedback(boton, true);
                    window.copiandoSQL = false; // Resetear flag
                }
            }).catch(function(err) {
                console.log('⚠️ No se pudo verificar el portapapeles:', err);
                // Asumir que funcionó si execCommand dijo que sí
                mostrarFeedback(boton, exitoReportado);
                window.copiandoSQL = false; // Resetear flag
            });
        } else {
            // Sin verificación disponible, mostrar solución manual si hay dudas
            console.log('⚠️ No se puede verificar, mostrando solución manual por seguridad');
            mostrarSolucionManual(textoOriginal, boton);
        }
    }
    
    // Función para mostrar solución manual
    function mostrarSolucionManual(texto, boton) {
        console.log('📋 Mostrando solución manual para copiar');
        
        // Limpiar modales anteriores si existen
        var modalAnterior = document.getElementById('modalCopiado');
        if (modalAnterior) {
            console.log('🗑️ Removiendo modal anterior');
            modalAnterior.remove();
        }
        
        // Crear modal con el texto seleccionable
        var modal = document.createElement('div');
        modal.id = 'modalCopiado';
        modal.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 10000;
            display: flex;
            align-items: center;
            justify-content: center;
        `;
        
        var contenido = document.createElement('div');
        contenido.style.cssText = `
            background: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 90%;
            max-height: 80%;
            overflow: auto;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        `;
        
                 contenido.innerHTML = `
            <h5 style="margin-bottom: 15px; color: #333;">📋 Copiar SQL manualmente</h5>
            <p style="margin-bottom: 15px; color: #666;">Selecciona todo el texto y copia con Ctrl+C (Cmd+C en Mac):</p>
            <textarea readonly style="width: 100%; height: 300px; font-family: monospace; font-size: 12px; border: 1px solid #ddd; padding: 10px; border-radius: 4px;" id="textoManual">${texto}</textarea>
            <div style="margin-top: 15px; text-align: right;">
                <button onclick="document.getElementById('textoManual').select(); document.execCommand('copy'); alert('¡Intentado copiar!');" style="background: #007bff; color: white; border: none; padding: 8px 16px; border-radius: 4px; margin-right: 10px; cursor: pointer;">🔄 Intentar copiar</button>
                <button onclick="document.getElementById('modalCopiado').remove(); window.copiandoSQL = false;" style="background: #28a745; color: white; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer;">✅ Cerrar</button>
            </div>
        `;
        
        modal.appendChild(contenido);
        document.body.appendChild(modal);
        
        // Seleccionar automáticamente el texto
        setTimeout(function() {
            var textareaManual = document.getElementById('textoManual');
            if (textareaManual) {
                textareaManual.focus();
                textareaManual.select();
            }
        }, 100);
        
        // Cerrar con Escape
        var cerrarConEscape = function(e) {
            if (e.key === 'Escape' && document.getElementById('modalCopiado')) {
                document.getElementById('modalCopiado').remove();
                window.copiandoSQL = false;
                document.removeEventListener('keydown', cerrarConEscape);
            }
        };
        document.addEventListener('keydown', cerrarConEscape);
    }
    
    // Mostrar feedback visual
    function mostrarFeedback(boton, exito) {
        console.log('💬 Mostrando feedback visual:', exito ? 'Éxito' : 'Error');
        
        // Remover badge anterior si existe
        var badgeAnterior = document.getElementById('copiedBadge');
        if (badgeAnterior) {
            badgeAnterior.remove();
        }
        
        var badge = document.createElement('span');
        badge.id = 'copiedBadge';
        badge.className = exito ? 'badge bg-success ms-2' : 'badge bg-danger ms-2';
        badge.style.fontSize = '0.9em';
        badge.style.fontWeight = 'bold';
        badge.textContent = exito ? '¡Copiado!' : 'Error al copiar';
        
        // Insertar después del botón
        if (boton && boton.parentNode) {
            boton.parentNode.insertBefore(badge, boton.nextSibling);
            console.log('✅ Badge insertado correctamente');
        } else {
            console.error('❌ No se pudo insertar el badge - botón o parent no encontrado');
        }
        
        // Remover después de unos segundos
        setTimeout(function() {
            if (badge && badge.parentNode) {
                badge.parentNode.removeChild(badge);
                console.log('🗑️ Badge removido automáticamente');
            }
            // Resetear flag si fue exitoso
            if (exito) {
                window.copiandoSQL = false;
            }
        }, exito ? 2000 : 3000);
    }
    
    // Función para escapar HTML y evitar XSS
    function escapeHtml(text) {
        return text
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/\"/g, "&quot;")
            .replace(/'/g, "&#039;");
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
            renderFiltros();
            renderOrden();
        }, 500);
    } else {
        console.log('ℹ️ No hay filtros ni órdenes guardados para renderizar');
    }
    
    // Configurar el botón copiar SQL desde el inicio
    configurarBotonCopiar();
});
