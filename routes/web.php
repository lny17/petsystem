<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\ReportController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Welcome / Landing page
Route::get('/', function (Request $request) {
    if ($request->user() !== null) {
        return redirect()->route('home');
    }

    return view('welcome');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.store');
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard
Route::get('/home', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('home');

// Authenticated routes
Route::middleware('auth')->group(function () {

    // Pets
    Route::resource('pets', PetController::class);

    // Appointments
    Route::resource('appointments', AppointmentController::class);

    Route::post('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])
        ->middleware('permission:update_appointment_status')
        ->name('appointments.update-status');

    Route::get('/appointments/{appointment}/pdf', [AppointmentController::class, 'generatePDF'])
        ->name('appointments.generate-pdf');

    Route::get('/appointments-statistics', [AppointmentController::class, 'complexQuery'])
        ->name('appointments.statistics');

    // Admin-only routes
    Route::prefix('admin')->middleware(['admin', 'permission:view_reports'])->group(function () {

        Route::resource('reports', ReportController::class)->only(['index', 'create', 'show']);

        Route::post('reports/generate', [ReportController::class, 'generate'])
            ->middleware('permission:generate_reports')
            ->name('reports.generate');

        Route::get('reports/{report}/download', [ReportController::class, 'download'])
            ->name('reports.download');

        Route::get('reports/{report}/view', [ReportController::class, 'viewPDF'])
            ->name('reports.view');
    });
});
