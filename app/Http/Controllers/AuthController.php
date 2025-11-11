<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Ambil admin berdasarkan Username
        $admin = Admin::where('Username', $request->username)->first();

        // Cek apakah admin ditemukan dan password cocok
        if ($admin && Hash::check($request->password, $admin->Password)) {
            Auth::guard('admin')->login($admin);
            return redirect()->route('dashboard.index')->with('success', 'Login berhasil! Selamat datang, ' . $admin->Username . '.')->with('sweetalert', 'success');
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
