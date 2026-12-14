/**
 * Módulo de SQL y Formularios para Generador de Reportes
 * Maneja la generación de SQL, copiado y validación de formularios
 */

// Módulo para manejar SQL personalizado
const ReporteSQL = {
    // Generar SQL desde selecciones visuales
    generateSQL() {
        const tabla = $('#main_table').val();
        const campos = ReporteState.getSelectedColumns();
        const filtros = ReporteState.getDefaultFilters();
        const ordenamiento = ReporteState.getDefaultSortBy();
        
        if (!tabla) {
            alert('Debes seleccionar una tabla principal');
            return;
        }
        
        if (campos.length === 0) {
            alert('Debes seleccionar al menos un campo');
            return;
        }
        
        let sql = `SELECT ${campos.join(', ')} FROM ${tabla}`;
        
        // Agregar filtros WHERE
        if (filtros.length > 0) {
            const whereConditions = filtros
                .filter(f => f.campo && f.operador)
                .map(f => {
                    if (f.operador === 'IS NULL' || f.operador === 'IS NOT NULL') {
                        return `${f.campo} ${f.operador}`;
                    } else if (f.operador === 'IN' || f.operador === 'NOT IN') {
                        const valores = f.valor.split(',').map(v => `'${v.trim()}'`).join(', ');
                        return `${f.campo} ${f.operador} (${valores})`;
                    } else {
                        return `${f.campo} ${f.operador} '${f.valor}'`;
                    }
                });
            
            if (whereConditions.length > 0) {
                sql += ` WHERE ${whereConditions.join(' AND ')}`;
            }
        }
        
        // Agregar ordenamiento ORDER BY
        if (ordenamiento.length > 0) {
            const orderConditions = ordenamiento
                .filter(o => o.campo)
                .map(o => `${o.campo} ${o.direccion}`);
            
            if (orderConditions.length > 0) {
                sql += ` ORDER BY ${orderConditions.join(', ')}`;
            }
        }
        
        return sql;
    },

    // Mostrar SQL en modal
    showSQLModal() {
        const sql = this.generateSQL();
        
        const modalHtml = `
            <div class="modal fade" id="sqlModal" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">SQL Generado</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <pre><code class="language-sql">${sql}</code></pre>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="button" class="btn btn-primary" id="copySQLBtn">
                                <i class="fas fa-copy"></i> Copiar SQL
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Remover modal existente si existe
        $('#sqlModal').remove();
        
        // Agregar nuevo modal
        $('body').append(modalHtml);
        
        // Mostrar modal
        const modal = new bootstrap.Modal(document.getElementById('sqlModal'));
        modal.show();
        
        // Configurar evento de copiar
        $('#copySQLBtn').off('click').on('click', function() {
            navigator.clipboard.writeText(sql).then(() => {
                alert('SQL copiado al portapapeles');
            }).catch(() => {
                // Fallback para navegadores que no soportan clipboard API
                const textArea = document.createElement('textarea');
                textArea.value = sql;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                alert('SQL copiado al portapapeles');
            });
        });
        
        // Resaltar sintaxis SQL
        if (typeof Prism !== 'undefined') {
            Prism.highlightAll();
        }
    },

    // Configurar eventos del formulario
    setupFormEvents() {
        // Botón "Ver SQL"
        $('#verSQLBtn').off('click').on('click', function() {
            ReporteSQL.showSQLModal();
        });
        
        // Manejo del envío del formulario
        $('#reporteForm').off('submit').on('submit', function(e) {
            const isSQL = ReporteState.isSQLMode();
            
            if (isSQL) {
                // En modo SQL, limpiar campos del generador visual
                $('#main_table').val('');
                $('#selected_columns').val('[]');
                $('#default_filters').val('[]');
                $('#default_sort_by').val('[]');
                
                // Validar que se haya ingresado SQL
                const customSQL = $('#custom_sql').val().trim();
                if (!customSQL) {
                    e.preventDefault();
                    alert('En modo SQL personalizado, debes ingresar una consulta SQL');
                    return false;
                }
                
                // Procesar parámetros SQL si existen
                if (typeof ReporteSQLParams !== 'undefined') {
                    const parameters = ReporteSQLParams.getConfiguredParameters();
                    console.log('📋 Parámetros SQL detectados:', parameters);
                    console.log('🔍 Formulario encontrado:', $('#reporteForm').length > 0);
                    console.log('🔍 Campos de parámetros en el formulario:', $('input[name*="sql_parameters["]').length);
                    
                    // Crear campos ocultos para los parámetros si no existen
                    parameters.forEach((param, index) => {
                        const fieldName = `sql_parameters[${index}][name]`;
                        let existingField = $(`input[name="${fieldName}"]`);
                        
                        if (existingField.length === 0) {
                            // Crear campo oculto para el nombre
                            $('<input>').attr({
                                type: 'hidden',
                                name: fieldName,
                                value: param.name
                            }).appendTo('#reporteForm');
                        }
                        
                        // Crear campos para type, required, description
                        const typeFieldName = `sql_parameters[${index}][type]`;
                        const requiredFieldName = `sql_parameters[${index}][required]`;
                        const descriptionFieldName = `sql_parameters[${index}][description]`;
                        
                        // Remover campos existentes si los hay
                        $(`input[name="${typeFieldName}"]`).remove();
                        $(`input[name="${requiredFieldName}"]`).remove();
                        $(`input[name="${descriptionFieldName}"]`).remove();
                        
                        // Crear nuevos campos ocultos
                        $('<input>').attr({
                            type: 'hidden',
                            name: typeFieldName,
                            value: param.type
                        }).appendTo('#reporteForm');
                        
                        $('<input>').attr({
                            type: 'hidden',
                            name: requiredFieldName,
                            value: param.required ? '1' : '0'
                        }).appendTo('#reporteForm');
                        
                        $('<input>').attr({
                            type: 'hidden',
                            name: descriptionFieldName,
                            value: param.description || ''
                        }).appendTo('#reporteForm');
                    });
                }
            } else {
                // En modo visual, validar campos requeridos
                const tabla = $('#main_table').val();
                const campos = ReporteState.getSelectedColumns();
                
                if (!tabla) {
                    e.preventDefault();
                    alert('Debes seleccionar una tabla principal');
                    return false;
                }
                
                if (campos.length === 0) {
                    e.preventDefault();
                    alert('Debes seleccionar al menos un campo para el reporte');
                    return false;
                }
                
                // Limpiar campo SQL
                $('#custom_sql').val('');
            }
        });
    },

    // Inicializar módulo
    init() {
        this.setupFormEvents();
    }
};

// Hacer el módulo disponible globalmente
window.ReporteSQL = ReporteSQL; 