@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Penjualan</h3>
    <a href="{{ route('penjualan.create') }}" class="btn btn-success">Buat Penjualan</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr><th>NoBon</th><th>Tgl</th><th>Admin</th><th>Diskon</th><th>Total</th><th>Bayar</th><th>Kembali</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
        @foreach($penjualans as $p)
        <tr>
            <td>{{ $p->NoBon }}</td>
            <td>{{ $p->Tgl }}</td>
            <td>{{ $p->admin->Username ?? 'N/A' }}</td>
            <td>Rp {{ number_format($p->diskon, 2) }}</td>
            <td>Rp {{ number_format($p->total, 0) }}</td>
            <td>Rp {{ number_format($p->bayar, 0) }}</td>
            <td>Rp {{ number_format($p->kembali, 0) }}</td>
            <td>{{ $p->status }}</td>
            <td>
                <a href="{{ route('penjualan.edit', $p) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                <form action="{{ route('penjualan.destroy', $p) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus?')">
                        <i class="fas fa-trash"></i>Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $penjualans->links() }}
@endsection
