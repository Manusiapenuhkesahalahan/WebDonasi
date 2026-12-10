<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\DonasiApiController;
use App\Http\Controllers\Api\KampanyeApiController;
use App\Http\Controllers\Api\MetodePembayaranApiController;
use App\Http\Controllers\MidtransController;
use Illuminate\Support\Facades\Route;

// Publik
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

Route::get('/metode-pembayaran', [MetodePembayaranApiController::class, 'index']);
Route::get('/statistik', [KampanyeApiController::class, 'statistik']);
Route::get('/kampanye', [KampanyeApiController::class, 'index']);
Route::get('/kampanye/{kampanye}', [KampanyeApiController::class, 'show']);
Route::get('/kampanye/{kampanye}/ringkasan', [KampanyeApiController::class, 'ringkasan']);
Route::get('/kampanye/{kampanye}/penyaluran', [KampanyeApiController::class, 'penyaluran']);

// Webhook Midtrans (dipanggil server Midtrans; diamankan dengan tanda tangan SHA512)
Route::post('/midtrans/notifikasi', [MidtransController::class, 'notifikasi']);

// Perlu login (token Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::post('/donasi', [DonasiApiController::class, 'store']);
    Route::get('/donasi/riwayat', [DonasiApiController::class, 'riwayat']);
});
