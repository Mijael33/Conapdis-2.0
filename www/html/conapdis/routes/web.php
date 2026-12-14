<?php

use App\Models\Ong;
use Illuminate\Http\Request;
use App\Models\GsInterpreter;
use App\Models\OngBeneficiary;
use Illuminate\Support\Facades\Auth;
use App\Models\PersonasDiscapacidade;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\MenuItemController;
use App\Http\Controllers\OngRegistrationController;
use App\Http\Controllers\BcvController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\Admin\TemplateConfigController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Helpers\BcvHelper;
use App\Http\Controllers\PresentacionController;

// Ruta web para probar desde navegador
Route::get('/bcv-currency', [BcvController::class, 'showCurrencyForm'])->name('bcv.currency.form');
Route::post('/bcv-currency', [BcvController::class, 'getCurrencyValue'])->name('bcv.currency.value');

Route::get('/certificar/personas/certificados/byqr/{hash}', function ($hash) {
    // FRONT_QR_BASE_URL debe apuntar a la ruta de verificación de la SPA
    $base = config('app.front_qr_base_url', 'https://app.conapdis.gob.ve:8087/#!/verificar/persona:');
    return redirect()->away($base . $hash, 302);
});

Route::get('/send-test-email', function () {
    try {
        Mail::raw('Este es un correo de prueba con SMTP.', function ($message) {
            $message->to('eulemisalfredo@gmail.com') // Reemplaza con una dirección de correo real
                    ->subject('Prueba de Correo de Laravel');
        });

        return "Correo enviado con éxito.";
    } catch (\Exception $e) {
        return "Error al enviar el correo: " . $e->getMessage();
    }
});

// Ruta de prueba para Sentry (sólo local o si se habilita explícitamente)
if (app()->environment('local') || env('SENTRY_TEST_ROUTE', false)) {
    Route::get('/sentry-test', function() {
        throw new \Exception('Prueba Sentry: excepción deliberada');
    });
    // Vista para probar captura JS en el navegador
    Route::get('/sentry-frontend-test', function() {
        return view('sentry.frontend_test');
    });
}

Route::get('cache-link', function () {
    Artisan::call('config:clear');
});
//Route::post('logout', 'Auth\LoginController@logout');
Route::redirect('/', '/login');
Route::redirect('logout', '/login');

Auth::routes(['register' => false]);

// Incidencias (usuarios autenticados)
Route::middleware(['auth'])->prefix('incidencias')->group(function () {
    Route::get('/', [\App\Http\Controllers\IncidenciasController::class, 'index'])->name('incidencias.index');
    Route::get('/crear', [\App\Http\Controllers\IncidenciasController::class, 'create'])->name('incidencias.create');
    Route::post('/', [\App\Http\Controllers\IncidenciasController::class, 'store'])->name('incidencias.store');
    Route::get('/{incidencia}', [\App\Http\Controllers\IncidenciasController::class, 'show'])->name('incidencias.show');
    Route::post('/{incidencia}/comentarios', [\App\Http\Controllers\IncidenciasController::class, 'storeComentario'])->name('incidencias.comentarios.store');
});

// Rutas 2FA (solo flujo para rol 'presidenta')
Route::middleware(['auth', 'log.presidenta'])->group(function() {
    Route::get('/2fa/setup', [App\Http\Controllers\Auth\TwoFactorController::class, 'showSetup'])->name('2fa.setup');
    Route::post('/2fa/setup', [App\Http\Controllers\Auth\TwoFactorController::class, 'saveSetup'])->name('2fa.setup.save');
    Route::get('/2fa/verify', [App\Http\Controllers\Auth\TwoFactorController::class, 'showVerify'])->name('2fa.verify');
    Route::post('/2fa/verify', [App\Http\Controllers\Auth\TwoFactorController::class, 'verify'])->name('2fa.verify.check');
    Route::post('/2fa/disable', [App\Http\Controllers\Auth\TwoFactorController::class, 'disable'])->name('2fa.disable');
});

// Dashboard PCD ahora se sirve desde admin/home según el rol, sin ruta dedicada

