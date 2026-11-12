<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_returns', function (Blueprint $table) {

            // Rekening bank / e-wallet (DANA, OVO, GoPay) tujuan transfer dana.
            // Wajib diisi pembeli untuk pengembalian dana pada pesanan COD,
            // karena tidak ada metode pembayaran asal yang bisa dikembalikan.
            $table->string('refund_nama', 100)->nullable()->after('jenis_return');
            $table->string('refund_nomor', 64)->nullable()->after('refund_nama');
        });
    }

    public function down(): void
    {
        Schema::table('product_returns', function (Blueprint $table) {
            $table->dropColumn(['refund_nama', 'refund_nomor']);
        });
    }
};
