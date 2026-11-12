<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    private function notifyAdmins(Transaction $order): void
    {
        $admins = User::where('role', 'admin')->get();

        foreach ($admins as $admin) {
            $admin->notify(
                new NewOrderNotification($order)
            );
        }
    }

    /**
     * Kurangi stok produk berdasarkan item pesanan.
     *
     * Harus dipanggil di dalam transaksi database (DB::transaction) agar
     * pengurangan stok rollback bersama pesanan jika ada error.
     */
    private function deductStock(iterable $items): void
    {
        foreach ($items as $item) {

            $qty = (int) $item['qty'];

            $product = Product::where(
                'id',
                $item['product']->id
            )
                ->lockForUpdate()
                ->first();

            if (! $product) {

                throw new \Exception(
                    "Produk ID {$item['product']->id} tidak ditemukan."
                );
            }

            if ($product->stok < $qty) {

                throw new \Exception(
                    "Stok produk ID {$product->id} tidak mencukupi. ".
                    "Stok: {$product->stok}, dibutuhkan: {$qty}"
                );
            }

            \Log::info('STOK SEBELUM (CHECKOUT)', [
                'product_id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'stok' => $product->stok,
                'qty' => $qty,
            ]);

            $product->stok -= $qty;
            $product->save();

            \Log::info('STOK SESUDAH (CHECKOUT)', [
                'product_id' => $product->id,
                'nama_produk' => $product->nama_produk,
                'stok' => $product->stok,
            ]);
        }
    }

    /**
     * =========================================================
     * HALAMAN CHECKOUT
     * =========================================================
     */
    public function index(Request $request)
    {
        $product = null;
        $qty = 1;
        $subtotal = 0;
        $isDirectCheckout = false;

        /*
        |--------------------------------------------------------------------------
        | DIRECT CHECKOUT / PESAN SEKARANG
        |--------------------------------------------------------------------------
        */

        if ($request->filled('product_id')) {

            $product = Product::findOrFail(
                $request->product_id
            );

            // Support qty maupun quantity
            $qty = (int) $request->input(
                'qty',
                $request->input('quantity', 1)
            );

            $qty = max(1, $qty);

            /*
            | Cek stok
            */

            if ($qty > $product->stok) {
                $qty = $product->stok;
            }

            $subtotal = $product->harga * $qty;

            $isDirectCheckout = true;
        }

        /*
        |--------------------------------------------------------------------------
        | CART
        |--------------------------------------------------------------------------
        */

        $cart = Cart::with('items.product')
            ->where('user_id', auth()->id())
            ->first();

        /*
        |--------------------------------------------------------------------------
        | ALAMAT
        |--------------------------------------------------------------------------
        */

        $addresses = auth()->user()
            ->addresses()
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | VIEW
        |--------------------------------------------------------------------------
        */

        return view('checkout.index', compact(
            'cart',
            'product',
            'qty',
            'subtotal',
            'isDirectCheckout',
            'addresses'
        ));
    }

    /**
     * =========================================================
     * DIRECT CHECKOUT
     * =========================================================
     *
     * Route:
     *
     * POST /checkout/direct
     *
     * Digunakan oleh tombol "Beli Sekarang"
     */
    public function directCheckout(Request $request)
    {
        if ($request->isMethod('get') && ! $request->filled('product_id')) {
            return redirect()->route('product.index');
        }

        $request->validate([
            'product_id' => [
                'required',
                'exists:products,id',
            ],

            'quantity' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        $product = Product::findOrFail(
            $request->product_id
        );

        $qty = (int) ($request->quantity ?? $request->qty ?? 1);

        /*
        |--------------------------------------------------------------------------
        | CEK STOK
        |--------------------------------------------------------------------------
        */

        if ($qty > $product->stok) {

            return back()->with(
                'error',
                'Jumlah yang dibeli melebihi stok yang tersedia.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SUBTOTAL
        |--------------------------------------------------------------------------
        */

        $subtotal =
            $product->harga * $qty;

        /*
        |--------------------------------------------------------------------------
        | AMBIL ALAMAT
        |--------------------------------------------------------------------------
        */

        $addresses = auth()->user()
            ->addresses()
            ->latest()
            ->get();

        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN CHECKOUT
        |--------------------------------------------------------------------------
        */

        return view('checkout.index', [

            'product' => $product,

            'qty' => $qty,

            'subtotal' => $subtotal,

            'isDirectCheckout' => true,

            'cart' => null,

            'addresses' => $addresses,
        ]);
    }

    /**
     * =========================================================
     * PROSES CHECKOUT
     * =========================================================
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | VALIDASI
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'payment_method' => [
                'required',
                'in:dana,qris,cod',
            ],

            /*
            | Pickup / Delivery
            */
            'delivery_method' => [
                'required',
                'in:pickup,delivery',
            ],

            /*
            | Alamat wajib jika delivery
            */
            'delivery_address_id' => [
                'nullable',
                'required_if:delivery_method,delivery',

                Rule::exists(
                    'addresses',
                    'id'
                )->where(
                    'user_id',
                    auth()->id()
                ),
            ],

            'product_id' => [
                'nullable',
                'exists:products,id',
            ],

            'qty' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'quantity' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | DELIVERY METHOD
        |--------------------------------------------------------------------------
        */

        $deliveryMethod = $request->delivery_method;

        /*
        | Jika pickup:
        | - alamat dibuat null
        | - ongkir 0
        |
        | Jika delivery:
        | - alamat menggunakan alamat yang dipilih
        | - ongkir Rp10.000
        */

        if ($deliveryMethod === 'pickup') {

            $deliveryAddressId = null;

            $deliveryFee = 0;

        } else {

            $deliveryAddressId =
                $request->delivery_address_id;

            /*
            | Ganti angka ini jika biaya delivery berbeda
            */
            $deliveryFee = 10000;
        }

        /*
        |--------------------------------------------------------------------------
        | MAPPING PAYMENT METHOD
        |--------------------------------------------------------------------------
        */

        $paymentMethod =
            $request->payment_method;

        /*
        | Dana di database disimpan sebagai ewallet
        */

        if ($paymentMethod === 'dana') {

            $paymentMethod = 'ewallet';
        }

        /*
        |--------------------------------------------------------------------------
        | TENTUKAN DIRECT CHECKOUT ATAU CART
        |--------------------------------------------------------------------------
        */

        $isDirectCheckout =
            $request->filled('product_id');

        /*
        |--------------------------------------------------------------------------
        | SIAPKAN ITEMS
        |--------------------------------------------------------------------------
        */

        $items = collect();

        $cart = null;

        /*
        |--------------------------------------------------------------------------
        | DIRECT CHECKOUT
        |--------------------------------------------------------------------------
        */

        if ($isDirectCheckout) {

            $product = Product::findOrFail(
                $request->product_id
            );

            /*
            | Support qty dan quantity
            */

            $qty = (int) $request->input(
                'qty',
                $request->input('quantity', 1)
            );

            $qty = max(1, $qty);

            /*
            | Cek stok
            */

            if ($qty > $product->stok) {

                return response()->json([

                    'success' => false,

                    'message' => 'Stok produk tidak mencukupi.',

                ], 422);
            }

            /*
            | Masukkan ke items
            */

            $items->push([

                'product' => $product,

                'qty' => $qty,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | CART CHECKOUT
        |--------------------------------------------------------------------------
        */

        else {

            $cart = Cart::with(
                'items.product'
            )
                ->where(
                    'user_id',
                    auth()->id()
                )
                ->first();

            /*
            | Cart kosong
            */

            if (
                ! $cart ||
                $cart->items->isEmpty()
            ) {

                return response()->json([

                    'success' => false,

                    'message' => 'Keranjang kosong.',

                ], 422);
            }

            /*
            | Ambil item cart
            */

            foreach (
                $cart->items as $item
            ) {

                /*
                | Produk tidak ditemukan
                */

                if (! $item->product) {
                    continue;
                }

                /*
                | Cek stok
                */

                if (
                    $item->qty >
                    $item->product->stok
                ) {

                    return response()->json([

                        'success' => false,

                        'message' => 'Stok produk '.
                            $item->product->nama_produk.
                            ' tidak mencukupi.',

                    ], 422);
                }

                /*
                | Masukkan item
                */

                $items->push([

                    'product' => $item->product,

                    'qty' => (int) $item->qty,
                ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | CEK ITEMS
        |--------------------------------------------------------------------------
        */

        if ($items->isEmpty()) {

            return response()->json([

                'success' => false,

                'message' => 'Tidak ada produk yang dapat diproses.',

            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | HITUNG SUBTOTAL
        |--------------------------------------------------------------------------
        */

        $subtotal = 0;

        foreach ($items as $item) {

            $harga =
                (float) $item['product']->harga;

            $qty =
                (int) $item['qty'];

            $subtotal +=
                $harga * $qty;
        }

        /*
        |--------------------------------------------------------------------------
        | TOTAL + DELIVERY
        |--------------------------------------------------------------------------
        */

        $grossAmount =
            $subtotal + $deliveryFee;

        /*
        | Pastikan integer
        */

        $grossAmount =
            (int) round(
                $grossAmount
            );

        /*
        |--------------------------------------------------------------------------
        | TOTAL HARUS VALID
        |--------------------------------------------------------------------------
        */

        if ($grossAmount < 1) {

            return response()->json([

                'success' => false,

                'message' => 'Total pembayaran tidak valid.',

            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | KODE TRANSAKSI COD
        |--------------------------------------------------------------------------
        */

        $kodeTransaksi =
            'TRX-'.
            now()->format('YmdHis').
            '-'.
            auth()->id().
            '-'.
            random_int(1000, 9999);

        /*
        |--------------------------------------------------------------------------
        | COD
        |--------------------------------------------------------------------------
        */

        if (
            $paymentMethod === 'cod'
        ) {

            $order =
                DB::transaction(
                    function () use (

                        $items,
                        $grossAmount,
                        $kodeTransaksi,
                        $cart,
                        $deliveryMethod,
                        $deliveryAddressId,
                        $deliveryFee
                    ) {

                        /*
                        | Buat transaksi
                        */

                        $order =
                            Transaction::create([

                                'user_id' => auth()->id(),

                                /*
                                | PICKUP / DELIVERY
                                */
                                'delivery_method' => $deliveryMethod,

                                'delivery_address_id' => $deliveryAddressId,

                                'delivery_fee' => $deliveryFee,

                                'kode_transaksi' => $kodeTransaksi,

                                'total_harga' => $grossAmount,

                                'payment_method' => 'cod',

                                'payment_status' => 'cod',

                                'status' => 'pending',

                                'transaction_date' => now(),
                            ]);

                        /*
                        | Buat detail transaksi
                        */

                        foreach (
                            $items as $item
                        ) {

                            $product =
                                $item['product'];

                            $qty =
                                $item['qty'];

                            $subtotal =
                                $product->harga *
                                $qty;

                            TransactionDetail::create([

                                'transaction_id' => $order->id,

                                'product_id' => $product->id,

                                'qty' => $qty,

                                'harga' => $product->harga,

                                'subtotal' => $subtotal,
                            ]);
                        }

                        /*
                        | Kurangi stok produk
                        */

                        $this->deductStock($items);

                        $order->stock_deducted = true;
                        $order->save();

                        /*
                        | Hapus cart
                        */

                        if ($cart) {

                            $cart->items()->delete();
                        }

                        return $order;
                    }
                );

            /*
            | Notifikasi admin
            */

            $this->notifyAdmins($order);

            /*
            | Response COD
            */

            return response()->json([

                'success' => true,

                'message' => 'Pesanan COD berhasil dibuat.',

                'order_id' => $order->id,

                'transaction_id' => $order->id,

                'delivery_method' => $deliveryMethod,

                'delivery_fee' => $deliveryFee,

                'gross_amount' => $grossAmount,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | MIDTRANS CONFIG
        |--------------------------------------------------------------------------
        */

        Config::$serverKey =
            config(
                'midtrans.serverKey'
            );

        Config::$isProduction =
            config(
                'midtrans.isProduction',
                false
            );

        Config::$isSanitized =
            true;

        Config::$is3ds =
            true;

        /*
        |--------------------------------------------------------------------------
        | CEK SERVER KEY
        |--------------------------------------------------------------------------
        */

        if (
            empty(
                Config::$serverKey
            )
        ) {

            return response()->json([

                'success' => false,

                'message' => 'Midtrans Server Key belum dikonfigurasi.',

            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | MIDTRANS ORDER ID
        |--------------------------------------------------------------------------
        */

        $orderId =
            'ORDER-'.
            now()->format('YmdHis').
            '-'.
            auth()->id().
            '-'.
            random_int(1000, 9999);

        /*
        |--------------------------------------------------------------------------
        | PARAMETER MIDTRANS
        |--------------------------------------------------------------------------
        */

        /*
        | Tentukan enabled_payments berdasarkan metode yang dipilih
        */

        $originalPaymentMethod = $request->payment_method;

        $enabledPayments = [];

        if ($originalPaymentMethod === 'dana') {
            $enabledPayments = ['dana'];
        } elseif ($originalPaymentMethod === 'qris') {
            $enabledPayments = ['other_qris'];
        }

        $params = [

            'transaction_details' => [

                'order_id' => $orderId,

                'gross_amount' => $grossAmount,
            ],

            'customer_details' => [

                'first_name' => auth()->user()->name,

                'email' => auth()->user()->email,
            ],

            'enabled_payments' => $enabledPayments,

            'callbacks' => [

                'finish' => route('pelanggan.beranda'),
            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | GENERATE SNAP TOKEN
        |--------------------------------------------------------------------------
        */

        try {

            $snapToken =
                Snap::getSnapToken(
                    $params
                );

        } catch (\Throwable $e) {

            return response()->json([

                'success' => false,

                'message' => 'Gagal membuat pembayaran Midtrans.',

                'error' => $e->getMessage(),

            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | BUAT TRANSAKSI DATABASE
        |--------------------------------------------------------------------------
        */

        $order =
            DB::transaction(
                function () use (

                    $items,
                    $grossAmount,
                    $orderId,
                    $paymentMethod,
                    $deliveryMethod,
                    $deliveryAddressId,
                    $deliveryFee
                ) {

                    /*
                    | Transaksi utama
                    */

                    $order =
                        Transaction::create([

                            'user_id' => auth()->id(),

                            /*
                            | PICKUP / DELIVERY
                            */
                            'delivery_method' => $deliveryMethod,

                            'delivery_address_id' => $deliveryAddressId,

                            'delivery_fee' => $deliveryFee,

                            'kode_transaksi' => $orderId,

                            'total_harga' => $grossAmount,

                            /*
                            | dana -> ewallet
                            */
                            'payment_method' => $paymentMethod,

                            'payment_status' => 'unpaid',

                            'status' => 'pending',

                            'transaction_date' => now(),
                        ]);

                    /*
                    | Detail transaksi
                    */

                    foreach (
                        $items as $item
                    ) {

                        $product =
                            $item['product'];

                        $qty =
                            $item['qty'];

                        $subtotal =
                            $product->harga *
                            $qty;

                        TransactionDetail::create([

                            'transaction_id' => $order->id,

                            'product_id' => $product->id,

                            'qty' => $qty,

                            'harga' => $product->harga,

                            'subtotal' => $subtotal,
                        ]);
                    }

                    /*
                    | Kurangi stok produk saat checkout untuk QRIS
                    |
                    | Webhook settlement QRIS dari Midtrans tidak selalu tiba,
                    | sehingga stok dikurangi di sini agar tidak terlewat.
                    */

                    if ($paymentMethod === 'qris') {

                        $this->deductStock($items);

                        $order->stock_deducted = true;
                        $order->save();
                    }

                    return $order;
                }
            );

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI ADMIN
        |--------------------------------------------------------------------------
        */

        $this->notifyAdmins($order);

        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'success' => true,

            'snap_token' => $snapToken,

            'order_id' => $orderId,

            'transaction_id' => $order->id,

            'gross_amount' => $grossAmount,

            'subtotal' => $subtotal,

            'delivery_method' => $deliveryMethod,

            'delivery_fee' => $deliveryFee,

            'delivery_address_id' => $deliveryAddressId,
        ]);
    }

    /**
     * =========================================================
     * MIDTRANS NOTIFICATION
     * =========================================================
     */
    public function notification(Request $request)
    {

        \Log::info('=== MIDTRANS TEST MASUK ===', [
            'data' => $request->all(),
            'time' => now()->toDateTimeString(),
        ]);

        Config::$serverKey = config('midtrans.serverKey');
        Config::$isProduction = config('midtrans.isProduction', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;

        try {

            // Ambil data langsung dari request Midtrans
            $orderId = $request->input('order_id');
            $transactionStatus = $request->input('transaction_status');
            $fraudStatus = $request->input('fraud_status');
            $paymentType = $request->input('payment_type');
            $statusCode = $request->input('status_code');
            $grossAmount = $request->input('gross_amount');
            $signatureKey = $request->input('signature_key');

            \Log::info('=== MIDTRANS PARSED ===', [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'payment_type' => $paymentType,
                'gross_amount' => $grossAmount,
            ]);

            /*
            |--------------------------------------------------------------------------
            | VERIFIKASI SIGNATURE KEY
            |--------------------------------------------------------------------------
            */

            $serverKey = config('midtrans.serverKey');

            if (! empty($signatureKey) && ! empty($serverKey)) {
                $expectedSignature = hash(
                    'sha512',
                    $orderId.$statusCode.$grossAmount.$serverKey
                );

                if ($signatureKey !== $expectedSignature) {
                    \Log::warning('MIDTRANS SIGNATURE TIDAK VALID', [
                        'order_id' => $orderId,
                        'expected' => $expectedSignature,
                        'received' => $signatureKey,
                    ]);

                    // Jika bukan sandbox/production strict, hanya log warning atau reject di production
                    if (config('midtrans.isProduction', false)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Signature tidak valid.',
                        ], 403);
                    }
                }
            }

            \Log::info('MIDTRANS NOTIFICATION', [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'payment_type' => $paymentType,
            ]);

            DB::beginTransaction();

            /*
            |--------------------------------------------------------------------------
            | CARI TRANSAKSI
            |--------------------------------------------------------------------------
            */

            $order = Transaction::where(
                'kode_transaksi',
                $orderId
            )
                ->lockForUpdate()
                ->first();

            if (! $order) {

                DB::rollBack();

                \Log::error('TRANSAKSI TIDAK DITEMUKAN', [
                    'order_id' => $orderId,
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Transaksi tidak ditemukan.',
                ], 404);
            }

            \Log::info('TRANSAKSI DITEMUKAN', [
                'id' => $order->id,
                'kode_transaksi' => $order->kode_transaksi,
                'payment_status_sebelum' => $order->payment_status,
                'status_sebelum' => $order->status,
            ]);

            /*
            |--------------------------------------------------------------------------
            | PEMBAYARAN BERHASIL
            |--------------------------------------------------------------------------
            */

            $paymentSuccess = false;

            if (
                $transactionStatus === 'capture' &&
                $fraudStatus === 'accept'
            ) {
                $paymentSuccess = true;
            }

            if ($transactionStatus === 'settlement') {
                $paymentSuccess = true;
            }

            /*
            |--------------------------------------------------------------------------
            | FALLBACK VERIFIKASI STATUS (KHUSUS SAAT PENDING)
            |--------------------------------------------------------------------------
            |
            | Untuk QRIS (terutama di sandbox via other_qris) dan Dana (ewallet),
            | notifikasi webhook kedua (settlement) kadang tidak sampai ke endpoint
            | sehingga status hanya pending. Di sini kita verifikasi ulang status
            | sebenarnya langsung ke Midtrans sebagai sumber kebenaran.
            |
            | Hanya aktif ketika status dari webhook masih "pending" dan belum
            | ditandai sukses, sehingga tidak mengganggu alur pembayaran lain
            | (COD) yang statusnya sudah jelas.
            |
            */

            if (
                ! $paymentSuccess
                && $transactionStatus === 'pending'
            ) {

                try {

                    $midtransStatus =
                        \Midtrans\Transaction::status($orderId);

                    $mtStatus =
                        $midtransStatus->transaction_status
                        ?? null;

                    $mtFraud =
                        $midtransStatus->fraud_status
                        ?? null;

                    if (
                        $mtStatus === 'settlement'
                        || (
                            $mtStatus === 'capture'
                            && $mtFraud === 'accept'
                        )
                    ) {
                        $paymentSuccess = true;
                    }

                    \Log::info('STATUS VERIFIKASI MIDTRANS', [
                        'order_id' => $orderId,
                        'webhook_status' => $transactionStatus,
                        'midtrans_status' => $mtStatus,
                        'midtrans_fraud' => $mtFraud,
                        'payment_success' => $paymentSuccess,
                    ]);

                } catch (\Throwable $verifyError) {

                    \Log::warning('STATUS VERIFIKASI MIDTRANS GAGAL', [
                        'order_id' => $orderId,
                        'message' => $verifyError->getMessage(),
                    ]);
                }
            }

            if ($paymentSuccess) {

                \Log::info('PEMBAYARAN BERHASIL', [
                    'order_id' => $orderId,
                ]);

                /*
                |--------------------------------------------------------------------------
                | HANYA KURANGI STOK JIKA BELUM PERNAH DIBAYAR
                |--------------------------------------------------------------------------
                */

                if ($order->payment_status !== 'paid') {

                    /*
                    |--------------------------------------------------------------------------
                    | KURANGI STOK HANYA JIKA BELUM DIKURANGI SAAT CHECKOUT
                    |--------------------------------------------------------------------------
                    |
                    | DANA dikurangi di sini (stock_deducted = false).
                    | COD/QRIS sudah dikurangi saat store(), jadi dibiarkan
                    | agar tidak terjadi pengurangan stok ganda.
                    |
                    */

                    if (! $order->stock_deducted) {

                        $details = TransactionDetail::where(
                            'transaction_id',
                            $order->id
                        )
                            ->lockForUpdate()
                            ->get();

                        \Log::info('DETAIL TRANSAKSI', [
                            'transaction_id' => $order->id,
                            'jumlah_detail' => $details->count(),
                        ]);

                        foreach ($details as $detail) {

                            \Log::info('DETAIL PRODUK', [
                                'product_id' => $detail->product_id,
                                'qty' => $detail->qty,
                            ]);

                            $product = Product::where('id', $detail->product_id)
                                ->lockForUpdate()
                                ->first();

                            if (! $product) {

                                throw new \Exception(
                                    "Produk ID {$detail->product_id} tidak ditemukan."
                                );
                            }

                            $qty = (int) $detail->qty;

                            if ($product->stok < $qty) {

                                throw new \Exception(
                                    "Stok produk ID {$detail->product_id} tidak mencukupi. ".
                                    "Stok: {$product->stok}, dibutuhkan: {$qty}"
                                );
                            }

                            \Log::info('STOK SEBELUM', [
                                'product_id' => $product->id,
                                'nama_produk' => $product->nama_produk,
                                'stok' => $product->stok,
                                'qty' => $qty,
                            ]);

                            $product->stok -= $qty;
                            $product->save();

                            \Log::info('STOK SESUDAH', [
                                'product_id' => $product->id,
                                'nama_produk' => $product->nama_produk,
                                'stok' => $product->stok,
                            ]);
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | TANDAI STOK SUDAH DIKURANGI
                        |--------------------------------------------------------------------------
                        |
                        | Wajib di-set agar saat pesanan dibatalkan (cancel) stok
                        | bisa dikembalikan. Sebelumnya flag tidak pernah di-update
                        | sehingga pembatalan pesanan Dana tidak mengembalikan stok.
                        |
                        */

                        $order->stock_deducted = true;

                    } else {

                        \Log::info('STOK SUDAH DIKURANGI SAAT CHECKOUT', [
                            'order_id' => $orderId,
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | UPDATE TRANSAKSI
                    |--------------------------------------------------------------------------
                    |
                    | Assignment langsung digunakan agar tidak tergantung
                    | pada $fillable model Transaction.
                    |
                    */

                    /*
                    |--------------------------------------------------------------------------
                    | STATUS SETELAH PEMBAYARAN BERHASIL
                    |--------------------------------------------------------------------------
                    |
                    | Dana (disimpan sebagai 'ewallet'):
                    |   - payment_status -> 'paid'
                    |   - status pesanan dibiarkan tetap 'pending' agar admin
                    |     yang menekan tombol proses secara manual.
                    |
                    | Metode lain (QRIS):
                    |   - payment_status -> 'paid'
                    |   - status langsung 'processed' seperti sebelumnya.
                    |
                    */

                    $order->payment_status = 'paid';

                    if ($order->payment_method !== 'ewallet') {
                        $order->status = 'processed';
                    }

                    $order->save();

                    /*
        |--------------------------------------------------------------------------
        | HAPUS ITEM CART SETELAH PEMBAYARAN BERHASIL
        |--------------------------------------------------------------------------
        */

                    $cart = Cart::where(
                        'user_id',
                        $order->user_id
                    )->first();

                    if ($cart) {

                        $cart->items()->delete();

                        \Log::info('ITEM CART BERHASIL DIHAPUS', [
                            'user_id' => $order->user_id,
                            'cart_id' => $cart->id,
                        ]);
                    }

                    \Log::info('STATUS TRANSAKSI BERHASIL DIUPDATE', [
                        'order_id' => $orderId,
                        'payment_status' => $order->payment_status,
                        'status' => $order->status,
                    ]);
                } else {

                    \Log::info('TRANSAKSI SUDAH PAID - STOK TIDAK DIKURANGI LAGI', [
                        'order_id' => $orderId,
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | PEMBAYARAN PENDING
            |
            | Status yang belum dipastikan sudah diverifikasi ulang ke Midtrans
            | pada blok FALLBACK di atas, lalu diproses di blok PEMBAYARAN BERHASIL.
            | Sampai di sini berarti transaksi memang benar masih pending.
            |--------------------------------------------------------------------------
            */

            elseif ($transactionStatus === 'pending') {

                $order->payment_status = 'unpaid';
                $order->status = 'pending';
                $order->save();

                \Log::info('PEMBAYARAN PENDING', [
                    'order_id' => $orderId,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | PEMBAYARAN GAGAL
            |--------------------------------------------------------------------------
            */

            elseif (
                in_array($transactionStatus, [
                    'deny',
                    'cancel',
                    'expire',
                ])
            ) {

                $order->payment_status = 'unpaid';
                $order->status = 'cancelled';
                $order->save();

                \Log::info('PEMBAYARAN GAGAL', [
                    'order_id' => $orderId,
                    'transaction_status' => $transactionStatus,
                ]);
            }

            DB::commit();

            \Log::info('MIDTRANS NOTIFICATION SELESAI', [
                'order_id' => $orderId,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Notification berhasil diproses.',
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            \Log::error('MIDTRANS NOTIFICATION ERROR', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }

    }
}