// Añadimos middleware '2fa' para proteger panel admin sólo cuando rol presidenta lo requiera
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'namespace' => 'Admin', 'middleware' => ['auth', 'admin', '2fa', 'log.presidenta']], function () {
    Route::get('/home', 'HomeController@index')->name('home');
    Route::get('pruebastarted', 'HomeController@started')->name('started');

    // Incidencias (control interno / informática)
    Route::get('incidencias', [\App\Http\Controllers\Admin\IncidenciasController::class, 'index'])->name('incidencias.index');
    Route::get('incidencias/{incidencia}', [\App\Http\Controllers\Admin\IncidenciasController::class, 'show'])->name('incidencias.show');
    Route::put('incidencias/{incidencia}', [\App\Http\Controllers\Admin\IncidenciasController::class, 'update'])->name('incidencias.update');
    Route::post('incidencias/{incidencia}/comentarios', [\App\Http\Controllers\Admin\IncidenciasController::class, 'storeComentario'])->name('incidencias.comentarios.store');

    // UI de comandos Artisan
    Route::group(['prefix' => 'commands', 'as' => 'commands.'], function () {
        Route::get('/', 'CommandUiController@index')->name('index');
        Route::post('/run/{key}', 'CommandUiController@run')->name('run');
            // Route removida: ejecutar todos no es factible por ahora
    // Route::post('/run-all', 'CommandUiController@runAll')->name('runAll');
        Route::get('/log/{runId}', 'CommandUiController@log')->name('log');
            Route::get('/logs', 'CommandUiController@logs')->name('logs');
    });

    // CV PCD - PDF moderno (ruta de prueba separada)
    Route::get('pcd-cv/pdf-modern', [\App\Http\Controllers\PcdCvController::class, 'pdfModern'])->name('pcd_cv.pdf_modern');


    // Configuración de plantillas (Super Admin)
    Route::get('/template-config', [App\Http\Controllers\Admin\TemplateConfigController::class, 'index'])
        //->middleware(['can:super-admin'])
        ->name('admin.template-config.index');

    Route::get('getPersonRegister', [HomeController::class, 'getPersonRegister']);
    Route::get('getCertificadosPorEstado/{estado_id?}', [HomeController::class, 'getCertificadosPorEstado']);
    Route::get('getrEstadisticasGenerales', [HomeController::class, 'obtenerEstadisticasGenerales']);
    Route::get('getEmpresasRegister', [HomeController::class, 'getEmpresasRegister']);
    Route::get('getPcdNoCertificadas', [HomeController::class, 'getPcdNoCertificadas']);
    Route::get('getPcdCertificadas', [HomeController::class, 'getPcdCertificadas']);
    Route::get('get_resumen_gestion', [HomeController::class, 'getResumenGestion']);


    //Gestion
    Route::get('get_data_gestion', [HomeController::class, 'getDataGestion']);
    Route::get('get_training_request_by_workshop', [HomeController::class, 'getTrainingRequestByWorkshop']);
    Route::get('get_interpretes_register', [HomeController::class, 'getInterpretesRegister']);


    //Route::resource('cargos', 'CargoController');
    Route::resource('type-entes', 'TypeEnteController');

    Route::get('list-ong/get_beneficiary_ong/{ong_id}', 'ListOngController@getBeneficaryByOng');
    Route::get('list-ong/get_help_by_ong/{ong_id}', 'ListOngController@getHelpByOng');
    Route::get('list-ong/get_help_by_ong_select/{ong_id}', 'ListOngController@getHelpByOngSelect');
    Route::get('list-ong/get_municipios/{state_id}', 'ListOngController@getMunicipios');
    Route::get('list-ong/get_parishes/{municipio_id}', 'ListOngController@getParishes');
    Route::post('list-ong/store_tab_responsible', 'ListOngController@storeTabResponsible');
    Route::post('list-ong/store_tab_beneficiary', 'ListOngController@storeTabBeneficiary');
    Route::delete('list-ong/delete_beneficiary/{id}', 'ListOngController@deleteBeneficiary');
    Route::post('list-ong/store_tab_documentation', 'ListOngController@storeTabDocumentation');
    Route::post('list-ong/add_help', 'ListOngController@addHelp');
    Route::get('list-ong/help/{id}', 'ListOngController@getHelp');
    Route::put('list-ong/help/{id}', 'ListOngController@updateHelp');
    Route::delete('list-ong/help/{id}', 'ListOngController@deleteHelp');
    Route::post('list-ong/verificar_beneficiary', 'ListOngController@verificarBeneficiary');
    Route::post('list-ong/verificar_identity_card_pcd', 'ListOngController@verificarIdentityCardPcd');

    Route::resource('list-ong', 'ListOngController');
    // Permissions
    Route::delete('permissions/destroy', 'PermissionsController@massDestroy')->name('permissions.massDestroy');
    Route::post('permissions/bulk', 'PermissionsController@bulkStore')->name('permissions.bulk');
    Route::resource('permissions', 'PermissionsController');

    Route::delete('modulos/destroy', 'ModuloController@massDestroy')->name('modulos.massDestroy');
    Route::resource('modulos', 'ModuloController');

    // Roles
    Route::delete('roles/destroy', 'RolesController@massDestroy')->name('roles.massDestroy');
    Route::resource('roles', 'RolesController');

    //Route::resource('menus', 'MenuController');

    Route::get('menus/{menu}/items', [MenuItemController::class, 'index'])->name('menus.items.index');
    Route::post('menus/{menu}/items', [MenuItemController::class, 'store'])->name('menus.items.store');
    Route::put('menus/{item}/items', [MenuItemController::class, 'update'])->name('menus.items.update');
    Route::get('menus/items/{item}/edit', [MenuItemController::class, 'edit'])->name('menus.items.edit');
    // Route::delete('menus/items/{item}', [MenuItemController::class, 'destroy'])->name('menus.items.destroy');
    Route::delete('menus/items/{item}', [MenuItemController::class, 'destroy'])->name('menus.items.destroy');

    Route::post('menus/{menu}/items/order', [MenuItemController::class, 'updateOrder'])->name('menus.items.order');

    Route::resource('menus', 'MenuController');

    Route::resource('menu-items', 'MenuItemController');

    // Settings (Super Admin only)
    // Las rutas específicas deben ir ANTES del resource para evitar conflictos
    Route::get('settings/pdf-config', 'SettingsController@pdfConfig')->name('settings.pdf-config');
    Route::post('settings/pdf-config', 'SettingsController@pdfConfigUpdate')->name('settings.pdf-config.update');
    Route::resource('settings', 'SettingsController')->except(['show']);

    // Users
    Route::delete('users/destroy', 'UsersController@massDestroy')->name('users.massDestroy');
    Route::post('/add-firma', "UsersController@addFirma")->name('addFirma');
    // Impersonation (super admin only)
    Route::post('users/{user}/impersonate', 'UsersController@impersonate')->name('users.impersonate');
    Route::post('users/{user}/impersonate-vue', 'UsersController@impersonateVue')->name('users.impersonate-vue');
    Route::resource('users', 'UsersController');

    // Positions
    Route::delete('positions/destroy', 'PositionsController@massDestroy')->name('positions.massDestroy');
    Route::resource('positions', 'PositionsController');

    // Country
    Route::delete('countries/destroy', 'CountryController@massDestroy')->name('countries.massDestroy');
    Route::resource('countries', 'CountryController');

    // State
    Route::delete('states/destroy', 'StateController@massDestroy')->name('states.massDestroy');
    Route::resource('states', 'StateController');

    // Municipality
    Route::delete('municipalities/destroy', 'MunicipalityController@massDestroy')->name('municipalities.massDestroy');
    Route::get('municipalities/{estado_id}/for_state', 'MunicipalityController@getMunicipalitiesForState')->name('municipalities.getMunicipalitiesForState');
    Route::resource('municipalities', 'MunicipalityController');

    // Parishes
    Route::delete('parishes/destroy', 'ParishesController@massDestroy')->name('parishes.massDestroy');
    Route::get('parishes/{municipality_id}/for_municipio', 'ParishesController@getParishesForMunicipality')->name('parishes.getParishesForMunicipality');
    Route::resource('parishes', 'ParishesController');

    // User Types
    Route::delete('user-types/destroy', 'UserTypesController@massDestroy')->name('user-types.massDestroy');
    Route::resource('user-types', 'UserTypesController');

    // Economic Activies
    Route::delete('economic-activies/destroy', 'EconomicActiviesController@massDestroy')->name('economic-activies.massDestroy');
    Route::resource('economic-activies', 'EconomicActiviesController');

    // Economic Sector
    Route::delete('economic-sectors/destroy', 'EconomicSectorController@massDestroy')->name('economic-sectors.massDestroy');
    Route::resource('economic-sectors', 'EconomicSectorController');

    // Company Types
    Route::delete('company-types/destroy', 'CompanyTypesController@massDestroy')->name('company-types.massDestroy');
    Route::resource('company-types', 'CompanyTypesController');

    // Inspeccion Unit
    Route::delete('inspeccion-units/destroy', 'InspeccionUnitController@massDestroy')->name('inspeccion-units.massDestroy');
    Route::resource('inspeccion-units', 'InspeccionUnitController');

    // Employee
    Route::delete('employees/destroy', 'EmployeeController@massDestroy')->name('employees.massDestroy');
    Route::resource('employees', 'EmployeeController');

    // Inspection Requests
    Route::delete('inspection-requests/destroy', 'InspectionRequestsController@massDestroy')->name('inspection-requests.massDestroy');
    Route::get('inspection/requests/getMunicipios', 'InspectionRequestsController@getMunicipios')->name('inspection-requests.getMunicipios');
    Route::get('inspection/requests/getUsers', 'InspectionRequestsController@getUsers')->name('inspection-requests.getUsers');
    Route::get('inspection-requests/getUserEdit', 'InspectionRequestsController@getUserEdit')->name('inspection-requests.getUserEdit');

    Route::post('inspection/requests/saveInspector', 'InspectionRequestsController@saveInspector')->name('inspection.requests.saveInspector');
    Route::get('inspection-requests/pdfShow/{id}', 'InspectionRequestsController@pdfShow')->name('inspection-requests.pdfShow');
    Route::get('inspection-requests/get_municipios/{id}', 'InspectionRequestsController@getMunicipality');
    Route::post('inspection-requests/get_users_inspector', 'InspectionRequestsController@getUsers')->name('inspection-requests.getUsersInspector');
    Route::post('inspection-requests/save_inspector', 'InspectionRequestsController@saveInspector')->name('inspection.requests.saveInspectorPost');
    Route::post('inspection-requests/removeInspector', 'InspectionRequestsController@removeInspector')->name('inspection-requests.removeInspector');
    // Route::get('attention-sessions/pdf-Show', 'AttentionSessionsController@pdfShow')->name('attention-sessions.pdfShow');
    Route::resource('inspection-requests', 'InspectionRequestsController');

    // Document Requirement
    Route::delete('document-requirements/destroy', 'DocumentRequirementController@massDestroy')->name('document-requirements.massDestroy');
    Route::resource('document-requirements', 'DocumentRequirementController');

    // Busine
    Route::delete('busines/destroy', 'BusineController@massDestroy')->name('busines.massDestroy');
    Route::get('busines/pdfShow/{id}', 'BusineController@pdfShow')->name('busines.pdfShow');
    Route::resource('busines', 'BusineController');
    Route::get('busines-documents/{id}', 'BusineController@getDocuments')->name('busines.documents');
    Route::post('busines-documents-status', 'BusineController@changeStatus')->name('busines.changeStatus');
    Route::post('busines/requests/changeStatus', 'BusineController@changeStatus')->name('busines.requests.changeStatus');

    Route::post('busines-documents/status', 'BusineController@changeStatusMassive')->name('busines.changeStatus.massive');


    // Document Bussine
    Route::delete('document-bussines/destroy', 'DocumentBussineController@massDestroy')->name('document-bussines.massDestroy');
    Route::post('document-bussines/media', 'DocumentBussineController@storeMedia')->name('document-bussines.storeMedia');
    Route::post('document-bussines/ckmedia', 'DocumentBussineController@storeCKEditorImages')->name('document-bussines.storeCKEditorImages');
    Route::resource('document-bussines', 'DocumentBussineController');
    Route::post('busines/notificar/{id}', 'BusineController@notificar')->name('busines.notificar');
    
    // Audit Logs
    Route::resource('audit-logs', 'AuditLogsController', ['except' => ['create', 'store', 'edit', 'update', 'destroy']]);

    // Email Logs (historial de correos)
    Route::get('email-logs', 'EmailLogsController@index')->name('email-logs.index');
    Route::get('email-logs/{emailLog}', 'EmailLogsController@show')->name('email-logs.show');
    Route::get('email-logs/{emailLog}/html', 'EmailLogsController@html')->name('email-logs.html');
    Route::post('email-logs/{emailLog}/resend', 'EmailLogsController@resend')->name('email-logs.resend');

    // User Alerts
    Route::delete('user-alerts/destroy', 'UserAlertsController@massDestroy')->name('user-alerts.massDestroy');
    Route::get('user-alerts/read', 'UserAlertsController@read');
    Route::resource('user-alerts', 'UserAlertsController', ['except' => ['edit', 'update']]);

    // Task Status
    Route::delete('task-statuses/destroy', 'TaskStatusController@massDestroy')->name('task-statuses.massDestroy');
    Route::resource('task-statuses', 'TaskStatusController');

    // Task Tag
    Route::delete('task-tags/destroy', 'TaskTagController@massDestroy')->name('task-tags.massDestroy');
    Route::resource('task-tags', 'TaskTagController');

    // Task
    Route::delete('tasks/destroy', 'TaskController@massDestroy')->name('tasks.massDestroy');
    Route::post('tasks/media', 'TaskController@storeMedia')->name('tasks.storeMedia');
    Route::post('tasks/ckmedia', 'TaskController@storeCKEditorImages')->name('tasks.storeCKEditorImages');
    Route::resource('tasks', 'TaskController');

    // Tasks Calendar
    Route::resource('tasks-calendars', 'TasksCalendarController', ['except' => ['create', 'store', 'edit', 'update', 'show', 'destroy']]);

    Route::get('tasks-get', 'TaskController@get');
    Route::get('tasks-show/{id}', 'TaskController@showData');
    Route::post('tasks/tasks-save', 'TaskController@save')->name('tasks.save');
    Route::get('tasks-delete', 'TaskController@deleteTask');
    Route::get('tasks-update', 'TaskController@saveUpdate');
    // Content Category
    Route::delete('content-categories/destroy', 'ContentCategoryController@massDestroy')->name('content-categories.massDestroy');
    Route::resource('content-categories', 'ContentCategoryController');

    // Content Tag
    Route::delete('content-tags/destroy', 'ContentTagController@massDestroy')->name('content-tags.massDestroy');
    Route::resource('content-tags', 'ContentTagController');

    // Content Page
    Route::delete('content-pages/destroy', 'ContentPageController@massDestroy')->name('content-pages.massDestroy');
    Route::post('content-pages/media', 'ContentPageController@storeMedia')->name('content-pages.storeMedia');
    Route::post('content-pages/ckmedia', 'ContentPageController@storeCKEditorImages')->name('content-pages.storeCKEditorImages');
    Route::resource('content-pages', 'ContentPageController');

    Route::get('global-search', 'GlobalSearchController@search')->name('globalSearch');
    Route::get('messenger', 'MessengerController@index')->name('messenger.index');
    Route::get('messenger/create', 'MessengerController@createTopic')->name('messenger.createTopic');
    Route::post('messenger', 'MessengerController@storeTopic')->name('messenger.storeTopic');
    Route::get('messenger/inbox', 'MessengerController@showInbox')->name('messenger.showInbox');
    Route::get('messenger/outbox', 'MessengerController@showOutbox')->name('messenger.showOutbox');
    Route::get('messenger/{topic}', 'MessengerController@showMessages')->name('messenger.showMessages');
    Route::delete('messenger/{topic}', 'MessengerController@destroyTopic')->name('messenger.destroyTopic');
    Route::post('messenger/{topic}/reply', 'MessengerController@replyToTopic')->name('messenger.reply');
    Route::get('messenger/{topic}/reply', 'MessengerController@showReply')->name('messenger.showReply');


    Route::post('building-inspections/guia-inspection/storeGuia', 'BuildingInspectionsController@storeGuia')->name('building-inspections.guia-inspection.storeGuia');
    Route::post('building-inspections/dato-registro/storeDatoRegistro', 'BuildingInspectionsController@storeDatoRegistro')->name('building-inspections.dato-registro.storeDatoRegistro');
    Route::post('building-inspections/entidad-trabajo/storeEntidad', 'BuildingInspectionsController@storeEntidad')->name('building-inspections.entidad-trabajo.storeEntidad');
    Route::post('building-inspections/representante-legal/storeRepreLegal', 'BuildingInspectionsController@storeRepreLegal')->name('building-inspections.representante-legal.storeRepreLegal');
    Route::post('building-inspections/administrado/storeAdministrado', 'BuildingInspectionsController@storeAdministrado')->name('building-inspections.administrado.storeAdministrado');
    Route::post('building-inspections/clasificacion/storeClasificacion', 'BuildingInspectionsController@storeClasificacion')->name('building-inspections.clasificacion.storeClasificacion');
    Route::post('building-inspections/discapacidad/storeDiscapacidad', 'BuildingInspectionsController@storeDiscapacidad')->name('building-inspections.discapacidad.storeDiscapacidad');
    Route::post('building-inspections/atencion-preferencial/storeAtencion', 'BuildingInspectionsController@storeAtencion')->name('building-inspections.atencion-preferencial.storeAtencion');
    Route::post('building-inspections/registro-trabajador/storeRegTrabajador', 'BuildingInspectionsController@storeRegTrabajador')->name('building-inspections.registro-trabajador.storeRegTrabajador');
    Route::post('building-inspections/personas-edificaciones/storePerEdificaciones', 'BuildingInspectionsController@storePerEdificaciones')->name('building-inspections.registro-trabajador.storePerEdificaciones');
    Route::post('building-inspections/finish', 'BuildingInspectionsController@finish')->name('building-inspections.finish');
    Route::get('building-inspections/observaciones/getObservaciones/{guide_inspection_id}', 'BuildingInspectionsController@getObservaciones')->name('building-inspections.observaciones.getObservaciones');
    Route::post('building-inspections/observaciones/saveObservacion', 'BuildingInspectionsController@saveObservacion')->name('building-inspections.observaciones.saveObservacion');
    Route::post('building-inspections/observaciones/eliminarObservacion', 'BuildingInspectionsController@eliminarObservacion')->name('building-inspections.observaciones.eliminarObservacion');
    Route::get('building-inspections/pdfShow/{id}', 'BuildingInspectionsController@pdfShow')->name('building-inspections.pdfShow');
    //acta de cumpliemiento
    Route::get('building-inspections/acta-cumplimiento/generar-acta', 'BuildingInspectionsController@generarActa')->name('building-inspections.acta-cumplimiento.generar');
    Route::get('building-inspections/acta-cumplimiento/get-acta', 'BuildingInspectionsController@getActa')->name('building-inspections.acta-cumplimiento.get');
    Route::get('building-inspections/ordering-ballots/get-boleta', 'BuildingInspectionsController@getBoleta')->name('building-inspections.getBoleta.get');
    Route::post('building-inspections/update-temporal-closure', 'BuildingInspectionsController@updateTemporalClosure')->name('building-inspections.updateTemporalClosure');

    //boleta de ordenamiento
    Route::get('building-inspections/boleta/generar-boleta', 'BuildingInspectionsController@generarBoleta')->name('building-inspections.generarBoleta');
    Route::get('building-inspections/boleta/boletaPdf/{busine_id}', 'BuildingInspectionsController@boletaPdf')->name('building-inspections.boletaPdf');
    //getData
    Route::get('building-inspections/getDatos/admin', 'BuildingInspectionsController@getDatosAdmin')->name('building-inspections.getDatosAdmin');

    Route::get('building-inspections/tab-dinamico/{tabId}', 'BuildingInspectionsController@tabDinamico')->name('building-inspections.tabDinamico');
    Route::get('building-inspections/next-num-guia', 'BuildingInspectionsController@getNextNumGuia')->name('building-inspections.nextNumGuia'); // acepta parentId por query param
    Route::resource('building-inspections', 'BuildingInspectionsController');
    // Occupation Types
    Route::delete('occupation-types/destroy', 'OccupationTypesController@massDestroy')->name('occupation-types.massDestroy');
    Route::resource('occupation-types', 'OccupationTypesController');

    // Relationships
    Route::resource('relationships', 'RelationshipController');

    // Guide Inspection
    Route::delete('guide-inspections/destroy', 'GuideInspectionController@massDestroy')->name('guide-inspections.massDestroy');
    Route::resource('guide-inspections', 'GuideInspectionController');

    // Guidelabor Insertion
    Route::delete('guidelabor-insertions/destroy', 'GuidelaborInsertionController@massDestroy')->name('guidelabor-insertions.massDestroy');
    Route::resource('guidelabor-insertions', 'GuidelaborInsertionController');

    // Guide Preferential Attention
    Route::delete('guide-preferential-attentions/destroy', 'GuidePreferentialAttentionController@massDestroy')->name('guide-preferential-attentions.massDestroy');
    Route::resource('guide-preferential-attentions', 'GuidePreferentialAttentionController');

    // Guide Worker Registration
    Route::delete('guide-worker-registrations/destroy', 'GuideWorkerRegistrationController@massDestroy')->name('guide-worker-registrations.massDestroy');
    Route::resource('guide-worker-registrations', 'GuideWorkerRegistrationController');

    // Guide Accessibility Req
    Route::delete('guide-accessibility-reqs/destroy', 'GuideAccessibilityReqController@massDestroy')->name('guide-accessibility-reqs.massDestroy');
    Route::resource('guide-accessibility-reqs', 'GuideAccessibilityReqController');

    // Certificate ABI
    Route::delete('certificate-abis/destroy', 'CertificateAbiController@massDestroy')->name('certificate-abis.massDestroy');
    Route::post('certificate-abis/destroy', 'CertificateAbiController@massFirm')->name('certificate-abis.massFirm');
    Route::resource('certificate-abis', 'CertificateAbiController');
    Route::post('certificate-abis/firmar/certificado', 'CertificateAbiController@firmarCert')->name('certificate-abis.firmar');
    Route::post('certificate-abis/firmar/certificado/masivo', 'CertificateAbiController@firmarCertMassive')->name('certificate-abis.firmar.masivo');
    Route::get('certificate-abis/show/certificado', 'CertificateAbiController@showCert')->name('certificate-abis.showCert');
    Route::get('certificate-abis/pdfShow/{id}', 'CertificateAbiController@pdfShow')->name('certificate-abis.pdfShow');

    // Expedient
    Route::delete('expedients/destroy', 'ExpedientController@massDestroy')->name('expedients.massDestroy');
    Route::resource('expedients', 'ExpedientController');

    // Act Of Compliance
    Route::delete('act-of-compliances/destroy', 'ActOfComplianceController@massDestroy')->name('act-of-compliances.massDestroy');

    Route::get('act-of-compliances/generar/certificado', 'ActOfComplianceController@generarCertificado')->name('act-of-compliances.generarCertificado');
    Route::get('act-of-compliances/pdfShow/{id}', 'ActOfComplianceController@pdfShow')->name('act-of-compliances.pdfShow');
    Route::resource('act-of-compliances', 'ActOfComplianceController');

    // Ordering Ballot
    Route::delete('ordering-ballots/destroy', 'OrderingBallotController@massDestroy')->name('ordering-ballots.massDestroy');
    Route::post('ordering-ballots/personas-edificaciones/storerules', 'OrderingBallotController@storeRules')->name('ordering-ballots.storeRules');

    Route::get('ordering-ballots.showNew/{id}', 'OrderingBallotController@showNew')->name('ordering-ballots.showNew');
    /* Route::get('ordering-ballots/showNew/{id}', 'OrderingBallotController@showNew')->name('ordering-ballots.showNew'); */

    Route::resource('coordination-module', 'CoordinationModuleController');  // nuevas rutas
    Route::resource('coordination-workshop', 'CoordinationWorkshopController'); // nuevas rutas


    Route::get('ordering-ballots/pdfShow/{id}', 'OrderingBallotController@pdfShow')->name('ordering-ballots.pdfShow');
    Route::resource('ordering-ballots', 'OrderingBallotController');

    Route::resource('catalogs', 'CatalogController');

    Route::resource('comite', 'ComiteController');

    Route::resource('disability_general', 'TiposDiscapacidadGeneralController');

    Route::resource('sector', 'SectoreController');

    Route::resource('helps', 'HelpController');

    Route::resource('helpspecifics', 'HelpSpecificController');

    Route::resource('documentationong', 'DocumentationOngController');

     Route::get('sanctioning-tickets/pdfShowBallot1/{id}', 'SanctioningTicketController@pdfShowBallot1')->name('sanctioning-tickets.pdfShowBallot1');

    Route::get('sanctioning-tickets/pdfShowBallot2/{id}', 'SanctioningTicketController@pdfShowBallot2')->name('sanctioning-tickets.pdfShowBallot2');

    Route::post('sanctioning-tickets/aprobar/{id}', [App\Http\Controllers\Admin\SanctioningTicketController::class, 'aprobar'])->name('sanctioning-tickets.aprobar');

    Route::post('sanctioning-tickets/cancelar/{id}', [App\Http\Controllers\Admin\SanctioningTicketController::class, 'cancelar'])->name('sanctioning-tickets.cancelar');

    Route::resource('sanctioning-tickets', 'SanctioningTicketController');
    
    //administrative providences
    Route::get('administrative-providences/approved_providences', 'AdministrativeProvidenceController@approvedProveidences')->name('administrative-providences.approved_proveidences');
    Route::get('administrative-providences/pdfShow/{id}', 'AdministrativeProvidenceController@pdfShow')->name('administrative-providences.pdfShow');

    Route::resource('administrative-providences', 'AdministrativeProvidenceController');

    Route::get('table-settings/bulk-create', 'TableSettingController@createBulk')->name('table-settings.bulk-create');
    Route::post('table-settings/bulk-store', 'TableSettingController@bulkStore')->name('table-settings.bulk-store');
    Route::get('table-settings/edit-bulk', 'TableSettingController@editBulk')->name('table-settings.edit-bulk');
    Route::post('table-settings/bulk-update', 'TableSettingController@bulkUpdate')->name('table-settings.bulk-update');
    Route::get('table-settings/api/all', 'TableSettingController@listAll')->name('table-settings.api.all');
    Route::resource('table-settings', 'TableSettingController');

    // Rutas para ofertas laborales (computan y comparten completeness del CV)
    Route::middleware(['cv.complete'])->group(function(){
        Route::get('ofertas', [App\Http\Controllers\Admin\OfertasController::class, 'index'])->name('ofertas.index');
        Route::get('ofertas/{id}', [App\Http\Controllers\Admin\OfertasController::class, 'show'])->name('ofertas.show');
        Route::get('ofertas/api/listar', [App\Http\Controllers\Admin\OfertasController::class, 'getOfertas'])->name('ofertas.listar');
        Route::get('ofertas/api/estados', [App\Http\Controllers\Admin\OfertasController::class, 'getEstados'])->name('ofertas.estados');
        Route::get('ofertas/api/municipios/{estado_id}', [App\Http\Controllers\Admin\OfertasController::class, 'getMunicipios'])->name('ofertas.municipios');
        Route::get('ofertas/api/parroquias/{municipio_id}', [App\Http\Controllers\Admin\OfertasController::class, 'getParroquias'])->name('ofertas.parroquias');
        Route::post('ofertas/{id}/postular', [App\Http\Controllers\Admin\OfertasController::class, 'postular'])->name('ofertas.postular');
        Route::post('ofertas/{id}/retirar', [App\Http\Controllers\Admin\OfertasController::class, 'retirar'])->name('ofertas.retirar');
    });
           //Route::resource('type-interpretes', App\Http\Controllers\TypeInterpreteController::class);
      Route::resource('type-interprete', 'TypeInterpreteController');
 Route::get('companynotification/pdfShowNotification/{id}', 'CompanyNotificationController@pdfShow')->name('companyNotification.pdfShow');
    Route::resource('companyNotification', 'CompanyNotificationController');
    Route::resource('companynotification', 'CompanyNotificationController');
    // Rutas para reportes de Fiscalización


    // Ruta pública para la página de presentación


    Route::get('reportsfiscalizacion/filter_search/{data?}', 'ReportsFiscalizacionRequestController@filterSearch');
    Route::get('reportsfiscalizacion/export-all/{data?}', 'ReportsFiscalizacionRequestController@exportAll'); 

   
    Route::resource('consultancy-cases', 'ConsultancyCaseController');
    

    // Rutas para Fiscalización
    /* Route::group(['prefix' => 'fiscalizacion', 'as' => 'fiscalizacion.', 'namespace' => 'Fiscalizacion'], function () {
        Route::get('/', 'FiscalizacionController@index')->name('index');
        // Otras rutas para Fiscalización
    }); */

    // Rutas para Gestión
    Route::group(['prefix' => 'gestion', 'as' => 'gestion.', 'namespace' => 'Gestion'], function () {
        // Rutas para Familia
        Route::group(['prefix' => 'familia', 'as' => 'familia.', 'namespace' => 'Familia'], function () {
            Route::get('attendances/get_initial_interview/{id}', 'AttendancesController@getInitialInterview');
            Route::get('attendances/get_municipios/{id}', 'AttendancesController@getMunicipios');
            Route::get('attendances/get_parishes/{id}', 'AttendancesController@getParishes');
            Route::delete('attendances/destroy/{id}', 'AttendancesController@destroyCita');
            Route::get('attendances/pdfShow/{id}', 'AttendancesController@pdfShowInformeIntegral');
            Route::get('attendances/get_discapacidad_especifica/{id}', 'AttendancesController@getDiscapacidadEspecificaById');
            Route::get('attendances/close_case_temp/{id}', 'AttendancesController@CloseCaseTemp');
            Route::get('attendances/close_case/{id}', 'AttendancesController@CloseCase');
            // Ruta para asignar especialista (Gestión Familia)
            Route::get('attendances/get_asigned_specialist/{id}', 'AsignedSpecialistController@getAsignedSpecialist');
            Route::post('attendances/save_asigned_specialist', 'AsignedSpecialistController@saveAsignedSpecialist');
             Route::get('attendances/get_specialist_events', 'AsignedSpecialistController@getSpecialistEvents');
            Route::resource('attendances', 'AttendancesController');
            Route::resource('pcd_advices', 'PcdAdvicesController');
            Route::resource('schedule_apoinments', 'ScheduleApoinmentsController');

            //Entrevista Inicial
            Route::resource('initial_interview', 'InitialInterviewController');
            Route::resource('medical', 'MedicalController');
            Route::get('balance/getData/{gf_socioeconomic_id}', 'InterviewBalancesController@getData')->name('balance.getData');
            Route::resource('balance', 'InterviewBalancesController');
            Route::get('etiologica/getData/{gf_interview_id}', 'InterviewEtiologicalController@getData')->name('etiologica.getData');
            Route::resource('etiologica', 'InterviewEtiologicalController');
            Route::get('family_group/getData/{gfam_socio_family_id}', 'InterviewSocioFamliyGroupController@getData')->name('family_group.getData');
            Route::resource('family_group', 'InterviewSocioFamliyGroupController');
            Route::get('institution/getData/{gfam_socio_family_id}', 'InterviewIntitutionsController@getData')->name('institution.getData');
            Route::resource('institution', 'InterviewIntitutionsController');
            Route::resource('socio_family', 'InterviewSocioFamliyController');
            Route::resource('socio_economic', 'InterviewSocioEconomicController');

            Route::resource('social_report', 'InterviewSocioReportController');
            Route::get('group_family_report/getData/{gf_social_report_id}', 'InterviewSocialReportFamilyGroupsController@getData')->name('group_family_report.getData');
            Route::resource('group_family_report', 'InterviewSocialReportFamilyGroupsController');

            Route::get('result_case/user_for_role/{role}', 'InterviewResultCaseController@getUserForRole');
            Route::post('result_case/store_temp', 'InterviewResultCaseController@storeTemp');
            Route::resource('result_case', 'InterviewResultCaseController');

            Route::get('get_schedule_apoinments_by_pcd/{id}', 'GfamScheduleApoinmentController@getScheduleApoinmentsByPcd');
            Route::resource('schedule_apoinments', 'GfamScheduleApoinmentController');
            Route::get('attentions/action_plan/{id}', 'PcdAttentionsController@getActionPlan');
            Route::get('attentions/pdfShow/{id}', 'PcdAttentionsController@pdfShow');
            Route::resource('attentions', 'PcdAttentionsController');
        });

        // Rutas para Formación
        Route::group(['prefix' => 'formacion', 'as' => 'formacion.', 'namespace' => 'Formacion'], function () {

            Route::get('trainingrequest/export', 'ReportsTrainingRequestController@export')->name('trainingrequest.export');

            Route::get('trainingrequest/filter_search/{data?}', 'ReportsTrainingRequestController@filterSearch');
            Route::get('trainingrequest/certificates/{data}', 'ReportsTrainingRequestController@generateCertificates');
            Route::get('trainingrequest/reports', 'ReportsTrainingRequestController@getReports');
            Route::get('trainingrequest/get_attendences_by_training_request/{id}', 'TrainingRequestController@getAttendancesByTrainingRequest');
            Route::get('trainingrequest/get_requirement_training_request_by_id/{id}', 'TrainingRequestController@getRequerimentTrainingById');
            Route::post('trainingrequest/validate_certificate', 'TrainingRequestController@validateCertificate');
            Route::get('trainingrequest/approved_payment/{id}', 'TrainingRequestController@approvedPayment');
            Route::get('workshop/getData/{id}', 'WorkshopsController@getData');
            Route::get('workshop/{id}/content_workshop', 'WorkshopsController@contentWorkshop');
            Route::post('workshop/store_content', 'WorkshopsController@storeContent')->name('workshop.store_content');
            Route::get('/delete_content_workshop/{id}', 'WorkshopsController@deleteContentWorkshop')->name('workshop.delete_content_workshop');

                // Ruta para obtener workshops por coordination_module_id (AJAX)
            Route::get('/get-workshops/{coordination_module_id}',  'WorkshopsController@getWorkshopsByCoordinationModule');

            Route::resource('workshop', 'WorkshopsController');

            Route::resource('trainingrequest', 'TrainingRequestController');
            Route::resource('trainingrequirements', 'TrainingRequirementController');
        });

        // Rutas para Senacoa
        /* Route::group(['prefix' => 'senacoa', 'as' => 'senacoa.', 'namespace' => 'Senacoa'], function () {

            Route::resource('senacoa', 'SenacoaController');
        }); */
    
    });

    Route::get('senacoa/approved_interpreter/{id}', 'SenacoaController@approvedInterpreter');
    Route::get('senacoa/deny_interpreter/{id}', 'SenacoaController@denyInterpreter');
    Route::get('senacoa/pdf_cv/{id}', 'SenacoaController@getPdfCV');
    //Rutas para los reportes
    Route::get('senacoa/report', 'SenacoaReportController@getReportAll');
    Route::get('senacoa/filter_search/{data?}', 'SenacoaReportController@filterSearch');
    Route::get('senacoa/export', 'SenacoaReportController@export')->name('senacoa.export');
    Route::resource('senacoa', 'SenacoaController');
    // Rutas para Registro
    Route::group(['prefix' => 'registro', 'as' => 'registro.', 'namespace' => 'Registro'], function () {});
    // Rutas para la gestión de proveedores
    Route::get('supliers/get_municipios/{state_id}', 'ListOngController@getMunicipios');
    Route::get('supliers/get_parishes/{municipio_id}', 'ListOngController@getParishes');
    Route::resource('supliers', 'SuplierController');

    Route::post('payments/{payment}/accept', 'PaymentController@acceptPayment')->name('payments.accept');
    Route::resource('payments', 'PaymentController');
   
        
});

