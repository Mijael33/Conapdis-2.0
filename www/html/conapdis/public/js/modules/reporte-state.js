/**
 * Módulo de Estado Centralizado para Generador de Reportes
 * Maneja el estado global y helpers del generador de reportes
 */

// Módulo para manejar el estado global del generador de reportes
const ReporteState = {
    // Estado global
    selectedColumns: window.selectedColumns || [],
    defaultFilters: window.defaultFilters || [],
    defaultSortBy: window.defaultSortBy || [],
    camposPorTabla: window.camposPorTabla || {},
    relaciones: window.relaciones || {},

    // Getters
    getSelectedColumns() {
        return this.selectedColumns;
    },

    getDefaultFilters() {
        return this.defaultFilters;
    },

    getDefaultSortBy() {
        return this.defaultSortBy;
    },

    getCamposPorTabla() {
        return this.camposPorTabla;
    },

    getRelaciones() {
        return this.relaciones;
    },

    // Método para verificar si estamos en modo SQL
    isSQLMode() {
        const isSQL = $('input[name="is_sql"]:checked').val() === '1';
        console.log('🔍 ReporteState.isSQLMode() - is_sql value:', $('input[name="is_sql"]:checked').val());
        console.log('🔍 ReporteState.isSQLMode() - returning:', isSQL);
        return isSQL;
    },

    // Setters
    setSelectedColumns(columns) {
        this.selectedColumns = columns;
    },

    setDefaultFilters(filters) {
        this.defaultFilters = filters;
    },

    setDefaultSortBy(sortBy) {
        this.defaultSortBy = sortBy;
    },

    // Inicializar módulo
    init() {
        console.log('🔧 Inicializando ReporteState...');
        // No hay configuración específica necesaria para el estado
        console.log('✅ ReporteState inicializado');
    }
};

// Hacer el módulo disponible globalmente
window.ReporteState = ReporteState; 