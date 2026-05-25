<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DataPetugas;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginPetugasController extends Controller
{
     // Tampilkan halaman login petugas
    public function showLogin()
    {
        return view('petugas.loginPetugas');
    }

    // Proses login petugas
    public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $petugas = DataPetugas::where('email', $request->email)->first();

    if (!$petugas) {
        return back()->withErrors([
            'email' => 'Email tidak ditemukan'
        ])->withInput();
    }

    if (!Hash::check($request->password, $petugas->password)) {
        return back()->withErrors([
            'email' => 'Password salah'
        ])->withInput();
    }

    if ($petugas->status !== 'aktif') {
        return back()->withErrors([
            'email' => 'Akun tidak aktif'
        ]);
    }

    // HAPUS SESSION PETUGAS LAMA SAJA
    Session::forget([
        'petugas_login',
        'petugas_id',
        'petugas_nama',
        'petugas_email',
    ]);

    // SIMPAN SESSION BARU
    Session::put('petugas_login', true);
    Session::put('petugas_id', $petugas->id);
    Session::put('petugas_nama', $petugas->nama);
    Session::put('petugas_email', $petugas->email);

    return redirect()->route('dasboardPetugas')
        ->with('success', 'Berhasil login sebagai petugas');
}

    // Logout petugas
        public function logout(Request $request)
{
    session()->forget([
        'petugas_login',
        'petugas_id',
        'petugas_nama',
        'petugas_email',
    ]);

    session()->flush();

    return redirect('/loginPetugas');
}
}
