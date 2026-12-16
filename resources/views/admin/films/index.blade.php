<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Admin | CINEMAX</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css" rel="stylesheet">

    <style>
        body {
            background: #101014;
            color: white;
        }

        .navbar {
            background: #1c1c24;
        }

        .brand {
            color: #e5b85c;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .card {
            background: #1c1c24;
            color: white;
            border: 1px solid #343440;
        }

        .table {
            vertical-align: middle;
        }

        .poster {
            width: 65px;
            height: 90px;
            object-fit: cover;
            border-radius: 5px;
        }

        .dataTables_wrapper,
        .dataTables_wrapper label {
            color: white !important;
        }

        .dataTables_wrapper .form-control,
        .dataTables_wrapper .form-select {
            background: #292934;
            color: white;
            border-color: #41414d;
        }

        .dataTables_wrapper .page-link {
            background: #292934;
            border-color: #41414d;
            color: white;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark px-4 py-3">
    <span class="brand fs-4">CINEMAX</span>

    <form action="{{ route('admin.logout') }}" method="POST">
        @csrf
        <button class="btn btn-outline-warning">Logout</button>
    </form>
</nav>

<div class="container-fluid p-4">

    <h2>Dashboard Admin</h2>
    <p class="text-secondary">Kelola database film CINEMAX.</p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card p-4 mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">

            <h3>Data Film</h3>

            <div class="d-flex gap-2">
    
            <a href="{{ route('admin.films.exportPdf') }}"
                 class="btn btn-danger"
                     target="_blank">
                        Export PDF
                </a>

                <a href="{{ route('admin.films.create') }}"
                   class="btn btn-warning">
                    + Tambah Film
                </a>
            </div>

        </div>

        <div class="table-responsive">

            <table id="filmsTable" class="table table-dark table-hover">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Poster</th>
                        <th>Judul</th>
                        <th>Genre</th>
                        <th>Sutradara</th>
                        <th>Tahun Rilis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($films as $film)

                    <tr>
                        <td>{{ $film->id }}</td>

                        <td>
                            <img src="{{ asset('storage/'.$film->image) }}"
                                 class="poster"
                                 alt="Poster {{ $film->title }}">
                        </td>

                        <td>{{ $film->title }}</td>

                        <td>{{ $film->genre }}</td>

                        <td>{{ $film->director }}</td>

                        <td>{{ $film->release_year }}</td>

                        <td>
                            <div class="d-flex gap-1">

                                <a href="{{ route('admin.films.edit', $film->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.films.destroy', $film->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus film ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data film.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>

<script>
    $(document).ready(function () {
        $('#filmsTable').DataTable({
            pageLength: 10,
            order: [[0, 'desc']],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ film",
                infoEmpty: "Belum ada data",
                zeroRecords: "Film tidak ditemukan",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "Berikutnya",
                    previous: "Sebelumnya"
                }
            }
        });
    });
</script>

</body>
</html>
