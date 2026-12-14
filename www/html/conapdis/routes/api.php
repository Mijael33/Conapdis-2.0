<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\Api\V1\Admin\AuthController;
use PwsBackendBundle\Controller\TiposCedulasController;
use App\Http\Controllers\Api\V1\Admin\RolesApiController;
use App\Http\Controllers\Api\V1\Admin\UsersApiController;
use App\Http\Controllers\Api\V1\Admin\BusineApiController;
use App\Http\Controllers\Api\V1\Admin\StatesApiController;
use App\Http\Controllers\Api\V1\Admin\AdModuleApiController;
use App\Http\Controllers\Api\V1\Admin\PositionsApiController;
use App\Http\Controllers\Api\V1\Admin\CertificarApiController;
use App\Http\Controllers\Api\V1\Admin\DeclaracionesApiController;
use App\Http\Controllers\Api\V1\Admin\PersonaDiscapacidadApiController;
use App\Http\Controllers\Api\V1\Admin\OrtesisProtesisApiController;
use App\Http\Controllers\Api\V1\Admin\OngApiController;
use App\Http\Controllers\Api\V1\Admin\Catalagos\PresidenteController;
use App\Http\Controllers\ReportesController;
use App\Http\Controllers\BcvController;
use App\Helpers\BcvHelper;
use App\Http\Controllers\Api\V1\Admin\EmpresaExportController;
use App\Http\Controllers\Api\V1\Public\PcdCertificationStatusController;

/* Route::post('v1/login', [AuthController::class, 'login']);
Route::post('v1/users/store_bussiness', [UsersApiController::class, 'storeForBussiness']); */

/*
|--------------------------------------------------------------------------
| Verificación pública PCD certificada (páginas institucionales externas)
|--------------------------------------------------------------------------
| POST /api/v1/publico/pcd/verificar-certificacion
| Headers: X-Conapdis-Client-Key, Content-Type: application/json
| Body: cedula, captcha_token [, tipo_cedula, website(honeypot vacío)]
*/
Route::options(
    'v1/publico/pcd/verificar-certificacion',
    [PcdCertificationStatusController::class, 'options']
)->middleware(['public.pcd.preflight'])
 ->withoutMiddleware([
     \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
 ]);

Route::post(
    'v1/publico/pcd/verificar-certificacion',
    PcdCertificationStatusController::class
)->middleware(['public.pcd.client', 'throttle:public-pcd-verify'])
 ->withoutMiddleware([
     \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
 ]);

Route::get('v1/user/roles/byusername/sinaut', [AuthController::class, 'getUsuarioRolesByUseName']);
Route::get('v1/presidente/presidenteactual/sinaut', [PresidenteController::class, 'getPresidenteActual']);
Route::get('v1/certificar/personas/sinautenticar/byidcertificado/{id}', [CertificarApiController::class, 'getCertificadoByIdCertificado']);
Route::get('v1/certificar/capacidadeslimitbyidpersona/sinautenticar/{id}', [CertificarApiController::class, 'getDiscapacidadesLimitByIdPersona']);


Route::get('/bcv-currency', [BcvController::class, 'apiCurrencyValue']);

// Impersonation: intercambio de código temporal por token Sanctum (público, un solo uso)
Route::get('v1/impersonate/exchange', [AuthController::class, 'exchangeImpersonateCode']);

// Public endpoint to deliver Sentry config for frontends; returns enabled=false in non-production
Route::get('/v1/sentry-config', [\App\Http\Controllers\Api\SentryConfigController::class, '__invoke']);

// Eliminada redirección API para evitar conflicto con endpoint JSON

// Endpoint público para descargar el PDF del certificado
Route::get('certificados/pdf-publico/{id}', [\App\Http\Controllers\Api\V1\Admin\CertificarApiController::class, 'descargarPdfPublico']);
// CV PCD PDF (API) - requiere token de Sanctum
//Route::middleware('auth:sanctum')->group(function(){
    // ahora recibe el id de la persona con discapacidad (personas_discapacidad.id)
    Route::get('/v1/pcd-cv/pdf/{id}', [\App\Http\Controllers\PcdCvController::class, 'apiPdf']);
//});

Route::prefix('v1/reportes')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/', [ReportesController::class, 'index']);
    Route::get('{id}', [ReportesController::class, 'show']);
    Route::post('/', [ReportesController::class, 'store']);
    Route::put('{id}', [ReportesController::class, 'update']);
    Route::delete('{id}', [ReportesController::class, 'destroy']);
    Route::post('{id}/execute', [ReportesController::class, 'execute']);
});


