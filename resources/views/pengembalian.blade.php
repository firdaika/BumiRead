<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Perpustakaan Digital</title>
    <link rel="stylesheet" href="{{ asset('css/pengembalian.css') }}">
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

           <a href="{{ url()->previous() }}" class="back-button">
                <img src="{{ asset('asset/back-button.png') }}"
                    alt="kembali"
                    class="icon-img">
            </a>

            <div class="book-card">
                <div class="book-info-section">
                    <div class="book-left-column">
                       <img src="{{ asset('storage/' . $peminjaman->buku->cover) }}"
                            alt="{{ $peminjaman->buku->judul }}"
                            class="book-cover">
                    </div>

                   <main class="book-details">
                        <h1 class="book-title">{{ $peminjaman->buku->judul }}</h1>
                        <p class="book-author">{{ $peminjaman->buku->penulis }}</p>
                        <p class="book-author">{{ $peminjaman->buku->penerbit }}</p>
                        <p class="book-author">{{ $peminjaman->buku->tahun }}</p>


    <form action="{{ route('pengembalian.store', $peminjaman->id) }}"
      method="POST">

        @csrf

        <button type="submit" class="btn-kembali">
            Kembalikan
        </button>

    </form>

</main>

@if(session('success'))

<div id="kembaliModal"
     class="modal-overlay"
     style="display:flex;">

    <div class="modal-popup">

        <div class="modal-message">
            <p>Pengembalian anda sudah di ajukan</p>
            <p>Status: <strong>Pending</strong></p>
            <p>Untuk melihat status silahkan ke halaman notifikasi</p>
        </div>

        <div class="modal-actions">

            <a href="{{ url('/dasboard') }}"
               class="btn-primary">

                Kembali ke dasboard

            </a>

            <a href="{{ url('/notifikasi') }}"
               class="btn-outline">

                Ke halaman notifikasi

            </a>

        </div>

    </div>

</div>

<script>

window.addEventListener('click', (e) => {

    const modal = document.getElementById('kembaliModal');

    if (e.target === modal)
    {
        modal.style.display = 'none';
    }

});

</script>

@endif


</body>
</html>
