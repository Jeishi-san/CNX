<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\ITDashboardController;
use Illuminate\Support\Facades\Route;

// Agent-facing public ticket creation
Route::get('/', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');


Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [ITDashboardController::class, 'index'])->name('dashboard');
    Route::get('/tickets/pending', [ITDashboardController::class, 'pending'])->name('tickets.pending');
    Route::post('/tickets/assign/{id}', [ITDashboardController::class, 'assign'])->name('tickets.assign');
});

require __DIR__.'/auth.php';
