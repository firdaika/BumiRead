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
            </div>
        </div>

        <div class="right-section">
            <div class="form-container">
                <h2>Masuk</h2>
                <form method="POST" action="{{ route('loginPetugas.post') }}">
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
