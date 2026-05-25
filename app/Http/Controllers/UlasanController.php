<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Ulasan;
use App\Models\Peminjaman;
use App\Models\Buku;

class UlasanController extends Controller
{
    // HALAMAN ULASAN USER
    public function index()
    {
        $ulasan = Peminjaman::with('buku')

            ->where(
                'email_peminjam',
                auth()->user()->email
            )

            ->where('status', 'dikembalikan')

            ->doesntHave('ulasan')

            ->latest()

            ->get();

        return view(
            'ulasan',
            compact('ulasan')
        );
    }

    // HALAMAN ISI ULASAN
    public function isiUlasan($id)
    {
        $peminjaman = Peminjaman::with('buku')
            ->findOrFail($id);

        return view(
            'isiUlasan',
            compact('peminjaman')
        );
    }

    // SIMPAN ULASAN
    public function store(Request $request)
    {
        $request->validate([

            'peminjaman_id' => 'required',

            'buku_id' => 'required',

            'rating' => 'required|integer|min:1|max:5',

            'komentar' => 'required',
        ]);

        Ulasan::create([

            'buku_id' => $request->buku_id,

            'peminjaman_id' => $request->peminjaman_id,

            'user_id' => auth()->user()->id,

            'rating' => $request->rating,

            'komentar' => $request->komentar,
        ]);

        return redirect()
            ->route('ulasan')
            ->with('success', 'Ulasan berhasil dikirim');
    }

    // HALAMAN ADMIN
        public function ulasanAdmin(Request $request)
    {
        $reviews = collect();

        $selectedBuku = null;

        $averageRating = 0;

        $totalUlasan = 0;

        // HARUS ADA SEARCH DAN RATING
        if ($request->search && $request->rating) {

            $query = Ulasan::with([
                'buku',
                'user'
            ]);

            // SEARCH BUKU
            $query->whereHas('buku', function ($q) use ($request) {

                $q->where(
                    'judul',
                    'like',
                    '%' . $request->search . '%'
                );
            });

            // FILTER RATING
            if ($request->rating != 'semua') {

                $query->where(
                    'rating',
                    $request->rating
                );
            }

            $reviews = $query
                ->latest()
                ->get();

            // DATA BUKU
            if ($reviews->count() > 0) {

                $selectedBuku =
                    $reviews->first()->buku;

                $averageRating =
                    $reviews->avg('rating');

                $totalUlasan =
                    $reviews->count();
            }
        }

        return view(
            'admin.ulasanAdmin',
            compact(
                'reviews',
                'selectedBuku',
                'averageRating',
                'totalUlasan'
            )
        );
    }

    // HAPUS ULASAN
    public function destroy($id)
    {
        $ulasan = Ulasan::findOrFail($id);

        $ulasan->delete();

        return redirect()->back();
    }
}
