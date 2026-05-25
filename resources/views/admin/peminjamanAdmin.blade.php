<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Data Petugas</title>
    <link rel="stylesheet" href="{{ asset('css/peminjaman.css') }}">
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
                    <li class="active"><a href="{{ Route('admin.peminjamanAdmin') }}">Peminjaman</a></li>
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
                <h1>Peminjaman</h1> <!-- Ubah jadi Data Petugas sesuai gambar -->
            </header>

            <section class="content-body"> <!-- PERBAIKAN: Tambahkan pembuka section -->
                <div class="table-controls">
                    <div class="search-box">
                        <input class="fa fa-search" type="text" placeholder="Cari Peminjaman">
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Peminjam</th>
                                <th>Buku</th>
                                <th>Tgl.Ajukan</th>
                                <th>Jatuh tempo</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                    @foreach ($peminjaman as $index => $p)
                    <tr>

                        <td>{{ $index + 1 }}</td>

                        <td>
                            <strong>{{ $p->nama_peminjam }}</strong>
                        </td>

                        <td>
                            <strong>{{ $p->buku->judul }}</strong><br>
                            <small>{{ $p->buku->penulis }}</small>
                        </td>

                        <td>
                            {{ $p->tanggal_pengajuan }}
                        </td>

                        <td>
                            {{ $p->tanggal_kembali ?? '-' }}
                        </td>

                       <td>

                        <td>

                        @if(in_array($p->status, [
                            'dipinjam',
                            'menunggu_pengembalian',
                            'dikembalikan',
                            'telat',
                            'dibatalkan'
                        ]))

                            {{ ucfirst($p->status) }}

                        @else

                        <form action="{{ route('peminjaman.updateStatus', $p->id) }}"
                            method="POST">

                            @csrf

                            <select name="status"
                                    class="status-select"
                                    onchange="this.form.submit()">

                                <option value="pending"
                                    disabled
                                    {{ $p->status == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="disetujui"
                                    {{ $p->status == 'disetujui' ? 'selected' : '' }}>
                                    Disetujui
                                </option>

                                <option value="ditolak"
                                    {{ $p->status == 'ditolak' ? 'selected' : '' }}>
                                    Ditolak
                                </option>

                            </select>

                        </form>

                        @endif

                        </td>

                       <td>

                    @if($p->status == 'disetujui')

                        <!-- CEKLIS -->
                        <a href="{{ route('peminjaman.pinjam', $p->id) }}">
                            ✔
                        </a>

                        <!-- SILANG -->
                        <a href="{{ route('peminjaman.batal', $p->id) }}">
                            ✖
                        </a>

                    @else

                        -

                    @endif

                    </td>

                    </tr>
                    @endforeach
                    </tbody>
                    </table>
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
