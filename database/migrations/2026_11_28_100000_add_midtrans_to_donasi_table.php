<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donasi', function (Blueprint $t) {
            $t->string('order_id', 50)->nullable()->unique()->after('kampanye_id');   // ID pesanan di Midtrans
            $t->string('snap_token', 100)->nullable()->after('order_id');
            $t->string('jenis_pembayaran', 50)->nullable()->after('snap_token');      // qris, bank_transfer, gopay, ...
        });

        // Pembayaran otomatis tidak memiliki bukti unggahan
        Schema::table('donasi', function (Blueprint $t) {
            $t->string('bukti_pembayaran')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('donasi', function (Blueprint $t) {
            $t->dropUnique(['order_id']);
            $t->dropColumn(['order_id', 'snap_token', 'jenis_pembayaran']);
        });
    }
};
