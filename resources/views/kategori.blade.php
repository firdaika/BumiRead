<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Perpustakaan Digital</title>
    <link rel="stylesheet" href="{{ asset('css/kategori.css') }}">
    </head>
<body>

    <header class="navbar">
    <div class="logo">
        <img class="logo-icon" src="{{ asset('asset/logo.png') }}" alt="BumiRead Logo">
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
            <input
                            type="text"
                            id="searchInput"
                            placeholder="Cari Buku..."
                            value="{{ request('search') }}">
        </div>

        <div class="nav-links">
            <a href="{{ url('/dasboard') }}" class="nav-item">Beranda</a>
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
                    <img src="{{ asset(Auth::user()->foto) }}" class="user-avatar">
                @else
                    <img src="{{ asset('asset/user.png') }}" class="user-avatar" alt="User Avatar">
                @endif
        </div>

        <div id="profileCard" class="profile-card hidden">
            <div class="profile-header">
                <div class="profile-info-top">
                 @if(Auth::user()->foto)
                    <img src="{{ asset(Auth::user()->foto) }}" class="card-avatar">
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
                    <a href="/login/admin" class="btn-role admin">
                        <span>👑</span> Admin
                    </a>
                    <a href="/login/petugas" class="btn-role petugas">
                        <span>👷</span> Petugas
                    </a>
                    <a href="{{ url('login') }}" class="btn-role peminjam">
                        <span>📚</span> Peminjam
                    </a>
                </div>
                <button id="btnClose" class="btn-close">Batal</button>
            </div>
        </div>

        <main class="container">
    <!-- Modal Login tetap di sini -->
    <div id="modalOverlay" class="overlay hidden">...</div>

    <!-- Gunakan satu saja book-grid -->
    <div class="book-grid">
        @forelse($buku as $b)
           <a href="{{ route('katalogBuku.show', [
                    'id' => $b->id,
                    'from' => 'kategori'
                ]) }}" class="book-card-link">

    <div class="book-card">
        <div class="book-cover">
            <img src="{{'storage/' . $b->cover ? asset('storage/' . $b->cover) : asset('asset/default-book.png') }}"
                alt="{{ $b->judul }}">
        </div>

                <div class="book-info">
                    <h4>{{ $b->judul }}</h4>
                    <p>{{ $b->penulis }}</p>
                    <p>{{ $b->penerbit }}</p>
                    <p>{{ $b->tahun }}</p>
                    <p><strong>Stok:</strong> {{ $b->stok_tersedia }}</p>
                </div>
            </div>
        @empty
            <p>Tidak ada buku di kategori ini.</p>
        @endforelse
    </div>
</main>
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
document.addEventListener('DOMContentLoaded', function() {
    //  Elemen Modal Login
    const btnMasuk = document.getElementById('btnMasuk');
    const btnClose = document.getElementById('btnClose');
    const modalOverlay = document.getElementById('modalOverlay');

    //  Elemen Profile Card
    const profileTrigger = document.getElementById('profileTrigger');
    const profileCard = document.getElementById('profileCard');

    //  Elemen Dropdown Kategori
    const categoryToggle = document.querySelector('.dropdown-toggle');
    const categoryMenu = document.querySelector('#dropdownMenu');

    //  LOGIKA MODAL LOGIN
    if (btnMasuk && modalOverlay) {
        btnMasuk.addEventListener('click', function(e) {
            e.preventDefault();
            modalOverlay.classList.remove('hidden');
        });
    }

    if (btnClose && modalOverlay) {
        btnClose.addEventListener('click', function() {
            modalOverlay.classList.add('hidden');
        });
    }

    //  LOGIKA PROFILE CARD
    if (profileTrigger && profileCard) {
        profileTrigger.addEventListener('click', function(e) {
            e.stopPropagation();
            profileCard.classList.toggle('hidden');
        });
    }

    //  LOGIKA DROPDOWN KATEGORI
    if (categoryToggle && categoryMenu) {
        categoryToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            categoryMenu.classList.toggle('show');
        });
    }

    //  LOGIKA KLIK DI LUAR (Untuk menutup semuanya)
    window.addEventListener('click', function(e) {
        if (e.target === modalOverlay) {
            modalOverlay.classList.add('hidden');
        }

        if (profileCard && !profileCard.contains(e.target) && !profileTrigger.contains(e.target)) {
            profileCard.classList.add('hidden');
        }

        if (categoryMenu && !categoryMenu.contains(e.target) && !categoryToggle.contains(e.target)) {
            categoryMenu.classList.remove('show');
        }
    });
});
</script>

</body>
</html>
