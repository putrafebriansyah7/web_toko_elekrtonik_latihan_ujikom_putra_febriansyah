@extends('layouts.app')

@section('content')
<h2>Tambah Penjualan</h2>

@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('penjualan.store') }}" method="POST" id="penjualanForm">
    @csrf
    <div class="mb-3">
        <label>Admin</label>
        <select name="Id_Admin" class="form-control" required>
            <option value="">Pilih Admin</option>
            @foreach(\App\Models\Admin::all() as $admin)
                <option value="{{ $admin->Id_Admin }}" {{ (Auth::user()->Id_Admin ?? null) == $admin->Id_Admin ? 'selected' : '' }}>{{ $admin->Username }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="Tgl" class="form-control" value="{{ date('Y-m-d') }}" readonly>
    </div>

    <h4>Barang yang Dibeli</h4>
    <div id="items">
        <div class="item-row mb-3">
            <div class="row">
                <div class="col-md-4">
                    <label>Barang</label>
                    <select name="barang[]" class="form-control barang-select" required>
                        <option value="">Pilih Barang</option>
                        <!-- Barangs will be loaded via AJAX -->
                    </select>
                </div>
                <div class="col-md-2">
                    <label>Jumlah</label>
                    <input type="number" name="jumlah[]" class="form-control jumlah-input" min="1" required>
                </div>
                <div class="col-md-2">
                    <label>Harga</label>
                    <input type="number" name="harga[]" class="form-control harga-input" step="0.01" readonly>
                </div>
                <div class="col-md-2">
                    <label>Subtotal</label>
                    <input type="number" class="form-control subtotal-input" readonly>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-item" style="margin-top: 32px;">Hapus</button>
                </div>
            </div>
        </div>
    </div>
    <button type="button" class="btn btn-primary" id="addItem">Tambah Barang</button>

    <div class="mb-3">
        <label>Total</label>
        <input type="number" name="total" id="totalInput" step="0.01" class="form-control" readonly>
    </div>
    <div class="mb-3">
        <label>Diskon (%)</label>
        <input type="number" name="diskon" id="diskonInput" step="0.01" class="form-control" value="0" min="0" max="99">
    </div>
    <div class="mb-3">
        <label>Bayar</label>
        <input type="number" name="bayar" id="bayarInput" step="0.01" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Kembali</label>
        <input type="number" name="kembali" id="kembaliInput" step="0.01" class="form-control" readonly>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <input type="text" name="status" id="statusInput" class="form-control" readonly>
    </div>
    <button class="btn btn-success">Simpan</button>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('penjualanForm');
    const itemsContainer = document.getElementById('items');
    const addItemBtn = document.getElementById('addItem');
    const totalInput = document.getElementById('totalInput');
    const diskonInput = document.getElementById('diskonInput');
    const bayarInput = document.getElementById('bayarInput');
    const kembaliInput = document.getElementById('kembaliInput');
    const statusInput = document.getElementById('statusInput');

    // Load barangs via AJAX
    fetch('/api/barangs')
        .then(response => response.json())
        .then(data => {
            const selects = document.querySelectorAll('.barang-select');
            selects.forEach(select => {
                data.forEach(barang => {
                    const option = document.createElement('option');
                    option.value = barang.Id_Barang;
                    option.setAttribute('data-harga', barang.Harga);
                    option.setAttribute('data-stok', barang.Stok);
                    option.textContent = `${barang.Nama_Barang} (Stok: ${barang.Stok})`;
                    select.appendChild(option);
                });
            });
        })
        .catch(error => console.error('Error loading barangs:', error));

    function calculateTotals() {
        let subtotalTotal = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const jumlah = parseFloat(row.querySelector('.jumlah-input').value) || 0;
            const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
            const subtotal = jumlah * harga;
            row.querySelector('.subtotal-input').value = subtotal.toFixed(2);
            subtotalTotal += subtotal;
        });
        const diskonPercent = parseFloat(diskonInput.value) || 0;
        if (diskonPercent > 99) {
            alert('Diskon persentase tidak boleh lebih dari 99%');
            diskonInput.value = 99;
            return calculateTotals(); // Recalculate after setting to 99
        }
        const total = subtotalTotal * (1 - diskonPercent / 100);
        totalInput.value = total.toFixed(2);

        const bayar = parseFloat(bayarInput.value) || 0;
        const kembali = bayar - total;
        kembaliInput.value = kembali.toFixed(2);

        statusInput.value = bayar >= total ? 'lunas' : 'belum lunas';
    }

    itemsContainer.addEventListener('change', function(e) {
        if (e.target.classList.contains('barang-select')) {
            const row = e.target.closest('.item-row');
            const selectedOption = e.target.options[e.target.selectedIndex];
            const harga = selectedOption.getAttribute('data-harga') || 0;
            row.querySelector('.harga-input').value = harga;
            calculateTotals();
        }
    });

    itemsContainer.addEventListener('input', function(e) {
        if (e.target.classList.contains('jumlah-input')) {
            calculateTotals();
        }
    });

    diskonInput.addEventListener('input', calculateTotals);
    bayarInput.addEventListener('input', calculateTotals);

    addItemBtn.addEventListener('click', function() {
        const firstRow = document.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);
        newRow.querySelectorAll('input').forEach(input => input.value = '');
        newRow.querySelector('.barang-select').value = '';
        // Load barangs for the new select
        const newSelect = newRow.querySelector('.barang-select');
        fetch('/api/barangs')
            .then(response => response.json())
            .then(data => {
                data.forEach(barang => {
                    const option = document.createElement('option');
                    option.value = barang.Id_Barang;
                    option.setAttribute('data-harga', barang.Harga);
                    option.setAttribute('data-stok', barang.Stok);
                    option.textContent = `${barang.Nama_Barang} (Stok: ${barang.Stok})`;
                    newSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error loading barangs for new row:', error));
        itemsContainer.appendChild(newRow);
    });

    itemsContainer.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-item')) {
            if (document.querySelectorAll('.item-row').length > 1) {
                e.target.closest('.item-row').remove();
                calculateTotals();
            }
        }
    });

    // Initial calculation
    calculateTotals();
});
</script>
@endsection
