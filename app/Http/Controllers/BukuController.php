<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Support\Facades\Auth;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::with('kategori')->get();
        $kategori = Kategori::all();

        return view('petugas.kelolaBuku', compact('buku', 'kategori'));
    }

    public function store(Request $request)
    {
        // upload cover
        $coverPath = null;
        if ($request->hasFile('cover')) {

            $coverPath = $request->file('cover')
                ->store('cover', 'public');
        }

        // simpan buku
        $buku = Buku::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'penerbit' => $request->penerbit,
            'tahun' => $request->tahun,
            'stok_awal' => $request->stok,
            'stok_tersedia' => $request->stok,
            'cover' => $coverPath,
            'deskripsi' => $request->deskripsi,
            'status' => 'pending', // WAJIB
        ]);

        // simpan relasi kategori
      $buku->kategori()->attach([$request->kategori]);

        return back();
    }

         public function adminIndex()
    {
        $buku = Buku::with('kategori')->get();
        $kategori = Kategori::all();

        return view('admin.kelolaBukuAdmin', compact('buku', 'kategori'));
    }

        public function updateStatus(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $buku->status = $request->status;
        $buku->save();

        return back();
    }

        public function show($id)
    {
        $buku = Buku::with('kategori')
            ->withAvg('ulasan', 'rating')
            ->findOrFail($id);

        $wishlistIds = [];

        if(Auth::check()) {

           Auth::user()
            ->wishlist
            ->pluck('id')
            ->toArray();
        }

        return view('katalogBuku', compact(
            'buku',
            'wishlistIds'
        ));

    }

}
