<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Daftar</title>
    <link rel="stylesheet" href="{{ asset ('css/login.css') }}">
</head>
<body>

    <div class="container">
        <div class="left-section">
            <div class="overlay">
                <div class="top-nav">
                    <span class="btn-masuk-alt">MASUK</span>
                    <a class="link-daftar" href="{{ url('register') }}">DAFTAR</a>
                    <a class="link-daftar" href="{{ url('dasboard') }}">BERANDA</a>
                </div>
                <div class="content-text">
                    <h1>HAI!</h1>
                    <p>Masuk dulu yuk, lanjutrkan aktivitas <br> membacamu tanpa hambatan</p>
                </div>
            </div>
        </div>

        <div class="right-section">
            <div class="form-container">
                <h2>Masuk</h2>
                <form method="POST" action="{{ route('login.post') }}">
    @csrf

    @if ($errors->any())
        <div style="color:red; margin-bottom:10px;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="input-group">
        <input type="email" name="email" placeholder="Email" required>
    </div>

    <div class="input-group">
        <input type="password" name="password" placeholder="Kata Sandi" required>
    </div>

    <button type="submit" class="btn-primary">MASUK</button>
</form>
            </div>
        </div>
    </div>

</body>
</html>
