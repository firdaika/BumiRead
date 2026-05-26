<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Perpustakaan Digital</title>
    <link rel="stylesheet" href="{{ asset('css/notifikasi.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="logo">
            <img class="logo-icon" src="{{ asset('asset/logo.png') }}" alt="Logo">
            <span class="bumi">Bumi</span><span class="read">Read</span>
        </div>

        <!-- Search bar dibungkus container agar bisa di-center -->
        <div class="search-container">
            <div class="search-bar">
                <input type="text" placeholder="Cari buku...">
            </div>
        </div>

        <div class="nav-links">
            <a href="{{ url('/dasboard') }}" class="nav-item">Beranda</a>
        </div>
    </header>

    <div class="sub-header">
        <h2 class="page-title">Notifikasi</h2>
    </div>

   <main class="content-area">

            @foreach($notifikasi as $n)

            <div class="notification-card">
                
                <div class="status-indicator
                    @if($n->status == 'pending')
                        pending
                    @elseif($n->status == 'disetujui')
                        disetujui
                    @elseif($n->status == 'ditolak')
                        ditolak
                    @endif
                ">
                </div>

                <div class="notification-text">

                   <h3 class="notif-title">

                        // NOTIF PEMINJAMAN
                        @if($n instanceof \App\Models\Peminjaman)

                            @if($n->status == 'pending')
                                Peminjaman Sedang Diproses

                            @elseif($n->status == 'disetujui')
                                Peminjaman Disetujui

                            @elseif($n->status == 'ditolak')
                                Peminjaman Ditolak

                            @elseif($n->status == 'dipinjam')
                                Buku Sedang Dipinjam

                            @elseif($n->status == 'dibatalkan')
                                Peminjaman Dibatalkan

                            @elseif($n->status == 'dikembalikan')
                                Buku Sudah Dikembalikan
                            @endif

                        // NOTIF PENGEMBALIAN
                        @elseif($n instanceof \App\Models\Pengembalian)

                            @if($n->status == 'pending')
                                Pengembalian Sedang Diproses

                            @elseif($n->status == 'selesai')
                                Pengembalian Selesai

                            @elseif($n->status == 'tepat')
                                Pengembalian Tepat Waktu

                            @elseif($n->status == 'terlambat')
                                Pengembalian Terlambat
                            @endif

                        @endif

                    </h3>

                    <p class="notif-description">

                        Buku:
                        <strong>

                            @if($n instanceof \App\Models\Peminjaman)

                                {{ $n->buku->judul }}

                            @elseif($n instanceof \App\Models\Pengembalian)

                                {{ $n->peminjaman->buku->judul }}

                            @endif

                        </strong>

                    </p>

                    <span class="notif-time">
                        {{ $n->updated_at->diffForHumans() }}
                    </span>

                </div>

            </div>

            @endforeach

    </main>

</body>
</html>
