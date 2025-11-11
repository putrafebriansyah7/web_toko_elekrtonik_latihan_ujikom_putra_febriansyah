@extends('layouts.app')

@section('content')
<h2>Edit Penjualan</h2>

<form action="{{ route('penjualan.update', $penjualan) }}" method="POST">
    @csrf @method('PUT')
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">No Bon: {{ $penjualan->NoBon }}</h5>
            <p><strong>Admin:</strong> {{ $penjualan->admin->Username ?? 'N/A' }}</p>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="Tgl" class="form-label">Tanggal</label>
                        <input type="date" name="Tgl" id="Tgl" class="form-control" value="{{ $penjualan->Tgl }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="diskon" class="form-label">Diskon (%)</label>
                        <input type="number" name="diskon" id="diskon" step="0.01" class="form-control" value="{{ $penjualan->diskon }}" min="0" max="99">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="bayar" class="form-label">Bayar</label>
                        <input type="number" name="bayar" id="bayar" step="0.01" class="form-control" value="{{ $penjualan->bayar }}" min="0" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Total</label>
                        <p class="form-control-plaintext" id="totalDisplay">Rp {{ number_format($penjualan->total, 2) }}</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Kembali</label>
                        <p class="form-control-plaintext" id="kembaliDisplay">Rp {{ number_format($penjualan->kembali, 2) }}</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <p class="form-control-plaintext" id="statusDisplay">{{ $penjualan->status }}</p>
                    </div>
                </div>
            </div>

            <h6>Detail Barang:</h6>
            <table class="table" id="detailTable">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penjualan->detail_penjualans as $index => $detail)
                    <tr>
                        <td>{{ $detail->barang->Nama_Barang ?? 'N/A' }}</td>
                        <td>
                            <div class="input-group">
                                <button type="button" class="btn btn-outline-secondary btn-sm decrement-btn">-</button>
                                <input type="number" name="detail[{{ $detail->id_detail }}][jumlah]" class="form-control jumlah-input" value="{{ $detail->jumlah }}" min="0" required>
                                <button type="button" class="btn btn-outline-secondary btn-sm increment-btn">+</button>
                            </div>
                        </td>
                        <td>
                            <input type="number" name="detail[{{ $detail->id_detail }}][harga]" class="form-control harga-input" value="{{ $detail->harga }}" step="0.01" min="0" required>
                        </td>
                        <td class="subtotal">Rp {{ number_format($detail->jumlah * $detail->harga, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="d-flex justify-content-between">
                <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const detailTable = document.getElementById('detailTable');
    const totalDisplay = document.getElementById('totalDisplay');
    const kembaliDisplay = document.getElementById('kembaliDisplay');
    const statusDisplay = document.getElementById('statusDisplay');
    const bayarInput = document.getElementById('bayar');
    const diskonInput = document.getElementById('diskon');

    function calculateTotals() {
        let total = 0;
        const rows = detailTable.querySelectorAll('tbody tr');

        rows.forEach(row => {
            const jumlah = parseFloat(row.querySelector('.jumlah-input').value) || 0;
            const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
            const subtotal = jumlah * harga;
            total += subtotal;

            row.querySelector('.subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        });

        const diskonPercent = parseFloat(diskonInput.value) || 0;
        if (diskonPercent > 99) {
            alert('Diskon persentase tidak boleh lebih dari 99%');
            diskonInput.value = 99;
            return calculateTotals(); // Recalculate after setting to 99
        }
        const totalAfterDiscount = total * (1 - diskonPercent / 100);
        const bayar = parseFloat(bayarInput.value) || 0;
        const kembali = bayar - totalAfterDiscount;
        const status = kembali >= 0 ? 'lunas' : 'belum lunas';

        totalDisplay.textContent = 'Rp ' + totalAfterDiscount.toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        kembaliDisplay.textContent = 'Rp ' + kembali.toLocaleString('id-ID', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        statusDisplay.textContent = status;
    }

    // Handle increment/decrement buttons
    detailTable.addEventListener('click', function(e) {
        if (e.target.classList.contains('increment-btn') || e.target.classList.contains('decrement-btn')) {
            const row = e.target.closest('tr');
            const input = row.querySelector('.jumlah-input');
            let currentValue = parseInt(input.value) || 0;

            if (e.target.classList.contains('increment-btn')) {
                input.value = currentValue + 1;
                calculateTotals();
            } else if (e.target.classList.contains('decrement-btn')) {
                if (currentValue > 0) {
                    input.value = currentValue - 1;
                    calculateTotals();
                }
            }
        }
    });

    // Handle direct input changes for quantity
    detailTable.addEventListener('input', function(e) {
        if (e.target.classList.contains('jumlah-input')) {
            const input = e.target;
            const currentValue = parseInt(input.value) || 0;

            if (currentValue < 0) {
                input.value = 0;
            }
            calculateTotals();
        }
    });

    // Handle price input changes
    detailTable.addEventListener('input', function(e) {
        if (e.target.classList.contains('harga-input')) {
            calculateTotals();
        }
    });

    // Additional handler for change event to ensure updates on blur/focus loss
    detailTable.addEventListener('change', function(e) {
        if (e.target.classList.contains('jumlah-input') || e.target.classList.contains('harga-input')) {
            calculateTotals();
        }
    });

    bayarInput.addEventListener('input', calculateTotals);
    diskonInput.addEventListener('input', calculateTotals);

    // Initial calculation
    calculateTotals();
});
</script>
@endsection
