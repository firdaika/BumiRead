<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Peminjaman</title>
    <link rel="stylesheet" href="{{ asset('css/rakPeminjaman.css') }}">
</head>
<body>

    <!-- Header Atas -->
    <header class="navbar">
            <div class="logo">
                <img class="logo-icon" src="{{ asset('asset/logo.png') }}" alt="BumiRead Logo">
                <span class="bumi">Bumi<span class="read">Read</span></span>
            </div>

             <div class="search-container">
                <div class="search-bar">
                    <input type="text" placeholder="Cari buku...">
                </div>
             </div>

        <div class="nav-links">
            <a href="{{ url('/dasboard') }}" class="nav-item">Beranda</a>
        </div>
    </header>

    <!-- Sub Navigation / Tab -->
    <div class="sub-header">
        <div class="container sub-nav-content">
           <h2 class="page-title">Ulasan</h2>
            <nav class="tabs">
                <a href="{{ url('/rakPeminjaman') }}" class="tab">Pinjam</a>
                <a href="{{ url('/riwayat') }}" class="tab">Riwayat</a>
                <a href="{{ url('/ulasan') }}" class="tab active">Ulasan</a>
            </nav>
        </div>
    </div>

    <!-- Main Content Area -->
    <main class="content-area">

                @forelse($ulasan as $item)

                <div class="book-card">

                    <div class="book-info">

                        <img
                            src="{{ asset('storage/' . $item->buku->cover) }}"
                            class="book-cover">

                        <div class="title-and-action">

                            <h3 class="book-title">
                                {{ $item->buku->judul }}
                            </h3>
                            <p>{{ $item->buku->penulis }}</p>
                            <p>{{ $item->buku->penerbit }}</p>
                            <p>{{ $item->buku->tahun }}</p>

                            <div class="btn-ulasan">

                                <a href="{{ route('isiUlasan', $item->id) }}">

                                    Berikan Ulasan

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

                @empty

                <p>Belum ada buku untuk diulas.</p>

                @endforelse
    </main>
</body>
</html>
