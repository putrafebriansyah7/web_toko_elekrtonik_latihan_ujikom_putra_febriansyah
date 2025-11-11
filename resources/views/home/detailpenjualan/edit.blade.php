@extends('layouts.app')

@section('content')
<h2>Edit Detail Penjualan</h2>

<form action="{{ route('detailpenjualan.update', $detailpenjualan->id_detail) }}" method="POST">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>No Bon</label>
        <select name="NoBon" class="form-control" required>
            <option value="">Pilih No Bon</option>
            @foreach($penjualans as $penjualan)
                <option value="{{ $penjualan->NoBon }}" {{ $detailpenjualan->NoBon == $penjualan->NoBon ? 'selected' : '' }}>{{ $penjualan->NoBon }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Barang</label>
        <select name="Id_Barang" class="form-control" required>
            <option value="">Pilih Barang</option>
            @foreach($barangs as $barang)
                <option value="{{ $barang->Id_Barang }}" {{ $detailpenjualan->Id_Barang == $barang->Id_Barang ? 'selected' : '' }}>{{ $barang->Nama_Barang }} (Stok: {{ $barang->stok }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Jumlah</label>
        <input type="number" name="jumlah" class="form-control" min="1" value="{{ $detailpenjualan->jumlah }}" required>
    </div>
    <div class="mb-3">
        <label>Harga</label>
        <input type="number" step="0.01" name="harga" class="form-control" value="{{ $detailpenjualan->harga }}" required>
    </div>
    <button class="btn btn-success">Update</button>
    <a href="{{ route('detailpenjualan.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
