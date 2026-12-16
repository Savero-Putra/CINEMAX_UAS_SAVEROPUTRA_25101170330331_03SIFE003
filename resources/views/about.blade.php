<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Us | CINEMAX</title>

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

        /* NAVBAR */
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

        /* ABOUT HERO */
        .about-hero {
            padding: 110px 7%;
            text-align: center;
            background: linear-gradient(135deg, #1d1c22, #101014);
        }

        .section-label {
            color: #e9bd58;
            letter-spacing: 5px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .about-hero h1 {
            font-size: 55px;
            font-weight: bold;
            line-height: 1.2;
        }

        .about-hero h1 span {
            color: #e9bd58;
        }

        .about-hero p {
            color: #aaa;
            font-size: 17px;
            max-width: 850px;
            margin: 30px auto 0;
            line-height: 2;
        }

        /* ABOUT CONTENT */
        .about-content {
            padding: 90px 7%;
        }

        .about-heading {
            text-align: center;
            margin-bottom: 50px;
        }

        .about-heading h2 {
            font-size: 38px;
            font-weight: bold;
        }

        .about-heading h2 span {
            color: #e9bd58;
        }

        .about-box {
            background: #1d1c22;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 40px;
            height: 100%;
            transition: .3s;
        }

        .about-box:hover {
            border-color: #e9bd58;
            transform: translateY(-5px);
        }

        .about-box h3 {
            color: #e9bd58;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .about-box p {
            color: #aaa;
            line-height: 2;
            text-align: justify;
        }

        /* VISION */
        .vision-section {
            padding: 90px 7%;
            background: #1a191f;
            text-align: center;
        }

        .vision-section h2 {
            font-size: 40px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .vision-section p {
            color: #aaa;
            max-width: 850px;
            margin: 20px auto;
            line-height: 2;
            font-size: 17px;
        }

        .highlight {
            color: #e9bd58;
        }

        /* MISSION */
        .mission-section {
            padding: 80px 7%;
        }

        .mission-box {
            background: #1d1c22;
            border: 1px solid #333;
            border-radius: 12px;
            padding: 35px;
            height: 100%;
        }

        .mission-box h4 {
            color: #e9bd58;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .mission-box p {
            color: #aaa;
            line-height: 1.9;
            margin-bottom: 0;
        }

        /* FOOTER */
        footer {
            background: #1d1c22;
            border-top: 1px solid #333;
            padding: 30px 7%;
            text-align: center;
            color: #888;
        }

        footer span {
            color: #e9bd58;
            font-weight: bold;
        }

        /* RESPONSIVE */
        @media(max-width: 768px) {

            .navbar {
                padding: 15px 5%;
            }

            .brand {
                font-size: 23px;
            }

            .nav-link {
                margin-left: 12px;
                font-size: 13px;
            }

            .about-hero {
                padding: 75px 5%;
            }

            .about-hero h1 {
                font-size: 36px;
            }

            .about-hero p {
                font-size: 15px;
            }

            .about-content,
            .mission-section {
                padding: 55px 5%;
            }

            .about-box {
                padding: 25px;
            }

            .about-heading h2,
            .vision-section h2 {
                font-size: 30px;
            }

            .vision-section {
                padding: 60px 5%;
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

            <a href="{{ route('movies') }}" class="nav-link">
                Movies
            </a>

            <a href="{{ route('about') }}" class="nav-link active">
                About
            </a>

            <a href="{{ route('login') }}" class="nav-link">
                Login
            </a>

        </div>

    </div>
</nav>


<!-- ABOUT HERO -->
<section class="about-hero">

    <div class="section-label">
        ABOUT CINEMAX
    </div>

    <h1>
        Discover The World Of
        <span>Cinema</span>
    </h1>

    <p>
        Selamat datang di CINEMAX, sebuah platform katalog film
        yang hadir untuk memberikan kemudahan bagi para pecinta
        film dalam menemukan, mengenal, dan menjelajahi berbagai
        koleksi film dari beragam genre.

        Melalui CINEMAX, pengguna dapat memperoleh informasi
        mengenai film secara praktis, mulai dari poster film,
        judul, genre, nama sutradara, hingga tahun rilis.

        Kami menghadirkan pengalaman menjelajahi dunia perfilman
        dalam satu platform yang sederhana, informatif,
        dan mudah digunakan. CINEMAX dirancang untuk menjadi
        tempat bagi pengguna dalam menemukan berbagai pilihan
        film sesuai dengan minat dan preferensi mereka.
    </p>

</section>


<!-- ABOUT CONTENT -->
<section class="about-content">

    <div class="about-heading">

        <div class="section-label">
            GET TO KNOW US
        </div>

        <h2>
            About <span>Our Platform</span>
        </h2>

    </div>

    <div class="row g-4">

        <!-- WHO WE ARE -->
        <div class="col-md-6">

            <div class="about-box">

                <h3>Who We Are</h3>

                <p>
                    CINEMAX merupakan platform katalog film
                    yang dirancang sebagai media informasi
                    bagi masyarakat, khususnya para penggemar
                    dunia perfilman.

                    Kami menyediakan ruang bagi pengguna
                    untuk mengenal berbagai judul film
                    dari berbagai genre melalui tampilan
                    website yang modern, sederhana,
                    dan mudah dipahami.
                </p>

                <p>
                    Dengan memanfaatkan teknologi berbasis
                    website, CINEMAX berupaya menghadirkan
                    sistem pengelolaan informasi film yang
                    terstruktur sehingga informasi dapat
                    ditampilkan secara lebih efektif,
                    terorganisir, dan mudah diakses.
                </p>

            </div>

        </div>


        <!-- WHAT WE OFFER -->
        <div class="col-md-6">

            <div class="about-box">

                <h3>What We Offer</h3>

                <p>
                    CINEMAX menyediakan berbagai informasi
                    koleksi film yang dapat dijelajahi
                    oleh pengguna sesuai dengan minat
                    dan preferensi masing-masing.

                    Setiap film dilengkapi dengan informasi
                    seperti poster, judul, genre, sutradara,
                    serta tahun rilis untuk membantu
                    pengguna mengenali film yang tersedia.
                </p>

                <p>
                    Selain itu, CINEMAX dilengkapi dengan
                    fitur pencarian film yang memungkinkan
                    pengguna menemukan judul film dengan
                    lebih cepat dan praktis.

                    Kami juga menyediakan sistem pengelolaan
                    data khusus administrator untuk
                    menambahkan, memperbarui, dan menghapus
                    informasi koleksi film.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- VISION -->
<section class="vision-section">

    <div class="section-label">
        OUR PURPOSE
    </div>

    <h2>
        Our <span class="highlight">Vision</span>
    </h2>

    <p>
        Menjadi platform katalog film yang informatif,
        mudah diakses, dan nyaman digunakan oleh para
        pecinta film dalam menemukan berbagai pilihan
        tontonan dari beragam genre.

        CINEMAX berkomitmen untuk terus mengembangkan
        pengalaman pencarian informasi film melalui
        penyajian data yang terstruktur, tampilan
        yang menarik, serta fitur yang memudahkan
        pengguna dalam menjelajahi dunia perfilman.
    </p>

</section>


<!-- MISSION -->
<section class="mission-section">

    <div class="about-heading">

        <div class="section-label">
            OUR COMMITMENT
        </div>

        <h2>
            Our <span class="highlight">Mission</span>
        </h2>

    </div>

    <div class="row g-4">

        <div class="col-md-4">

            <div class="mission-box">

                <h4>01. Easy Access</h4>

                <p>
                    Memberikan kemudahan bagi pengguna
                    dalam mengakses berbagai informasi
                    film melalui platform website
                    yang praktis dan mudah digunakan.
                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="mission-box">

                <h4>02. Organized Information</h4>

                <p>
                    Menyajikan informasi film secara
                    terstruktur dan lengkap agar
                    pengguna dapat mengenali setiap
                    koleksi film dengan lebih mudah.
                </p>

            </div>

        </div>

        <div class="col-md-4">

            <div class="mission-box">

                <h4>03. Better Experience</h4>

                <p>
                    Menghadirkan pengalaman menjelajahi
                    katalog film yang nyaman melalui
                    tampilan menarik dan fitur pencarian
                    yang memudahkan pengguna.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- FOOTER -->
<footer>

    <p class="mb-0">
        &copy; {{ date('Y') }}
        <span>CINEMAX</span>.
        All Rights Reserved.
    </p>

    <small>
        Discover Your Next Favorite Movie.
    </small>

</footer>

</body>
</html>
