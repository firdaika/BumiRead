<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Data Petugas</title>
    <link rel="stylesheet" href="{{ asset('css/kelolaBukuAdmin.css') }}">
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
                    <li class="active"><a href="{{ Route('kelolaBukuAdmin') }}">Kelola Buku</a></li>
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
                <h1>Kelola Buku</h1> <!-- Ubah jadi Data Petugas sesuai gambar -->
            </header>

            <section class="content-body"> <!-- PERBAIKAN: Tambahkan pembuka section -->
               <!-- Cari bagian table-controls dan ubah menjadi seperti ini -->
                <div class="table-controls">
                    <div class="left-actions">
                        <button class="btn-add" id="openModal">+ Buku</button>
                        <button class="btn-category">+ Kategori</button>
                    </div>

                    <div class="search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" placeholder="Cari Buku">
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>Penulis</th>
                                <th>Penerbit</th>
                                <th>Tahun</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Cover</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                       <tbody>
                            @foreach($buku as $i => $b)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td>{{ $b->judul }}</td>
                                <td>{{ $b->penulis }}</td>
                                <td>{{ $b->penerbit }}</td>
                                <td>{{ $b->tahun }}</td>

                                <td>
                                    @foreach($b->kategori as $k)
                                        {{ $k->kategori }}<br>
                                    @endforeach
                                </td>

                                <td>{{ $b->stok_tersedia }} / {{ $b->stok_awal }}</td>

                                <td>

                                    @if($b->cover)

                                        <img
                                            src="{{ asset('storage/' . $b->cover) }}"
                                            width="40">

                                    @endif

                                </td>

                                 <td>
                                {{ Str::limit($b->deskripsi, 50) }}
                                 </td>


                                <td>
                                    <form action="{{ route('updateStatus', $b->id) }}" method="POST">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()">

                                            <option value="pending" disabled {{ $b->status == 'pending' ? 'selected' : '' }}>
                                                Pending
                                            </option>

                                            <option value="disetujui" {{ $b->status == 'disetujui' ? 'selected' : '' }}>
                                                Disetujui
                                            </option>

                                            <option value="ditolak" {{ $b->status == 'ditolak' ? 'selected' : '' }}>
                                                Ditolak
                                            </option>

                                        </select>
                                    </form>
                                </td>

                                <td>
                                    @if($b->status == 'disetujui')
                                        <button class="btn-edit">✏️</button>
                                        <button class="btn-delete">🗑️</button>
                                    @elseif($b->status == 'ditolak')
                                        <button class="btn-delete">🗑️</button>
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

    <!-- MODAL HARUS DI LUAR CONTAINER AGAR OVERLAY MENUTUP SELURUH LAYAR -->
    <div id="modalBuku" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Tambah Buku</h2>
            </div>
            <form action="{{ route('tambahBuku') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" required>
                </div>

                <div class="form-group">
                    <label>Penulis</label>
                    <input type="text" name="penulis" required>
                </div>

                <div class="form-group">
                    <label>Penerbit</label>
                    <input type="text" name="penerbit" required>
                </div>

                <div class="form-group">
                    <label>Tahun</label>
                    <input type="number" name="tahun" required>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                   <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                           @foreach($kategori as $k)
                                <option value="{{ $k->id }}">{{ $k->kategori }}</option>
                           @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" required>
                </div>

                <div class="form-group">
                    <label>Cover</label>
                    <input type="file" name="cover">
                </div>

                 <div class="form-group">
                   <label>Deskripsi</label>
                   <textarea name="deskripsi"></textarea>
                 </div>

                <button type="submit" class="btn-submit">Tambah</button>
                <button type="button" class="btn-cancel" id="closeModal">Batal</button>
            </form>
        </div>
    </div>

<!-- ... (di dalam body, bagian bawah setelah modalBuku) ... -->

<!-- MODAL TAMBAH KATEGORI -->
<div id="modalKategori" class="modal">
    <div class="modal-content-small">
        <div class="modal-header">
            <h2>Tambah Kategori</h2>
        </div>
        <form action="{{ route('tambahKategori') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nama Kategori</label>
                <input type="text" name="nama_kategori" placeholder="Masukkan nama kategori" required>
            </div>
            <button type="submit" class="btn-submit-dark">Simpan</button>
            <button type="button" class="btn-cancel-link" id="closeModalKategori">Batal</button>
        </form>
    </div>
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
        // Logic untuk Modal Buku (yang sudah ada)
        const modalBuku = document.getElementById("modalBuku");
        const btnOpenBuku = document.getElementById("openModal");
        const btnCloseBuku = document.getElementById("closeModal");

        btnOpenBuku.onclick = () => modalBuku.style.display = "block";
        btnCloseBuku.onclick = () => modalBuku.style.display = "none";

        // Logic untuk Modal Kategori
        const modalKategori = document.getElementById("modalKategori");
        const btnOpenKategori = document.querySelector(".btn-category"); // Menargetkan tombol + Kategori
        const btnCloseKategori = document.getElementById("closeModalKategori");

        btnOpenKategori.onclick = () => modalKategori.style.display = "block";
        btnCloseKategori.onclick = () => modalKategori.style.display = "none";

        // Tutup jika klik di luar modal
        window.onclick = function(event) {
            if (event.target == modalBuku) modalBuku.style.display = "none";
            if (event.target == modalKategori) modalKategori.style.display = "none";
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
