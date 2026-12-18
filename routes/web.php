<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('home');
});

Route::get('register', [AuthController::class, 'showRegister']);
Route::post('register',[AuthController::class, 'showRegister']);
