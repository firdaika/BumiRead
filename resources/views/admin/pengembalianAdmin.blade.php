@php
    use Illuminate\Support\Facades\Storage;
@endphp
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
                    <li><a href="{{ Route('admin.peminjamanAdmin') }}">Peminjaman</a></li>
                    <li class="active"><a href="{{ Route('admin.pengembalianAdmin') }}">Pengembalian</a></li>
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
                                <th>Denda</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($pengembalian as $item)

                            <tr>

                                <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $item->nama_peminjam }}</strong><br>
                                    <small>{{ $item->email_peminjam }}</small>
                                </td>

                                <td>
                                    <strong>
                                        {{ $item->peminjaman->buku->judul }}
                                    </strong><br>

                                    <small>
                                        {{ $item->peminjaman->buku->penulis }}
                                    </small>
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->peminjaman->tanggal_kembali)->format('d/m/Y') }}
                                </td>

                                <td>

                                    @if($item->status == 'tepat')

                                        <span style="color:green;font-weight:bold;">
                                            Tepat
                                        </span>

                                    @elseif($item->status == 'terlambat')

                                        <span style="color:red;font-weight:bold;">
                                            Terlambat
                                            ({{ $item->telat_hari }} Hari)
                                        </span>

                                    @else

                                        <span style="color:#666;">
                                            Pending
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    Rp {{ number_format($item->denda, 0, ',', '.') }}
                                </td>

                            <td>

                                @if($item->status == 'pending')

                                    <button
                                        class="btn-proses"

                                        data-id="{{ $item->id }}"

                                        data-nama="{{ $item->nama_peminjam }}"
                                        data-email="{{ $item->email_peminjam }}"

                                        data-judul="{{ $item->peminjaman->buku->judul }}"
                                        data-penulis="{{ $item->peminjaman->buku->penulis }}"

                                        data-cover="{{ asset( 'storage/' . $item->peminjaman->buku->cover) }}"

                                        data-tglpinjam="{{ \Carbon\Carbon::parse($item->peminjaman->tanggal_pinjam)->format('d/m/Y') }}"

                                        data-deadline="{{ $item->peminjaman->tanggal_kembali }}"

                                        data-deadline-indo="{{ \Carbon\Carbon::parse($item->peminjaman->tanggal_kembali)->format('d/m/Y') }}">

                                        Proses

                                    </button>

                                @else

                                    <span style="
                                        background:#28a745;
                                        color:white;
                                        padding:8px 15px;
                                        border-radius:20px;
                                        font-size:13px;
                                        font-weight:bold;
                                    ">

                                        Sudah Diproses

                                    </span>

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

  <div class="modal-overlay" id="modalPengembalian">
    <div class="modal-card">
        <h2 style="color: #4A90E2; margin-bottom: 20px;">Detail Pengembalian</h2>

       <div class="book-section">
           <img
                src=""
                alt="Cover"
                id="modal-cover"
                style="
                    width: 120px;
                    height: 170px;
                    object-fit: cover;
                    border-radius: 10px;
                    display: block;
                    background: #ddd;
                ">

            <div>
                <p class="book-title" id="modal-judul"></p>
                <p class="book-author" id="modal-penulis"></p>
            </div>
        </div>

        <div class="info-box">

            <h3 style="color: #4A90E2; margin-top: 0;">
                Informasi Peminjaman
            </h3>

            <div style="margin-bottom: 10px;">

                <strong id="modal-nama"></strong><br>

                <span
                    id="modal-email"
                    style="
                        font-size: 13px;
                        color: #555;
                    ">
                </span>

            </div>

            <div class="info-row">

                <span class="label">
                    Tgl.Pinjam
                </span>

                <span id="modal-tglpinjam"></span>

            </div>

            <div class="info-row">

                <span class="label">
                    Jatuh tempo
                </span>

                <span id="modal-due-date"></span>

            </div>

            <span
                class="status-on-time"
                id="modal-status">

            </span>

        </div>

        <div class="return-notes-section">
            <h3 style="color: #4A90E2; font-size: 18px; margin-bottom: 15px;">Catatan Pengembalian</h3>

           <form id="returnForm" method="POST">

            @csrf

                <input type="hidden" id="pengembalian_id">

                <div class="form-group">
                    <label>Tanggal Pengembalian</label>
                    <input type="date" id="returnDate" required>
                </div>

                <div class="form-group">
                    <label>Kondisi Buku</label>
                    <div class="radio-option">
                        <input type="radio" name="kondisi" value="Baik" id="baik" checked>
                        <label for="baik" class="radio-label">Baik</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" name="kondisi" value="Rusak Ringan" id="ringan">
                        <label for="ringan" class="radio-label">Rusak Ringan</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" name="kondisi" value="Rusak Berat" id="berat">
                        <label for="berat" class="radio-label">Rusak Berat</label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Denda</label>
                    <div class="denda-box" id="dendaDisplay">Rp 0</div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 20px;">
                    <button type="submit" class="btn-submit" style="flex: 1;">Selesai</button>
                    <button type="button" class="btn-close" onclick="closeModal()" style="flex: 1;">Batal</button>
                </div>
            </form>
        </div>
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
    const modal = document.getElementById('modalPengembalian');

    const returnDateInput = document.getElementById('returnDate');
    const dendaDisplay = document.getElementById('dendaDisplay');

    let currentDeadline = "";

    // OPEN MODAL
    document.querySelectorAll('.btn-proses').forEach(button => {

        button.addEventListener('click', function () {

            const data = this.dataset;

            // Simpan ID
            document.getElementById('pengembalian_id').value = data.id;
            document.getElementById('returnForm').action =`/pengembalian/selesai/${data.id}`;

            // Data Peminjam
            document.getElementById('modal-nama').innerText = data.nama;
            document.getElementById('modal-email').innerText = data.email;

            // Data Buku
            document.getElementById('modal-judul').innerText = data.judul;
            document.getElementById('modal-penulis').innerText = data.penulis;

            // Cover
            const cover = document.getElementById('modal-cover');

            cover.src = data.cover;

            cover.onerror = function () {
                this.src = "/asset/no-cover.png";
            };

            // Tanggal
            document.getElementById('modal-tglpinjam').innerText = data.tglpinjam;

            document.getElementById('modal-due-date').innerText =
                data.deadlineIndo;

            // Deadline asli
            currentDeadline = new Date(data.deadline);

            // Reset form
            document.getElementById('returnForm').reset();

            // Reset status
            document.getElementById('modal-status').innerText =
                "Tepat Waktu";

            document.getElementById('modal-status').style.color =
                "#28a745";

            // Reset denda
            dendaDisplay.innerText = "Rp 0";
            dendaDisplay.style.color = "#888";

            // Tampilkan modal
            modal.style.display = 'flex';
        });
    });

    // CLOSE MODAL
    function closeModal() {

        modal.style.display = 'none';

        document.getElementById('returnForm').reset();

        dendaDisplay.innerText = "Rp 0";

        document.getElementById('modal-status').innerText =
            "Tepat Waktu";

        document.getElementById('modal-status').style.color =
            "#28a745";
    }

    // HITUNG DENDA
    returnDateInput.addEventListener('change', calculateDenda);

    document.querySelectorAll('input[name="kondisi"]').forEach(radio => {
        radio.addEventListener('change', calculateDenda);
    });

    function calculateDenda() {

        let dendaTotal = 0;

        if (!returnDateInput.value) {

            dendaDisplay.innerText = "Rp 0";

            return;
        }

        const returnDate = new Date(returnDateInput.value);

        // CEK TERLAMBAT
        if (returnDate > currentDeadline) {

            const diffTime =
                returnDate.getTime() - currentDeadline.getTime();

            const diffDays =
                Math.ceil(diffTime / (1000 * 60 * 60 * 24));

            dendaTotal += diffDays * 5000;

            document.getElementById('modal-status').innerText =
                "Terlambat " + diffDays + " Hari";

            document.getElementById('modal-status').style.color =
                "red";

        } else {

            document.getElementById('modal-status').innerText =
                "Tepat Waktu";

            document.getElementById('modal-status').style.color =
                "#28a745";
        }

        // CEK KONDISI
        const kondisi =
            document.querySelector(
                'input[name="kondisi"]:checked'
            ).value;

        if (kondisi === "Rusak Ringan") {
            dendaTotal += 20000;
        }

        if (kondisi === "Rusak Berat") {
            dendaTotal += 50000;
        }

        // TAMPILKAN DENDA
        dendaDisplay.innerText =
            "Rp " + dendaTotal.toLocaleString('id-ID');

        dendaDisplay.style.color =
            dendaTotal > 0 ? "#d9534f" : "#888";
    }

    // CLICK OUTSIDE
    window.onclick = function(event) {

        if (event.target == modal) {
            closeModal();
        }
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
