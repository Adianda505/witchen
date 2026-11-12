<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Dashboard Admin</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333333;
            line-height: 1.4;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #059669;
            padding-bottom: 10px;
        }

        .header h2 {
            margin: 0 0 5px 0;
            color: #0f172a;
            font-size: 18px;
            text-transform: uppercase;
        }

        .header p {
            margin: 2px 0;
            color: #64748b;
            font-size: 10px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 15px;
            margin-bottom: 8px;
            border-left: 4px solid #059669;
            padding-left: 8px;
        }

        .stats-grid {
            width: 100%;
            margin-bottom: 15px;
        }

        .stats-grid td {
            width: 20%;
            padding: 8px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            vertical-align: top;
        }

        .stat-label {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            font-weight: bold;
        }

        .stat-value {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 4px;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            margin-bottom: 15px;
        }

        table.data-table th {
            background-color: #f1f5f9;
            color: #334155;
            font-weight: bold;
            font-size: 10px;
            text-align: left;
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
        }

        table.data-table td {
            border: 1px solid #e2e8f0;
            padding: 6px 8px;
            font-size: 10px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }

        .badge-pending { background-color: #fef3c7; color: #92400e; }
        .badge-paid { background-color: #d1fae5; color: #065f46; }
        .badge-processed { background-color: #e0f2fe; color: #075985; }
        .badge-shipped { background-color: #f1f5f9; color: #334155; }
        .badge-completed { background-color: #dcfce7; color: #166534; }
        .badge-cancelled { background-color: #fee2e2; color: #991b1b; }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 9px;
            color: #94a3b8;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN RINGKASAN DASHBOARD ADMIN</h2>
        <p>WITCHEN - SISTEM PEMESANAN KULINER</p>
        <p>Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
    </div>

    {{-- STATISTIK UTAMA --}}
    <div class="section-title">Ringkasan Statistik Utama</div>
    <table class="stats-grid" cellspacing="5">
        <tr>
            <td>
                <div class="stat-label">Total Pelanggan</div>
                <div class="stat-value">{{ number_format($totalPelanggan) }}</div>
            </td>
            <td>
                <div class="stat-label">Total Produk</div>
                <div class="stat-value">{{ number_format($totalProduk) }}</div>
            </td>
            <td>
                <div class="stat-label">Total Pesanan</div>
                <div class="stat-value">{{ number_format($totalPesanan) }}</div>
            </td>
            <td>
                <div class="stat-label">Total Return</div>
                <div class="stat-value">{{ number_format($totalReturn) }}</div>
            </td>
            <td>
                <div class="stat-label">Total Pendapatan</div>
                <div class="stat-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    {{-- KONDISI STATUS PESANAN --}}
    <div class="section-title">Status Pesanan saat ini</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Status Pesanan</th>
                <th class="text-center">Jumlah Transaksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><span class="badge badge-pending">Pending</span> (Menunggu Konfirmasi/Proses)</td>
                <td class="text-center"><strong>{{ $pesananPending }}</strong></td>
            </tr>
            <tr>
                <td><span class="badge badge-processed">Diproses</span> (Sedang Disiapkan)</td>
                <td class="text-center"><strong>{{ $pesananProcessed }}</strong></td>
            </tr>
            <tr>
                <td><span class="badge badge-completed">Selesai</span> (Pesanan Selesai)</td>
                <td class="text-center"><strong>{{ $pesananSelesai }}</strong></td>
            </tr>
        </tbody>
    </table>

    {{-- AKTIVITAS PESANAN 7 HARI TERAKHIR --}}
    <div class="section-title">Aktivitas Pesanan (7 Hari Terakhir)</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th class="text-center">Jumlah Pesanan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($tanggal as $index => $date)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($date)->locale('id')->translatedFormat('l, d F Y') }}</td>
                    <td class="text-center">{{ $grafikPesanan[$index] ?? 0 }} pesanan</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- PESANAN TERBARU --}}
    <div class="section-title">5 Pesanan Terbaru</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Pembayaran</th>
                <th class="text-right">Total</th>
                <th class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pesananTerbaru as $index => $pesanan)
                @php
                    $paymentLabels = [
                        'transfer' => 'Transfer',
                        'qris' => 'QRIS',
                        'ewallet' => 'E-Wallet',
                        'cod' => 'COD',
                    ];

                    $badgeClass = match($pesanan->status) {
                        'pending' => 'badge-pending',
                        'paid' => 'badge-paid',
                        'processed' => 'badge-processed',
                        'shipped' => 'badge-shipped',
                        'completed' => 'badge-completed',
                        'cancelled' => 'badge-cancelled',
                        default => '',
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
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $pesanan->kode_transaksi }}</strong></td>
                    <td>{{ $pesanan->transaction_date?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ $pesanan->user->name ?? '-' }} ({{ $pesanan->user->email ?? '-' }})</td>
                    <td>{{ $paymentLabels[$pesanan->payment_method] ?? ucfirst($pesanan->payment_method) }}</td>
                    <td class="text-right">Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                    <td class="text-center">
                        <span class="badge {{ $badgeClass }}">{{ $statusLabel }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada pesanan terbaru.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh sistem Witchen pada {{ now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>
