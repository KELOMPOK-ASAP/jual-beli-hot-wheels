<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - DnT STORE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #14171c;
            --ink-soft: #5b6472;
            --line: #e4e1db;
            --control-line: #7b7f87;
            --paper: #faf9f7;
            --surface: #ffffff;
            --accent: #d21f2b;
            --accent-dark: #a4161a;
            --ok: #166534;
            --ok-bg: #f0fdf4;
            --ok-line: #bbf7d0;
            --danger: #b42318;
            --danger-bg: #fef3f2;
            --danger-line: #fecdca;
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
        label,
        select {
            cursor: pointer;
        }

        input {
            cursor: text;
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
        }

        .nav {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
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

        .nav a.active {
            color: var(--accent);
            background: #fdf5f5;
        }

        .btn-logout {
            background: var(--surface);
            border: 1px solid var(--control-line);
            color: var(--ink-soft);
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.45rem 0.8rem;
            border-radius: 6px;
            min-height: 36px;
        }

        .btn-logout:hover {
            border-color: var(--ink-soft);
            color: var(--ink);
        }

        main {
            flex: 1;
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: var(--ink-soft);
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
        }

        .breadcrumb a {
            color: var(--ink);
        }

        .alert {
            padding: 0.9rem 1rem;
            border-radius: 8px;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .alert-success {
            background: var(--ok-bg);
            border: 1px solid var(--ok-line);
            color: var(--ok);
        }

        .alert-danger {
            background: var(--danger-bg);
            border: 1px solid var(--danger-line);
            color: var(--danger);
        }

        .alert-close {
            background: none;
            border: none;
            font-size: 1.25rem;
            color: inherit;
            line-height: 1;
            padding: 0 0.25rem;
        }

        .kategori-layout {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 1.5rem;
            align-items: flex-start;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow: hidden;
        }

        .card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--line);
        }

        .card-header h2 {
            font-size: 1.05rem;
            font-weight: 700;
        }

        .card-body {
            padding: 1.25rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            margin-bottom: 1.25rem;
        }

        .form-label {
            font-size: 0.85rem;
            font-weight: 700;
        }

        .form-control {
            width: 100%;
            padding: 0.65rem 0.85rem;
            border: 1px solid var(--control-line);
            border-radius: 8px;
            font-size: 0.9rem;
            color: var(--ink);
            background: var(--surface);
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(210, 31, 43, 0.12);
        }

        .btn-primary {
            width: 100%;
            min-height: 44px;
            padding: 0 1.2rem;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 700;
            color: #ffffff;
            background: var(--accent);
        }

        .btn-primary:hover {
            background: var(--accent-dark);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background: var(--paper);
            padding: 0.75rem 1rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 700;
            color: var(--ink-soft);
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--line);
            font-size: 0.9rem;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .cell-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--ink-soft);
            margin-bottom: 0.25rem;
        }

        .inline-form {
            display: flex;
            gap: 0.5rem;
            align-items: flex-end;
            min-width: 240px;
        }

        .inline-form .form-control {
            min-width: 0;
        }

        .badge-count {
            display: inline-block;
            border: 1px solid var(--line);
            color: var(--ink-soft);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            white-space: nowrap;
        }

        .btn-edit-sm,
        .btn-delete-sm {
            min-height: 38px;
            padding: 0 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
            background: var(--surface);
        }

        .btn-edit-sm {
            border: 1px solid var(--control-line);
            color: var(--ink);
        }

        .btn-edit-sm:hover {
            border-color: var(--ink-soft);
        }

        .btn-delete-sm {
            border: 1px solid var(--danger);
            color: var(--danger);
            background: var(--danger-bg);
        }

        .btn-delete-sm:hover {
            border-color: var(--danger);
        }

        .empty-cell {
            text-align: center;
            color: var(--ink-soft);
            padding: 2rem;
        }

        footer {
            border-top: 1px solid var(--line);
            background: var(--surface);
            padding: 1.5rem;
            text-align: center;
            color: var(--ink-soft);
            font-size: 0.85rem;
            margin-top: auto;
        }

        @media (max-width: 860px) {
            .kategori-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 720px) {
            .site-header {
                position: static;
            }

            .nav a,
            .btn-logout {
                min-height: 44px;
                display: inline-flex;
                align-items: center;
            }

            .inline-form {
                flex-direction: column;
                align-items: stretch;
                min-width: 0;
            }

            .btn-edit-sm,
            .btn-delete-sm {
                min-height: 44px;
            }
        }
    </style>
