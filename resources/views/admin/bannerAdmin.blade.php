<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BumiRead - Kelola Banner</title>

    <link rel="stylesheet" href="{{ asset('css/banner.css') }}">
</head>
<body>

    <div class="container">

        <aside class="sidebar">

            <div class="logo-container">
                <img
                    class="logo-icon"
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
                    <li><a href="{{ Route('laporan.admin') }}">Laporan</a></li>
                    <li><a href="{{ Route('admin.ulasan') }}">Ulasan</a></li>
                    <li class="active"><a href="{{ Route('bannerAdmin') }}">Banner</a></li>
                    <li><a href="{{ Route('dataUser') }}">Data User</a></li>
                    <li><a href="{{ Route('dataPetugas') }}">Data Petugas</a></li>
                    <li><a href="#" id="logoutBtn">Keluar</a></li>
                </ul>
            </nav>

        </aside>

        <main class="main-content">

            <header>
                <h1>Kelola Banner</h1>
            </header>

            <section class="content-body">

                <div class="breadcrumb-area">

                    <div class="breadcrumbs">
                        <span>Banner</span>
                    </div>

                    <div class="header-actions">

                        <button
                            type="submit"
                            form="formBanner"
                            class="btn-save-banner">

                            Simpan Banner

                        </button>
                        @if(isset($editBanner))

                            <a
                                href="{{ route('banner.index') }}"
                                class="btn-cancel-edit">

                                Batal Edit

                            </a>

                            @endif

                    </div>

                </div>

                {{-- FORM --}}
                <div class="card banner-form-card">

                    <h3 class="card-title">

                        {{ isset($editBanner)
                            ? 'Edit Banner'
                            : 'Buat Banner Baru' }}

                    </h3>

                    <form
                        id="formBanner"

                        action="{{ isset($editBanner)
                            ? route('banner.update', $editBanner->id)
                            : route('banner.store') }}"

                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        @if(isset($editBanner))
                            @method('PUT')
                        @endif

                        @csrf

                        <div class="form-grid-inputs">

                            <div class="upload-section">

                                {{-- BACKGROUND --}}
                                <div class="upload-group">

                                    <label>
                                        Background Banner
                                    </label>

                                    <span class="upload-hint">
                                        Upload gambar background banner
                                        (disarankan 1920x600px)
                                    </span>

                                    <label class="upload-box">

                                        <p>
                                            Klik untuk upload
                                            <span>
                                                atau drag & drop
                                            </span>
                                        </p>

                                        <small>
                                            JPG, PNG, WEBP
                                            (Maks. 2MB)
                                        </small>

                                        <input
                                            type="file"
                                            id="inputBackground"
                                            name="background_banner"
                                            hidden>

                                    </label>

                                </div>

                                {{-- COVER --}}
                                <div class="upload-group">

                                    <label>
                                        Cover Buku
                                    </label>

                                    <span class="upload-hint">
                                        Upload gambar cover buku
                                        yang ditampilkan
                                    </span>

                                    <label class="upload-box">

                                        <p>
                                            Klik untuk upload
                                            <span>
                                                atau drag & drop
                                            </span>
                                        </p>

                                        <small>
                                            JPG, PNG, WEBP
                                            (Maks. 2MB)
                                        </small>

                                        <input
                                            type="file"
                                            id="inputCover"
                                            name="cover_buku"
                                            hidden>

                                    </label>

                                </div>

                            </div>

                            <div class="input-section">

                                {{-- JUDUL --}}
                                <div class="form-group">

                                    <label>
                                        Judul Banner
                                    </label>

                                    <input
                                        type="text"
                                        id="inputJudul"
                                        name="judul"
                                        maxlength="100"

                                        value="{{ $editBanner->judul ?? '' }}"

                                        placeholder="Masukkan judul banner">

                                    <div class="char-count">
                                        0/100
                                    </div>

                                </div>

                                {{-- QUOTE --}}
                                <div class="form-group">

                                    <label>
                                        Paragraf / Quote
                                    </label>

                                    <textarea
                                        id="inputQuote"
                                        name="quote"
                                        maxlength="200"
                                        placeholder="Masukkan paragraf atau quote banner">{{ $editBanner->quote ?? '' }}</textarea>

                                    <div class="char-count">
                                        0/200
                                    </div>

                                </div>

                                <div class="form-row-split">

                                    {{-- URUTAN --}}
                                    <div class="form-group">

                                        <label>
                                            Urutan
                                        </label>

                                        <input
                                            type="number"
                                            name="urutan"
                                            value="{{ $editBanner->urutan ?? '' }}"
                                            placeholder="Contoh: 1">

                                        <span class="field-hint">
                                            Semakin kecil angka,
                                            semakin diutamakan
                                        </span>

                                    </div>

                                    {{-- STATUS --}}
                                    <div class="form-group">

                                        <label>
                                            Status
                                        </label>

                                        <select name="status_banner">

                                            <option
                                                value="aktif"

                                                {{ isset($editBanner) &&
                                                $editBanner->status == 'aktif'
                                                ? 'selected'
                                                : '' }}>

                                                Aktif

                                            </option>

                                            <option
                                                value="nonaktif"

                                                {{ isset($editBanner) &&
                                                $editBanner->status == 'nonaktif'
                                                ? 'selected'
                                                : '' }}>

                                                Nonaktif

                                            </option>

                                        </select>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </form>

                </div>

                {{-- PREVIEW --}}
                    <div class="card banner-preview-card">

                        <h3 class="card-title">

                            Preview Banner

                            <span class="subtitle">
                                (Realtime)
                            </span>

                        </h3>

                        <section
                            class="hero-banner"
                            id="previewBanner"

                            style="
                            background:
                            linear-gradient(
                            rgba(0,0,0,0.35),
                            rgba(0,0,0,0.35)
                            ),

                            url('{{ isset($editBanner)
                                ? asset('storage/' . $editBanner->background_banner)
                                : '' }}')

                            center/cover;
                            ">

                            <div class="hero-content">

                                <p
                                    class="hero-quote"
                                    id="previewQuote">

                                    {{ $editBanner->quote
                                        ?? 'Quote banner muncul di sini' }}

                                </p>

                                <h3 id="previewJudul">

                                    {{ $editBanner->judul
                                        ?? 'Judul Banner' }}

                                </h3>

                            </div>

                            <div class="hero-images">

                                <img
                                    id="previewCover"

                                    src="{{ isset($editBanner)
                                        ? asset('storage/' . $editBanner->cover_buku)
                                        : asset('asset/no-cover.png') }}"

                                    alt="Preview Cover">

                            </div>

                        </section>

                        <div class="alert-info">

                            <i class="fa-solid fa-circle-info"></i>

                            Preview di atas menggunakan skala memanjang
                            agar sesuai tampilan halaman user.

                        </div>

                    </div>

                {{-- TABLE --}}
                <div class="card table-card">

                    <div class="table-header-flex">

                        <h3 class="card-title">
                            Daftar Banner
                        </h3>

                    </div>

                    <div class="table-container">

                        <table>

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Preview</th>
                                    <th>Judul</th>
                                    <th>Paragraf / Quote</th>
                                    <th>Urutan</th>
                                    <th>Status</th>
                                    <th>Dibuat Pada</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($banners as $banner)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>

                                        <div
                                            class="table-preview-img"

                                            style="
                                            background-image:
                                            url('{{ asset('storage/' . $banner->background_banner) }}');
                                            ">
                                        </div>

                                    </td>

                                    <td>
                                        <strong>
                                            {{ $banner->judul }}
                                        </strong>
                                    </td>

                                    <td class="text-muted">
                                        {{ $banner->quote }}
                                    </td>

                                    <td>
                                        {{ $banner->urutan }}
                                    </td>

                                    <td>

                                        @if($banner->status == 'aktif')

                                            <span class="badge badge-success">
                                                Aktif
                                            </span>

                                        @else

                                            <span class="badge badge-danger">
                                                Nonaktif
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        {{ $banner->created_at->format('d M Y') }}

                                        <br>

                                        <small>
                                            {{ $banner->created_at->format('H:i') }} WIB
                                        </small>

                                    </td>

                                    <td>

                                        <div class="action-buttons">

                                            <a
                                                href="{{ route('banner.edit', $banner->id) }}#formBanner"

                                                class="btn-action edit"
                                                title="Edit">

                                                ✏️

                                            </a>

                                            <form
                                                action="{{ route('banner.destroy', $banner->id) }}"
                                                method="POST"

                                                onsubmit="
                                                return confirm(
                                                'Yakin ingin menghapus banner ini?'
                                                )">

                                                @csrf
                                                @method('DELETE')

                                                <div class="delete-wrapper">

                                                    <button
                                                        type="button"
                                                        class="btn-action delete toggleDelete">

                                                        🗑️

                                                    </button>

                                                    <div class="delete-popup">

                                                        <p class="delete-title">
                                                            Hapus banner?
                                                        </p>

                                                        <span class="delete-desc">
                                                            Banner yang dihapus
                                                            tidak bisa dikembalikan.
                                                        </span>

                                                        <div class="delete-actions">

                                                            <button
                                                                type="button"
                                                                class="btn-cancel-delete">

                                                                Batal

                                                            </button>

                                                                <button
                                                                    type="submit"
                                                                    class="btn-confirm-delete">

                                                                    Hapus

                                                                </button>

                                                            </form>

                                                        </div>

                                                    </div>

                                                </div>

                                            </form>

                                        </div>

                                    </td>

                                </tr>

                                @empty

                                <tr>

                                    <td colspan="8">
                                        Belum ada banner
                                    </td>

                                </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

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

