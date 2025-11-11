@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Detail Penjualan</h3>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>No Bon</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($detailpenjualans as $d)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $d->NoBon }}</td>
            <td>{{ $d->barang->Nama_Barang ?? 'N/A' }}</td>
            <td>{{ $d->jumlah }}</td>
            <td>Rp {{ number_format($d->harga, 0) }}</td>
            <td>
                <a href="{{ route('detailpenjualan.printStruk', $d->NoBon) }}" class="btn btn-primary btn-sm" target="_blank">Cetak Struk</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $detailpenjualans->links() }}
@endsection
