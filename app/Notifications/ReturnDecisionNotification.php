<?php

namespace App\Notifications;

use App\Models\ProductReturn;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReturnDecisionNotification extends Notification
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
        $approved = $this->productReturn->isApproved();

        if ($approved && $this->productReturn->isReplace()) {
            $title = 'Return Disetujui (Ganti Produk)';
            $message = 'Pengajuan return pesanan '.$namaPesanan.
                ' disetujui. Produk pengganti akan dikirimkan, dan setelah produk tersebut '
                .'diterima Anda dapat mengonfirmasi ulang pesanan ini.';
        } elseif ($approved) {
            $title = 'Return Disetujui (Pengembalian Dana)';

            $message = 'Pengajuan return pesanan '.$namaPesanan.' disetujui. Dana sebesar nilai '
                .'produk akan dikembalikan oleh admin';

            $message .= $this->productReturn->hasRefundAccount()
                ? ' ke '.$this->productReturn->refundAccountLabel().'.'
                : ' ke metode pembayaran Anda ('.strtoupper(
                    $this->productReturn->transaction?->payment_method ?? '-'
                ).').';
        } else {
            $title = 'Return Ditolak';
            $message = 'Mohon maaf, pengajuan return pesanan '.$namaPesanan.
                ' tidak dapat disetujui.';
        }

        return [
            'title' => $title,
            'message' => $message,
            'transaction_id' => $this->productReturn->transaction_id,
            'kode_transaksi' => $kode,
            'nama_pesanan' => $namaPesanan,
            'return_id' => $this->productReturn->id,
            'status' => $this->productReturn->status,
        ];
    }
}
