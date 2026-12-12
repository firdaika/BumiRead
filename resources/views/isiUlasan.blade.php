<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Berikan Ulasan</title>
    <link rel="stylesheet" href="{{ asset('css/isiUlasan.css') }}">
</head>
<body>

     <div class="content-wrapper">
        <!-- Tombol Back -->
            <a href="{{ url()->previous() }}" class="back-button">
                        <img src="{{ asset('asset/back-button.png') }}"
                            alt="kembali"
                            class="icon-img">
            </a>
     </div>


    <div class="container-ulasan">

        <div class="card-input">

            <form
                action="{{ route('ulasan.store', $peminjaman->id) }}"
                method="POST">

                @csrf

                <input
                    type="hidden"
                    name="peminjaman_id"
                    value="{{ $peminjaman->id }}">

                <input
                    type="hidden"
                    name="buku_id"
                    value="{{ $peminjaman->buku->id }}">

                <div class="book-header">

                    <img
                        src="{{ asset('storage/' . $peminjaman->buku->cover) }}"
                        class="book-cover-large">

                    <div class="book-details">

                        <h2 class="book-title-detail">

                            {{ $peminjaman->buku->judul }}

                        </h2>

                        <p class="book-author">

                            {{ $peminjaman->buku->penulis }}

                        </p>
                        <p class="book-author">{{ $peminjaman->buku->penerbit }}</p>
                        <p class="book-author">{{ $peminjaman->buku->tahun }}</p>

                        <div class="rating-section">

                            <p class="rating-text">
                                Berikan rating untuk buku ini
                            </p>

                            <div class="stars">

                                <span class="star" data-value="1">★</span>
                                <span class="star" data-value="2">★</span>
                                <span class="star" data-value="3">★</span>
                                <span class="star" data-value="4">★</span>
                                <span class="star" data-value="5">★</span>

                            </div>

                            <input
                                type="hidden"
                                name="rating"
                                id="rating-value"
                                required>

                        </div>

                    </div>

                </div>

                <div class="review-form">

                    <textarea
                        name="komentar"
                        placeholder="Berikan ulasan"
                        required></textarea>

                    <div class="button-wrapper">

                        <button
                            type="submit"
                            class="btn-simpan">

                            Simpan

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <script>

    const stars =
        document.querySelectorAll('.star');

    const ratingInput =
        document.getElementById('rating-value');

    stars.forEach((star, index) => {

        star.addEventListener('click', () => {

            const rating =
                star.dataset.value;

            ratingInput.value = rating;

            stars.forEach((s, i) => {

                if (i < rating)
                {
                    s.classList.add('active');
                }
                else
                {
                    s.classList.remove('active');
                }

            });

        });

    });

</script>

</body>
</html>
