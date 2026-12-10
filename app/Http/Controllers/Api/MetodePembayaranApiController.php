<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MetodePembayaran;

class MetodePembayaranApiController extends Controller
{
    /** Daftar metode pembayaran aktif (rekening / e-wallet / QRIS). */
    public function index()
    {
        return MetodePembayaran::tersedia()->get()->map->toPublik()->values();
    }
}
