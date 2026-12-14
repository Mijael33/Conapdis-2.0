/**
 * Módulo de Campos para Generador de Reportes
 * Maneja la renderización y eventos de campos seleccionados
 */

// Módulo para manejar campos seleccionables
const ReporteFields = {
    // Renderizar campos de la tabla principal
    renderCamposTabla() {
        const tabla = $('#main_table').val();
        if (!tabla) {
            console.log('⚠️ No hay tabla seleccionada');
            return;
        }
        
        console.log('📋 Renderizando campos para tabla:', tabla);
        
        const camposDisponibles = window.camposPorTabla[tabla] || [];
        const selectedColumns = ReporteState.getSelectedColumns();
        
        console.log('📋 Campos disponibles:', camposDisponibles);
        console.log('📋 Campos seleccionados:', selectedColumns);
        
        // Limpiar lista de campos
        const camposList = $('#campos-list');
        camposList.empty();
        
        if (camposDisponibles.length === 0) {
            camposList.append(`
                <li class="list-group-item text-muted bg-transparent">
                    <small>No hay campos disponibles para esta tabla.</small>
                </li>
            `);
            return;
        }
        
        // Agregar campos disponibles
        camposDisponibles.forEach(campo => {
            const campoCompleto = `${tabla}.${campo}`;
            const isSelected = selectedColumns.includes(campoCompleto);
            
            const campoHtml = `
                <li class="list-group-item bg-transparent border-0 py-1">
                    <div class="form-check">
                        <input class="form-check-input campo-checkbox" 
                               type="checkbox" 
                               id="campo_${tabla}_${campo}"
                               data-campo="${campoCompleto}"
                               ${isSelected ? 'checked' : ''}>
                        <label class="form-check-label small" for="campo_${tabla}_${campo}">
                            ${campo}
                        </label>
                    </div>
                </li>
            `;
            camposList.append(campoHtml);
        });
        
        // Actualizar campos del reporte
        this.updateCamposReporte();
        
        // Configurar eventos
        this.setupCampoEvents();
    },

    // Actualizar lista de campos del reporte
    updateCamposReporte() {
        const selectedColumns = ReporteState.getSelectedColumns();
        const camposReporteList = $('#campos-reporte-list');
        
        camposReporteList.empty();
        
        if (selectedColumns.length === 0) {
            camposReporteList.append(`
                <li class="list-group-item text-muted bg-transparent">
                    <small>No hay campos seleccionados.</small>
                </li>
            `);
        } else {
            selectedColumns.forEach(campo => {
                const campoHtml = `
                    <li class="list-group-item bg-transparent border-0 py-1">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span class="small">${campo}</span>
                            <button type="button" class="btn btn-sm btn-outline-danger ms-auto" 
                                    onclick="ReporteFields.removeCampo('${campo}')">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </li>
                `;
                camposReporteList.append(campoHtml);
            });
        }
    },

    // Remover campo del reporte
    removeCampo(campo) {
        let selectedColumns = ReporteState.getSelectedColumns();
        selectedColumns = selectedColumns.filter(c => c !== campo);
        ReporteState.setSelectedColumns(selectedColumns);
        
        // Actualizar checkbox
        $(`input[data-campo="${campo}"]`).prop('checked', false);
        
        // Actualizar vista
        this.updateCamposReporte();
        this.updateHiddenInput();
    },

    // Configurar eventos de campos
    setupCampoEvents() {
        $('.campo-checkbox').off('change').on('change', function() {
            const campo = $(this).data('campo');
            const isChecked = $(this).is(':checked');
            
            console.log('🔘 Campo cambiado:', campo, 'checked:', isChecked);
            
            let selectedColumns = ReporteState.getSelectedColumns();
            
            if (isChecked && !selectedColumns.includes(campo)) {
                selectedColumns.push(campo);
            } else if (!isChecked && selectedColumns.includes(campo)) {
                selectedColumns = selectedColumns.filter(c => c !== campo);
            }
            
            ReporteState.setSelectedColumns(selectedColumns);
            ReporteFields.updateCamposReporte();
            ReporteFields.updateHiddenInput();
        });
    },

    // Actualizar input oculto con campos seleccionados
    updateHiddenInput() {
        const selectedColumns = ReporteState.getSelectedColumns();
        $('#selected_columns_json').val(JSON.stringify(selectedColumns));
        console.log('💾 Guardando campos seleccionados:', selectedColumns);
    },

    // Renderizar campos de tablas relacionadas
    renderCamposRelacionados() {
        const tabla = $('#main_table').val();
        if (!tabla) return;
        
        const relaciones = window.relaciones[tabla] || [];
        console.log('🔗 Relaciones encontradas:', relaciones);
        
        const accordion = $('#relacionesAccordion');
        accordion.empty();
        
        relaciones.forEach((relacion, index) => {
            const relacionHtml = this.createRelacionHtml(relacion, index);
            accordion.append(relacionHtml);
        });
    },

    // Crear HTML para una relación
    createRelacionHtml(relacion, index) {
        const tablaRelacionada = relacion.tabla_relacionada;
        const camposRelacionados = window.camposPorTabla[tablaRelacionada] || [];
        const selectedColumns = ReporteState.getSelectedColumns();
        
        let camposHtml = '';
        camposRelacionados.forEach(campo => {
            const campoCompleto = `${tablaRelacionada}.${campo}`;
            const isSelected = selectedColumns.includes(campoCompleto);
            
            camposHtml += `
                <li class="list-group-item bg-transparent border-0 py-1">
                    <div class="form-check">
                        <input class="form-check-input campo-relacionado-checkbox" 
                               type="checkbox" 
                               id="relacion_${tablaRelacionada}_${campo}"
                               data-campo="${campoCompleto}"
                               ${isSelected ? 'checked' : ''}>
                        <label class="form-check-label small" for="relacion_${tablaRelacionada}_${campo}">
                            ${campo}
                        </label>
                    </div>
                </li>
            `;
        });
        
        return `
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading${index}">
                    <button class="accordion-button collapsed" type="button" 
                            data-bs-toggle="collapse" data-bs-target="#collapse${index}">
                        <i class="bi bi-link-45deg me-2"></i>
                        ${tablaRelacionada} (${relacion.tipo})
                    </button>
                </h2>
                <div id="collapse${index}" class="accordion-collapse collapse" 
                     data-bs-parent="#relacionesAccordion">
                    <div class="accordion-body p-0">
                        <ul class="list-group list-group-flush">
                            ${camposHtml}
                        </ul>
                    </div>
                </div>
            </div>
        `;
    },

    // Configurar eventos de campos relacionados
    setupRelacionadoEvents() {
        $('.campo-relacionado-checkbox').off('change').on('change', function() {
            const campo = $(this).data('campo');
            const isChecked = $(this).is(':checked');
            
            console.log('🔘 Campo relacionado cambiado:', campo, 'checked:', isChecked);
            
            let selectedColumns = ReporteState.getSelectedColumns();
            
            if (isChecked && !selectedColumns.includes(campo)) {
                selectedColumns.push(campo);
            } else if (!isChecked && selectedColumns.includes(campo)) {
                selectedColumns = selectedColumns.filter(c => c !== campo);
            }
            
            ReporteState.setSelectedColumns(selectedColumns);
            ReporteFields.updateCamposReporte();
            ReporteFields.updateHiddenInput();
        });
    },

    // Inicializar módulo
    init() {
        console.log('🔧 Inicializando ReporteFields...');
        this.setupCampoEvents();
        this.setupRelacionadoEvents();
        this.updateHiddenInput();
        console.log('✅ ReporteFields inicializado');
    }
};

// Hacer el módulo disponible globalmente
window.ReporteFields = ReporteFields; 