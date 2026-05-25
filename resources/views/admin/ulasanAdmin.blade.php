@php
    use Illuminate\Support\Facades\Storage;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Ulasan</title>
    <link rel="stylesheet" href="{{ asset('css/ulasanAdmin.css') }}">
</head>
<body>

    <div class="container">

        <!-- Sidebar -->
        <aside class="sidebar">

            <div class="logo-container">

                <img
                    class="logo-icon"
                    src="{{ asset('asset/logo.png') }}"
                    alt="Logo">

                <h2>
                    Bumi<span>Read</span>
                </h2>

            </div>

            <nav>

                <ul>
                    <li><a href="{{ Route('dasboardAdmin') }}">Dashboard</a></li>
                    <li><a href="{{ Route('admin.peminjamanAdmin') }}">Peminjaman</a></li>
                    <li><a href="{{ Route('admin.pengembalianAdmin') }}">Pengembalian</a></li>
                    <li><a href="{{ Route('kelolaBukuAdmin') }}">Kelola Buku</a></li>
                    <li><a href="{{ Route('laporan.admin') }}">Laporan</a></li>
                    <li class="active"><a href="{{ Route('admin.ulasan') }}">Ulasan</a></li>
                    <li><a href="{{ Route('bannerAdmin') }}">Banner</a></li>
                    <li><a href="{{ Route('dataUser') }}">Data User</a></li>
                    <li><a href="{{ Route('dataPetugas') }}">Data Petugas</a></li>
                    <li><a href="#" id="logoutBtn">Keluar</a></li>
                </ul>

            </nav>

        </aside>

        <!-- Main Content -->
        <main class="main-content">

            <header>

                <h1>
                    Ulasan
                </h1>

            </header>

            <section class="content-body">

                <!-- SEARCH + FILTER -->
                <div class="table-controls">

                    <!-- Search Box -->
                    <div class="search-box">

                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Cari Ulasan..."
                            value="{{ request('search') }}">

                    </div>

                    <!-- Tombol Filter Rating -->
                    <div class="rating-example">

                        <button
                            type="button"
                            class="btn-star"
                            onclick="filterRating(1)">

                            <h1>1 ⭐</h1>

                        </button>

                        <button
                            type="button"
                            class="btn-star"
                            onclick="filterRating(2)">

                            <h1>2 ⭐⭐</h1>

                        </button>

                        <button
                            type="button"
                            class="btn-star"
                            onclick="filterRating(3)">

                            <h1>3 ⭐⭐⭐</h1>

                        </button>

                        <button
                            type="button"
                            class="btn-star"
                            onclick="filterRating(4)">

                            <h1>4 ⭐⭐⭐⭐</h1>

                        </button>

                        <button
                            type="button"
                            class="btn-star"
                            onclick="filterRating(5)">

                            <h1>5 ⭐⭐⭐⭐⭐</h1>

                        </button>

                        <button
                            type="button"
                            class="btn-star"
                            onclick="filterRating('semua')">

                            <h1>Semua</h1>

                        </button>

                    </div>

                </div>

                <!-- CARD INFO BUKU -->
                @if($selectedBuku)

                <div class="book-info-card">

                    <img
                        src="{{ asset('storage/' . $selectedBuku->cover) }}"
                        alt="Cover Buku"
                        class="book-cover">

                    <div class="book-details">

                        <div class="book-main-info">

                            <h3>

                                {{ $selectedBuku->judul }}

                            </h3>

                            <p class="author">

                                {{ $selectedBuku->penulis }}

                            </p>

                        </div>

                        <div class="book-stats">

                            <div class="stat-item">

                                <span class="stat-label">

                                    Rata-rata Rating

                                </span>

                                <span class="stat-value">

                                    ⭐ {{ number_format($averageRating, 1) }}

                                    <small>/5</small>

                                </span>

                            </div>

                            <div class="stat-item">

                                <span class="stat-label">

                                    Total Ulasan

                                </span>

                                <span class="stat-value">

                                    {{ $totalUlasan }}

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                @endif

                <!-- LIST ULASAN -->
                <div class="reviews-container">

                    @forelse($reviews as $review)

                    <div class="review-item">

                        <div class="user-info">

                            <div class="user-avatar">

                            @if($review->user->foto)

                                <img
                                    src="{{ asset('storage/' . $review->user->foto) }}"
                                    alt="Profile"
                                    class="avatar-img">

                            @else

                                <img
                                    src="{{ asset('asset/user.png') }}"
                                    alt="Default User"
                                    class="avatar-img">

                            @endif

                        </div>

                            <div class="user-text">

                                <h4>

                                    {{ $review->user->name }}

                                </h4>

                                <p class="date">

                                    {{ $review->created_at->format('d F Y') }}

                                </p>

                            </div>

                        </div>

                        <div class="review-content">

                            <div class="user-rating">

                                {{ str_repeat('⭐', $review->rating) }}

                            </div>

                            <p>

                                {{ $review->komentar }}

                            </p>

                        </div>

                        <!-- TITIK 3 -->
                        <form
                            action="{{ route('ulasan.destroy', $review->id) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn-more"
                                onclick="return confirm('Hapus ulasan ini?')">

                                ⋮

                            </button>

                        </form>

                    </div>

                    @empty

                    @if(request('search') && request('rating'))

                    <p>

                        Ulasan tidak ditemukan.

                    </p>

                    @endif

                    @endforelse

                </div>

            </section>

        </main>

    </div>

    <!-- POPUP LOGOUT -->
            <div id="logoutModal" class="logout-modal hidden">

                <div class="logout-box">

                    <h2>
                        Apakah anda yakin <br>
                        ingin keluar akun <br>
                        ini?
                    </h2>

                    <div class="logout-actions">

                        <!-- Tombol Ya -->
                        <form method="POST" action="/logoutAdmin">
                            @csrf
                            <button type="submit" class="btn-yes">
                                Ya
                            </button>
                        </form>

                        <!-- Tombol Tidak -->
                        <button id="cancelLogout" class="btn-no">
                            Tidak
                        </button>

                    </div>

                </div>

            </div>
    </div>

    <script>

        function filterRating(rating)
        {
            const search =
                document.getElementById('searchInput').value;

            window.location.href =
                `?search=${search}&rating=${rating}`;
        }

        const logoutBtn = document.getElementById('logoutBtn');
const logoutModal = document.getElementById('logoutModal');
const cancelLogout = document.getElementById('cancelLogout');

/* Buka popup */
logoutBtn.addEventListener('click', function(e){

    e.preventDefault();

    logoutModal.classList.remove('hidden');

});

/* Tutup popup */
cancelLogout.addEventListener('click', function(){

    logoutModal.classList.add('hidden');

});

    </script>

</body>
</html>
