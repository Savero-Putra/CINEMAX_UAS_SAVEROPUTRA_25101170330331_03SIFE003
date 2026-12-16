
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Film CINEMAX</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #d6a83e;
            padding-bottom: 15px;
        }

        .header h1 {
            color: #d6a83e;
            margin-bottom: 5px;
            font-size: 25px;
        }

        .header p {
            margin: 0;
            color: #666;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #222;
            color: white;
            padding: 10px 5px;
        }

        td {
            border: 1px solid #ddd;
            padding: 8px 5px;
            text-align: center;
            vertical-align: middle;
        }

        tr:nth-child(even) {
            background: #f5f5f5;
        }

        .poster {
            width: 55px;
            height: 75px;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 10px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>CINEMAX</h1>
        <p>LAPORAN DATA KOLEKSI FILM</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Genre</th>
                <th>Sutradara</th>
                <th>Tahun</th>
            </tr>
        </thead>

        <tbody>
            @forelse($films as $film)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td>
                        @if($film->image && file_exists(storage_path('app/public/' . $film->image)))
                            <img
                                src="{{ storage_path('app/public/' . $film->image) }}"
                                class="poster"
                            >
                        @else
                            -
                        @endif
                    </td>

                    <td>{{ $film->title }}</td>

                    <td>{{ $film->genre }}</td>

                    <td>{{ $film->director }}</td>

                    <td>{{ $film->release_year }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data film.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak melalui sistem CINEMAX
    </div>

</body>
</html>
