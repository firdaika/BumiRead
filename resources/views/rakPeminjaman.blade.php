<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Perpustakaan Digital</title>
    <link rel="stylesheet" href="{{ asset('css/rakPeminjaman.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="logo">
            <img class="logo-icon" src="{{ asset('asset/logo.png') }}" alt="Logo">
            <span class="bumi">Bumi</span><span class="read">Read</span>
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

    <div class="sub-header">
        <div class="container sub-nav-content">
            <h2 class="page-title">Peminjaman</h2>
            <nav class="tabs">
                <a href="#" class="tab active">Pinjam</a>
                <a href="{{ url('/riwayat') }}" class="tab">Riwayat</a>
                <a href="{{ url('/ulasan') }}" class="tab">Ulasan</a>
            </nav>
        </div>
    </div>

    <main class="content-area">

        @forelse($rak as $r)

        <div class="book-card">

            <a href="{{ route('pengembalian',  $r->id) }}" class="book-info">

                <img src="{{ asset('storage/' . $r->buku->cover) }}"
                    alt="{{ $r->buku->judul }}"
                    class="book-cover">

               <div class="book-details">
                        <h3 class="book-title">{{ $r->buku->judul }}</h3>
                        <p>{{ $r->buku->penulis }}</p>
                        <p>{{ $r->buku->penerbit }}</p>
                        <p>{{ $r->buku->tahun }}</p>
                    </div>

            </a>

            <div class="card-actions">

                <button class="print-trigger-btn"
                        onclick="openModal({{ $r->id }})">

                    <img src="{{ asset('asset/printer.png') }}"
                        alt="Print"
                        class="printer-img">

                </button>

            </div>

        </div>

        @empty

        <p>Belum ada buku yang dipinjam.</p>

        @endforelse

    </main>

    <!-- Overlay & Popup -->
    <div class="overlay" id="modalOverlay">
        <div class="modal-card">
            <span class="close-btn" onclick="closeModal()">&times;</span>

            <div class="modal-header">
                <div class="logo-area">
                    <img src="{{ asset('asset/logo.png') }}" alt="Logo" class="logo-img">
                    <span class="brand-text">Bumi<span class="blue-light">Read</span></span>
                </div>
                <h2 class="title-main">Peminjaman</h2>
            </div>

            <hr class="line-separator">

           <div class="modal-body" id="modalBody">

        </div>
                <div>
                    <button class="print-trigger-btn" onclick="printModal()">
                    <img src="{{ asset('asset/printer.png') }}" alt="Print" class="print-img">
                </button>
                </div>
            </div>
        </div>
    </div>

  <script>

    const dataRak = @json($rak);

    function openModal(id)
    {
        const modal = document.getElementById('modalOverlay');
        const modalBody = document.getElementById('modalBody');

        const data = dataRak.find(item => item.id === id);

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
        const modal = document.getElementById('modalOverlay');

        if (event.target == modal)
        {
            closeModal();
        }
    }

</script>
</body>
</html>
