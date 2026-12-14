<?php

use Illuminate\Support\Facades\Route;

Route::get('required-documents/{busine_id?}', 'DocumentBussinesApiController@getRequiredDocuments');