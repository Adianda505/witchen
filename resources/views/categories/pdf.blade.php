<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Kategori</title>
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

        .muted {
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Kategori</h2>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i') }}</p>
        @if ($search)
            <p class="muted">Filter Pencarian: "{{ $search }}"</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Kategori</th>
                <th width="18%" class="text-center">Jumlah Produk</th>
                <th width="18%">Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dataKategori as $kategori)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $kategori->nama_kategori }}</td>
                    <td class="text-center">{{ number_format($kategori->products_count ?? 0, 0, ',', '.') }}</td>
                    <td>{{ $kategori->created_at ? $kategori->created_at->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center muted">Tidak ada data kategori yang ditemukan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>