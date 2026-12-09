<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk Admin | MBAUNIFORM</title>
    <x-brand-favicons />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..800;1,9..40,400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin-mba.css') }}?v={{ filemtime(public_path('assets/css/admin-mba.css')) }}">
</head>
<body class="adm-body">
<main class="adm-auth-shell">
    <div class="adm-auth-card">
        <a href="{{ route('home') }}" class="adm-auth-brand">
            <x-brand-mark class="adm-brand-mark" size="28" />
            <span>
                MBAUNIFORM
                <span class="adm-brand-sub">Admin Studio</span>
            </span>
        </a>

        <h1>Masuk ke Panel Admin</h1>
        <p class="adm-auth-sub">Kelola pesanan, verifikasi bukti transfer, katalog produk, dan pengaturan toko.</p>

        @if(session('success'))
            <div class="adm-alert adm-alert--success" role="status">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="adm-alert adm-alert--error" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="adm-form-stack">
            @csrf
            <div class="adm-field">
                <label for="email" class="adm-label">Email Admin</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@mbauniform.test"
                    required
                    autofocus
                    autocomplete="email"
                    class="adm-input"
                >
            </div>

            <div class="adm-field">
                <label for="password" class="adm-label">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="adm-input"
                >
            </div>

            <label class="adm-checkbox">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                <span>Ingat sesi login saya</span>
            </label>

            <button type="submit" class="adm-btn adm-btn--block">Masuk</button>
        </form>

        <div class="adm-auth-foot">
            <a href="{{ route('home') }}">&larr; Kembali ke Beranda MBAUNIFORM</a>
        </div>
    </div>
</main>
</body>
</html>
