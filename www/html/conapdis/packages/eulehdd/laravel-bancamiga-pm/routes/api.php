<?php

use Illuminate\Support\Facades\Route;
use Eulehdd\Bancamiga\Http\Controllers\WebhookController;

Route::post('/bancamiga/payment-webhook', [WebhookController::class, 'handle']);
