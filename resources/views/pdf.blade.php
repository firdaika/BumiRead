<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>
        PDF Laporan
    </title>
    <link rel="stylesheet" href="{{ asset('css/pdf.css') }}">
</head>

<body>

    <h2>
        LAPORAN {{ strtoupper($jenis) }}
    </h2>

    <p>
        Periode:
        {{ $mulai }}
        sampai
        {{ $selesai }}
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

    <!-- TANDA TANGAN -->

    <div class="ttd">

        <div class="ttd-kanan">

            <p>
                {{ now()->format('d F Y') }}
            </p>

            <p>
                {{ ucfirst($user->role) }}
            </p>

            <br><br><br>

            <p>
                <strong>
                    {{ $user->name }}
                </strong>
            </p>

        </div>

    </div>

</body>
</html>
