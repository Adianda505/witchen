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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            // User yang melakukan transaksi
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Nomor transaksi
            $table->string('kode_transaksi')->unique();

            // Total pembayaran
            $table->decimal('total_harga', 12, 2);

            // Metode pembayaran
            $table->enum('payment_method', [
                'transfer',
                'qris',
                'ewallet',
                'cod'
            ]);

            // Status transaksi
            $table->enum('status', [
                'pending',
                'paid',
                'processed',
                'shipped',
                'completed',
                'cancelled'
            ])->default('pending');

            // Tanggal transaksi
            $table->timestamp('transaction_date')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};