<x-app-layout>

    <div class="min-h-screen bg-gray-50 dark:bg-slate-900 py-8">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="mb-7">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-gray-100">
                    Keranjang Belanja
                </h1>

                <p class="mt-1 text-gray-500 dark:text-gray-400">
                    Periksa kembali produk yang ingin kamu pesan
                </p>
            </div>


            <div class="grid grid-cols-1 lg:grid-cols-3 gap-7">


                <!-- ================================================= -->
                <!-- DAFTAR PRODUK -->
                <!-- ================================================= -->

                <div class="lg:col-span-2">

                    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800 overflow-hidden">


                        <!-- Header Cart -->
                        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100 dark:border-slate-800">

                            <label class="flex items-center gap-3 cursor-pointer select-none">

                                <input
                                    type="checkbox"
                                    id="checkAll"
                                    class="w-5 h-5 rounded-md border-gray-300 dark:border-slate-600 text-slate-900 dark:text-slate-100 focus:ring-slate-500 cursor-pointer">

                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-gray-100">
                                        Pilih Semua
                                    </p>

                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        Pilih produk yang ingin dibeli
                                    </p>
                                </div>

                            </label>


                            <div class="px-3 py-1.5 bg-gray-100 dark:bg-slate-800 rounded-full">

                                <span class="text-sm font-medium text-gray-600 dark:text-gray-300">
                                    {{ $cart->items->count() }} Produk
                                </span>

                            </div>

                        </div>



                        <!-- Produk -->
                        @forelse ($cart->items as $item)

                            <div
                                class="group flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-5 p-5 sm:p-6 border-b border-gray-100 dark:border-slate-800 last:border-b-0 hover:bg-gray-50 dark:hover:bg-slate-800/70 transition duration-200">


                                <!-- Checkbox -->
                                <div class="flex-shrink-0">

                                    <input
                                        type="checkbox"
                                        class="item-checkbox w-5 h-5 text-slate-900 dark:text-slate-100 border-gray-300 dark:border-slate-600 rounded-md focus:ring-slate-500 cursor-pointer"
                                        data-harga="{{ $item->harga * $item->qty }}">

                                </div>



                                <!-- Gambar -->
                                <div class="flex-shrink-0">

                                    <div class="relative">

                                        <img
                                            src="{{ asset('storage/' . $item->product->gambar) }}"
                                            alt="{{ $item->product->nama_produk }}"
                                            class="w-24 h-24 sm:w-28 sm:h-28 object-cover rounded-2xl border border-gray-100 dark:border-slate-800 shadow-sm">

                                    </div>

                                </div>



                                <!-- Informasi -->
                                <div class="flex-1 min-w-0">

                                    <h3 class="font-bold text-gray-900 dark:text-gray-100 text-lg truncate">
                                        {{ $item->product->nama_produk }}
                                    </h3>


                                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                                        Produk UMKM Witchen
                                    </p>


                                    <div class="flex flex-wrap items-center gap-3 mt-3">

                                        <span class="font-bold text-gray-900 dark:text-gray-100">
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </span>


                                        <span class="text-gray-300 dark:text-gray-600">
                                            •
                                        </span>


                                        <span class="text-sm text-gray-500 dark:text-gray-400">
                                            Jumlah
                                            <span class="font-semibold text-gray-700 dark:text-gray-200">
                                                {{ $item->qty }}
                                            </span>
                                        </span>

                                    </div>

                                </div>



                                <!-- Subtotal -->
                                <div class="sm:text-right flex-shrink-0">

                                    <p class="text-xs text-gray-400 dark:text-gray-500 uppercase tracking-wide mb-1">
                                        Subtotal
                                    </p>

                                    <p class="font-bold text-lg text-gray-900 dark:text-gray-100">
                                        Rp {{ number_format($item->harga * $item->qty, 0, ',', '.') }}
                                    </p>

                                </div>



                                <!-- Hapus -->
                                <div class="flex-shrink-0">

                                    <form
                                        action="{{ route('cart.remove', $item->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini dari keranjang?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            title="Hapus produk"
                                            class="w-10 h-10 flex items-center justify-center rounded-xl text-gray-400 dark:text-gray-500 hover:text-red-500 dark:hover:text-red-400 hover:bg-red-50 dark:hover:bg-red-950/40 border border-transparent hover:border-red-100 dark:hover:border-red-900 transition duration-200">

                                            <svg
                                                class="w-5 h-5"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3m-4 0h14" />

                                            </svg>

                                        </button>

                                    </form>

                                </div>

                            </div>

                        @empty

                            <!-- Empty Cart -->
                            <div class="px-6 py-16 text-center">

                                <div class="w-20 h-20 mx-auto mb-5 rounded-full bg-gray-100 dark:bg-slate-800 flex items-center justify-center">

                                    <svg
                                        class="w-9 h-9 text-gray-400 dark:text-gray-500"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4h13m-9 4a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />

                                    </svg>

                                </div>


                                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                                    Keranjang masih kosong
                                </h3>

                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    Yuk, cari produk favoritmu dan mulai berbelanja.
                                </p>

                            </div>

                        @endforelse

                    </div>

                </div>



                <!-- ================================================= -->
                <!-- RINGKASAN BELANJA -->
                <!-- ================================================= -->

                <div class="lg:col-span-1">

                    <div class="lg:sticky lg:top-6">

                        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800 overflow-hidden">


                            <!-- Header -->
                            <div class="px-6 py-5 border-b border-gray-100 dark:border-slate-800">

                                <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">
                                    Ringkasan Belanja
                                </h2>

                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    Produk yang dipilih
                                </p>

                            </div>



                            <!-- Content -->
                            <div class="p-6">

                                @php
                                    $subtotal = 0;

                                    foreach ($cart->items as $item) {
                                        $subtotal += $item->harga * $item->qty;
                                    }
                                @endphp


                                <div class="space-y-4">


                                    <!-- Total Produk -->
                                    <div class="flex justify-between items-center">

                                        <span class="text-gray-500 dark:text-gray-400">
                                            Total Produk
                                        </span>

                                        <span
                                            id="totalProduk"
                                            class="font-semibold text-gray-900 dark:text-gray-100">
                                            0
                                        </span>

                                    </div>



                                    <!-- Divider -->
                                    <div class="border-t border-gray-100 dark:border-slate-800"></div>



                                    <!-- Total -->
                                    <div class="flex justify-between items-end">

                                        <div>

                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                Total pembayaran
                                            </p>

                                            <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                                                Belum termasuk biaya tambahan
                                            </p>

                                        </div>


                                        <span
                                            id="totalHarga"
                                            class="text-xl font-bold text-gray-900 dark:text-gray-100">
                                            Rp 0
                                        </span>

                                    </div>

                                </div>



                                <!-- Button -->
                                <a
                                    href="{{ route('checkout.index') }}"
                                    class="block mt-7">

                                    <button
                                        id="btnPesan"
                                        disabled
                                        type="button"
                                        class="w-full py-3.5 px-5 bg-gray-300 text-white font-bold rounded-xl cursor-not-allowed transition-all duration-200">

                                        <span class="flex items-center justify-center gap-2">

                                            <svg
                                                class="w-5 h-5"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24">

                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M5 13l4 4L19 7" />

                                            </svg>

                                            Lanjut ke Checkout

                                        </span>

                                    </button>

                                </a>



                                <!-- Info -->
                                <div class="mt-5 flex items-start gap-3 p-3 bg-gray-50 dark:bg-slate-900 rounded-xl">

                                    <svg
                                        class="w-5 h-5 text-gray-400 dark:text-gray-500 flex-shrink-0 mt-0.5"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M12 21a9 9 0 100-18 9 9 0 000 18z" />

                                    </svg>

                                    <p class="text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                                        Pilih minimal satu produk untuk melanjutkan ke halaman checkout.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- ========================================================= -->
    <!-- JAVASCRIPT -->
    <!-- ========================================================= -->

    <script>

        const checkAll = document.getElementById('checkAll');
        const checkboxes = document.querySelectorAll('.item-checkbox');

        const totalProduk = document.getElementById('totalProduk');
        const totalHarga = document.getElementById('totalHarga');
        const btnPesan = document.getElementById('btnPesan');


        function updateTotal() {

            let jumlah = 0;
            let total = 0;


            checkboxes.forEach(item => {

                if (item.checked) {

                    jumlah++;

                    total += Number(item.dataset.harga);

                }

            });


            totalProduk.textContent = jumlah;

            totalHarga.textContent =
                'Rp ' + total.toLocaleString('id-ID');


            if (jumlah > 0) {

                btnPesan.disabled = false;

                btnPesan.classList.remove(
                    'bg-gray-300',
                    'cursor-not-allowed'
                );

                btnPesan.classList.add(
                    'bg-slate-900',
                    'hover:bg-slate-800',
                    'shadow-lg',
                    'hover:shadow-xl'
                );

            } else {

                btnPesan.disabled = true;

                btnPesan.classList.remove(
                    'bg-slate-900',
                    'hover:bg-slate-800',
                    'shadow-lg',
                    'hover:shadow-xl'
                );

                btnPesan.classList.add(
                    'bg-gray-300',
                    'cursor-not-allowed'
                );

            }

        }



        <!-- Pilih Semua -->

        if (checkAll) {

            checkAll.addEventListener('change', function() {

                checkboxes.forEach(cb => {

                    cb.checked = this.checked;

                });

                updateTotal();

            });

        }



        <!-- Checkbox Individual -->

        checkboxes.forEach(cb => {

            cb.addEventListener('change', function() {

                checkAll.checked =
                    checkboxes.length > 0 &&
                    [...checkboxes].every(i => i.checked);

                updateTotal();

            });

        });



        updateTotal();

    </script>

</x-app-layout>

