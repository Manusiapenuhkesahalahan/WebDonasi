<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metode_pembayaran', function (Blueprint $t) {
            $t->id();
            $t->string('jenis', 20);              // bank | ewallet | qris
            $t->string('nama', 50);               // contoh: Bank BCA, DANA, QRIS
            $t->string('nomor', 50)->nullable();  // no. rekening / no. e-wallet
            $t->string('atas_nama', 100)->nullable();
            $t->string('gambar_qris')->nullable();
            $t->text('petunjuk')->nullable();
            $t->boolean('aktif')->default(true);
            $t->unsignedInteger('urutan')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metode_pembayaran');
    }
};
