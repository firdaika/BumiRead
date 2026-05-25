<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class PeminjamanController extends Controller
{
    public function index($id)
    {
        $buku = Buku::findOrFail($id);

        return view('peminjaman', compact('buku'));
    }

        public function store(Request $request)
    {
        // AMBIL DATA BUKU
        $buku = Buku::findOrFail($request->buku_id);

        // CEK APAKAH USER MASIH MEMINJAM BUKU YANG SAMA
        $cekPeminjaman = Peminjaman::where('email_peminjam', auth()->user()->email)

            ->where('buku_id', $request->buku_id)

            ->whereIn('status', [
                'pending',
                'disetujui',
                'dipinjam',
                'menunggu_pengembalian'
            ])

            ->exists();

        if ($cekPeminjaman) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Kamu masih memiliki peminjaman aktif untuk buku ini'
                );
        }

        // CEK STOK
        if ($buku->stok_tersedia <= 0) {

            return redirect()
                ->back()
                ->with('error', 'Stok buku habis');
        }

        // SIMPAN PEMINJAMAN
        Peminjaman::create([

            'buku_id' => $request->buku_id,

            // AMBIL USER LOGIN
            'nama_peminjam' => auth()->user()->nama,

            'email_peminjam' => auth()->user()->email,

            'durasi' => $request->durasi,

            'tanggal_pengajuan' => now(),

            'status' => 'pending',
        ]);

        return redirect()
            ->back()
            ->with('success', true);
    }

    public function petugas()
    {
        // AUTO BATALKAN
        Peminjaman::where('status', 'disetujui')
            ->whereDate('batas_ambil', '<', now())
            ->update([
                'status' => 'dibatalkan'
            ]);

        $peminjaman = Peminjaman::with('buku')
            ->latest()
            ->get();

        return view(
            'petugas.peminjamanPetugas',
            compact('peminjaman')
        );
    }

    public function admin()
    {
        // AUTO BATALKAN
        Peminjaman::where('status', 'disetujui')
            ->whereDate('batas_ambil', '<', now())
            ->update([
                'status' => 'dibatalkan'
            ]);

        $peminjaman = Peminjaman::with('buku')
            ->latest()
            ->get();

        return view(
            'admin.peminjamanAdmin',
            compact('peminjaman')
        );
    }

    public function updateStatus(Request $request, $id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->status = $request->status;

        // NOTIFIKASI BARU
        $peminjaman->is_read = false;

        if ($request->status == 'disetujui') {

            $peminjaman->batas_ambil = now()->addDays(3);

        }

        $peminjaman->save();

        return redirect()->back();
    }

        public function pinjam($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);

        $buku = $peminjaman->buku;

        // CEK STOK
        if ($buku->stok_tersedia <= 0) {

            return redirect()
                ->back()
                ->with('error', 'Stok buku habis');
        }

        $tanggalPinjam = now();

        $tanggalKembali = match ($peminjaman->durasi) {

            '3 Hari' => $tanggalPinjam->copy()->addDays(3),

            '1 Minggu' => $tanggalPinjam->copy()->addWeek(),

            '2 Minggu' => $tanggalPinjam->copy()->addWeeks(2),

        };

        // UPDATE PEMINJAMAN
        $peminjaman->update([

            'status' => 'dipinjam',

            'tanggal_pinjam' => $tanggalPinjam,

            'tanggal_kembali' => $tanggalKembali,

            'is_read' => false,
        ]);

        // KURANGI STOK
        $buku->stok_tersedia -= 1;

        $buku->save();

        return redirect()->back();
    }

    public function batal($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->update([
            'status' => 'dibatalkan',
            'is_read' => false,
        ]);

        return redirect()->back();
    }

        public function notifikasi()
    {
        // NOTIFIKASI PEMINJAMAN
        $peminjaman = Peminjaman::with('buku')
            ->where(
                'email_peminjam',
                auth()->user()->email
            )
            ->get();

        // NOTIFIKASI PENGEMBALIAN
        $pengembalian = Pengembalian::with('peminjaman.buku')
            ->where(
                'email_peminjam',
                auth()->user()->email
            )
            ->get();

        // GABUNGKAN
        $notifikasi = $peminjaman
            ->concat($pengembalian)
            ->sortByDesc('updated_at');

        // SET SUDAH DIBACA
        Peminjaman::where(
            'email_peminjam',
            auth()->user()->email
        )->update([
            'is_read' => true
        ]);

        Pengembalian::where(
            'email_peminjam',
            auth()->user()->email
        )->update([
            'is_read' => true
        ]);

        return view(
            'notifikasi',
            compact('notifikasi')
        );
    }
        public function rak()
    {
        if (!Auth::check())
        {
            return redirect('/login');
        }

        $rak = Peminjaman::with('buku')
            ->where(
                'email_peminjam',
                auth()->user()->email
            )

            ->whereIn('status', [
                'dipinjam',
                'menunggu_pengembalian'
            ])

            ->latest()
            ->get();

        return view(
            'rakPeminjaman',
            compact('rak')
        );
    }
}
