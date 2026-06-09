<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PlayerRegistrationController;
use App\Http\Controllers\TeamRegistrationController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\MathCaptchaController;
use App\Http\Controllers\PlayerStatusRequestController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('captcha/generate', [MathCaptchaController::class, 'generate'])->name('captcha.generate');

Route::get('/', function () {
    return view('welcome');
});

// Public Registration
Route::get('join', [PlayerRegistrationController::class, 'create'])->name('player_registrations.create');
Route::post('player-registrations', [PlayerRegistrationController::class, 'store'])->name('player_registrations.store');
Route::get('sparing/register', [TeamRegistrationController::class, 'create'])->name('registrations.create');
Route::post('sparing/register', [TeamRegistrationController::class, 'store'])->name('registrations.store');

Route::middleware(['auth'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Players (Resource)
    Route::get('players/{player}/stats', [PlayerController::class, 'stats'])->name('players.stats');
    Route::post('players/{player}/status', [PlayerController::class, 'updateStatus'])->name('players.status');
    Route::resource('players', PlayerController::class);

    // Schedule & Attendance
    Route::get('schedules', [ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('schedules/{schedule}', [ScheduleController::class, 'show'])->name('schedules.show');
    Route::get('schedules/{schedule}/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('schedules/{schedule}/attendance', [AttendanceController::class, 'store'])->name('attendance.store');

    // Payments
    Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
    Route::post('payments/{payment}/callback', [PaymentController::class, 'callback'])->name('payments.callback');

        // Player Status Requests
        Route::post('status-requests', [PlayerStatusRequestController::class, 'store'])->name('status_requests.store');

        // Admin Only
        Route::middleware(['admin'])->group(function () {
            Route::get('status-requests', [PlayerStatusRequestController::class, 'index'])->name('status_requests.index');
            Route::post('status-requests/{statusRequest}/status', [PlayerStatusRequestController::class, 'updateStatus'])->name('status_requests.status');
        // Schedule Admin
        Route::resource('schedules', ScheduleController::class)->except(['index', 'show']);
        Route::post('schedules/{schedule}/complete', [ScheduleController::class, 'complete'])->name('schedules.complete');
        Route::post('schedules/{schedule}/notes', [ScheduleController::class, 'storeNote'])->name('schedules.notes.store');

        // Player Registrations
        Route::get('player-registrations', [PlayerRegistrationController::class, 'index'])->name('player_registrations.index');
        Route::post('player-registrations/{registration}/status', [PlayerRegistrationController::class, 'updateStatus'])->name('player_registrations.status');

        // Team Registrations (Sparing)
        Route::get('registrations', [TeamRegistrationController::class, 'index'])->name('registrations.index');
        Route::post('registrations/{registration}/status', [TeamRegistrationController::class, 'updateStatus'])->name('registrations.status');

        // Expenses
        Route::resource('expenses', ExpenseController::class);

        // Reports
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export/payments', [ReportController::class, 'exportPayments'])->name('reports.export.payments');
        Route::get('reports/export/attendance', [ReportController::class, 'exportAttendance'])->name('reports.export.attendance');
    });
});

// Auth
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

require __DIR__.'/auth.php';