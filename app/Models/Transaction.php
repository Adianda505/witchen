<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'delivery_address_id',
        'kode_transaksi',
        'total_harga',
        'payment_method',
        'payment_status',
        'stock_deducted',
        'status',
        'transaction_date',

        'delivery_fee',
        'delivery_method',
        'recipient_name',
        'recipient_phone',
        'delivery_address',
        'delivery_district',
        'delivery_city',
        'postal_code',
        'shipping_cost',
    ];

    protected $casts = [
        'transaction_date' => 'datetime',
        'received_at' => 'datetime',
    ];

    /**
     * Relasi ke User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Detail Transaksi
     */
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function items()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function deliveryAddress()
    {
        return $this->belongsTo(Address::class, 'delivery_address_id');
    }

    /**
     * Nama pesanan yang diambil dari nama produk yang dipesan.
     *
     * Dipakai sebagai identitas pesanan di daftar/detail pesanan dan di
     * notifikasi, menggantikan kode transaksi.
     */
    public function getNamaPesananAttribute(): string
    {
        $nama = $this->details
            ->map(fn ($detail) => $detail->product?->nama_produk)
            ->filter()
            ->unique()
            ->values();

        if ($nama->isEmpty()) {
            return 'Pesanan';
        }

        if ($nama->count() === 1) {
            return $nama->first();
        }

        if ($nama->count() === 2) {
            return $nama->implode(', ');
        }

        return $nama->take(2)->implode(', ').' +'.($nama->count() - 2).' produk';
    }

    /**
     * Total jumlah item (bukan jumlah jenis produk) pada pesanan ini.
     */
    public function getJumlahItemAttribute(): int
    {
        return (int) $this->details->sum('qty');
    }

    /**
     * Relasi ke pengajuan return (maksimal satu per pesanan).
     */
    public function returnRequest()
    {
        return $this->hasOne(ProductReturn::class);
    }

    /**
     * Apakah pembeli sudah menerima pesanan ini.
     */
    public function received(): bool
    {
        return $this->received_at !== null;
    }

    /**
     * Apakah pesanan masih dapat di-return oleh pembeli,
     * yaitu belum melebihi 1x24 jam sejak pesanan diterima.
     */
    public function canReturn(): bool
    {
        return $this->received()
            && $this->status === 'completed'
            && now()->lte($this->received_at->copy()->addHours(24));
    }

    /**
     * Apakah pengembalian dana untuk pesanan ini memerlukan data rekening /
     * e-wallet tujuan dari pembeli.
     *
     * Pada pesanan COD uang baru dibayar saat barang diterima, jadi tidak ada
     * metode pembayaran asal yang bisa dikembalikan. Karena itu pembeli wajib
     * mencantumkan nomor rekening atau e-wallet (DANA/OVO/GoPay) tujuan
     * transfer dana.
     */
    public function needsRefundAccount(): bool
    {
        return $this->payment_method === 'cod';
    }
}