// Stop impersonation (available to any authenticated user when impersonating)
Route::middleware('auth')->post('/impersonate/stop', [\App\Http\Controllers\ImpersonationController::class, 'stop'])
    ->name('impersonate.stop');
Route::group(['prefix' => 'profile', 'as' => 'profile.', 'namespace' => 'Auth', 'middleware' => ['auth']], function () {
    // Change password
    if (file_exists(app_path('Http/Controllers/Auth/ChangePasswordController.php'))) {
        Route::get('password', 'ChangePasswordController@edit')->name('password.edit');
        Route::post('password', 'ChangePasswordController@update')->name('password.update');
        Route::post('profile', 'ChangePasswordController@updateProfile')->name('password.updateProfile');
        Route::post('profile/destroy', 'ChangePasswordController@destroy')->name('password.destroyProfile');
    }
});
    
// Rutas CV PCD (perfil profesional PCD) bajo prefijo /admin y middleware de administración
Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'admin', '2fa', 'log.presidenta']], function () {
    Route::get('/pcd-cv', [\App\Http\Controllers\PcdCvController::class, 'index'])->name('pcd_cv.index');
    Route::get('/pcd-cv/editar', [\App\Http\Controllers\PcdCvController::class, 'edit'])->name('pcd_cv.edit');
    Route::put('/pcd-cv', [\App\Http\Controllers\PcdCvController::class, 'update'])->name('pcd_cv.update');
    Route::get('/pcd-cv/descargar', [\App\Http\Controllers\PcdCvController::class, 'download'])->name('pcd_cv.download');

    // Perfil inline (titular, about, photo/pdf) - accept PUT and POST for robustness
    Route::match(['put','post'], '/pcd-cv/profile', [\App\Http\Controllers\PcdCvController::class, 'profileUpdate'])->name('pcd_cv.profile.update');

    // Experiencia laboral
    Route::get('/pcd-cv/experiencias', [\App\Http\Controllers\PcdCvController::class, 'experienceIndex'])->name('pcd_cv.experiences.index');
    Route::get('/pcd-cv/experiencias/crear', [\App\Http\Controllers\PcdCvController::class, 'experienceCreate'])->name('pcd_cv.experiences.create');
    Route::post('/pcd-cv/experiencias', [\App\Http\Controllers\PcdCvController::class, 'experienceStore'])->name('pcd_cv.experiences.store');
    Route::get('/pcd-cv/experiencias/{id}/editar', [\App\Http\Controllers\PcdCvController::class, 'experienceEdit'])->name('pcd_cv.experiences.edit');
    Route::put('/pcd-cv/experiencias/{id}', [\App\Http\Controllers\PcdCvController::class, 'experienceUpdate'])->name('pcd_cv.experiences.update');
    Route::delete('/pcd-cv/experiencias/{id}', [\App\Http\Controllers\PcdCvController::class, 'experienceDestroy'])->name('pcd_cv.experiences.destroy');

    // Formación académica
    Route::get('/pcd-cv/academico', [\App\Http\Controllers\PcdCvController::class, 'academicIndex'])->name('pcd_cv.academic.index');
    Route::get('/pcd-cv/academico/crear', [\App\Http\Controllers\PcdCvController::class, 'academicCreate'])->name('pcd_cv.academic.create');
    Route::post('/pcd-cv/academico', [\App\Http\Controllers\PcdCvController::class, 'academicStore'])->name('pcd_cv.academic.store');
    Route::get('/pcd-cv/academico/{id}/editar', [\App\Http\Controllers\PcdCvController::class, 'academicEdit'])->name('pcd_cv.academic.edit');
    Route::put('/pcd-cv/academico/{id}', [\App\Http\Controllers\PcdCvController::class, 'academicUpdate'])->name('pcd_cv.academic.update');
    Route::delete('/pcd-cv/academico/{id}', [\App\Http\Controllers\PcdCvController::class, 'academicDestroy'])->name('pcd_cv.academic.destroy');

    // Cursos
    Route::get('/pcd-cv/cursos', [\App\Http\Controllers\PcdCvController::class, 'courseIndex'])->name('pcd_cv.courses.index');
    Route::get('/pcd-cv/cursos/crear', [\App\Http\Controllers\PcdCvController::class, 'courseCreate'])->name('pcd_cv.courses.create');
    Route::post('/pcd-cv/cursos', [\App\Http\Controllers\PcdCvController::class, 'courseStore'])->name('pcd_cv.courses.store');
    Route::get('/pcd-cv/cursos/{id}/editar', [\App\Http\Controllers\PcdCvController::class, 'courseEdit'])->name('pcd_cv.courses.edit');
    Route::put('/pcd-cv/cursos/{id}', [\App\Http\Controllers\PcdCvController::class, 'courseUpdate'])->name('pcd_cv.courses.update');
    Route::delete('/pcd-cv/cursos/{id}', [\App\Http\Controllers\PcdCvController::class, 'courseDestroy'])->name('pcd_cv.courses.destroy');

    // Referencias
    Route::get('/pcd-cv/referencias', [\App\Http\Controllers\PcdCvController::class, 'referenceIndex'])->name('pcd_cv.references.index');
    Route::get('/pcd-cv/referencias/crear', [\App\Http\Controllers\PcdCvController::class, 'referenceCreate'])->name('pcd_cv.references.create');
    Route::post('/pcd-cv/referencias', [\App\Http\Controllers\PcdCvController::class, 'referenceStore'])->name('pcd_cv.references.store');
    Route::get('/pcd-cv/referencias/{id}/editar', [\App\Http\Controllers\PcdCvController::class, 'referenceEdit'])->name('pcd_cv.references.edit');
    Route::put('/pcd-cv/referencias/{id}', [\App\Http\Controllers\PcdCvController::class, 'referenceUpdate'])->name('pcd_cv.references.update');
    Route::delete('/pcd-cv/referencias/{id}', [\App\Http\Controllers\PcdCvController::class, 'referenceDestroy'])->name('pcd_cv.references.destroy');

    // Habilidades gestionadas en el index (sin página dedicada)
    Route::post('/pcd-cv/habilidades', [\App\Http\Controllers\PcdCvController::class, 'skillStore'])->name('pcd_cv.skills.store');
    Route::put('/pcd-cv/habilidades/{id}', [\App\Http\Controllers\PcdCvController::class, 'skillUpdate'])->name('pcd_cv.skills.update');
    Route::delete('/pcd-cv/habilidades/{id}', [\App\Http\Controllers\PcdCvController::class, 'skillDestroy'])->name('pcd_cv.skills.destroy');

    // Idiomas inline (no-reload)
    Route::post('/pcd-cv/idiomas', [\App\Http\Controllers\PcdCvController::class, 'languageStore'])->name('pcd_cv.languages.store');
    Route::put('/pcd-cv/idiomas/{id}', [\App\Http\Controllers\PcdCvController::class, 'languageUpdate'])->name('pcd_cv.languages.update');
    Route::delete('/pcd-cv/idiomas/{id}', [\App\Http\Controllers\PcdCvController::class, 'languageDestroy'])->name('pcd_cv.languages.destroy');

    // Vista previa/imprimible del currículum
    Route::get('/pcd-cv/preview', [\App\Http\Controllers\PcdCvController::class, 'preview'])->name('pcd_cv.preview');
    // Descargar PDF del currículum (DomPDF)
    Route::get('/pcd-cv/pdf', [\App\Http\Controllers\PcdCvController::class, 'pdf'])->name('pcd_cv.pdf');
  
});
    


