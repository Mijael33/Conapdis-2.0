# PLAN DE OPTIMIZACIÓN - WIZARD DE PERSONAS

## ANÁLISIS ACTUAL

### Problemas Identificados:

1. **Carga excesiva en el primer step (Información Básica)**
   - Se cargan 9 peticiones simultáneas cuando se hace click en el tab
   - Catálogos que no son necesarios inmediatamente se cargan de una vez
   - No hay control de qué catálogos son realmente necesarios para el step

2. **Loading impreciso**
   - `isLoading` se establece en `true` al inicio pero no rastrea peticiones individuales
   - Se pone en `false` al final sin verificar que todas las peticiones terminaron
   - No hay sistema de tracking de peticiones pendientes

3. **Carga en modo edición**
   - `getDataInformacionBasicaById` carga todos los datos de una vez
   - Dispara múltiples broadcasts que pueden causar cargas adicionales
   - No diferencia entre datos del step actual vs otros steps

4. **Falta de carga lazy**
   - Los catálogos se cargan cuando se hace click en el tab, pero deberían cargarse solo cuando realmente se necesiten
   - No hay diferenciación entre catálogos críticos y opcionales

## PLAN DE OPTIMIZACIÓN

### FASE 1: Sistema de Tracking de Peticiones
**Objetivo:** Crear un sistema preciso para rastrear peticiones pendientes

**Implementación:**
- Crear servicio/función para rastrear peticiones activas
- Contador de peticiones pendientes
- `isLoading = true` cuando hay peticiones pendientes
- `isLoading = false` cuando todas las peticiones terminan

### FASE 2: Optimización del Primer Step
**Objetivo:** Cargar solo los catálogos esenciales para el primer step

**Catálogos ESENCIALES (cargar siempre):**
- Tipos de Cédulas
- Sexos
- Géneros
- Países
- Estados Civiles

**Catálogos OPCIONALES (cargar solo si se necesitan):**
- Etnias (solo si se marca el checkbox)
- Registro Médicos (solo si se necesita)
- Roles (solo si es necesario)
- Módulo Padre (solo si es necesario)

### FASE 3: Carga Lazy por Tab
**Objetivo:** Cargar datos solo cuando se accede al tab

**Estrategia:**
- Al hacer click en el título del tab → cargar catálogos de ese tab
- Al dar "Siguiente" → cargar catálogos del siguiente tab antes de cambiar
- Usar flags `tabLoadX` para evitar cargas duplicadas

### FASE 4: Optimización Modo Edición
**Objetivo:** Cargar solo los datos del step actual cuando se edita

**Estrategia:**
- Cargar datos básicos de información básica primero
- Cargar datos de otros steps solo cuando se accede a ese tab
- Usar el sistema de tracking para mostrar loading preciso

### FASE 5: Refactorización y Limpieza
**Objetivo:** Código limpio, mantenible y profesional

**Mejoras:**
- Extraer lógica de carga a funciones reutilizables
- Crear constantes para mapeo de tabs y catálogos
- Documentar funciones y flujos
- Eliminar código duplicado
- Mejorar manejo de errores

## ESTRUCTURA PROPUESTA

### 1. Sistema de Tracking de Peticiones

```javascript
// Objeto para rastrear peticiones
$scope.loadingTracker = {
    activeRequests: 0,
    startRequest: function() {
        this.activeRequests++;
        $scope.isLoading = true;
    },
    endRequest: function() {
        this.activeRequests--;
        if (this.activeRequests <= 0) {
            this.activeRequests = 0;
            $scope.isLoading = false;
        }
    }
};
```

### 2. Mapeo de Catálogos por Tab

```javascript
// Configuración de qué catálogos cargar por tab
var TAB_CATALOGS_CONFIG = {
    0: { // Información Básica
        essential: ['tiposCedulas', 'sexos', 'generos', 'pais', 'estadosCiviles'],
        optional: ['etnias', 'registroMedicos', 'roles', 'moduloPadre']
    },
    1: { // Características
        essential: ['fenotipo', 'alergia'],
        optional: []
    },
    // ... más tabs
};
```

### 3. Función de Carga Inteligente

```javascript
// Función que carga catálogos con tracking
function loadCatalogsForTab(tabIndex, forceReload) {
    if (tabIndex === 0 && !forceReload && $scope.tabLoadCero) {
        return; // Ya cargado
    }
    
    var config = TAB_CATALOGS_CONFIG[tabIndex];
    if (!config) return;
    
    // Cargar catálogos esenciales
    config.essential.forEach(function(catalogName) {
        loadingTracker.startRequest();
        loadCatalog(catalogName).then(function() {
            loadingTracker.endRequest();
        });
    });
}
```

## ORDEN DE IMPLEMENTACIÓN

1. ✅ Crear sistema de tracking de peticiones
2. ✅ Refactorizar función `cambiarDatos` para usar tracking
3. ✅ Optimizar carga del primer step (solo esenciales)
4. ✅ Implementar carga lazy en otros tabs
5. ✅ Optimizar modo edición
6. ✅ Limpiar y documentar código

## CONSIDERACIONES

- **No romper funcionalidad existente:** Mantener compatibilidad con código actual
- **Testing incremental:** Probar cada fase antes de continuar
- **Performance:** Reducir peticiones innecesarias sin afectar UX
- **Mantenibilidad:** Código claro y documentado

