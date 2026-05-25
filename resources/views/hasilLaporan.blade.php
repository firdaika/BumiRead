<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>
        Hasil Laporan
    </title>
    <link rel="stylesheet" href="{{ asset('css/hasilLaporan.css') }}">
</head>

<body>

    <header class="report-header">
        <div class="logo-container">
            <img class="logo-icon" src="{{ asset('asset/logo.png') }}" alt="Logo">
            <h2>Bumi<span>Read</span></h2>
        </div>
        <h1>Laporan {{ ucfirst($jenis) }}</h1>
        <div style="width: 150px;"></div> </header>

    <hr class="header-line">

    <p class="periode-text">
        Periode: {{ $mulai }} sampai {{ $selesai }}
    </p>

    <table>

        <tr>

            @if($jenis == 'buku')

                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Stok</th>

            @else

                <th>Nama Peminjam</th>
                <th>Status</th>

            @endif

        </tr>

        @foreach($data as $item)

            <tr>

                @if($jenis == 'buku')

                    <td>
                        {{ $item->judul }}
                    </td>

                    <td>
                        {{ $item->penulis }}
                    </td>

                    <td>
                        {{ $item->stok_tersedia }}
                    </td>

                @else

                    <td>
                        {{ $item->nama_peminjam }}
                    </td>

                    <td>
                        {{ $item->status }}
                    </td>

                @endif

            </tr>

        @endforeach

    </table>

</body>
</html>