Route::group(['prefix' => 'admin', 'as' => 'admin.', 'namespace' => 'Admin'], function () {
    Route::get('CertificadoAbi/{id}', [
        'uses' => 'PdfController@certificadoAbi'
    ]);
});

Route::resource("default", "DefaultBase\CrudDefaultController")->name('*', 'default');



//Route::group(['middleware' => 'guest'], function () {
Route::get('/wizard/step1', 'InterpreteRegistrationController@index')->name('wizard.step1');

Route::post('/wizard/step1/store', 'InterpreteRegistrationController@storeStep1')->name('wizard.step1.store');
Route::post('/wizard/step2/store', 'InterpreteRegistrationController@storeStep2')->name('wizard.step2.store');
Route::post('/wizard/step3/store', 'InterpreteRegistrationController@storeStep3')->name('wizard.step3.store');
Route::post('/wizard/step4/store', 'InterpreteRegistrationController@storeStep4')->name('wizard.step4.store');
Route::post('/wizard/step5/store', 'InterpreteRegistrationController@storeStep5')->name('wizard.step5.store');
Route::post('/wizard/step6/store', 'InterpreteRegistrationController@storeStep6')->name('wizard.step6.store');
Route::post('/wizard/step7/store', 'InterpreteRegistrationController@storeStep7')->name('wizard.step7.store');

