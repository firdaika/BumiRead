<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class LoginAdminController extends Controller
{
    // halaman login
    public function showLogin()
    {
        return view('admin.loginAdmin'); // sesuaikan folder kalau beda
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Ambil data admin
        $admin = Admin::where('email', $request->email)->first();

        // Cek email
        if (!$admin) {
            return back()->withErrors([
                'email' => 'Email tidak ditemukan'
            ])->withInput();
        }

        // Cek password
        if (!Hash::check($request->password, $admin->password)) {
            return back()->withErrors([
                'email' => 'Password salah'
            ])->withInput();
        }

        // Login
        Auth::login($admin);

        session([
            'admin_nama' => $admin->nama,
            'admin_email' => $admin->email,
        ]);

        $request->session()->regenerate();

        // Redirect
        return redirect()->route('dasboardAdmin')
            ->with('success', 'Berhasil login sebagai admin');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/loginAdmin');
    }
}
