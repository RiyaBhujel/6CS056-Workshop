
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Welcome page
Route::get('/', function () {
    return view('auth.login');
});

// Guest routes
Route::middleware('guest')->group(function () {

    // Login routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // Registration routes
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

});

// Logout route
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {


// Student data route for Fetch API search and pagination.
Route::get('/students/data', [StudentController::class, 'data'])
    ->name('students.data');

// Student resource routes.
Route::resource('students', StudentController::class);
    // Course search route
    Route::get(
        '/courses/search',
        [CourseController::class, 'search']
    )->name('courses.search');

    // Course resource route
    Route::resource('courses', CourseController::class);

});