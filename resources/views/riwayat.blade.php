<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Peminjaman</title>
    <link rel="stylesheet" href="{{ asset('css/rakPeminjaman.css') }}">
</head>
<body>

    <!-- Header Atas -->
    <header class="navbar">
            <div class="logo">
                <img class="logo-icon" src="{{ asset('asset/logo.png') }}" alt="BumiRead Logo">
                <span class="bumi">Bumi<span class="read">Read</span></span>
            </div>

             <div class="search-container">
                <div class="search-bar">
                    <input type="text" placeholder="Cari buku...">
                </div>
             </div>

        <div class="nav-links">
            <a href="{{ url('/dasboard') }}" class="nav-item">Beranda</a>
        </div>
    </header>

    <!-- Sub Navigation / Tab -->
    <div class="sub-header">
        <div class="container sub-nav-content">
           <h2 class="page-title">Riwayat</h2>
            <nav class="tabs">
                <a href="{{ url('/rakPeminjaman') }}" class="tab">Pinjam</a>
                <a href="#" class="tab active">Riwayat</a>
                <a href="{{ url(('/ulasan')) }}" class="tab">Ulasan</a>
            </nav>
        </div>
    </div>

    <!-- Main Content Area -->
    <main class="content-area">
            @forelse($riwayat as $item)

                <div class="book-card">

                    <div class="book-info">

                        <img
                            src="{{ asset('storage/' . $item->buku->cover) }}"
                            alt="{{ $item->buku->judul }}"
                            class="book-cover">

                        <div class="book-details">
                            <h3 class="book-title">{{ $item->buku->judul }}</h3>
                            <p>{{ $item->buku->penulis }}</p>
                            <p>{{ $item->buku->penerbit }}</p>
                            <p>{{ $item->buku->tahun }}</p>
                        </div>


                    </div>

                    <div class="card-actions">

                        <button
                            class="print-trigger-btn"
                            onclick="openModal({{ $item->id }})">

                            <img
                                src="{{ asset('asset/printer.png') }}"
                                class="printer-img">

                        </button>

                    </div>

                </div>

                @empty

                    <p>Belum ada riwayat peminjamank.</p>

                @endforelse
    </main>


    <!-- Overlay & Popup -->
    <div class="overlay" id="modalOverlay">

        <div class="modal-card">

            <span
                class="close-btn"
                onclick="closeModal()">

                &times;

            </span>

            <div class="modal-header">

                <div class="logo-area">

                    <img
                        src="{{ asset('asset/logo.png') }}"
                        alt="Logo"
                        class="logo-img">

                    <span class="brand-text">

                        Bumi<span class="blue-light">
                            Read
                        </span>

                    </span>

                </div>

                <h2 class="title-main">
                    Riwayat Pengembalian
                </h2>

            </div>

        <hr class="line-separator">

        <div
            class="modal-body"
            id="modalBody">

        </div>

        <div>

            <button
                class="print-trigger-btn"
                onclick="printModal()">

                <img
                    src="{{ asset('asset/printer.png') }}"
                    alt="Print"
                    class="print-img">

            </button>

        </div>

    </div>

</div>

<script>

    const dataRak = @json($riwayat);

    function openModal(id)
    {
        const modal =
            document.getElementById('modalOverlay');

        const modalBody =
            document.getElementById('modalBody');

        const data =
            dataRak.find(item => item.id === id);

        modalBody.innerHTML = `

        <div class="info-group">
                <span class="label">Judul</span>
                <span class="value">${data.buku.judul}</span>
            </div>

            <div class="info-group">
                <span class="label">Penulis</span>
                <span class="value">${data.buku.penulis}</span>
            </div>

            <div class="info-group">
                <span class="label">Tahun Terbit</span>
                <span class="value">${data.buku.tahun}</span>
            </div>

            <div class="info-group">
                <span class="label">Tanggal Pinjam</span>
                <span class="value">${data.tanggal_pinjam}</span>
            </div>

            <div class="info-group">
                <span class="label">Tanggal Kembali</span>
                <span class="value">${data.tanggal_kembali}</span>
            </div>

            <div class="info-group">
                <span class="label">Status</span>
                <span class="value">${data.status}</span>
            </div>

        `;

        modal.classList.add('active');
    }

    function closeModal()
    {
        document.getElementById('modalOverlay')
            .classList.remove('active');
    }

    function printModal()
    {
        window.print();
    }

    window.onclick = function(event)
    {
        const modal =
            document.getElementById('modalOverlay');

        if (event.target == modal)
        {
            closeModal();
        }
    }

</script>

</body>
</html>
