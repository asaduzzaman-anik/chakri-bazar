<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FeaturedJobController;
use App\Http\Controllers\Admin\JobModerationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Applicant\DashboardController;
use App\Http\Controllers\Applicant\JobApplicationController;
use App\Http\Controllers\Applicant\ProfileController;
use App\Http\Controllers\Applicant\SavedJobController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Employer\CompanyProfileController;
use App\Http\Controllers\Employer\DashboardController as EmployerDashboardController;
use App\Http\Controllers\Employer\JobController as EmployerJobController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\JobController;
use App\Http\Controllers\NotificationController;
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
        ->middleware('throttle:login')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:register')
        ->name('register.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->middleware('throttle:password-reset')
        ->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->middleware('throttle:password-reset')
        ->name('password.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account/password', [PasswordController::class, 'edit'])
        ->name('password.edit');

    Route::put('/account/password', [PasswordController::class, 'update'])
        ->name('password.update');

    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
        ->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
});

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
            ->middleware('verified')
            ->name('jobs.apply');

        Route::get('/applications', [JobApplicationController::class, 'index'])
            ->name('applications.index');

        Route::get('/saved-jobs', [SavedJobController::class, 'index'])
            ->name('saved-jobs.index');

        Route::post('/jobs/{job:slug}/save', [SavedJobController::class, 'store'])
            ->name('jobs.save');

        Route::delete('/jobs/{job:slug}/save', [SavedJobController::class, 'destroyByJob'])
            ->name('jobs.unsave');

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
            ->middleware('verified')
            ->name('jobs.create');

        Route::post('/jobs', [EmployerJobController::class, 'store'])
            ->middleware('verified')
            ->name('jobs.store');
        Route::get('/jobs/{job}/edit', [EmployerJobController::class, 'edit'])
            ->name('jobs.edit');

        Route::put('/jobs/{job}', [EmployerJobController::class, 'update'])
            ->name('jobs.update');

        Route::delete('/jobs/{job}', [EmployerJobController::class, 'destroy'])
            ->name('jobs.destroy');

        Route::patch('/jobs/{job}/close', [EmployerJobController::class, 'close'])
            ->name('jobs.close');

        Route::patch('/jobs/{job}/reopen', [EmployerJobController::class, 'reopen'])
            ->name('jobs.reopen');

        Route::patch('/jobs/{job}/feature', [EmployerJobController::class, 'toggleFeature'])
            ->name('jobs.feature');

        Route::get('/company-profile', [CompanyProfileController::class, 'show'])
            ->name('company-profile.show');

        Route::get('/company-profile/edit', [CompanyProfileController::class, 'edit'])
            ->name('company-profile.edit');

        Route::put('/company-profile', [CompanyProfileController::class, 'update'])
            ->name('company-profile.update');

        Route::get('/applicants', [EmployerJobController::class, 'applicants'])
            ->name('applicants.index');
        Route::patch(
            '/applications/{application}/status',
            [EmployerJobController::class, 'updateApplicationStatus']
        )->name('applications.status');
    });

// Admin Routes
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])
            ->name('users.role');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/jobs/moderation', [JobModerationController::class, 'index'])
            ->name('jobs.moderation.index');

        Route::patch('/jobs/{job}/approve', [JobModerationController::class, 'approve'])
            ->name('jobs.approve');

        Route::patch('/jobs/{job}/reject', [JobModerationController::class, 'reject'])
            ->name('jobs.reject');

        Route::get('/jobs/featured', [FeaturedJobController::class, 'index'])
            ->name('jobs.featured.index');

        Route::patch('/jobs/{job}/feature', [FeaturedJobController::class, 'toggle'])
            ->name('jobs.feature');

        Route::resource('categories', CategoryController::class)->except(['show', 'create', 'edit']);
    });
