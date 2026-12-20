<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Public home page
Route::get('/', function () {
    return view('welcome');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Course Search (must be before the resource route)
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course CRUD
    Route::resource('courses', CourseController::class);

    // Student CRUD
    Route::resource('students', StudentController::class);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});
