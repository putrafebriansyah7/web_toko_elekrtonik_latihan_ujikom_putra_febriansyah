<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Penjualan;
use App\Models\DetailPenjualan;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use DB;

class PenjualanController extends Controller
{
    
    public function index()
    {
        $penjualans = Penjualan::with('admin')->orderByDesc('NoBon')->paginate(10);
        return view('home.penjualan.index', compact('penjualans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.penjualan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'Id_Admin' => 'nullable|exists:admins,Id_Admin',
            'Tgl' => 'nullable|date',
            'barang.*' => 'required|exists:barangs,Id_Barang',
            'jumlah.*' => 'required|integer|min:1',
            'harga.*' => 'required|numeric',
            'bayar' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0|max:99',
        ]);

        DB::beginTransaction();
        try {
            $idAdmin = $request->Id_Admin ?? Auth::user()->Id_Admin ?? 1; // Auto-set from auth if not provided
            $tgl = $request->Tgl ?? now()->format('Y-m-d'); // Auto-set current date if not provided

            $penjualan = Penjualan::create([
                'Id_Admin' => $idAdmin,
                'Tgl' => $tgl,
                'total' => 0,
                'bayar' => $request->bayar ?? 0,
                'kembali' => 0,
                'diskon' => $request->diskon ?? 0,
                'status' => 'belum lunas', // Will be updated after calculation
            ]);

            $total = 0;
            $stockUpdates = [];
            foreach ($request->barang as $index => $id_barang) {
                $jumlah = (int)$request->jumlah[$index];
                $harga = (float)$request->harga[$index];

                $detail = DetailPenjualan::create([
                    'NoBon' => $penjualan->NoBon,
                    'Id_Barang' => $id_barang,
                    'jumlah' => $jumlah,
                    'harga' => $harga,
                ]);

                $total += $jumlah * $harga;
                $stockUpdates[$id_barang] = ($stockUpdates[$id_barang] ?? 0) + $jumlah;
            }

            // Update stok barang
            foreach ($stockUpdates as $id_barang => $totalJumlah) {
                $barang = Barang::findOrFail($id_barang);
                if ($barang->Stok < $totalJumlah) {
                    DB::rollBack();
                    return back()->withErrors("Stok barang {$barang->Nama_Barang} tidak cukup. Stok tersedia: {$barang->Stok}");
                }
                $barang->Stok = max(0, $barang->Stok - $totalJumlah);
                $barang->save();
            }

            $diskonPercent = $penjualan->diskon ?? 0;
            $totalAfterDiscount = $total * (1 - $diskonPercent / 100);
            $penjualan->total = $totalAfterDiscount;
            $penjualan->kembali = ($penjualan->bayar ?? 0) - $totalAfterDiscount;
            $penjualan->status = (($penjualan->bayar ?? 0) >= $totalAfterDiscount) ? 'lunas' : 'belum lunas';
            $penjualan->save();

            DB::commit();

            Activity::create([
                'action' => 'create',
                'model' => 'Penjualan',
                'description' => "Penjualan dengan NoBon '{$penjualan->NoBon}' berhasil dibuat"
            ]);

            return redirect()->route('penjualan.index')->with('success', 'penjualan berhasil disimpan')->with('sweetalert', 'success');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }
    public function show(Penjualan $penjualan)
    {
        $penjualan->load('detail_penjualans.barang', 'admin');
        return view('home.penjualan.show', compact('penjualan'));
    }

    public function edit(Penjualan $penjualan)
    {
        $penjualan->load('detail_penjualans.barang', 'admin');
        return view('home.penjualan.edit', compact('penjualan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penjualan $penjualan)
    {
        $request->validate([
            'Tgl' => 'required|date',
            'diskon' => 'nullable|numeric|min:0|max:99',
            'bayar' => 'required|numeric|min:0',
            'detail' => 'required|array',
            'detail.*.jumlah' => 'required|integer|min:0',
            'detail.*.harga' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // First, restore stock for existing details
            foreach ($penjualan->detail_penjualans as $detail) {
                $barang = Barang::find($detail->Id_Barang);
                if ($barang) {
                    $barang->Stok += $detail->jumlah;
                    $barang->save();
                }
            }

            // Update detail penjualans
            $baseTotal = 0;
            foreach ($request->detail as $detailId => $detailData) {
                $detail = DetailPenjualan::findOrFail($detailId);
                $oldJumlah = $detail->jumlah;
                $newJumlah = $detailData['jumlah'];
                $newHarga = $detailData['harga'];

                $detail->update([
                    'jumlah' => $newJumlah,
                    'harga' => $newHarga,
                ]);

                $baseTotal += $newJumlah * $newHarga;

                // Update stock: subtract new quantity
                $barang = Barang::find($detail->Id_Barang);
                if ($barang) {
                    $barang->Stok -= $newJumlah;
                    $barang->save();
                }
            }

            $diskonPercent = $request->diskon ?? 0;
            $totalAfterDiscount = $baseTotal * (1 - $diskonPercent / 100);
            $kembali = $request->bayar - $totalAfterDiscount;
            $status = ($request->bayar >= $totalAfterDiscount) ? 'lunas' : 'belum lunas';

            $penjualan->update([
                'Tgl' => $request->Tgl,
                'diskon' => $diskonPercent,
                'total' => $totalAfterDiscount,
                'bayar' => $request->bayar,
                'kembali' => $kembali,
                'status' => $status,
            ]);

            DB::commit();

            Activity::create([
                'action' => 'update',
                'model' => 'Penjualan',
                'description' => "Penjualan dengan NoBon '{$penjualan->NoBon}' berhasil diupdate"
            ]);

            return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diupdate')->with('sweetalert', 'success');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors($e->getMessage());
        }
    }

    /**
     * Print receipt for a specific penjualan.
     */
    public function printStruk(Penjualan $penjualan)
    {
        $penjualan->load('detail_penjualans.barang', 'admin');
        return view('home.detailpenjualan.struk', compact('penjualan'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Penjualan $penjualan)
    {
        // mengembalikan stok barang
        foreach ($penjualan->detail_penjualans as $detail) {
            $barang = Barang::find($detail->Id_Barang);
            if ($barang) {
                $barang->Stok += $detail->jumlah;
                $barang->save();
            }
        }
        $noBon = $penjualan->NoBon;
        $penjualan->delete();

        Activity::create([
            'action' => 'delete',
            'model' => 'Penjualan',
            'description' => "Penjualan dengan NoBon '{$noBon}' berhasil dihapus"
        ]);

        return redirect()->route('penjualan.index')->with('success', 'penjualan dihapus')->with('sweetalert', 'success');
    }
}
