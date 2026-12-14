/**
 * Módulo de Parámetros Dinámicos SQL
 * Maneja la extracción, validación y generación de formularios para parámetros SQL
 */

const ReporteSQLParams = {
    // Inicializar el módulo
    init() {
        console.log('🔧 Inicializando ReporteSQLParams...');
        console.log('🔧 Módulo ReporteSQLParams cargado correctamente');
        
        // Verificar que los elementos necesarios existan
        const textarea = document.getElementById('custom_sql');
        const container = document.getElementById('sql-params-container');
        
        console.log('🔍 Textarea encontrado:', !!textarea);
        console.log('🔍 Contenedor encontrado:', !!container);
        
        if (textarea) {
            console.log('📝 Valor inicial del textarea:', textarea.value);
        }
        
        this.setupParameterDetection();
        this.loadExistingParameters();
        console.log('✅ ReporteSQLParams inicializado');
    },

    // Cargar parámetros existentes (para edición)
    loadExistingParameters() {
        // Verificar si estamos en modo edición y hay parámetros guardados
        const textarea = document.getElementById('custom_sql');
        if (!textarea || !textarea.value) return;

        // Buscar parámetros existentes en el DOM (pasados desde PHP)
        const existingParams = window.existingSqlParameters || [];
        console.log('📋 Parámetros existentes encontrados:', existingParams);

        if (existingParams.length > 0) {
            // Renderizar formulario con parámetros existentes
            this.renderParameterFormWithExisting(existingParams);
        }
    },

    // Renderizar formulario con parámetros existentes
    renderParameterFormWithExisting(existingParams) {
        const container = document.getElementById('sql-params-container');
        if (!container) {
            console.warn('⚠️ Contenedor de parámetros no encontrado');
            return;
        }

        let html = `
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-gear me-2"></i>Parámetros Dinámicos</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Estos parámetros se mostrarán al ejecutar el reporte para que el usuario pueda filtrar los datos.
                    </p>
        `;

        existingParams.forEach((param, index) => {
            html += this.createParameterFieldWithValue(param, index);
        });

        html += `
                </div>
            </div>
        `;

        container.innerHTML = html;
        
        // Establecer el tipo anterior para todos los selects
        document.querySelectorAll('select[name*="[type]"]').forEach(select => {
            select.setAttribute('data-previous-type', select.value);
        });
        
        this.setupParameterEvents();
    },

    // Crear campo de parámetro con valor existente
    createParameterFieldWithValue(param, index) {
        const fieldId = `param_${param.name}`;
        const fieldName = `sql_parameters[${index}]`;
        
        let inputHtml = '';
        
        switch (param.type) {
            case 'date':
                inputHtml = `
                    <input type="date" 
                           class="form-control" 
                           id="${fieldId}" 
                           name="${fieldName}[value]" 
                           value="${param.default_value || ''}"
                           placeholder="Selecciona fecha">
                `;
                break;
            case 'number':
                inputHtml = `
                    <input type="number" 
                           class="form-control" 
                           id="${fieldId}" 
                           name="${fieldName}[value]" 
                           value="${param.default_value || ''}"
                           placeholder="Ingresa número">
                `;
                break;
            case 'boolean':
                const selected1 = (param.default_value === '1' || param.default_value === true) ? 'selected' : '';
                const selected0 = (param.default_value === '0' || param.default_value === false) ? 'selected' : '';
                inputHtml = `
                    <select class="form-select" id="${fieldId}" name="${fieldName}[value]">
                        <option value="">Selecciona...</option>
                        <option value="1" ${selected1}>Sí / Activo</option>
                        <option value="0" ${selected0}>No / Inactivo</option>
                    </select>
                `;
                break;
            default:
                inputHtml = `
                    <input type="text" 
                           class="form-control" 
                           id="${fieldId}" 
                           name="${fieldName}[value]" 
                           value="${param.default_value || ''}"
                           placeholder="Ingresa valor">
                `;
        }

        return `
            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="${fieldId}" class="form-label">
                        ${param.name.replace(/_/g, ' ').toUpperCase()}
                        <span class="text-danger">*</span>
                    </label>
                    <input type="hidden" name="${fieldName}[name]" value="${param.name}">
                </div>
                <div class="col-md-4">
                    ${inputHtml}
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="${fieldName}[type]" data-previous-type="${param.type}">
                        <option value="text" ${param.type === 'text' ? 'selected' : ''}>Texto</option>
                        <option value="number" ${param.type === 'number' ? 'selected' : ''}>Número</option>
                        <option value="date" ${param.type === 'date' ? 'selected' : ''}>Fecha</option>
                        <option value="boolean" ${param.type === 'boolean' ? 'selected' : ''}>Booleano</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check">
                        <input type="hidden" name="${fieldName}[required]" value="0">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="${fieldName}[required]" 
                               value="1"
                               ${param.required ? 'checked' : ''}>
                        <label class="form-check-label">Requerido</label>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-12">
                    <input type="text" 
                           class="form-control" 
                           name="${fieldName}[description]" 
                           value="${param.description || ''}"
                           placeholder="Descripción del parámetro">
                </div>
            </div>
            <hr>
        `;
    },

    // Configurar detección de parámetros
    setupParameterDetection() {
        console.log('🔧 Configurando detección de parámetros...');
        
        const textarea = document.getElementById('custom_sql');
        const paramsContainer = document.getElementById('sql-params-container');
        
        if (!textarea) {
            console.warn('⚠️ Textarea SQL no encontrado');
            return;
        }

        console.log('✅ Textarea SQL encontrado:', textarea);

        // Función para detectar y mostrar parámetros
        const detectParameters = () => {
            console.log('🔍 Detectando parámetros...');
            const sql = textarea.value;
            console.log('📝 SQL actual:', sql);
            const parameters = this.extractParameters(sql);
            this.renderParameterForm(parameters);
        };

        // Eventos para detectar cambios
        textarea.addEventListener('input', detectParameters);
        textarea.addEventListener('blur', detectParameters);

        // Detección inicial solo si hay SQL
        console.log('🚀 Ejecutando detección inicial...');
        if (textarea.value.trim()) {
            detectParameters();
        }
    },

    // Extraer parámetros del SQL
    extractParameters(sql) {
        if (!sql) return [];
        
        console.log('🔍 Extrayendo parámetros del SQL:', sql);
        
        // Buscar parámetros tipo :param
        const paramRegex = /:(\w+)/g;
        const parameters = [];
        let match;

        while ((match = paramRegex.exec(sql)) !== null) {
            const paramName = match[1];
            console.log('🔍 Parámetro encontrado:', paramName);
            
            if (!parameters.find(p => p.name === paramName)) {
                const param = {
                    name: paramName,
                    type: this.detectParameterType(sql, paramName),
                    required: true,
                    description: this.generateParameterDescription(paramName)
                };
                parameters.push(param);
                console.log('✅ Parámetro agregado:', param);
            }
        }

        console.log('📋 Parámetros extraídos:', parameters);
        return parameters;
    },

    // Detectar tipo de parámetro basado en el contexto SQL
    detectParameterType(sql, paramName) {
        const context = sql.toLowerCase();
        const paramContext = context.substring(context.indexOf(':' + paramName.toLowerCase()));
        
        // Detectar tipo basado en el contexto
        if (paramContext.includes('date') || paramContext.includes('fecha')) {
            return 'date';
        } else if (paramContext.includes('id') || paramContext.includes('numero')) {
            return 'number';
        } else if (paramContext.includes('activo') || paramContext.includes('estado')) {
            return 'boolean';
        } else if (paramContext.includes('like') || paramContext.includes('contains')) {
            return 'text';
        } else {
            return 'text'; // Por defecto
        }
    },

    // Generar descripción del parámetro
    generateParameterDescription(paramName) {
        const descriptions = {
            'fecha_inicio': 'Fecha de inicio del período',
            'fecha_fin': 'Fecha de fin del período',
            'depto': 'Departamento o área',
            'activo': 'Estado activo (1) o inactivo (0)',
            'usuario': 'Nombre o ID del usuario',
            'estado': 'Estado del registro',
            'tipo': 'Tipo de documento o registro',
            'categoria': 'Categoría o clasificación',
            'anio': 'Año de referencia',
            'mes': 'Mes de referencia (1-12)',
            'dia': 'Día de referencia (1-31)',
            'limite': 'Límite de registros a mostrar',
            'offset': 'Número de registros a omitir'
        };

        return descriptions[paramName] || `Valor para ${paramName}`;
    },

    // Renderizar formulario de parámetros
    renderParameterForm(parameters) {
        console.log('🎨 Renderizando formulario de parámetros:', parameters);
        
        const container = document.getElementById('sql-params-container');
        if (!container) {
            console.warn('⚠️ Contenedor de parámetros no encontrado');
            return;
        }

        console.log('📦 Contenedor encontrado:', container);

        if (parameters.length === 0) {
            console.log('ℹ️ No hay parámetros para renderizar');
            container.innerHTML = `
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    No se detectaron parámetros dinámicos en la consulta SQL.
                    <br><small>Usa <code>:param</code> para crear filtros dinámicos.</small>
                </div>
            `;
            return;
        }

        // Obtener configuraciones existentes antes de re-renderizar
        const existingConfigs = this.getExistingParameterConfigs();
        console.log('🔍 Configuraciones existentes:', existingConfigs);

        let html = `
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-gear me-2"></i>Parámetros Dinámicos</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Estos parámetros se mostrarán al ejecutar el reporte para que el usuario pueda filtrar los datos.
                    </p>
        `;

        parameters.forEach((param, index) => {
            // Buscar configuración existente para este parámetro
            const existingConfig = existingConfigs.find(config => config.name === param.name);
            if (existingConfig) {
                // Usar configuración existente
                param.type = existingConfig.type;
                param.required = existingConfig.required;
                param.description = existingConfig.description;
                param.value = existingConfig.value;
                console.log(`✅ Preservando configuración para ${param.name}:`, existingConfig);
            }
            html += this.createParameterField(param, index);
        });

        html += `
                </div>
            </div>
        `;

        container.innerHTML = html;
        
        // Establecer el tipo anterior para todos los selects
        document.querySelectorAll('select[name*="[type]"]').forEach(select => {
            select.setAttribute('data-previous-type', select.value);
        });
        
        this.setupParameterEvents();
    },

    // Crear campo de parámetro
    createParameterField(param, index) {
        const fieldId = `param_${param.name}`;
        const fieldName = `sql_parameters[${index}]`;
        
        let inputHtml = '';
        
        switch (param.type) {
            case 'date':
                inputHtml = `
                    <input type="date" 
                           class="form-control" 
                           id="${fieldId}" 
                           name="${fieldName}[value]" 
                           value="${param.value || ''}"
                           placeholder="Selecciona fecha">
                `;
                break;
            case 'number':
                inputHtml = `
                    <input type="number" 
                           class="form-control" 
                           id="${fieldId}" 
                           name="${fieldName}[value]" 
                           value="${param.value || ''}"
                           placeholder="Ingresa número">
                `;
                break;
            case 'boolean':
                const selected1 = (param.value === '1' || param.value === true) ? 'selected' : '';
                const selected0 = (param.value === '0' || param.value === false) ? 'selected' : '';
                inputHtml = `
                    <select class="form-select" id="${fieldId}" name="${fieldName}[value]">
                        <option value="">Selecciona...</option>
                        <option value="1" ${selected1}>Sí / Activo</option>
                        <option value="0" ${selected0}>No / Inactivo</option>
                    </select>
                `;
                break;
            default:
                inputHtml = `
                    <input type="text" 
                           class="form-control" 
                           id="${fieldId}" 
                           name="${fieldName}[value]" 
                           value="${param.value || ''}"
                           placeholder="Ingresa valor">
                `;
        }

        return `
            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="${fieldId}" class="form-label">
                        ${param.name.replace(/_/g, ' ').toUpperCase()}
                        <span class="text-danger">*</span>
                    </label>
                    <input type="hidden" name="${fieldName}[name]" value="${param.name}">
                </div>
                <div class="col-md-4">
                    ${inputHtml}
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="${fieldName}[type]" data-previous-type="${param.type}">
                        <option value="text" ${param.type === 'text' ? 'selected' : ''}>Texto</option>
                        <option value="number" ${param.type === 'number' ? 'selected' : ''}>Número</option>
                        <option value="date" ${param.type === 'date' ? 'selected' : ''}>Fecha</option>
                        <option value="boolean" ${param.type === 'boolean' ? 'selected' : ''}>Booleano</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <div class="form-check">
                        <input type="hidden" name="${fieldName}[required]" value="0">
                        <input class="form-check-input" 
                               type="checkbox" 
                               name="${fieldName}[required]" 
                               value="1"
                               ${param.required ? 'checked' : ''}>
                        <label class="form-check-label">Requerido</label>
                    </div>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-12">
                    <input type="text" 
                           class="form-control" 
                           name="${fieldName}[description]" 
                           value="${param.description || ''}" 
                           placeholder="Descripción del parámetro">
                </div>
            </div>
            <hr>
        `;
    },

    // Configurar eventos de parámetros
    setupParameterEvents() {
        // Eventos para cambios de tipo
        document.querySelectorAll('select[name*="[type]"]').forEach(select => {
            select.addEventListener('change', function() {
                const oldType = this.getAttribute('data-previous-type') || this.value;
                const newType = this.value;
                
                // Si es el primer cambio, no mostrar advertencia
                if (!this.getAttribute('data-previous-type')) {
                    this.setAttribute('data-previous-type', newType);
                    return;
                }
                
                // Si el tipo no cambió, no hacer nada
                if (oldType === newType) {
                    return;
                }
                
                // Mostrar advertencia antes de cambiar
                const confirmMessage = `¿Estás seguro de cambiar el tipo de parámetro de "${oldType}" a "${newType}"?\n\n⚠️ ADVERTENCIA: Al cambiar el tipo de dato, deberás ajustar el valor en la sentencia SQL si es necesario.`;
                
                if (!confirm(confirmMessage)) {
                    // Revertir el cambio si el usuario cancela
                    this.value = oldType;
                    return;
                }
                
                // Actualizar el tipo anterior
                this.setAttribute('data-previous-type', newType);
                
                // Obtener información del parámetro actual
                const paramNameInput = this.closest('.row').querySelector('input[name*="[name]"]');
                const paramName = paramNameInput ? paramNameInput.value : '';
                
                // Obtener el índice real del parámetro desde el nombre del campo
                const nameMatch = this.name.match(/sql_parameters\[(\d+)\]\[type\]/);
                const parameterIndex = nameMatch ? parseInt(nameMatch[1]) : 0;
                
                // Crear el nuevo parámetro con el tipo actualizado
                const newParam = {
                    name: paramName,
                    type: newType,
                    required: true,
                    description: ReporteSQLParams.generateParameterDescription(paramName)
                };
                
                // Crear el nuevo HTML del parámetro con el índice correcto
                const newHtml = ReporteSQLParams.createParameterField(newParam, parameterIndex);
                
                // Encontrar la sección completa del parámetro
                const currentRow = this.closest('.row');
                const nextRow = currentRow.nextElementSibling;
                const hrElement = nextRow ? nextRow.nextElementSibling : null;
                
                // Crear el nuevo contenido
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = newHtml;
                
                // Reemplazar la fila actual con la nueva
                const newFirstRow = tempDiv.querySelector('.row:first-child');
                if (newFirstRow) {
                    currentRow.parentNode.insertBefore(newFirstRow, currentRow);
                    currentRow.remove();
                }
                
                // Reemplazar la fila de descripción si existe
                if (nextRow && nextRow.classList.contains('row')) {
                    const newSecondRow = tempDiv.querySelector('.row:nth-child(2)');
                    if (newSecondRow) {
                        nextRow.parentNode.insertBefore(newSecondRow, nextRow);
                        nextRow.remove();
                    }
                }
                
                // Reemplazar el hr si existe
                if (hrElement && hrElement.tagName === 'HR') {
                    const newHr = tempDiv.querySelector('hr');
                    if (newHr) {
                        hrElement.parentNode.insertBefore(newHr, hrElement);
                        hrElement.remove();
                    }
                }
                
                // Reconfigurar eventos en la nueva sección
                ReporteSQLParams.setupParameterEvents();
            });
        });
    },

    // Validar parámetros antes de guardar
    validateParameters() {
        const textarea = document.getElementById('custom_sql');
        const sql = textarea.value;
        const parameters = this.extractParameters(sql);
        
        // Verificar que todos los parámetros tengan configuración
        const configuredParams = this.getConfiguredParameters();
        
        for (const param of parameters) {
            const configured = configuredParams.find(p => p.name === param.name);
            if (!configured) {
                return {
                    valid: false,
                    message: `Falta configurar el parámetro: ${param.name}`
                };
            }
        }
        
        return { valid: true };
    },

    // Obtener configuraciones existentes de parámetros
    getExistingParameterConfigs() {
        const configs = [];
        const paramInputs = document.querySelectorAll('input[name*="sql_parameters["], select[name*="sql_parameters["]');
        
        console.log('🔍 Obteniendo configuraciones existentes...');
        console.log('🔍 Total de campos encontrados:', paramInputs.length);
        
        const paramGroups = {};
        
        paramInputs.forEach((input, i) => {
            const nameMatch = input.name.match(/sql_parameters\[(\d+)\]\[(\w+)\]/);
            if (nameMatch) {
                const index = nameMatch[1];
                const field = nameMatch[2];
                let value = input.value;
                
                // Para checkboxes, usar checked en lugar de value
                if (input.type === 'checkbox') {
                    value = input.checked;
                }
                
                if (!paramGroups[index]) {
                    paramGroups[index] = {};
                }
                paramGroups[index][field] = value;
            }
        });
        
        // Convertir a array de configuraciones
        Object.values(paramGroups).forEach(param => {
            if (param.name && param.type) {
                configs.push({
                    name: param.name,
                    type: param.type,
                    required: param.required || false,
                    description: param.description || '',
                    value: param.value || ''
                });
            }
        });
        
        console.log('📋 Configuraciones existentes:', configs);
        return configs;
    },

    // Obtener parámetros configurados del formulario
    getConfiguredParameters() {
        const params = [];
        const paramInputs = document.querySelectorAll('input[name*="sql_parameters["], select[name*="sql_parameters["]');
        
        console.log('🔍 Buscando campos de parámetros...');
        console.log('🔍 Total de campos encontrados:', paramInputs.length);
        
        paramInputs.forEach((input, i) => {
            console.log(`🔍 Campo ${i}:`, input.name, input.value, input.type);
            const nameMatch = input.name.match(/sql_parameters\[(\d+)\]\[(\w+)\]/);
            if (nameMatch) {
                const index = nameMatch[1];
                const field = nameMatch[2];
                let value = input.value;
                
                // Para checkboxes, usar checked en lugar de value
                if (input.type === 'checkbox') {
                    value = input.checked;
                }
                
                if (!params[index]) {
                    params[index] = {};
                }
                params[index][field] = value;
                console.log(`✅ Parámetro ${index}.${field} = ${value}`);
            }
        });
        
        // Agregar el nombre del parámetro basado en el índice
        const parameters = this.extractParameters(document.getElementById('custom_sql').value);
        params.forEach((param, index) => {
            if (parameters[index]) {
                param.name = parameters[index].name;
            }
        });
        
        console.log('📋 Parámetros finales:', params);
        return params.filter(p => p.name && p.type);
    }
};

// Hacer el módulo disponible globalmente
window.ReporteSQLParams = ReporteSQLParams; 