<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;

class PengembalianController extends Controller
{
    public function pengembalian($id)
    {
        $peminjaman = Peminjaman::with('buku')
            ->findOrFail($id);

        return view(
            'pengembalian',
            compact('peminjaman')
        );
    }

    public function ajukanPengembalian($id)
    {
        $peminjaman = Peminjaman::with('buku')
            ->findOrFail($id);

        $cek = Pengembalian::where(
            'peminjaman_id',
            $peminjaman->id
        )->first();

        if (!$cek) {

            Pengembalian::create([

                'peminjaman_id' => $peminjaman->id,

                'nama_peminjam' => $peminjaman->nama_peminjam,

                'email_peminjam' => $peminjaman->email_peminjam,

                'tanggal_pengajuan' => now(),

                'status' => 'pending',

                'is_read' => false,
            ]);
        }

        return redirect()
            ->back()
            ->with('success', true);
    }

    // PETUGAS
    public function pengembalianPetugas()
    {
        $pengembalian = Pengembalian::with('peminjaman.buku')
            ->latest()
            ->get();

        return view(
            'petugas.pengembalianPetugas',
            compact('pengembalian')
        );
    }

    // ADMIN
    public function pengembalianAdmin()
    {
        $pengembalian = Pengembalian::with('peminjaman.buku')
            ->latest()
            ->get();

        return view(
            'admin.pengembalianAdmin',
            compact('pengembalian')
        );
    }

    // SELESAI PENGEMBALIAN
    public function selesaiPengembalian(Request $request, $id)
    {
        $pengembalian = Pengembalian::with('peminjaman.buku')
            ->findOrFail($id);

        // CEGAH DOUBLE PROSES
        if ($pengembalian->status != 'pending') {

            return redirect()->back();
        }

        $deadline = \Carbon\Carbon::parse(
            $pengembalian->peminjaman->tanggal_kembali
        );

        $tanggalKembali = \Carbon\Carbon::parse(
            $request->tanggal_pengembalian
        );

        $denda = 0;

        $telatHari = 0;

        // =========================
        // CEK KETERLAMBATAN
        // =========================

        if ($tanggalKembali->gt($deadline)) {

            $telatHari =
                $deadline->diffInDays($tanggalKembali);

            $denda += $telatHari * 5000;

            $status = 'terlambat';

            // =========================
            // CARI USER BERDASARKAN EMAIL
            // =========================

            $user = User::where(
                'email',
                $pengembalian->email_peminjam
            )->first();

            // =========================
            // TAMBAH JUMLAH TELAT
            // =========================

            if ($user) {

                $user->jumlah_telat += 1;

                // AUTO NONAKTIF
                if ($user->jumlah_telat >= 5) {

                    $user->status_akun = 'nonaktif';
                }

                $user->save();
            }

        } else {

            $status = 'tepat';
        }

        // =========================
        // CEK KONDISI BUKU
        // =========================

        if ($request->kondisi == 'Rusak Ringan') {

            $denda += 20000;
        }

        if ($request->kondisi == 'Rusak Berat') {

            $denda += 50000;
        }

        // =========================
        // UPDATE PENGEMBALIAN
        // =========================

        $pengembalian->update([

            'tanggal_dikembalikan' =>
                $tanggalKembali,

            'kondisi' =>
                $request->kondisi,

            'denda' =>
                $denda,

            'telat_hari' =>
                $telatHari,

            'status' =>
                $status,

            'is_read' =>
                false,
        ]);

        // =========================
        // UPDATE STATUS PEMINJAMAN
        // =========================

        $pengembalian->peminjaman->update([

            'status' => 'dikembalikan',

            'is_read' => false,
        ]);

        // =========================
        // TAMBAH STOK BUKU
        // =========================

        $buku = $pengembalian->peminjaman->buku;

        $buku->stok_tersedia += 1;

        $buku->save();

        return redirect()
            ->back()
            ->with(
                'success',
                'Pengembalian berhasil diproses'
            );
    }

    // RIWAYAT USER
    public function riwayat()
    {
        $riwayat = Peminjaman::with('buku')

            ->where(
                'email_peminjam',
                auth()->user()->email
            )

            ->where('status', 'dikembalikan')

            ->latest()

            ->get();

        return view(
            'riwayat',
            compact('riwayat')
        );
    }
}
