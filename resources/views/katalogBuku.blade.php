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


            <a href="
            @if(request('from') == 'kategori')
                {{ route('kategori.show', 1) }}
            @else
                {{ route('dasboard') }}
            @endif
            " class="back-button">

                <img src="{{ asset('asset/back-button.png') }}"
                    alt="kembali"
                    class="icon-img">

            </a>


            <div class="book-card">
    <div class="book-info-section">
        <div class="book-left-column">

            <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="book-cover">

            @php
                $isWishlist = in_array($buku->id, $wishlistIds);
            @endphp

            <form id="wishlist-form"
                action="{{ route('wishlist.toggle', $buku->id) }}"
                method="POST">

                @csrf

                <button type="submit" class="bookmark-btn">

                    <img id="wishlist-icon"
                        class="icon-img-small"
                        src="{{ $isWishlist
                            ? asset('asset/bookmark-black.png')
                            : asset('asset/bookmark-white.png') }}"
                        width="30">

                </button>

            </form>

        </div>

        <div class="book-details">
            <h1 class="book-title">{{ $buku->judul }}</h1>
            <p class="book-author">{{ $buku->penulis }}</p>

            <div class="rating">
                 <div class="rating">

                    <span class="rating-stars">⭐</span>

                    <span class="rating-number">
                        {{ number_format($buku->ulasan_avg_rating ?? 0, 1) }}
                    </span>

                </div>
            </div>

            <a href="
                    @auth
                        {{ route('peminjaman.index', [
                            'id' => $buku->id,
                            'previous_url' => url()->current()
                        ]) }}
                    @else
                        {{ route('login') }}
                    @endauth
                ">

                <button class="btn-pinjam">
                    Pinjam
                </button>

            </a>
        </div>
    </div> <div class="accordion">
        <div class="accordion-item">
            <div class="accordion-header">
                <span class="label">Detail</span>
                <img src="{{ asset('asset/down-arrow.png') }}" class="arrow-icon">
            </div>
            <div class="accordion-content">
                <div class="details-text">
                    <p><strong>Penerbit:</strong> {{ $buku->penerbit }}</p>
                    <p><strong>Tahun:</strong> {{ $buku->tahun }}</p>
                    <p><strong>Stok:</strong> {{ $buku->stok_tersedia }}</p>
                </div>
            </div>
        </div>

        <div class="accordion-item">
            <div class="accordion-header">
                <span class="label">Deskripsi</span>
                <img src="{{ asset('asset/down-arrow.png') }}" class="arrow-icon">
            </div>
            <div class="accordion-content">
                <p>{{ $buku->deskripsi }}</p>
            </div>
        </div>
    </div>
</div>


    <script>

document.querySelectorAll('.accordion-header').forEach(header => {
    header.addEventListener('click', () => {

        const content = header.nextElementSibling;
        const arrow = header.querySelector('.arrow-icon');

        if (content.style.display === "block") {

            content.style.display = "none";
            arrow.style.transform = "rotate(0deg)";

        } else {

            content.style.display = "block";
            arrow.style.transform = "rotate(180deg)";
        }

    });
});

const wishlistForm = document.getElementById('wishlist-form');

wishlistForm.addEventListener('submit', function(e){

    @guest

        // kalau belum login
        window.location.href = "{{ route('login') }}";
        return;

    @endguest

    e.preventDefault();

    fetch(this.action, {

        method: 'POST',

        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        }

    })

    .then(response => response.json())

    .then(data => {

        const icon = document.getElementById('wishlist-icon');

        if(data.status === 'added') {

            icon.src = "{{ asset('asset/bookmark-black.png') }}";

        } else {

            icon.src = "{{ asset('asset/bookmark-white.png') }}";
        }

    });

});

</script>

</body>
</html>
