<?php

use App\Http\Controllers\PaymentController;

Route::post('/midtrans/notification', [PaymentController::class, 'notification']);
