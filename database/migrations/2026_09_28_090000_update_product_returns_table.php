<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_returns', function (Blueprint $table) {

            // Jenis return dipilih pembeli saat mengajukan:
            // replace = ganti produk, refund = pengembalian dana
            $table->enum('jenis_return', [
                'replace',
                'refund',
            ])->default('replace')->after('user_id');

            // Diisi saat pembeli mengonfirmasi produk pengganti sudah diterima
            $table->timestamp('replacement_received_at')->nullable()->after('decided_at');

            // Kategori alasan (rusak/lainnya) dan keputusan admin (restock/replace)
            // dihapus karena jenis return sudah ditentukan oleh pembeli
            $table->dropColumn(['alasan_kategori', 'decision_type']);
        });
    }

    public function down(): void
    {
        Schema::table('product_returns', function (Blueprint $table) {

            $table->enum('alasan_kategori', [
                'rusak',
                'lainnya',
            ])->default('lainnya')->after('user_id');

            $table->enum('decision_type', [
                'restock',
                'replace',
            ])->nullable()->after('status');

            $table->dropColumn(['jenis_return', 'replacement_received_at']);
        });

        // Data lama tidak menyimpan jenis return, diasumsikan permintaan ganti produk
        DB::table('product_returns')
            ->whereNull('jenis_return')
            ->update(['jenis_return' => 'replace']);
    }
};
