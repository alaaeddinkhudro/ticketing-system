<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;

// Public routes
Route::get('/', [TicketController::class, 'index'])->name('tickets.index');
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');

// Admin authentication routes
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('login.submit');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('logout');

// Admin protected routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/tickets/{department}/{id}', [DashboardController::class, 'showTicket'])->name('tickets.show');
    Route::post('/tickets/{department}/{id}/add-note', [DashboardController::class, 'addNote'])->name('tickets.add-note');
});

