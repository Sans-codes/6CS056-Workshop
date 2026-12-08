<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // The login route must be named 'login': the auth middleware redirects there
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // These two must come BEFORE the resource routes, otherwise "search" and "data"
    // are read as /courses/{course} and /students/{student}
    Route::get('courses/search', [CourseController::class, 'search'])->name('courses.search');
    Route::get('students/data', [StudentController::class, 'data'])->name('students.data');

    Route::resource('students', StudentController::class);
    Route::resource('courses', CourseController::class);
});