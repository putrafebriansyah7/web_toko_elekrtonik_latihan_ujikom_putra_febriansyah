@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4>Edit Admin</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.update', $admin) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="form-group">
                        <label for="Username">Username</label>
                        <input type="text" class="form-control @error('Username') is-invalid @enderror" id="Username" name="Username" value="{{ old('Username', $admin->Username) }}" required>
                        @error('Username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label for="Password">Password (Kosongkan jika tidak ingin mengubah)</label>
                        <input type="password" class="form-control @error('Password') is-invalid @enderror" id="Password" name="Password">
                        @error('Password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('admin.index') }}" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
