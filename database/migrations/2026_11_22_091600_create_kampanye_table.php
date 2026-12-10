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
        Schema::create('kampanye', function (Blueprint $t) {
    $t->id();
    $t->foreignId('pengguna_id')->constrained('pengguna'); // admin pembuat
    $t->string('judul');
    $t->text('deskripsi');
    $t->decimal('target_dana', 15, 2);
    $t->date('tanggal_mulai');
    $t->date('tanggal_selesai');
    $t->string('status', 20)->default('aktif'); // aktif | selesai
    $t->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kampanye');
    }
};
