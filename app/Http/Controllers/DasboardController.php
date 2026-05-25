<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;
use App\Models\Buku;
use App\Models\Banner;

class DasboardController extends Controller
{
    public function index()
    {
        $data = Kategori::all();

        $kolom1 = $data->take(ceil($data->count()/2));
        $kolom2 = $data->slice(ceil($data->count()/2));

        // =========================
        // BUKU REKOMENDASI
        // =========================
        $rekomendasi = Buku::withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->where('status', 'disetujui')
            ->orderByDesc('ulasan_avg_rating')
            ->take(4)
            ->get();

        // =========================
        // BUKU POPULER
        // =========================
        $populer = Buku::withCount('peminjaman')
            ->where('status', 'disetujui')
            ->orderByDesc('peminjaman_count')
            ->take(4)
            ->get();

        $banners = Banner::where('status', 'aktif')
            ->orderBy('urutan', 'asc')
            ->get();

        return view(
            'dasboard',
            compact(
                'kolom1',
                'kolom2',
                'rekomendasi',
                'populer',
                'banners'
            )
        );

    }
}
