<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\DonasiDonaturController;
use App\Http\Controllers\KampanyeController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\PenyaluranController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

/* ===================== PORTAL PUBLIK / DONATUR ===================== */
Route::get('/', [PortalController::class, 'beranda'])->name('beranda');
Route::get('/kampanye', [PortalController::class, 'kampanyeIndex'])->name('portal.kampanye.index');
Route::get('/kampanye/{kampanye}', [PortalController::class, 'kampanyeShow'])->name('portal.kampanye.show');
Route::get('/cara-donasi', [PortalController::class, 'cara'])->name('portal.cara');
Route::redirect('/transparansi', '/kampanye');
Route::redirect('/donasi-saya', '/dashboard');   // alamat lama -> halaman Donasi Saya

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
Route::post('/daftar', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'donatur'])->group(function () {
    Route::get('/dashboard', [DonasiDonaturController::class, 'dashboard'])->name('donatur.dashboard');
    Route::get('/donasi/buat', [DonasiDonaturController::class, 'create'])->name('donatur.donasi.create');
    Route::post('/donasi/otomatis', [MidtransController::class, 'buat'])->name('donatur.donasi.otomatis');

    // Cek status pembayaran via AJAX tanpa reload halaman
    Route::get('/donasi/{id}/cek-status', [DonasiDonaturController::class, 'cekStatus'])->name('donatur.donasi.cek-status');

    // Hapus manual transaksi yang belum dibayar / kedaluwarsa / gagal
    Route::delete('/donasi/{id}', [DonasiDonaturController::class, 'destroy'])->name('donatur.donasi.destroy');
});

/* ========================== PANEL ADMIN ========================== */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kampanye', KampanyeController::class)->except('show');

    Route::get('donasi', [DonasiController::class, 'index'])->name('donasi.index');
    Route::patch('donasi/{donasi}/verifikasi', [DonasiController::class, 'verifikasi'])->name('donasi.verifikasi');

    Route::resource('penyaluran', PenyaluranController::class)->only(['index', 'create', 'store']);

    Route::get('log-aktivitas', [LogAktivitasController::class, 'index'])->name('log.index');
});
