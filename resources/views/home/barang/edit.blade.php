@extends('layouts.app')

@section('title', 'Edit Barang')
@section('breadcrumb', 'Edit Barang')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-warning">
            <div class="card-header">
                <h3 class="card-title">Edit Barang</h3>
            </div>
            <form action="{{ route('barang.update', $barang) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="nama_barang">Nama Barang</label>
                        <input type="text" name="Nama_Barang" class="form-control" id="nama_barang" value="{{ $barang->Nama_Barang }}" placeholder="Masukkan nama barang" required>
                        @error('Nama_Barang')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" step="0.01" name="Harga" class="form-control" id="harga" value="{{ $barang->Harga }}" placeholder="Masukkan harga" required>
                        @error('Harga')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" name="Stok" class="form-control" id="stok" value="{{ $barang->Stok }}" placeholder="Masukkan stok" required>
                        @error('Stok')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="satuan">Satuan</label>
                        <input type="text" name="Satuan" class="form-control" id="satuan" value="{{ $barang->Satuan }}" placeholder="Masukkan satuan">
                        @error('Satuan')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="foto">Foto</label>
                        <input type="file" name="foto" class="form-control" id="foto" accept="image/*">
                        @if($barang->foto)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $barang->foto) }}" alt="Foto Barang" style="max-height: 100px; border: 1px solid #ddd; padding: 5px;">
                            </div>
                        @endif
                        @error('foto')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
