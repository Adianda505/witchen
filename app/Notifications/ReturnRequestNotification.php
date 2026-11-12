<?php

namespace App\Notifications;

use App\Models\ProductReturn;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReturnRequestNotification extends Notification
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
        $namaPesanan = $this->productReturn->transaction?->nama_pesanan ?? 'Pesanan';

        return [
            'title' => 'Pengajuan Return',
            'message' => 'Ada pengajuan return untuk pesanan '.$namaPesanan.'.',
            'transaction_id' => $this->productReturn->transaction_id,
            'kode_transaksi' => $this->productReturn->transaction?->kode_transaksi,
            'nama_pesanan' => $namaPesanan,
            'return_id' => $this->productReturn->id,
        ];
    }
}
