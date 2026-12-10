<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\OperatorController;
use App\Http\Controllers\Admin\WorkingHourController;
use App\Http\Controllers\Admin\TimeOffController;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('services', ServiceController::class)->except('show');
        Route::resource('operators', OperatorController::class)->except('show');
        Route::resource('operators.working-hours', WorkingHourController::class)
            ->only(['index', 'store', 'destroy'])
            ->shallow();
        Route::resource('operators.time-offs', TimeOffController::class)
            ->only(['index', 'store', 'destroy'])
            ->shallow();
    });
