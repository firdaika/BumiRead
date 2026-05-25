<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;

class DasboardAdminPetugasController extends Controller
{
        public function petugas()
    {
        $totalBuku = Buku::sum('stok_awal');

        $bukuTersedia = Buku::sum('stok_tersedia');

        $sedangDipinjam = $totalBuku - $bukuTersedia;

        $totalPeminjaman = Peminjaman::where('status', 'dipinjam')->count();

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


        return view('petugas.dasboardPetugas', compact(
            'totalBuku',
            'bukuTersedia',
            'sedangDipinjam',
            'totalPeminjaman',
            'rekomendasi',
            'populer'

        ));
    }

    public function admin()
    {
        $totalBuku = Buku::sum('stok_awal');

        $bukuTersedia = Buku::sum('stok_tersedia');

        $sedangDipinjam = $totalBuku - $bukuTersedia;

        $totalPeminjaman = Peminjaman::where('status', 'dipinjam')->count();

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

        return view('admin.dasboardAdmin', compact(
            'totalBuku',
            'bukuTersedia',
            'sedangDipinjam',
            'totalPeminjaman',
            'rekomendasi',
            'populer'
        ));
    }

}
