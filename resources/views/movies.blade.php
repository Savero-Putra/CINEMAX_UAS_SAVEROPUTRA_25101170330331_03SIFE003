<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movies | CINEMAX</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #101014;
            color: #fff;
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .navbar {
            background: #1d1c22;
            padding: 20px 7%;
            border-bottom: 1px solid #333;
        }

        .brand {
            color: #e9bd58;
            font-size: 30px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-link {
            color: #fff;
            margin-left: 25px;
            transition: .3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #e9bd58;
        }

        .section {
            padding: 70px 7%;
            min-height: 75vh;
        }

        .section-label {
            color: #e9bd58;
            letter-spacing: 4px;
            font-weight: bold;
        }

        .section-title {
            font-size: 40px;
            font-weight: bold;
        }

        .search-box {
            background: #24232a;
            border: 1px solid #444;
            color: white;
            padding: 15px;
            border-radius: 8px;
        }

        .search-box:focus {
            background: #24232a;
            color: white;
            border-color: #e9bd58;
            box-shadow: none;
        }

        .search-box::placeholder {
            color: #888;
        }

        .movie-card {
            background: #1d1c22;
            border: 1px solid #333;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            transition: .3s;
        }

        .movie-card:hover {
            transform: translateY(-6px);
            border-color: #e9bd58;
        }

        .movie-poster {
            width: 100%;
            height: 380px;
            object-fit: cover;
            display: block;
        }

        .no-poster {
            width: 100%;
            height: 380px;
            background: #29282e;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #888;
        }

        .movie-info {
            padding: 20px;
        }

        .genre {
            display: inline-block;
            background: #353129;
            color: #e9bd58;
            padding: 7px 12px;
            border-radius: 5px;
            font-size: 13px;
        }

        .movie-info h5 {
            margin-top: 15px;
            font-weight: bold;
        }

        .movie-info p {
            color: #aaa;
            margin-bottom: 8px;
        }

        .empty-data {
            text-align: center;
            padding: 70px 20px;
            background: #1d1c22;
            border: 1px solid #333;
            border-radius: 12px;
        }

        footer {
            background: #1d1c22;
            border-top: 1px solid #333;
            padding: 25px;
            text-align: center;
            color: #888;
        }

        @media(max-width: 768px) {
            .navbar {
                padding: 15px 5%;
            }

            .nav-link {
                margin-left: 12px;
                font-size: 13px;
            }

            .brand {
                font-size: 23px;
            }

            .section {
                padding: 45px 5%;
            }

            .section-title {
                font-size: 30px;
            }

            .movie-poster,
            .no-poster {
                height: 250px;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">

        <a href="{{ route('home') }}" class="brand">
            CINEMAX
        </a>

        <div class="ms-auto d-flex align-items-center">

            <a href="{{ route('home') }}" class="nav-link">
                Home
            </a>

            <a href="{{ route('movies') }}" class="nav-link active">
                Movies
            </a>

            <a href="{{ route('about') }}" class="nav-link">
                About
            </a>

            <a href="{{ route('login') }}" class="nav-link">
                Login
            </a>

        </div>
    </div>
</nav>


<!-- MOVIE COLLECTION -->
<section class="section">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-4 mb-5">

        <div>
            <div class="section-label">OUR COLLECTION</div>

            <h1 class="section-title">
                Popular <span style="color:#e9bd58">Movies</span>
            </h1>
        </div>

        <input
            type="text"
            id="searchMovie"
            class="form-control search-box"
            placeholder="Cari judul film..."
            style="max-width:350px;"
        >

    </div>


    <div class="row g-4" id="movieList">

        @forelse($films as $film)

            <div class="col-6 col-md-4 col-lg-3 movie-item">

                <div class="movie-card">

                    @if($film->image)

                        <img
                            src="{{ asset('storage/' . $film->image) }}"
                            class="movie-poster"
                            alt="{{ $film->title }}"
                        >

                    @else

                        <div class="no-poster">
                            <span>No Poster</span>
                        </div>

                    @endif


                    <div class="movie-info">

                        <span class="genre">
                            {{ $film->genre }}
                        </span>

                        <h5>
                            {{ $film->title }}
                        </h5>

                        <p>
                            Sutradara: {{ $film->director }}
                        </p>

                        <p>
                            Tahun Rilis: {{ $film->release_year }}
                        </p>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="empty-data">
                    <h4>Belum Ada Film</h4>

                    <p class="text-secondary mb-0">
                        Koleksi film CINEMAX akan segera hadir.
                    </p>
                </div>

            </div>

        @endforelse

    </div>

    <div id="noResult" class="empty-data mt-4" style="display:none;">
        <h4>Film Tidak Ditemukan</h4>
        <p class="text-secondary mb-0">
            Coba gunakan kata kunci lainnya.
        </p>
    </div>

</section>


<!-- FOOTER -->
<footer>
    <p class="mb-0">
        &copy; {{ date('Y') }} CINEMAX. All Rights Reserved.
    </p>
</footer>


<!-- SEARCH SCRIPT -->
<script>

    const searchMovie = document.getElementById('searchMovie');

    searchMovie.addEventListener('input', function () {

        let keyword = this.value.toLowerCase().trim();

        let movies = document.querySelectorAll('.movie-item');

        let visibleCount = 0;

        movies.forEach(function (movie) {

            let title = movie.querySelector('h5');

            let movieTitle = title ? title.innerText.toLowerCase() : '';

            if (movieTitle.includes(keyword)) {

                movie.style.display = '';

                visibleCount++;

            } else {

                movie.style.display = 'none';

            }

        });

        document.getElementById('noResult').style.display =
            visibleCount === 0 && movies.length > 0 ? 'block' : 'none';

    });

</script>

</body>
</html>
