<?php

use App\Http\Controllers\Frontend\AuthPageController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\JobController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Jobs
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job:slug}', [JobController::class, 'show'])->name('jobs.show');

// Authentication
Route::get('/login', [AuthPageController::class, 'index'])->name('login');
Route::get('/register', [AuthPageController::class, 'index'])->name('register');
