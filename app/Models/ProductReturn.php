<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductReturn extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    /**
     * Barang diganti dengan produk baru oleh admin.
     */
    public const JENIS_REPLACE = 'replace';

    /**
     * Dana dikembalikan ke pembeli.
     */
    public const JENIS_REFUND = 'refund';

    protected $fillable = [
        'transaction_id',
        'user_id',
        'jenis_return',
        'refund_nama',
        'refund_nomor',
        'alasan',
        'bukti_foto',
        'status',
        'decided_at',
        'replacement_received_at',
    ];

    protected $casts = [
        'decided_at' => 'datetime',
        'replacement_received_at' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isRejected(): bool
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function isReplace(): bool
    {
        return $this->jenis_return === self::JENIS_REPLACE;
    }

    public function isRefund(): bool
    {
        return $this->jenis_return === self::JENIS_REFUND;
    }

    public function jenisLabel(): string
    {
        return match ($this->jenis_return) {
            self::JENIS_REPLACE => 'Ganti Produk',
            self::JENIS_REFUND => 'Pengembalian Dana',
            default => '-',
        };
    }

    /**
     * Produk pengganti sudah dikonfirmasi diterima oleh pembeli.
     */
    public function replacementReceived(): bool
    {
        return $this->replacement_received_at !== null;
    }

    /**
     * Return disetujui sebagai penggantian produk, tetapi produk pengganti
     * belum dikonfirmasi diterima oleh pembeli.
     */
    public function needsReplacementConfirmation(): bool
    {
        return $this->isApproved()
            && $this->isReplace()
            && ! $this->replacementReceived();
    }

    /**
     * Apakah ada data rekening / e-wallet tujuan yang dicantumkan pembeli
     * untuk pengembalian dana (umumnya pada pesanan COD).
     */
    public function hasRefundAccount(): bool
    {
        return filled($this->refund_nomor);
    }

    public function refundAccountLabel(): string
    {
        return trim(($this->refund_nama ?? '').' '.$this->refund_nomor);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Konfirmasi',
            self::STATUS_APPROVED => 'Disetujui ('.$this->jenisLabel().')',
            self::STATUS_REJECTED => 'Ditolak',
            default => ucfirst($this->status ?? '-'),
        };
    }
}
