<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Buku;

use Illuminate\Http\Request;

class KategoriController extends Controller
{

public function show(int $id)
{
    $kategori = Kategori::findOrFail($id);
    $buku = $kategori->buku()
                ->where('status', 'disetujui')
                ->get();

    $data = Kategori::all();
    $kolom1 = $data->take(ceil($data->count()/2));
    $kolom2 = $data->slice(ceil($data->count()/2));

    return view('kategori', compact('kategori', 'buku', 'kolom1', 'kolom2'));
}

public function store(Request $request)
{
    Kategori::create([
        'kategori' => $request->nama_kategori
    ]);

    return redirect()->back();
}
}
