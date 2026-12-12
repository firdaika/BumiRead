<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/dasboardPetugas.css') }}">
</head>
<body>

    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo-container">
                <img class="logo-icon" src="{{ asset('asset/logo.png') }}" alt="Logo">
                <h2>Bumi<span>Read</span></h2>
            </div>
            <nav>
                <ul>
                    <li class="active"><a href="#">Dashboard</a></li>
                    <li><a href="{{ Route('admin.peminjamanAdmin') }}">Peminjaman</a></li>
                    <li><a href="{{ Route('admin.pengembalianAdmin') }}">Pengembalian</a></li>
                    <li><a href="{{ Route('kelolaBukuAdmin') }}">Kelola Buku</a></li>
                    <li><a href="{{ Route('laporan.admin') }}">Laporan</a></li>
                    <li><a href="{{ Route('admin.ulasan') }}">Ulasan</a></li>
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
                <h1>Dashboard</h1>
                <div class="user-profile">

                    <div id="profileTrigger" style="cursor: pointer;">

                        <img
                            src="{{ asset('asset/user.png') }}"
                            alt="Profile"
                            class="profile-avatar"
                        >

                    </div>

                    <div id="profileCard" class="profile-card hidden">

                        <div class="profile-header">

                            <div class="profile-info-top">

                                <img
                                    src="{{ asset('asset/user.png') }}"
                                    class="card-avatar"
                                    alt="Avatar"
                                >

                                <div class="user-detail">
                                    <h4>{{ session('admin_nama') }}</h4>
                                    <p>{{ session('admin_email') }}</p>
                                </div>

                            </div>

                        </div>

                    </div>
            </header>

            <!-- Stats Cards -->
            <section class="stats-grid">
                <div class="card card-blue">
                    <p class="card-title">Total Buku</p>
                    <h3 class="card-h3">{{ $totalBuku }}</h3>
                    <span class="card-span">Buku</span>
                </div>
                <div class="card card-dark">
                    <p class="card-title">Buku Tersedia</p>
                    <h3 class="card-h3">{{ $bukuTersedia }}</h3>
                    <span class="card-span">Buku</span>
                </div>
                <div class="card card-light-blue">
                    <p class="card-title">Sedang Dipinjam</p>
                    <h3 class="card-h3">{{ $sedangDipinjam }}</h3>
                    <span class="card-span">Buku</span>
                </div>
                <div class="card card-medium-blue">
                    <p class="card-title">Total Peminjaman</p>
                    <h3 class="card-h3">{{ $totalPeminjaman }}</h3>
                    <span class="card-span">User</span>
                </div>
            </section>

            <!-- Lists Section -->
            <section class="lists-container">
                <!-- Direkomendasikan -->
                    <div class="list-card">

                        <h2>Direkomendasikan</h2>

                        @foreach($rekomendasi as $index => $buku)

                        <div class="list-item">

                            <span class="rank rank-{{ $index + 1 }}">
                                {{ $index + 1 }}
                            </span>

                            <div class="book-info">
                                <h4>{{ $buku->judul }}</h4>
                                <p>{{ $buku->penulis }}</p>
                            </div>

                        </div>

                        @endforeach

                    </div>

                <!-- Sedang Populer -->
                    <div class="list-card">

                        <h2>Sedang Populer</h2>

                        @foreach($populer as $index => $buku)

                        <div class="list-item">

                            <span class="rank rank-{{ $index + 1 }}">
                                {{ $index + 1 }}
                            </span>

                            <div class="book-info">
                                <h4>{{ $buku->judul }}</h4>
                                <p>{{ $buku->penulis }}</p>
                            </div>

                        </div>

                        @endforeach

                    </div>
            </section>
        </main>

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

const profileTrigger = document.getElementById('profileTrigger');
const profileCard = document.getElementById('profileCard');

if (profileTrigger) {

    profileTrigger.addEventListener('click', function(e) {

        e.stopPropagation();

        profileCard.classList.toggle('hidden');

    });

}

window.addEventListener('click', function(e) {

    if (
        profileCard &&
        !profileCard.contains(e.target) &&
        !profileTrigger.contains(e.target)
    ) {

        profileCard.classList.add('hidden');

    }

});

const logoutBtn = document.getElementById('logoutBtn');
const logoutModal = document.getElementById('logoutModal');
const cancelLogout = document.getElementById('cancelLogout');


logoutBtn.addEventListener('click', function(e){

    e.preventDefault();

    logoutModal.classList.remove('hidden');

});


cancelLogout.addEventListener('click', function(){

    logoutModal.classList.add('hidden');

});

</script>

</body>
</html>
