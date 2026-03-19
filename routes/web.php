<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Customer Routes
    Route::resource('customers', App\Http\Controllers\Admin\CustomerController::class);

    // Engineer Routes
    Route::resource('engineers', App\Http\Controllers\Admin\EngineerController::class);

    // Ticket Routes
    Route::resource('tickets', App\Http\Controllers\Admin\TicketController::class)->only(['index', 'create', 'store', 'show']);
});

// Engineer Routes
Route::prefix('engineer')->name('engineer.')->middleware(['auth', 'role:engineer'])->group(function () {
    // Ticket Routes
    Route::get('tickets', [App\Http\Controllers\Engineer\TicketController::class, 'index'])->name('tickets.index');
    Route::get('tickets/{ticket}', [App\Http\Controllers\Engineer\TicketController::class, 'show'])->name('tickets.show');
    Route::post('tickets/{ticket}/accept', [App\Http\Controllers\Engineer\TicketController::class, 'accept'])->name('tickets.accept');
    Route::post('tickets/{ticket}/reject', [App\Http\Controllers\Engineer\TicketController::class, 'reject'])->name('tickets.reject');
    Route::post('tickets/{ticket}/complete', [App\Http\Controllers\Engineer\TicketController::class, 'complete'])->name('tickets.complete');
});
