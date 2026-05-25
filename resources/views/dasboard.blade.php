<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Perpustakaan Digital</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    </head>
<body>

    <header class="navbar">
        <div class="logo">
            <img class="logo-icon" src="{{ asset ('asset/logo.png') }}" alt="BumiRead Logo">
            <span class="bumi">Bumi</span>
            <span class="read">Read</span>
        </div>
        <div class="nav-center">
    <div class="dropdown">
        <span class="dropdown-toggle">Kategori ▾</span>
        <div class="dropdown-menu" id="dropdownMenu">
            <div class="column">
                @foreach($kolom1 as $k)
                   <a href="{{ route('kategori.show', $k->id) }}">{{ $k->kategori }}</a>
                @endforeach
            </div>

            <div class="column">
                @foreach($kolom2 as $k)
                    <a href="{{ route('kategori.show', $k->id) }}">{{ $k->kategori }}</a>
                @endforeach
            </div>
        </div>
    </div>


            <div class="search-bar">
                <input type="text" placeholder="Cari buku...">
            </div>

            <div class="bell">

                @guest
                    <a href="{{ route('login') }}">
                        <img src="{{ asset('asset/bell.png') }}" alt="Notification">
                    </a>
                @endguest

                @auth

                    @php
                        $notifBaru = \App\Models\Peminjaman::where(
                            'email_peminjam',
                            auth()->user()->email
                        )
                        ->where('is_read', false)
                        ->where('status', '!=', 'pending')
                        ->exists();
                    @endphp

                    <a href="{{ route('notifikasi') }}" class="bell-wrapper">

                        <img src="{{ asset('asset/bell.png') }}" alt="Notification">

                        @if($notifBaru)
                            <span class="notif-dot"></span>
                        @endif

                    </a>

                @endauth

            </div>
        </div>
</div>

        <div class="nav-auth">
    @guest
    <a href="{{ route('register') }}">
        <button class="btn-outline">DAFTAR</button></a>

    <button type="button" class="btn-primary" id="btnMasuk">MASUK</button>
