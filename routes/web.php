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
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

// Login
Route::post('/login', [AuthController::class, 'login']);

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// dashboard
Route::get('/dashboard', [AuthController::class, 'getDashboard'])->middleware('auth');
