@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
<style>
.glowing-rgb {
    border: 2px solid #ff0000;
    box-shadow: 0 0 10px #ff0000;
    animation: glow-rgb 3s infinite;
}
@keyframes glow-rgb {
    0% { border-color: #ff0000; box-shadow: 0 0 10px #ff0000; }
    33% { border-color: #00ff00; box-shadow: 0 0 10px #00ff00; }
    66% { border-color: #0000ff; box-shadow: 0 0 10px #0000ff; }
    100% { border-color: #ff0000; box-shadow: 0 0 10px #ff0000; }
}
</style>
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card glowing-rgb">
            <div class="card-body text-center">
                <img id="preview1" src="{{ $dashboardImages->has(1) ? asset('storage/' . $dashboardImages[1]->image_path) : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtc2l6ZT0iMTgiIGZpbGw9IiM5OTkiIGR5PSIuM2VtIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5LbGlrIHVudHVrIHVwbG9hZjwvdGV4dD48L3N2Zz4=' }}" alt="Klik untuk upload" style="max-width: 100%; max-height: 200px; cursor: pointer; margin-bottom: 10px;">
                <input type="file" id="file1" style="display: none;" accept="image/*">
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card glowing-rgb">
            <div class="card-body text-center">
                <img id="preview2" src="{{ $dashboardImages->has(2) ? asset('storage/' . $dashboardImages[2]->image_path) : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtc2l6ZT0iMTgiIGZpbGw9IiM5OTkiIGR5PSIuM2VtIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5LbGlrIHVudHVrIHVwbG9hZjwvdGV4dD48L3N2Zz4=' }}" alt="Klik untuk upload" style="max-width: 100%; max-height: 200px; cursor: pointer; margin-bottom: 10px;">
                <input type="file" id="file2" style="display: none;" accept="image/*">
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card glowing-rgb">
            <div class="card-body text-center">
                <img id="preview3" src="{{ $dashboardImages->has(3) ? asset('storage/' . $dashboardImages[3]->image_path) : 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZGRkIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtc2l6ZT0iMTgiIGZpbGw9IiM5OTkiIGR5PSIuM2VtIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5LbGlrIHVudHVrIHVwbG9hZjwvdGV4dD48L3N2Zz4=' }}" alt="Klik untuk upload" style="max-width: 100%; max-height: 200px; cursor: pointer; margin-bottom: 10px;">
                <input type="file" id="file3" style="display: none;" accept="image/*">
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('preview1').addEventListener('click', function() {
    document.getElementById('file1').click();
});
document.getElementById('file1').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const formData = new FormData();
        formData.append('image', file);
        formData.append('position', 1);

        fetch('{{ route("dashboard.uploadImage") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('preview1').src = '{{ asset("storage/") }}/' + data.path;
            }
        })
        .catch(error => console.error('Error:', error));
    }
});
document.getElementById('preview2').addEventListener('click', function() {
    document.getElementById('file2').click();
});
document.getElementById('file2').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const formData = new FormData();
        formData.append('image', file);
        formData.append('position', 2);

        fetch('{{ route("dashboard.uploadImage") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('preview2').src = '{{ asset("storage/") }}/' + data.path;
            }
        })
        .catch(error => console.error('Error:', error));
    }
});
document.getElementById('preview3').addEventListener('click', function() {
    document.getElementById('file3').click();
});
document.getElementById('file3').addEventListener('change', function(event) {
    const file = event.target.files[0];
    if (file) {
        const formData = new FormData();
        formData.append('image', file);
        formData.append('position', 3);

        fetch('{{ route("dashboard.uploadImage") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('preview3').src = '{{ asset("storage/") }}/' + data.path;
            }
        })
        .catch(error => console.error('Error:', error));
    }
});
</script>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">History Aktivitas</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Aksi</th>
                            <th>Model</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activities as $activity)
                        <tr>
                            <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($activity->action == 'create')
                                    <span class="badge badge-success">Dibuat</span>
                                @elseif($activity->action == 'update')
                                    <span class="badge badge-warning">Diubah</span>
                                @elseif($activity->action == 'delete')
                                    <span class="badge badge-danger">Dihapus</span>
                                @endif
                            </td>
                            <td>{{ $activity->model }}</td>
                            <td>{{ $activity->description }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada aktivitas</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
