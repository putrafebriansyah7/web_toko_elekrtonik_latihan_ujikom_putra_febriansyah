@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h3>Admin</h3>
    <a href="{{ route('admin.create') }}" class="btn btn-success">Buat Admin</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($admins as $admin)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $admin->Username }}</td>
            <td>
                <a href="{{ route('admin.edit', $admin) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit    
                </a>
                <form action="{{ route('admin.destroy', $admin) }}" method="POST" style="display:inline">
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

{{ $admins->links() }}
@endsection
