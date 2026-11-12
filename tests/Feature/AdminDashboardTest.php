<?php

use App\Models\ProductReturn;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('dashboard admin memuat total return dan status pending, diproses, selesai', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $pembeli = User::factory()->create(['role' => 'pelanggan']);

    foreach (['pending', 'processed', 'completed'] as $status) {
        Transaction::create([
            'user_id' => $pembeli->id,
            'kode_transaksi' => 'DASH-'.strtoupper($status).'-'.uniqid(),
            'total_harga' => 50000,
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'status' => $status,
            'stock_deducted' => true,
            'transaction_date' => now(),
        ]);
    }

    Transaction::create([
        'user_id' => $pembeli->id,
        'kode_transaksi' => 'DASH-EXTRA-'.uniqid(),
        'total_harga' => 25000,
        'payment_method' => 'ewallet',
        'payment_status' => 'paid',
        'status' => 'shipped',
        'stock_deducted' => true,
        'transaction_date' => now(),
    ]);

    $transaksiReturn = Transaction::where('status', 'completed')->first();

    ProductReturn::create([
        'transaction_id' => $transaksiReturn->id,
        'user_id' => $pembeli->id,
        'jenis_return' => ProductReturn::JENIS_REPLACE,
        'alasan' => 'Kemasan penyok dan isinya bocor di dalam kemasan.',
        'bukti_foto' => 'returns/bukti-dashboard.jpg',
        'status' => ProductReturn::STATUS_PENDING,
    ]);

    $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

    $data = $this->actingAs($admin)
        ->get(route('admin.dashboard.data'))
        ->assertOk()
        ->json();

    expect($data['totalReturn'])->toBe('1')
        ->and($data['returnPending'])->toBe(1)
        ->and($data['pesananPending'])->toBe(1)
        ->and($data['pesananProcessed'])->toBe(1)
        ->and($data['pesananSelesai'])->toBe(1)
        ->and($data)->not->toHaveKeys(['pesananPaid', 'pesananShipped']);
});

it('halaman dashboard admin dapat diunduh sebagai pdf', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $pembeli = User::factory()->create(['role' => 'pelanggan']);

    Transaction::create([
        'user_id' => $pembeli->id,
        'kode_transaksi' => 'DASH-PDF-'.uniqid(),
        'total_harga' => 50000,
        'payment_method' => 'cod',
        'payment_status' => 'paid',
        'status' => 'pending',
        'stock_deducted' => true,
        'transaction_date' => now(),
    ]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard.pdf'))
        ->assertOk()
        ->assertDownload('laporan-dashboard-admin.pdf');
});
