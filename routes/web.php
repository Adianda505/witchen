<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Pelanggan\CartController;
use App\Http\Controllers\Pelanggan\ProductController as PelangganProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReturnController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Halaman utama → Login
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

// Dashboard umum
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Google Login
Route::get('/auth/google', [GoogleController::class, 'redirect'])
    ->name('google.redirect');

Route::get('/auth/google/callback', [GoogleController::class, 'callback'])
    ->name('google.callback');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    // Halaman profil
    Route::get('/profile', function () {
        $user = auth()->user();
        $addresses = $user->addresses()->latest()->get();

        return view('profile.show', compact('user', 'addresses'));
    })->name('profile.show');

    // Halaman edit profil
    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Update profil
    Route::patch('/profile/edit', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Hapus akun
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | CART
    |--------------------------------------------------------------------------
    */

    // Tambah produk ke cart
    Route::post('/cart/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    // Halaman cart
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    // Hapus item cart
    Route::delete('/cart/item/{id}', [CartController::class, 'remove'])
        ->name('cart.remove');

    /*
    |--------------------------------------------------------------------------
    | ADDRESS
    |--------------------------------------------------------------------------
    */

    // Daftar alamat
    Route::get('/addresses', [AddressController::class, 'index'])
        ->name('addresses.index');

    // Tambah alamat
    Route::post('/addresses', [AddressController::class, 'store'])
        ->name('addresses.store');

    // Perbarui alamat
    Route::put('/addresses/{address}', [AddressController::class, 'update'])
        ->name('addresses.update');

    // Jadikan alamat utama
    Route::patch('/addresses/{address}/default', [AddressController::class, 'setDefault'])
        ->name('addresses.default');

    // Hapus alamat
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])
        ->name('addresses.destroy');

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

Route::post('/midtrans/notification', [CheckoutController::class, 'notification'])
    ->name('midtrans.notification');
/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Dashboard admin realtime data
        Route::get('/dashboard/data', [DashboardController::class, 'data'])
            ->name('dashboard.data');

        // Dashboard admin unduh PDF
        Route::get('/dashboard/pdf', [DashboardController::class, 'pdf'])
            ->name('dashboard.pdf');

        // Notifikasi pesanan - tandai sudah dibaca
        Route::patch('/notifications/{notification}/read', [OrderController::class, 'markAsRead'])
            ->name('notifications.markAsRead');

        // Notifikasi pesanan - tandai semua sudah dibaca
        Route::patch('/notifications/mark-all-read', [OrderController::class, 'markAllAsRead'])
            ->name('notifications.markAllAsRead');

        // Route PDF
        Route::get('/admin/pesanan/pdf', [OrderController::class, 'pdf'])
            ->name('orders.pdf');

        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */

        Route::get('/products/pdf', [AdminProductController::class, 'pdf'])
            ->name('products.pdf');

        Route::resource('products', AdminProductController::class);

        /*
        |--------------------------------------------------------------------------
        | KATEGORI
        |--------------------------------------------------------------------------
        */

        Route::get('/categories/pdf', [AdminCategoryController::class, 'pdf'])
            ->name('categories.pdf');

        Route::resource('categories', AdminCategoryController::class);

        /*
        |--------------------------------------------------------------------------
        | STOK
        |--------------------------------------------------------------------------
        */

        Route::get('/stok/pdf', [StockController::class, 'pdf'])
            ->name('stok.pdf');

        Route::get('/stok', [StockController::class, 'index'])
            ->name('stok.index');

        Route::get('/stok/{product}/edit', [StockController::class, 'edit'])
            ->name('stok.edit');

        Route::patch('/stok/{product}', [StockController::class, 'update'])
            ->name('stok.update');

        /*
        |--------------------------------------------------------------------------
        | PESANAN
        |--------------------------------------------------------------------------
        */

        Route::get('/pesanan', [OrderController::class, 'adminIndex'])
            ->name('pesanan.index');

        Route::patch(
            '/admin/pesanan/{transaction}/status',
            [OrderController::class, 'updateStatus']
        )->name('pesanan.status');

        /*
        |--------------------------------------------------------------------------
        | RETURN
        |--------------------------------------------------------------------------
        */

        // Daftar pengajuan return
        Route::get('/return', [ReturnController::class, 'index'])
            ->name('returns.index');

        // Unduh data return dalam format PDF
        Route::get('/return/pdf', [ReturnController::class, 'pdf'])
            ->name('returns.pdf');

        // Keputusan return (setujui / tolak)
        Route::patch(
            '/return/{productReturn}/decision',
            [ReturnController::class, 'decision']
        )->name('returns.decision');
        /*
        |--------------------------------------------------------------------------
        | PELANGGAN
        |--------------------------------------------------------------------------
        */

        Route::get('/pelanggan/pdf', [PelangganController::class, 'pdf'])
            ->name('pelanggan.pdf');

        Route::get('/pelanggan', [PelangganController::class, 'index'])
            ->name('pelanggan.index');

        /*
        |--------------------------------------------------------------------------
        | CHAT ADMIN
        |--------------------------------------------------------------------------
        */

        // Daftar chat
        Route::get('/chat', [ChatController::class, 'adminIndex'])
            ->name('chat.index');

        // Detail room chat
        Route::get('/chat/{room}', [ChatController::class, 'adminShow'])
            ->name('chat.show');

        // Kirim pesan
        Route::post('/chat/{room}', [ChatController::class, 'store'])
            ->name('chat.store');
    });