Route::get('interpreters/get_municipios/{state_id}', 'InterpreteRegistrationController@getMunicipios');
Route::get('interpreters/get_parishes/{municipio_id}', 'InterpreteRegistrationController@getParishes');

Route::get('/wizard/step2/reference/{gs_interpreter_id}', 'InterpreteRegistrationController@getDataReference')->name('wizard.step2.reference.getDataReference');
Route::post('/wizard/step2/reference', 'InterpreteRegistrationController@storeReference')->name('wizard.step2.reference.storeReference');
Route::delete('/wizard/step2/reference/delete_reference/{id}', 'InterpreteRegistrationController@destroyReference');

Route::get('/wizard/step3/reference/{gs_interpreter_id}', 'InterpreteRegistrationController@getDataEducation')->name('wizard.step2.reference.getDataEducation');
Route::post('/wizard/step3/reference', 'InterpreteRegistrationController@storeEducation')->name('wizard.step2.reference.storeEducation');
Route::delete('/wizard/step3/reference/delete_education/{id}', 'InterpreteRegistrationController@destroyEducation');

Route::get('/wizard/step4/reference/{gs_interpreter_id}', 'InterpreteRegistrationController@getDataCursos')->name('wizard.step2.reference.cursos');
Route::post('/wizard/step4/reference', 'InterpreteRegistrationController@storeCursos')->name('wizard.step2.reference.storeCursos');
Route::delete('/wizard/step4/reference/delete_cursos/{id}', 'InterpreteRegistrationController@destroyCursos');

