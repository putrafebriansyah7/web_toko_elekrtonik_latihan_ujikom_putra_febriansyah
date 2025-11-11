<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Penjualan</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            width: 300px;
            margin: 0 auto;
            padding: 10px;
        }
        .center {
            text-align: center;
        }
        .right {
            text-align: right;
        }
        .bold {
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 2px 0;
        }
        .total-line {
            border-top: 1px dashed #000;
            margin-top: 5px;
            padding-top: 5px;
        }
        @media print {
            body {
                width: 100%;
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="center">
        <h3>Warung Gadget Terbaru</h3>
        <p>Struk Penjualan</p>
    </div>

    <p><strong>No Bon:</strong> {{ $penjualan->NoBon }}</p>
    <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($penjualan->Tgl)->format('d/m/Y H:i:s') }}</p>
    <p><strong>Admin:</strong> {{ $penjualan->admin->Username ?? 'N/A' }}</p>

    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th class="right">Qty</th>
                <th class="right">Harga</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualan->detail_penjualans as $detail)
            @php
                $diskonPercent = $penjualan->diskon ?? 0;
                $hargaDiskon = $detail->harga * (1 - $diskonPercent / 100);
                $subtotal = $detail->jumlah * $hargaDiskon;
            @endphp
            <tr>
                <td>{{ $detail->barang->Nama_Barang ?? 'N/A' }}</td>
                <td class="right">{{ $detail->jumlah }}</td>
                <td class="right">Rp {{ number_format($hargaDiskon, 0) }}</td>
                <td class="right">Rp {{ number_format($subtotal, 0) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-line">
        <p class="right"><strong>Diskon: {{ $penjualan->diskon }}%</strong></p>
        <p class="right"><strong>Total: Rp {{ number_format($penjualan->total, 0) }}</strong></p>
        <p class="right"><strong>Bayar: Rp {{ number_format($penjualan->bayar, 0) }}</strong></p>
        <p class="right"><strong>Kembali: Rp {{ number_format($penjualan->kembali, 0) }}</strong></p>
        <p class="right"><strong>Status: {{ $penjualan->status }}</strong></p>
    </div>

    <div class="center">
        <p>Terima Kasih atas Kunjungan Anda!</p>
        <p>{{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
