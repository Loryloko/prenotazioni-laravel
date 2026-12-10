<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookingController;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/prenota', [BookingController::class, 'create'])->name('bookings.create');
Route::post('/prenota', [BookingController::class, 'store'])
    ->middleware('auth')
    ->name('bookings.store');
Route::get('/le-mie-prenotazioni', [BookingController::class, 'index'])
    ->middleware('auth')
    ->name('bookings.index');
Route::patch('/prenotazioni/{booking}/annulla', [BookingController::class, 'cancel'])
    ->middleware('auth')
    ->name('bookings.cancel');
require __DIR__ . '/admin.php';