Route::group(['prefix' => 'v1', 'as' => 'api.', 'namespace' => 'Api\V1\Admin'], function () {
    // Exportar empresas encontradas desde Excel (descarga CSV)
    Route::get('empresas/exportar-desde-excel', [EmpresaExportController::class, 'exportFromExcel']);
 
    // Unidad de Registro
    Route::get('unidad-registro', 'Catalagos\\UnidadRegistroController@getUnidadRegistroAll');
    Route::get('unidad-registro/by-parishe/{id}', 'Catalagos\\UnidadRegistroController@getUnidadRegistroByParisheId');
    Route::post('login', [AuthController::class, 'login']);
    Route::post('users/store_bussiness', 'UsersApiController@storeForBussiness');
    // Countries
    Route::resource('countries', 'CountryApiController');

    // States
    Route::get('states/for_country/{country_id}', 'StatesApiController@getStates');
    Route::resource('states', 'StatesApiController');

    // Municipalities
    Route::get('municipalities/for_state/{state_id}', 'MunicipalitiesApiController@municipalitiesForState');
    Route::resource('municipalities', 'MunicipalitiesApiController');

    // Parishes
    Route::get('parishes/for_municipality/{municipality_id}', 'ParishesApiController@parishesForMunicipality');
    Route::get('parishes/sectror_for_parishes/{parishe_id}', 'ParishesApiController@sectorsForParishe');
    
    Route::resource('parishes', 'ParishesApiController');

    Route::apiResource('document-requirements', 'DocumentRequirementApiController');
    //Route::apiResource('document-requirements', 'DocumentRequirementApiController');



    //RUTAS NUEVAS SISTEMA REGISTRO
    // Ruta para guardar estudiantes con discapacidad
    Route::post('students-with-disabilities', 'BusineApiController@storeStudent');
    // Ruta para consultar estudiantes con discapacidad
    Route::get('students-with-disabilities', 'BusineApiController@indexStudents');
    // Ruta para consultar estudiante por id
    Route::get('students-with-disabilities/{id}', 'BusineApiController@showStudent');
    // Ruta para actualizar estudiante por id
    Route::put('students-with-disabilities/{id}', 'BusineApiController@updateStudent');
    // Ruta para eliminar estudiante por id
    Route::delete('students-with-disabilities/{id}', 'BusineApiController@destroyStudent');
    Route::get('jornada/jornadas', 'Catalagos\JornadasController@getJornadas');
    Route::get('/usuarios', 'UsersApiController@getUsers');

    //RUTAS PARA GUARDAR NIÑOS NACIDOS CON DISCAPACIDAD
    Route::post('children-with-disabilities', 'BusineApiController@storeChild');
    Route::get('children-with-disabilities', 'BusineApiController@indexChildren');
    Route::get('children-with-disabilities/{id}', 'BusineApiController@showChild');
    Route::put('children-with-disabilities/{id}', 'BusineApiController@updateChild');
    Route::delete('children-with-disabilities/{id}', 'BusineApiController@destroyChild');

    //RUTAS PARA GUARDAR ORTESIS Y PROTESIS
    Route::post('ortesis-protesis', 'BusineApiController@storeOrtesisProtesis');
    Route::get('ortesis-protesis', 'BusineApiController@indexOrtesisProtesis');
    Route::get('ortesis-protesis/{id}', 'BusineApiController@showOrtesisProtesis');
    Route::put('ortesis-protesis/{id}', 'BusineApiController@updateOrtesisProtesis');
    Route::delete('ortesis-protesis/{id}', 'BusineApiController@destroyOrtesisProtesis');

    //RUTAS PARA GUARDAR LABORATORIOS DE ORTESIS
    Route::post('ortesis-laboratories', 'BusineApiController@storeOrtesisLaboratory');
    Route::get('ortesis-laboratories', 'BusineApiController@indexOrtesisLaboratories');
    Route::get('ortesis-laboratories/{id}', 'BusineApiController@showOrtesisLaboratory');
    Route::put('ortesis-laboratories/{id}', 'BusineApiController@updateOrtesisLaboratory');
    Route::delete('ortesis-laboratories/{id}', 'BusineApiController@destroyOrtesisLaboratory');

    //RUTAS PARA GUARDAR TALLERES DE REPARACION Y MANTENIMIENTO
    Route::post('workshops-technical-help', 'BusineApiController@storeWorkshopsTechnicalHelp');
    Route::get('workshops-technical-help', 'BusineApiController@indexWorkshopsTechnicalHelp');
    Route::get('workshops-technical-help/{id}', 'BusineApiController@showWorkshopsTechnicalHelp');
    Route::put('workshops-technical-help/{id}', 'BusineApiController@updateWorkshopsTechnicalHelp');
    Route::delete('workshops-technical-help/{id}', 'BusineApiController@destroyWorkshopsTechnicalHelp');

    //RUTAS PARA GUARDAR LSV INTERPRETER
    Route::post('lsv-interpreter', 'BusineApiController@storeLsvInterpreter');
    Route::get('lsv-interpreter', 'BusineApiController@indexLsvInterpreter');
    Route::get('lsv-interpreter/{id}', 'BusineApiController@showLsvInterpreter');
    Route::put('lsv-interpreter/{id}', 'BusineApiController@updateLsvInterpreter');
    Route::delete('lsv-interpreter/{id}', 'BusineApiController@destroyLsvInterpreter');

    //RUTAS PARA PROTESIS
    Route::apiResource('protesis', 'ProtesisApiController');
    //RUTAS PARA ORTESIS
    Route::apiResource('ortesis', 'OrtesisApiController');
    
    // Positions
    Route::get('positions/get_all', 'PositionsApiController@getAll');

 
    Route::get('positions/get_periods', 'PositionsApiController@getPeriodAll');
    Route::get('positions/get_people_linked/{id}', 'PositionsApiController@getPeopleLinked');
    Route::post('positions/save_statement', 'PositionsApiController@saveStatement');
    Route::post('positions/validate_statement', 'PositionsApiController@validateStatement');
    Route::get('positions/get_statement_by_bussines/{id}', 'PositionsApiController@getStatementByBussines');
    Route::get('positions/search_person_certificate/{query}', 'PositionsApiController@getCertificadosBySearch');
    Route::post('positions/linked', 'PositionsApiController@linked');
    Route::post('positions/unlinked', 'PositionsApiController@unlinked');
    Route::get('positions/get_linked_by_bussines/{id}', 'PositionsApiController@getLinkedByBussines');
    //oferts
  // Route::get('positions/get_ofert_all', [PositionsApiController::class, 'getOfertAll']);
    Route::get('positions/get_ofert_all', 'PositionsApiController@getOfertAll');
    Route::get('positions/get_charges', 'PositionsApiController@getcharges');
    Route::get('positions/get_profession', 'PositionsApiController@getProfession');
    Route::get('positions/get_discapacidades', 'PositionsApiController@getDiscapacidades');
    Route::post('positions/save_ofert', 'PositionsApiController@saveOfert');
    Route::get('positions/get_ofert_by_id/{id}', 'PositionsApiController@getOfertById'); 
    Route::post('positions/delete_ofert/{id}', 'PositionsApiController@deleteOfert'); 
    Route::get('positions/get_postulantes_by_id/{id}', 'PositionsApiController@getPostulantesByOfert');  
    Route::get('positions/position_representative_legal', 'PositionsApiController@getPositionRepresentativeLegal');
    Route::post('positions/cerrar_ofert/{id}', 'PositionsApiController@cerrarOfert');
    Route::post('positions/aprobar_postulante', 'PositionsApiController@aprobarPostulante');
    
    //training request
    Route::get('training/get_request_all/{id}', 'TrainingRequestApiController@getRequestAll');
    Route::get('training/get_workshops', 'TrainingRequestApiController@getWorkshops');
    Route::post('training/save_request', 'TrainingRequestApiController@saveRequest');
    Route::post('training/update_request', 'TrainingRequestApiController@updateRequest');
    Route::get('training/get_request_by_id/{id}', 'TrainingRequestApiController@getRequestById');
    Route::get('training/get_typerif', 'TrainingRequestApiController@getTypeRif');
    Route::get('training/get_typeDocument', 'TrainingRequestApiController@getTypeDocument');
    Route::get('training/get_sex_all', 'TrainingRequestApiController@getSexAll');
    Route::post('training/save_attendance', 'TrainingRequestApiController@saveAttendance');
    Route::get('training/get_attendance_by_request_id/{id}', 'TrainingRequestApiController@getAttendancesByRequetId');
    Route::get('training/delete_attendance/{id}', 'TrainingRequestApiController@deleteAttendances');
    Route::get('training/get_citas_by_bussine_id/{id}', 'TrainingRequestApiController@getCitas');
    Route::get('training/get_requirements_training', 'TrainingRequestApiController@getRequirementTraining');
    Route::get('training/get_grados_discapacidades', 'TrainingRequestApiController@getGradosDiscapacidades');
    Route::get('training/get_discapacidades', 'TrainingRequestApiController@getDiscapacidades');
    Route::post('training/save_training', 'TrainingRequestApiController@saveTraining');
    Route::get('training/get_evaluation_training_by_id/{id}', 'TrainingRequestApiController@getEvaluationTrainingById');
    Route::get('training/download_certificates/{id}', 'TrainingRequestApiController@downloadCertificates');

    //Santioning tikets
    Route::get('sanctioning-tickets/download/{id}', 'SanctioningTicketsApiController@downloadSanctioningTicket');
    Route::get('sanctioning-tickets/download_two/{id}', 'SanctioningTicketsApiController@downloadSanctioningTicketTwo');
    Route::apiResource('sanctioning-tickets', 'SanctioningTicketsApiController');





    //reports
    Route::post('positions/get_search_filter', 'PositionsApiController@getSearchFilter');
    Route::post('positions/get_search_filter_bussines', 'PositionsApiController@getSearchBussines');

    //actividades economicas
    Route::get('positions/economic-activies', 'PositionsApiController@getEconomicActivies');
    
    
   /*  //Santioning tikets
    Route::get('sanctioning-tickets/boleta_2', 'SanctioningTicketsApiController@showboletatwo');
    Route::apiResource('sanctioning-tickets', 'SanctioningTicketsApiController'); */
    
    
    

    Route::resource('positions', 'PositionsApiController');
    // User Types
    Route::apiResource('user-types', 'UserTypesApiController');

    // Economic Activies
    Route::apiResource('economic-activies', 'EconomicActiviesApiController');

    // Economic Sector
    Route::apiResource('economic-sectors', 'EconomicSectorApiController');

    // Company Types
    Route::apiResource('company-types', 'CompanyTypesApiController');

    
    Route::get('busines/validate_rif/{value}', 'BusineApiController@getExistRif'); 
    Route::get('busines/validate_email/{value}', 'BusineApiController@getExistEmail'); 

    // Declaraciones
    Route::post('/busines/store_step1', [BusineApiController::class, 'storeStep1']);
    Route::put('/busines/store_step2', [BusineApiController::class, 'storeStep2']);
    Route::put('/busines/store_step3', [BusineApiController::class, 'storeStep3']);
    Route::put('/busines/store_step4', [BusineApiController::class, 'storeStep4']);
    Route::put('/busines/store_step5', [BusineApiController::class, 'storeStep5']);
    Route::put('/busines/store_step6', [BusineApiController::class, 'storeStep6']);
    Route::put('/busines/update_busine', [BusineApiController::class, 'updateBusine']);
    Route::get('/busines/get_empresas', [BusineApiController::class, 'getEmpresas']);
    Route::get('/busines/informacionbasica/{id}', [BusineApiController::class, 'getInformacionBasica']);
    Route::delete('/busines/{id}/eliminar', [BusineApiController::class, 'eliminarEmpresa']);
    Route::post('/busines/activar_empresa', [BusineApiController::class, 'activarEmpresa']);
    Route::post('/busines/desactivar_empresa', [BusineApiController::class, 'desactivarEmpresa']);
    Route::post('/busines/cese_empresa', [BusineApiController::class, 'ceseEmpresa']);
    Route::get('/busines/search', [BusineApiController::class, 'getEmpresasSearch']);
    
    Route::post('busines/unlinked', 'BusineApiController@unlinked');
    Route::apiResource('busines', 'BusineApiController');

    Route::get('/declaraciones/busine/{id}', [DeclaracionesApiController::class, 'getDeclaracionesBusine']);
    Route::get('/declaraciones/personasvinculadas/{id}', [DeclaracionesApiController::class, 'getPersonasVinculadasBusine']);
    Route::get('/declaraciones/empresas/pdf/{id}', [DeclaracionesApiController::class, 'getDeclaracionPdfData']);
    Route::delete('/declaraciones/{id}/eliminar', [DeclaracionesApiController::class, 'deleteDeclaracion']);

    Route::apiResource('declaraciones', 'DeclaracionesApiController');

    // Rutas de ONG
    Route::get('ong', [OngApiController::class, 'index']);
    Route::get('ong/search', [OngApiController::class, 'search']);
    Route::get('ong/informacionbasica/{id}', [OngApiController::class, 'getInformationBasica']);
    Route::get('ong/{id}', [OngApiController::class, 'show']);
    Route::put('ong/{id}', [OngApiController::class, 'update']);
    Route::put('ong/{id}/responsable', [OngApiController::class, 'updateResponsable']);
    Route::get('ong/{id}/responsable', [OngApiController::class, 'getResponsable']);
    Route::post('ong/{id}/beneficiary', [OngApiController::class, 'storeBeneficiary']);
    Route::get('ong/{id}/beneficiaries', [OngApiController::class, 'getBeneficiaries']);
    Route::delete('beneficiaries/{id}', [OngApiController::class, 'destroyBeneficiary']);
    Route::put('beneficiaries/{id}', [OngApiController::class, 'updateBeneficiary']);
    Route::get('ong/{ong}/ayudas', [OngApiController::class, 'getAyudasAsignadas']);
    Route::post('ong/{ong}/ayudas', [OngApiController::class, 'agregarAyuda']);
    Route::put('ong/{ong}/ayudas/{ayudaAsignada}', [OngApiController::class, 'actualizarAyuda']);
    Route::delete('ong/ayudas/{ayudaAsignada}', [OngApiController::class, 'eliminarAyuda']);
    Route::get('ong/{id}/gettechnicalhelps', [OngApiController::class, 'gettechnicalhelps']);
    Route::get('ong/{ong}/documentacion', [OngApiController::class, 'getDocumentacion']);
    Route::post('ong/{ong}/documentacion', [OngApiController::class, 'guardarDocumentacion']);

    Route::get('personas-discapacidades/buscar', [PersonaDiscapacidadApiController::class, 'buscarPorCedula']);

    Route::post('positions/postularse/{id}', [PositionsApiController::class, 'postularseAOferta']);

    Route::prefix('reportes')->group(function () {
        Route::get('/', [ReportesController::class, 'index']); // Listar reportes
        Route::get('{id}', [ReportesController::class, 'show']); // Ver un reporte
        Route::post('/', [ReportesController::class, 'store']); // Crear reporte
        Route::put('{id}', [ReportesController::class, 'update']); // Actualizar reporte
        Route::delete('{id}', [ReportesController::class, 'destroy']); // Eliminar reporte
        Route::post('{id}/execute', [ReportesController::class, 'execute']); // Ejecutar reporte
        // Endpoints para visor de reportes (usuarios finales)
        Route::get('{id}/export/csv', [ReportesController::class, 'exportCsv']); // Exportar CSV (streaming, soporta 500k+ filas)
        Route::get('{id}/export/excel', [ReportesController::class, 'exportExcel']); // Exportar Excel
        Route::get('{id}/export/pdf', [ReportesController::class, 'exportPdf']); // Exportar PDF
        Route::get('{id}/metadata', [ReportesController::class, 'getColumnMetadata']); // Metadatos columnas
        Route::get('{id}/values', [ReportesController::class, 'getColumnValues']); // Valores de columnas
 
    
    });
});

