<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admins = Admin::paginate(10);
        return view('home.admin.index', compact('admins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'Username' => 'required|string|max:100|unique:admins,Username',
            'Password' => 'required|string|min:8',
        ]);

        Admin::create([
            'Username' => $request->Username,
            'Password' => Hash::make($request->Password),
        ]);

        Activity::create([
            'action' => 'create',
            'model' => 'Admin',
            'description' => "Admin '{$request->Username}' berhasil dibuat"
        ]);

        return redirect()->route('admin.index')->with('success', 'Admin berhasil dibuat')->with('sweetalert', 'success');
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
     */
    public function edit(Admin $admin)
    {
        return view('home.admin.edit', compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Admin $admin)
    {
        $request->validate([
            'Username' => 'required|string|max:100|unique:admins,Username,' . $admin->Id_Admin . ',Id_Admin',
            'Password' => 'nullable|string|min:8',
        ]);

        $admin->update([
            'Username' => $request->Username,
            'Password' => $request->Password ? Hash::make($request->Password) : $admin->Password,
        ]);

        Activity::create([
            'action' => 'update',
            'model' => 'Admin',
            'description' => "Admin '{$request->Username}' berhasil diupdate"
        ]);

        return redirect()->route('admin.index')->with('success', 'Admin berhasil diupdate')->with('sweetalert', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Admin $admin)
    {
        $username = $admin->Username;
        $admin->delete();

        Activity::create([
            'action' => 'delete',
            'model' => 'Admin',
            'description' => "Admin '{$username}' berhasil dihapus"
        ]);

        return redirect()->route('admin.index')->with('success', 'Admin berhasil dihapus')->with('sweetalert', 'success');
    }
}
