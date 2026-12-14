/**
 * Script de prueba para verificar el modo SQL
 * Ejecutar en la consola del navegador en la página de creación de reportes
 */

function testSQLMode() {
    console.log('🧪 Iniciando prueba del modo SQL...');
    
    // Verificar estado inicial
    const initialSQLMode = $("input[name='is_sql']:checked").val() === '1';
    console.log('📊 Estado inicial del reporte:');
    console.log('- Modo SQL:', initialSQLMode);
    console.log('- Radio button SQL marcado:', $("input[name='is_sql'][value='1']").is(':checked'));
    console.log('- Radio button Visual marcado:', $("input[name='is_sql'][value='0']").is(':checked'));
    
    // Verificar paneles
    console.log('📋 Estado de los paneles:');
    console.log('- Panel SQL visible:', $('#panelSQL').is(':visible'));
    console.log('- Panel Visual visible:', $('#panelVisual').is(':visible'));
    
    // Verificar contenido SQL
    const customSQL = $('#custom_sql').val();
    console.log('📝 Contenido SQL:', customSQL ? customSQL.substring(0, 100) + '...' : 'Vacío');
    
    // Verificar campos requeridos
    console.log('🔧 Campos requeridos:');
    console.log('- main_table required:', $('#main_table').prop('required'));
    console.log('- custom_sql required:', $('#custom_sql').prop('required'));
    
    return {
        isSQLMode: initialSQLMode,
        sqlContent: customSQL,
        panelSQLVisible: $('#panelSQL').is(':visible'),
        panelVisualVisible: $('#panelVisual').is(':visible')
    };
}

function forceSQLMode() {
    console.log('🔄 Forzando modo SQL...');
    
    // Marcar radio button SQL
    $("input[name='is_sql'][value='1']").prop('checked', true);
    
    // Disparar evento change
    $("input[name='is_sql']").trigger('change');
    
    console.log('✅ Modo SQL forzado');
    return testSQLMode();
}

function forceVisualMode() {
    console.log('🔄 Forzando modo Visual...');
    
    // Marcar radio button Visual
    $("input[name='is_sql'][value='0']").prop('checked', true);
    
    // Disparar evento change
    $("input[name='is_sql']").trigger('change');
    
    console.log('✅ Modo Visual forzado');
    return testSQLMode();
}

// Ejecutar prueba si estamos en la página correcta
if (window.location.pathname.includes('create') || window.location.pathname.includes('edit')) {
    console.log('🚀 Ejecutar testSQLMode() para probar el modo SQL');
    console.log('🔄 Ejecutar forceSQLMode() para forzar modo SQL');
    console.log('🔄 Ejecutar forceVisualMode() para forzar modo Visual');
} 