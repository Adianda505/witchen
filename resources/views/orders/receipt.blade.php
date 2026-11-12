<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran - {{ $order->kode_transaksi }}</title>
    <style>
        /* ========== RESET ========== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1a1a1a;
            background: #fff;
        }

        /* ========== RECEIPT CONTAINER ========== */
        .receipt {
            max-width: 380px;
            margin: 0 auto;
            padding: 25px 20px;
        }

        /* ========== HEADER ========== */
        .receipt-header {
            text-align: center;
            padding-bottom: 15px;
            border-bottom: 2px solid #1a1a1a;
        }

        .receipt-header .shop-name {
            font-size: 22px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #1a1a1a;
        }

        .receipt-header .shop-tagline {
            font-size: 9px;
            color: #666;
            margin-top: 3px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .receipt-header .shop-info {
            font-size: 9px;
            color: #888;
            margin-top: 8px;
            line-height: 1.5;
        }

        /* ========== SECTION DIVIDER ========== */
        .divider {
            border: none;
            border-top: 1px dashed #bbb;
            margin: 12px 0;
        }

        .divider-double {
            border: none;
            border-top: 2px solid #1a1a1a;
            margin: 12px 0;
        }

        /* ========== TRANSACTION INFO ========== */
        .transaction-info {
            padding: 5px 0;
        }

        .transaction-info .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
            font-size: 10px;
        }

        .transaction-info .info-row .label {
            color: #888;
        }

        .transaction-info .info-row .value {
            font-weight: bold;
            color: #333;
            text-align: right;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 2px 0;
            font-size: 10px;
            vertical-align: top;
        }

        .info-table .label {
            color: #888;
            width: 40%;
        }

        .info-table .value {
            color: #333;
            font-weight: bold;
            text-align: right;
        }

        /* ========== ITEMS TABLE ========== */
        .section-title {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #666;
            margin-bottom: 8px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            padding: 5px 0;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .items-table th.text-right {
            text-align: right;
        }

        .items-table th.text-center {
            text-align: center;
        }

        .items-table td {
            padding: 6px 0;
            font-size: 10px;
            border-bottom: 1px dotted #eee;
            vertical-align: top;
        }

        .items-table td.text-right {
            text-align: right;
        }

        .items-table td.text-center {
            text-align: center;
        }

        .items-table .product-name {
            font-weight: 600;
            color: #1a1a1a;
        }

        .items-table .product-price {
            font-size: 9px;
            color: #888;
        }

        /* ========== SUMMARY ========== */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .summary-table td {
            padding: 3px 0;
            font-size: 10px;
        }

        .summary-table .label {
            color: #666;
        }

        .summary-table .value {
            text-align: right;
            color: #333;
        }

        .summary-table .total-row td {
            padding-top: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #1a1a1a;
            border-top: 2px solid #1a1a1a;
        }

        /* ========== STATUS BADGES ========== */
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-paid {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-cod {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-completed {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-processed {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-default {
            background: #f3f4f6;
            color: #374151;
        }

        /* ========== DELIVERY INFO ========== */
        .delivery-info {
            padding: 5px 0;
        }

        .delivery-info p {
            font-size: 10px;
            line-height: 1.6;
            color: #333;
        }

        .delivery-info .info-label {
            color: #888;
            font-size: 9px;
        }

        /* ========== FOOTER ========== */
        .receipt-footer {
            text-align: center;
            padding-top: 15px;
        }

        .receipt-footer .thank-you {
            font-size: 12px;
            font-weight: bold;
            color: #1a1a1a;
        }

        .receipt-footer .footer-note {
            font-size: 8px;
            color: #aaa;
            margin-top: 8px;
            line-height: 1.5;
        }

        .receipt-footer .barcode {
            font-family: monospace;
            font-size: 14px;
            letter-spacing: 3px;
            margin-top: 10px;
            color: #333;
        }

        /* ========== PRINT STYLES ========== */
        @media print {
            body {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="receipt">

        {{-- ========== HEADER ========== --}}
        <div class="receipt-header">

            <div class="shop-name">Witchen</div>

            <div class="shop-tagline">Kitchen & Home Essentials</div>

            <div class="shop-info">
                Jl. Aria Wiratanudatar KM 1, Kp. Baru Desa Sukataris, Kecamatan Karangtengah Kabupaten Cianjur, Jawa Barat
<br>
                Telp: 083112726685 | witchen@email.com
            </div>

        </div>


        {{-- ========== TRANSACTION INFO ========== --}}
        <hr class="divider">

        <div class="transaction-info">

            <table class="info-table">

                <tr>
                    <td class="label">No. Transaksi</td>
                    <td class="value">#{{ $order->kode_transaksi }}</td>
                </tr>

                <tr>
                    <td class="label">Tanggal</td>
                    <td class="value">
                        {{ $order->transaction_date
                            ? $order->transaction_date->format('d/m/Y H:i')
                            : $order->created_at->format('d/m/Y H:i') }}
                    </td>
                </tr>

                <tr>
                    <td class="label">Pelanggan</td>
                    <td class="value">{{ $order->user->name ?? '-' }}</td>
                </tr>

                <tr>
                    <td class="label">Metode Bayar</td>
                    <td class="value">{{ strtoupper($order->payment_method ?? '-') }}</td>
                </tr>

                <tr>
                    <td class="label">Status Bayar</td>
                    <td class="value">
                        @switch($order->payment_status)
                            @case('paid')
                                <span class="badge badge-paid">Lunas</span>
                            @break
                            @case('cod')
                                <span class="badge badge-cod">COD</span>
                            @break
                            @default
                                <span class="badge badge-pending">Belum Bayar</span>
                        @endswitch
                    </td>
                </tr>

                <tr>
                    <td class="label">Status Pesanan</td>
                    <td class="value">
                        @switch($order->status)
                            @case('completed')
                                <span class="badge badge-completed">Selesai</span>
                            @break
                            @case('processed')
                                <span class="badge badge-processed">Diproses</span>
                            @break
                            @case('pending')
                                <span class="badge badge-pending">Menunggu</span>
                            @break
                            @default
                                <span class="badge badge-default">{{ ucfirst($order->status ?? '-') }}</span>
                        @endswitch
                    </td>
                </tr>

                <tr>
                    <td class="label">Pengambilan</td>
                    <td class="value">
                        {{ $order->delivery_method === 'delivery' ? 'Diantar' : 'Ambil di Toko' }}
                    </td>
                </tr>

            </table>

        </div>


        {{-- ========== DELIVERY INFO (if delivery) ========== --}}
        @if($order->delivery_method === 'delivery' && $order->delivery_address)

            <hr class="divider">

            <div class="delivery-info">

                <p class="section-title">Alamat Pengiriman</p>

                <table class="info-table">
                    <tr>
                        <td class="label">Penerima</td>
                        <td class="value">{{ $order->recipient_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Telepon</td>
                        <td class="value">{{ $order->recipient_phone ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Alamat</td>
                        <td class="value" style="font-weight:normal; font-size:9px;">
                            {{ $order->delivery_address }},
                            {{ $order->delivery_district }},
                            {{ $order->delivery_city }}
                            {{ $order->postal_code }}
                        </td>
                    </tr>
                </table>

            </div>

        @endif


        {{-- ========== ITEMS ========== --}}
        <hr class="divider">

        <p class="section-title">Detail Pesanan</p>

        <table class="items-table">

            <thead>
                <tr>
                    <th style="width: 50%">Produk</th>
                    <th class="text-center" style="width: 10%">Qty</th>
                    <th class="text-right" style="width: 20%">Harga</th>
                    <th class="text-right" style="width: 20%">Subtotal</th>
                </tr>
            </thead>

            <tbody>

                @foreach($order->details as $detail)
                    <tr>
                        <td>
                            <span class="product-name">
                                {{ $detail->product->nama_produk ?? 'Produk dihapus' }}
                            </span>
                        </td>
                        <td class="text-center">{{ $detail->qty }}</td>
                        <td class="text-right">
                            Rp {{ number_format($detail->harga, 0, ',', '.') }}
                        </td>
                        <td class="text-right">
                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach

            </tbody>

        </table>


        {{-- ========== SUMMARY ========== --}}
        <hr class="divider">

        <table class="summary-table">

            <tr>
                <td class="label">Subtotal Produk</td>
                <td class="value">
                    Rp {{ number_format($order->details->sum('subtotal'), 0, ',', '.') }}
                </td>
            </tr>

            @if($order->shipping_cost > 0)
                <tr>
                    <td class="label">Ongkos Kirim</td>
                    <td class="value">
                        Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                    </td>
                </tr>
            @endif

            <tr class="total-row">
                <td>TOTAL</td>
                <td class="value">
                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                </td>
            </tr>

        </table>


        {{-- ========== FOOTER ========== --}}
        <hr class="divider-double">

        <div class="receipt-footer">

            <div class="thank-you">Terima Kasih!</div>

            <div class="barcode">
                ||| {{ $order->kode_transaksi }} |||
            </div>

            <div class="footer-note">
                Struk ini merupakan bukti pembayaran yang sah.<br>
                Simpan sebagai bukti transaksi Anda.<br>
                Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}
            </div>

        </div>

    </div>

</body>
</html>