//});
Route::resource('interpreters', 'InterpreteRegistrationController')
    ->except(['show']) // Excluir el método show ya que no existe en el controlador
    ->names([
        'index' => 'interpreters.index',
        'create'  => 'interpreters.create',
        // ... y así sucesivamente para las otras acciones
    ]);
Route::get('ong/get_municipios/{state_id}', 'InterpreteRegistrationController@getMunicipios');
Route::get('ong/get_parishes/{municipio_id}', 'InterpreteRegistrationController@getParishes');
Route::post('ong/store_tab_responsible', 'OngRegistrationController@storeTabResponsible');
Route::post('ong/store_tab_beneficiary', 'OngRegistrationController@storeTabBeneficiary');
Route::get('ong/get_beneficiary_ong/{ong_id}', 'OngRegistrationController@getBeneficaryByOng');
Route::get('ong/get_help_by_ong/{ong_id}', 'OngRegistrationController@getHelpByOng');
Route::get('ong/get_help_by_ong_select/{ong_id}', 'OngRegistrationController@getHelpByOngSelect');

// Certificado de ONG: visualización/impresión para el usuario ONG autenticado
Route::middleware('auth')->get('ong/certificado', [OngRegistrationController::class, 'certificado'])->name('ong.certificado');

Route::delete('ong/delete_beneficiary/{id}', 'OngRegistrationController@deleteBeneficiary');
Route::post('ong/add_help', 'OngRegistrationController@addHelp');
Route::post('ong/store_tab_documentation', 'OngRegistrationController@storeTabDocumentation');