Route::group(['prefix' => 'v1', 'as' => 'api.', 'namespace' => 'Api\V1\Admin', 'middleware' => ['auth:sanctum']], function () {
    Route::get('/roles/modulo', [AdModuleApiController::class, 'getModulesByRoles']); //new
    Route::get('/admodulos/{mod_id}/submodulo', [AdModuleApiController::class, 'getModulosChildByIdAndRol']); //new
    Route::get('/admodulos/padre', [AdModuleApiController::class, 'getModuloPadre']); //new
    Route::put('user/cambiopassword', [UsersApiController::class, 'updatePassword']); //new
    Route::get('/user', 'UsersApiController@getUsers'); //new
    Route::get('/user/search', [UsersApiController::class, 'search']); //new
    Route::get('/estado/porpais/{id}', [StatesApiController::class, 'getEstadosPorPais']); //new
    Route::get('/roles/list', [RolesApiController::class, 'getRoles']); //new
    Route::get('/user/byid/{id}', [UsersApiController::class, 'getUserById']); //new
    Route::put('/user/{id}/register', [UsersApiController::class, 'updateRegister']); //new
    Route::post('/user/register', [UsersApiController::class, 'storeRegister']); //new
    Route::delete('/user/{id}/role/{rolename}', [UsersApiController::class, 'destroyRole']); //new
    Route::delete('/user/{id}/delete', [UsersApiController::class, 'destroyUser']);

    //REPORTES
    
    // Route duplicada eliminada para evitar conflicto


    //CATALAGOS
    Route::post('/status/store', 'Catalagos\StatusController@store');
    Route::delete('/status/destroy/{id}', 'Catalagos\StatusController@destroy');
    Route::apiResource('status', 'Catalagos\StatusController');

    Route::post('/pais/store', 'Catalagos\PaisController@store');
    Route::delete('/pais/destroy/{id}', 'Catalagos\PaisController@destroy');
    Route::apiResource('pais', 'Catalagos\PaisController');

    Route::post('/tiposcedulas/store', 'Catalagos\TiposCedulasController@store');
    Route::delete('/tiposcedulas/destroy/{id}', 'Catalagos\TiposCedulasController@destroy');
    Route::apiResource('tiposcedulas', 'Catalagos\TiposCedulasController');

    Route::post('/estadosciviles/store', 'Catalagos\EstadosCivilesController@store');
    Route::delete('/estadosciviles/destroy/{id}', 'Catalagos\EstadosCivilesController@destroy');
    Route::apiResource('estadosciviles', 'Catalagos\EstadosCivilesController');
    //Tipos Discapacidades
    Route::post('/tiposdiscapacidad/store', 'Catalagos\TiposDiscapacidadController@store');
    Route::delete('/tiposdiscapacidad/destroy/{id}', 'Catalagos\TiposDiscapacidadController@destroy');
    Route::get('/tiposdiscapacidad/listado', 'Catalagos\TiposDiscapacidadController@tipoDiscapacidadAll');
    Route::get('/tiposdiscapacidad/pordiscapacidadglobal/{id}', 'Catalagos\TiposDiscapacidadController@tipoDiscapacidadById');
    Route::post('/tiposdiscapacidad/store_general', 'Catalagos\TiposDiscapacidadController@storeDiscGeneral');
    Route::put('/tiposdiscapacidad/update_general', 'Catalagos\TiposDiscapacidadController@updateDiscGeneral');
    Route::delete('/tiposdiscapacidad/delete_general/{id}', 'Catalagos\TiposDiscapacidadController@deleteGeneral');
    Route::get('/tiposdiscapacidad/listado_especifico', 'Catalagos\TiposDiscapacidadController@tipoDiscapacidadEspecificAll');
    Route::get('/tiposdiscapacidad/pordiscapacidadgeneral/{id}', 'Catalagos\TiposDiscapacidadController@tipoDiscapacidadEspecificById');
    Route::post('/tiposdiscapacidad/store_specific', 'Catalagos\TiposDiscapacidadController@storeDiscSpecific');
    Route::put('/tiposdiscapacidad/update_specific', 'Catalagos\TiposDiscapacidadController@updateDiscSpecific');
    Route::delete('/tiposdiscapacidad/delete_specific/{id}', 'Catalagos\TiposDiscapacidadController@deleteSpecific');
    Route::apiResource('tiposdiscapacidad', 'Catalagos\TiposDiscapacidadController');
    //end routes Tipos Discapacidades

    Route::post('/gradosdiscapacidades/store', 'Catalagos\GradosDiscapacidadesController@store');
    Route::delete('/gradosdiscapacidades/destroy/{id}', 'Catalagos\GradosDiscapacidadesController@destroy');
    Route::apiResource('gradosdiscapacidades', 'Catalagos\GradosDiscapacidadesController');

    // Ruta para descargar PDF de certificado
    Route::options('/certificar/download-pdf/{id}', function () {
        return response()->json();
    });
    Route::get('/certificar/download-pdf/{id}', [CertificarApiController::class, 'downloadPdf']);

    Route::post('/causasdiscapacidad/store', 'Catalagos\CausasDiscapacidadController@store');
    Route::delete('/causasdiscapacidad/destroy/{id}', 'Catalagos\CausasDiscapacidadController@destroy');
    Route::get('/causasdiscapacidad/causas', 'Catalagos\CausasDiscapacidadController@getCausasDiscGeneral');
    Route::get('/causasdiscapacidad/listado', 'Catalagos\CausasDiscapacidadController@getCausaspecificAll');
    Route::get('/causasdiscapacidad/porcausageneral/{id}', 'Catalagos\CausasDiscapacidadController@getCausaspecificByCausaId');
    Route::get('/causasdiscapacidad/porcausaespecifica/{id}', 'Catalagos\CausasDiscapacidadController@getCausaspecificById');
    Route::post('/causasdiscapacidad/store_specific', 'Catalagos\CausasDiscapacidadController@storeSpecific');
    Route::put('/causasdiscapacidad/update_specific', 'Catalagos\CausasDiscapacidadController@updateSpecific');
    Route::delete('/causasdiscapacidad/delete_specific/{id}', 'Catalagos\CausasDiscapacidadController@deleteSpecific');



    Route::apiResource('causasdiscapacidad', 'Catalagos\CausasDiscapacidadController');

    Route::post('/nivelesdependencia/store', 'Catalagos\NivelesDependenciaController@store');
    Route::delete('/nivelesdependencia/destroy/{id}', 'Catalagos\NivelesDependenciaController@destroy');
    Route::apiResource('nivelesdependencia', 'Catalagos\NivelesDependenciaController');

    Route::post('/enfermedad/store', 'Catalagos\EnfermedadController@store');
    Route::delete('/enfermedad/destroy/{id}', 'Catalagos\EnfermedadController@destroy');
    Route::apiResource('enfermedad', 'Catalagos\EnfermedadController');

    Route::post('/medicamento/store', 'Catalagos\MedicamentoController@store');
    Route::delete('/medicamento/destroy/{id}', 'Catalagos\MedicamentoController@destroy');
    Route::apiResource('medicamento', 'Catalagos\MedicamentoController');

    Route::post('/terapia/store', 'Catalagos\TerapiaController@store');
    Route::delete('/terapia/destroy/{id}', 'Catalagos\TerapiaController@destroy');
    Route::apiResource('terapia', 'Catalagos\TerapiaController');

    Route::get('/actividadeslimitadas/assitenciaanimal', 'Catalagos\ActividadesLimitadasController@getAsistenciaAnimal');
    Route::post('/actividadeslimitadas/store', 'Catalagos\ActividadesLimitadasController@store');
    Route::delete('/actividadeslimitadas/destroy/{id}', 'Catalagos\ActividadesLimitadasController@destroy');
    Route::apiResource('actividadeslimitadas', 'Catalagos\ActividadesLimitadasController');

    Route::post('/ayudatecnica/store', 'Catalagos\AyudaTecnicaController@store');
    Route::delete('/ayudatecnica/destroy/{id}', 'Catalagos\AyudaTecnicaController@destroy');
    Route::apiResource('ayudatecnica', 'Catalagos\AyudaTecnicaController');

    Route::post('/tipomision/store', 'Catalagos\TipoMisionController@store');
    Route::delete('/tipomision/destroy/{id}', 'Catalagos\TipoMisionController@destroy');
    Route::apiResource('tipomision', 'Catalagos\TipoMisionController');

    Route::post('/laboralinactivo/store', 'Catalagos\LaboralInactivoController@store');
    Route::delete('/laboralinactivo/destroy/{id}', 'Catalagos\LaboralInactivoController@destroy');
    Route::apiResource('laboralinactivo', 'Catalagos\LaboralInactivoController');

    Route::post('/gradoinstruccion/store', 'Catalagos\GradoInstruccionController@store');
    Route::delete('/gradoinstruccion/destroy/{id}', 'Catalagos\GradoInstruccionController@destroy');
    Route::apiResource('gradoinstruccion', 'Catalagos\GradoInstruccionController');
    //routes especialidades
    Route::post('/especialidades/store', 'Catalagos\EspecialidadesController@store');
    Route::delete('/especialidades/destroy/{id}', 'Catalagos\EspecialidadesController@destroy');
    Route::get('/especialidades/all', 'Catalagos\EspecialidadesController@getSpecialtiesAll');
    Route::get('/especialidades/gradoinstruccion', 'Catalagos\EspecialidadesController@getDegreesInstruction');
    Route::get('/especialidades/by_grade_id/{id}', 'Catalagos\EspecialidadesController@getSpecialtiesByGradeId');
    Route::put('/especialidades/update_mencion', 'Catalagos\EspecialidadesController@updateMencion');
    Route::post('/especialidades/store_mencion', 'Catalagos\EspecialidadesController@storeMencion');
    Route::delete('/especialidades/delete_mencion/{id}', 'Catalagos\EspecialidadesController@deleteMencion');

    Route::apiResource('especialidades', 'Catalagos\EspecialidadesController');
    //end routes especialidades
    Route::post('/tiposcompetencia/store', 'Catalagos\TiposCompetenciaController@store');
    Route::delete('/tiposcompetencia/destroy/{id}', 'Catalagos\TiposCompetenciaController@destroy');
    Route::get('/tiposcompetencia/competencias', 'Catalagos\TiposCompetenciaController@index');
    Route::apiResource('tiposcompetencia', 'Catalagos\TiposCompetenciaController');

    Route::post('/rangosdominios/store', 'Catalagos\RangosDominiosController@store');
    Route::delete('/rangosdominios/destroy/{id}', 'Catalagos\RangosDominiosController@destroy');
    Route::get('/rangosdominios/rangos', 'Catalagos\RangosDominiosController@index');
    Route::apiResource('rangosdominios', 'Catalagos\RangosDominiosController');

    Route::post('/actividadeseconomicas/store', 'Catalagos\ActividadsEconomicasController@store');
    Route::delete('/actividadeseconomicas/destroy/{id}', 'Catalagos\ActividadsEconomicasController@destroy');
    Route::apiResource('actividadeseconomicas', 'Catalagos\ActividadsEconomicasController');

    Route::post('/cargo/store', 'Catalagos\CargoController@store');
    Route::delete('/cargo/destroy/{id}', 'Catalagos\CargoController@destroy');
    Route::apiResource('cargo', 'Catalagos\CargoController');

    Route::post('/motivoretiro/store', 'Catalagos\MotivoRetiroController@store');
    Route::delete('/motivoretiro/destroy/{id}', 'Catalagos\MotivoRetiroController@destroy');
    Route::apiResource('motivoretiro', 'Catalagos\MotivoRetiroController');

    Route::post('/sexo/store', 'Catalagos\SexoController@store');
    Route::delete('/sexo/destroy/{id}', 'Catalagos\SexoController@destroy');
    Route::apiResource('sexo', 'Catalagos\SexoController');

    Route::post('/consejocomunal/store', 'Catalagos\ConsejoComunalController@store');
    Route::delete('/consejocomunal/destroy/{id}', 'Catalagos\ConsejoComunalController@destroy');
    Route::apiResource('consejocomunal', 'Catalagos\ConsejoComunalController');

    Route::post('/tiposrif/store', 'Catalagos\TiposRifController@store');
    Route::delete('/tiposrif/destroy/{id}', 'Catalagos\TiposRifController@destroy');
    Route::apiResource('tiposrif', 'Catalagos\TiposRifController');

    Route::post('/tiposempresas/store', 'Catalagos\TiposEmpresasController@store');
    Route::delete('/tiposempresas/destroy/{id}', 'Catalagos\TiposEmpresasController@destroy');
    Route::apiResource('tiposempresas', 'Catalagos\TiposEmpresasController');

    Route::post('/tipossectorempresa/store', 'Catalagos\TiposSectorEmpresaController@store');
    Route::delete('/tipossectorempresa/destroy/{id}', 'Catalagos\TiposSectorEmpresaController@destroy');
    Route::apiResource('tipossectorempresa', 'Catalagos\TiposSectorEmpresaController');

    Route::post('/periodo/store', 'Catalagos\PeriodoController@store');
    Route::delete('/periodo/destroy/{id}', 'Catalagos\PeriodoController@destroy');
    Route::apiResource('periodo', 'Catalagos\PeriodoController');

    Route::post('/nacionalidades/store', 'Catalagos\NacionalidadesController@store');
    Route::delete('/nacionalidades/destroy/{id}', 'Catalagos\NacionalidadesController@destroy');
    Route::apiResource('nacionalidades', 'Catalagos\NacionalidadesController');

    Route::post('/especialidadesmedicas/store', 'Catalagos\EspecialidadesMedicasController@store');
    Route::delete('/especialidadesmedicas/destroy/{id}', 'Catalagos\EspecialidadesMedicasController@destroy');
    Route::apiResource('especialidadesmedicas', 'Catalagos\EspecialidadesMedicasController');

    Route::post('/hospitales/store', 'Catalagos\HospitalesController@store');
    Route::delete('/hospitales/destroy/{id}', 'Catalagos\HospitalesController@destroy');
    Route::apiResource('hospitales', 'Catalagos\HospitalesController');

    Route::post('/fenotipo/store', 'Catalagos\FenotipoController@store');
    Route::delete('/fenotipo/destroy/{id}', 'Catalagos\FenotipoController@destroy');
    Route::apiResource('fenotipo', 'Catalagos\FenotipoController');

    Route::post('/alergia/store', 'Catalagos\AlergiaController@store');
    Route::delete('/alergia/destroy/{id}', 'Catalagos\AlergiaController@destroy');
    Route::apiResource('alergia', 'Catalagos\AlergiaController');

    Route::post('/tipozona/store', 'Catalagos\TipoZonaController@store');
    Route::delete('/tipozona/destroy/{id}', 'Catalagos\TipoZonaController@destroy');
    Route::apiResource('tipozona', 'Catalagos\TipoZonaController');

    Route::post('/tipovia/store', 'Catalagos\TipoViaController@store');
    Route::delete('/tipovia/destroy/{id}', 'Catalagos\TipoViaController@destroy');
    Route::apiResource('tipovia', 'Catalagos\TipoViaController');

    Route::post('/centrosalud/store', 'Catalagos\CentroSaludController@store');
    Route::delete('/centrosalud/destroy/{id}', 'Catalagos\CentroSaludController@destroy');
    Route::apiResource('centrosalud', 'Catalagos\CentroSaludController');

    Route::post('/tipotenencia/store', 'Catalagos\TipoTenenciaController@store');
    Route::delete('/tipotenencia/destroy/{id}', 'Catalagos\TipoTenenciaController@destroy');
    Route::apiResource('tipotenencia', 'Catalagos\TipoTenenciaController');

    Route::post('/tipovivienda/store', 'Catalagos\TipoViviendaController@store');
    Route::delete('/tipovivienda/destroy/{id}', 'Catalagos\TipoViviendaController@destroy');
    Route::apiResource('tipovivienda', 'Catalagos\TipoViviendaController');

    Route::post('/tiposervicio/store', 'Catalagos\TipoServicioController@store');
    Route::delete('/tiposervicio/destroy/{id}', 'Catalagos\TipoServicioController@destroy');
    Route::apiResource('tiposervicio', 'Catalagos\TipoServicioController');

    Route::post('/tipoprocedenciaagua/store', 'Catalagos\TipoProcedenciaAguaController@store');
    Route::delete('/tipoprocedenciaagua/destroy/{id}', 'Catalagos\TipoProcedenciaAguaController@destroy');
    Route::apiResource('tipoprocedenciaagua', 'Catalagos\TipoProcedenciaAguaController');

    Route::post('/tipoprocedenciaelectricidad/store', 'Catalagos\TipoProcedenciaElectricidadController@store');
    Route::delete('/tipoprocedenciaelectricidad/destroy/{id}', 'Catalagos\TipoProcedenciaElectricidadController@destroy');
    Route::apiResource('tipoprocedenciaelectricidad', 'Catalagos\TipoProcedenciaElectricidadController');

    Route::post('/tiporesiduos/store', 'Catalagos\TipoResiduosController@store');
    Route::delete('/tiporesiduos/destroy/{id}', 'Catalagos\TipoResiduosController@destroy');
    Route::apiResource('tiporesiduos', 'Catalagos\TipoResiduosController');

    Route::post('/deporte/store', 'Catalagos\DeporteController@store');
    Route::delete('/deporte/destroy/{id}', 'Catalagos\DeporteController@destroy');
    Route::apiResource('deporte', 'Catalagos\DeporteController');

    Route::post('/actividadcultural/store', 'Catalagos\ActividadCulturalController@store');
    Route::delete('/actividadcultural/destroy/{id}', 'Catalagos\ActividadCulturalController@destroy');
    Route::apiResource('actividadcultural', 'Catalagos\ActividadCulturalController');

    Route::post('/carrera/store', 'Catalagos\CarreraController@store');
    Route::delete('/carrera/destroy/{id}', 'Catalagos\CarreraController@destroy');
    Route::apiResource('carrera', 'Catalagos\CarreraController');

    Route::post('/beneficio/store', 'Catalagos\BeneficioController@store');
    Route::delete('/beneficio/destroy/{id}', 'Catalagos\BeneficioController@destroy');
    Route::apiResource('beneficio', 'Catalagos\BeneficioController');

    Route::post('/etnia/store', 'Catalagos\EtniaController@store');
    Route::delete('/etnia/destroy/{id}', 'Catalagos\EtniaController@destroy');
    Route::apiResource('etnia', 'Catalagos\EtniaController');
    
    // Profesiones (Catálogo para Angular catálogo UI)
    Route::post('/profesiones/store', 'Catalagos\ProfesionesController@store');
    Route::delete('/profesiones/destroy/{id}', 'Catalagos\ProfesionesController@destroy');
    Route::get('/profesiones', 'Catalagos\ProfesionesController@index');
    Route::post('/profesiones/update', 'Catalagos\ProfesionesController@update');
    Route::put('/profesiones/update', 'Catalagos\ProfesionesController@update');
    //routes location
    Route::post('/localizacion/store', 'Catalagos\LocalizacionController@store');
    Route::delete('/localizacion/destroy/{id}', 'Catalagos\LocalizacionController@destroy');
    Route::get('/localizacion/listado', 'Catalagos\LocalizacionController@getLocationAll');
    Route::get('/localizacion/pordiscapacidadgeneral/{id}', 'Catalagos\LocalizacionController@getLocationById');
    Route::post('/localizacion/store_location', 'Catalagos\LocalizacionController@storeLocation');
    Route::put('/localizacion/update_location', 'Catalagos\LocalizacionController@updateLocation');
    Route::delete('/localizacion/delete_location/{id}', 'Catalagos\LocalizacionController@deleteLocation');
    Route::apiResource('localizacion', 'Catalagos\LocalizacionController');
    //end routes location 

    Route::post('/tipointervencion/store', 'Catalagos\TipoIntervencionController@store');
    Route::delete('/tipointervencion/destroy/{id}', 'Catalagos\TipoIntervencionController@destroy');
    Route::apiResource('tipointervencion', 'Catalagos\TipoIntervencionController');

    Route::post('/tiposupervicion/store', 'Catalagos\TipoSupervicionController@store');
    Route::delete('/tiposupervicion/destroy/{id}', 'Catalagos\TipoSupervicionController@destroy');
    Route::apiResource('tiposupervicion', 'Catalagos\TipoSupervicionController');

    Route::post('/presidente/store', 'Catalagos\PresidenteController@store');
    Route::delete('/presidente/destroy/{id}', 'Catalagos\PresidenteController@destroy');
    Route::get('/presidente/presidenteactual', 'Catalagos\PresidenteController@getPresidenteActual');
    Route::apiResource('presidente', 'Catalagos\PresidenteController');

    Route::post('/tiposjornadas/store', 'Catalagos\TiposJornadasController@store');
    Route::delete('/tiposjornadas/destroy/{id}', 'Catalagos\TiposJornadasController@destroy');
    Route::get('/tiposjornadas/jornadas', 'Catalagos\TiposJornadasController@getTiposJornadas');

    Route::apiResource('tiposjornadas', 'Catalagos\TiposJornadasController');

    Route::post('/motivoreimpresion/store', 'Catalagos\MotivoReimpresionController@store');
    Route::delete('/motivoreimpresion/destroy/{id}', 'Catalagos\MotivoReimpresionController@destroy');
    Route::apiResource('motivoreimpresion', 'Catalagos\MotivoReimpresionController');

    Route::post('/genero/store', 'Catalagos\GeneroController@store');
    Route::delete('/genero/destroy/{id}', 'Catalagos\GeneroController@destroy');
    Route::apiResource('genero', 'Catalagos\GeneroController');

    Route::post('/sociales/store', 'Catalagos\SocialesController@store');
    Route::delete('/sociales/destroy/{id}', 'Catalagos\SocialesController@destroy');
    Route::apiResource('sociales', 'Catalagos\SocialesController');

    Route::post('/animales/store', 'Catalagos\AnimalesController@store');
    Route::delete('/animales/destroy/{id}', 'Catalagos\AnimalesController@destroy');
    Route::apiResource('animales', 'Catalagos\AnimalesController');

    
    // Pagos y pagos pendientes
   
        Route::get('payments/pending/{busine_id}', 'PaymentApiController@pendingPayments');
        Route::get('payments/registration-status/{busine_id}', 'PaymentApiController@registrationStatus');
        Route::get('payments/all/{busine_id}', 'PaymentApiController@allPayments');
        Route::post('payments/pay/{id}', 'PaymentApiController@pay');
        Route::post('payments', 'PaymentApiController@store');
        Route::get('payments/{id}', 'PaymentApiController@show');
        Route::delete('payments/{id}', 'PaymentApiController@destroy');
   
        Route::get('payments/busine/{busine_id}', 'PaymentApiController@getPaymentsByBusineId');
        Route::get('payments/busine/{busine_id}/pending', 'PaymentApiController@getPendingPaymentsByBusineId');
        Route::get('payments/busine/{busine_id}/paid', 'PaymentApiController@getPaidPaymentsByBusineId');

    // States
    Route::get('states/country/{country_id}', 'BusineApiController@getStates');
    // Municipalities
    Route::get('municipalities/state/{state_id}', 'BusineApiController@municipalitiesForState');
    // Parishes
    Route::get('parishes/municipality/{municipality_id}', 'BusineApiController@parishesForMunicipality');
    Route::get('parishes/sectror_por_parroquia/{parishe_id}', 'BusineApiController@sectorsForParishe');

    //routes afectacion
    Route::get('/afectacion/listado', 'Catalagos\TiposAfectacionController@tiposAfectacionAll');
    Route::get('/afectacion/pordiscapacidadgeneral/{id}', 'Catalagos\TiposAfectacionController@tipoAfectacionById');
    Route::post('/afectacion/store_afectacion', 'Catalagos\TiposAfectacionController@storeAfectacion');
    Route::put('/afectacion/update_afectacion', 'Catalagos\TiposAfectacionController@updateAfectacion');
    Route::delete('/afectacion/delete_afectacion/{id}', 'Catalagos\TiposAfectacionController@deleteAfectacion');
    //end routes afectacion

    //routes estados
    Route::get('/estado/listado', 'Catalagos\PaisController@getStatesAll');
    Route::post('/estado/store', 'Catalagos\PaisController@storeState');
    Route::put('/estado/update', 'Catalagos\PaisController@updateState');
    Route::delete('/estado/delete/{id}', 'Catalagos\PaisController@deleteState');
    //end routes estados

    //routes municipios
    Route::get('/municipio/listado', 'Catalagos\MunicipioController@getMunicipiosAll');
    Route::post('/municipio/store', 'Catalagos\MunicipioController@storeMunicipality');
    Route::put('/municipio/update', 'Catalagos\MunicipioController@updateMunicipality');
    Route::delete('/municipio/delete/{id}', 'Catalagos\MunicipioController@deleteMunicipality');
    Route::get('/municipio/porestado/{id}', 'Catalagos\MunicipioController@getMunicipiosByStateId');
    //end routes municipios

    //routes parroquias
    Route::get('/parroquia/listado', 'Catalagos\ParroquiaController@getParishesAll');
    Route::post('/parroquia/store', 'Catalagos\ParroquiaController@storeParishes');
    Route::put('/parroquia/update', 'Catalagos\ParroquiaController@updateParishes');
    Route::delete('/parroquia/delete/{id}', 'Catalagos\ParroquiaController@deleteParishes');
    Route::get('/parroquia/pormunicipio/{id}', 'Catalagos\ParroquiaController@getParishesByMunicipalityId');
    //end routes parroquias

    //routes sectores
    Route::get('/sector/listado', 'Catalagos\SectorController@getSectorAll');
    Route::post('/sector/store', 'Catalagos\SectorController@storeSector');
    Route::put('/sector/update', 'Catalagos\SectorController@updateSector');
    Route::delete('/sector/delete/{id}', 'Catalagos\SectorController@deleteSector');
    Route::get('/sector/porparroquia/{id}', 'Catalagos\SectorController@getSectorByParisheId');
    
    //routes unidad registro
    Route::get('/unidadregistro/listado', 'Catalagos\UnidadRegistroController@getUnidadRegistroAll');
    Route::post('/unidadregistro/store', 'Catalagos\UnidadRegistroController@storeUnidadRegistro');
    Route::put('/unidadregistro/update', 'Catalagos\UnidadRegistroController@updateUnidadRegistro');
    Route::delete('/unidadregistro/delete/{id}', 'Catalagos\UnidadRegistroController@deleteUnidadRegistro');
    Route::get('/unidadregistro/porparroquia/{id}', 'Catalagos\UnidadRegistroController@getUnidadRegistroByParisheId');
    //end routes sectores

    //routes medicos
    Route::get('/medicos', 'Catalagos\MedicosController@getMedicos');
    Route::get('/medicos/list', 'Catalagos\MedicosController@getMedicosAll');
    Route::post('/medicos/store', 'Catalagos\MedicosController@storeMedico');
    Route::put('/medicos/update', 'Catalagos\MedicosController@updateMedico');
    Route::delete('/medicos/delete/{id}', 'Catalagos\MedicosController@deleteMedico');
    Route::get('/medicos/data/{id}', 'Catalagos\MedicosController@getMedicoById');
    Route::get('/medicos/cedula', 'Catalagos\MedicosController@getBusineByIdentityCard');
    Route::get('/medicos/nacionalidades', 'Catalagos\MedicosController@getNacionalidades');
    Route::get('/medicos/especialidadesmedicas', 'Catalagos\MedicosController@getSpecialistMedical');
    Route::get('/medicos/hospitales', 'Catalagos\MedicosController@getHospital');
    Route::get('/medicos/bycedula/{cedula}', 'Catalagos\MedicosController@getMedicalByCedula');
    Route::get('/medicos/search/{search}', 'Catalagos\MedicosController@getMedicoBySearch');
    Route::get('/medicos/registromedico', 'Catalagos\MedicosController@registroMedico');

    //end routes medicos

    //routes jornadas
    Route::post('jornada/store', 'Catalagos\JornadasController@store');
    Route::put('jornada/update', 'Catalagos\JornadasController@update'); //new
    Route::delete('/jornada/delete/{id}', 'Catalagos\JornadasController@delete');
    Route::get('/jornada/data_by_id/{id}', 'Catalagos\JornadasController@getJornadaById');
    Route::get('/jornada/search/{search}', 'Catalagos\JornadasController@getJornadaBySearch');
    //end routes jornadas

    //routes PCD
    Route::prefix('personadiscapacidad')->middleware(['auth:sanctum'])->group(function () {
        Route::get('/', [PersonaDiscapacidadApiController::class, 'index']);
        Route::post('/', [PersonaDiscapacidadApiController::class, 'storeInfobasica']);
        Route::delete('/{id}', [PersonaDiscapacidadApiController::class, 'destroy']);
        Route::put('/update', [PersonaDiscapacidadApiController::class, 'update']);
        Route::put('/datosycaracteristicas', [PersonaDiscapacidadApiController::class, 'datosycaracteristicas']);
        Route::put('/direccion', [PersonaDiscapacidadApiController::class, 'direccion']);
        Route::put('/representante', [PersonaDiscapacidadApiController::class, 'representante']);
        Route::put('/discapacidades', [PersonaDiscapacidadApiController::class, 'discapacidades']);
        Route::put('/store_step5', [PersonaDiscapacidadApiController::class, 'storeStep5']);
        Route::put('/store_step6', [PersonaDiscapacidadApiController::class, 'storeStep6']);
        Route::put('/store_step7', [PersonaDiscapacidadApiController::class, 'storeStep7']);
        Route::put('/store_step8', [PersonaDiscapacidadApiController::class, 'storeStep8']);
        Route::put('/store_step9', [PersonaDiscapacidadApiController::class, 'storeStep9']);
        Route::put('/store_step10', [PersonaDiscapacidadApiController::class, 'storeStep10']);
        Route::put('/store_step11', [PersonaDiscapacidadApiController::class, 'storeStep11']);
        Route::put('/store_step12', [PersonaDiscapacidadApiController::class, 'storeStep12']);
        
        // Rutas de búsqueda e información
        Route::get('/informacionbasica/{id}', [PersonaDiscapacidadApiController::class, 'getDataInformacionBasicaById']);
        Route::get('/search', [PersonaDiscapacidadApiController::class, 'search']);
        Route::get('/buscarenjosegregorio/{cedula}', [PersonaDiscapacidadApiController::class, 'getByIdentityCard']);
        Route::get('/buscarenjosegregoriosolonumero/{id}', [PersonaDiscapacidadApiController::class, 'buscarenjosegregoriosolonumero']);
        Route::get('/autocomplete/{search}', [PersonaDiscapacidadApiController::class, 'getPersonasForAutocomplete']);
        
        // Rutas de datos específicos
        Route::get('/tipoviabypersona/{id}', 'Catalagos\TipoViaController@getTipoViaByPersona');
        Route::get('/alergiasbypersona/{id}', [PersonaDiscapacidadApiController::class, 'alergiasByPersona']);
        Route::get('/tipocentrosaludbypersona/{id}', [PersonaDiscapacidadApiController::class, 'tipocentrosaludbypersona']);
        Route::get('/tiposerviciobypersona/{id}', [PersonaDiscapacidadApiController::class, 'tiposerviciobypersona']);
        Route::get('/procedenciaaguabypersona/{id}', [PersonaDiscapacidadApiController::class, 'procedenciaaguabypersona']);
        Route::get('/procedenciaelectricidadbypersona/{id}', [PersonaDiscapacidadApiController::class, 'procedenciaelectricidadbypersona']);
        Route::get('/tiporesiduosbypersona/{id}', [PersonaDiscapacidadApiController::class, 'tiporesiduosbypersona']);
        Route::get('/actividadeslimitadasbypersona/{id}', [PersonaDiscapacidadApiController::class, 'actividadeslimitadasbypersona']);
        Route::get('/ayudatecnicabypersona/{id}', [PersonaDiscapacidadApiController::class, 'ayudatecnicabypersona']);
        Route::get('/asistenciaanimalbypersona/{id}', [PersonaDiscapacidadApiController::class, 'asistenciaanimalbypersona']);
        Route::get('/discapacidadesbypersona/{id}', [PersonaDiscapacidadApiController::class, 'discapacidadesbypersona']);
        Route::get('/ayudatecnicaquerequierebypersona/{id}', [PersonaDiscapacidadApiController::class, 'ayudatecnicaquerequierebypersona']);
        Route::get('/enfermedadesbypersona/{id}', [PersonaDiscapacidadApiController::class, 'enfermedadesbypersona']);
        Route::get('/medicamentosbypersona/{id}', [PersonaDiscapacidadApiController::class, 'medicamentosbypersona']);
        Route::get('/terapiaquenecesitabypersona/{id}', [PersonaDiscapacidadApiController::class, 'terapiaquenecesitabypersona']);
        Route::get('/terapiabypersona/{id}', [PersonaDiscapacidadApiController::class, 'terapiabypersona']);
        Route::post('/documentos', [PersonaDiscapacidadApiController::class, 'uploadDocumentos']);
        Route::get('/documentos/{id}', [PersonaDiscapacidadApiController::class, 'getDocumentos']);
        
        // Actividades limitadas
        Route::post('/actividadeslimitadas', [PersonaDiscapacidadApiController::class, 'storeActividadesLimitadas']);
        Route::get('/versinocalifica/{id}', [PersonaDiscapacidadApiController::class, 'verSiNoesCalificado']);
        Route::delete('/discapacidad/{id}/iddiscapacidad/{iddiscapacidad}', [PersonaDiscapacidadApiController::class, 'deleteDiscapacidad']);
        Route::delete('/actividadeslimitadasbypersona/{id}/idactividades/{idactividades}', [PersonaDiscapacidadApiController::class, 'deleteActividadesLimitadasByPersona']);
        Route::get('/misionesbypersona/{id}', [PersonaDiscapacidadApiController::class, 'getMisionesByPersona']);
        Route::get('/beneficiosbypersona/{id}', [PersonaDiscapacidadApiController::class, 'getBeneficioByPersona']);
        Route::put('/atencionmedica', [PersonaDiscapacidadApiController::class, 'putDataAtencionMedica']);
        Route::put('/participacion', [PersonaDiscapacidadApiController::class, 'putDataParticipacion']);
        Route::post('/datoslaborales/register', [PersonaDiscapacidadApiController::class, 'postDataDatosLaborales']);
        Route::post('/datoslaborales/dataeducativos', [PersonaDiscapacidadApiController::class, 'postDataDatosEducativos']);
        Route::post('/datoslaborales/capacidades', [PersonaDiscapacidadApiController::class, 'postDataCapacitacionLaboral']);
        Route::post('/datoslaborales/experiencialaboral', [PersonaDiscapacidadApiController::class, 'postDataExperienciaLaboral']);
        Route::put('/datoslaborales/grupofamiliar', [PersonaDiscapacidadApiController::class, 'putDataGrupoFamiliar']);
        Route::get('/datoslaborales/persona/{id}', [PersonaDiscapacidadApiController::class, 'getDataLaboral']);
        Route::get('/datoslaborales/competencias/{idlaboral}', [PersonaDiscapacidadApiController::class, 'getDataLaboralCompetencias']);
        Route::get('/datoslaborales/competencias/certificar/{idlaboral}', [PersonaDiscapacidadApiController::class, 'getDataLaboralCompetenciasCertificar']);
        Route::get('/datoslaborales/experiencialaboral/{idlaboral}', [PersonaDiscapacidadApiController::class, 'getDataExperienciaLaboral']);
        Route::delete('/datoslaborales/experiencialaboral/{idexperiencia}', [PersonaDiscapacidadApiController::class, 'deleteExperienciaLaboral']);
        Route::get('/personadiscapacidadbycedula/{cedula}/tipocedula/{tipocedula}', [PersonaDiscapacidadApiController::class, 'getPersonaByCedula']);
        Route::get('/certificacionbybasicosidcedula/{cedula}/idempresa/{idempresa}', [PersonaDiscapacidadApiController::class, 'getCertificacionByBasicosIdCedula']);
        Route::delete('/capacidades/{idcapacidad}', [PersonaDiscapacidadApiController::class, 'deleteCapacidad']);
        Route::get('/byemail/{email}', [PersonaDiscapacidadApiController::class, 'getPersonaByEmail']);
        Route::get('/capacidadesbyidpersona/{idpersona}', [PersonaDiscapacidadApiController::class, 'getCapacidadesByIdPersonal']);
        
        // Ruta pública para descargar documentos (sin autenticación)
        Route::get('/documentos/download/{documentoId}', [PersonaDiscapacidadApiController::class, 'downloadDocumento'])->withoutMiddleware(['auth:sanctum']);
    });
    //end routes PCD

    

    Route::get('/personadiscapacidad/datoslaborales/persona/{id}', [CertificarApiController::class, 'getDataLaboral']);





    //end routes certificar




    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('change-password', [AuthController::class, 'changePassword']);
    
    // Permissions
    Route::apiResource('permissions', 'PermissionsApiController');

    // Roles

    Route::apiResource('roles', 'RolesApiController');

    // Rutas de Certificaciones y Ofertas
    Route::get('certifications/search_person_certificate/{query}', 'CertificationsApiController@getCertificadosBySearch');
    Route::post('oferta/oferta_cita_pcd', 'OfertaApiController@updateOfertaCitaPcd');
    Route::post('oferta/rechazar_postulante', 'OfertaApiController@rechazarPostulante');
    Route::post('oferta/contratar_postulante', 'OfertaApiController@contratarPostulante');
    Route::get('oferta/get_data_curriculo/{id}', 'OfertaApiController@getDataCurriculo');
    Route::get('oferta/downloadCV/{id}', 'OfertaApiController@downloadCV');

    // Users
    Route::apiResource('users', 'UsersApiController');

    // Positions
    //Route::apiResource('positions', 'PositionsApiController');

    // Country
    //Route::apiResource('countries', 'CountryApiController');

    // State
    //Route::apiResource('states', 'StatesApiController');

    // Municipality
    //Route::apiResource('municipalities', 'MunicipalitiesApiController');

    // Parishes
   // Route::apiResource('parishes', 'ParishesApiController');

    // Inspeccion Unit
    Route::apiResource('inspeccion-units', 'InspeccionUnitApiController');

    // Employee
    Route::apiResource('employees', 'EmployeeApiController');

    // Inspection Requests
    Route::apiResource('inspection-requests', 'InspectionRequestsApiController');

    // Document Requirement
    

    // Busine
    //Route::get('busines/{busine_id}/get_busine_status', 'BusineApiController@getBusineStatus')->name('busines.getBusineStatus');
   

    // Document Bussine
    Route::post('document-bussines/media', 'DocumentBussinesApiController@storeMedia')->name('document-bussines.storeMedia');
    Route::post('document-bussines/store_documents', 'DocumentBussinesApiController@storeAllDocuments')->name('document-bussines.storeAllDocuments');
    Route::get('document-bussines/busine_id/get_document_busine', 'DocumentBussinesApiController@documentForBusine')->name('document-bussines.documentForBusine');

    Route::apiResource('document-bussines', 'DocumentBussinesApiController');
    // Acciones de estado: aprobar / rechazar DocumentBussine (sin usar update)
    Route::post('document-bussines/{id}/approve', 'DocumentBussinesApiController@approve');
    Route::post('document-bussines/{id}/reject', 'DocumentBussinesApiController@reject');
                                             

   // Route::get('generate-pdf', [PDFController::class, 'generatePDF']);

    
    Route::get('notifications/{id}/markNotification', 'NotificationsApiController@markNotification')->name('notifications.markNotification');
    Route::apiResource('notifications', 'NotificationsApiController');


    // Occupation Types
    Route::apiResource('occupation-types', 'OccupationTypesApiController');

    // Guide Inspection
    Route::apiResource('guide-inspections', 'GuideInspectionApiController');

    // Guidelabor Insertion
    Route::apiResource('guidelabor-insertions', 'GuidelaborInsertionApiController');

    // Guide Preferential Attention
    Route::apiResource('guide-preferential-attentions', 'GuidePreferentialAttentionApiController');

    // Guide Worker Registration
    Route::apiResource('guide-worker-registrations', 'GuideWorkerRegistrationApiController');

    // Guide Accessibility Req
    Route::apiResource('guide-accessibility-reqs', 'GuideAccessibilityReqApiController');

    // Certificate Abi
    Route::apiResource('certificate-abis', 'CertificateAbiApiController');

    // Expedient
    Route::apiResource('expedients', 'ExpedientApiController');

    // Act Of Compliance
    Route::apiResource('act-of-compliances', 'ActOfComplianceApiController');

    // Ordering Ballot
    Route::apiResource('ordering-ballots', 'OrderingBallotApiController');

    Route::get('/sexo/sexos/estadisticas', 'EstadisticasApiController@getPersonasDiscapacitadasbySex');
    Route::get('/estadisticas/personasregistradas', 'EstadisticasApiController@getPersonRegister');
    Route::get('/estadisticas/personascertificadas/porestado', 'EstadisticasApiController@getPersonCertificateByState');
    Route::get('/estadisticas/personasregistradas/porestado', 'EstadisticasApiController@getPersonByState');
    Route::get('/estadisticas/personasregistradas/josegregorio', 'EstadisticasApiController@getBonus');
    Route::get('/estadisticas/personasregistradas/rangoedad', 'EstadisticasApiController@getRangeAge');
    Route::get('/estadisticas/personasregistradas/discapacidad/especifica', 'EstadisticasApiController@getSpecificDisability');
    Route::get('/estadisticas/personasregistradas/discapacidad/general', 'EstadisticasApiController@getGeneralDisability');


    //MTODOS PARA MODULOS O APLICACIONES
    // Register a new module
    Route::post('/admodulos/register', 'ModuloController@store')->name('admodulos.store');

    // Search modules
    Route::get('/admodulos/search', 'ModuloController@search')->name('admodulos.search');

    // Get module by ID
    Route::get('/admodulos/{id}', 'ModuloController@edit')->name('admodulos.edit');

    // Get parent modules
    Route::get('/admodulos/padre', 'ModuloController@getModuloPadre')->name('admodulos.parent');

    // Get all modules
    Route::get('/admodulos', 'ModuloController@index')->name('admodulos.index'); 

    // Update a module
    Route::put('/admodulos/{id}', 'ModuloController@update')->name('admodulos.update');

    // Delete a module by role and ID
    Route::delete('/admodulos/role/{id}/{role}', 'ModuloController@destroyByRole')->name('admodulos.destroyByRole'); 

    // Delete a module by ID
    Route::delete('/admodulos/delete/{id}', 'ModuloController@destroy')->name('admodulos.destroy'); 

    //ROLES CERTIFICACIONES

    /* Route::post('roles', [RolesApiController::class, 'store']);
    Route::get('roles', [RolesApiController::class, 'index']);
    Route::get('roles/{id}', [RolesApiController::class, 'show']);
    Route::put('roles/{id}', [RolesApiController::class, 'update']);
    Route::delete('roles/{id}', [RolesApiController::class, 'destroy']); */
    Route::get('role/search', [RolesApiController::class, 'searchRegistro']);

    // Rutas para módulos (admodulos)
    /* Route::post('admodulos', [RolesApiController::class, 'storeModulo']);
    Route::get('admodulos', [RolesApiController::class, 'indexModulos']);
    //Route::get('admodulos/{id}', [RolesApiController::class, 'showModulo']);
    Route::put('admodulos/{id}', [RolesApiController::class, 'updateModulo']);
    Route::delete('admodulos/{id}', [RolesApiController::class, 'deleteModulo']);
    Route::get('admodulos/search', [RolesApiController::class, 'searchModulos']); */

    Route::get('/personadiscapacidad/autocomplete/{search}', 'PersonaDiscapacidadApiController@getPersonasForAutocomplete');
    
    // Rutas del módulo de certificación
    Route::prefix('certificar')->group(function () {
        // Autocompletado de personas con discapacidad
        //Route::get('/personadiscapacidad/autocomplete/{search}', 'CertificarApiController@getPersonasForAutocomplete');
        
        // Rutas de certificación
        Route::post('/reenviar', 'CertificarApiController@postDataReenviar');
        Route::put('/update', 'CertificarApiController@putDataCerticar');
        Route::post('/register', 'CertificarApiController@postDataCerticar');
        
        // Rutas de capacidades limitadas
        Route::get('/capacidadeslimitbyidpersona/{id}', 'CertificarApiController@getDiscapacidadesLimitByIdPersona');
        
        
        // Rutas de certificados
        Route::get('/personas/certificados/{id}', 'CertificarApiController@getCertificadoByIdPersona');
        Route::get('/personas/byidcertificado/{id}', 'CertificarApiController@getCertificadoByIdCertificado');
        Route::get('/personas/certificados/sinautenticar/byidcertificado', 'CertificarApiController@getCertificadoByIdCertificadoSinAuthenticar');
        Route::get('/personas/certificados/byqr/{codigoqr}', 'CertificarApiController@getCertificadoByQrCode')->withoutMiddleware(['auth:sanctum']);
        Route::get('/personas/listados', 'CertificarApiController@getCerfificados');
        Route::get('/personas/search/{search}', 'CertificarApiController@getCerfificadosBySearh');
        Route::get('/technicalhelps', 'OngApiController@gettechnicalhelps');

        Route::post('/upload/image/{id}', 'CertificarApiController@uploadImage');
        //Route::post('/register', 'CertificarApiController@uploadFile');



            //routes certificar
        /*     
            Route::get('/personadiscapacidad/autocomplete/{search}', 'CertificarApiController@getPersonasForAutocomplete');          
            */
    });

    Route::get('/admodulos/byid/{id}', [AdModuleApiController::class, 'getModuloById']);

    
        // Pagos y pagos pendientes
   
        Route::get('payments/pending/{busine_id}', 'PaymentApiController@pendingPayments');
        Route::get('payments/all/{busine_id}', 'PaymentApiController@allPayments');
        Route::post('payments/pay/{id}', 'PaymentApiController@pay');
        Route::post('payments', 'PaymentApiController@store');
        Route::get('payments/{id}', 'PaymentApiController@show');
        Route::delete('payments/{id}', 'PaymentApiController@destroy');
   
        Route::get('payments/busine/{busine_id}', 'PaymentApiController@getPaymentsByBusineId');
        Route::get('payments/busine/{busine_id}/pending', 'PaymentApiController@getPendingPaymentsByBusineId');
        Route::get('payments/busine/{busine_id}/paid', 'PaymentApiController@getPaidPaymentsByBusineId');

           // Ruta para obtener los documentos requeridos de una empresa
    Route::get('documentos-requeridos/{busine_id}', 'DocumentBussinesApiController@getDocuments');
    Route::get('required-documents/{busine_id?}', 'DocumentBussinesApiController@getRequiredDocuments');
    Route::get('required-documents-busines/{busine_id?}', 'DocumentBussinesApiController@getRequiredDocumentsBusines');
    // Ruta para eliminar un documento requerido (DocumentBussine)
    Route::delete('required-documents/{id}', [\App\Http\Controllers\Api\V1\Admin\DocumentBussinesApiController::class, 'destroy']);

        require base_path('routes/api_vue.php');
        require base_path('routes/api_angular.php');
});



