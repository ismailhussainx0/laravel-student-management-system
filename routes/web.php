<?php

use Illuminate\Support\Facades\Route;

// Controller import 
use App\Http\Controllers\AuthController;

// Student Controller import
use App\Http\Controllers\StudentController;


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

// Get Add Student Form
Route::get('/add-students', [StudentController::class, 'addStudentForm'])->middleware('auth');

// Insert Student Data
Route::post('/students', [StudentController::class, 'store'])->middleware('auth');

// Get Student List
Route::get('/students/list', [StudentController::class, 'studentList'])->middleware('auth');

// Edit Student
Route::get('/students/{studentId}/edit', [StudentController::class, 'edit'])->middleware('auth');

// Update Student
Route::put('/students/{studentId}/update', [StudentController::class, 'update'])->middleware('auth');

// Delete Student
Route::delete('/students/{studentId}/delete', [StudentController::class, 'delete'])->middleware('auth');
