<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use App\Notifications\OrderReceivedNotification;
use App\Notifications\OrderStatusNotification;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;

class OrderController extends Controller
{
    // ==========================================
    // PESANAN UNTUK PELANGGAN
    // ==========================================
    public function index()
    {
        $orders = Transaction::with(['details.product', 'deliveryAddress'])
            ->where('user_id', auth()->id())
            ->latest('transaction_date')
            ->get();

        // Verifikasi ulang status QRIS/Dana agar sinkron dengan Midtrans
        foreach ($orders as $order) {
            $this->verifyPaymentStatus($order);
        }

        return view('orders.index', compact('orders'));
    }

    public function show(Transaction $transaction)
    {
        // Pastikan hanya pemilik pesanan atau admin yang bisa mengakses
        if ($transaction->user_id !== auth()->id() && auth()->user()->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        // Verifikasi ulang status QRIS/Dana agar sinkron dengan Midtrans
        $this->verifyPaymentStatus($transaction);

        $order = $transaction->load(['details.product', 'user', 'deliveryAddress']);

        return view('orders.show', compact('order'));
    }

    /**
     * Cek status pembayaran aktual sebuah pesanan (untuk polling QRIS).
     * Khusus QRIS: jika Midtrans sudah settlement namun webhook tidak sampai,
     * status di database diperbarui menjadi paid.
     */
    public function checkStatus(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $this->verifyPaymentStatus($transaction);

        return response()->json([
            'payment_status' => $transaction->payment_status,
            'status' => $transaction->status,
        ]);
    }

    /**
     * Verifikasi ulang status pembayaran (QRIS/Dana) langsung ke Midtrans.
     * Jika pembayaran benar-benar settlement, pesanan diubah menjadi paid
     * beserta stok (bila belum dikurangi). Jika deny/cancel/expire, dibatalkan.
     *
     * Khusus Dana (disimpan sebagai 'ewallet'): status pesanan tetap 'pending'
     * sampai admin menekan tombol proses, hanya payment_status yang diubah.
     */
    private function verifyPaymentStatus(Transaction $order)
    {
        $method = $order->payment_method;

        // Hanya berlaku untuk QRIS / Dana (ewallet) yang belum paid
        if (! in_array($method, ['qris', 'ewallet']) || $order->payment_status === 'paid') {
            return;
        }

        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = config('midtrans.isProduction', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        try {
            $status = \Midtrans\Transaction::status($order->kode_transaksi);

            $mtStatus = $status->transaction_status ?? null;
            $mtFraud = $status->fraud_status ?? null;

            $success = $mtStatus === 'settlement'
                || ($mtStatus === 'capture' && $mtFraud === 'accept');

            if ($success) {
                $order->payment_status = 'paid';

                // Dana (ewallet): status pesanan tetap 'pending' sampai admin
                // menekan tombol proses. Hanya QRIS yang otomatis 'processed'.
                if ($method === 'qris') {
                    $order->status = 'processed';
                }

                // Dana: stok belum dikurangi karena pembayaran dilakukan setelah
                // store() dan dikurangi di CheckoutController::notification.
                // Jika webhook settlement tidak sampai, kurangi stok di sini
                // agar tidak terjadi kesalahan stok (overselling).
                if ($method === 'ewallet' && ! $order->stock_deducted) {
                    $details = TransactionDetail::where('transaction_id', $order->id)
                        ->lockForUpdate()
                        ->get();

                    foreach ($details as $detail) {
                        $product = Product::where('id', $detail->product_id)
                            ->lockForUpdate()
                            ->first();

                        if (! $product) {
                            continue;
                        }

                        if ($product->stok < (int) $detail->qty) {
                            continue;
                        }

                        $product->stok -= (int) $detail->qty;
                        $product->save();
                    }

                    $order->stock_deducted = true;
                }

                $order->save();

                \Log::info('STATUS MIDTRANS TERVERIFIKASI (PAID)', [
                    'order_id' => $order->kode_transaksi,
                    'payment_method' => $method,
                    'midtrans_status' => $mtStatus,
                    'midtrans_fraud' => $mtFraud,
                ]);
            } elseif (in_array($mtStatus, ['deny', 'cancel', 'expire'])) {
                $order->payment_status = 'unpaid';
                $order->status = 'cancelled';
                $order->save();

                \Log::info('STATUS MIDTRANS TERVERIFIKASI (GAGAL)', [
                    'order_id' => $order->kode_transaksi,
                    'payment_method' => $method,
                    'midtrans_status' => $mtStatus,
                ]);
            }
        } catch (\Throwable $e) {
            \Log::warning('MIDTRANS VERIFIKASI GAGAL', [
                'order_id' => $order->kode_transaksi,
                'payment_method' => $method,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Batalkan pesanan oleh pelanggan.
     *
     * Hanya dapat dilakukan selama admin belum menekan tombol proses
     * (status masih 'pending' / 'paid'). Jika stok sudah dikurangi saat
     * checkout, stok produk akan dikembalikan terlebih dahulu.
     */
    public function cancel(Transaction $transaction)
    {
        // Pastikan hanya pemilik pesanan yang bisa membatalkan
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        // Hanya bisa dibatalkan jika admin belum memproses pesanan
        if (! in_array($transaction->status, ['pending', 'paid'])) {
            return back()->with(
                'error',
                'Pesanan tidak dapat dibatalkan karena sudah diproses admin.'
            );
        }

        DB::transaction(function () use ($transaction) {

            /*
            |--------------------------------------------------------------------------
            | KEMBALIKAN STOK PRODUK
            |--------------------------------------------------------------------------
            |
            | Stok dikurangi di waktu berbeda tergantung metode bayar:
            |   - COD / QRIS : dikurangi saat checkout (stok_ikut terpotong meski belum bayar)
            |   - ewallet    : dikurangi hanya jika pembayaran sukses (paid)
            |
            | Flag stock_deducted memang penanda utama, tapi ada data lama
            | (notifikasi settlement) yang memotong stok tanpa meng-update flag.
            | Karena itu kita hitung kondisi logisnya agar tetap aman dikembalikan.
            |
            */

            $stokSudahDipotong = $transaction->stock_deducted
                || in_array($transaction->payment_method, ['cod', 'qris'])
                || ($transaction->payment_method === 'ewallet'
                    && $transaction->payment_status === 'paid');

            if ($stokSudahDipotong) {
                $details = TransactionDetail::where('transaction_id', $transaction->id)
                    ->lockForUpdate()
                    ->get();

                foreach ($details as $detail) {
                    $product = Product::where('id', $detail->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $product) {
                        continue;
                    }

                    $product->stok += (int) $detail->qty;
                    $product->save();
                }

                // Tandai stok sudah dikembalikan agar tidak dikembalikan 2x
                $transaction->stock_deducted = false;
            }

            // Batalkan pembayaran QRIS/Dana di Midtrans bila masih berjalan
            if (in_array($transaction->payment_method, ['qris', 'ewallet'])) {
                try {
                    Config::$serverKey = config('midtrans.serverKey');
                    Config::$isProduction = config('midtrans.isProduction', false);
                    Config::$isSanitized = true;
                    Config::$is3ds = true;

                    \Midtrans\Transaction::cancel($transaction->kode_transaksi);

                    \Log::info('MIDTRANS TRANSAKSI DIBATALKAN', [
                        'order_id' => $transaction->kode_transaksi,
                        'payment_method' => $transaction->payment_method,
                    ]);
                } catch (\Throwable $e) {
                    \Log::warning('MIDTRANS CANCEL GAGAL', [
                        'order_id' => $transaction->kode_transaksi,
                        'message' => $e->getMessage(),
                    ]);
                }
            }

            $transaction->status = 'cancelled';
            $transaction->payment_status = 'unpaid';
            $transaction->save();
        });

        // Kirim notifikasi ke pelanggan
        if ($transaction->user) {
            $transaction->user->notify(
                new OrderStatusNotification($transaction)
            );
        }

        return back()->with(
            'success',
            'Pesanan #'.$transaction->kode_transaksi.' berhasil dibatalkan.'
        );
    }

    /**
     * Konfirmasi pesanan sudah diterima oleh pembeli.
     *
     * Hanya bisa dilakukan oleh pemilik pesanan, dan hanya ketika admin
     * sudah menyelesaikan pesanan (status completed) serta belum pernah
     * dikonfirmasi diterima sebelumnya.
     */
    public function confirmReceived(Transaction $transaction)
    {
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        if ($transaction->status !== 'completed') {
            return back()->with(
                'error',
                'Pesanan belum selesai, tidak dapat dikonfirmasi diterima.'
            );
        }

        if ($transaction->received()) {
            return back()->with(
                'error',
                'Pesanan sudah dikonfirmasi diterima sebelumnya.'
            );
        }

        $transaction->received_at = now();
        $transaction->save();

        $this->notifyAdmins(
            new OrderReceivedNotification($transaction)
        );

        return back()->with(
            'success',
            'Pesanan #'.$transaction->kode_transaksi.' sudah diterima. '.
            'Terima kasih telah berbelanja!'
        );
    }

    /**
     * Kirim notifikasi ke seluruh user berperan admin.
     */
    private function notifyAdmins($notification): void
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $admin->notify($notification);
        }
    }

    // ==========================================
    // PESANAN UNTUK ADMIN
    // ==========================================
    public function adminIndex(Request $request)
    {
        $query = Transaction::with(['user', 'returnRequest']);

        // Filter pembayaran
        if ($request->filled('pembayaran')) {
            $query->where(
                'payment_method',
                $request->pembayaran
            );
        }

        // Filter status pembayaran
        if ($request->filled('payment_status')) {
            $query->where(
                'payment_status',
                $request->payment_status
            );
        }

        // Filter pengambilan
        if ($request->filled('pengambilan')) {
            $query->where('delivery_method', $request->pengambilan);
        }

        // Filter status pesanan
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate(
                'transaction_date',
                $request->tanggal
            );
        }

        $pesanans = $query
            ->latest('transaction_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pesanan.index', compact(
            'pesanans'
        ));
    }

    public function pdf()
    {
        $pesanans = Transaction::with('user')
            ->latest('transaction_date')
            ->get();

        $pdf = Pdf::loadView('admin.pesanan.pdf', compact('pesanans'));

        return $pdf->download('data-pesanan.pdf');
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:processed,completed',
        ]);

        $statusLama = strtolower($transaction->status ?? 'pending');
        $statusBaru = $request->status;

        // ==========================================
        // PROSES PESANAN
        // ==========================================
        if ($statusBaru === 'processed') {

            // Hanya pesanan pending/paid yang boleh diproses
            if (! in_array($statusLama, ['pending', 'paid'])) {
                return back()->with(
                    'error',
                    'Pesanan tidak dapat diproses karena status saat ini adalah '.
                    $transaction->status
                );
            }

            $transaction->update([
                'status' => 'processed',
            ]);

            // ==========================================
            // KIRIM NOTIFIKASI KE PELANGGAN
            // ==========================================
            if ($transaction->user) {
                $transaction->user->notify(
                    new OrderStatusNotification($transaction)
                );
            }

            return back()->with(
                'success',
                'Pesanan #'.$transaction->kode_transaksi.
                ' sedang diproses.'
            );
        }

        // ==========================================
        // SELESAIKAN PESANAN
        // ==========================================
        if ($statusBaru === 'completed') {

            // Hanya pesanan processed yang boleh diselesaikan
            if ($statusLama !== 'processed') {
                return back()->with(
                    'error',
                    'Pesanan harus diproses terlebih dahulu.'
                );
            }

            $transaction->update([
                'status' => 'completed',
            ]);

            // ==========================================
            // KIRIM NOTIFIKASI KE PELANGGAN
            // ==========================================
            if ($transaction->user) {
                $transaction->user->notify(
                    new OrderStatusNotification($transaction)
                );
            }

            return back()->with(
                'success',
                'Pesanan #'.$transaction->kode_transaksi.
                ' sudah selesai.'
            );
        }

        return back()->with(
            'error',
            'Status pesanan tidak valid.'
        );
    }

    // ==========================================
    // CETAK STRUK / BUKTI PEMBAYARAN
    // ==========================================
    public function receipt(Transaction $transaction)
    {
        // Pastikan hanya pemilik pesanan yang bisa cetak struk
        if ($transaction->user_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke struk ini.');
        }

        $order = $transaction->load(['details.product', 'user']);

        $pdf = Pdf::loadView('orders.receipt', compact('order'))
            ->setPaper([0, 0, 226.77, 800], 'portrait'); // 80mm thermal receipt width

        return $pdf->download('struk-'.$order->kode_transaksi.'.pdf');
    }

    public function markAsRead($notification)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $notification)
            ->firstOrFail();

        $notification->markAsRead();

        return redirect()->back();
    }

    public function markAllAsRead()
    {
        auth()->user()->unreadNotifications->markAsRead();

        return redirect()->back();
    }
}
