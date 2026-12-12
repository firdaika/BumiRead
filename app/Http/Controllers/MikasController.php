<?php

namespace App\Http\Controllers;

// Request digunakan untuk menerima pesan yang dikirim pengguna.
use Illuminate\Http\Request;

// Auth digunakan untuk memeriksa akun yang sedang login.
use Illuminate\Support\Facades\Auth;

// Model User digunakan untuk memastikan akses hanya diberikan kepada pengguna.
use App\Models\User;

// Model Buku digunakan untuk mengambil informasi buku dari database.
use App\Models\Buku;

// GeminiService digunakan untuk menghubungkan Mikas dengan Gemini AI.
use App\Services\GeminiService;

class MikasController extends Controller
{
    /**
     * Fungsi utama untuk menerima pesan dari pengguna.
     *
     * Fungsi ini menjadi penghubung antara:
     * 1. Pesan yang dikirim melalui chatbot.
     * 2. Pencarian judul buku di database.
     * 3. Pengambilan informasi buku.
     * 4. Respons yang dikirim kembali ke chatbot.
     */
    public function chat(Request $request)
    {
        // Mengambil akun yang sedang login.
        $user = Auth::user();

        // Memastikan hanya pengguna biasa yang dapat mengakses Mikas.
        // Admin dan Petugas menggunakan mekanisme login yang berbeda.
        if (
            !($user instanceof User) ||
            (bool) session()->get('petugas_login', false) ||
            session()->has('admin_email')
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki akses ke Mikas.',
            ], 403);
        }

        // Memastikan pesan wajib diisi dan tidak melebihi 1000 karakter.
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        // Mengambil pesan yang dikirim oleh pengguna.
        $pesan = trim($request->input('message'));

        // Mendeteksi jenis pertanyaan pengguna.
        $jenisPertanyaan = $this->deteksiJenisPertanyaan($pesan);

        // Mencari judul buku yang disebutkan dalam pesan.
        $judulBuku = $this->deteksiJudulBuku($pesan);

        // Jika judul buku tidak ditemukan, periksa apakah pertanyaannya umum.
        if (!$judulBuku) {

            // Jika pengguna menanyakan informasi spesifik buku,
            // Mikas meminta pengguna menyebutkan judul bukunya.
            if ($jenisPertanyaan !== null) {
                return response()->json([
                    'success' => true,
                    'message' => 'Boleh sebutkan judul buku yang ingin kamu tanyakan?',
                    'data' => [
                        'jenis' => 'judul_tidak_ditemukan',
                    ],
                ]);
            }

            // Memeriksa apakah pertanyaan masih berkaitan dengan buku dan literasi.
            if ($this->isTopikUmumMikas($pesan)) {

                try {

                   // Menyiapkan instruksi agar jawaban Gemini memiliki format yang rapi.
                $prompt = "
                Kamu adalah Mikas, asisten AI BumiRead yang membantu pengguna
                mengenal buku, membaca, dan literasi.

                Aturan menjawab:
                1. Gunakan bahasa Indonesia yang natural, ramah, dan mudah dipahami.
                2. Gunakan kata 'aku' untuk menyebut dirimu.
                3. Jawab secara langsung sesuai pertanyaan.
                4. Buat jawaban ringkas, jelas, dan tidak bertele-tele.
                5. Jika jawaban memiliki beberapa poin, setiap poin WAJIB ditulis pada baris baru.
                6. Berikan satu baris kosong di antara setiap poin.
                7. Gunakan format:
                    1. Judul poin
                        Penjelasan singkat.
                    2. Judul poin
                        Penjelasan singkat.
                8. Jangan menggunakan format Markdown seperti **, ##, atau tanda backtick.
                9. Hindari pengulangan kalimat dan pertanyaan penutup yang tidak diperlukan.
                10. Pastikan ejaan dan tata bahasa Indonesia benar.
                11. Jangan mengarang informasi yang tidak diketahui.

                Pertanyaan pengguna:
                {$pesan}
                ";

                // Mengirim instruksi dan pertanyaan pengguna kepada Gemini.
                $jawaban = app(GeminiService::class)->generate($prompt);

                    // Mengirim jawaban Gemini kembali ke JavaScript.
                    return response()->json([
                        'success' => true,
                        'message' => $jawaban,
                        'data' => [
                            'jenis' => 'gemini',
                        ],
                    ]);

                } catch (\Throwable $e) {

                    // Mencatat kesalahan untuk membantu pemeriksaan jika Gemini gagal.
                    report($e);

                    // Memberikan pesan yang aman kepada pengguna.
                    return response()->json([
                        'success' => false,
                        'message' => 'Maaf, Mikas sedang mengalami gangguan. Silakan coba beberapa saat lagi.',
                    ], 503);
                }
            }

            // Menolak pertanyaan yang tidak berkaitan dengan fungsi Mikas.
            return response()->json([
                'success' => true,
                'message' => 'Maaf, aku lebih fokus membantu pertanyaan seputar buku, membaca, dan literasi. Ada yang ingin kamu ketahui tentang topik tersebut?',
                'data' => [
                    'jenis' => 'di_luar_topik',
                ],
            ]);
        }

        // Mengambil informasi buku berdasarkan judul yang ditemukan.
        $buku = $this->cariBuku($judulBuku);

        // Memastikan informasi buku berhasil ditemukan.
        if (!$buku) {
            return response()->json([
                'success' => true,
                'message' => 'Maaf, informasi buku tersebut belum ditemukan.',
                'data' => null,
            ]);
        }

        // Mengenali jenis informasi buku yang ditanyakan pengguna.
        $jenisPertanyaan = $this->deteksiJenisPertanyaan($pesan);

        // Menyiapkan balasan berdasarkan jenis pertanyaan.
        switch ($jenisPertanyaan) {

            case 'stok':
                // Hanya menampilkan jumlah stok buku yang tersedia.
                $jawaban = "Stok buku {$buku->judul} tersedia sebanyak {$buku->stok_tersedia} buku.";
                break;

            case 'rating':
                // Memeriksa apakah buku sudah memiliki ulasan.
                if ($buku->ulasan_count > 0 && $buku->ulasan_avg_rating !== null) {
                    $rating = number_format((float) $buku->ulasan_avg_rating, 1);

                    $jawaban = "Rating buku {$buku->judul} adalah {$rating}/5 dari {$buku->ulasan_count} ulasan.";
                } else {
                    $jawaban = "Buku {$buku->judul} belum memiliki ulasan.";
                }
                break;

            case 'penulis':
                // Hanya menampilkan nama penulis buku.
                $jawaban = "Penulis buku {$buku->judul} adalah {$buku->penulis}.";
                break;

            case 'tahun':
                // Hanya menampilkan tahun terbit buku.
                $jawaban = "Buku {$buku->judul} diterbitkan pada tahun {$buku->tahun}.";
                break;

            case 'penerbit':
                // Hanya menampilkan nama penerbit buku.
                $jawaban = "Penerbit buku {$buku->judul} adalah {$buku->penerbit}.";
                break;

            case 'deskripsi':
                // Mengirimkan deskripsi buku untuk ditampilkan oleh chatbot.
                $jawaban = $buku->deskripsi ?: "Deskripsi buku {$buku->judul} belum tersedia.";
                break;

            case 'informasi_lengkap':
                // Menyusun seluruh informasi buku dengan urutan yang rapi.
                $jawaban = implode("\n", [
                    $buku->judul,
                    "Tahun: {$buku->tahun}",
                    "Penulis: {$buku->penulis}",
                    "Penerbit: {$buku->penerbit}",
                    "Deskripsi: " . ($buku->deskripsi ?: 'Belum tersedia.'),
                ]);
                break;

            default:
                // Meminta pengguna memperjelas informasi yang ingin diketahui.
                $jawaban = "Kamu ingin mengetahui stok, rating, penulis, tahun terbit, penerbit, atau informasi lengkap buku {$buku->judul}?";
                break;
                }

                // Mengirimkan jawaban beserta data buku yang diperlukan frontend.
                return response()->json([
                    'success' => true,
                    'message' => $jawaban,
                    'data' => [
                        'jenis' => $jenisPertanyaan,
                        'buku' => [
                            'judul' => $buku->judul,
                            'penulis' => $buku->penulis,
                            'penerbit' => $buku->penerbit,
                            'tahun' => $buku->tahun,
                            'deskripsi' => $buku->deskripsi,
                            'stok_tersedia' => $buku->stok_tersedia,
                            'rating' => $buku->ulasan_avg_rating,
                            'jumlah_ulasan' => $buku->ulasan_count,
                        ],
                    ],
                ]);
            }

    /**
     * Mengenali judul buku yang disebutkan dalam pesan pengguna.
     *
     * Pencarian dilakukan terhadap judul buku yang sudah disetujui.
     * Judul yang lebih panjang diperiksa terlebih dahulu agar
     * tidak salah mengenali judul yang memiliki kata serupa.
     */
    private function deteksiJudulBuku($pesan)
    {
        // Mengambil daftar judul buku yang sudah disetujui.
        $daftarBuku = Buku::disetujui()
            ->select('judul')
            ->get();

        // Mengurutkan judul dari yang paling panjang.
        // Tujuannya agar judul lengkap lebih diprioritaskan.
        $daftarBuku = $daftarBuku->sortByDesc(function ($buku) {
            return mb_strlen($buku->judul);
        });

        // Mengubah pesan menjadi huruf kecil agar pencarian
        // tidak membedakan huruf besar dan huruf kecil.
        $pesan = mb_strtolower($pesan);

        // Memeriksa apakah pesan mengandung salah satu judul buku.
        foreach ($daftarBuku as $buku) {

            // Mengubah judul menjadi huruf kecil sebelum dicocokkan.
            $judul = mb_strtolower($buku->judul);

            // Jika judul ditemukan di dalam pesan, kembalikan judul asli.
            if (mb_stripos($pesan, $judul) !== false) {
                return $buku->judul;
            }
        }

        // Jika tidak ada judul yang cocok, kembalikan null.
        return null;
    }

    /**
     * Mencari informasi buku berdasarkan judul.
     *
     * Hanya buku yang sudah disetujui yang dapat ditemukan.
     * Data rating dihitung dari tabel ulasan tanpa mengambil
     * komentar maupun identitas pengguna.
     */
    private function cariBuku($judul)
    {
        // Mengambil informasi buku sekaligus menghitung rating
        // dan jumlah ulasan yang dimiliki buku tersebut.
        $buku = Buku::disetujui()
            ->select([
                'id',
                'judul',
                'penulis',
                'penerbit',
                'tahun',
                'deskripsi',
                'stok_tersedia',
            ])
            ->withAvg('ulasan', 'rating')
            ->withCount('ulasan')
            ->where('judul', $judul)
            ->first();

        // Mengembalikan data buku jika ditemukan.
        // Jika tidak ditemukan, hasilnya null.
        return $buku;
    }

    /**
 * Mengenali jenis informasi buku yang ditanyakan pengguna.
 *
 * Fungsi ini menggunakan kata kunci untuk membedakan
 * pertanyaan stok, rating, penulis, tahun, penerbit,
 * deskripsi, dan informasi lengkap buku.
 */
    private function deteksiJenisPertanyaan($pesan)
    {
        // Mengubah pesan menjadi huruf kecil agar mudah diperiksa.
        $pesan = mb_strtolower($pesan);

        // Memeriksa apakah pengguna meminta informasi buku secara lengkap.
        if (
            preg_match('/informasi lengkap|detail lengkap|data lengkap|semua informasi/u', $pesan)
        ) {
            return 'informasi_lengkap';
        }

        // Memeriksa pertanyaan tentang stok buku.
        if (preg_match('/stok|persediaan|ketersediaan/u', $pesan)) {
            return 'stok';
        }

        // Memeriksa pertanyaan tentang rating dan jumlah ulasan.
        if (preg_match('/rating|bintang|penilaian|ulasan/u', $pesan)) {
            return 'rating';
        }

        // Memeriksa pertanyaan tentang penulis atau pengarang.
        if (preg_match('/penulis|pengarang|siapa yang menulis/u', $pesan)) {
            return 'penulis';
        }

        // Memeriksa pertanyaan tentang tahun terbit.
        if (preg_match('/tahun|terbit kapan|diterbitkan kapan/u', $pesan)) {
            return 'tahun';
        }

        // Memeriksa pertanyaan tentang penerbit.
        if (preg_match('/penerbit|diterbitkan oleh/u', $pesan)) {
            return 'penerbit';
        }

        // Memeriksa pertanyaan tentang isi atau deskripsi buku.
        if (preg_match('/deskripsi|sinopsis|ceritakan|isi buku|tentang buku/u', $pesan)) {
            return 'deskripsi';
        }

        // Mengembalikan null jika jenis pertanyaan belum dikenali.
        return null;
    }

    /**
     * Memeriksa apakah pertanyaan umum masih berkaitan dengan buku dan literasi.
     *
     * Fungsi ini digunakan untuk menentukan apakah pertanyaan boleh
     * diteruskan kepada Gemini atau harus diarahkan kembali ke topik Mikas.
     */
    private function isTopikUmumMikas($pesan)
    {
        // Mengubah pesan menjadi huruf kecil agar pencarian tidak terpengaruh kapitalisasi.
        $pesan = mb_strtolower($pesan);

        // Daftar kata kunci yang berkaitan dengan buku dan literasi.
        $kataKunci = [
            'buku',
            'membaca',
            'bacaan',
            'literasi',
            'perpustakaan',
            'novel',
            'cerita',
            'genre',
            'minat baca',
            'kebiasaan membaca',
            'rekomendasi buku',
            'manfaat membaca',
            'tips membaca',
            'penulis',
            'penerbit',
        ];

        // Memeriksa apakah pesan mengandung salah satu kata kunci.
        foreach ($kataKunci as $kata) {
            if (mb_stripos($pesan, $kata) !== false) {
                return true;
            }
        }

        // Mengembalikan false jika tidak ada kata kunci yang cocok.
        return false;
    }
}
