<?php

namespace App\Http\Controllers;

use App\Models\DetailPenjualan;
use App\Models\Activity;
use Illuminate\Http\Request;

class DetailPenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detailpenjualans = DetailPenjualan::with('penjualan.admin', 'barang')->paginate(10);
        return view('home.detailpenjualan.index', compact('detailpenjualans'));
    }

    /**
     * Print receipt for a specific NoBon.
     */
    public function printStruk($noBon)
    {
        $penjualan = \App\Models\Penjualan::with('detail_penjualans.barang', 'admin')->where('NoBon', $noBon)->firstOrFail();
        return view('home.detailpenjualan.struk', compact('penjualan'));
    }

    /**
     * Show the form for creating a new resource.
     * Disabled to enforce automatic sync via penjualan creation.
     */
    public function create()
    {
        return redirect()->route('detailpenjualan.index')->with('info', 'Detail penjualan dibuat otomatis saat membuat penjualan.');
    }

    /**
     * Store a newly created resource in storage.
     * Disabled to enforce automatic sync.
     */
    public function store(Request $request)
    {
        return redirect()->route('detailpenjualan.index')->with('error', 'Detail penjualan tidak dapat ditambahkan secara manual.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     * Disabled to enforce automatic sync via penjualan edit.
     */
    public function edit(DetailPenjualan $detailpenjualan)
    {
        return redirect()->route('detailpenjualan.index')->with('info', 'Detail penjualan diedit melalui menu penjualan.');
    }

    /**
     * Update the specified resource in storage.
     * Disabled to enforce automatic sync.
     */
    public function update(Request $request, DetailPenjualan $detailpenjualan)
    {
        return redirect()->route('detailpenjualan.index')->with('error', 'Detail penjualan tidak dapat diedit secara manual.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DetailPenjualan $detailpenjualan)
    {
        $detailId = $detailpenjualan->id;
        $detailpenjualan->delete();

        Activity::create([
            'action' => 'delete',
            'model' => 'DetailPenjualan',
            'description' => "Detail penjualan dengan ID '{$detailId}' berhasil dihapus"
        ]);

        return redirect()->route('detailpenjualan.index')->with('success', 'Detail penjualan berhasil dihapus')->with('sweetalert', 'success');
    }
}
