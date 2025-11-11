@extends('layouts.app')

@section('content')
<h2>Detail Penjualan</h2>

<div class="card">
    <div class="card-body" id="receipt">
        <div class="text-center mb-4">
            <h4>Warung Gadget Terbaru</h4>
            <p>Struk Penjualan</p>
        </div>
        <h5 class="card-title">No Bon: {{ $penjualan->NoBon }}</h5>
        <p><strong>Admin:</strong> {{ $penjualan->admin->Username ?? 'N/A' }}</p>
        <p><strong>Tanggal:</strong> {{ $penjualan->Tgl }}</p>
        <p><strong>Diskon:</strong> {{ $penjualan->diskon }}%</p>

        <h6>Detail Barang:</h6>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penjualan->detail_penjualans as $detail)
                <tr>
                    <td>{{ $detail->barang->Nama_Barang ?? 'N/A' }}</td>
                    <td>{{ $detail->jumlah }}</td>
                    <td>Rp {{ number_format($detail->harga, 2) }}</td>
                    <td>Rp {{ number_format($detail->jumlah * $detail->harga, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p><strong>Total:</strong> Rp {{ number_format($penjualan->total, 2) }}</p>
        <p><strong>Bayar:</strong> Rp {{ number_format($penjualan->bayar, 2) }}</p>
        <p><strong>Kembali:</strong> Rp {{ number_format($penjualan->kembali, 2) }}</p>
        <p><strong>Status:</strong> {{ $penjualan->status }}</p>

        <div class="text-center mt-4">
            <p>Terima Kasih atas Kunjungan Anda!</p>
        </div>
    </div>
</div>

<div class="mt-3">
    <a href="{{ route('penjualan.printStruk', $penjualan) }}" target="_blank" class="btn btn-primary">Cetak Struk</a>
    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<script>
function printReceipt() {
    var printContents = document.getElementById('receipt').innerHTML;
    var originalContents = document.body.innerHTML;
    document.body.innerHTML = printContents;
    window.print();
    document.body.innerHTML = originalContents;
}
</script>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #receipt, #receipt * {
        visibility: visible;
    }
    #receipt {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        max-width: 300px; /* Receipt width */
        margin: 0 auto;
        font-size: 12px;
    }
    .btn, .card-body > .text-center:not(#receipt .text-center) {
        display: none !important;
    }
}
</style>
@endsection
