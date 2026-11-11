<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\VillaPublicController;

Route::post('/midtrans/notification', [VillaPublicController::class, 'handleWebhook']);