<?php

use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EngineerController;
use App\Http\Controllers\Admin\WorkOrderController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Engineer\WorkOrderController as EngineerWorkOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('customers', CustomerController::class);
    Route::resource('engineers', EngineerController::class);
    Route::resource('work-orders', WorkOrderController::class)->only(['index', 'create', 'store', 'show']);
});

Route::middleware(['engineer'])->prefix('engineer')->name('engineer.')->group(function () {
    Route::get('/work-orders', [EngineerWorkOrderController::class, 'index'])->name('work-orders.index');
    Route::get('/work-orders/{id}', [EngineerWorkOrderController::class, 'show'])->name('work-orders.show');
    Route::post('/work-orders/{id}/accept', [EngineerWorkOrderController::class, 'accept'])->name('work-orders.accept');
    Route::post('/work-orders/{id}/reject', [EngineerWorkOrderController::class, 'reject'])->name('work-orders.reject');
    Route::post('/work-orders/{id}/complete', [EngineerWorkOrderController::class, 'complete'])->name('work-orders.complete');
});
