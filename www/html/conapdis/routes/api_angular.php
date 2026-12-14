<?php
use Illuminate\Support\Facades\Route;

    // Ruta para obtener los documentos requeridos de una empresa
    Route::get('documentos-requeridos/{busine_id}', 'DocumentBussinesApiController@getDocuments');
    //rutas para obtener los registros de las secciones nuevas por empresa
    Route::get('/get-workshops-technical-help/{busine_id}', 'BusineApiController@getWorkshopsTechnicalHelp');
    Route::get('/get-ortesis-protesis/{busine_id}', 'BusineApiController@getOrtesisProtesis');
    Route::get('/get-ortesis-laboratories/{busine_id}', 'BusineApiController@getOrtesisLaboratories');
    Route::get('/get-lsv-interpreter/{busine_id}', 'BusineApiController@getLsvInterpreter');
    Route::get('/get-children-with-disabilities/{busine_id}', 'BusineApiController@getChildrenWithDisabilities');
