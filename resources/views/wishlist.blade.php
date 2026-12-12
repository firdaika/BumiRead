<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Peminjaman</title>
    <link rel="stylesheet" href="{{ asset('css/wishlist.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="logo">
            <img src="{{ asset(('asset/logo.png')) }}" alt="BumiRead Logo" class="logo-icon">
            <span class="bumi">Bumi</span><span class="read">Read</span>
        </div>

        <div class="search-container">
            <div class="search-bar">
                <input type="text" placeholder="Cari bukumu">
            </div>
        </div>

        <nav class="nav-links">
            <a href="{{ url('/dasboard') }}" class="nav-item">Beranda</a>
        </nav>
    </header>

    <div class="sub-header">
        <div class="sub-nav-content">
            <h2 class="page-title">Wishlist</h2>
        </div>
    </div>

    <main class="content-area">

        @forelse($wishlist as $item)

            <div class="book-card">

                <div class="book-info">

                    <img src="{{ asset('storage/' . $item->buku->cover) }}"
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

                    <form class="wishlist-form"
                        action="{{ route('wishlist.toggle', $item->buku->id) }}"
                        method="POST">

                        @csrf

                        <button type="submit" class="bookmark-btn">

                            <img src="{{ asset('asset/bookmark-black.png') }}"
                                width="28">

                        </button>

                    </form>

                </div>

            </div>

        @empty

            <p class="empty-text">
                Belum ada wishlist
            </p>

        @endforelse

    </main>

    <script>

document.querySelectorAll('.wishlist-form').forEach(form => {

    form.addEventListener('submit', function(e){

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

            if(data.status === 'removed') {

                this.closest('.book-card').remove();

            }

        });

    });

});

</script>
</body>
</html>
