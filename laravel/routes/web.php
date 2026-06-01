<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CryptoController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/crypto/check', [CryptoController::class, 'check']);
