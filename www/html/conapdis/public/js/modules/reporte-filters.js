/**
 * Módulo de Filtros y Ordenamiento para Generador de Reportes
 * Maneja la renderización y eventos de filtros y ordenamiento
 */

// Operadores básicos para filtros
const OPERADORES_BASICOS = {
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

// Operadores avanzados para filtros
const OPERADORES_AVANZADOS = {
    // Operadores de texto
    'LIKE': 'Contiene',
    'NOT LIKE': 'No contiene',
    'LIKE %...%': 'Contiene (comodín)',
    'REGEXP': 'Expresión regular',
    'NOT REGEXP': 'No coincide regex',
    'SOUNDS LIKE': 'Suena similar',
    
    // Operadores de fecha
    'DATE()': 'Fecha específica',
    'YEAR()': 'Año específico',
    'MONTH()': 'Mes específico',
    'DAY()': 'Día específico',
    'BETWEEN': 'Entre fechas',
    'NOT BETWEEN': 'Fuera de fechas',
    
    // Operadores numéricos
    'BETWEEN': 'Entre valores',
    'NOT BETWEEN': 'Fuera de rango',
    'MOD()': 'Múltiplo de',
    'DIV': 'División entera',
    
    // Operadores de comparación
    '<=>': 'Igual (NULL-safe)',
    'IS DISTINCT FROM': 'Diferente (NULL-safe)',
    'IS NOT DISTINCT FROM': 'Igual (NULL-safe)',
    
    // Operadores de lista
    'FIND_IN_SET': 'En conjunto',
    'JSON_CONTAINS': 'Contiene JSON',
    'JSON_SEARCH': 'Busca en JSON'
};

// Operadores por tipo de dato
const OPERADORES_POR_TIPO = {
    'text': ['=', '!=', 'LIKE', 'NOT LIKE', 'IS NULL', 'IS NOT NULL', 'IN', 'NOT IN', 'REGEXP', 'SOUNDS LIKE'],
    'number': ['=', '!=', '>', '<', '>=', '<=', 'BETWEEN', 'NOT BETWEEN', 'IS NULL', 'IS NOT NULL', 'IN', 'NOT IN', 'MOD()'],
    'date': ['=', '!=', '>', '<', '>=', '<=', 'BETWEEN', 'NOT BETWEEN', 'IS NULL', 'IS NOT NULL', 'DATE()', 'YEAR()', 'MONTH()', 'DAY()'],
    'boolean': ['=', '!=', 'IS NULL', 'IS NOT NULL'],
    'json': ['=', '!=', 'IS NULL', 'IS NOT NULL', 'JSON_CONTAINS', 'JSON_SEARCH']
};

// Operadores disponibles para filtros (compatibilidad)
const OPERADORES = OPERADORES_BASICOS;

// Módulo para manejar filtros y ordenamiento
const ReporteFilters = {
    // Renderizar filtros por defecto
    renderFiltros() {
        const container = $('#filtros-container');
        container.empty();
        
        const filtros = ReporteState.getDefaultFilters();
        
        filtros.forEach((filtro, index) => {
            const filtroHtml = this.createFiltroHtml(filtro, index);
            container.append(filtroHtml);
        });
        
        this.setupFiltroEvents();
    },

    // Crear HTML para un filtro
    createFiltroHtml(filtro, index) {
        const operadores = this.getOperadoresForField(filtro.campo);
        const tipo = this.detectFieldType(filtro.campo);
        const valorInput = this.generateValueInputForConfig(filtro.operador || '=', tipo, filtro.valor || '');

        return `
            <div class="filtro-item" data-index="${index}">
                <div class="row">
                    <div class="col-md-3">
                        <select class="form-control campo-filtro" name="filtros[${index}][campo]">
                            <option value="">Seleccionar campo</option>
                            ${this.getCamposOptions(filtro.campo)}
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select class="form-control operador-filtro" name="filtros[${index}][operador]">
                            ${operadores}
                        </select>
                    </div>
                    <div class="col-md-3">
                        ${valorInput}
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-sm remove-filtro">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </div>
                </div>
            </div>
        `;
    },

    // Obtener opciones de campos
    getCamposOptions(selectedCampo = '') {
        const campos = ReporteState.getCamposPorTabla();
        const tabla = $('#main_table').val();
        
        let options = '<option value="">Seleccionar campo</option>';
        
        if (campos[tabla]) {
            campos[tabla].forEach(campo => {
                const value = `${tabla}.${campo}`;
                const selected = selectedCampo === value ? 'selected' : '';
                options += `<option value="${value}" ${selected}>${tabla}.${campo}</option>`;
            });
        }
        
        return options;
    },

    // Detectar tipo de dato de un campo
    detectFieldType(campo) {
        if (!campo) return 'text';
        
        const campoLower = campo.toLowerCase();
        
        // Detectar campos de fecha
        if (campoLower.includes('fecha') || campoLower.includes('date') || 
            campoLower.includes('created') || campoLower.includes('updated') ||
            campoLower.includes('inicio') || campoLower.includes('fin')) {
            return 'date';
        }
        
        // Detectar campos numéricos
        if (campoLower.includes('id') || campoLower.includes('numero') ||
            campoLower.includes('cantidad') || campoLower.includes('precio') ||
            campoLower.includes('total') || campoLower.includes('suma') ||
            campoLower.includes('count') || campoLower.includes('amount')) {
            return 'number';
        }
        
        // Detectar campos booleanos
        if (campoLower.includes('activo') || campoLower.includes('enabled') ||
            campoLower.includes('visible') || campoLower.includes('status') ||
            campoLower.includes('is_')) {
            return 'boolean';
        }
        
        // Detectar campos JSON
        if (campoLower.includes('json') || campoLower.includes('config') ||
            campoLower.includes('settings') || campoLower.includes('metadata')) {
            return 'json';
        }
        
        return 'text';
    },

    // Obtener operadores para un tipo de dato específico
    getOperadoresForField(campo) {
        const tipo = this.detectFieldType(campo);
        const operadoresDisponibles = OPERADORES_POR_TIPO[tipo] || OPERADORES_POR_TIPO['text'];
        
        let options = '';
        operadoresDisponibles.forEach(op => {
            const label = OPERADORES_AVANZADOS[op] || OPERADORES_BASICOS[op] || op;
            options += `<option value="${op}">${label}</option>`;
        });
        
        return options;
    },

    // Generar input de valor según el operador
    generateValueInputForConfig(operador, tipo, valor = '') {
        switch (operador) {
            case 'BETWEEN':
            case 'NOT BETWEEN':
                return `
                    <div class="row">
                        <div class="col-md-6">
                            <input type="${tipo === 'date' ? 'date' : 'text'}" 
                                   class="form-control" 
                                   name="valor_inicio" 
                                   placeholder="Valor inicial">
                        </div>
                        <div class="col-md-6">
                            <input type="${tipo === 'date' ? 'date' : 'text'}" 
                                   class="form-control" 
                                   name="valor_fin" 
                                   placeholder="Valor final">
                        </div>
                    </div>
                `;
            case 'IN':
            case 'NOT IN':
                return `
                    <textarea class="form-control" 
                              name="valor" 
                              placeholder="Valores separados por comas">${valor}</textarea>
                `;
            case 'IS NULL':
            case 'IS NOT NULL':
                return '<span class="text-muted">No requiere valor</span>';
            case 'LIKE %...%':
                return `
                    <input type="text" 
                           class="form-control" 
                           name="valor" 
                           placeholder="Texto a buscar"
                           value="${valor}">
                `;
            default:
                return `
                    <input type="${tipo === 'date' ? 'date' : tipo === 'number' ? 'number' : 'text'}" 
                           class="form-control" 
                           name="valor" 
                           placeholder="Valor"
                           value="${valor}">
                `;
        }
    },

    // Configurar eventos de filtros
    setupFiltroEvents() {
        // Eliminar filtro
        $('.remove-filtro').off('click').on('click', function() {
            $(this).closest('.filtro-item').remove();
            ReporteFilters.updateFiltrosIndexes();
        });

        // Cambio de campo - actualizar operadores
        $('.campo-filtro').off('change').on('change', function() {
            const campo = $(this).val();
            const operadorSelect = $(this).closest('.filtro-item').find('.operador-filtro');
            ReporteFilters.updateOperadores(operadorSelect, campo);
        });

        // Cambio de operador - actualizar input de valor
        $('.operador-filtro').off('change').on('change', function() {
            const operador = $(this).val();
            const campo = $(this).closest('.filtro-item').find('.campo-filtro').val();
            const tipo = ReporteFilters.detectFieldType(campo);
            const valorContainer = $(this).closest('.filtro-item').find('.valor-filtro').parent();
            
            const nuevoInput = ReporteFilters.generateValueInputForConfig(operador, tipo, '');
            valorContainer.html(nuevoInput);
        });

        // Cambiar campo
        $('.campo-filtro').off('change').on('change', function() {
            const campo = $(this).val();
            const operador = $(this).closest('.filtro-item').find('.operador-filtro');
            
            // Actualizar operadores según el tipo de campo
            ReporteFilters.updateOperadores(operador, campo);
        });
    },

    // Actualizar operadores según el campo
    updateOperadores(operadorSelect, campo) {
        const operadores = this.getOperadoresForField(campo);
        operadorSelect.html(operadores);
        
        // Actualizar el input de valor según el operador seleccionado
        const valorContainer = operadorSelect.closest('.filtro-item').find('.valor-filtro').parent();
        const operadorActual = operadorSelect.val();
        const tipo = this.detectFieldType(campo);
        
        if (operadorActual) {
            const nuevoInput = this.generateValueInputForConfig(operadorActual, tipo, '');
            valorContainer.html(nuevoInput);
        }
    },

    // Actualizar índices de filtros
    updateFiltrosIndexes() {
        $('.filtro-item').each(function(index) {
            $(this).attr('data-index', index);
            $(this).find('select, input').each(function() {
                const name = $(this).attr('name');
                if (name) {
                    const newName = name.replace(/\[\d+\]/, `[${index}]`);
                    $(this).attr('name', newName);
                }
            });
        });
    },

    // Agregar nuevo filtro
    addFiltro() {
        const container = $('#filtros-container');
        const index = container.children().length;
        
        const nuevoFiltro = {
            campo: '',
            operador: '=',
            valor: ''
        };
        
        const filtroHtml = this.createFiltroHtml(nuevoFiltro, index);
        container.append(filtroHtml);
        
        this.setupFiltroEvents();
    },

    // Renderizar ordenamiento
    renderOrdenamiento() {
        const container = $('#ordenamiento-container');
        container.empty();
        
        const ordenamiento = ReporteState.getDefaultSortBy();
        
        ordenamiento.forEach((orden, index) => {
            const ordenHtml = this.createOrdenHtml(orden, index);
            container.append(ordenHtml);
        });
        
        this.setupOrdenamientoEvents();
    },

    // Crear HTML para ordenamiento
    createOrdenHtml(orden, index) {
        return `
            <div class="orden-item" data-index="${index}">
                <div class="row">
                    <div class="col-md-4">
                        <select class="form-control campo-orden" name="ordenamiento[${index}][campo]">
                            <option value="">Seleccionar campo</option>
                            ${this.getCamposOptions(orden.campo)}
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-control direccion-orden" name="ordenamiento[${index}][direccion]">
                            <option value="ASC" ${orden.direccion === 'ASC' ? 'selected' : ''}>Ascendente</option>
                            <option value="DESC" ${orden.direccion === 'DESC' ? 'selected' : ''}>Descendente</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="button" class="btn btn-danger btn-sm remove-orden">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    </div>
                </div>
            </div>
        `;
    },

    // Configurar eventos de ordenamiento
    setupOrdenamientoEvents() {
        $('.remove-orden').off('click').on('click', function() {
            $(this).closest('.orden-item').remove();
            ReporteFilters.updateOrdenamientoIndexes();
        });
    },

    // Actualizar índices de ordenamiento
    updateOrdenamientoIndexes() {
        $('.orden-item').each(function(index) {
            $(this).attr('data-index', index);
            $(this).find('select').each(function() {
                const name = $(this).attr('name');
                if (name) {
                    const newName = name.replace(/\[\d+\]/, `[${index}]`);
                    $(this).attr('name', newName);
                }
            });
        });
    },

    // Agregar nuevo ordenamiento
    addOrdenamiento() {
        const container = $('#ordenamiento-container');
        const index = container.children().length;
        
        const nuevoOrden = {
            campo: '',
            direccion: 'ASC'
        };
        
        const ordenHtml = this.createOrdenHtml(nuevoOrden, index);
        container.append(ordenHtml);
        
        this.setupOrdenamientoEvents();
    },

    // Inicializar módulo
    init() {
        console.log('🔧 Inicializando ReporteFilters...');
        // Renderizar filtros y ordenamiento iniciales
        this.renderFiltros();
        this.renderOrdenamiento();
        console.log('✅ ReporteFilters inicializado');
    }
};

// Hacer el módulo disponible globalmente
window.ReporteFilters = ReporteFilters; 