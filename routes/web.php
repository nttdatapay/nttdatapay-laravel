<?php

use App\Http\Controllers\PayController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pay', [PayController::class, 'index']);
Route::post('/response', [PayController::class, 'response']);
