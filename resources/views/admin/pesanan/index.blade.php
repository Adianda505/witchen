<x-app-layout>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-800/50 py-6">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- =========================================================
                HEADER
            ========================================================== --}}
            <div class="flex flex-col sm:flex-row
                        sm:items-center sm:justify-between
                        gap-4 mb-6">

                <div>
                    <div class="flex items-center gap-3">

                        {{-- Icon --}}
                        <div class="w-10 h-10
                                    bg-slate-800
                                    rounded-lg
                                    flex items-center justify-center">

                            <svg class="w-5 h-5 text-white"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0M9 5a3 3 0 016 0m-3 7h3m-3 4h3m-8-4h.01M9 16h.01"/>

                            </svg>

                        </div>

                        <div>

                            <h1 class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                                Data Pesanan
                            </h1>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                Kelola dan pantau seluruh pesanan pelanggan
                            </p>

                        </div>

                    </div>
                </div>


                {{-- Tombol Cetak Semua PDF --}}
                <a href="{{ route('admin.orders.pdf') }}"
                    class="inline-flex items-center justify-center gap-2
                           px-4 py-2.5
                           bg-red-600
                           hover:bg-red-700 dark:hover:bg-red-600
                           text-white
                           text-sm font-medium
                           rounded-lg
                           transition-colors">

                    <svg class="w-4 h-4"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a2 2 0 011.414.586l4.414 4.414A2 2 0 0119 9.414V19a2 2 0 01-2 2z"/>

                    </svg>

                    Export PDF

                </a>

            </div>


            {{-- =========================================================
                SUCCESS MESSAGE
            ========================================================== --}}
            @if (session('success'))

                <div class="mb-5
                            bg-white dark:bg-slate-800
                            border border-emerald-200
                            rounded-lg">

                    <div class="flex items-center gap-3 px-4 py-3">

                        <div class="w-8 h-8
                                    bg-emerald-50
                                    rounded-md
                                    flex items-center justify-center">

                            <svg class="w-4 h-4 text-emerald-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M5 13l4 4L19 7"/>

                            </svg>

                        </div>

                        <div>

                            <p class="text-sm font-medium text-emerald-700">
                                Berhasil
                            </p>

                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                {{ session('success') }}
                            </p>

                        </div>

                    </div>

                </div>

            @endif


            {{-- =========================================================
                FILTER PANEL
            ========================================================== --}}
            <div class="bg-white dark:bg-slate-800
                        border border-slate-200 dark:border-slate-700
                        rounded-lg
                        p-5 mb-5">

                <div class="flex flex-col lg:flex-row
                            lg:items-center
                            lg:justify-between
                            gap-4 mb-5">

                    <div>

                        <h2 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Filter Pesanan
                        </h2>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Gunakan filter untuk menyaring pesanan
                        </p>

                    </div>

                </div>


                {{-- Form Filter --}}
                <form action="{{ route('admin.pesanan.index') }}" method="GET">

                    <div class="grid grid-cols-1
                                sm:grid-cols-2
                                lg:grid-cols-4
                                gap-4">

                        {{-- STATUS PEMBAYARAN --}}
                        <div>

                            <label class="block text-sm
                                         font-medium
                                         text-slate-700 dark:text-slate-200
                                         mb-2">
                                Status Pembayaran
                            </label>

                            <select name="payment_status"
                                class="w-full
                                       rounded-lg
                                       border border-slate-300 dark:border-slate-600
                                       bg-white dark:bg-slate-800
                                       text-sm text-slate-700 dark:text-slate-200
                                       px-4 py-2.5
                                       focus:outline-none
                                       focus:ring-1
                                       focus:ring-emerald-500
                                       focus:border-emerald-500
                                       transition">

                                <option value="">
                                    Semua Status
                                </option>

                                <option value="unpaid" {{ request('payment_status') === 'unpaid' ? 'selected' : '' }}>
                                    Belum Dibayar
                                </option>

                                <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>
                                    Sudah Dibayar
                                </option>

                            </select>

                        </div>


                        {{-- PEMBAYARAN --}}
                        <div>

                            <label class="block text-sm
                                         font-medium
                                         text-slate-700 dark:text-slate-200
                                         mb-2">
                                Pembayaran
                            </label>

                            <select name="pembayaran"
                                class="w-full
                                       rounded-lg
                                       border border-slate-300 dark:border-slate-600
                                       bg-white dark:bg-slate-800
                                       text-sm text-slate-700 dark:text-slate-200
                                       px-4 py-2.5
                                       focus:outline-none
                                       focus:ring-1
                                       focus:ring-emerald-500
                                       focus:border-emerald-500
                                       transition">

                                <option value="">
                                    Semua Pembayaran
                                </option>

                                <option value="qris" {{ request('pembayaran') === 'qris' ? 'selected' : '' }}>
                                    QRIS
                                </option>

                                <option value="ewallet" {{ request('pembayaran') === 'ewallet' ? 'selected' : '' }}>
                                    E-Wallet
                                </option>

                                <option value="cod" {{ request('pembayaran') === 'cod' ? 'selected' : '' }}>
                                    COD
                                </option>

                            </select>

                        </div>


                        {{-- PENGAMBILAN --}}
                        <div>

                            <label class="block text-sm
                                         font-medium
                                         text-slate-700 dark:text-slate-200
                                         mb-2">
                                Pengambilan
                            </label>

                            <select name="pengambilan"
                                class="w-full
                                       rounded-lg
                                       border border-slate-300 dark:border-slate-600
                                       bg-white dark:bg-slate-800
                                       text-sm text-slate-700 dark:text-slate-200
                                       px-4 py-2.5
                                       focus:outline-none
                                       focus:ring-1
                                       focus:ring-emerald-500
                                       focus:border-emerald-500
                                       transition">

                                <option value="">
                                    Semua Pengambilan
                                </option>

                                <option value="pickup" {{ request('pengambilan') === 'pickup' ? 'selected' : '' }}>
                                    Pick Up / Ambil Sendiri
                                </option>

                                <option value="delivery" {{ request('pengambilan') === 'delivery' ? 'selected' : '' }}>
                                    Delivery / Diantar
                                </option>

                            </select>

                        </div>


                        {{-- TANGGAL --}}
                        <div>

                            <label class="block text-sm
                                         font-medium
                                         text-slate-700 dark:text-slate-200
                                         mb-2">
                                Tanggal
                            </label>

                            <input type="date" name="tanggal" value="{{ request('tanggal') }}"
                                class="w-full
                                       rounded-lg
                                       border border-slate-300 dark:border-slate-600
                                       bg-white dark:bg-slate-800
                                       text-sm text-slate-700 dark:text-slate-200
                                       px-4 py-2.5
                                       focus:outline-none
                                       focus:ring-1
                                       focus:ring-emerald-500
                                       focus:border-emerald-500
                                       transition">

                        </div>

                    </div>


                    {{-- BUTTON FILTER --}}
                    <div class="flex flex-col sm:flex-row
                                justify-end
                                gap-2
                                mt-5
                                pt-5
                                border-t border-slate-100 dark:border-slate-800">

                        <a href="{{ route('admin.pesanan.index') }}"
                            class="inline-flex items-center
                                   justify-center gap-2
                                   px-4 py-2.5
                                   bg-slate-100 dark:bg-slate-800
                                   hover:bg-slate-200 dark:hover:bg-slate-600
                                   text-slate-600 dark:text-slate-300
                                   text-sm font-medium
                                   rounded-lg
                                   transition-colors">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>

                            Reset

                        </a>


                        <button type="submit"
                            class="inline-flex items-center
                                   justify-center gap-2
                                   px-4 py-2.5
                                   bg-slate-800
                                   hover:bg-slate-900
                                   dark:bg-slate-700
                                   dark:hover:bg-slate-600
                                   text-white
                                   text-sm font-medium
                                   rounded-lg
                                   transition-colors">

                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m2.35-5.65a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>

                            Terapkan Filter

                        </button>

                    </div>

                </form>

            </div>


            {{-- =========================================================
                TABLE CARD
            ========================================================== --}}
            <div class="bg-white dark:bg-slate-800
                        border border-slate-200 dark:border-slate-700
                        rounded-lg
                        overflow-hidden">

                {{-- Table Header --}}
                <div class="px-5 py-4
                            border-b border-slate-200 dark:border-slate-700
                            flex flex-col sm:flex-row
                            sm:items-center
                            sm:justify-between
                            gap-2">

                    <div>

                        <h2 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Semua Pesanan
                        </h2>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Informasi pesanan, produk, dan pengambilan pelanggan
                        </p>

                    </div>

                    <span class="text-xs text-slate-400 dark:text-slate-500">
                        Data Pesanan
                    </span>

                </div>


                {{-- Responsive Table --}}
                <div class="overflow-x-auto">

                    <table class="w-full min-w-[1600px]">

                        <thead class="bg-slate-100 dark:bg-slate-800">

                            <tr>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    No
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    ID Pesanan
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Pelanggan
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Pengambilan
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Produk
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Total Harga
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Pembayaran
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Status Pesanan
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Status Pembayaran
                                </th>

                                <th class="px-5 py-3 text-left text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Tanggal
                                </th>

                                <th class="px-5 py-3 text-center text-xs font-semibold text-slate-600 dark:text-slate-300 whitespace-nowrap">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800">

                            @forelse ($pesanans as $pesanan)

                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">

                                    {{-- No --}}
                                    <td class="px-5 py-4">

                                        <span class="text-sm text-slate-500 dark:text-slate-400">
                                            {{ $pesanans->firstItem() + $loop->index }}
                                        </span>

                                    </td>


                                    {{-- ID Pesanan --}}
                                    <td class="px-5 py-4">

                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 text-sm font-medium">
                                            #{{ $pesanan->kode_transaksi }}
                                        </span>

                                    </td>


                                    {{-- Pelanggan --}}
                                    <td class="px-5 py-4">

                                        <div class="flex items-center gap-3">

                                            <div class="w-8 h-8 bg-slate-100 dark:bg-slate-800 rounded-md flex items-center justify-center">

                                                <svg class="w-4 h-4 text-slate-500 dark:text-slate-400" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>

                                            </div>

                                            <div>

                                                <span class="text-sm font-medium text-slate-800 dark:text-slate-100 block">
                                                    {{ $pesanan->user->name ?? '-' }}
                                                </span>

                                                @if ($pesanan->user && $pesanan->user->email)
                                                    <span class="text-xs text-slate-400 dark:text-slate-500 block mt-0.5">
                                                        {{ $pesanan->user->email }}
                                                    </span>
                                                @endif

                                            </div>

                                        </div>

                                    </td>


                                    {{-- Pengambilan --}}
                                    <td class="px-5 py-4">

                                        @php
                                            $pengambilan = strtolower($pesanan->delivery_method ?? '');
                                        @endphp


                                        @if ($pengambilan === 'pickup')
                                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700">
                                                Pick Up
                                            </span>

                                        @elseif ($pengambilan === 'delivery')
                                            <div class="flex items-start gap-3">

                                                <div class="w-8 h-8 shrink-0 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 flex items-center justify-center">

                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M3 7h11v10H3zM14 10h4l3 3v4h-7V10z" />
                                                        <circle cx="7" cy="19" r="2" stroke-width="2" />
                                                        <circle cx="17" cy="19" r="2" stroke-width="2" />
                                                    </svg>

                                                </div>


                                                <div class="min-w-[220px]">

                                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 text-xs font-medium">
                                                        DELIVERY
                                                    </span>


                                                    @if ($pesanan->deliveryAddress)
                                                        <p class="text-sm font-medium text-slate-800 dark:text-slate-100 mt-2">
                                                            {{ $pesanan->deliveryAddress->label ?? 'Alamat Pengiriman' }}
                                                        </p>

                                                        <p class="text-xs font-medium text-slate-600 dark:text-slate-300 mt-1">
                                                            {{ $pesanan->deliveryAddress->recipient_name ?? '-' }}
                                                        </p>

                                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                                            {{ $pesanan->deliveryAddress->phone ?? '-' }}
                                                        </p>

                                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 leading-relaxed">
                                                            {{ $pesanan->deliveryAddress->address ?? '-' }}
                                                        </p>
                                                    @else
                                                        <div class="mt-2 p-2 rounded-lg bg-red-50 dark:bg-red-950/40 border border-red-100">
                                                            <p class="text-xs text-red-600 dark:text-red-400 font-semibold">
                                                                Alamat tidak ditemukan
                                                            </p>
                                                        </div>
                                                    @endif

                                                </div>

                                            </div>

                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700 text-xs font-medium">
                                                Belum ditentukan
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Produk --}}
                                    <td class="px-5 py-4">

                                        @if ($pesanan->details && $pesanan->details->count())
                                            <div class="space-y-2 min-w-[280px]">

                                                @foreach ($pesanan->details as $detail)
                                                    <div class="flex items-center gap-3 p-2 rounded-lg bg-slate-50 dark:bg-slate-800/50 border border-slate-200 dark:border-slate-700">

                                                        {{-- Gambar Produk --}}
                                                        <div class="w-10 h-10 shrink-0 rounded-md bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 overflow-hidden flex items-center justify-center">

                                                            @if ($detail->product && $detail->product->gambar)
                                                                <img src="{{ asset('storage/' . $detail->product->gambar) }}"
                                                                    alt="{{ $detail->product->nama_produk ?? 'Produk' }}"
                                                                    class="w-full h-full object-cover">
                                                            @else
                                                                <svg class="w-5 h-5 text-slate-400 dark:text-slate-500"
                                                                    fill="none" stroke="currentColor"
                                                                    viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round" stroke-width="2"
                                                                        d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                                                </svg>
                                                            @endif

                                                        </div>


                                                        {{-- Informasi Produk --}}
                                                        <div class="min-w-0 flex-1">

                                                            <p class="text-sm font-medium text-slate-800 dark:text-slate-100 truncate">
                                                                {{ $detail->product->nama_produk ?? 'Produk dihapus' }}
                                                            </p>

                                                            <div class="flex items-center gap-2 mt-0.5">

                                                                <span class="text-xs text-slate-500 dark:text-slate-400">
                                                                    {{ $detail->qty ?? 0 }} ×
                                                                </span>

                                                                <span class="text-xs font-medium text-slate-800 dark:text-slate-100">
                                                                    Rp {{ number_format($detail->harga ?? 0, 0, ',', '.') }}
                                                                </span>

                                                            </div>

                                                        </div>

                                                    </div>
                                                @endforeach

                                            </div>
                                        @else
                                            <span class="text-sm text-slate-400 dark:text-slate-500">
                                                Tidak ada produk
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Total Harga --}}
                                    <td class="px-5 py-4 whitespace-nowrap">

                                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                                            Rp {{ number_format($pesanan->total_harga ?? 0, 0, ',', '.') }}
                                        </span>

                                    </td>


                                    {{-- Pembayaran --}}
                                    <td class="px-5 py-4">

                                        @php
                                            $pembayaran = strtolower($pesanan->payment_method ?? '-');
                                        @endphp


                                        @if ($pembayaran === 'qris')
                                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700">
                                                QRIS
                                            </span>
                                        @elseif ($pembayaran === 'cash')
                                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700">
                                                Cash
                                            </span>
                                        @elseif ($pembayaran === 'e-wallet' || $pembayaran === 'ewallet' || $pembayaran === 'dana')
                                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700">
                                                E-Wallet
                                            </span>
                                        @elseif ($pembayaran === 'cod')
                                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700">
                                                COD
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-medium rounded-md bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-100 border border-slate-200 dark:border-slate-700">
                                                {{ ucfirst($pembayaran) }}
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Status Pesanan --}}
                                    <td class="px-5 py-4">

                                        @php
                                            $status = strtolower($pesanan->status ?? '');
                                        @endphp


                                        @switch($status)
                                            @case('processed')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded-md bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200">
                                                    <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                                                    Diproses
                                                </span>
                                            @break

                                            @case('shipped')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded-md bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300 border border-witchen-200 dark:border-witchen-800">
                                                    <span class="w-1.5 h-1.5 bg-witchen-500 rounded-full"></span>
                                                    Dikirim
                                                </span>
                                            @break

                                            @case('completed')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                                    Selesai
                                                </span>
                                            @break

                                            @case('cancelled')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded-md bg-red-50 dark:bg-red-950/40 text-red-700 dark:text-red-400 border border-red-200">
                                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                                    Dibatalkan
                                                </span>
                                            @break

                                            @default
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded-md bg-slate-50 dark:bg-slate-800/50 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span>
                                                    {{ ucfirst($status ?: 'Belum diproses') }}
                                                </span>
                                        @endswitch


                                        @if ($pesanan->received())
                                            <div class="mt-1.5">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                                    Diterima Pembeli
                                                </span>
                                            </div>
                                        @endif


                                        @if ($pesanan->returnRequest && $pesanan->returnRequest->isPending())
                                            <div class="mt-1.5">
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded-md bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200">
                                                    <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                                                    Return Pending
                                                </span>
                                            </div>
                                        @endif

                                    </td>


                                    {{-- Status Pembayaran --}}
                                    <td class="px-5 py-4">

                                        @php
                                            $paymentStatus = strtolower($pesanan->payment_status ?? '');
                                        @endphp


                                        @switch($paymentStatus)
                                            @case('paid')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded-md bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                                    Sudah Dibayar
                                                </span>
                                            @break

                                            @case('unpaid')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded-md bg-red-50 dark:bg-red-950/40 text-red-700 dark:text-red-400 border border-red-200">
                                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                                    Belum Dibayar
                                                </span>
                                            @break

                                            @case('pending')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded-md bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border border-amber-200">
                                                    <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                                                    Pending
                                                </span>
                                            @break

                                            @default
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-medium rounded-md bg-slate-50 dark:bg-slate-800/50 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700">
                                                    <span class="w-1.5 h-1.5 bg-slate-400 rounded-full"></span>
                                                    {{ ucfirst($paymentStatus ?: 'Belum ada') }}
                                                </span>
                                        @endswitch

                                    </td>


                                    {{-- Tanggal --}}
                                    <td class="px-5 py-4 whitespace-nowrap">

                                        <div class="text-sm font-medium text-slate-800 dark:text-slate-100">
                                            {{ $pesanan->transaction_date ? $pesanan->transaction_date->format('d/m/Y') : '-' }}
                                        </div>

                                        <div class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">
                                            {{ $pesanan->transaction_date ? $pesanan->transaction_date->format('H:i') : '' }}
                                        </div>

                                    </td>


                                    {{-- Aksi --}}
                                    <td class="px-5 py-4">

                                        @php
                                            $statusPesanan = strtolower($pesanan->status ?? 'pending');
                                            $bolehDiproses = in_array($statusPesanan, ['pending', 'paid']);
                                            $bolehDiselesaikan = $statusPesanan === 'processed';
                                        @endphp


                                        <div class="flex gap-2 justify-center">

                                            {{-- TOMBOL PROSES --}}
                                            <form action="{{ route('admin.pesanan.status', $pesanan->id) }}"
                                                method="POST">

                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden" name="status" value="processed">

                                                <button type="submit" {{ !$bolehDiproses ? 'disabled' : '' }}
                                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-md transition-colors
                                                    {{ $bolehDiproses
                                                        ? 'bg-amber-50 dark:bg-amber-950/40 hover:bg-amber-100 dark:hover:bg-amber-900/40 text-amber-700 dark:text-amber-400'
                                                        : 'bg-slate-50 dark:bg-slate-800/50 text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-slate-700 cursor-not-allowed' }}">

                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>

                                                    Proses

                                                </button>

                                            </form>


                                            {{-- TOMBOL SELESAI --}}
                                            <form action="{{ route('admin.pesanan.status', $pesanan->id) }}"
                                                method="POST">

                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden" name="status" value="completed">

                                                <button type="submit" {{ !$bolehDiselesaikan ? 'disabled' : '' }}
                                                    class="inline-flex items-center gap-1.5 px-3 py-2 text-xs font-medium rounded-md transition-colors
                                                    {{ $bolehDiselesaikan
                                                        ? 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700'
                                                        : 'bg-slate-50 dark:bg-slate-800/50 text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-slate-700 cursor-not-allowed' }}">

                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>

                                                    Selesai

                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="11" class="px-5 py-14 text-center">

                                        <div class="flex flex-col items-center">

                                            <div class="w-12 h-12 bg-slate-100 dark:bg-slate-800 rounded-lg flex items-center justify-center mb-3">

                                                <svg class="w-6 h-6 text-slate-400 dark:text-slate-500" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a3 3 0 006 0" />
                                                </svg>

                                            </div>

                                            <p class="text-sm font-medium text-slate-600 dark:text-slate-300">
                                                Belum ada data pesanan
                                            </p>

                                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                                Pesanan pelanggan akan muncul di sini.
                                            </p>

                                        </div>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- PAGINATION --}}
                @if ($pesanans->hasPages())
                    <div class="px-5 py-4 border-t border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/50">
                        {{ $pesanans->withQueryString()->links() }}
                    </div>
                @endif

            </div>

        </div>

    </div>

</x-app-layout>