const inputJudul =
    document.getElementById('inputJudul');

const inputQuote =
    document.getElementById('inputQuote');

const inputBackground =
    document.getElementById('inputBackground');

const inputCover =
    document.getElementById('inputCover');

const previewJudul =
    document.getElementById('previewJudul');

const previewQuote =
    document.getElementById('previewQuote');

const previewBanner =
    document.getElementById('previewBanner');

const previewCover =
    document.getElementById('previewCover');

inputJudul.addEventListener('input', function () {

    previewJudul.textContent =
        this.value || 'Judul Banner';

});

inputQuote.addEventListener('input', function () {

    previewQuote.textContent =
        this.value || 'Quote banner muncul di sini';

});

inputBackground.addEventListener('change', function(e) {

    const file = e.target.files[0];

    if (file) {

        const reader = new FileReader();

        reader.onload = function(event) {

            previewBanner.style.background =
                `
                linear-gradient(
                rgba(0,0,0,0.35),
                rgba(0,0,0,0.35)
                ),
                url('${event.target.result}')
                center/cover
                `;

        };

        reader.readAsDataURL(file);

    }

});

inputCover.addEventListener('change', function(e) {

    const file = e.target.files[0];

    if (file) {

        const reader = new FileReader();

        reader.onload = function(event) {

            previewCover.src =
                event.target.result;

        };

        reader.readAsDataURL(file);

    }

});

document
.querySelectorAll('.toggleDelete')
.forEach(button => {

    button.addEventListener('click', function(){

        const popup =
            this.nextElementSibling;

        document
        .querySelectorAll('.delete-popup')
        .forEach(item => {

            if(item !== popup){
                item.classList.remove('active');
            }

        });

        popup.classList.toggle('active');

    });

});

document
.querySelectorAll('.btn-cancel-delete')
.forEach(button => {

    button.addEventListener('click', function(){

        this.closest('.delete-popup')
            .classList.remove('active');

    });

});

document.addEventListener('click', function(e){

    if(!e.target.closest('.delete-wrapper')){

        document
        .querySelectorAll('.delete-popup')
        .forEach(popup => {

            popup.classList.remove('active');

        });

    }

});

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