Route::delete('/ong/help/{id}', [OngRegistrationController::class, 'deleteHelp'])->name('ong.help.delete');
Route::put('/ong/help/{id}', [OngRegistrationController::class, 'updateHelp'])->name('ong.help.update');
Route::get('/ong/help/{id}', [OngRegistrationController::class, 'getHelp'])->name('ong.help.get');

Route::resource('ong', 'OngRegistrationController')
    ->names([
        'index' => 'ong.index',
        'store'  => 'ong.store'
        // ... y así sucesivamente para las otras acciones
    ]);

    //Route::resource('tipos-organizaciones-sociales', 'TiposOrganizacionesSocialeController');

Route::match(['GET','POST'], 'interpreters/verificar', function (Request $request) {
    $campo = (string) $request->input('campo', '');
    $valor = $request->input('valor', null);

    // Bloquear campos con caracteres no permitidos (defensa adicional)
    if (!preg_match('/^[a-zA-Z_]+$/', $campo)) {
        return response()->json([
            'error' => 'Campo no permitido',
            'existe' => false
        ], 400);
    }

    // Mapa explícito de columnas permitidas
    $allowedMap = [
        'name'   => 'name',
        'email'  => 'email',
        'phone'  => 'phone',
        'cedula' => 'cedula',
        'rif'    => 'rif',
        'id'     => 'id',
    ];

    if (!array_key_exists($campo, $allowedMap)) {
        return response()->json([
            'error' => 'Campo no permitido',
            'existe' => false
        ], 400);
    }

    $column = $allowedMap[$campo];

    // Validaciones por tipo de campo
    if ($column === 'id') {
        if (!is_numeric($valor)) {
            return response()->json([
                'error' => 'El valor para id debe ser numérico',
                'existe' => false
            ], 400);
        }
    } else {
        if ($valor === null || $valor === '') {
            return response()->json([
                'error' => 'El valor no puede estar vacío',
                'existe' => false
            ], 400);
        }
        $valor = (string) $valor;
    }

    try {
        $existe = GsInterpreter::where($column, $valor)->exists();
    } catch (\Exception $e) {
        \Log::error('Error en interpreters/verificar: ' . $e->getMessage());
        return response()->json([
            'error' => 'Error al verificar',
            'existe' => false
        ], 500);
    }

    return response()->json(['existe' => $existe]);
});
Route::post('ong/verificar', function (Request $request) {
    $campo = $request->campo;
    $valor = $request->valor;

    // Whitelist de columnas permitidas para prevenir SQL injection
    // Basado en el modelo Ong y las columnas fillable
    $allowedColumns = [
        'name',
        'tipo_organizacion_social_id',
        'type_rif_id',
        'rif',
        'object',
        'company_name',
        'official_gazette',
        'state_id',
        'municipality_id',
        'parishe_id',
        'address',
        'phone_1',
        'phone_2',
        'took',
        'folio',
        'number',
        'year',
        'id'
    ];
    
    // Validar que el campo esté en la whitelist
    if (!in_array($campo, $allowedColumns, true)) {
        \Log::warning('Intento de SQL injection en ong/verificar: campo=' . $campo);
        return response()->json([
            'error' => 'Campo no permitido',
            'existe' => false
        ], 400);
    }

    // Validar que el valor no esté vacío
    if (empty($valor)) {
        return response()->json([
            'error' => 'El valor no puede estar vacío',
            'existe' => false
        ], 400);
    }

    // Validar que el campo no contenga caracteres peligrosos
    if (preg_match('/[^a-zA-Z0-9_]/', $campo)) {
        \Log::warning('Intento de SQL injection en ong/verificar: campo contiene caracteres no permitidos: ' . $campo);
        return response()->json([
            'error' => 'Campo inválido',
            'existe' => false
        ], 400);
    }

    try {
        $query = Ong::where($campo, $valor);
        if ($request->filled('exclude_id') && is_numeric($request->exclude_id)) {
            $query->where('id', '!=', (int) $request->exclude_id);
        }
        $existe = $query->exists();
    } catch (\Exception $e) {
        \Log::error('Error en ong/verificar: ' . $e->getMessage());
        return response()->json([
            'error' => 'Error al verificar',
            'existe' => false
        ], 500);
    }

    return response()->json(['existe' => $existe]);
});
Route::post('ong/verificar_beneficiary', function (Request $request) {

    $campo = $request->campo;
    $valor = $request->valor;

    $existe = OngBeneficiary::where('email', $valor)->exists();

    return response()->json(['existe' => $existe]);
});

Route::post('ong/verificar_beneficiary', function (Request $request) {

    $campo = $request->campo;
    $valor = $request->valor;

    $existe = OngBeneficiary::where('email', $valor)->exists();

    return response()->json(['existe' => $existe]);
});

