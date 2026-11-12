<?php

namespace App\Notifications;

use App\Models\ProductReturn;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReturnReplacementReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public ProductReturn $productReturn
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $kode = $this->productReturn->transaction?->kode_transaksi;
        $namaPesanan = $this->productReturn->transaction?->nama_pesanan ?? 'Pesanan';

        return [
            'title' => 'Produk Pengganti Diterima',
            'message' => 'Pelanggan telah mengonfirmasi produk pengganti untuk pesanan '
                .$namaPesanan.' sudah diterima.',
            'transaction_id' => $this->productReturn->transaction_id,
            'kode_transaksi' => $kode,
            'nama_pesanan' => $namaPesanan,
            'return_id' => $this->productReturn->id,
        ];
    }
}
