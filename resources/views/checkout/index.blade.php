<x-app-layout>

    <div class="min-h-screen bg-white dark:bg-slate-800 py-6 sm:py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- ========================================= --}}
            {{-- HEADER CHECKOUT --}}
            {{-- ========================================= --}}
            <div class="mb-6 sm:mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-gray-200 dark:border-slate-700/80 pb-5">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-gray-100 tracking-tight">
                        Checkout Pesanan
                    </h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Pilih metode pengambilan, alamat pengiriman, dan cara pembayaran
                    </p>
                </div>
                <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-gray-100 transition self-start sm:self-auto">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Keranjang
                </a>
            </div>

            @php
                $calculatedSubtotal = $isDirectCheckout 
                    ? ($product ? $product->harga * $qty : 0) 
                    : ($cart ? $cart->items->sum(fn($i) => ($i->product->harga ?? 0) * $i->qty) : 0);
            @endphp

            {{-- ========================================= --}}
            {{-- FORM CHECKOUT --}}
            {{-- ========================================= --}}
            <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                @csrf

                @if ($product)
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="qty" value="{{ $qty }}">
                @endif

                <input type="hidden" name="delivery_address_id" id="delivery_address_id" value="">

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                    {{-- LEFT COLUMN: OPTIONS --}}
                    <div class="lg:col-span-7 space-y-6">

                        {{-- 1. METODE PENGAMBILAN --}}
                        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 shadow-xs p-5 sm:p-6">
                            <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-slate-800">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 text-sm font-bold">1</span>
                                    <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100">
                                        Metode Pengambilan
                                    </h2>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                {{-- Pickup --}}
                                <label class="relative flex cursor-pointer rounded-xl border border-gray-200 dark:border-slate-700 p-4 transition-all duration-200 hover:border-orange-300 dark:hover:border-orange-700 has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50/30 has-[:checked]:ring-1 has-[:checked]:ring-orange-500">
                                    <input type="radio" name="delivery_method" value="pickup" id="delivery_pickup" class="peer sr-only" checked>
                                    <div class="flex items-start gap-3 w-full">
                                        <div class="p-2 rounded-lg bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 shrink-0 mt-0.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between">
                                                <span class="font-bold text-gray-900 dark:text-gray-100 text-sm">Ambil di Toko</span>
                                                <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md border border-emerald-200">Gratis</span>
                                            </div>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 leading-relaxed">
                                                Ambil pesanan langsung di outlet kami setelah diproses.
                                            </p>
                                        </div>
                                    </div>
                                </label>

                                {{-- Delivery --}}
                                <label class="relative flex cursor-pointer rounded-xl border border-gray-200 dark:border-slate-700 p-4 transition-all duration-200 hover:border-orange-300 dark:hover:border-orange-700 has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50/30 has-[:checked]:ring-1 has-[:checked]:ring-orange-500">
                                    <input type="radio" name="delivery_method" value="delivery" id="delivery_delivery" class="peer sr-only">
                                    <div class="flex items-start gap-3 w-full">
                                        <div class="p-2 rounded-lg bg-witchen-100 dark:bg-witchen-900 text-witchen-600 dark:text-witchen-400 shrink-0 mt-0.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H3a1 1 0 00-1 1v10h3m8 0h2m4 0h3v-5l-3-4h-4v9zm-9 3a2 2 0 100-4 2 2 0 000 4zm10 0a2 2 0 100-4 2 2 0 000 4z"/>
                                            </svg>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between">
                                                <span class="font-bold text-gray-900 dark:text-gray-100 text-sm">Pengiriman Kurir</span>
                                                <span class="text-xs font-semibold text-gray-700 dark:text-gray-200 bg-gray-100 dark:bg-slate-800 px-2 py-0.5 rounded-md border border-gray-200 dark:border-slate-700">Rp 10.000</span>
                                            </div>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 leading-relaxed">
                                                Dikirim langsung oleh kurir kami ke alamat Anda.
                                            </p>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            {{-- Pickup Info Box --}}
                            <div id="pickupInfo" class="mt-4 p-4 rounded-xl bg-orange-50 dark:bg-orange-950/40/60 border border-orange-200/80 flex items-start gap-3 text-xs text-orange-900 dark:text-orange-300">
                                <svg class="w-5 h-5 text-orange-600 dark:text-orange-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-gray-100">Informasi Pengambilan:</p>
                                    <p class="text-gray-600 dark:text-gray-300 mt-0.5">
                                        Pesanan dapat diambil di toko kami setelah status pesanan siap. Tunjukkan bukti transaksi saat pengambilan.
                                    </p>
                                </div>
                            </div>

                            {{-- Delivery Address Box --}}
                            <div id="deliveryInfo" class="hidden mt-4 pt-4 border-t border-gray-100 dark:border-slate-800">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Alamat Pengiriman</span>
                                    <button type="button" id="chooseAddressButton" class="inline-flex items-center gap-1 text-xs font-bold text-orange-600 dark:text-orange-400 hover:text-orange-700 dark:hover:text-orange-300 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                        Pilih Alamat
                                    </button>
                                </div>

                                {{-- Warning if no address --}}
                                <div id="addressWarning" class="p-3.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 text-xs text-amber-800 dark:text-amber-300 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-amber-600 dark:text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                        </svg>
                                        <span>Belum ada alamat pengiriman yang dipilih.</span>
                                    </div>
                                    <button type="button" onclick="document.getElementById('chooseAddressButton').click()" class="text-xs font-bold underline hover:no-underline shrink-0">
                                        Pilih Alamat
                                    </button>
                                </div>

                                {{-- Selected Address Content --}}
                                <div id="selectedAddressBox" class="hidden p-4 rounded-xl bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-700 text-xs">
                                    <div class="flex items-center gap-2 mb-1">
                                        <span id="selectedAddressLabel" class="font-bold text-gray-900 dark:text-gray-100 bg-white dark:bg-slate-800 px-2 py-0.5 rounded border border-gray-200 dark:border-slate-700"></span>
                                        <span id="selectedAddressRecipient" class="font-semibold text-gray-800 dark:text-gray-100"></span>
                                        <span class="text-gray-400 dark:text-gray-500">•</span>
                                        <span id="selectedAddressPhone" class="text-gray-600 dark:text-gray-300"></span>
                                    </div>
                                    <p id="selectedAddressText" class="text-gray-600 dark:text-gray-300 mt-1 leading-relaxed"></p>
                                </div>
                            </div>
                        </div>

                        {{-- 2. METODE PEMBAYARAN --}}
                        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 shadow-xs p-5 sm:p-6">
                            <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-100 dark:border-slate-800">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 text-sm font-bold">2</span>
                                    <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100">
                                        Metode Pembayaran
                                    </h2>
                                </div>
                            </div>

                            <div class="space-y-3">
                                {{-- DANA --}}
                                <label class="relative flex items-center gap-3.5 p-4 rounded-xl border border-gray-200 dark:border-slate-700 cursor-pointer transition-all duration-200 hover:border-orange-300 dark:hover:border-orange-700 has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50/30 has-[:checked]:ring-1 has-[:checked]:ring-orange-500">
                                    <input type="radio" name="payment_method" value="dana" required class="peer sr-only">
                                    <div class="w-12 h-10 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-1 flex items-center justify-center shrink-0">
                                        <img src="https://static.vecteezy.com/system/resources/previews/028/766/356/original/dana-payment-icon-symbol-free-png.png" alt="DANA" class="max-h-full max-w-full object-contain">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-gray-900 dark:text-gray-100 text-sm">DANA</span>
                                            <span class="text-[10px] font-semibold text-witchen-700 dark:text-witchen-300 bg-witchen-50 dark:bg-witchen-950 px-1.5 py-0.5 rounded border border-witchen-100 dark:border-witchen-900">E-Wallet</span>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Bayar praktis via aplikasi dompet digital DANA</p>
                                    </div>
                                    <div class="w-5 h-5 rounded-full border border-gray-300 dark:border-slate-600 flex items-center justify-center peer-checked:border-orange-500 peer-checked:bg-orange-500 shrink-0">
                                        <div class="w-2 h-2 rounded-full bg-white dark:bg-slate-800"></div>
                                    </div>
                                </label>

                                {{-- COD --}}
                                <label class="relative flex items-center gap-3.5 p-4 rounded-xl border border-gray-200 dark:border-slate-700 cursor-pointer transition-all duration-200 hover:border-orange-300 dark:hover:border-orange-700 has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50/30 has-[:checked]:ring-1 has-[:checked]:ring-orange-500">
                                    <input type="radio" name="payment_method" value="cod" id="payment_cod" class="peer sr-only">
                                    <div class="w-12 h-10 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-1 flex items-center justify-center shrink-0">
                                        <img src="{{ asset('image/COD.jpg') }}" class="max-h-full max-w-full object-contain">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-gray-900 dark:text-gray-100 text-sm">Cash on Delivery</span>
                                            <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded border border-emerald-100">Bayar di Tempat</span>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Bayar tunai secara langsung saat pesanan tiba</p>
                                    </div>
                                    <div class="w-5 h-5 rounded-full border border-gray-300 dark:border-slate-600 flex items-center justify-center peer-checked:border-orange-500 peer-checked:bg-orange-500 shrink-0">
                                        <div class="w-2 h-2 rounded-full bg-white dark:bg-slate-800"></div>
                                    </div>
                                </label>

                                {{-- QRIS --}}
                                <label class="relative flex items-center gap-3.5 p-4 rounded-xl border border-gray-200 dark:border-slate-700 cursor-pointer transition-all duration-200 hover:border-orange-300 dark:hover:border-orange-700 has-[:checked]:border-orange-500 has-[:checked]:bg-orange-50/30 has-[:checked]:ring-1 has-[:checked]:ring-orange-500">
                                    <input type="radio" name="payment_method" value="qris" id="payment-qris" class="peer sr-only">
                                    <div class="w-12 h-10 rounded-lg border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-1 flex items-center justify-center shrink-0">
                                        <img src="https://images.seeklogo.com/logo-png/39/2/quick-response-code-indonesia-standard-qris-logo-png_seeklogo-391791.png" alt="QRIS" class="max-h-full max-w-full object-contain">
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="font-bold text-gray-900 dark:text-gray-100 text-sm">QRIS Standard</span>
                                            <span class="text-[10px] font-semibold text-purple-700 bg-purple-50 px-1.5 py-0.5 rounded border border-purple-100">Semua Aplikasi</span>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Scan via GoPay, OVO, ShopeePay, BCA & Mobile Banking</p>
                                    </div>
                                    <div class="w-5 h-5 rounded-full border border-gray-300 dark:border-slate-600 flex items-center justify-center peer-checked:border-orange-500 peer-checked:bg-orange-500 shrink-0">
                                        <div class="w-2 h-2 rounded-full bg-white dark:bg-slate-800"></div>
                                    </div>
                                </label>

                                {{-- QRIS Container --}}
                                <div id="qris-container" class="hidden p-4 rounded-xl bg-purple-50/50 border border-purple-100 text-center text-xs">
                                    <p class="font-semibold text-purple-900">Pembayaran via QRIS Standard</p>
                                    <p class="text-purple-700 mt-1">Kode QR pembayaran akan ditampilkan secara otomatis melalui jendela pembayaran Midtrans setelah Anda menekan tombol bayar.</p>
                                    <div id="qris-loading" class="hidden py-3">
                                        <div class="animate-spin rounded-full h-6 w-6 border-2 border-purple-600 border-t-transparent mx-auto"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- RIGHT COLUMN: ORDER SUMMARY --}}
                    <div class="lg:col-span-5">
                        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-200 dark:border-slate-700 shadow-xs p-5 sm:p-6 sticky top-6">
                            <h2 class="text-base sm:text-lg font-bold text-gray-900 dark:text-gray-100 pb-3 border-b border-gray-100 dark:border-slate-800">
                                Ringkasan Pesanan
                            </h2>

                            {{-- Product Items --}}
                            <div class="divide-y divide-gray-100 dark:divide-slate-800 max-h-64 overflow-y-auto my-3 pr-1">
                                @if ($isDirectCheckout && $product)
                                    <div class="py-3 flex items-center gap-3">
                                        @if ($product->gambar)
                                            <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama_produk }}" class="w-12 h-12 rounded-lg object-cover border border-gray-100 dark:border-slate-800 shrink-0">
                                        @else
                                            <div class="w-12 h-12 rounded-lg bg-gray-100 dark:bg-slate-800 flex items-center justify-center text-gray-400 dark:text-gray-500 text-[10px] shrink-0 font-medium">No Img</div>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-gray-900 dark:text-gray-100 truncate">{{ $product->nama_produk }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $qty }} x Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                                        </div>
                                        <span class="text-xs font-bold text-gray-900 dark:text-gray-100 shrink-0">
                                            Rp {{ number_format($product->harga * $qty, 0, ',', '.') }}
                                        </span>
                                    </div>
                                @elseif ($cart && $cart->items->isNotEmpty())
                                    @foreach ($cart->items as $item)
                                        @if ($item->product)
                                            <div class="py-3 flex items-center gap-3">
                                                @if ($item->product->gambar)
                                                    <img src="{{ asset('storage/' . $item->product->gambar) }}" alt="{{ $item->product->nama_produk }}" class="w-12 h-12 rounded-lg object-cover border border-gray-100 dark:border-slate-800 shrink-0">
                                                @else
                                                    <div class="w-12 h-12 rounded-lg bg-gray-100 dark:bg-slate-800 flex items-center justify-center text-gray-400 dark:text-gray-500 text-[10px] shrink-0 font-medium">No Img</div>
                                                @endif
                                                <div class="flex-1 min-w-0">
                                                    <p class="text-xs font-bold text-gray-900 dark:text-gray-100 truncate">{{ $item->product->nama_produk }}</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $item->qty }} x Rp {{ number_format($item->product->harga, 0, ',', '.') }}</p>
                                                </div>
                                                <span class="text-xs font-bold text-gray-900 dark:text-gray-100 shrink-0">
                                                    Rp {{ number_format($item->product->harga * $item->qty, 0, ',', '.') }}
                                                </span>
                                            </div>
                                        @endif
                                    @endforeach
                                @endif
                            </div>

                            {{-- Price Calculation --}}
                            <div class="pt-3 border-t border-gray-100 dark:border-slate-800 space-y-2 text-xs">
                                <div class="flex justify-between text-gray-600 dark:text-gray-300">
                                    <span>Subtotal Produk</span>
                                    <span class="font-medium text-gray-900 dark:text-gray-100">Rp {{ number_format($calculatedSubtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between text-gray-600 dark:text-gray-300">
                                    <span>Biaya Pengiriman</span>
                                    <span id="summaryDeliveryFee" class="font-medium text-gray-900 dark:text-gray-100">Rp 0</span>
                                </div>

                                <div class="pt-3 border-t border-gray-200 dark:border-slate-700 flex justify-between items-baseline">
                                    <span class="text-sm font-bold text-gray-900 dark:text-gray-100">Total Pembayaran</span>
                                    <span id="summaryGrandTotal" class="text-lg font-extrabold text-orange-600 dark:text-orange-400">
                                        Rp {{ number_format($calculatedSubtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Action Button --}}
                            <div class="mt-5">
                                <button type="submit" id="payButton" class="w-full py-3.5 px-4 bg-orange-600 hover:bg-orange-700 active:scale-[0.99] text-white font-bold text-sm rounded-xl transition duration-200 shadow-sm flex items-center justify-center gap-2">
                                    <span id="payButtonText" class="flex items-center gap-2">
                                        Buat Pesanan & Bayar
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                        </svg>
                                    </span>
                                    <span id="payButtonLoading" class="hidden items-center justify-center gap-2">
                                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                        </svg>
                                        Memproses Pesanan...
                                    </span>
                                </button>

                                <div class="flex items-center justify-center gap-1.5 mt-3 text-[11px] text-gray-400 dark:text-gray-500">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zM8 11V7a4 4 0 118 0v4"/>
                                    </svg>
                                    <span>Transaksi Terenkripsi & Aman</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </form>

        </div>
    </div>


    {{-- ========================================= --}}
    {{-- MODAL PILIH ALAMAT --}}
    {{-- ========================================= --}}
    <div id="addressPanel" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4">
        <div id="addressOverlay" class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs"></div>

        <div class="relative w-full max-w-lg bg-white dark:bg-slate-800 rounded-2xl shadow-xl overflow-hidden z-10 border border-gray-100 dark:border-slate-800">
            {{-- Header --}}
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-slate-800">
                <h3 class="text-base font-bold text-gray-900 dark:text-gray-100">
                    Pilih Alamat Pengiriman
                </h3>
                <button type="button" id="closeAddressPanel" class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-slate-800 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:bg-gray-200 transition text-sm">
                    ✕
                </button>
            </div>

            {{-- Content --}}
            <div class="p-6 max-h-[60vh] overflow-y-auto space-y-3">
                @forelse($addresses ?? [] as $address)
                    <label class="block cursor-pointer">
                        <input type="radio" name="selected_address" value="{{ $address->id }}" class="peer sr-only"
                            data-label="{{ $address->label ?? 'Alamat' }}"
                            data-recipient="{{ $address->recipient_name }}"
                            data-phone="{{ $address->phone }}"
                            data-address="{{ $address->address }}"
                            {{ $address->is_default ? 'checked' : '' }}>

                        <div class="p-4 rounded-xl border border-gray-200 dark:border-slate-700 peer-checked:border-orange-500 peer-checked:bg-orange-50/40 hover:border-orange-300 dark:hover:border-orange-700 transition text-xs">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-gray-900 dark:text-gray-100 text-sm">{{ $address->label ?? 'Alamat' }}</span>
                                        @if ($address->is_default)
                                            <span class="text-[10px] px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">Utama</span>
                                        @endif
                                    </div>
                                    <p class="font-semibold text-gray-800 dark:text-gray-100 mt-1">{{ $address->recipient_name }} ({{ $address->phone }})</p>
                                    <p class="text-gray-600 dark:text-gray-300 mt-1 leading-relaxed">{{ $address->address }}</p>
                                </div>
                                <div class="w-5 h-5 rounded-full border border-gray-300 dark:border-slate-600 flex items-center justify-center peer-checked:border-orange-500 peer-checked:bg-orange-500 shrink-0">
                                    <div class="w-2 h-2 rounded-full bg-white dark:bg-slate-800"></div>
                                </div>
                            </div>
                        </div>
                    </label>
                @empty
                    <div class="text-center py-8 text-xs text-gray-500 dark:text-gray-400">
                        <p class="font-semibold text-gray-700 dark:text-gray-200">Belum ada alamat tersimpan.</p>
                        <p class="mt-1">Tambahkan alamat baru untuk pengiriman pesanan.</p>
                    </div>
                @endforelse

                <!-- <button type="button" id="addAddressButton" class="w-full mt-3 flex items-center justify-center gap-2 p-3 rounded-xl border-2 border-dashed border-gray-200 dark:border-slate-700 text-xs font-semibold text-orange-600 dark:text-orange-400 hover:bg-orange-50 dark:hover:bg-orange-950/40 hover:border-orange-300 dark:hover:border-orange-700 transition">
                    + Tambah Alamat Baru
                </button> -->
            </div>

            {{-- Footer --}}
            <div class="px-6 py-4 border-t border-gray-100 dark:border-slate-800 bg-gray-50 dark:bg-slate-900/50 dark:bg-slate-900/50 flex justify-end gap-2">
                <button type="button" id="confirmAddress" class="w-full py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white font-semibold text-xs transition">
                    Gunakan Alamat Ini
                </button>
            </div>
        </div>
    </div>


    {{-- ========================================= --}}
    {{-- FORM TAMBAH ALAMAT --}}
    {{-- ========================================= --}}
    <div id="addAddressPanel" class="fixed inset-0 z-[60] hidden flex items-center justify-center p-4">
        <div id="addAddressOverlay" class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs"></div>

        <div class="relative w-full max-w-md bg-white dark:bg-slate-800 rounded-2xl shadow-xl overflow-hidden z-10 border border-gray-100 dark:border-slate-800">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100 dark:border-slate-800">
                <h3 class="text-base font-bold text-gray-900 dark:text-gray-100">
                    Tambah Alamat Baru
                </h3>
                <button type="button" id="closeAddAddress" class="w-8 h-8 rounded-lg bg-gray-100 dark:bg-slate-800 flex items-center justify-center text-gray-500 dark:text-gray-400 hover:bg-gray-200 transition text-sm">
                    ✕
                </button>
            </div>

            <form action="{{ route('addresses.store') }}" method="POST" class="p-6 space-y-4 text-xs">
                @csrf

                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">Label Alamat</label>
                    <input type="text" name="label" placeholder="Rumah / Kantor / Kos" class="w-full rounded-lg border-gray-300 dark:border-slate-600 focus:border-orange-500 focus:ring-orange-500 text-xs">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">Nama Penerima</label>
                    <input type="text" name="recipient_name" value="{{ auth()->user()->name }}" required class="w-full rounded-lg border-gray-300 dark:border-slate-600 focus:border-orange-500 focus:ring-orange-500 text-xs">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">Nomor Telepon</label>
                    <input type="text" name="phone" required class="w-full rounded-lg border-gray-300 dark:border-slate-600 focus:border-orange-500 focus:ring-orange-500 text-xs">
                </div>

                <div>
                    <label class="block font-semibold text-gray-700 dark:text-gray-200 mb-1">Alamat Lengkap</label>
                    <textarea name="address" rows="3" required placeholder="Nama jalan, nomor rumah, RT/RW, kecamatan..." class="w-full rounded-lg border-gray-300 dark:border-slate-600 focus:border-orange-500 focus:ring-orange-500 text-xs"></textarea>
                </div>

                <button type="submit" class="w-full py-3 rounded-xl bg-orange-600 hover:bg-orange-700 text-white font-semibold text-xs transition mt-2">
                    Simpan Alamat
                </button>
            </form>
        </div>
    </div>


    {{-- ========================================= --}}
    {{-- POPUP PESANAN BERHASIL --}}
    {{-- ========================================= --}}
    <div id="orderSuccessModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs"></div>

        <div id="orderSuccessCard" class="relative w-full max-w-sm bg-white dark:bg-slate-800 rounded-2xl shadow-xl p-6 text-center transform scale-95 opacity-0 transition-all duration-300 z-10 border border-gray-100 dark:border-slate-800">
            <div class="mx-auto mb-4 flex items-center justify-center w-12 h-12 rounded-full bg-emerald-100 text-emerald-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Pesanan Berhasil!</h3>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                Pesanan Anda telah berhasil diproses. Terima kasih!
            </p>

            <button type="button" id="continuePaymentButton" class="w-full mt-5 py-3 bg-orange-600 hover:bg-orange-700 text-white rounded-xl text-xs font-semibold transition">
                Kembali ke Beranda
            </button>
        </div>
    </div>


    {{-- ========================================= --}}
    {{-- MIDTRANS SNAP --}}
    {{-- ========================================= --}}
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.clientKey') }}"></script>


    {{-- ========================================= --}}
    {{-- JAVASCRIPT --}}
    {{-- ========================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('checkoutForm');
            const payButton = document.getElementById('payButton');
            const payButtonText = document.getElementById('payButtonText');
            const payButtonLoading = document.getElementById('payButtonLoading');

            const pickupRadio = document.getElementById('delivery_pickup');
            const deliveryRadio = document.getElementById('delivery_delivery');
            const pickupInfo = document.getElementById('pickupInfo');
            const deliveryInfo = document.getElementById('deliveryInfo');

            const chooseAddressButton = document.getElementById('chooseAddressButton');
            const addressPanel = document.getElementById('addressPanel');
            const addressOverlay = document.getElementById('addressOverlay');
            const closeAddressPanel = document.getElementById('closeAddressPanel');
            const confirmAddress = document.getElementById('confirmAddress');
            const deliveryAddressInput = document.getElementById('delivery_address_id');
            const selectedAddressBox = document.getElementById('selectedAddressBox');
            const addressWarning = document.getElementById('addressWarning');

            const addAddressButton = document.getElementById('addAddressButton');
            const addAddressPanel = document.getElementById('addAddressPanel');
            const addAddressOverlay = document.getElementById('addAddressOverlay');
            const closeAddAddress = document.getElementById('closeAddAddress');

            const modal = document.getElementById('orderSuccessModal');
            const card = document.getElementById('orderSuccessCard');
            const continueButton = document.getElementById('continuePaymentButton');

            const qrisContainer = document.getElementById('qris-container');

            const subtotalValue = {{ (int) $calculatedSubtotal }};
            const summaryDeliveryFee = document.getElementById('summaryDeliveryFee');
            const summaryGrandTotal = document.getElementById('summaryGrandTotal');

            function formatRupiah(amount) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
            }

            function updateDeliveryMethod() {
                let fee = 0;
                if (pickupRadio?.checked) {
                    pickupInfo?.classList.remove('hidden');
                    deliveryInfo?.classList.add('hidden');
                    if (deliveryAddressInput) {
                        deliveryAddressInput.value = '';
                    }
                    fee = 0;
                } else if (deliveryRadio?.checked) {
                    pickupInfo?.classList.add('hidden');
                    deliveryInfo?.classList.remove('hidden');
                    if (!deliveryAddressInput || !deliveryAddressInput.value) {
                        addressWarning?.classList.remove('hidden');
                    } else {
                        addressWarning?.classList.add('hidden');
                    }
                    fee = 10000;
                }

                if (summaryDeliveryFee) {
                    summaryDeliveryFee.textContent = formatRupiah(fee);
                }
                if (summaryGrandTotal) {
                    summaryGrandTotal.textContent = formatRupiah(subtotalValue + fee);
                }
            }

            pickupRadio?.addEventListener('change', updateDeliveryMethod);
            deliveryRadio?.addEventListener('change', updateDeliveryMethod);

            // Payment Radio toggle for QRIS info
            document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    if (this.value === 'qris') {
                        qrisContainer?.classList.remove('hidden');
                    } else {
                        qrisContainer?.classList.add('hidden');
                    }
                });
            });

            // Address Panel Controls
            chooseAddressButton?.addEventListener('click', function() {
                addressPanel?.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            });

            function closeAddress() {
                addressPanel?.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            closeAddressPanel?.addEventListener('click', closeAddress);
            addressOverlay?.addEventListener('click', closeAddress);

            confirmAddress?.addEventListener('click', function() {
                const selectedAddress = document.querySelector('input[name="selected_address"]:checked');
                if (!selectedAddress) {
                    alert('Silakan pilih alamat pengiriman terlebih dahulu.');
                    return;
                }

                if (deliveryAddressInput) {
                    deliveryAddressInput.value = selectedAddress.value;
                }

                const label = selectedAddress.dataset.label;
                const recipient = selectedAddress.dataset.recipient;
                const phone = selectedAddress.dataset.phone;
                const address = selectedAddress.dataset.address;

                const selectedAddressLabel = document.getElementById('selectedAddressLabel');
                const selectedAddressRecipient = document.getElementById('selectedAddressRecipient');
                const selectedAddressPhone = document.getElementById('selectedAddressPhone');
                const selectedAddressText = document.getElementById('selectedAddressText');

                if (selectedAddressLabel) selectedAddressLabel.textContent = label;
                if (selectedAddressRecipient) selectedAddressRecipient.textContent = recipient;
                if (selectedAddressPhone) selectedAddressPhone.textContent = phone;
                if (selectedAddressText) selectedAddressText.textContent = address;

                selectedAddressBox?.classList.remove('hidden');
                addressWarning?.classList.add('hidden');

                closeAddress();
            });

            // Add Address Controls
            addAddressButton?.addEventListener('click', function() {
                addAddressPanel?.classList.remove('hidden');
            });

            function closeAddAddressPanel() {
                addAddressPanel?.classList.add('hidden');
            }

            closeAddAddress?.addEventListener('click', closeAddAddressPanel);
            addAddressOverlay?.addEventListener('click', closeAddAddressPanel);

            // Form Submit
            form?.addEventListener('submit', async function(e) {
                e.preventDefault();

                const deliveryMethod = document.querySelector('input[name="delivery_method"]:checked');
                if (!deliveryMethod) {
                    alert('Silakan pilih metode pengambilan.');
                    return;
                }

                if (deliveryMethod.value === 'delivery' && (!deliveryAddressInput || !deliveryAddressInput.value)) {
                    alert('Silakan pilih alamat pengiriman terlebih dahulu.');
                    chooseAddressButton?.click();
                    return;
                }

                const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
                if (!paymentMethod) {
                    alert('Silakan pilih metode pembayaran terlebih dahulu.');
                    return;
                }

                showLoading();

                try {
                    const formData = new FormData(form);
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || 'Gagal memproses pesanan.');
                    }

                    if (paymentMethod.value === 'cod') {
                        hideLoading();
                        showOrderSuccessPopup();
                        return;
                    }

                    if (paymentMethod.value === 'dana' || paymentMethod.value === 'qris') {
                        if (!data.snap_token) {
                            throw new Error('Snap Token Midtrans tidak ditemukan.');
                        }

                        hideLoading();

                        if (typeof window.snap === 'undefined') {
                            throw new Error('Midtrans Snap belum berhasil dimuat.');
                        }

                        const isQris = paymentMethod.value === 'qris';

                        window.snap.pay(data.snap_token, {
                            onSuccess: function(result) {
                                showOrderSuccessPopup();
                            },
                            onPending: function(result) {
                                if (isQris) {
                                    pollQrisStatus(data.transaction_id);
                                } else {
                                    alert('Pembayaran sedang diproses. Silakan cek status pesanan Anda.');
                                    window.location.href = "{{ route('pelanggan.beranda') }}";
                                }
                            },
                            onError: function(result) {
                                alert('Pembayaran gagal. Silakan coba lagi.');
                                hideLoading();
                            },
                            onClose: function() {
                                if (isQris) {
                                    pollQrisStatus(data.transaction_id);
                                } else {
                                    hideLoading();
                                }
                            }
                        });
                    }
                } catch (error) {
                    hideLoading();
                    alert(error.message || 'Terjadi kesalahan saat memproses pesanan.');
                }
            });

            function showLoading() {
                if (payButton) {
                    payButton.disabled = true;
                    payButton.classList.add('opacity-70', 'cursor-not-allowed');
                }
                if (payButtonText) payButtonText.classList.add('hidden');
                if (payButtonLoading) {
                    payButtonLoading.classList.remove('hidden');
                    payButtonLoading.classList.add('flex');
                }
            }

            function hideLoading() {
                if (payButton) {
                    payButton.disabled = false;
                    payButton.classList.remove('opacity-70', 'cursor-not-allowed');
                }
                if (payButtonText) payButtonText.classList.remove('hidden');
                if (payButtonLoading) {
                    payButtonLoading.classList.add('hidden');
                    payButtonLoading.classList.remove('flex');
                }
            }

            function showOrderSuccessPopup() {
                if (!modal || !card) return;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                setTimeout(function() {
                    card.classList.remove('scale-95', 'opacity-0');
                    card.classList.add('scale-100', 'opacity-100');
                }, 50);
            }

            function pollQrisStatus(transactionId, attempt = 0) {
                const maxAttempts = 24; // 24 x 5 detik = 2 menit
                if (attempt >= maxAttempts) {
                    hideLoading();
                    alert('Pembayaran masih diproses. Silakan cek status pesanan Anda.');
                    window.location.href = "{{ route('pelanggan.beranda') }}";
                    return;
                }

                fetch('/orders/' + transactionId + '/status', {
                    headers: { 'Accept': 'application/json' }
                })
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    if (data.payment_status === 'paid') {
                        hideLoading();
                        showOrderSuccessPopup();
                        return;
                    }
                    if (data.status === 'cancelled') {
                        hideLoading();
                        alert('Pembayaran dibatalkan atau kedaluwarsa.');
                        return;
                    }
                    setTimeout(function() {
                        pollQrisStatus(transactionId, attempt + 1);
                    }, 5000);
                })
                .catch(function() {
                    setTimeout(function() {
                        pollQrisStatus(transactionId, attempt + 1);
                    }, 5000);
                });
            }

            continueButton?.addEventListener('click', function() {
                window.location.href = "{{ route('pelanggan.beranda') }}";
            });

            // Init
            updateDeliveryMethod();
        });
    </script>

</x-app-layout>