Route::post('ong/verificar_identity_card_pcd', function (Request $request) {

    $valor = $request->valor;

    // Validar que el valor no esté vacío
    if (empty($valor)) {
        return response()->json([
            'error' => 'El valor no puede estar vacío',
            'existe' => false
        ], 400);
    }

    // Validar que el valor no contenga caracteres peligrosos
    if (!preg_match('/^[a-zA-Z0-9\-_]+$/', $valor)) {
        \Log::warning('Intento de SQL injection en ong/verificar_identity_card_pcd: valor contiene caracteres no permitidos: ' . $valor);
        return response()->json([
            'error' => 'Valor inválido',
            'existe' => false
        ], 400);
    }

    try {
        // Usar solo 'pd.cedula' como campo fijo para prevenir SQL injection
        $existe = DB::table('personas_discapacidades as pd')
        ->join('personas_certificadas as pc', 'pd.id', '=', 'pc.personas_discapacidad_id')
        ->join('personas_discapacidades_tipos_discapacidades as pdtd', 'pd.id', '=', 'pdtd.personas_discapacidad_id')
        ->join('tipos_discapacidad_general as tdg', 'pdtd.tipos_discapacidad_id', '=', 'tdg.id')
        ->select(
            'pd.id',
            'pd.nombres as first_name',
            'pd.apellidos as last_name',
            'pd.fecha_nacimiento as birthdate',
            'pd.correo_electronico as email',
            'pd.telefono1 as phone_1',
            'pd.telefono2 as phone_2',
            'pd.sexo_id as sex_id',
            'pc.numero_certificado as certificate_number',
            'tdg.id as tipo_discapacidad_general_id'
        )
        ->where('pd.cedula', $valor)->first();

        return response()->json(['data' => $existe]);
    } catch (\Exception $e) {
        \Log::error('Error en ong/verificar_identity_card_pcd: ' . $e->getMessage());
        return response()->json([
            'error' => 'Error al verificar',
            'data' => null
        ], 500);
    }
});

// Nueva ruta para búsqueda por cédula usando el método del controlador
Route::get('ong/buscar_por_cedula', [OngRegistrationController::class, 'buscarPorCedula']);

//Route::resource('cargos', 'CargoController::class');


//Route::resource('cargos', 'cargosController::class');

// Rutas para reportes dinámicos en el panel de administración
Route::middleware(['auth'])->prefix('admin/reportes')->group(function () {
    Route::get('/', [ReportesController::class, 'index'])->name('admin.reportes.index');
    Route::get('create', [ReportesController::class, 'create'])->name('admin.reportes.create');
    Route::post('/', [ReportesController::class, 'store'])->name('admin.reportes.store');
    Route::get('{id}/edit', [ReportesController::class, 'edit'])->name('admin.reportes.edit');
    Route::put('{id}', [ReportesController::class, 'update'])->name('admin.reportes.update');
    Route::delete('{id}', [ReportesController::class, 'destroy'])->name('admin.reportes.destroy');
    Route::get('{id}', [ReportesController::class, 'show'])->name('admin.reportes.show');
    Route::post('{id}/execute', [ReportesController::class, 'execute'])->name('admin.reportes.execute');
    Route::get('viewer', [ReportesController::class, 'viewer'])->name('admin.reportes.viewer');
});

// Ruta para el visor de reportes (usuarios finales)
Route::middleware(['auth'])->prefix('reportes')->group(function () {
    Route::get('/', [ReportesController::class, 'viewer'])->name('reportes.viewer');
    Route::post('/{id}/run', [ReportesController::class, 'run'])->name('reportes.run');
    Route::get('/{id}/export/csv', [ReportesController::class, 'exportCsv'])->name('reportes.export.csv');
    Route::get('/{id}/export/excel', [ReportesController::class, 'exportExcel'])->name('reportes.export.excel');
    Route::get('/{id}/export/pdf', [ReportesController::class, 'exportPdf'])->name('reportes.export.pdf');
    Route::get('/{id}/metadata', [ReportesController::class, 'getColumnMetadata'])->name('reportes.metadata');
    Route::get('/{id}/values', [ReportesController::class, 'getColumnValues'])->name('reportes.values');
});

// Rutas para metadatos y operadores
Route::middleware(['auth'])->prefix('admin/reportes')->group(function () {
    Route::get('/table/{tableName}/metadata', [ReportesController::class, 'getTableMetadata'])->name('admin.reportes.table.metadata');
    Route::get('/operators', [ReportesController::class, 'getOperatorsForType'])->name('admin.reportes.operators');
});

// Ruta temporal para probar el webhook de Bancamiga
Route::get('/test-bancamiga-webhook', function () {
    // Usar la URL actual del navegador en lugar de config('app.url')
    $baseUrl = request()->getSchemeAndHttpHost();
    $url = $baseUrl . '/bancamiga/payment-webhook';
    $token = config('bancamiga.webhook_token');
    
    if (empty($token)) {
        return response()->json([
            'error' => 'Token de webhook no configurado',
            'url' => $url
        ], 500);
    }

    $payload = [
        'BancoOrig' => '0172',
        'FechaMovimiento' => now()->toDateString(),
        'HoraMovimiento' => now()->format('H:i:s'),
        'NroReferencia' => '018219',
        'PhoneOrig' => '584240000000',
        'PhoneDest' => '584240000000',
        'Status' => '000',
        'Descripcion' => 'pago',
        'Amount' => '5.64',
        'Refpk' => '202507250172584240000000018219',
    ];

    // En lugar de hacer una solicitud HTTP interna, llamar directamente al controlador
    try {
        $request = new \Illuminate\Http\Request();
        $request->merge($payload);
        $request->headers->set('Authorization', 'Bearer ' . $token);
        $request->headers->set('Content-Type', 'application/json');
        
        $controller = new \Eulehdd\Bancamiga\Http\Controllers\WebhookController();
        $response = $controller->handle($request);
        
        return response()->json([
            'url' => $url,
            'status' => 200,
            'response' => $response->getData(),
            'payload' => $payload,
            'success' => true,
            'method' => 'Direct controller call'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Error al procesar webhook: ' . $e->getMessage(),
            'url' => $url,
            'payload' => $payload,
            'exception' => [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]
        ], 500);
    }
});

Route::get('/test-webhook', [App\Http\Controllers\TestWebhookController::class, 'index'])->name('test.webhook');
Route::post('/test-webhook/send', [App\Http\Controllers\TestWebhookController::class, 'testWebhook'])->name('test.webhook.send');
Route::get('/presentacion', [PresentacionController::class, 'index'])->name('presentacion.index');

// Ruta para servir imágenes de storage con CORS configurado (sin prefijo /api)
// Esta ruta sirve las imágenes directamente desde storage con headers CORS
// No usa middleware 'web' para evitar CSRF y otros middlewares que puedan interferir
Route::options('/storage/uploads/pcd/{filename}', function () {
    return response('', 200, [
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
        'Access-Control-Allow-Headers' => 'Origin, Content-Type, Accept, Authorization, X-Requested-With',
        'Access-Control-Allow-Credentials' => 'true',
        'Access-Control-Max-Age' => '86400',
    ]);
});

Route::get('/storage/uploads/pcd/{filename}', function ($filename) {
    // Validar que el filename sea seguro (solo caracteres alfanuméricos, puntos, guiones)
    if (!preg_match('/^[a-zA-Z0-9._-]+$/', $filename)) {
        return response('Nombre de archivo inválido', 400, [
            'Access-Control-Allow-Origin' => '*',
        ]);
    }
    
    $base = pathinfo($filename, PATHINFO_FILENAME);
    $candidates = [
        $filename,
        $base . '.png',
        $base . '.jpg',
        $base . '.jpeg',
    ];

    $path = null;
    $servedName = null;
    foreach ($candidates as $candidate) {
        $candidatePath = storage_path('app/public/uploads/pcd/' . $candidate);
        if (file_exists($candidatePath)) {
            $path = $candidatePath;
            $servedName = $candidate;
            break;
        }
    }

    if (!$path) {
        return response('Archivo no encontrado', 404, [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, OPTIONS',
            'Access-Control-Allow-Headers' => 'Origin, Content-Type, Accept',
        ]);
    }
    
    $headers = [
        'Access-Control-Allow-Origin' => '*',
        'Access-Control-Allow-Methods' => 'GET, OPTIONS',
        'Access-Control-Allow-Headers' => 'Origin, Content-Type, Accept, Authorization, X-Requested-With',
        'Access-Control-Allow-Credentials' => 'true',
        'Cache-Control' => 'public, max-age=31536000',
    ];
    
    // Usar response()->file() para servir el archivo directamente sin agregar caracteres extra
    return response()->file($path, $headers);
})->name('storage.pcd.image');



// (Eliminado bloque duplicado de rutas PCD CV para evitar conflictos)




