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
        Schema::create('penyaluran', function (Blueprint $t) {
    $t->id();
    $t->foreignId('kampanye_id')->constrained('kampanye');
    $t->foreignId('pengguna_id')->constrained('pengguna');
    $t->decimal('nominal', 15, 2);
    $t->date('tanggal');
    $t->string('penerima_manfaat', 150);
    $t->text('keterangan')->nullable();
    $t->string('bukti_penyaluran');
    $t->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyaluran');
    }
};
