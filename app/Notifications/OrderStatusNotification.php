<?php

namespace App\Notifications;

use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Transaction $transaction
    ) {}

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        $namaPesanan = $this->transaction->nama_pesanan;

        if ($this->transaction->status === 'processed') {

            return [
                'title' => 'Pesanan Sedang Diproses',
                'message' => 'Pesanan '.$namaPesanan.' sedang diproses oleh Wiwi Kitchen & Bakery.',
                'kode_transaksi' => $this->transaction->kode_transaksi,
                'nama_pesanan' => $namaPesanan,
                'status' => 'processed',
            ];
        }

        if ($this->transaction->status === 'completed') {

            return [
                'title' => 'Pesanan Selesai',
                'message' => 'Pesanan '.$namaPesanan.' telah selesai. Terima kasih telah berbelanja.',
                'kode_transaksi' => $this->transaction->kode_transaksi,
                'nama_pesanan' => $namaPesanan,
                'status' => 'completed',
            ];
        }

        if ($this->transaction->status === 'cancelled') {

            return [
                'title' => 'Pesanan Dibatalkan',
                'message' => 'Pesanan '.$namaPesanan.' telah dibatalkan. Stok produk sudah dikembalikan.',
                'kode_transaksi' => $this->transaction->kode_transaksi,
                'nama_pesanan' => $namaPesanan,
                'status' => 'cancelled',
            ];
        }

        return [
            'title' => 'Status Pesanan Diperbarui',
            'message' => 'Status pesanan '.$namaPesanan.' telah diperbarui.',
            'kode_transaksi' => $this->transaction->kode_transaksi,
            'nama_pesanan' => $namaPesanan,
            'status' => $this->transaction->status,
        ];
    }
}
