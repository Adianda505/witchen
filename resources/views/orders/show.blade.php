<x-app-layout>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 dark:from-slate-900 via-white to-gray-100 dark:to-slate-800 py-10">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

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


                {{-- ================= CONTENT DETAIL PESANAN ================= --}}
                <main class="flex-1">

                    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-800 overflow-hidden">

                        {{-- NAVIGASI KEMBALI & ACTION HEADER --}}
                        <div class="p-6 sm:p-8 border-b border-gray-100 dark:border-slate-800 bg-gradient-to-r from-gray-50 dark:from-slate-900/50 to-white">

                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">

                                <div>

                                    <a href="{{ route('orders.index') }}"
                                       class="inline-flex items-center text-sm font-medium text-witchen-600 dark:text-witchen-400 hover:text-witchen-800 dark:hover:text-witchen-200 transition mb-3">

                                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>

                                        </svg>

                                        Kembali ke Pesanan

                                    </a>

                                    <div class="flex items-center gap-3">

                                        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">

                                            {{ $order->nama_pesanan }}

                                        </h1>

                                    </div>

                                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 flex items-center gap-2">

                                        <span>Dipesan pada:</span>

                                        <span class="font-medium text-gray-700 dark:text-gray-200">

                                            @if($order->created_at)

                                                {{ $order->created_at->format('d M Y, H:i') }} WIB

                                            @elseif($order->transaction_date)

                                                {{ \Carbon\Carbon::parse($order->transaction_date)->format('d M Y, H:i') }} WIB

                                            @else

                                                -

                                            @endif

                                        </span>

                                    </p>

                                </div>


                                {{-- TOMBOL CETAK STRUK / BUKTI PEMBAYARAN --}}
                                <!-- <div class="flex items-center gap-3">

                                    <a href="{{ route('orders.receipt', $order->id) }}"
                                       target="_blank"
                                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
                                              bg-emerald-600 hover:bg-emerald-700
                                              text-white text-sm font-semibold
                                              shadow-md shadow-emerald-100 hover:shadow-lg
                                              transition-all duration-200">

                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>

                                        </svg>

                                        <span>Cetak Bukti Pembayaran</span>

                                    </a>

                                </div> -->

                            </div>

                        </div>


                        {{-- CONTENT BODY --}}
                        <div class="p-6 sm:p-8 space-y-8">

                            {{-- STATUS CARDS --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                                {{-- STATUS PESANAN --}}
                                <div class="bg-gray-50 dark:bg-slate-900/70 dark:bg-slate-900/70 rounded-2xl p-5 border border-gray-100 dark:border-slate-800 flex flex-col justify-between">

                                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-2">

                                        Status Pesanan

                                    </span>

                                    @php

                                        $statusText = match($order->status) {

                                            'pending' => 'Menunggu Diproses',

                                            'processed' => 'Sedang Diproses',

                                            'shipped' => 'Sedang Dikirim',

                                            'completed' => 'Selesai',

                                            'cancelled' => 'Dibatalkan',

                                            default => ucfirst($order->status ?? '-'),

                                        };


                                        $statusColor = match($order->status) {

                                            'pending' => 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border-amber-200',

                                            'processed' => 'bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 border-witchen-200 dark:border-witchen-800',

                                            'shipped' => 'bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 border-witchen-200 dark:border-witchen-800',

                                            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',

                                            'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',

                                            default => 'bg-gray-50 dark:bg-slate-900 text-gray-700 dark:text-gray-200 border-gray-200 dark:border-slate-700',

                                        };


                                        if ($order->received()) {
                                            $statusText = 'Sudah Diterima';
                                            $statusColor = 'bg-emerald-50 text-emerald-700 border-emerald-200';
                                        }

                                    @endphp

                                    <div class="flex items-center gap-2 mt-1">

                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $statusColor }}">

                                            <span class="w-2 h-2 rounded-full mr-2 bg-current"></span>

                                            {{ $statusText }}

                                        </span>

                                    </div>

                                </div>


                                {{-- STATUS PEMBAYARAN --}}
                                <div class="bg-gray-50 dark:bg-slate-900/70 dark:bg-slate-900/70 rounded-2xl p-5 border border-gray-100 dark:border-slate-800 flex flex-col justify-between">

                                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-2">

                                        Status Pembayaran

                                    </span>

                                    <div class="flex items-center gap-2 mt-1">

                                        @switch($order->payment_status)

                                            @case('paid')

                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">

                                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>

                                                    </svg>

                                                    Sudah Dibayar

                                                </span>

                                            @break


                                            @case('cod')

                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 border border-witchen-200 dark:border-witchen-800">

                                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>

                                                    </svg>

                                                    Bayar di Tempat (COD)

                                                </span>

                                            @break


                                            @default

                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200">

                                                    <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>

                                                    </svg>

                                                    Menunggu Pembayaran

                                                </span>

                                        @endswitch

                                    </div>

                                </div>


                                {{-- METODE PEMBAYARAN --}}
                                <div class="bg-gray-50 dark:bg-slate-900/70 dark:bg-slate-900/70 rounded-2xl p-5 border border-gray-100 dark:border-slate-800 flex flex-col justify-between">

                                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500 mb-2">

                                        Metode Pembayaran

                                    </span>

                                    <p class="text-sm font-bold text-gray-800 dark:text-gray-100">

                                        {{ strtoupper($order->payment_method ?? 'COD') }}

                                    </p>

                                </div>

                            </div>


                            {{-- STATUS RETURN --}}
                            @if($order->returnRequest)

                                @php
                                    $return = $order->returnRequest;

                                    $returnColor = match($return->status) {
                                        'pending' => 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border-amber-200',
                                        'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default => 'bg-gray-50 dark:bg-slate-900 text-gray-700 border-gray-200',
                                    };
                                @endphp

                                <div class="bg-gray-50 dark:bg-slate-900/50 rounded-2xl p-5 border border-gray-100 dark:border-slate-800">

                                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">

                                        <div class="flex items-start gap-3">

                                            <div class="w-10 h-10 shrink-0 rounded-xl bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 flex items-center justify-center">

                                                <svg class="w-5 h-5 text-witchen-600 dark:text-witchen-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h2m4 0h4M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                                </svg>

                                            </div>

                                            <div>

                                                <h2 class="text-base font-bold text-gray-900 dark:text-gray-100">
                                                    Pengajuan Return
                                                </h2>

                                                <div class="flex flex-wrap items-center gap-2 mt-1.5">

                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                                                                 bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 border border-witchen-200 dark:border-witchen-800">
                                                        {{ $return->jenisLabel() }}
                                                    </span>

                                                    <span class="text-xs text-gray-400 dark:text-gray-500">
                                                        Metode bayar: {{ strtoupper($order->payment_method ?? '-') }}
                                                    </span>

                                                </div>

                                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">
                                                    {{ $return->alasan }}
                                                </p>

                                                @if($return->hasRefundAccount())

                                                    <div class="mt-2.5 rounded-xl border border-gray-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3.5 py-2.5">

                                                        <p class="text-[11px] uppercase tracking-wide text-gray-400 dark:text-gray-500">
                                                            Rekening / E-Wallet Tujuan
                                                        </p>

                                                        <p class="text-sm font-medium text-gray-800 dark:text-gray-100 mt-0.5">
                                                            {{ $return->refund_nama }}
                                                        </p>

                                                        <p class="text-sm text-gray-600 dark:text-gray-300">
                                                            {{ $return->refund_nomor }}
                                                        </p>

                                                    </div>

                                                @endif

                                            </div>

                                        </div>


                                        <span class="inline-flex shrink-0 items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $returnColor }}">
                                            {{ $return->statusLabel() }}
                                        </span>

                                    </div>

                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-3">
                                        @if($return->isPending())
                                            Pengajuan sedang menunggu konfirmasi admin.
                                        @elseif($return->isApproved() && $return->isReplace())
                                            @if($return->replacementReceived())
                                                Produk pengganti sudah Anda konfirmasi diterima.
                                            @else
                                                Return disetujui, produk pengganti akan dikirimkan. Segera konfirmasi setelah produk pengganti diterima.
                                            @endif
                                        @elseif($return->isApproved())
                                            Return disetujui, dana akan dikembalikan oleh admin
                                            @if($return->hasRefundAccount())
                                                ke {{ $return->refund_nama }} ({{ $return->refund_nomor }}).
                                            @else
                                                ke {{ strtoupper($order->payment_method ?? '-') }} Anda.
                                            @endif
                                        @else
                                            Pengajuan return ditolak oleh admin.
                                        @endif
                                    </p>

                                </div>

                            @endif


                            {{-- ITEM PESANAN --}}
                            <div>

                                <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-4 flex items-center gap-2">

                                    <svg class="w-5 h-5 text-witchen-600 dark:text-witchen-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 11h14l1 12H4L5 11z"/>

                                    </svg>

                                    Rincian Produk ({{ $order->details->count() }} item)

                                </h2>


                                <div class="border border-gray-100 dark:border-slate-800 rounded-2xl overflow-hidden divide-y divide-gray-100 dark:divide-slate-800">

                                    @foreach($order->details as $detail)

                                        <div class="p-4 sm:p-5 flex items-center justify-between gap-4 hover:bg-gray-50 dark:hover:bg-slate-800/50 transition">

                                            <div class="flex items-center gap-4">

                                                {{-- Gambar / Placeholder Produk --}}
                                                <div class="w-16 h-16 shrink-0 rounded-xl bg-gray-100 dark:bg-slate-800 border border-gray-200 dark:border-slate-700 overflow-hidden flex items-center justify-center">

                                                    @if(isset($detail->product->gambar) && $detail->product->gambar)

                                                        <img src="{{ asset('storage/' . $detail->product->gambar) }}"
                                                             alt="{{ $detail->product->nama_produk ?? 'Produk' }}"
                                                             class="w-full h-full object-cover">

                                                    @else

                                                        <svg class="w-8 h-8 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>

                                                        </svg>

                                                    @endif

                                                </div>


                                                <div>

                                                    <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">

                                                        {{ $detail->product->nama_produk ?? $detail->product->name ?? 'Produk' }}

                                                    </h3>

                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">

                                                        Rp {{ number_format($detail->harga, 0, ',', '.') }} × {{ $detail->qty }} pcs

                                                    </p>

                                                </div>

                                            </div>


                                            <div class="text-right">

                                                <p class="text-sm font-bold text-gray-900 dark:text-gray-100">

                                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}

                                                </p>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            </div>


                            {{-- GRID INFORMASI PENGIRIMAN & RINGKASAN PEMBAYARAN --}}
                            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

                                {{-- INFORMASI PENGIRIMAN --}}
                                <div class="bg-gray-50 dark:bg-slate-900/50 dark:bg-slate-900/50 rounded-2xl p-6 border border-gray-100 dark:border-slate-800">

                                    <h2 class="text-base font-bold text-gray-900 dark:text-gray-100 mb-4 flex items-center gap-2">

                                        <svg class="w-5 h-5 text-witchen-600 dark:text-witchen-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>

                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>

                                        </svg>

                                        Informasi Pengiriman / Penerima

                                    </h2>


                                    <div class="space-y-3 text-sm">

                                        <div>

                                            <span class="text-xs text-gray-400 dark:text-gray-500 block">Metode Layanan:</span>

                                            <span class="font-semibold text-gray-800 dark:text-gray-100">

                                                @if(($order->delivery_method ?? '') === 'delivery')

                                                    Pengiriman ke Alamat

                                                @else

                                                    Ambil Sendiri di Toko (Pick Up)

                                                @endif

                                            </span>

                                        </div>


                                        <div class="border-t border-gray-200 dark:border-slate-700/60 pt-3">

                                            <span class="text-xs text-gray-400 dark:text-gray-500 block">Nama Penerima:</span>

                                            <span class="font-medium text-gray-800 dark:text-gray-100">

                                                {{ $order->recipient_name ?? $order->user->name ?? '-' }}

                                            </span>

                                        </div>


                                        @if(($order->delivery_method ?? '') === 'delivery')

                                            <div class="border-t border-gray-200 dark:border-slate-700/60 pt-3">

                                                <span class="text-xs text-gray-400 dark:text-gray-500 block">Alamat Pengiriman:</span>

                                                @if($order->deliveryAddress)

                                                    @if($order->deliveryAddress->label)

                                                        <span class="inline-flex items-center
                                                                     px-2 py-0.5 mt-1 mb-1.5
                                                                     rounded-full
                                                                     bg-witchen-50 dark:bg-witchen-950/40
                                                                     text-witchen-700 dark:text-witchen-400
                                                                     text-[11px] font-medium">

                                                            {{ $order->deliveryAddress->label }}

                                                        </span>

                                                    @endif


                                                    <p class="font-medium text-gray-800 dark:text-gray-100 mt-0.5 leading-relaxed">

                                                        {{ $order->deliveryAddress->address }}

                                                        @if($order->deliveryAddress->phone)
                                                            ({{ $order->deliveryAddress->phone }})
                                                        @endif

                                                    </p>

                                                @elseif($order->delivery_address)

                                                    <p class="font-medium text-gray-800 dark:text-gray-100 mt-0.5 leading-relaxed">

                                                        {{ $order->delivery_address }}

                                                        @if($order->delivery_district), Kec. {{ $order->delivery_district }} @endif

                                                        @if($order->delivery_city), {{ $order->delivery_city }} @endif

                                                        @if($order->postal_code) ({{ $order->postal_code }}) @endif

                                                    </p>

                                                @else

                                                    <p class="font-medium text-gray-800 dark:text-gray-100 mt-0.5">

                                                        -

                                                    </p>

                                                @endif

                                            </div>

                                        @endif

                                    </div>

                                </div>


                                {{-- RINGKASAN PEMBAYARAN --}}
                                <div class="bg-gray-50 dark:bg-slate-900/50 dark:bg-slate-900/50 rounded-2xl p-6 border border-gray-100 dark:border-slate-800 flex flex-col justify-between">

                                    <div>

                                        <h2 class="text-base font-bold text-gray-900 dark:text-gray-100 mb-4 flex items-center gap-2">

                                            <svg class="w-5 h-5 text-witchen-600 dark:text-witchen-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>

                                            </svg>

                                            Ringkasan Pembayaran

                                        </h2>


                                        @php

                                            $subtotalAll = $order->details->sum('subtotal');

                                            $deliveryFee = $order->delivery_fee ?? $order->shipping_cost ?? 0;

                                        @endphp


                                        <div class="space-y-3 text-sm">

                                            <div class="flex justify-between text-gray-600 dark:text-gray-300">

                                                <span>Subtotal Produk</span>

                                                <span class="font-medium text-gray-900 dark:text-gray-100">

                                                    Rp {{ number_format($subtotalAll, 0, ',', '.') }}

                                                </span>

                                            </div>


                                            <div class="flex justify-between text-gray-600 dark:text-gray-300">

                                                <span>Biaya Pengiriman</span>

                                                <span class="font-medium text-gray-900 dark:text-gray-100">

                                                    @if($deliveryFee > 0)

                                                        Rp {{ number_format($deliveryFee, 0, ',', '.') }}

                                                    @else

                                                        Gratis / Rp 0

                                                    @endif

                                                </span>

                                            </div>


                                            <div class="border-t border-gray-200 dark:border-slate-700 pt-3 mt-3 flex justify-between items-center">

                                                <span class="text-base font-bold text-gray-900 dark:text-gray-100">Total Harga</span>

                                                <span class="text-xl font-extrabold text-witchen-600 dark:text-witchen-400">

                                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}

                                                </span>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- BOTTOM CALL TO ACTION --}}
                                    <div class="mt-6 pt-4 border-t border-gray-200 dark:border-slate-700/80 space-y-3">



                                        @if(in_array($order->status, ['pending', 'paid']))

                                            {{-- TOMBOL BATAL PESANAN --}}
                                            <button type="button"
                                                    onclick="document.getElementById('cancel-order-modal').classList.remove('hidden')"
                                                    class="w-full flex items-center justify-center gap-2 px-5 py-3 rounded-xl
                                                           bg-rose-600 hover:bg-rose-700 dark:hover:bg-rose-500 text-white font-semibold text-sm
                                                           shadow-md hover:shadow-lg transition">

                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M6 18L18 6M6 6l12 12"/>

                                                </svg>

                                                <span>Batalkan Pesanan</span>

                                            </button>

                                        @endif



                                        @if(auth()->id() === $order->user_id && $order->status === 'completed' && ! $order->received())

                                            {{-- TOMBOL KONFIRMASI TERIMA --}}
                                            <button type="button"
                                                    onclick="document.getElementById('received-modal').classList.remove('hidden')"
                                                    class="w-full flex items-center justify-center gap-2 px-5 py-3 rounded-xl
                                                           bg-emerald-600 hover:bg-emerald-700 dark:hover:bg-emerald-500 text-white font-semibold text-sm
                                                           shadow-md hover:shadow-lg transition">

                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>

                                                <span>Konfirmasi Pesanan Sudah Diterima</span>

                                            </button>

                                        @endif



                                        @if(auth()->id() === $order->user_id
                                            && $order->returnRequest
                                            && $order->returnRequest->needsReplacementConfirmation())

                                            {{-- TOMBOL KONFIRMASI PRODUK PENGGANTI --}}
                                            <form method="POST"
                                                  action="{{ route('orders.return.received', $order->id) }}">

                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="w-full flex items-center justify-center gap-2 px-5 py-3 rounded-xl
                                                               bg-emerald-600 hover:bg-emerald-700 dark:hover:bg-emerald-500 text-white font-semibold text-sm
                                                               shadow-md hover:shadow-lg transition">

                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                    </svg>

                                                    <span>Pesanan Sudah Diterima Lagi</span>

                                                </button>

                                            </form>

                                            <p class="text-[11px] text-center text-gray-400 dark:text-gray-500">
                                                Konfirmasi ini untuk produk pengganti dari return
                                                {{ $order->nama_pesanan }} yang sudah dikirim.
                                            </p>

                                        @endif



                                        @if(auth()->id() === $order->user_id && $order->canReturn() && ! $order->returnRequest)

                                            {{-- TOMBOL AJUKAN RETURN --}}
                                            <button type="button"
                                                    onclick="document.getElementById('return-request-modal').classList.remove('hidden')"
                                                    class="w-full flex items-center justify-center gap-2 px-5 py-3 rounded-xl
                                                           bg-amber-500 hover:bg-amber-600 dark:hover:bg-amber-500 text-white font-semibold text-sm
                                                           shadow-md hover:shadow-lg transition">

                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>

                                                <span>Ajukan Return / Pengembalian</span>

                                            </button>

                                            <p class="text-[11px] text-center text-gray-400 dark:text-gray-500">
                                                Return hanya dapat diajukan dalam 1x24 jam setelah pesanan diterima.
                                            </p>

                                        @endif



                                        <a href="{{ route('orders.receipt', $order->id) }}"
                                           target="_blank"
                                           class="w-full flex items-center justify-center gap-2 px-5 py-3 rounded-xl
                                                  bg-witchen-600 hover:bg-witchen-700 dark:hover:bg-witchen-500 text-white font-semibold text-sm
                                                  shadow-md hover:shadow-lg transition">

                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>

                                            </svg>

                                            <span>Cetak / Unduh Struk (PDF)</span>

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </main>

            </div>

        </div>

    </div>

    {{-- MODAL KONFIRMASI BATAL PESANAN --}}
    @if(in_array($order->status, ['pending', 'paid']))

        <div id="cancel-order-modal"
             class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">

            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                 onclick="document.getElementById('cancel-order-modal').classList.add('hidden')"></div>

            <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl max-w-md w-full p-6">

                <div class="w-14 h-14 mx-auto rounded-full bg-rose-100 dark:bg-rose-950/50 flex items-center justify-center">

                    <svg class="w-7 h-7 text-rose-600 dark:text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>

                    </svg>

                </div>

                <h2 class="mt-4 text-lg font-bold text-center text-gray-900 dark:text-gray-100">

                    Batalkan Pesanan?

                </h2>

                <p class="mt-2 text-sm text-center text-gray-500 dark:text-gray-400 leading-relaxed">

                    Apakah Anda yakin ingin membatalkan pesanan
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $order->nama_pesanan }}</span>?
                    Tindakan ini tidak dapat dibatalkan.
                </p>

                <div class="mt-6 flex justify-end gap-3">

                    <button type="button"
                            onclick="document.getElementById('cancel-order-modal').classList.add('hidden')"
                            class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700
                                   text-sm font-medium text-gray-600 dark:text-gray-300
                                   hover:bg-gray-50 dark:hover:bg-slate-800">

                        Kembali

                    </button>

                    <form method="POST"
                          action="{{ route('orders.cancel', $order->id) }}">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 dark:hover:bg-rose-600
                                       text-sm font-semibold text-white">

                            Ya, Batalkan Pesanan

                        </button>

                    </form>

                </div>

            </div>

        </div>

    @endif

    {{-- MODAL KONFIRMASI TERIMA PESANAN --}}
    @if(auth()->id() === $order->user_id && $order->status === 'completed' && ! $order->received())

        <div id="received-modal"
             class="hidden fixed inset-0 z-50 flex items-center justify-center p-4">

            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                 onclick="document.getElementById('received-modal').classList.add('hidden')"></div>

            <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl max-w-md w-full p-6">

                <div class="w-14 h-14 mx-auto rounded-full bg-emerald-100 dark:bg-emerald-950/50 flex items-center justify-center">

                    <svg class="w-7 h-7 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>

                </div>

                <h2 class="mt-4 text-lg font-bold text-center text-gray-900 dark:text-gray-100">
                    Konfirmasi Pesanan Diterima
                </h2>

                <p class="mt-2 text-sm text-center text-gray-500 dark:text-gray-400 leading-relaxed">

                    Apakah Anda sudah menerima pesanan
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $order->nama_pesanan }}</span>?
                    Setelah konfirmasi, Anda dapat mengajukan return dalam 1x24 jam.
                </p>

                <div class="mt-6 flex justify-end gap-3">

                    <button type="button"
                            onclick="document.getElementById('received-modal').classList.add('hidden')"
                            class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700
                                   text-sm font-medium text-gray-600 dark:text-gray-300
                                   hover:bg-gray-50 dark:hover:bg-slate-800">

                        Kembali

                    </button>

                    <form method="POST"
                          action="{{ route('orders.received', $order->id) }}">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 dark:hover:bg-emerald-600
                                       text-sm font-semibold text-white">

                            Ya, Sudah Diterima

                        </button>

                    </form>

                </div>

            </div>

        </div>

    @endif

    {{-- MODAL AJUKAN RETURN --}}
    @if(auth()->id() === $order->user_id && $order->canReturn() && ! $order->returnRequest)

        <div id="return-request-modal"
             class="{{ $errors->any() ? '' : 'hidden' }} fixed inset-0 z-50 flex items-center justify-center p-4">

            <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"
                 onclick="document.getElementById('return-request-modal').classList.add('hidden')"></div>

            <div class="relative bg-white dark:bg-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6">

                <div class="w-14 h-14 mx-auto rounded-full bg-amber-100 dark:bg-amber-950/50 flex items-center justify-center">

                    <svg class="w-7 h-7 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>

                </div>

                <h2 class="mt-4 text-lg font-bold text-center text-gray-900 dark:text-gray-100">
                    Ajukan Return
                </h2>

                <p class="mt-2 text-sm text-center text-gray-500 dark:text-gray-400 leading-relaxed">

                    Ajukan pengembalian untuk pesanan
                    <span class="font-semibold text-gray-700 dark:text-gray-200">{{ $order->nama_pesanan }}</span>.
                    Pilih bentuk penyelesaiannya, lalu sertakan deskripsi alasan dan bukti foto produk.
                </p>

                @if ($errors->any())
                    <div class="mt-4 rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-100 px-4 py-3 text-sm text-rose-600 dark:text-rose-400">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('orders.return.store', $order->id) }}"
                      enctype="multipart/form-data"
                      class="mt-5 space-y-4">

                    @csrf

                    <div>

                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1.5">
                            Bentuk Penyelesaian Return
                        </label>

                        <div class="space-y-2.5">

                            {{-- GANTI PRODUK --}}
                            <label class="flex items-start gap-3 p-3.5 rounded-xl cursor-pointer
                                          border border-gray-200 dark:border-slate-700
                                          bg-white dark:bg-slate-900
                                          hover:border-witchen-200 dark:hover:border-witchen-800
                                          has-[:checked]:border-witchen-500 has-[:checked]:bg-witchen-50 dark:has-[:checked]:bg-witchen-950/40
                                          transition">

                                <input type="radio"
                                       name="jenis_return"
                                       value="replace"
                                       @checked(old('jenis_return', 'replace') === 'replace')
                                       onchange="document.getElementById('refund-account-fields')?.classList.add('hidden')"
                                       required
                                       class="mt-0.5 w-4 h-4 accent-witchen-600">

                                <span>

                                    <span class="block text-sm font-semibold text-gray-800 dark:text-gray-100">
                                        Ganti Produk
                                    </span>

                                    <span class="block text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                        Barang diganti dengan produk baru oleh admin, tanpa pengembalian uang.
                                    </span>

                                </span>

                            </label>


                            {{-- PENGEMBALIAN DANA --}}
                            <label class="flex items-start gap-3 p-3.5 rounded-xl cursor-pointer
                                          border border-gray-200 dark:border-slate-700
                                          bg-white dark:bg-slate-900
                                          hover:border-witchen-200 dark:hover:border-witchen-800
                                          has-[:checked]:border-witchen-500 has-[:checked]:bg-witchen-50 dark:has-[:checked]:bg-witchen-950/40
                                          transition">

                                <input type="radio"
                                       name="jenis_return"
                                       value="refund"
                                       @checked(old('jenis_return') === 'refund')
                                       onchange="document.getElementById('refund-account-fields')?.classList.remove('hidden')"
                                       class="mt-0.5 w-4 h-4 accent-witchen-600">

                                <span>

                                    <span class="block text-sm font-semibold text-gray-800 dark:text-gray-100">
                                        Pengembalian Dana
                                    </span>

                                    <span class="block text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                        @if($order->needsRefundAccount())
                                            Uang sebesar nilai produk ditransfer admin ke
                                            rekening atau e-wallet yang Anda cantumkan.
                                        @else
                                            Uang sebesar nilai produk dikembalikan ke
                                            {{ strtoupper($order->payment_method) }} Anda oleh admin.
                                        @endif
                                    </span>

                                </span>

                            </label>

                        </div>

                    </div>


                    {{-- REKENING / E-WALLET TUJUAN (wajib untuk refund COD) --}}
                    @if($order->needsRefundAccount())

                        <div id="refund-account-fields"
                             class="{{ old('jenis_return') === 'refund' ? '' : 'hidden' }} rounded-xl border border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-900/50 p-4 space-y-3">

                            <div class="flex items-start gap-2.5">

                                <svg class="w-4 h-4 mt-0.5 shrink-0 text-witchen-600 dark:text-witchen-400"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M3 10h18M7 15h2m4 0h4M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>

                                <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                                    Pesanan ini dibayar COD, jadi dana tidak bisa dikembalikan ke
                                    metode pembayaran asal. Cantumkan rekening bank atau nomor
                                    e-wallet (DANA, OVO, GoPay) untuk transfer dana oleh admin.
                                </p>

                            </div>

                            <div>

                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1.5">
                                    Nama Pemilik Rekening / E-Wallet
                                </label>

                                <input type="text"
                                       name="refund_nama"
                                       value="{{ old('refund_nama') }}"
                                       maxlength="100"
                                       placeholder="Contoh: Budi Santoso"
                                       class="w-full rounded-xl border border-gray-200 dark:border-slate-700
                                              bg-white dark:bg-slate-900 text-sm text-gray-800 dark:text-gray-100
                                              px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-witchen-500/40">

                            </div>


                            <div>

                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1.5">
                                    Nomor Rekening / E-Wallet
                                </label>

                                <input type="text"
                                       name="refund_nomor"
                                       value="{{ old('refund_nomor') }}"
                                       maxlength="64"
                                       inputmode="numeric"
                                       placeholder="Contoh: 1234567890 atau 081234567890 (DANA)"
                                       class="w-full rounded-xl border border-gray-200 dark:border-slate-700
                                              bg-white dark:bg-slate-900 text-sm text-gray-800 dark:text-gray-100
                                              px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-witchen-500/40">

                            </div>

                        </div>

                    @endif


                    <div>

                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1.5">
                            Deskripsi Alasan
                        </label>

                        <textarea name="alasan" rows="3" required minlength="10" maxlength="1000"
                                  placeholder="Jelaskan kondisi produk dan alasan pengajuannya, misalnya: kemasan penyok dan ada HPC, segel rusak, dll."
                                  class="w-full rounded-xl border border-gray-200 dark:border-slate-700
                                         bg-white dark:bg-slate-900 text-sm text-gray-800 dark:text-gray-100
                                         px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-witchen-500/40">{{ old('alasan') }}</textarea>

                        <p class="text-[11px] text-gray-400 dark:text-gray-500 mt-1">
                            Minimal 10 karakter.
                        </p>

                    </div>


                    <div>

                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-1.5">
                            Bukti Foto Produk
                        </label>

                        <input type="file" name="bukti_foto" accept="image/*" required
                               class="w-full text-sm text-gray-500 dark:text-gray-400
                                      file:mr-3 file:px-4 file:py-2.5 file:rounded-xl
                                      file:border-0 file:bg-witchen-600 file:text-white
                                      file:text-sm file:font-semibold hover:file:bg-witchen-700
                                      file:cursor-pointer">

                        <p class="text-[11px] text-gray-400 dark:text-gray-500 mt-1">
                            JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        </p>

                    </div>


                    <div class="flex justify-end gap-3 pt-2">

                        <button type="button"
                                onclick="document.getElementById('return-request-modal').classList.add('hidden')"
                                class="px-4 py-2.5 rounded-xl border border-gray-200 dark:border-slate-700
                                       text-sm font-medium text-gray-600 dark:text-gray-300
                                       hover:bg-gray-50 dark:hover:bg-slate-800">

                            Batal

                        </button>

                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 dark:hover:bg-amber-500
                                       text-sm font-semibold text-white">

                            Kirim Pengajuan

                        </button>

                    </div>

                </form>

            </div>

        </div>

    @endif

</x-app-layout>
