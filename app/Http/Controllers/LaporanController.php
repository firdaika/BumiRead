<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class LaporanController extends Controller
{
    // =========================
    // ADMIN
    // =========================

    public function admin(Request $request)
    {
        $jenis = $request->jenis_laporan;

        $data = collect();

        // =========================
        // LAPORAN BUKU
        // =========================

        if ($jenis == 'buku') {

            $data = Buku::with([

            'kategori',

            'peminjaman' => function ($query) {

                $query->whereIn('status', [

                    'dipinjam',

                    'menunggu_pengembalian'

                ]);
            }

        ])

        ->where('status', 'disetujui')

        ->latest()

        ->get();
        }

        // =========================
        // LAPORAN PEMINJAMAN
        // =========================

        elseif ($jenis == 'peminjaman') {

            $data = Peminjaman::with('buku')

                ->whereBetween(
                    'tanggal_pengajuan',
                    [
                        $request->periode_mulai,
                        $request->periode_selesai
                    ]
                )

                ->whereIn('status', [
                    'dipinjam',
                    'dikembalikan',
                    'menunggu_pengembalian'
                ])

                ->latest()

                ->get();
        }

        // =========================
        // LAPORAN PENGEMBALIAN
        // =========================

        elseif ($jenis == 'pengembalian') {

            $data = Pengembalian::with('peminjaman.buku')

                ->whereBetween(
                    'tanggal_dikembalikan',
                    [
                        $request->periode_mulai,
                        $request->periode_selesai
                    ]
                )

                ->whereIn('status', [
                    'tepat',
                    'terlambat'
                ])

                ->latest()

                ->get();
        }

        return view(
            'admin.laporanAdmin',
            compact('data', 'jenis')
        );
    }


    // =========================
    // PETUGAS
    // =========================

    public function petugas(Request $request)
    {
        $jenis = $request->jenis_laporan;

        $data = collect();

        // =========================
        // LAPORAN BUKU
        // =========================

        if ($jenis == 'buku') {

            $data = Buku::with('kategori')

                ->where('status', 'disetujui')

                ->latest()

                ->get();
        }

        // =========================
        // LAPORAN PEMINJAMAN
        // =========================

        elseif ($jenis == 'peminjaman') {

            $data = Peminjaman::with('buku')

                ->whereBetween(
                    'tanggal_pengajuan',
                    [
                        $request->periode_mulai,
                        $request->periode_selesai
                    ]
                )

                ->whereIn('status', [
                    'dipinjam',
                    'dikembalikan',
                    'menunggu_pengembalian'
                ])

                ->latest()

                ->get();
        }

        // =========================
        // LAPORAN PENGEMBALIAN
        // =========================

        elseif ($jenis == 'pengembalian') {

            $data = Pengembalian::with('peminjaman.buku')

                ->whereBetween(
                    'tanggal_dikembalikan',
                    [
                        $request->periode_mulai,
                        $request->periode_selesai
                    ]
                )

                ->whereIn('status', [
                    'tepat',
                    'terlambat'
                ])

                ->latest()

                ->get();
        }

        return view(
            'petugas.laporanPetugas',
            compact('data', 'jenis')
        );
    }
}
