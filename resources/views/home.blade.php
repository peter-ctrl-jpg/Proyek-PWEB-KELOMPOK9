
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Festival Ticketing | Home</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #121417;
            color: #E4E6EB;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            border-bottom: 1px solid #2C313A;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #818CF8;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        a {
            text-decoration: none;
            color: #E4E6EB;
        }

        .btn {
            background: #6366F1;
            padding: 11px 20px;
            border-radius: 8px;
            color: white;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .hero {
            padding: 100px 8%;
            text-align: center;
            background: linear-gradient(
                135deg,
                #1C1F24,
                #252942,
                #1C1F24
            );
        }

        .hero span {
            color: #818CF8;
            font-size: 14px;
            letter-spacing: 3px;
            font-weight: bold;
        }

        .hero h1 {
            font-size: clamp(36px, 6vw, 65px);
            margin: 22px 0;
        }

        .hero p {
            color: #9AA0A6;
            max-width: 550px;
            margin: 0 auto 30px;
            line-height: 1.7;
        }

        .section {
            padding: 65px 8%;
        }

        .section h2 {
            margin-bottom: 12px;
            font-size: 27px;
        }

        .section-desc {
            color: #9AA0A6;
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(220px, 1fr)
            );
            gap: 20px;
        }

        .card {
            background: #1C1F24;
            border: 1px solid #2C313A;
            border-radius: 12px;
            padding: 25px;
        }

        .card h3 {
            margin-bottom: 12px;
        }

        .card p {
            color: #9AA0A6;
            font-size: 14px;
            line-height: 1.7;
        }

        .price {
            color: #818CF8 !important;
            font-size: 22px !important;
            font-weight: bold;
            margin: 20px 0;
        }

        footer {
            border-top: 1px solid #2C313A;
            padding: 30px 8%;
            text-align: center;
            color: #9AA0A6;
            font-size: 13px;
        }

        @media(max-width: 600px) {
            nav {
                padding: 18px 5%;
            }

            .nav-links {
                gap: 12px;
                font-size: 13px;
            }

            .hero {
                padding: 75px 6%;
            }

            .section {
                padding: 45px 6%;
            }
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">FESTIVAL.</div>

    <div class="nav-links">
        @auth
            <span>{{ Auth::user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn" type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="btn">Register</a>
        @endauth
    </div>
</nav>

<section class="hero">

    <span>MUSIC • ART • EXPERIENCE</span>

    <h1>Feel The Music.<br>Live The Moment.</h1>

    <p>
        Rasakan pengalaman festival musik yang berbeda.
        Nikmati penampilan musisi favorit, suasana meriah,
        dan momen tak terlupakan bersama teman-temanmu.
    </p>

    <a href="{{ route('login') }}" class="btn">
        Explore Tickets
    </a>

</section>

<section class="section">

    <h2>Festival Highlights</h2>

    <p class="section-desc">
        Pengalaman terbaik dalam satu festival.
    </p>

    <div class="cards">

        <div class="card">
            <h3>Live Music</h3>
            <p>
                Nikmati penampilan berbagai musisi
                dan band dalam satu panggung.
            </p>
        </div>

        <div class="card">
            <h3>Festival Experience</h3>
            <p>
                Rasakan pengalaman festival dengan
                suasana yang meriah dan interaktif.
            </p>
        </div>

        <div class="card">
            <h3>Easy Ticketing</h3>
            <p>
                Pesan tiket secara online dan dapatkan
                e-ticket digital setelah pembayaran berhasil.
            </p>
        </div>

    </div>

</section>

<section class="section">

    <h2>Ticket Packages</h2>

    <p class="section-desc">
        Pilih paket tiket sesuai pengalaman festival yang kamu inginkan.
    </p>

    <div class="cards">

        <div class="card">
            <h3>Day 1 Pass</h3>
            <p>Akses festival hari pertama.</p>
            <p class="price">Coming Soon</p>
        </div>

        <div class="card">
            <h3>Day 2 Pass</h3>
            <p>Akses festival hari kedua.</p>
            <p class="price">Coming Soon</p>
        </div>

        <div class="card">
            <h3>All-Day Bundling</h3>
            <p>Akses festival untuk seluruh hari acara.</p>
            <p class="price">Coming Soon</p>
        </div>

    </div>

</section>

<footer>
    © {{ date('Y') }} Festival Ticketing System.
    All Rights Reserved.
</footer>

</body>
</html>
