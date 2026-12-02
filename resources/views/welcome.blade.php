<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DnT STORE - Jual Beli Hot Wheels Original</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #14171c;
            --ink-soft: #5b6472;
            --line: #e4e1db;
            --paper: #faf9f7;
            --surface: #ffffff;
            --accent: #d21f2b;
            --accent-dark: #a4161a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
        }

        body {
            background: var(--paper);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            line-height: 1.6;
        }

        a[href],
        button,
        label {
            cursor: pointer;
        }

        :focus-visible {
            outline: 2px solid var(--accent-dark);
            outline-offset: 2px;
            border-radius: 2px;
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }

        /* Header */
        .site-header {
            border-top: 4px solid var(--accent);
            border-bottom: 1px solid var(--line);
            background: var(--surface);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .header-inner {
            max-width: 1080px;
            margin: 0 auto;
            padding: 0.9rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .wordmark {
            text-decoration: none;
            color: var(--ink);
            display: flex;
            align-items: baseline;
            gap: 0.5rem;
        }

        .wordmark strong {
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .wordmark span {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--ink-soft);
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav a {
            text-decoration: none;
            color: var(--ink-soft);
            font-size: 0.9rem;
            font-weight: 600;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
        }

        .nav a:hover {
            color: var(--ink);
            background: #f2efe9;
        }

        .nav a.is-primary {
            background: var(--accent);
            color: #ffffff;
        }

        .nav a.is-primary:hover {
            background: var(--accent-dark);
        }

        main {
            flex: 1;
            width: 100%;
        }

        .shell {
            max-width: 1080px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* Hero */
        .hero {
            padding: 4.5rem 0 3rem;
            border-bottom: 1px solid var(--line);
        }

        .hero h1 {
            font-size: clamp(2.2rem, 5vw, 3.6rem);
            line-height: 1.1;
            letter-spacing: -1.5px;
            font-weight: 800;
            max-width: 18ch;
            margin-bottom: 1.25rem;
        }

        .hero h1 em {
            font-style: normal;
            color: var(--accent);
        }

        .hero p {
            color: var(--ink-soft);
            font-size: 1.05rem;
            max-width: 56ch;
            margin-bottom: 2rem;
        }

        .hero-actions {
            display: flex;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 0 1.25rem;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid transparent;
        }

        .btn-primary {
            background: var(--accent);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--accent-dark);
        }

        .btn-ghost {
            border-color: var(--line);
            color: var(--ink);
            background: var(--surface);
        }

        .btn-ghost:hover {
            border-color: var(--ink-soft);
        }

        /* Sections */
        .section {
            padding: 3rem 0;
            border-bottom: 1px solid var(--line);
        }

        .section:last-of-type {
            border-bottom: none;
        }

        .section-title {
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--ink-soft);
            margin-bottom: 1.5rem;
        }

        .series-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            list-style: none;
        }

        .series-list li {
            border: 1px solid var(--line);
            background: var(--surface);
            border-radius: 6px;
            padding: 0.45rem 0.85rem;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .facts {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 2rem 3rem;
            list-style: none;
        }

        .fact h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.35rem;
        }

        .fact p {
            font-size: 0.9rem;
            color: var(--ink-soft);
        }

        .fact h3::before {
            content: "";
            display: inline-block;
            width: 6px;
            height: 6px;
            background: var(--accent);
            margin-right: 0.6rem;
            vertical-align: 0.15em;
        }

        footer {
            border-top: 1px solid var(--line);
            background: var(--surface);
            padding: 1.5rem;
            text-align: center;
            color: var(--ink-soft);
            font-size: 0.85rem;
        }

        footer a {
            color: var(--ink);
        }

        @media (max-width: 720px) {
            .site-header {
                position: static;
            }

            .hero {
                padding-top: 3rem;
            }

            .nav a {
                min-height: 44px;
                display: inline-flex;
                align-items: center;
            }

            .facts {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <header class="site-header">
        <div class="header-inner">
            <a href="{{ url('/') }}" class="wordmark">
                <strong>DnT STORE</strong>
                <span>Hot Wheels</span>
            </a>
            <nav class="nav" aria-label="Navigasi utama">
                <a href="{{ route('diecast.index') }}">Katalog</a>
                @auth
                    <a href="{{ route('diecast.index') }}" class="is-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('diecast.index') }}" class="is-primary">Buka katalog</a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <div class="shell">
            <section class="hero">
                <h1>Temukan Hot Wheels yang <em>belum ada</em> di rak kamu.</h1>
                <p>
                    Katalog DnT STORE berisi model Mainline, JDM, American Muscle, Car Culture,
                    sampai Super Treasure Hunt. Stok dan harga di halaman katalog mengikuti data toko.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('diecast.index') }}" class="btn btn-primary">Lihat semua diecast</a>
                    <a href="#seri" class="btn btn-ghost">Seri yang tersedia</a>
                </div>
            </section>

            <section class="section" id="seri" aria-labelledby="seri-title">
                <h2 class="section-title" id="seri-title">Seri yang dijual</h2>
                <ul class="series-list">
                    <li>Mainline Regular</li>
                    <li>Super Treasure Hunt</li>
                    <li>Car Culture &amp; Premium</li>
                    <li>JDM Series</li>
                    <li>American Muscle</li>
                    <li>Team Transport</li>
                </ul>
            </section>

            <section class="section" aria-labelledby="belanja-title">
                <h2 class="section-title" id="belanja-title">Cara belanja</h2>
                <ul class="facts">
                    <li class="fact">
                        <h3>Produk original Mattel</h3>
                        <p>Unit koleksi dari pabrikan resmi, bukan replika atau cetakan ulang.</p>
                    </li>
                    <li class="fact">
                        <h3>Stok dan harga terbaru</h3>
                        <p>Angka stok di katalog berasal dari data toko, bukan perkiraan.</p>
                    </li>
                    <li class="fact">
                        <h3>Packing pengiriman</h3>
                        <p>Setiap unit dikirim dengan dus tebal dan bubble wrap.</p>
                    </li>
                    <li class="fact">
                        <h3>Pesan langsung</h3>
                        <p>Buka detail unit di katalog, lalu lanjutkan pesanan lewat WhatsApp.</p>
                    </li>
                </ul>
            </section>
        </div>
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} DnT STORE. <a href="{{ route('diecast.index') }}">Katalog Hot Wheels</a>.</p>
    </footer>

</body>
</html>
