<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('donasi', function (Blueprint $t) {
    $t->id();
    $t->foreignId('pengguna_id')->constrained('pengguna');
    $t->foreignId('kampanye_id')->constrained('kampanye');
    $t->decimal('nominal', 15, 2);
    $t->string('metode_pembayaran', 50);
    $t->string('bukti_pembayaran');
    $t->string('status_verifikasi', 50)->default('menunggu'); // menunggu|terverifikasi|ditolak
    $t->foreignId('diverifikasi_oleh')->nullable()->constrained('pengguna');
    $t->date('tanggal_donasi');
    $t->date('tanggal_verifikasi')->nullable();
    $t->text('catatan')->nullable();
    $t->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donasi');
    }
};
