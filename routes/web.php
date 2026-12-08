<?php

use Illuminate\Support\Facades\Route;

// Controller import 
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Register form 
Route::get('/register', [AuthController::class, 'showRegisterForm']);

// Register data
Route::post('/register', [AuthController::class, 'store']);

// login form
Route::get('/login', [AuthController::class, 'showLoginForm']);

// Login
Route::post('/login', [AuthController::class, 'login']);

// dashboard
Route::get('/dashboard', [AuthController::class, 'getDashboard']);