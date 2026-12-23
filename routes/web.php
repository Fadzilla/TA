<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\TelurController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PanenTelurController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PembayaranPiutangController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PersediaanController;

/*
|--------------------------------------------------------------------------
| Halaman untuk yang BELUM login
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')          // maksimal 5x percobaan per menit
        ->name('login.proses');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.proses');
});

/*
|--------------------------------------------------------------------------
| Halaman untuk yang SUDAH login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/persediaan', [PersediaanController::class, 'index'])->name('persediaan.index');
    Route::get('/persediaan/stok', [PersediaanController::class, 'stok'])->name('persediaan.stok');

    // Master Data
    Route::resource('akun', AkunController::class)->only(['index', 'create', 'store']);
    Route::resource('telur', TelurController::class)->only(['index', 'create', 'store']);
    Route::get('telur/{telur}/riwayat-harga', [TelurController::class, 'riwayatHarga'])->name('telur.riwayat-harga');
    Route::resource('pelanggan', PelangganController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::resource('user', UserController::class)->only(['index']);

    // Transaksi
    Route::resource('panen', PanenTelurController::class)->only(['index', 'create', 'store']);
    Route::resource('penjualan', PenjualanController::class)->only(['index', 'create', 'store']);
    Route::resource('pembayaran', PembayaranPiutangController::class)->only(['index', 'create', 'store']);

    // Laporan
    Route::prefix('laporan')->name('laporan.')->controller(LaporanController::class)->group(function () {
        Route::get('jurnal', 'jurnal')->name('jurnal');
        Route::get('buku-besar', 'bukuBesar')->name('buku-besar');
        Route::get('penjualan', 'penjualan')->name('penjualan');
        Route::get('penjualan-jenis', 'penjualanJenis')->name('penjualan-jenis');
        Route::get('piutang', 'piutang')->name('piutang');
        Route::get('kartu-piutang', 'kartuPiutang')->name('kartu-piutang');
        Route::get('umur-piutang', 'umurPiutang')->name('umur-piutang');
    });
});