<x-app-layout>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-800/50 py-6">

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- =========================================================
                HEADER
            ========================================================== --}}
            <div class="flex flex-col sm:flex-row sm:items-center
                        sm:justify-between gap-4 mb-6">

                <div>
                    <h1 class="text-2xl font-semibold text-slate-800 dark:text-slate-100">
                        Dashboard Admin
                    </h1>

                    <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                        Ringkasan aktivitas dan penjualan
                    </p>
                </div>

                <div>
                    <a href="{{ route('admin.dashboard.pdf') }}" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-800 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export PDF
                    </a>
                </div>
            </div>


            {{-- =========================================================
                STATISTIC CARDS
            ========================================================== --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5
                        gap-4 mb-6">


                {{-- PELANGGAN --}}
                <div class="bg-white dark:bg-slate-800
                            border border-slate-200 dark:border-slate-700
                            rounded-lg
                            p-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Total Pelanggan
                            </p>

                            <h2 id="count-pelanggan" class="text-2xl font-semibold
                                       text-slate-800 dark:text-slate-100 mt-2">
                                {{ number_format($totalPelanggan) }}
                            </h2>

                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                Pelanggan terdaftar
                            </p>
                        </div>

                        <div class="w-10 h-10
                                    bg-slate-100 dark:bg-slate-800
                                    rounded-lg
                                    flex items-center justify-center">

                            {{-- User Icon --}}
                            <svg class="w-5 h-5 text-slate-600 dark:text-slate-300"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M15 19a4 4 0 00-8 0
                                       M11 11a4 4 0 100-8
                                       4 4 0 000 8z
                                       M19 8v4m2-2h-4"/>

                            </svg>

                        </div>

                    </div>

                </div>


                {{-- PRODUK --}}
                <div class="bg-white dark:bg-slate-800
                            border border-slate-200 dark:border-slate-700
                            rounded-lg
                            p-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Total Produk
                            </p>

                            <h2 id="count-produk" class="text-2xl font-semibold
                                       text-slate-800 dark:text-slate-100 mt-2">
                                {{ number_format($totalProduk) }}
                            </h2>

                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                Produk dalam sistem
                            </p>
                        </div>

                        <div class="w-10 h-10
                                    bg-slate-100 dark:bg-slate-800
                                    rounded-lg
                                    flex items-center justify-center">

                            {{-- Box Icon --}}
                            <svg class="w-5 h-5 text-slate-600 dark:text-slate-300"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M4 7l8-4 8 4
                                       M4 7v10l8 4 8-4V7
                                       M4 7l8 4 8-4
                                       M12 11v10"/>

                            </svg>

                        </div>

                    </div>

                </div>


                {{-- PESANAN --}}
                <div class="bg-white dark:bg-slate-800
                            border border-slate-200 dark:border-slate-700
                            rounded-lg
                            p-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Total Pesanan
                            </p>

                            <h2 id="count-pesanan" class="text-2xl font-semibold
                                       text-slate-800 dark:text-slate-100 mt-2">
                                {{ number_format($totalPesanan) }}
                            </h2>

                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                Seluruh transaksi
                            </p>
                        </div>

                        <div class="w-10 h-10
                                    bg-slate-100 dark:bg-slate-800
                                    rounded-lg
                                    flex items-center justify-center">

                            {{-- Shopping Bag Icon --}}
                            <svg class="w-5 h-5 text-slate-600 dark:text-slate-300"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M6 8h12l1 13H5L6 8z
                                       M9 8a3 3 0 016 0"/>

                            </svg>

                        </div>

                    </div>

                </div>


                {{-- RETURN --}}
                <div class="bg-white dark:bg-slate-800
                            border border-slate-200 dark:border-slate-700
                            rounded-lg
                            p-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Total Return
                            </p>

                            <h2 id="count-return" class="text-2xl font-semibold
                                       text-slate-800 dark:text-slate-100 mt-2">
                                {{ number_format($totalReturn) }}
                            </h2>

                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                Pengajuan return pesanan
                            </p>
                        </div>

                        <div class="w-10 h-10
                                    bg-rose-50
                                    rounded-lg
                                    flex items-center justify-center">

                            {{-- Return Arrow Icon --}}
                            <svg class="w-5 h-5 text-rose-500"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>

                            </svg>

                        </div>

                    </div>

                </div>


                {{-- PENDAPATAN --}}
                <div class="bg-white dark:bg-slate-800
                            border border-slate-200 dark:border-slate-700
                            rounded-lg
                            p-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-500 dark:text-slate-400">
                                Total Pendapatan
                            </p>

                            <h2 id="count-pendapatan" class="text-xl font-semibold
                                       text-slate-800 dark:text-slate-100 mt-2">
                                Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                            </h2>

                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                                Transaksi telah dibayar
                            </p>
                        </div>

                        <div class="w-10 h-10
                                    bg-emerald-50
                                    rounded-lg
                                    flex items-center justify-center">

                            {{-- Money Icon --}}
                            <svg class="w-5 h-5 text-emerald-600"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.8"
                                    d="M12 6v12
                                       M16 8.5c0-1.1-1.8-2-4-2s-4 .9-4 2
                                       1.8 2 4 2 4 .9 4 2-1.8 2-4 2-4-.9-4-2"/>

                            </svg>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                GRAFIK DAN STATUS
            ========================================================== --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">


                {{-- GRAFIK PESANAN --}}
                <div class="lg:col-span-2
                            bg-white dark:bg-slate-800
                            border border-slate-200 dark:border-slate-700
                            rounded-lg
                            p-5">

                    <div class="flex items-center justify-between mb-5">

                        <div>
                            <h3 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                                Aktivitas Pesanan
                            </h3>

                            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                                Jumlah pesanan dalam 7 hari terakhir
                            </p>
                        </div>

                        <span class="text-xs
                                     px-2.5 py-1
                                     border border-slate-200 dark:border-slate-700
                                     rounded-md
                                     text-slate-500 dark:text-slate-400
                                     bg-slate-50 dark:bg-slate-800/50">

                            7 Hari

                        </span>

                    </div>

                    <div class="h-72">
                        <canvas id="orderChart"></canvas>
                    </div>

                </div>


                {{-- STATUS PESANAN --}}
                <div class="bg-white dark:bg-slate-800
                            border border-slate-200 dark:border-slate-700
                            rounded-lg
                            p-5">

                    <div class="mb-5">

                        <h3 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Status Pesanan
                        </h3>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Kondisi pesanan saat ini
                        </p>

                    </div>


                    {{-- PENDING --}}
                    <div class="flex items-center justify-between
                                py-3
                                border-b border-slate-100 dark:border-slate-800">

                        <div class="flex items-center gap-3">

                            <div class="w-8 h-8
                                        bg-amber-50 dark:bg-amber-950/40
                                        rounded-md
                                        flex items-center justify-center">

                                <svg class="w-4 h-4 text-amber-600 dark:text-amber-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M12 7v5l3 2"/>

                                    <circle cx="12"
                                        cy="12"
                                        r="9"
                                        stroke-width="1.8"/>

                                </svg>

                            </div>

                            <span class="text-sm text-slate-700 dark:text-slate-200">
                                Pending
                            </span>

                        </div>

                        <span id="count-pending" class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                            {{ $pesananPending }}
                        </span>

                    </div>


                    {{-- PROCESSED --}}
                    <div class="flex items-center justify-between
                                py-3
                                border-b border-slate-100 dark:border-slate-800">

                        <div class="flex items-center gap-3">

                            <div class="w-8 h-8
                                        bg-witchen-50 dark:bg-witchen-950
                                        rounded-md
                                        flex items-center justify-center">

                                <svg class="w-4 h-4 text-witchen-600 dark:text-witchen-400"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="1.8"
                                        d="M7 4h10
                                           v16H7z
                                           M9 8h6
                                           M9 12h6
                                           M9 16h4"/>

                                </svg>

                            </div>

                            <span class="text-sm text-slate-700 dark:text-slate-200">
                                Diproses
                            </span>

                        </div>

                        <span id="count-processed" class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                            {{ $pesananProcessed }}
                        </span>

                    </div>


                    {{-- SELESAI --}}
                    <div class="flex items-center justify-between
                                py-3">

                        <div class="flex items-center gap-3">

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
                                        stroke-width="1.8"
                                        d="M9 12l2 2 4-4"/>

                                </svg>

                            </div>

                            <span class="text-sm text-slate-700 dark:text-slate-200">
                                Selesai
                            </span>

                        </div>

                        <span id="count-selesai" class="text-sm font-semibold text-slate-800 dark:text-slate-100">
                            {{ $pesananSelesai }}
                        </span>

                    </div>

                </div>

            </div>


            {{-- =========================================================
                PESANAN TERBARU
            ========================================================== --}}
            <div class="bg-white dark:bg-slate-800
                        border border-slate-200 dark:border-slate-700
                        rounded-lg
                        overflow-hidden">

                <div class="px-5 py-4
                            border-b border-slate-200 dark:border-slate-700
                            flex flex-col sm:flex-row
                            sm:items-center
                            sm:justify-between gap-3">

                    <div>

                        <h3 class="text-base font-semibold text-slate-800 dark:text-slate-100">
                            Pesanan Terbaru
                        </h3>

                        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                            Lima transaksi terbaru dari pelanggan
                        </p>

                    </div>

                    <a href="{{ route('admin.pesanan.index') }}"
                       class="text-sm font-medium
                              text-emerald-600
                              hover:text-emerald-700">

                        Lihat Semua

                    </a>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead class="bg-slate-50 dark:bg-slate-800/50">

                            <tr>

                                <th class="px-5 py-3 text-left
                                           text-xs font-medium
                                           text-slate-500 dark:text-slate-400">

                                    Transaksi

                                </th>

                                <th class="px-5 py-3 text-left
                                           text-xs font-medium
                                           text-slate-500 dark:text-slate-400">

                                    Pelanggan

                                </th>

                                <th class="px-5 py-3 text-left
                                           text-xs font-medium
                                           text-slate-500 dark:text-slate-400">

                                    Pembayaran

                                </th>

                                <th class="px-5 py-3 text-left
                                           text-xs font-medium
                                           text-slate-500 dark:text-slate-400">

                                    Total

                                </th>

                                <th class="px-5 py-3 text-left
                                           text-xs font-medium
                                           text-slate-500 dark:text-slate-400">

                                    Status

                                </th>

                            </tr>

                        </thead>


                        <tbody id="table-pesanan-terbaru" class="divide-y divide-slate-100 dark:divide-slate-800">

                            @forelse($pesananTerbaru as $pesanan)

                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">

                                    {{-- TRANSAKSI --}}
                                    <td class="px-5 py-4">

                                        <p class="text-sm font-medium
                                                  text-slate-800 dark:text-slate-100">

                                            {{ $pesanan->kode_transaksi }}

                                        </p>

                                        <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">

                                            {{ $pesanan->transaction_date?->format('d M Y, H:i') }}

                                        </p>

                                    </td>


                                    {{-- PELANGGAN --}}
                                    <td class="px-5 py-4">

                                        <div class="flex items-center gap-3">

                                            <div class="w-8 h-8
                                                        rounded-full
                                                        bg-slate-100 dark:bg-slate-800
                                                        flex items-center
                                                        justify-center">

                                                <span class="text-xs font-semibold
                                                             text-slate-600 dark:text-slate-300">

                                                    {{ strtoupper(substr($pesanan->user->name ?? 'P', 0, 1)) }}

                                                </span>

                                            </div>

                                            <div>

                                                <p class="text-sm font-medium
                                                          text-slate-800 dark:text-slate-100">

                                                    {{ $pesanan->user->name ?? '-' }}

                                                </p>

                                                <p class="text-xs text-slate-400 dark:text-slate-500">

                                                    {{ $pesanan->user->email ?? '-' }}

                                                </p>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- PEMBAYARAN --}}
                                    <td class="px-5 py-4">

                                        @php

                                            $paymentLabels = [
                                                'transfer' => 'Transfer',
                                                'qris' => 'QRIS',
                                                'ewallet' => 'E-Wallet',
                                                'cod' => 'COD',
                                            ];

                                        @endphp

                                        <span class="text-xs
                                                     text-slate-600 dark:text-slate-300">

                                            {{ $paymentLabels[$pesanan->payment_method] ?? ucfirst($pesanan->payment_method) }}

                                        </span>

                                    </td>


                                    {{-- TOTAL --}}
                                    <td class="px-5 py-4">

                                        <span class="text-sm font-medium
                                                     text-slate-800 dark:text-slate-100">

                                            Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}

                                        </span>

                                    </td>


                                    {{-- STATUS --}}
                                    <td class="px-5 py-4">

                                        @php

                                            $statusClass = match($pesanan->status) {

                                                'pending' =>
                                                    'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400',

                                                'paid' =>
                                                    'bg-emerald-50 text-emerald-700',

                                                'processed' =>
                                                    'bg-witchen-50 dark:bg-witchen-950 text-witchen-700 dark:text-witchen-300',

                                                'shipped' =>
                                                    'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200',

                                                'completed' =>
                                                    'bg-green-50 dark:bg-green-950/40 text-green-700 dark:text-green-400',

                                                'cancelled' =>
                                                    'bg-red-50 dark:bg-red-950/40 text-red-700 dark:text-red-400',

                                                default =>
                                                    'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300',

                                            };

                                            $statusLabel = match($pesanan->status) {

                                                'pending' => 'Pending',

                                                'paid' => 'Dibayar',

                                                'processed' => 'Diproses',

                                                'shipped' => 'Dikirim',

                                                'completed' => 'Selesai',

                                                'cancelled' => 'Dibatalkan',

                                                default => ucfirst($pesanan->status),

                                            };

                                        @endphp

                                        <span class="inline-flex
                                                     px-2.5 py-1
                                                     rounded-md
                                                     text-xs font-medium
                                                     {{ $statusClass }}">

                                            {{ $statusLabel }}

                                        </span>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5"
                                        class="px-5 py-12 text-center">

                                        <div class="flex flex-col items-center">

                                            <div class="w-10 h-10
                                                        rounded-lg
                                                        bg-slate-100 dark:bg-slate-800
                                                        flex items-center
                                                        justify-center
                                                        mb-3">

                                                <svg class="w-5 h-5 text-slate-400 dark:text-slate-500"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    viewBox="0 0 24 24">

                                                    <path stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.8"
                                                        d="M6 7h12l1 13H5L6 7z
                                                           M9 7a3 3 0 016 0"/>

                                                </svg>

                                            </div>

                                            <p class="text-sm font-medium
                                                      text-slate-600 dark:text-slate-300">

                                                Belum ada pesanan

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

            </div>

        </div>

    </div>


    {{-- =========================================================
        CHART.JS
    ========================================================== --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const labels = @json(
                $tanggal->map(
                    fn ($date) =>
                    \Carbon\Carbon::parse($date)
                        ->locale('id')
                        ->translatedFormat('d M')
                )
            );

            const orderData = @json($grafikPesanan);

            const orderChart = new Chart(
                document.getElementById('orderChart'),
                {

                    type: 'line',

                    data: {

                        labels: labels,

                        datasets: [{

                            label: 'Pesanan',

                            data: orderData,

                            borderColor: '#059669',

                            backgroundColor: 'rgba(5, 150, 105, 0.08)',

                            borderWidth: 2,

                            tension: 0.25,

                            fill: true,

                            pointRadius: 3,

                            pointHoverRadius: 5,

                            pointBackgroundColor: '#059669',

                            pointBorderWidth: 0

                        }]

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        interaction: {

                            intersect: false,

                            mode: 'index'

                        },

                        plugins: {

                            legend: {

                                display: false

                            }

                        },

                        scales: {

                            y: {

                                beginAtZero: true,

                                ticks: {

                                    precision: 0,

                                    color: '#64748b'

                                },

                                grid: {

                                    color: '#f1f5f9',

                                    drawBorder: false

                                }

                            },

                            x: {

                                ticks: {

                                    color: '#64748b'

                                },

                                grid: {

                                    display: false

                                }

                            }

                        }

                    }

                }
            );

            // AJAX Polling for Real-time Updates
            setInterval(() => {
                fetch('{{ route('admin.dashboard.data') }}')
                    .then(response => response.json())
                    .then(data => {
                        // Update Stat Cards
                        document.getElementById('count-pelanggan').innerText = data.totalPelanggan;
                        document.getElementById('count-produk').innerText = data.totalProduk;
                        document.getElementById('count-pesanan').innerText = data.totalPesanan;
                        document.getElementById('count-pendapatan').innerText = data.totalPendapatan;
                        document.getElementById('count-return').innerText = data.totalReturn;

                        // Update Status Cards
                        document.getElementById('count-pending').innerText = data.pesananPending;
                        document.getElementById('count-processed').innerText = data.pesananProcessed;
                        document.getElementById('count-selesai').innerText = data.pesananSelesai;

                        // Update Chart
                        orderChart.data.labels = data.labels;
                        orderChart.data.datasets[0].data = data.grafikPesanan;
                        orderChart.update();

                        // Update Table
                        const tbody = document.getElementById('table-pesanan-terbaru');
                        tbody.innerHTML = '';

                        if (data.pesananTerbaru.length === 0) {
                            tbody.innerHTML = `
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-10 h-10 rounded-lg bg-slate-100 dark:bg-slate-800 flex items-center justify-center mb-3">
                                                <svg class="w-5 h-5 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 7h12l1 13H5L6 7z M9 7a3 3 0 016 0"/>
                                                </svg>
                                            </div>
                                            <p class="text-sm font-medium text-slate-600 dark:text-slate-300">Belum ada pesanan</p>
                                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">Pesanan pelanggan akan muncul di sini.</p>
                                        </div>
                                    </td>
                                </tr>
                            `;
                        } else {
                            data.pesananTerbaru.forEach(pesanan => {
                                tbody.innerHTML += `
                                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-800">
                                        <td class="px-5 py-4">
                                            <p class="text-sm font-medium text-slate-800 dark:text-slate-100">${pesanan.kode_transaksi}</p>
                                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">${pesanan.transaction_date}</p>
                                        </td>
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                                                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-300">${pesanan.user_initial}</span>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-medium text-slate-800 dark:text-slate-100">${pesanan.user_name}</p>
                                                    <p class="text-xs text-slate-400 dark:text-slate-500">${pesanan.user_email}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="text-xs text-slate-600 dark:text-slate-300">${pesanan.payment_method}</span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="text-sm font-medium text-slate-800 dark:text-slate-100">${pesanan.total_harga}</span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <span class="inline-flex px-2.5 py-1 rounded-md text-xs font-medium ${pesanan.status_class}">
                                                ${pesanan.status_label}
                                            </span>
                                        </td>
                                    </tr>
                                `;
                            });
                        }
                    })
                    .catch(error => console.error('Error fetching realtime dashboard data:', error));
            }, 5000);

        });

    </script>

</x-app-layout>

