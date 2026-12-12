<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Daftar</title>
    <link rel="stylesheet" href="{{ asset ('css/register.css') }}">
</head>
<body>

    <div class="container">
        <div class="left-section">
            <div class="overlay">
                <div class="top-nav">
                    <a class="link-masuk" href="{{ url('login') }}">MASUK</a>
                    <span class="btn-daftar-alt">DAFTAR</span>
                     <a class="link-masuk" href="{{ url('dasboard') }}">BERANDA</a>
                </div>
                <div class="content-text">
                    <h1>YUK GABUNG!</h1>
                    <p>Buat akun sekarang dan jadi bagian dari pengalaman seru ini</p>
                </div>
            </div>
        </div>

        <div class="right-section">
            <div class="form-container">
                <h2>Daftar</h2>
    <form method="POST" action="{{ url('/register') }}">
    @csrf

            @if ($errors->any())
            <div style="background:#ffe0e0; color:red; padding:10px; margin-bottom:10px;">
                <ul style="margin:0; padding-left:15px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    <div class="input-group">
        <input type="text" name="nama" placeholder="Nama" required>
    </div>

    <div class="input-group">
        <input type="email" name="email" placeholder="Email" required>
    </div>

    <div class="input-group">
        <input type="password" name="password" placeholder="Kata Sandi" required>
    </div>

    <!-- DROPDOWN -->
    <div>
        <select name="kota" id="kota" required>
            <option value="">Pilih Wilayah</option>
            <option value="kota bogor">Kota Bogor</option>
            <option value="kabupaten bogor">Kabupaten Bogor</option>
        </select>
    </div>

    <!-- ALAMAT (AUTO) -->
    <div class="input-group">
        <input type="text" name="alamat" id="alamat" placeholder="Alamat Lengkap" required readonly>
    </div>

    <!-- HIDDEN GPS -->
    <input type="hidden" name="lat" id="lat">
    <input type="hidden" name="lng" id="lng">

    <!-- HIDDEN STRUCTURED DATA -->
    <input type="hidden" name="city" id="city">
    <input type="hidden" name="county" id="county">

    <button type="button" class="alamat-btn" onclick="getLocation()">Ambil Lokasi Saya</button>

    <p id="status-lokasi" style="font-size:12px;"></p>

    @if ($errors->has('alamat'))
        <p style="color:red;">{{ $errors->first('alamat') }}</p>
    @endif

    <button type="submit" class="btn-primary">DAFTAR</button>
</form>
            </div>
        </div>
    </div>

  <script>
function getLocation() {
    const status = document.getElementById("status-lokasi");
    const alamatInput = document.getElementById("alamat");
    const kotaSelect = document.getElementById("kota");

    status.innerText = "Mengambil lokasi...";

    navigator.geolocation.getCurrentPosition(async function(position) {
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;

        document.getElementById('lat').value = lat;
        document.getElementById('lng').value = lng;

        try {
            const res = await fetch(
                `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`
            );

            const data = await res.json();
            const addr = data.address || {};

            alamatInput.value = data.display_name || '';

            const city = (addr.city || addr.town || addr.village || '').toLowerCase();
            const county = (addr.county || '').toLowerCase();

            const selected = kotaSelect.value;

            const isKotaBogor = city.includes('bogor');
            const isKabBogor = county.includes('bogor');

            if (!isKotaBogor && !isKabBogor) {
                status.innerText = "❌ Lokasi di luar Bogor";
            }
            else if (
                (selected === 'kota bogor' && isKotaBogor) ||
                (selected === 'kabupaten bogor' && isKabBogor)
            ) {
                status.innerText = "✅ Lokasi sesuai dengan pilihan";
            }
            else {
                status.innerText = "⚠️ Lokasi tidak sesuai, silakan ganti pilihan";
            }

        } catch (e) {
            status.innerText = "❌ Gagal ambil alamat";
        }

    }, function() {
        status.innerText = "❌ Gagal ambil lokasi";
    });
}
</script>
</body>
</html>
