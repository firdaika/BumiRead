<?php

namespace App\Http\Controllers;

use App\Models\DataPetugas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminPetugasController extends Controller
{
    // halaman data petugas
    public function index()
    {
        $petugas = DataPetugas::latest()->get();
        return view('admin.dataPetugas', compact('petugas'));
    }

    // Simpan petugas
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:data_petugas,email',
            'password' => 'required|min:6'
        ]);

        DataPetugas::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'status' => 'aktif',
            'foto' => null 
        ]);

        return back()->with('success', 'Petugas berhasil ditambahkan');
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:aktif,nonaktif',
        ]);

        $petugas = DataPetugas::findOrFail($id);
        $petugas->update(['status' => $validated['status']]);

        return back()->with('success', 'Status petugas berhasil diperbarui');
    }

    public function destroy($id)
{
    $petugas = DataPetugas::findOrFail($id);
    $petugas->delete();

    return back()->with('success', 'Petugas berhasil dihapus');
}

public function dataUser()
{
    $users = User::latest()->get();

    return view(
        'admin.dataUser',
        compact('users')
    );
}

public function destroyUser($id)
{
    $user = User::findOrFail($id);

    $user->delete();

    return back()->with(
        'success',
        'User berhasil dihapus'
    );
}

}
