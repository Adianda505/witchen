<?php

use App\Models\Product;
use App\Models\ProductReturn;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function buatPesanan(string $metode, string $statusBayar = 'paid'): Transaction
{
    $kategori = DB::table('categories')->insertGetId([
        'nama_kategori' => 'Makanan',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $produk = new Product;
    $produk->category_id = $kategori;
    $produk->nama_produk = 'Keripik Kentang';
    $produk->harga = 25000;
    $produk->stok = 40;
    $produk->save();

    $transaksi = new Transaction;
    $transaksi->user_id = User::factory()->create()->id;
    $transaksi->kode_transaksi = 'TEST-'.strtoupper($metode).'-'.uniqid();
    $transaksi->total_harga = 50000;
    $transaksi->payment_method = $metode;
    $transaksi->payment_status = $statusBayar;
    $transaksi->status = 'completed';
    $transaksi->stock_deducted = true;
    $transaksi->received_at = now();
    $transaksi->save();

    $detail = new TransactionDetail;
    $detail->transaction_id = $transaksi->id;
    $detail->product_id = $produk->id;
    $detail->qty = 2;
    $detail->harga = 25000;
    $detail->subtotal = 50000;
    $detail->save();

    return $transaksi->fresh();
}

it('menolak pengembalian dana COD tanpa nomor rekening', function () {
    Notification::fake();
    Storage::fake('public');

    $transaksi = buatPesanan('cod', 'cod');
    $pembeli = User::find($transaksi->user_id);

    $response = $this->actingAs($pembeli)->post(
        route('orders.return.store', $transaksi),
        [
            'jenis_return' => 'refund',
            'alasan' => 'Kemasan penyok dan_isinya bocor di dalam.',
            'bukti_foto' => UploadedFile::fake()->image('bukti.jpg'),
        ]
    );

    $response->assertSessionHasErrors(['refund_nama', 'refund_nomor']);
    expect(ProductReturn::count())->toBe(0);
});

it('menyimpan pengembalian dana COD beserta rekening tujuan', function () {
    Notification::fake();
    Storage::fake('public');

    $transaksi = buatPesanan('cod', 'cod');
    $pembeli = User::find($transaksi->user_id);

    $this->actingAs($pembeli)->post(
        route('orders.return.store', $transaksi),
        [
            'jenis_return' => 'refund',
            'refund_nama' => 'Budi Santoso',
            'refund_nomor' => '081234567890',
            'alasan' => 'Kemasan penyok dan isinya bocor di dalam.',
            'bukti_foto' => UploadedFile::fake()->image('bukti.jpg'),
        ]
    )->assertSessionHasNoErrors();

    $return = ProductReturn::first();

    expect($return->jenis_return)->toBe(ProductReturn::JENIS_REFUND)
        ->and($return->refund_nama)->toBe('Budi Santoso')
        ->and($return->refund_nomor)->toBe('081234567890')
        ->and($return->status)->toBe(ProductReturn::STATUS_PENDING)
        ->and($return->refundAccountLabel())->toBe('Budi Santoso 081234567890');
});

it('tidak mewajibkan rekening untuk pengembalian dana non COD', function () {
    Notification::fake();
    Storage::fake('public');

    $transaksi = buatPesanan('ewallet');
    $pembeli = User::find($transaksi->user_id);

    $this->actingAs($pembeli)->post(
        route('orders.return.store', $transaksi),
        [
            'jenis_return' => 'refund',
            'alasan' => 'Salah varian yang dikirim dari yang saya pesan.',
            'bukti_foto' => UploadedFile::fake()->image('bukti.jpg'),
        ]
    )->assertSessionHasNoErrors();

    $return = ProductReturn::first();

    expect($return->jenis_return)->toBe(ProductReturn::JENIS_REFUND)
        ->and($return->refund_nomor)->toBeNull()
        ->and($return->hasRefundAccount())->toBeFalse();
});

it('menyimpan pengajuan ganti produk tanpa data rekening', function () {
    Notification::fake();
    Storage::fake('public');

    $transaksi = buatPesanan('cod', 'cod');
    $pembeli = User::find($transaksi->user_id);

    $this->actingAs($pembeli)->post(
        route('orders.return.store', $transaksi),
        [
            'jenis_return' => 'replace',
            'alasan' => 'Barang datang dalam keadaan rusak parah.',
            'bukti_foto' => UploadedFile::fake()->image('bukti.jpg'),
        ]
    )->assertSessionHasNoErrors();

    $return = ProductReturn::first();

    expect($return->jenis_return)->toBe(ProductReturn::JENIS_REPLACE)
        ->and($return->refund_nama)->toBeNull()
        ->and($return->refund_nomor)->toBeNull();
});

it('setujui return mengembalikan stok dan menolak tidak mengubah stok', function () {
    Notification::fake();
    Storage::fake('public');

    $transaksi = buatPesanan('cod', 'cod');
    $pembeli = User::find($transaksi->user_id);

    $this->actingAs($pembeli)->post(
        route('orders.return.store', $transaksi),
        [
            'jenis_return' => 'refund',
            'refund_nama' => 'Budi Santoso',
            'refund_nomor' => '081234567890',
            'alasan' => 'Kemasan penyok dan isinya bocor di dalam.',
            'bukti_foto' => UploadedFile::fake()->image('bukti.jpg'),
        ]
    )->assertSessionHasNoErrors();

    $return = ProductReturn::first();
    $produk = Product::first();

    expect($produk->stok)->toBe(40);

    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->patch(
        route('admin.returns.decision', $return),
        ['decision' => 'approve']
    )->assertSessionHasNoErrors();

    expect($return->fresh()->status)->toBe(ProductReturn::STATUS_APPROVED)
        ->and(Product::first()->stok)->toBe(42)
        ->and($transaksi->fresh()->stock_deducted)->toBeFalsy();
});

it('hanya menerima keputusan setujui atau tolak', function () {
    Notification::fake();
    Storage::fake('public');

    $transaksi = buatPesanan('cod', 'cod');
    $pembeli = User::find($transaksi->user_id);

    $this->actingAs($pembeli)->post(
        route('orders.return.store', $transaksi),
        [
            'jenis_return' => 'replace',
            'alasan' => 'Barang datang dalam keadaan rusak parah.',
            'bukti_foto' => UploadedFile::fake()->image('bukti.jpg'),
        ]
    )->assertSessionHasNoErrors();

    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->patch(
        route('admin.returns.decision', ProductReturn::first()),
        ['decision' => 'restock']
    )->assertSessionHasErrors('decision');

    $this->actingAs($admin)->patch(
        route('admin.returns.decision', ProductReturn::first()),
        ['decision' => 'reject']
    )->assertSessionHasNoErrors();

    expect(ProductReturn::first()->status)->toBe(ProductReturn::STATUS_REJECTED)
        ->and(Product::first()->stok)->toBe(40);
});

it('pembeli mengonfirmasi produk pengganti sehingga stok keluar lagi', function () {
    Notification::fake();
    Storage::fake('public');

    $transaksi = buatPesanan('cod', 'cod');
    $pembeli = User::find($transaksi->user_id);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($pembeli)->post(
        route('orders.return.store', $transaksi),
        [
            'jenis_return' => 'replace',
            'alasan' => 'Barang datang dalam keadaan rusak parah.',
            'bukti_foto' => UploadedFile::fake()->image('bukti.jpg'),
        ]
    )->assertSessionHasNoErrors();

    $return = ProductReturn::first();

    $this->actingAs($admin)->patch(
        route('admin.returns.decision', $return),
        ['decision' => 'approve']
    )->assertSessionHasNoErrors();

    $return->refresh();

    expect($return->needsReplacementConfirmation())->toBeTrue()
        ->and(Product::first()->stok)->toBe(42);

    $this->actingAs($pembeli)->patch(
        route('orders.return.received', $transaksi)
    )->assertSessionHasNoErrors();

    $return->refresh();

    expect($return->replacementReceived())->toBeTrue()
        ->and($return->needsReplacementConfirmation())->toBeFalse()
        ->and(Product::first()->stok)->toBe(40)
        ->and($transaksi->fresh()->stock_deducted)->toBeTruthy();
});

it('tidak bisa mengonfirmasi produk pengganti untuk pengembalian dana', function () {
    Notification::fake();
    Storage::fake('public');

    $transaksi = buatPesanan('cod', 'cod');
    $pembeli = User::find($transaksi->user_id);
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($pembeli)->post(
        route('orders.return.store', $transaksi),
        [
            'jenis_return' => 'refund',
            'refund_nama' => 'Budi Santoso',
            'refund_nomor' => '081234567890',
            'alasan' => 'Kemasan penyok dan isinya bocor di dalam.',
            'bukti_foto' => UploadedFile::fake()->image('bukti.jpg'),
        ]
    )->assertSessionHasNoErrors();

    $this->actingAs($admin)->patch(
        route('admin.returns.decision', ProductReturn::first()),
        ['decision' => 'approve']
    )->assertSessionHasNoErrors();

    $this->actingAs($pembeli)->patch(
        route('orders.return.received', $transaksi)
    )->assertSessionHas('error');

    expect(ProductReturn::first()->replacementReceived())->toBeFalse();
});

it('mengekspor seluruh data return ke pdf', function () {
    Notification::fake();
    Storage::fake('public');

    $admin = User::factory()->create(['role' => 'admin']);

    buatPengajuanReturn();

    $response = $this->actingAs($admin)->get(route('admin.returns.pdf'));

    $response->assertOk();
    $response->assertDownload('data-return-pesanan.pdf');

    expect($response->getContent())->toStartWith('%PDF')
        ->and(ProductReturn::count())->toBe(3);
});

it('hanya mengekspor data return sesuai filter status', function () {
    Notification::fake();
    Storage::fake('public');

    $admin = User::factory()->create(['role' => 'admin']);

    buatPengajuanReturn();

    $this->actingAs($admin)
        ->get(route('admin.returns.pdf', ['status' => 'approved']))
        ->assertOk()
        ->assertDownload('data-return-pesanan.pdf');

    expect(ProductReturn::where('status', ProductReturn::STATUS_APPROVED)->count())->toBe(1);
});

it('tidak bisa mengekspor data return sebagai pelanggan', function () {
    Notification::fake();
    Storage::fake('public');

    $transaksi = buatPesanan('cod', 'cod');
    $pembeli = User::find($transaksi->user_id);

    $this->actingAs($pembeli)
        ->get(route('admin.returns.pdf'))
        ->assertForbidden();
});

/**
 * Buat tiga pengajuan return dengan status berbeda (pending, approved,
 * rejected) lengkap dengan bukti foto.
 */
function buatPengajuanReturn(): void
{
    $statuses = [
        ProductReturn::STATUS_PENDING,
        ProductReturn::STATUS_APPROVED,
        ProductReturn::STATUS_REJECTED,
    ];

    foreach ($statuses as $status) {
        $transaksi = buatPesanan('cod', 'cod');
        $pembeli = User::find($transaksi->user_id);

        Storage::disk('public')->put(
            'returns/bukti-'.$status.'.jpg',
            UploadedFile::fake()->image('bukti.jpg')->getContent()
        );

        ProductReturn::create([
            'transaction_id' => $transaksi->id,
            'user_id' => $pembeli->id,
            'jenis_return' => ProductReturn::JENIS_REPLACE,
            'refund_nama' => null,
            'refund_nomor' => null,
            'alasan' => 'Barang datang dalam keadaan rusak parah saat dikirim.',
            'bukti_foto' => 'returns/bukti-'.$status.'.jpg',
            'status' => $status,
            'decided_at' => $status === ProductReturn::STATUS_PENDING ? null : now(),
        ]);
    }
}
