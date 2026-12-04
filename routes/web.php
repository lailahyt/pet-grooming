<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SlotController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CekBookingController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\LoginController;


Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/booking', [BookingController::class, 'create'])->name('booking.form');
Route::get('/slot', [SlotController::class, 'index'])->name('slot');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.simpan');
Route::get('/booking/sukses/{kode}', [BookingController::class, 'sukses'])->name('booking.sukses');
Route::get('/cek-booking', [CekBookingController::class, 'form'])->name('cek.form');
Route::post('/cek-booking', [CekBookingController::class, 'cek'])
    ->middleware('throttle:10,1')->name('cek.proses');
Route::post('/booking/{kode}/batal', [CekBookingController::class, 'batal'])
    ->middleware('throttle:10,1')->name('booking.batal');


// Login admin (rute bernama "login" dipakai Laravel untuk mengarahkan tamu)
Route::get('/admin/login', [LoginController::class, 'form'])->name('login');
Route::post('/admin/login', [LoginController::class, 'proses'])
    ->middleware('throttle:5,1')->name('login.proses');
Route::post('/admin/logout', [LoginController::class, 'keluar'])
    ->middleware('auth')->name('logout');

// Semua halaman admin hanya untuk yang sudah login
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.booking.index'));

    Route::get('/booking', [AdminBookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/{booking}', [AdminBookingController::class, 'show'])->name('booking.show');
    Route::post('/booking/{booking}/selesai', [AdminBookingController::class, 'selesai'])->name('booking.selesai');
    Route::post('/booking/{booking}/batal', [AdminBookingController::class, 'batal'])->name('booking.batal');

    // Sementara, diganti di Langkah 7
    Route::get('/layanan', fn() => view('admin.segera', ['judul' => 'Layanan']))->name('layanan.index');
    Route::get('/slot-tutup', fn() => view('admin.segera', ['judul' => 'Tutup Slot']))->name('slot.index');
    Route::get('/pengaturan', fn() => view('admin.segera', ['judul' => 'Pengaturan']))->name('pengaturan.edit');
});
