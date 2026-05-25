<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Laporan</title>

    <link rel="stylesheet" href="{{ asset('css/laporan.css') }}">

</head>
<body>

<div class="container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo-container">

            <img class="logo-icon"
            src="{{ asset('asset/logo.png') }}"
            alt="Logo">

            <h2>Bumi<span>Read</span></h2>

        </div>

        <nav>
            <ul>
                <li><a href="{{ Route('dasboardAdmin') }}">Dashboard</a></li>
                    <li><a href="{{ Route('admin.peminjamanAdmin') }}">Peminjaman</a></li>
                    <li><a href="{{ Route('admin.pengembalianAdmin') }}">Pengembalian</a></li>
                    <li><a href="{{ Route('kelolaBukuAdmin') }}">Kelola Buku</a></li>
                    <li class="active"><a href="{{ Route('laporan.admin') }}">Laporan</a></li>
                    <li><a href="{{ Route('admin.ulasan') }}">Ulasan</a></li>
                    <li><a href="{{ Route('bannerAdmin') }}">Banner</a></li>
                    <li><a href="{{ Route('dataUser') }}">Data User</a></li>
                    <li><a href="{{ Route('dataPetugas') }}">Data Petugas</a></li>
                    <li><a href="#" id="logoutBtn">Keluar</a></li>
            </ul>
        </nav>

    </aside>


    <!-- MAIN -->
    <main class="main-content">

        <header>
            <h1>Generate Laporan</h1>
        </header>

        <!-- FILTER -->
        <form class="filter-form"
        action="{{ route('laporan.admin') }}"
        method="GET">

            <div class="input-group">

                <label>Jenis Laporan</label>

                <select name="jenis_laporan" required>

                    <option value="">Pilih Jenis Laporan</option>

                    <option value="peminjaman"
                    {{ request('jenis_laporan') == 'peminjaman' ? 'selected' : '' }}>
                        Peminjaman
                    </option>

                    <option value="pengembalian"
                    {{ request('jenis_laporan') == 'pengembalian' ? 'selected' : '' }}>
                        Pengembalian
                    </option>

                    <option value="buku"
                    {{ request('jenis_laporan') == 'buku' ? 'selected' : '' }}>
                        Buku
                    </option>

                </select>

            </div>

            <div class="input-group">

                <label>Periode Mulai</label>

                <input type="date"
                name="periode_mulai"
                value="{{ request('periode_mulai') }}"
                required>

            </div>

            <div class="input-group">

                <label>Periode Selesai</label>

                <input type="date"
                name="periode_selesai"
                value="{{ request('periode_selesai') }}"
                required>

            </div>

            <div class="button-group">

                <button type="submit"
                class="btn btn-tampilkan">

                    Tampilkan

                </button>

                <button type="button"
                class="print-trigger-btn"
                onclick="window.print()">

                    <img src="{{ asset('asset/printer.png') }}"
                    alt="Print"
                    class="printer-img">

                </button>

            </div>

        </form>

        <!-- HEADER CETAK -->
        <div class="print-header">

            <div class="header-logo">
                <img src="{{ asset('asset/logo.png') }}" alt="Logo">
            </div>

            <div class="header-text">

                <h2>Bumi<span>Read</span></h2>


                <p>
                    Kp Kedep, Jl. Raya Kedep
                    Kelurahan, RT.02/RW.17, Tlajung<br>
                    Udik, Kec. Gn. Putri, Kabupaten
                    Bogor, Jawa Barat 16962
                </p>

            </div>

        </div>

        <hr class="header-line">

        @if(request('periode_mulai') && request('periode_selesai'))

        <div class="periode-laporan">

            <h3>
                Laporan {{ ucfirst($jenis) }}
            </h3>

            <p>

                Periode:
                {{ request('periode_mulai') }}
                -
                {{ request('periode_selesai') }}

            </p>

        </div>

        @endif

        <!-- TABEL -->
        <div class="table-container">

            {{-- ========================= --}}
            {{-- LAPORAN BUKU --}}
            {{-- ========================= --}}

            @if($jenis == 'buku')

            <table class="table-laporan">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Cover</th>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Tersedia</th>
                        <th>Stok Total</th>
                        <th>Dipinjam</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>

                            <img
                            src="{{ asset('storage/' . $item->cover) }}"
                            width="70">

                        </td>

                        <td>{{ $item->judul }}</td>

                        <td>{{ $item->penulis }}</td>

                        <td>{{ $item->penerbit }}</td>

                        <td>{{ $item->tahun }}</td>

                        <td>{{ $item->stok_tersedia }}</td>

                        <td>{{ $item->stok_awal }}</td>

                        <td>{{ $item->peminjaman->count() }}</td>

                        <td>{{ $item->status }}</td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="8">
                            Data tidak tersedia
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

            @endif



            {{-- ========================= --}}
            {{-- LAPORAN PEMINJAMAN --}}
            {{-- ========================= --}}

            @if($jenis == 'peminjaman')

            <table class="table-laporan">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tgl Pengajuan</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nama_peminjam }}</td>

                        <td>{{ $item->buku->judul }}</td>

                        <td>{{ $item->tanggal_pengajuan }}</td>

                        <td>{{ $item->tanggal_pinjam }}</td>

                        <td>{{ $item->tanggal_kembali }}</td>

                        <td>{{ $item->status }}</td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7">
                            Data tidak tersedia
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

            @endif



            {{-- ========================= --}}
            {{-- LAPORAN PENGEMBALIAN --}}
            {{-- ========================= --}}

            @if($jenis == 'pengembalian')

            <table class="table-laporan">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Buku</th>
                        <th>Tgl Dikembalikan</th>
                        <th>Kondisi</th>
                        <th>Denda</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $item->nama_peminjam }}</td>

                        <td>
                            {{ $item->peminjaman->buku->judul }}
                        </td>

                        <td>
                            {{ $item->tanggal_dikembalikan }}
                        </td>

                        <td>{{ $item->kondisi }}</td>

                        <td>
                            Rp {{ number_format($item->denda,0,',','.') }}
                        </td>

                        <td>{{ $item->status }}</td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7">
                            Data tidak tersedia
                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

            @endif

        </div>

        <div class="print-footer">

            <div class="print-signature">

                <p>
                    Bogor,
                    {{ now()->locale('id')->translatedFormat('d F Y') }}
                </p>

                <p>
                    Mengetahui, <span>Admin</span>
                </p>

                <br><br><br>

                <p>(
                    {{ session('admin_nama') }}
                    )
                </p>

            </div>

        </div>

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
