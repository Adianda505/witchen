<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Stok Produk</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0;
            font-size: 18px;
        }

        .header p {
            margin: 6px 0 0 0;
            font-size: 11px;
            color: #475569;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            vertical-align: top;
        }

        th {
            background-color: #f1f5f9;
            text-align: left;
            font-weight: 600;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        td {
            font-size: 11px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .muted {
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Stok Produk</h2>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
        @if ($search)
            <p class="muted">Filter Pencarian: "{{ $search }}"</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Produk</th>
                <th width="20%">Kategori</th>
                <th width="12%" class="text-center">Stok Saat Ini</th>
                <th width="14%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $product->nama_produk }}</td>
                    <td>{{ $product->category?->nama_kategori ?? '-' }}</td>
                    <td class="text-center">{{ number_format($product->stok, 0, ',', '.') }} pcs</td>
                    <td class="text-center">
                        @if ($product->stok > 0)
                            Tersedia
                        @else
                            Habis
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center muted">Tidak ada data stok yang ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>