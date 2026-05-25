<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Perpustakaan Digital</title>
    <link rel="stylesheet" href="{{ asset('css/katalogBuku.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="logo">
            <img class="logo-icon" src="{{ asset('asset/logo.png') }}" alt="Logo">
            <span class="bumi">Bumi</span><span class="read">Read</span>
        </div>

        <!-- Spacer ini penting agar posisi tengah search-bar akurat -->
        <div class="nav-spacer"></div>
    </header>

    <main class="container">
        <!-- Wrapper ini yang akan membuat tombol back dan kartu berjejer -->
        <div class="content-wrapper">

           <a href="{{ request('previous_url') }}" class="back-button">
                <img src="{{ asset('asset/back-button.png') }}"
                    alt="kembali"
                    class="icon-img">
            </a>

            <div class="book-card">
                <div class="book-info-section">
                    <div class="book-left-column">
                       <img src="{{ asset('storage/' . $buku->cover) }}"
                            alt="{{ $buku->judul }}"
                            class="book-cover">
                    </div>

                   <main class="book-details">
                        <h1 class="book-title">{{ $buku->judul }}</h1>
                        <p class="book-author">{{ $buku->penulis }}</p>

                        @if(session('error'))
                            <div class="alert-error">
                                {{ session('error') }}
                            </div>
                        @endif

                     <form action="{{ route('peminjaman.store') }}" method="POST">
    @csrf

    <input type="hidden"
        name="buku_id"
        value="{{ $buku->id }}">

    <div class="duration-container">

        <label for="durasi">
            Durasi Peminjaman
        </label>

        <div class="select-wrapper">

            <select class="status-select"
                    name="durasi"
                    id="durasi">

                <option value="3 Hari">
                    3 Hari
                </option>

                <option value="1 Minggu">
                    1 Minggu
                </option>

                <option value="2 Minggu">
                    2 Minggu
                </option>

            </select>

        </div>
    </div>

    <button type="submit" class="btn-pinjam">
        Pinjam
    </button>

</form>
</main>


    <div id="pinjamModal" class="modal-overlay">
    <div class="modal-popup">
        <div class="modal-message">
            <p>Peminjaman anda sudah di ajukan</p>
            <p>Status: <strong>Pending</strong></p>
            <p>Untuk melihat status silahkan ke halaman notifikasi</p>
        </div>
        <div class="modal-actions">
            <a href="{{ url('/dasboard') }}" class="btn-primary">Kembali ke dasboard</a>
            <a href="{{ url('/notifikasi') }}" class="btn-outline">Ke halaman notifikasi</a>
        </div>
    </div>
</div>

<script>

    const modal = document.getElementById('pinjamModal');

    // POPUP MUNCUL SAAT SUCCESS
    @if(session('success'))

        window.onload = function() {
            modal.style.display = 'flex';
        }

    @endif

    // TUTUP MODAL
    window.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

</script>

</body>
</html>
