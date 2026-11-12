<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderReceivedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Transaction $transaction
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'Pesanan Diterima',
            'message' => 'Pesanan '.$this->transaction->nama_pesanan.
                ' sudah diterima oleh pembeli.',
            'transaction_id' => $this->transaction->id,
            'kode_transaksi' => $this->transaction->kode_transaksi,
            'nama_pesanan' => $this->transaction->nama_pesanan,
        ];
    }
}
