<?php

use App\Http\Controllers\Applicant\DashboardController;
use App\Http\Controllers\Applicant\JobApplicationController;
use App\Http\Controllers\Applicant\ProfileController;
use App\Http\Controllers\Applicant\SavedJobController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Employer\CompanyProfileController;
use App\Http\Controllers\Employer\DashboardController as EmployerDashboardController;
use App\Http\Controllers\Employer\JobController as EmployerJobController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\JobController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Jobs
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job:slug}', [JobController::class, 'show'])->name('jobs.show');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Applicant Routes
Route::middleware(['auth', 'role:applicant'])
    ->prefix('applicant')
    ->name('applicant.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'show'])
            ->name('profile.show');

        Route::get('/profile/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::post('/jobs/{job:slug}/apply', [JobApplicationController::class, 'store'])
            ->name('jobs.apply');

        Route::get('/applications', [JobApplicationController::class, 'index'])
            ->name('applications.index');

        Route::get('/saved-jobs', [SavedJobController::class, 'index'])
            ->name('saved-jobs.index');

        Route::post('/jobs/{job:slug}/save', [SavedJobController::class, 'store'])
            ->name('jobs.save');

        Route::delete('/saved-jobs/{savedJob}', [SavedJobController::class, 'destroy'])
            ->name('saved-jobs.destroy');
    });

// Employer Routes
Route::middleware(['auth', 'role:employer'])
    ->prefix('employer')
    ->name('employer.')
    ->group(function () {
        Route::get('/dashboard', [EmployerDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/jobs', [EmployerJobController::class, 'index'])
            ->name('jobs.index');

        Route::get('/jobs/create', [EmployerJobController::class, 'create'])
            ->name('jobs.create');

        Route::post('/jobs', [EmployerJobController::class, 'store'])
            ->name('jobs.store');

        Route::get('/company-profile', [CompanyProfileController::class, 'show'])
            ->name('company-profile.show');

        Route::get('/company-profile/edit', [CompanyProfileController::class, 'edit'])
            ->name('company-profile.edit');

        Route::put('/company-profile', [CompanyProfileController::class, 'update'])
            ->name('company-profile.update');
    });

// Admin Routes
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/dashboard', 'admin.dashboard')
            ->name('dashboard');
    });