</head>
<body>

    <header class="site-header">
        <div class="header-inner">
            <a href="{{ url('/') }}" class="wordmark">
                <strong>DnT STORE</strong>
                <span>Kelola kategori</span>
            </a>
            <nav class="nav" aria-label="Navigasi utama">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('diecast.index') }}">Katalog</a>
                <a href="{{ route('kategori.index') }}" class="active">Kategori</a>
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">Keluar</button>
                </form>
            </nav>
        </div>
    </header>

    <main>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('diecast.index') }}">Katalog Hot Wheels</a>
            <span aria-hidden="true">/</span>
            <span>Kelola kategori</span>
        </nav>

        @if (session('success'))
            <div class="alert alert-success" role="status">
                <span>{{ session('success') }}</span>
                <button type="button" class="alert-close" aria-label="Tutup notifikasi" onclick="this.parentElement.remove()">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <span>{{ $errors->first() }}</span>
                <button type="button" class="alert-close" aria-label="Tutup notifikasi" onclick="this.parentElement.remove()">&times;</button>
            </div>
        @endif

        <div class="kategori-layout">
            <section class="card" aria-labelledby="tambah-kategori">
                <div class="card-header">
                    <h2 id="tambah-kategori">Tambah kategori</h2>
                </div>
                <form action="{{ route('kategori.store') }}" method="POST" class="card-body">
                    @csrf
                    <div class="form-group">
                        <label for="nama" class="form-label">Nama kategori atau seri</label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               class="form-control"
                               placeholder="Contoh: Batman Series"
                               required>
                    </div>
                    <button type="submit" class="btn-primary">
                        Tambah kategori
                    </button>
                </form>
            </section>

            <section class="card" aria-labelledby="daftar-kategori">
                <div class="card-header">
                    <h2 id="daftar-kategori">Daftar kategori ({{ $kategoriList->count() }})</h2>
                </div>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Nama kategori</th>
                                <th style="text-align: center;">Jumlah diecast</th>
                                <th style="text-align: right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($kategoriList as $kat)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <form action="{{ route('kategori.update', $kat) }}" method="POST" id="editForm{{ $kat->id }}" class="inline-form">
                                            @csrf
                                            @method('PUT')
                                            <div style="flex: 1;">
                                                <label for="kategoriNama{{ $kat->id }}" class="cell-label">Ubah nama</label>
                                                <input type="text"
                                                       id="kategoriNama{{ $kat->id }}"
                                                       name="nama"
                                                       value="{{ $kat->nama }}"
                                                       class="form-control"
                                                       required>
                                            </div>
                                            <button type="submit" class="btn-edit-sm">Simpan</button>
                                        </form>
                                    </td>
                                    <td style="text-align: center;">
                                        <span class="badge-count">{{ $kat->diecasts_count }} unit</span>
                                    </td>
                                    <td style="text-align: right;">
                                        <form action="{{ route('kategori.destroy', $kat) }}" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Hapus kategori {{ addslashes($kat->nama) }}? Semua diecast di kategori ini juga akan terhapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete-sm">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-cell">
                                        Belum ada kategori. Tambah kategori pertama lewat form di samping.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} DnT STORE. Jual beli Hot Wheels original.</p>
    </footer>

</body>
</html>
