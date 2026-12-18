<?php

use App\Modules\Web\Http\Controllers\Admin\AuthController;
use App\Modules\Web\Http\Controllers\Admin\DashboardController;
use App\Modules\Web\Http\Controllers\HomeController;
use App\Modules\Web\Http\Controllers\LookupAppointmentController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/consultar-turno', LookupAppointmentController::class)->name('appointments.lookup');

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'appointments'])->name('dashboard');
        Route::get('/servicios', [DashboardController::class, 'services'])->name('services');
        Route::get('/especialistas', [DashboardController::class, 'specialists'])->name('specialists');
        Route::get('/horarios', [DashboardController::class, 'schedules'])->name('schedules');
    });
});
