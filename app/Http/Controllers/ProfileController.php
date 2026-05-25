<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;


class ProfileController extends Controller
{
  public function profile()
    {
        return view('profile'); // tidak perlu kirim $user
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user->nama = $request->nama;

        if ($request->hasFile('foto')) {

        // HAPUS FOTO LAMA
        if ($user->foto) {

            Storage::disk('public')
                ->delete($user->foto);
        }

        // SIMPAN FOTO BARU
        $path = $request->file('foto')
            ->store('profiles', 'public');

        // SIMPAN PATH KE DATABASE
        $user->foto = $path;
    }

        $user->save();

        return back()->with('success', 'Profil berhasil diupdate');
    }
}
