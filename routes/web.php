<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KolaborasiController;
use App\Http\Controllers\JenisSampahController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PendataanSampahController;
use App\Http\Controllers\PemilahanSampahController;
use App\Http\Controllers\UlasanMasyarakatController;
use App\Http\Controllers\UlasanKolaborasiController;



Route::get('landing', [LandingController::class, 'index'])->name('landing');

Route::post('ulasan-kolaborasi', [UlasanKolaborasiController::class, 'store'])->name('ulasanKolaborasi.store');

Route::prefix('kolaborasi')->name('kolaborasi.')->group(function () {
    Route::get('/', [KolaborasiController::class, 'index'])->name('index');
    Route::post('/store', [KolaborasiController::class, 'store'])->name('store');
    Route::delete('/{id}', [KolaborasiController::class, 'destroy'])->name('destroy');
    Route::get('/create', [KolaborasiController::class, 'create'])->name('create');
    Route::put('/{id}', [KolaborasiController::class, 'update'])->name('update');
});

Route::post('/ulasan', [UlasanMasyarakatController::class, 'store'])->name('ulasan.store');

Route::get('/', function () {
    return redirect()->route('landing');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::prefix('pendataan-sampah')->name('pendataan-sampah.')->group(function () {
        Route::get('/', [PendataanSampahController::class, 'index'])->name('index'); 
        Route::post('/', [PendataanSampahController::class, 'store'])->name('store');
        Route::get('/{id}', [PendataanSampahController::class, 'show'])->name('show');
        Route::put('/{id}', [PendataanSampahController::class, 'update'])->name('update');
        Route::delete('/{id}', [PendataanSampahController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('pemilahan-sampah')->name('pemilahan-sampah.')->group(function () {
        Route::get('/', [PemilahanSampahController::class, 'index'])->name('index'); 
        Route::post('/', [PemilahanSampahController::class, 'store'])->name('store');
        Route::get('/{id}', [PemilahanSampahController::class, 'show'])->name('show');
        Route::put('/{id}', [PemilahanSampahController::class, 'update'])->name('update');
        Route::delete('/{id}', [PemilahanSampahController::class, 'destroy'])->name('destroy');
    });

    Route::resource('jenis_sampah', JenisSampahController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
