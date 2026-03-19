<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\EngineerAuthController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EngineerController;
use App\Http\Controllers\Admin\WorkOrderController as AdminWorkOrderController;
use App\Http\Controllers\Engineer\DashboardController as EngineerDashboardController;
use App\Http\Controllers\Engineer\WorkOrderController as EngineerWorkOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('customers', CustomerController::class);
        Route::resource('engineers', EngineerController::class);

        Route::prefix('work-orders')->name('work-orders.')->group(function () {
            Route::get('/', [AdminWorkOrderController::class, 'index'])->name('index');
            Route::get('/create', [AdminWorkOrderController::class, 'create'])->name('create');
            Route::post('/', [AdminWorkOrderController::class, 'store'])->name('store');
            Route::get('/available-engineers', [AdminWorkOrderController::class, 'getAvailableEngineers'])->name('available-engineers');
            Route::get('/{id}', [AdminWorkOrderController::class, 'show'])->name('show');
            Route::delete('/{id}', [AdminWorkOrderController::class, 'destroy'])->name('destroy');
        });
    });
});

Route::prefix('engineer')->name('engineer.')->group(function () {
    Route::get('/login', [EngineerAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [EngineerAuthController::class, 'login']);
    Route::post('/logout', [EngineerAuthController::class, 'logout'])->name('logout');

    Route::middleware(['engineer.auth'])->group(function () {
        Route::get('/dashboard', [EngineerDashboardController::class, 'index'])->name('dashboard');

        Route::prefix('work-orders')->name('work-orders.')->group(function () {
            Route::get('/', [EngineerWorkOrderController::class, 'index'])->name('index');
            Route::get('/{id}', [EngineerWorkOrderController::class, 'show'])->name('show');
            Route::post('/{id}/accept', [EngineerWorkOrderController::class, 'accept'])->name('accept');
            Route::post('/{id}/reject', [EngineerWorkOrderController::class, 'reject'])->name('reject');
            Route::post('/{id}/complete', [EngineerWorkOrderController::class, 'complete'])->name('complete');
        });
    });
});
