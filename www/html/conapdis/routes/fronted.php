<?php
Route::group(['as' => 'frontend.', 'namespace' => 'Frontend', 'middleware' => ['auth']], function () {
    Route::get('/home', 'HomeController@index')->name('home');

    // Permissions
    Route::delete('permissions/destroy', 'PermissionsController@massDestroy')->name('permissions.massDestroy');
    Route::resource('permissions', 'PermissionsController');

    // Roles
    Route::delete('roles/destroy', 'RolesController@massDestroy')->name('roles.massDestroy');
    Route::resource('roles', 'RolesController');

    // Users
    Route::delete('users/destroy', 'UsersController@massDestroy')->name('users.massDestroy');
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
    Route::resource('municipalities', 'MunicipalityController');

    // Parishes
    Route::delete('parishes/destroy', 'ParishesController@massDestroy')->name('parishes.massDestroy');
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
    Route::resource('inspection-requests', 'InspectionRequestsController');

    // Document Requirement
    Route::delete('document-requirements/destroy', 'DocumentRequirementController@massDestroy')->name('document-requirements.massDestroy');
    Route::resource('document-requirements', 'DocumentRequirementController');

    // Busine
    Route::delete('busines/destroy', 'BusineController@massDestroy')->name('busines.massDestroy');
    Route::resource('busines', 'BusineController');

    // Document Bussine
    Route::delete('document-bussines/destroy', 'DocumentBussineController@massDestroy')->name('document-bussines.massDestroy');
    Route::resource('document-bussines', 'DocumentBussineController');

    // User Alerts
    Route::delete('user-alerts/destroy', 'UserAlertsController@massDestroy')->name('user-alerts.massDestroy');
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

    Route::get('frontend/profile', 'ProfileController@index')->name('profile.index');
    Route::post('frontend/profile', 'ProfileController@update')->name('profile.update');
    Route::post('frontend/profile/destroy', 'ProfileController@destroy')->name('profile.destroy');
    Route::post('frontend/profile/password', 'ProfileController@password')->name('profile.password');
});