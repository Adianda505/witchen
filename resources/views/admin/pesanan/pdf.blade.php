<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

    <title>Laporan Pesanan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
        }

        .header p {
            margin: 3px 0;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #f3f4f6;
            font-weight: bold;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 7px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="header">

        <h2>LAPORAN DATA PESANAN</h2>

        <p>
            Dicetak pada:
            {{ now()->format('d-m-Y H:i') }}
        </p>

    </div>


    <table>

        <thead>

            <tr>
                <th>No</th>
                <th>ID Pesanan</th>
                <th>Pelanggan</th>
                <th>Total Harga</th>
                <th>Pembayaran</th>
                <th>Status Pesanan</th>
                <th>Status Pembayaran</th>
                <th>Tanggal</th>
            </tr>

        </thead>

        <tbody>

            @forelse ($pesanans as $pesanan)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        #{{ $pesanan->kode_transaksi }}
                    </td>

                    <td>
                        {{ $pesanan->user->name ?? '-' }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($pesanan->total_harga ?? 0, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ strtoupper($pesanan->payment_method ?? '-') }}
                    </td>

                    <td>
                        {{ ucfirst($pesanan->status ?? '-') }}
                    </td>

                    <td>
                        {{ ucfirst($pesanan->payment_status ?? '-') }}
                    </td>

                    <td>
                        {{ $pesanan->transaction_date
                            ? $pesanan->transaction_date->format('d/m/Y H:i')
                            : '-' }}
                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="8" class="text-center">
                        Belum ada data pesanan
                    </td>

                </tr>

            @endforelse

        </tbody>

    </table>


    <p style="margin-top: 15px;">
        <strong>Total Pesanan:</strong>
        {{ $pesanans->count() }} pesanan
    </p>

</body>
</html>