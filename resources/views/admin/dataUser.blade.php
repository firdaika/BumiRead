<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Data User</title>
    <link rel="stylesheet" href="{{ asset('css/dataUser.css') }}">
    <!-- Tambahkan Font Awesome untuk icon search -->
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
                    <li><a href="{{ Route('dasboardAdmin') }}">Dashboard</a></li>
                    <li><a href="{{ Route('admin.peminjamanAdmin') }}">Peminjaman</a></li>
                    <li><a href="{{ Route('admin.pengembalianAdmin') }}">Pengembalian</a></li>
                    <li><a href="{{ Route('kelolaBukuAdmin') }}">Kelola Buku</a></li>
                    <li><a href="{{ Route('laporan.admin') }}">Laporan</a></li>
                    <li><a href="{{ Route('admin.ulasan') }}">Ulasan</a></li>
                    <li><a href="{{ Route('bannerAdmin') }}">Banner</a></li>
                    <li class="active"><a href="{{ Route('dataUser') }}">Data User</a></li>
                    <li><a href="{{ Route('dataPetugas') }}">Data Petugas</a></li>
                    <li><a href="#" id="logoutBtn">Keluar</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header>
                <h1>Data User</h1> <!-- Ubah jadi Data User sesuai gambar -->
            </header>

            <section class="content-body"> <!-- PERBAIKAN: Tambahkan pembuka section -->
                <div class="table-controls">
                    <div class="search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" placeholder="Cari User">
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Status Akun</th>
                            <th>Jumlah Telat</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($users as $user)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $user->nama }}</td>

                            <td>{{ $user->email }}</td>

                            <td>{{ $user->alamat }}</td>

                            <td>

                                @if($user->status_akun == 'aktif')

                                    <span class="aktif">
                                        Aktif
                                    </span>

                                @else

                                    <span class="nonaktif">
                                        Nonaktif
                                    </span>

                                @endif

                            </td>

                            <td>
                                {{ $user->jumlah_telat }}x
                            </td>

                            <td>

                                @if($user->foto)

                                    <img
                                        src="{{ asset('storage/' . $user->foto) }}"
                                        class="table-avatar">

                                @else

                                    <img
                                        src="{{ asset('asset/user.png') }}"
                                        class="table-avatar">

                                @endif

                            </td>

                            <td>

                                <form
                                    action="{{ route('user.delete', $user->id) }}"
                                    method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn-delete">

                                        🗑️

                                    </button>

                                </form>

                            </td>

                        </tr>

                        @endforeach
                    </tbody>
                    </table>
                </div>
            </section> <!-- PERBAIKAN: Tambahkan penutup section -->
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
