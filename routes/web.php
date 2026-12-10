<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/prenota', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/prenota', [BookingController::class, 'store'])
    ->middleware('auth')
    ->name('bookings.store');
require __DIR__ . '/admin.php';
