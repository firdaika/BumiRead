<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Data Petugas</title>
    <link rel="stylesheet" href="{{ asset('css/dataPetugas.css') }}">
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
                    <li><a href="{{ Route('dataUser') }}">Data User</a></li>
                    <li class="active"><a href="{{ Route('dataPetugas') }}">Data Petugas</a></li>
                    <li><a href="#" id="logoutBtn">Keluar</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header>
                <h1>Data Petugas</h1> <!-- Ubah jadi Data Petugas sesuai gambar -->
            </header>

            <section class="content-body"> <!-- PERBAIKAN: Tambahkan pembuka section -->
                <div class="table-controls">
                    <button class="btn-add" id="openModal">+ Petugas</button>
                    <div class="search-box">
                        <i class="fa fa-search"></i>
                        <input type="text" placeholder="Cari Petugas">
                    </div>
                </div>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Kata sandi</th>
                                <th>Status</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                       <tbody>
@foreach ($petugas as $index => $p)
<tr>
    <td>{{ $index + 1 }}</td>
    <td>{{ $p->nama }}</td>
    <td>{{ $p->email }}</td>

    <!-- Password (disamarkan) -->
    <td class="password-cell">********</td>

    <td>
        <form action="{{ route('petugas.status', $p->id) }}" method="POST">
            @csrf
            <select class="status-select" name="status" onchange="this.form.submit()">
                <option value="aktif" {{ $p->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ $p->status == 'nonaktif' ? 'selected' : '' }}>Non-Aktif</option>
            </select>
        </form>
    </td>

    <td>
        <img src="{{ asset('asset/user.png') }}" class="table-avatar">
    </td>

    <td>
       <form action="{{ route('petugas.delete', $p->id) }}" method="POST" onsubmit="return confirm('Yakin mau hapus?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-delete">🗑️</button>
</form>
    </td>
</tr>
@endforeach
</tbody>
                    </table>
                </div>
            </section> <!-- Penutup section sekarang sudah benar -->
        </main>
    </div>

       <!-- STRUKTUR POPUP MODAL -->
    <div id="modalOverlay" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Tambah Petugas</h2>
            </div>
            <form action="{{ route('petugas.store') }}" method="POST">
    @csrf

    <div class="form-group">
        <label>Nama Petugas</label>
        <input type="text" name="nama" required>
    </div>

    <div class="form-group">
        <label>Email Petugas</label>
        <input type="email" name="email" required>
    </div>

    <div class="form-group">
        <label>Kata Sandi</label>
        <input type="password" name="password" required>
    </div>

    <button type="submit" class="btn-submit">Tambah</button>
    <button type="button" id="closeModal" class="btn-cancel">Batal</button>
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
        const modal = document.getElementById('modalOverlay');
        const openBtn = document.getElementById('openModal');
        const closeBtn = document.getElementById('closeModal');

        openBtn.onclick = function() {
            modal.style.display = "flex";
        }

        closeBtn.onclick = function() {
            modal.style.display = "none";
        }


        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }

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
