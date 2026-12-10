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
        Schema::create('pengguna', function (Blueprint $t) {
    $t->id();
    $t->foreignId('peran_id')->constrained('peran_roles');
    $t->string('nama', 100);
    $t->string('email', 100)->unique();
    $t->string('password');
    $t->string('no_telepon', 15)->nullable();
    $t->rememberToken();
    $t->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengguna');
    }
};
