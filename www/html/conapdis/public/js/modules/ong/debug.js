// Archivo de depuración para verificar el funcionamiento de los tabs
$(document).ready(function() {
    console.log('=== DEBUG ONG TABS ===');
    
    // Verificar elementos del DOM
    console.log('Elementos del formulario:');
    console.log('- form-ong:', $('#form-ong').length);
    console.log('- form-responsible:', $('#form-responsible').length);
    console.log('- btnSaveOng:', $('#btnSaveOng').length);
    console.log('- btnSaveResponsibleOng:', $('#btnSaveResponsibleOng').length);
    
    // Verificar tabs
    console.log('Tabs disponibles:');
    for (let i = 1; i <= 5; i++) {
        const tabLink = $(`a[href="#kt_tab_pane_${i}"]`);
        const tabPane = $(`#kt_tab_pane_${i}`);
        console.log(`Tab ${i}:`, {
            link: tabLink.length,
            pane: tabPane.length,
            disabled: tabLink.hasClass('disabled'),
            active: tabLink.hasClass('active')
        });
    }
    
    // Función de prueba para cambiar tabs
    window.testShowTab = function(tabNumber) {
        console.log(`Probando showTab(${tabNumber})`);
        showTab(tabNumber);
    };
    
    // Función de prueba para habilitar tabs
    window.testHabilitarTab = function(tabId) {
        console.log(`Probando habilitarTab(${tabId})`);
        habilitarTab(tabId);
    };
    
    console.log('Funciones de prueba disponibles:');
    console.log('- testShowTab(tabNumber)');
    console.log('- testHabilitarTab(tabId)');
}); 