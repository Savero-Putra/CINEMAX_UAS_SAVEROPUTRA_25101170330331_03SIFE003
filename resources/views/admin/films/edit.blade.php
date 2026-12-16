<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Edit Film | CINEMAX</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
            letter-spacing: 3px;
        }

        .card {
            background: #1c1c24;
            border: 1px solid #343440;
            color: white;
        }

        .form-control {
            background: #292934;
            color: white;
            border: 1px solid #41414d;
        }

        .form-control:focus {
            background: #292934;
            color: white;
            border-color: #e5b85c;
            box-shadow: none;
        }

        .form-control::placeholder {
            color: #999;
        }

        .form-control::file-selector-button {
            background: #e5b85c;
        }

        .poster {
            width: 130px;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .btn-warning {
            background: #e5b85c;
            border: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-dark px-4 py-3">
    <span class="brand fs-3">CINEMAX</span>

    <a href="{{ route('admin.films.index') }}"
       class="btn btn-outline-warning">
        Kembali
    </a>
</nav>

<div class="container py-5">

    <h2>Edit Data Film</h2>

    <p class="text-secondary">
        Perbarui informasi film CINEMAX.
    </p>

    <div class="card p-4 mt-4">

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.films.update', $film->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label">Poster Saat Ini</label>
                <br>

                <img
                    src="{{ asset('storage/'.$film->image) }}"
                    class="poster"
                    alt="Poster {{ $film->title }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Ganti Poster Film (Opsional)</label>

                <input type="file"
                       name="image"
                       class="form-control"
                       accept="image/*">
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Film</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ old('title', $film->title) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Genre</label>

                <input type="text"
                       name="genre"
                       class="form-control"
                       value="{{ old('genre', $film->genre) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Sutradara</label>

                <input type="text"
                       name="director"
                       class="form-control"
                       value="{{ old('director', $film->director) }}"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Tahun Rilis</label>

                <input type="number"
                       name="release_year"
                       class="form-control"
                       value="{{ old('release_year', $film->release_year) }}"
                       min="1888"
                       max="{{ date('Y') }}"
                       required>
            </div>

            <button type="submit" class="btn btn-warning px-4">
                Update Film
            </button>

            <a href="{{ route('admin.films.index') }}"
               class="btn btn-secondary px-4">
                Batal
            </a>

        </form>

    </div>

</div>

</body>
</html>
