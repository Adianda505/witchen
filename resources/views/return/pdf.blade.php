<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Laporan Data Return Pesanan</title>

    <style>
        @page {
            margin: 25px 20px 45px 20px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1e293b;
            margin: 0;
        }

        h1,
        h2,
        h3,
        p {
            margin: 0;
        }

        .header {
            text-align: center;
            margin-bottom: 14px;
        }

        .header h2 {
            font-size: 15px;
            letter-spacing: 0.5px;
        }

        .header p {
            margin-top: 4px;
            font-size: 9px;
            color: #64748b;
        }

        .meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .meta td {
            border: none;
            padding: 2px 0;
            font-size: 9px;
            color: #475569;
        }

        .meta td.label {
            width: 110px;
            font-weight: bold;
            color: #1e293b;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .summary td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            width: 16.6%;
            text-align: center;
        }

        .summary .box-title {
            display: block;
            font-size: 7.5px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .summary .box-value {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-top: 2px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data thead th {
            background-color: #e2e8f0;
            border: 1px solid #94a3b8;
            padding: 6px 5px;
            font-size: 8px;
            text-align: left;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        table.data tbody td {
            border: 1px solid #cbd5e1;
            padding: 5px;
            vertical-align: top;
        }

        table.data tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .text-center {
            text-align: center;
        }

        .nowrap {
            white-space: nowrap;
        }

        .muted {
            color: #64748b;
        }

        .badge {
            display: inline-block;
            padding: 1px 4px;
            font-size: 7.5px;
            font-weight: bold;
            border-radius: 3px;
            color: #fff;
            white-space: nowrap;
        }

        .badge-pending {
            background-color: #d97706;
        }

        .badge-approved {
            background-color: #059669;
        }

        .badge-rejected {
            background-color: #e11d48;
        }

        .badge-replace {
            background-color: #0369a1;
        }

        .badge-refund {
            background-color: #b45309;
        }

        .foto {
            border: 1px solid #cbd5e1;
        }

        .alasan {
            max-width: 165px;
        }

        .footer {
            position: fixed;
            bottom: -30px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
        }

        .page-number:after {
            content: counter(page);
        }
    </style>
</head>

<body>

    <div class="header">

        <h2>LAPORAN DATA RETURN PESANAN</h2>

        <p>
            Dicetak pada {{ now()->format('d/m/Y H:i') }}
            &middot; oleh {{ auth()->user()->name ?? 'Admin' }}
        </p>

    </div>


    <table class="meta">

        <tr>
            <td class="label">Filter Status</td>
            <td>{{ $statusLabel }}</td>

            <td class="label">Jumlah Data</td>
            <td>{{ $ringkasan['total'] }} pengajuan</td>
        </tr>

        <tr>
            <td class="label">Jenis Return</td>
            <td>
                Ganti Produk: {{ $ringkasan['replace'] }} &middot;
                Pengembalian Dana: {{ $ringkasan['refund'] }}
            </td>

            <td class="label">Periode</td>
            <td>Seluruh data</td>
        </tr>

    </table>


    <table class="summary">

        <tr>
            <td>
                <span class="box-title">Total</span>
                <span class="box-value">{{ $ringkasan['total'] }}</span>
            </td>

            <td>
                <span class="box-title">Menunggu</span>
                <span class="box-value">{{ $ringkasan['pending'] }}</span>
            </td>

            <td>
                <span class="box-title">Disetujui</span>
                <span class="box-value">{{ $ringkasan['approved'] }}</span>
            </td>

            <td>
                <span class="box-title">Ditolak</span>
                <span class="box-value">{{ $ringkasan['rejected'] }}</span>
            </td>

            <td>
                <span class="box-title">Ganti Produk</span>
                <span class="box-value">{{ $ringkasan['replace'] }}</span>
            </td>

            <td>
                <span class="box-title">Kembalikan Dana</span>
                <span class="box-value">{{ $ringkasan['refund'] }}</span>
            </td>
        </tr>

    </table>


    <table class="data">

        <thead>
            <tr>
                <th width="3%">No</th>
                <th width="9%">Pesanan</th>
                <th width="10%">Pelanggan</th>
                <th width="9%">Jenis Return</th>
                <th width="20%">Alasan</th>
                <th width="9%">Rekening / E-Wallet</th>
                <th width="9%">Status</th>
                <th width="8%">Diajukan</th>
                <th width="8%">Diputuskan</th>
                <th width="5%">Bukti</th>
            </tr>
        </thead>

        <tbody>

            @forelse ($rows as $row)

                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    <td class="nowrap">
                        #{{ $row['kode'] }}
                        <div class="muted">{{ $row['nama_pesanan'] }}</div>
                    </td>

                    <td>
                        {{ $row['pelanggan'] }}
                        <div class="muted">{{ $row['email'] }}</div>
                    </td>

                    <td>
                        <span class="badge {{ $row['jenis_class'] }}">
                            {{ $row['jenis'] }}
                        </span>
                        <div class="muted" style="margin-top: 3px;">
                            Bayar: {{ $row['pembayaran'] }}
                        </div>
                        <div class="muted">{{ $row['pengganti'] }}</div>
                    </td>

                    <td class="alasan">{{ $row['alasan'] }}</td>

                    <td>{{ $row['rekening'] }}</td>

                    <td>
                        <span class="badge {{ $row['status_class'] }}">
                            {{ $row['status'] }}
                        </span>
                    </td>

                    <td class="nowrap">{{ $row['diajukan'] }}</td>

                    <td class="nowrap">{{ $row['diputuskan'] }}</td>

                    <td class="text-center">
                        @if ($row['foto'])
                            <img src="{{ $row['foto']['src'] }}"
                                 width="{{ $row['foto']['width'] }}"
                                 height="{{ $row['foto']['height'] }}"
                                 alt="Bukti foto"
                                 class="foto">
                        @else
                            <span class="muted">-</span>
                        @endif
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="10" class="text-center">
                        Belum ada data pengajuan return
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>


    <div class="footer">
        Halaman <span class="page-number"></span> &middot;
        Dicetak oleh {{ auth()->user()->name ?? 'Admin' }} pada {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
