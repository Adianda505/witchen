<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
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
            'title' => 'Pesanan Baru',
            'message' => 'Ada pesanan baru dari pelanggan.',
            'transaction_id' => $this->transaction->id,
            'kode_transaksi' => $this->transaction->kode_transaksi,
            'nama_pesanan' => $this->transaction->nama_pesanan,
            'total_harga' => $this->transaction->total_harga,
        ];
    }
}