<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;

Route::get('/', [TicketController::class, 'index'])->name('tickets');

Route::post('/tickets', function () {})->name('tickets.store');