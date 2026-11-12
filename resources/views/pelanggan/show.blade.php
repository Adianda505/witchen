<x-app-layout>
    <div class="bg-white dark:bg-slate-800 min-h-screen py-6 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
             x-data="{ 
                 qty: 1, 
                 maxStock: {{ $product->stok }}, 
                 unitPrice: {{ $product->harga }},
                 formatRupiah(amount) {
                     return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
                 },
                 inc() { 
                     if (this.qty < this.maxStock) { 
                         this.qty++; 
                         this.sync(); 
                     } 
                 },
                 dec() { 
                     if (this.qty > 1) { 
                         this.qty--; 
                         this.sync(); 
                     } 
                 },
                 validate() {
                     let val = parseInt(this.qty) || 1;
                     if (val < 1) val = 1;
                     if (val > this.maxStock) val = this.maxStock;
                     this.qty = val;
                     this.sync();
                 },
                 sync() {
                     const qInput = document.getElementById('qtyInput');
                     const cInput = document.getElementById('checkoutQty');
                     if (qInput) qInput.value = this.qty;
                     if (cInput) cInput.value = this.qty;
                 }
             }">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                {{-- Left Column: Gambar Produk --}}
                <div class="lg:col-span-5">
                    <div class="relative rounded-2xl overflow-hidden bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 group">
                        @if ($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}" 
                                 alt="{{ $product->nama_produk }}"
                                 class="w-full aspect-square object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                            <div class="w-full aspect-square flex flex-col items-center justify-center text-gray-400 dark:text-gray-500 gap-3 bg-white dark:bg-slate-800">
                                <svg class="w-16 h-16 stroke-1 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span class="text-sm font-medium text-gray-400 dark:text-gray-500">Tidak ada gambar</span>
                            </div>
                        @endif

                        {{-- Status Stock Badge --}}
                        <div class="absolute top-4 right-4">
                            @if ($product->stok > 0)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500 text-white shadow-sm">
                                    <span class="w-1.5 h-1.5 rounded-full bg-white dark:bg-slate-800 animate-pulse"></span>
                                    Tersedia ({{ $product->stok }})
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-500 text-white shadow-sm">
                                    Stok Habis
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Right Column: Detail & Aksi --}}
                <div class="lg:col-span-7 flex flex-col">

                    {{-- Kategori Pill --}}
                    <div class="mb-3">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-md text-xs font-semibold bg-orange-50 dark:bg-orange-950/40 text-orange-600 dark:text-orange-400 border border-orange-100 uppercase tracking-wider">
                            {{ $product->category->nama_kategori ?? 'Umum' }}
                        </span>
                    </div>

                    {{-- Nama Produk --}}
                    <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 dark:text-gray-100 tracking-tight leading-snug mb-4">
                        {{ $product->nama_produk }}
                    </h1>

                    {{-- Harga --}}
                    <div class="flex items-baseline gap-3 pb-6 border-b border-gray-100 dark:border-slate-800">
                        <span class="text-3xl sm:text-4xl font-extrabold text-orange-600 dark:text-orange-400 tracking-tight">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </span>
                        <span class="text-xs text-gray-400 dark:text-gray-500 font-medium">/ porsi</span>
                    </div>

                    {{-- Pengaturan Jumlah / Quantity --}}
                    @if ($product->stok > 0)
                        <div class="py-6 border-b border-gray-100 dark:border-slate-800">
                            <label class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-3">
                                Jumlah Pesanan
                            </label>
                            <div class="flex flex-wrap items-center gap-4 sm:gap-6">
                                {{-- Counter Box --}}
                                <div class="inline-flex items-center rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 p-1">
                                    <button type="button" 
                                            @click="dec()"
                                            :disabled="qty <= 1"
                                            :class="qty <= 1 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-100 dark:hover:bg-slate-700 hover:text-orange-600 dark:hover:text-orange-400'"
                                            class="w-9 h-9 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 transition font-bold text-lg">
                                        −
                                    </button>

                                    <input type="number" 
                                           x-model="qty" 
                                           @input="validate()"
                                           id="qty" 
                                           min="1" 
                                           max="{{ $product->stok }}" 
                                           class="w-14 text-center bg-transparent border-0 font-bold text-gray-900 dark:text-gray-100 focus:ring-0 text-base p-0">

                                    <button type="button" 
                                            @click="inc()"
                                            :disabled="qty >= maxStock"
                                            :class="qty >= maxStock ? 'opacity-40 cursor-not-allowed' : 'hover:bg-gray-100 dark:hover:bg-slate-700 hover:text-orange-600 dark:hover:text-orange-400'"
                                            class="w-9 h-9 rounded-lg flex items-center justify-center text-gray-600 dark:text-gray-300 transition font-bold text-lg">
                                        +
                                    </button>
                                </div>

                                {{-- Dynamic Subtotal Badge --}}
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    Subtotal: <span class="font-bold text-gray-900 dark:text-gray-100 text-base ml-1" x-text="formatRupiah(qty * unitPrice)"></span>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Tombol Aksi --}}
                    <div class="pt-6">
                        @if ($product->stok > 0)
                            <div class="flex flex-col sm:flex-row items-center gap-3">
                                {{-- Tambah Keranjang Form --}}
                                <form action="{{ route('cart.add', $product) }}" method="POST" class="w-full sm:w-1/2">
                                    @csrf
                                    <input type="hidden" name="qty" id="qtyInput" :value="qty">
                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center gap-2 border-2 border-orange-500 text-orange-600 dark:text-orange-400 hover:bg-orange-50 dark:hover:bg-orange-950/40 font-semibold py-3.5 px-6 rounded-xl transition duration-200 active:scale-[0.99]">
                                        <svg class="w-5 h-5 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        Tambah Keranjang
                                    </button>
                                </form>

                                {{-- Beli Sekarang Form --}}
                                <form action="{{ route('checkout.direct') }}" method="POST" class="w-full sm:w-1/2">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" id="checkoutQty" :value="qty">
                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center gap-2 bg-orange-500 hover:bg-orange-600 text-white font-semibold py-3.5 px-6 rounded-xl transition duration-200 active:scale-[0.99] shadow-md shadow-orange-500/20">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                        Beli Sekarang
                                    </button>
                                </form>
                            </div>
                        @else
                            <button type="button" disabled
                                    class="w-full bg-gray-100 dark:bg-slate-800 text-gray-400 dark:text-gray-500 font-semibold py-3.5 px-6 rounded-xl cursor-not-allowed text-center border border-gray-200 dark:border-slate-700">
                                Stok Produk Habis
                            </button>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Section Deskripsi --}}
            <div class="mt-12 pt-8 border-t border-gray-100 dark:border-slate-800">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                    </svg>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                        Deskripsi Produk
                    </h2>
                </div>

                <div class="text-gray-600 dark:text-gray-300 leading-relaxed text-sm sm:text-base whitespace-pre-line border-l-2 border-orange-500 pl-4 py-1">
                    {{ $product->deskripsi ?? 'Tidak ada deskripsi untuk produk ini.' }}
                </div>
            </div>

        </div>
    </div>
</x-app-layout>


