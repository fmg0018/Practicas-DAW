<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('register');
});

Route::post('/register-user', [UserController::class, 'registerUser']);