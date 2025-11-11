@extends('layouts.app')

@section('title', 'Daftar Barang')
@section('breadcrumb', 'Barang')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Daftar Barang</h3>
                <div class="card-tools">
                    <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Barang
                    </a>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($barangs as $b)
                        <tr>
                            <td>{{ $b->Id_Barang }}</td>
                            <td>{{ $b->Nama_Barang }}</td>
                            <td>Rp {{ number_format($b->Harga, 0, ',', '.') }}</td>
                            <td>{{ $b->Stok }}</td>
                            <td>{{ $b->Satuan ?? '-' }}</td>
                            <td>
                                @if($b->foto)
                                    <img src="{{ asset('storage/' . $b->foto) }}" alt="Foto {{ $b->Nama_Barang }}" style="max-height: 150px; max-width: 150px; border: 1px solid #ddd; padding: 2px;">
                                @else
                                    <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('barang.edit', $b) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('barang.destroy', $b) }}" method="POST" style="display:inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                {{ $barangs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
