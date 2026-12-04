<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SlotController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BookingController;


Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/booking', [BookingController::class, 'create'])->name('booking.form');
Route::get('/slot', [SlotController::class, 'index'])->name('slot');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.simpan');
Route::get('/booking/sukses/{kode}', [BookingController::class, 'sukses'])->name('booking.sukses');
