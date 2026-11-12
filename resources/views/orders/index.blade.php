<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 dark:from-slate-900 via-white to-gray-100 dark:to-slate-800">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <div class="flex flex-col lg:flex-row gap-8">

                {{-- ================= SIDEBAR ================= --}}
                <aside class="lg:w-64 shrink-0">

                    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-800 p-3">

                        {{-- Profil --}}
                        <a href="{{ route('profile.show') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl
                                  text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800
                                  hover:text-witchen-600 dark:hover:text-witchen-400 transition">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M5.121 17.804A9 9 0 1118.88 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>

                            </svg>

                            <span>Profil</span>

                        </a>


                        {{-- Alamat Saya --}}
                        <a href="{{ route('addresses.index') }}"
                           class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                  text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800
                                  hover:text-witchen-600 dark:hover:text-witchen-400 transition">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>

                            </svg>

                            <span>Alamat Saya</span>

                        </a>


                        {{-- Pesanan AKTIF --}}
                        <a href="{{ route('orders.index') }}"
                           class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                  bg-witchen-50 dark:bg-witchen-950 text-witchen-600 dark:text-witchen-400 font-semibold">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 016 0M9 5h6"/>

                            </svg>

                            <span>Pesanan</span>

                        </a>


                        {{-- Edit Akun --}}
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                  text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800
                                  hover:text-witchen-600 dark:hover:text-witchen-400 transition">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>

                            </svg>

                            <span>Edit Akun</span>

                        </a>


                        {{-- Hapus Akun --}}
                        <button
                            type="button"
                            onclick="document.getElementById('delete-account-modal').classList.remove('hidden')"
                            class="w-full flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                   text-gray-600 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-red-950/40
                                   hover:text-red-600 dark:hover:text-red-400 transition text-left">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h12"/>

                            </svg>

                            <span>Hapus akun</span>

                        </button>


                        {{-- Logout --}}
                        <button type="button"
                                onclick="document.getElementById('confirm-logout-modal').classList.remove('hidden')"
                                class="w-full flex items-center gap-3 px-4 py-3 mt-1 rounded-xl
                                       text-gray-600 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-800
                                       hover:text-gray-900 dark:hover:text-gray-100 transition text-left">

                            <svg class="w-5 h-5"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V5a2 2 0 012-2h5a2 2 0 012 2v1"/>

                            </svg>

                            <span>Keluar</span>

                        </button>

                    </div>

                </aside>


                {{-- ================= CONTENT ================= --}}
                <main class="flex-1">

                    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-800 overflow-hidden">

                        {{-- HEADER --}}
                        <div class="px-6 sm:px-8 py-6 border-b border-gray-100 dark:border-slate-800">

                            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
                                Pesanan
                            </h1>

                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Lihat dan pantau seluruh pesanan kamu
                            </p>

                        </div>


                        {{-- CONTENT PESANAN --}}
                        <div class="p-6 sm:p-8">


                            {{-- SUCCESS --}}
                            @if(session('success'))

                                <div class="mb-6 rounded-xl bg-green-50 dark:bg-green-950/40
                                            border border-green-100
                                            px-4 py-3 text-sm text-green-700 dark:text-green-400">

                                    {{ session('success') }}

                                </div>

                            @endif


                            {{-- ================= FILTER ================= --}}
                            <div class="flex flex-wrap items-center gap-2 mb-7">

                                <button
                                    type="button"
                                    data-filter="semua"
                                    class="order-filter px-5 py-2 rounded-full
                                           bg-witchen-600 text-white
                                           text-sm font-medium
                                           shadow-sm transition">

                                    Semua

                                </button>


                                <button
                                    type="button"
                                    data-filter="diproses"
                                    class="order-filter px-5 py-2 rounded-full
                                           bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-700
                                           text-gray-600 dark:text-gray-300 text-sm font-medium
                                           hover:bg-witchen-50 dark:hover:bg-witchen-950
                                           hover:text-witchen-600 dark:hover:text-witchen-400
                                           hover:border-witchen-100 dark:hover:border-witchen-900
                                           transition">

                                    Diproses

                                </button>


                                <button
                                    type="button"
                                    data-filter="selesai"
                                    class="order-filter px-5 py-2 rounded-full
                                           bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-700
                                           text-gray-600 dark:text-gray-300 text-sm font-medium
                                           hover:bg-witchen-50 dark:hover:bg-witchen-950
                                           hover:text-witchen-600 dark:hover:text-witchen-400
                                           hover:border-witchen-100 dark:hover:border-witchen-900
                                           transition">

                                    Selesai

                                </button>


                                <button
                                    type="button"
                                    data-filter="dibatalkan"
                                    class="order-filter px-5 py-2 rounded-full
                                           bg-gray-50 dark:bg-slate-900 border border-gray-200 dark:border-slate-700
                                           text-gray-600 dark:text-gray-300 text-sm font-medium
                                           hover:bg-witchen-50 dark:hover:bg-witchen-950
                                           hover:text-witchen-600 dark:hover:text-witchen-400
                                           hover:border-witchen-100 dark:hover:border-witchen-900
                                           transition">

                                    Dibatalkan

                                </button>

                            </div>


                            {{-- ================= LIST PESANAN ================= --}}
                            <div id="order-list">

                                @forelse($orders as $order)

                                    @php

                                        $filterStatus = match($order->status) {

                                            'pending',
                                            'processed',
                                            'shipped' => 'diproses',

                                            'completed' => 'selesai',

                                            'cancelled' => 'dibatalkan',

                                            default => 'lainnya',

                                        };


                                        $statusText = match($order->status) {

                                            'pending' => 'Menunggu diproses',

                                            'processed' => 'Sedang diproses',

                                            'shipped' => 'Sedang dikirim',

                                            'completed' => 'Selesai',

                                            'cancelled' => 'Dibatalkan',

                                            default => ucfirst($order->status ?? '-'),

                                        };

                                    @endphp


                                    <div
                                        class="order-item mb-5"
                                        data-status="{{ $filterStatus }}"
                                    >

                                        <div class="group rounded-2xl border border-gray-100 dark:border-slate-800
                                                    bg-white dark:bg-slate-800 p-5
                                                    hover:border-witchen-100 dark:hover:border-witchen-900
                                                    hover:shadow-md
                                                    transition">


                                            {{-- TOP --}}
                                            <div class="flex items-center justify-between mb-4">

                                                <div class="flex items-center gap-2">

                                                    <span class="text-xs text-gray-500 dark:text-gray-400">
                                                        {{ $order->created_at->format('d M Y') }}
                                                    </span>

                                                    <span class="text-gray-300 dark:text-gray-600">
                                                        •
                                                    </span>

                                                    <span class="flex items-center gap-1.5
                                                                 text-xs font-medium text-gray-600 dark:text-gray-300">

                                                        <span class="w-2 h-2 rounded-full
                                                                     bg-witchen-500">
                                                        </span>

                                                        {{ $statusText }}

                                                    </span>


                                                    @if($order->received())
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full
                                                                     bg-emerald-50 dark:bg-emerald-950/40 text-emerald-600 dark:text-emerald-400
                                                                     text-[11px] font-medium">
                                                            Sudah Diterima
                                                        </span>
                                                    @endif

                                                </div>


                                                {{-- JUMLAH ITEM --}}
                                                <span class="text-xs text-gray-400 dark:text-gray-500">
                                                    {{ $order->jumlah_item }} item
                                                </span>

                                            </div>


                                            {{-- MAIN ORDER --}}
                                            <div class="flex items-center gap-4">


                                                {{-- GAMBAR PRODUK PERTAMA --}}
                                                <div class="w-14 h-14 shrink-0 rounded-xl
                                                            bg-gray-50 dark:bg-slate-900 border border-gray-100 dark:border-slate-800
                                                            overflow-hidden
                                                            flex items-center justify-center">

                                                    @php($produk = $order->details->first()?->product)

                                                    @if ($produk?->gambar)

                                                        <img src="{{ asset('storage/' . $produk->gambar) }}"
                                                             alt="{{ $produk->nama_produk }}"
                                                             class="w-full h-full object-cover"
                                                             loading="lazy">

                                                    @else

                                                        <svg class="w-7 h-7 text-gray-400 dark:text-gray-500"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             viewBox="0 0 24 24">

                                                            <rect x="3"
                                                                  y="3"
                                                                  width="18"
                                                                  height="18"
                                                                  rx="2"
                                                                  stroke-width="1.5"/>

                                                            <circle cx="8.5"
                                                                    cy="8.5"
                                                                    r="1.5"
                                                                    stroke-width="1.5"/>

                                                            <path d="M21 15l-5-5L5 21"
                                                                  stroke-width="1.5"/>

                                                        </svg>

                                                    @endif

                                                </div>


                                                {{-- INFORMASI --}}
                                                <div class="flex-1 min-w-0">

                                                    <a href="{{ route('orders.show', $order->id) }}" class="text-sm font-semibold text-gray-900 dark:text-gray-100 hover:text-witchen-600 dark:hover:text-witchen-400 transition block">
                                                         {{ $order->nama_pesanan }}
                                                    </a>

                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                        Metode pembayaran:
                                                        <span class="font-medium text-gray-700 dark:text-gray-200">
                                                            {{ ucfirst($order->payment_method ?? '-') }}
                                                        </span>
                                                    </p>

                                                    <div class="flex items-center gap-2 mt-2">

                                                        @switch($order->payment_status)

                                                            @case('paid')

                                                                <span class="px-2.5 py-1 rounded-full
                                                                             bg-green-50 dark:bg-green-950/40 text-green-600 dark:text-green-400
                                                                             text-[11px] font-medium">

                                                                    Sudah Dibayar

                                                                </span>

                                                            @break


                                                            @case('cod')

                                                                <span class="px-2.5 py-1 rounded-full
                                                                             bg-witchen-50 dark:bg-witchen-950 text-witchen-600 dark:text-witchen-400
                                                                             text-[11px] font-medium">

                                                                    COD

                                                                </span>

                                                            @break


                                                            @default

                                                                <span class="px-2.5 py-1 rounded-full
                                                                             bg-yellow-50 dark:bg-yellow-950/40 text-yellow-600 dark:text-yellow-400
                                                                             text-[11px] font-medium">

                                                                    Menunggu Pembayaran

                                                                </span>

                                                        @endswitch

                                                    </div>

                                                </div>


                                                {{-- TOTAL --}}
                                                <div class="hidden sm:block text-right">

                                                    <p class="text-xs text-gray-400 dark:text-gray-500 mb-1">
                                                        Total
                                                    </p>

                                                    <p class="text-sm font-bold text-gray-900 dark:text-gray-100">
                                                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                                    </p>

                                                </div>


                                                {{-- CETAK STRUK --}}
                                                <a
                                                    href="{{ route('orders.receipt', $order->id) }}"
                                                    title="Cetak Struk"
                                                    class="w-10 h-10 shrink-0 rounded-full
                                                           bg-gray-50 dark:bg-slate-900
                                                           flex items-center justify-center
                                                           text-gray-500 dark:text-gray-400
                                                           group-hover:bg-green-50 dark:group-hover:bg-green-950/40
                                                           group-hover:text-green-600
                                                           transition">

                                                    <svg class="w-5 h-5"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         viewBox="0 0 24 24">

                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>

                                                    </svg>

                                                </a>


                                                {{-- DETAIL --}}
                                                <a
                                                    href="{{ route('orders.show', $order->id) }}"
                                                    class="w-10 h-10 shrink-0 rounded-full
                                                           bg-gray-50 dark:bg-slate-900
                                                           flex items-center justify-center
                                                           text-gray-500 dark:text-gray-400
                                                           group-hover:bg-witchen-50 dark:group-hover:bg-witchen-950
                                                           group-hover:text-witchen-600 dark:group-hover:text-witchen-400
                                                           transition">

                                                    <svg class="w-5 h-5"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         viewBox="0 0 24 24">

                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M9 5l7 7-7 7"/>

                                                    </svg>

                                                </a>

                                            </div>


                                            {{-- TOTAL MOBILE --}}
                                            <div class="sm:hidden mt-4 pt-4
                                                        border-t border-gray-100 dark:border-slate-800
                                                        flex justify-between">

                                                <span class="text-xs text-gray-400 dark:text-gray-500">
                                                    Total Pesanan
                                                </span>

                                                <span class="text-sm font-bold text-gray-900 dark:text-gray-100">
                                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                                </span>

                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    {{-- EMPTY --}}
                                    <div class="flex flex-col items-center
                                                justify-center py-20 text-center">

                                        <div class="w-20 h-20 rounded-2xl
                                                    bg-witchen-50 dark:bg-witchen-950
                                                    flex items-center justify-center mb-5">

                                            <svg class="w-10 h-10 text-witchen-400"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="1.5"
                                                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 2h13m-9 4a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z"/>

                                            </svg>

                                        </div>


                                        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-100">
                                            Belum Ada Pesanan
                                        </h2>

                                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                                            Silakan lakukan pembelian terlebih dahulu.
                                        </p>


                                        <a
                                            href="{{ route('products.index') }}"
                                            class="mt-5 inline-flex items-center
                                                   px-5 py-2.5 rounded-xl
                                                   bg-witchen-600 text-white
                                                   text-sm font-semibold
                                                   hover:bg-witchen-700 dark:hover:bg-witchen-500
                                                   shadow-sm transition">

                                            Mulai Belanja

                                        </a>

                                    </div>

                                @endforelse


                                {{-- FILTER EMPTY --}}
                                <div id="empty-filter"
                                     class="hidden flex-col items-center
                                            justify-center py-20 text-center">

                                    <div class="w-16 h-16 rounded-2xl
                                                bg-gray-50 dark:bg-slate-900
                                                flex items-center justify-center mb-4">

                                        <svg class="w-8 h-8 text-gray-400 dark:text-gray-500"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="1.5"
                                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h6l5 5v11a2 2 0 01-2 2z"/>

                                        </svg>

                                    </div>

                                    <p class="text-sm font-medium text-gray-700 dark:text-gray-200">
                                        Tidak ada pesanan
                                    </p>

                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                                        Belum ada pesanan pada kategori ini.
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </main>

            </div>

        </div>

    </div>


    {{-- ================= DELETE ACCOUNT MODAL ================= --}}
    <div id="delete-account-modal"
         class="hidden fixed inset-0 z-50">

        <div
            class="absolute inset-0 bg-black/40 backdrop-blur-sm"
            onclick="document.getElementById('delete-account-modal').classList.add('hidden')">
        </div>


        <div class="relative flex items-center justify-center min-h-screen px-4">

            <div class="bg-white dark:bg-slate-800 w-full max-w-md rounded-2xl shadow-2xl p-6">

                <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                    Hapus akun?
                </h3>

                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    Semua data akun akan dihapus dan tindakan ini tidak dapat dibatalkan.
                </p>


                <div class="flex justify-end gap-3 mt-7">

                    <button
                        type="button"
                        onclick="document.getElementById('delete-account-modal').classList.add('hidden')"
                        class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700
                               text-sm font-medium text-gray-600 dark:text-gray-300
                               hover:bg-gray-50 dark:hover:bg-slate-800">

                        Batal

                    </button>


                    <form method="POST"
                          action="{{ route('profile.destroy') }}">

                        @csrf
                        @method('delete')

                        <button
                            type="submit"
                            class="px-4 py-2.5 rounded-xl bg-red-600
                                   text-sm font-semibold text-white
                                   hover:bg-red-700 dark:hover:bg-red-600">

                            Hapus Akun

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>


    {{-- ================= FILTER SCRIPT ================= --}}
    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const buttons = document.querySelectorAll('.order-filter');
            const orders = document.querySelectorAll('.order-item');
            const emptyFilter = document.getElementById('empty-filter');

            {{-- classList.add/remove hanya menerima satu token kelas,
                 sehingga tiap kelas harus terpisah (tanpa spasi) --}}
            const activeClasses = [
                'bg-witchen-600',
                'text-white',
                'shadow-sm',
            ];

            const inactiveClasses = [
                'bg-gray-50',
                'dark:bg-slate-900',
                'border',
                'border-gray-200',
                'dark:border-slate-700',
                'text-gray-600',
                'dark:text-gray-300',
            ];


            buttons.forEach(button => {

                button.addEventListener('click', function () {

                    const filter = this.dataset.filter;

                    let visible = 0;


                    {{-- RESET BUTTON --}}
                    buttons.forEach(btn => {

                        btn.classList.remove(...activeClasses);
                        btn.classList.add(...inactiveClasses);

                    });


                    {{-- ACTIVE BUTTON --}}
                    this.classList.remove(...inactiveClasses);
                    this.classList.add(...activeClasses);


                    {{-- FILTER ORDER --}}
                    orders.forEach(order => {

                        const status = order.dataset.status;

                        if (
                            filter === 'semua' ||
                            status === filter
                        ) {

                            order.style.display = 'block';
                            visible++;

                        } else {

                            order.style.display = 'none';

                        }

                    });


                    {{-- EMPTY FILTER --}}
                    if (visible === 0) {

                        emptyFilter.classList.remove('hidden');
                        emptyFilter.classList.add('flex');

                    } else {

                        emptyFilter.classList.add('hidden');
                        emptyFilter.classList.remove('flex');

                    }

                });

            });

        });

    </script>

</x-app-layout>