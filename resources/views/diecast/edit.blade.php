<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Diecast - DnT STORE</title>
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

        input,
        textarea {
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
            max-width: 820px;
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

        .form-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-radius: 10px;
            overflow: hidden;
        }

        .form-header {
            padding: 1.5rem 1.75rem;
            border-bottom: 1px solid var(--line);
        }

        .form-header h1 {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .form-header p {
            font-size: 0.875rem;
            color: var(--ink-soft);
            margin-top: 0.25rem;
        }

        .form-body {
            padding: 1.75rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem 1.5rem;
        }

        .form-group-full {
            grid-column: 1 / -1;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 700;
        }

        .form-label .required {
            color: var(--accent);
        }

        .form-hint {
            font-size: 0.8rem;
            color: var(--ink-soft);
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            min-height: 44px;
            padding: 0.65rem 0.85rem;
            border: 1px solid var(--control-line);
            border-radius: 8px;
            font-size: 0.95rem;
            color: var(--ink);
            background: var(--surface);
        }

        .form-control:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(210, 31, 43, 0.12);
        }

        .form-control.is-invalid {
            border-color: var(--danger);
            background: var(--danger-bg);
        }

        .invalid-feedback {
            font-size: 0.8rem;
            color: var(--danger);
            font-weight: 600;
        }

        .upload-area {
            display: block;
            border: 1px dashed var(--control-line);
            border-radius: 8px;
            padding: 1.5rem;
            text-align: center;
            background: var(--paper);
        }

        .upload-area:hover,
        .upload-area:focus-within {
            border-color: var(--accent);
        }

        .upload-area:focus-within {
            outline: 2px solid var(--accent-dark);
            outline-offset: 2px;
        }

        .upload-input {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .current-photo-box {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--paper);
            border: 1px solid var(--line);
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 0.75rem;
        }

        .current-photo-img {
            width: 100px;
            height: 75px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid var(--line);
        }

        .current-photo-text strong {
            display: block;
            font-size: 0.85rem;
        }

        .current-photo-text small {
            color: var(--ink-soft);
            font-size: 0.8rem;
            word-break: break-all;
        }

        .upload-preview {
            max-width: 220px;
            max-height: 160px;
            object-fit: cover;
            border-radius: 6px;
            margin: 0.75rem auto 0;
            display: none;
        }

        .upload-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.25rem;
        }

        .upload-placeholder strong {
            font-size: 0.95rem;
        }

        .upload-placeholder small {
            color: var(--ink-soft);
        }

        .form-actions {
            margin-top: 1.75rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn-cancel,
        .btn-submit {
            min-height: 44px;
            padding: 0 1.25rem;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .btn-cancel {
            border: 1px solid var(--control-line);
            color: var(--ink);
            background: var(--surface);
        }

        .btn-cancel:hover {
            border-color: var(--ink-soft);
        }

        .btn-submit {
            border: none;
            color: #ffffff;
            background: var(--accent);
        }

        .btn-submit:hover {
            background: var(--accent-dark);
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

        @media (max-width: 640px) {
            .site-header {
                position: static;
            }

            .nav a,
            .btn-logout {
                min-height: 44px;
                display: inline-flex;
                align-items: center;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>

    <header class="site-header">
        <div class="header-inner">
            <a href="{{ url('/') }}" class="wordmark">
                <strong>DnT STORE</strong>
                <span>Edit diecast</span>
            </a>
            <nav class="nav" aria-label="Navigasi utama">
                <a href="{{ url('/') }}">Beranda</a>
                <a href="{{ route('diecast.index') }}">Katalog</a>
                <a href="{{ route('kategori.index') }}">Kategori</a>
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
            <span>Edit diecast #{{ $diecast->id }}</span>
        </nav>

        <div class="form-card">
            <div class="form-header">
                <h1>Edit diecast Hot Wheels</h1>
                <p>Perbarui model, kategori, harga satuan, atau stok unit.</p>
            </div>

            <form action="{{ route('diecast.update', $diecast) }}" method="POST" enctype="multipart/form-data" class="form-body">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group form-group-full">
                        <label for="nama_diecast" class="form-label">
                            Nama model Hot Wheels <span class="required" aria-hidden="true">*</span>
                        </label>
                        <input type="text"
                               id="nama_diecast"
                               name="nama_diecast"
                               class="form-control @error('nama_diecast') is-invalid @enderror"
                               placeholder="Contoh: Nissan Skyline GT-R (R34) V-Spec II"
                               value="{{ old('nama_diecast', $diecast->nama_diecast) }}"
                               required>
                        @error('nama_diecast')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kategori_id" class="form-label">
                            Kategori atau seri <span class="required" aria-hidden="true">*</span>
                        </label>
                        <select id="kategori_id"
                                name="kategori_id"
                                class="form-control @error('kategori_id') is-invalid @enderror"
                                required>
                            <option value="">Pilih kategori</option>
                            @foreach ($kategoriList as $kat)
                                <option value="{{ $kat->id }}" {{ old('kategori_id', $diecast->kategori_id) == $kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="skala" class="form-label">
                            Skala diecast <span class="required" aria-hidden="true">*</span>
                        </label>
                        <select id="skala"
                                name="skala"
                                class="form-control @error('skala') is-invalid @enderror"
                                required>
                            @php $currSkala = old('skala', $diecast->skala); @endphp
                            <option value="1:64" {{ $currSkala === '1:64' ? 'selected' : '' }}>1:64 (Standard Hot Wheels)</option>
                            <option value="1:43" {{ $currSkala === '1:43' ? 'selected' : '' }}>1:43 (Medium Collector)</option>
                            <option value="1:18" {{ $currSkala === '1:18' ? 'selected' : '' }}>1:18 (Large Scale)</option>
                            <option value="1:24" {{ $currSkala === '1:24' ? 'selected' : '' }}>1:24</option>
                            <option value="1:32" {{ $currSkala === '1:32' ? 'selected' : '' }}>1:32</option>
                        </select>
                        @error('skala')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="harga" class="form-label">
                            Harga jual satuan (Rp) <span class="required" aria-hidden="true">*</span>
                        </label>
                        <input type="number"
                               id="harga"
                               name="harga"
                               min="0"
                               step="1000"
                               class="form-control @error('harga') is-invalid @enderror"
                               placeholder="Contoh: 75000"
                               value="{{ old('harga', $diecast->effective_harga) }}"
                               required>
                        @error('harga')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="stok" class="form-label">
                            Stok unit ready <span class="required" aria-hidden="true">*</span>
                        </label>
                        <input type="number"
                               id="stok"
                               name="stok"
                               min="0"
                               class="form-control @error('stok') is-invalid @enderror"
                               placeholder="Contoh: 5"
                               value="{{ old('stok', $diecast->stok) }}"
                               required>
                        @error('stok')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group form-group-full">
                        <span class="form-label" id="gambar-label">
                            Ganti foto diecast <span class="form-hint">(opsional, JPG/PNG/WEBP maks. 2 MB)</span>
                        </span>

                        <div class="current-photo-box">
                            <img src="{{ $diecast->gambar_url }}" alt="{{ $diecast->nama_diecast }}" class="current-photo-img" width="100" height="75">
                            <div class="current-photo-text">
                                <strong>Foto saat ini</strong>
                                <small>{{ $diecast->gambar ?: 'Belum ada foto yang diunggah' }}</small>
                            </div>
                        </div>

                        <label for="gambarInput" class="upload-area">
                            <input type="file"
                                   id="gambarInput"
                                   name="gambar"
                                   accept="image/jpeg,image/png,image/webp"
                                   class="upload-input"
                                   aria-labelledby="gambar-label"
                                   onchange="previewImage(this)">

                            <img id="previewImg" src="" alt="Pratinjau foto baru" class="upload-preview">

                            <span class="upload-placeholder" id="uploadPlaceholder">
                                <strong>Pilih foto pengganti</strong>
                                <small>Kosongkan jika tidak ingin mengganti foto</small>
                            </span>
                        </label>
                        @error('gambar')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('diecast.index') }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Perbarui diecast</button>
                </div>
            </form>
        </div>
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} DnT STORE. Jual beli Hot Wheels original.</p>
    </footer>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('previewImg');
            const placeholder = document.getElementById('uploadPlaceholder');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
