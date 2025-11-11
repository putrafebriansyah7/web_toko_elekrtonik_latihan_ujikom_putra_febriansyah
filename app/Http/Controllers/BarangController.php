<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    
    public function index()
    {
        $barangs =Barang::orderBy('Id_Barang', 'desc')->paginate(10);
        return view('home.barang.index', compact('barangs'));
    }

    
    public function create()
    {
        return view('home.barang.create');
    }

    
    public function store(Request $request)
    {
        $data =$request->validate([
            'Nama_Barang' => 'required|string|max:150',
            'Harga' => 'required|numeric',
            'Stok' => 'required|integer',
            'Satuan' => 'nullable|string|max:50',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request-> hasfile('foto')) {
            $data['foto'] = $request->file('foto')->store('barangs', 'public');
         }

         $barang = Barang::create($data);

         Activity::create([
             'action' => 'create',
             'model' => 'Barang',
             'description' => "Barang '{$barang->Nama_Barang}' berhasil ditambahkan"
         ]);

         return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan')->with('sweetalert', 'success');
    }

    
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Barang $barang)
    {
        return view('home.barang.edit', compact('barang'));
    }

    
    public function update(Request $request, barang $barang)
    {
        $data = $request->validate([
            'Nama_Barang' => 'required|string|max:150',
            'Harga' => 'required|numeric',
            'Stok' => 'required|integer',
            'Satuan' => 'nullable|string|max:50',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            if ($barang->foto) Storage::disk('public')->delete($barang->foto);
            $data['foto'] = $request->file('foto')->store('barangs', 'public');
        }

        $barang->update($data);

        Activity::create([
            'action' => 'update',
            'model' => 'Barang',
            'description' => "Barang '{$barang->Nama_Barang}' berhasil diperbarui"
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui')->with('sweetalert', 'success');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->foto) Storage::disk('public')->delete($barang->foto);

        $namaBarang = $barang->Nama_Barang;
        $barang->delete();

        Activity::create([
            'action' => 'delete',
            'model' => 'Barang',
            'description' => "Barang '{$namaBarang}' berhasil dihapus"
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus')->with('sweetalert', 'success');
    }

    public function apiIndex()
    {
        $barangs = Barang::all(['Id_Barang', 'Nama_Barang', 'Harga', 'Stok']);
        return response()->json($barangs);
    }
}

    