@endguest

    @auth
    <div class="user-container">
        <div class="user-info" id="profileTrigger" style="cursor: pointer;">
                @if(Auth::user()->foto)

                    <img
                        src="{{ asset('storage/' . Auth::user()->foto) }}"
                        class="user-avatar">

                @else
                    <img src="{{ asset('asset/user.png') }}" class="user-avatar" alt="User Avatar">
                @endif
        </div>

        <div id="profileCard" class="profile-card hidden">
            <div class="profile-header">
                <div class="profile-info-top">
                @if(Auth::user()->foto)

                    <img
                        src="{{ asset('storage/' . Auth::user()->foto) }}"
                        class="card-avatar">

                @else
                    <img src="{{ asset('asset/user.png') }}" class="card-avatar" alt="User Avatar">
                @endif
                <div class="user-detail">
                    <h4>{{ Auth::user()->nama }}</h4>
                    <p>{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <a href="/profile" class="btn-view-profile">Lihat profil</a>
            </div>

            <div class="profile-footer">
                <form action="{{ route('logout') }}" method="POST" id="logout-form">
                    @csrf <button type="submit" class="btn-logout-small">Keluar</button>
                </form>
            </div>
        </div>
    </div>
@endauth

</div>
    </header>

    <main class="container">
        <div id="modalOverlay" class="overlay hidden">
            <div class="modal-card">
                <h3>Masuk sebagai:</h3>
                <div class="role-options">
                    <a href="{{ url(('loginPetugas')) }}" class="btn-role petugas">
                        <span>👷</span> Petugas
                    </a>
                    <a href="{{ url('login') }}" class="btn-role peminjam">
                        <span>📚</span> Peminjam
                    </a>
                </div>
                <button id="btnClose" class="btn-close">Batal</button>
            </div>
        </div>

                    @if($banners->count())

                    <div class="banner-slider">

                        <div class="banner-track">

                            @foreach($banners as $banner)

                            <section
                                class="hero-banner"

                                style="
                                background:
                                linear-gradient(
                                rgba(0,0,0,0.35),
                                rgba(0,0,0,0.35)
                                ),
                                url('{{ asset('storage/' . $banner->background_banner) }}');

                                background-size: cover;
                                background-position: center;
                                ">

                                <div class="hero-content">

                                    <p class="hero-quote">
                                        {{ $banner->quote }}
                                    </p>

                                    <h3>
                                        {{ $banner->judul }}
                                    </h3>

                                </div>

                                <div class="hero-images">

                                    <img
                                        src="{{ asset('storage/' . $banner->cover_buku) }}"
                                        alt="{{ $banner->judul }}"
                                    >

                                </div>

                            </section>

                            @endforeach

                        </div>

                    </div>

                    @endif

        <div class="action-buttons">
            <a href="{{ url('/rakPeminjaman') }}">
            <button class="btn-large active">Koleksi</button>
            </a>
            <a href="{{ url('/wishlist') }}">
                <button class="btn-large">Wishlist</button>
            </a>
        </div>

        <section class="book-section">

            <h2 class="section-title">Rekomendasi</h2>

            <div class="book-grid">

                @forelse($rekomendasi as $buku)

                <a href="{{ route('katalogBuku.show', [
                    'id' => $buku->id,
                    'from' => 'dashboard'
                ]) }}" class="book-card-link">

                    <div class="book-card">

                        <div class="book-cover">

                            @if($buku->cover)
                                <img
                                    src="{{ asset('storage/' . $buku->cover) }}"
                                    alt="{{ $buku->judul }}"
                                >
                            @else
                                <img
                                    src="{{ asset('asset/no-cover.png') }}"
                                    alt="No Cover"
                                >
                            @endif

                        </div>

                        <div class="book-info">

                            <h4>{{ $buku->judul }}</h4>

                            <p>{{ $buku->penulis }}</p>

                            <span class="rating">
                                ⭐ {{ number_format($buku->ulasan_avg_rating ?? 0, 1) }}
                            </span>

                        </div>

                    </div>

                </a>

                @empty

                @endforelse

            </div>

        </section>

        <section class="book-section">

            <h2 class="section-title">Populer</h2>

            <div class="book-grid">

                @forelse($populer as $buku)

                <a href="{{ route('katalogBuku.show', [
                    'id' => $buku->id,
                    'from' => 'dashboard'
                ]) }}" class="book-card-link">

                    <div class="book-card">

                        <div class="book-cover">

                            @if($buku->cover)
                                <img
                                    src="{{ asset('storage/' . $buku->cover) }}"
                                    alt="{{ $buku->judul }}"
                                >
                            @else
                                <img
                                    src="{{ asset('asset/no-cover.png') }}"
                                    alt="No Cover"
                                >
                            @endif

                        </div>

                        <div class="book-info">

                            <h4>{{ $buku->judul }}</h4>

                            <p>{{ $buku->penulis }}</p>

                            <span class="rating">
                                📚 Dipinjam {{ $buku->peminjaman_count }}x
                            </span>

                        </div>

                    </div>

                </a>

                @empty

                @endforelse

            </div>

        </section>
    </main>

    <footer class="footer">
        <div class="footer-container">
            <div class="footer-logo">
                <img src="{{ asset('asset/logo.png') }}" alt="BumiRead">
                <span class="bumi">Bumi</span>
                <span class="read">Read</span>
            </div>

            <div class="footer-content-right">
                <address class="footer-address">
                    Kp Kedep, Jl. Raya Kedep
                    Kelurahan, RT.02/RW.17, Tlajung<br>
                    Udik, Kec. Gn. Putri, Kabupaten
                    Bogor, Jawa Barat 16962
                </address>
                <p class="footer-copyright">&copy; 2026 BumiRead</p>
            </div>
        </div>
    </footer>

    <script>
    const btnMasuk = document.getElementById('btnMasuk');
    const btnClose = document.getElementById('btnClose');
    const modalOverlay = document.getElementById('modalOverlay');

    // Pastikan tombolnya ada dulu supaya tidak error di console
    if (btnMasuk) {
        btnMasuk.addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah aksi default jika ada
            modalOverlay.classList.remove('hidden');
        });
    }

    if (btnClose) {
        btnClose.addEventListener('click', function() {
            modalOverlay.classList.add('hidden');
        });
    }

    window.addEventListener('click', function(e) {
        if (e.target == modalOverlay) {
            modalOverlay.classList.add('hidden');
        }
    });

    // Script untuk Profile Card
const profileTrigger = document.getElementById('profileTrigger');
    const profileCard = document.getElementById('profileCard');

    if (profileTrigger) {
        profileTrigger.addEventListener('click', function(e) {
            // e.preventDefault(); // Gunakan ini jika profileTrigger berupa tag <a>
            e.stopPropagation();
            profileCard.classList.toggle('hidden');
        });
    }

    // Klik di luar kartu akan menutup kartu
    window.addEventListener('click', function(e) {
        if (profileCard && !profileCard.contains(e.target) && !profileTrigger.contains(e.target)) {
            profileCard.classList.add('hidden');
        }
    });

    const toggle = document.querySelector('.dropdown-toggle');
const menu = document.querySelector('#dropdownMenu');

if (toggle && menu) {
    toggle.addEventListener('click', function (e) {
        e.stopPropagation();
        menu.classList.toggle('show');
    });

    document.addEventListener('click', function () {
        menu.classList.remove('show');
    });
}

const track =
    document.querySelector('.banner-track');

const slides =
    document.querySelectorAll('.hero-banner');

let currentIndex = 0;

function moveSlider() {

    currentIndex++;

    if (currentIndex >= slides.length) {
        currentIndex = 0;
    }

    const slideWidth =
        slides[0].offsetWidth;

    const gap = 24;

    track.style.transform =
        `translateX(-${currentIndex * (slideWidth + gap)}px)`;

}

if (slides.length > 1) {

    setInterval(moveSlider, 5000);

}
</script>

</body>
</html>