/*
|--------------------------------------------------------------------------
| PELANGGAN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pelanggan'])
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | BERANDA
        |--------------------------------------------------------------------------
        */

        Route::get('/beranda', [PelangganProductController::class, 'index'])
            ->name('pelanggan.beranda');

        /*
        |--------------------------------------------------------------------------
        | PRODUCTS
        |--------------------------------------------------------------------------
        */

        // Daftar produk
        Route::get('/products', [PelangganProductController::class, 'index'])
            ->name('products.index');

        // Detail produk
        Route::get('/produk/{product}', [PelangganProductController::class, 'show'])
            ->name('pelanggan.produk.show');

        // Search produk
        Route::get('/search-product', [PelangganProductController::class, 'search'])
            ->name('products.search');

        /*
        |--------------------------------------------------------------------------
        | CART
        |--------------------------------------------------------------------------
        */

        // Tambah produk
        Route::post('/cart/{product}', [CartController::class, 'add'])
            ->name('cart.add');

        // Halaman cart
        Route::get('/cart', [CartController::class, 'index'])
            ->name('cart.index');

        // Hapus item
        Route::delete('/cart/item/{id}', [CartController::class, 'remove'])
            ->name('cart.remove');

        /*
        |--------------------------------------------------------------------------
        | CHECKOUT
        |--------------------------------------------------------------------------
        */

        // Checkout dari cart
        Route::get('/checkout', [CheckoutController::class, 'index'])
            ->name('checkout.index');

        Route::post('/checkout', [CheckoutController::class, 'store'])
            ->name('checkout.store');

        // Checkout langsung / Beli Sekarang
        Route::match(['get', 'post'], '/checkout/direct', [CheckoutController::class, 'directCheckout'])
            ->name('checkout.direct');

        /*
        |--------------------------------------------------------------------------
        | Midtrans Notification
        |--------------------------------------------------------------------------
        */

        /*
        |--------------------------------------------------------------------------
        | ORDERS
        |--------------------------------------------------------------------------
        */

        // Riwayat pesanan
        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        // Detail pesanan
        Route::get('/orders/{transaction}', [OrderController::class, 'show'])
            ->name('orders.show');

        // Cek status pembayaran (polling QRIS)
        Route::get('/orders/{transaction}/status', [OrderController::class, 'checkStatus'])
            ->name('orders.status');

        // Batalkan pesanan (pelanggan) selama admin belum memproses
        Route::patch('/orders/{transaction}/cancel', [OrderController::class, 'cancel'])
            ->name('orders.cancel');

        // Konfirmasi pesanan sudah diterima oleh pembeli
        Route::patch('/orders/{transaction}/received', [OrderController::class, 'confirmReceived'])
            ->name('orders.received');

        // Pengajuan return oleh pembeli
        Route::post('/orders/{transaction}/return', [ReturnController::class, 'store'])
            ->name('orders.return.store');

        // Konfirmasi produk pengganti sudah diterima (return ganti produk)
        Route::patch('/orders/{transaction}/return/received', [ReturnController::class, 'confirmReplacement'])
            ->name('orders.return.received');

        // Cetak struk / bukti pembayaran
        Route::get('/orders/{transaction}/receipt', [OrderController::class, 'receipt'])
            ->name('orders.receipt');

        /*
        |--------------------------------------------------------------------------
        | CHAT PELANGGAN
        |--------------------------------------------------------------------------
        */

        // Halaman chat
        Route::get('/pelanggan/chat', [ChatController::class, 'pelangganChat'])
            ->name('pelanggan.chat');

        // Kirim pesan
        Route::post('/pelanggan/chat/{room}', [ChatController::class, 'store'])
            ->name('pelanggan.chat.store');

        Route::patch('/notifications/{notification}/read', function ($notification) {

            $notif = auth()->user()
                ->notifications()
                ->where('id', $notification)
                ->firstOrFail();

            $notif->markAsRead();

            return back();

        })->name('notifications.markAsRead');

        Route::patch('/notifications/mark-all-read', function () {

            auth()->user()->unreadNotifications->markAsRead();

            return back();

        })->name('notifications.markAllAsRead');
    });

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
