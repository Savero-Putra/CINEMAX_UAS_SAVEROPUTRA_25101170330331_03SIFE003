
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CINEMAX | Movie Collection</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @php
        $featured = \App\Models\Film::latest()->first();
    @endphp

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #101014;
            color: #f5f5f5;
            font-family: 'Inter', sans-serif;
        }

        .navbar {
            background: #1c1c22;
            padding: 20px 6%;
            border-bottom: 1px solid #303039;
        }

        .brand {
            color: #e8bd59;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: 2px;
            text-decoration: none;
        }

        .nav-link {
            color: #ddd !important;
            margin-left: 25px;
            font-weight: 500;
            transition: .3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #e8bd59 !important;
        }

        .hero {
            padding: 100px 7%;
            background: linear-gradient(120deg, #252126, #111116 70%);
            min-height: 580px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
        }

        .hero-content {
            max-width: 650px;
        }

        .hero-label {
            color: #e8bd59;
            font-weight: 700;
            letter-spacing: 3px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .hero h1 {
            font-size: clamp(38px, 5vw, 65px);
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 20px;
        }

        .hero h1 span {
            color: #e8bd59;
        }

        .hero p {
            color: #aaa;
            line-height: 1.8;
            max-width: 550px;
            margin-bottom: 30px;
        }

        .btn-gold {
            background: #e8bd59;
            color: #111;
            padding: 13px 30px;
            border-radius: 5px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: .3s;
        }

        .btn-gold:hover {
            background: #f5d47e;
            color: #111;
            transform: translateY(-2px);
        }

        .hero-poster {
            width: 240px;
            max-height: 350px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 15px 40px #0008;
        }

        .featured-section {
            padding: 70px 7%;
        }

        .featured-box {
            background: #1c1c23;
            border: 1px solid #303039;
            border-radius: 10px;
            padding: 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .featured-box h2 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .featured-box p {
            color: #aaa;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .featured-label {
            color: #e8bd59;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
            margin-bottom: 12px;
        }

        .featured-info {
            flex: 1;
        }

        .featured-poster {
            width: 150px;
            height: 220px;
            object-fit: cover;
            border-radius: 8px;
        }

        .info-section {
            padding: 10px 7% 70px;
        }

        .info-box {
            text-align: center;
            background: #1c1c23;
            border: 1px solid #303039;
            border-radius: 10px;
            padding: 45px 25px;
        }

        .info-box h2 {
            font-weight: 800;
            margin-bottom: 15px;
        }

        .info-box h2 span {
            color: #e8bd59;
        }

        .info-box p {
            color: #aaa;
            line-height: 1.8;
            max-width: 700px;
            margin: auto;
        }

        footer {
            background: #1c1c22;
            border-top: 1px solid #303039;
            padding: 30px 7%;
            text-align: center;
            color: #888;
        }

        footer strong {
            color: #e8bd59;
        }

        @media(max-width: 768px) {
            .hero {
                padding: 65px 7%;
                min-height: auto;
            }

            .hero-poster {
                display: none;
            }

            .featured-box {
                padding: 25px;
            }

            .featured-poster {
                width: 110px;
                height: 165px;
            }
        }

        @media(max-width: 480px) {
            .featured-box {
                flex-direction: column;
                align-items: flex-start;
            }

            .featured-poster {
                width: 130px;
                height: 190px;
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

            <button class="navbar-toggler bg-warning"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">

                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link active">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('movies') }}" class="nav-link">
                            Movies
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('about') }}" class="nav-link">
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link">
                            Login
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>


    <!-- HERO SECTION -->
    <section class="hero">

        <div class="hero-content">

            <div class="hero-label">
                WELCOME TO CINEMAX
            </div>

            <h1>
                DISCOVER YOUR<br>
                NEXT <span>FAVORITE</span> MOVIE.
            </h1>

            <p>
                Temukan berbagai koleksi film menarik dari berbagai genre.
                Jelajahi informasi film, kenali para sutradara, dan temukan
                tontonan favoritmu bersama CINEMAX.
            </p>

            <a href="{{ route('movies') }}" class="btn-gold">
                Explore Movies
            </a>

        </div>

        @if($featured && $featured->image)
            <img
                src="{{ asset('storage/' . $featured->image) }}"
                class="hero-poster"
                alt="{{ $featured->title }}"
            >
        @endif

    </section>


    <!-- FEATURED MOVIE -->
    @if($featured)
    <section class="featured-section">

        <div class="featured-box">

            <div class="featured-info">

                <div class="featured-label">
                    FEATURED MOVIE
                </div>

                <h2>
                    {{ $featured->title }}
                </h2>

                <p>
                    {{ $featured->genre }} |
                    {{ $featured->release_year }}
                </p>

                <p>
                    Disutradarai oleh {{ $featured->director }}.
                    Temukan informasi lebih lengkap mengenai film ini
                    dan berbagai koleksi film lainnya di CINEMAX.
                </p>

                <a href="{{ route('movies') }}" class="btn-gold">
                    View Movie Collection
                </a>

            </div>

            @if($featured->image)
                <img
                    src="{{ asset('storage/' . $featured->image) }}"
                    class="featured-poster"
                    alt="{{ $featured->title }}"
                >
            @endif

        </div>

    </section>
    @endif


    <!-- INTRODUCTION -->
    <section class="info-section">

        <div class="info-box">

            <h2>
                Your Ultimate <span>Movie Collection</span>
            </h2>

            <p>
                CINEMAX hadir sebagai platform katalog film yang membantu
                para pecinta film menemukan berbagai pilihan tontonan.
                Mulai dari informasi judul, genre, sutradara, hingga tahun
                rilis film, semuanya dapat dijelajahi dengan mudah melalui
                satu platform.
            </p>

            <div class="mt-4">
                <a href="{{ route('about') }}" class="btn-gold">
                    Learn More About Us
                </a>
            </div>

        </div>

    </section>


    <!-- FOOTER -->
    <footer>

        <h4 class="fw-bold mb-2">
            <strong>CINEMAX</strong>
        </h4>

        <p class="mb-1">
            Your Ultimate Movie Collection
        </p>

        <small>
            &copy; {{ date('Y') }} CINEMAX. All Rights Reserved.
        </small>

    </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
