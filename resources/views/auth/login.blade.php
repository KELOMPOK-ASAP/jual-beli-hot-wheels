<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - DnT STORE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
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
            align-items: center;
            padding: 3rem 1.5rem;
            line-height: 1.6;
        }

        a[href],
        button,
        label,
        input {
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

        .login-wrapper {
            width: 100%;
            max-width: 420px;
        }

        .brand-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-title {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .brand-title span {
            color: var(--accent);
        }

        .brand-subtitle {
            color: var(--ink-soft);
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        .login-card {
            background: var(--surface);
            border: 1px solid var(--line);
            border-top: 3px solid var(--accent);
            border-radius: 10px;
            padding: 2rem;
        }

        .login-card h1 {
            font-size: 1.25rem;
            font-weight: 800;
            margin-bottom: 0.35rem;
        }

        .login-card p.intro {
            font-size: 0.875rem;
            color: var(--ink-soft);
            margin-bottom: 1.5rem;
        }

        .alert-error {
            background: var(--danger-bg);
            border: 1px solid var(--danger-line);
            color: var(--danger);
            padding: 0.75rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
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
            color: var(--ink);
        }

        .form-control {
            width: 100%;
            padding: 0.7rem 0.9rem;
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

        .form-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            min-height: 44px;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
            color: var(--ink-soft);
        }

        .btn-submit {
            width: 100%;
            min-height: 44px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 700;
            color: #ffffff;
            background: var(--accent);
        }

        .btn-submit:hover {
            background: var(--accent-dark);
        }

        .demo-box {
            margin-top: 1.75rem;
            border-top: 1px solid var(--line);
            padding-top: 1.25rem;
        }

        .demo-box-title {
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--ink-soft);
            margin-bottom: 0.6rem;
        }

        .demo-user-item {
            width: 100%;
            min-height: 44px;
            text-align: left;
            font: inherit;
            background: var(--surface);
            border: 1px solid var(--control-line);
            border-radius: 8px;
            padding: 0.55rem 0.75rem;
            margin-bottom: 0.45rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            color: var(--ink);
        }

        .demo-user-item:hover {
            border-color: var(--accent);
            background: #fdf5f5;
        }

        .demo-user-info strong {
            display: block;
            font-size: 0.8rem;
        }

        .demo-user-info span {
            font-size: 0.75rem;
            color: var(--ink-soft);
            font-family: 'JetBrains Mono', monospace;
        }

        .demo-user-badge {
            flex-shrink: 0;
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.15rem 0.45rem;
            border-radius: 4px;
            border: 1px solid var(--line);
            color: var(--ink-soft);
        }

        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }

        .back-link a {
            color: var(--ink-soft);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .back-link a:hover {
            color: var(--ink);
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="brand-header">
            <p class="brand-title">DnT <span>STORE</span></p>
            <p class="brand-subtitle">Jual beli Hot Wheels original</p>
        </div>

        <div class="login-card">
            <h1>Masuk ke akun</h1>
            <p class="intro">Masuk untuk mengakses fitur sesuai hak akses akun.</p>

            @if (session('error'))
                <div class="alert-error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="emailInput" class="form-label">Alamat email</label>
                    <input type="email"
                           id="emailInput"
                           name="email"
                           class="form-control"
                           placeholder="nama@email.com"
                           autocomplete="email"
                           value="{{ old('email') }}"
                           required
                           autofocus>
                </div>

                <div class="form-group">
                    <label for="passwordInput" class="form-label">Password</label>
                    <input type="password"
                           id="passwordInput"
                           name="password"
                           class="form-control"
                           placeholder="Password akun"
                           autocomplete="current-password"
                           required>
                </div>

                <div class="form-check">
                    <input type="checkbox" id="remember" name="remember" value="1">
                    <label for="remember">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit" class="btn-submit">
                    Masuk
                </button>
            </form>

            @if (app()->environment('local'))
                <!-- Akun demo hanya untuk pengujian lokal -->
                <div class="demo-box">
                    <p class="demo-box-title" id="demo-title">Akun demo, klik untuk mengisi form</p>
                    <div role="group" aria-labelledby="demo-title">
                        <button type="button" class="demo-user-item" onclick="fillCredentials('admin@diecasthub.test', 'password123')">
                            <span class="demo-user-info">
                                <strong>Admin toko</strong>
                                <span>admin@diecasthub.test / password123</span>
                            </span>
                            <span class="demo-user-badge">Admin</span>
                        </button>

                        <button type="button" class="demo-user-item" onclick="fillCredentials('user@diecasthub.test', 'password123')">
                            <span class="demo-user-info">
                                <strong>Pengguna biasa</strong>
                                <span>user@diecasthub.test / password123</span>
                            </span>
                            <span class="demo-user-badge">User</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>

        <div class="back-link">
            <a href="{{ route('diecast.index') }}">Kembali ke katalog Hot Wheels</a>
        </div>
    </div>

    <script>
        function fillCredentials(email, password) {
            document.getElementById('emailInput').value = email;
            document.getElementById('passwordInput').value = password;
            document.getElementById('passwordInput').focus();
        }
    </script>
</body>
</html>
