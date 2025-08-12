<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController; 
use App\Http\Controllers\ITDashboardController; 
use App\Http\Controllers\Auth\ITRegisterController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TicketController::class, 'create'])->name('tickets.create');
Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');

// Login page — must be public
Route::get('/login', function () {
    return view('auth.login');
})->name('login')->middleware('guest');


Route::get('/tickets/create', function () {
    return view('tickets.create');
})->middleware('auth')->name('tickets.create');


Route::middleware(['auth'])->group(function () {
    Route::get('/itdashboard', [ITDashboardController::class, 'index'])->name('itdashboard');
    Route::get('/tickets/pending', [ITDashboardController::class, 'pending'])->name('tickets.pending');
    Route::post('/tickets/assign/{id}', [ITDashboardController::class, 'assign'])->name('tickets.assign');
});

    Route::get('/register/it', [ITRegisterController::class, 'showRegisterForm'])->name('it.register');
    Route::post('/register/it', [ITRegisterController::class, 'register']);
    
require __DIR__.'/auth.php';
