@php
    $savedTheme = request()->cookie('tb_theme', 'light');
    $initialTheme = in_array($savedTheme, ['dark', 'light'], true) ? $savedTheme : 'light';
@endphp

<!doctype html>
<html lang="id" data-theme="{{ $initialTheme }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa Password — {{ config('app.name', 'Universitas Tiara Bunda') }}</title>

    <script nonce="{{ request()->attributes->get('csp_nonce') }}"
        src="{{ asset('admin/js/theme-boot.js') }}?v={{ filemtime(public_path('admin/js/theme-boot.js')) }}"></script>

    <link rel="stylesheet" href="{{ asset('admin/css/admin.css') }}">
    <link rel="icon" href="{{ asset('landing/assets/img/logo.webp') }}">
</head>

<body class="auth-body">
    <main class="auth-layout">
        <section class="auth-brand-panel">
            <a class="brand brand-light" href="/">
                <span class="brand-copy">
                    <strong>UNIVERSITAS TIARA BUNDA</strong>
                    <small>Tiara Bunda University</small>
                </span>
            </a>
            <div class="auth-promo">
                <span class="eyebrow">PEMULIHAN AKUN</span>
                <h1>Amankan kembali
                    <br>akses portal Anda.
                </h1>
                <p>Masukkan email administrator terdaftar untuk menerima tautan pengaturan ulang kata sandi.</p>
                <div class="auth-decoration">🔐</div>
            </div>
            <small class="auth-copyright">© {{ date('Y') }} Universitas Tiara Bunda</small>
        </section>

        <section class="auth-form-panel">
            <form class="auth-form" method="POST" action="{{ route('password.email') }}" autocomplete="on">
                @csrf
                <div class="auth-mobile-brand">UNIVERSITAS TIARA BUNDA</div>
                <span class="eyebrow">LUPA KATA SANDI</span>
                <h2>Atur ulang kata sandi</h2>
                <p class="muted">Kami akan mengirimkan tautan pemulihan ke alamat email Anda.</p>

                @if (session('status'))
                    <div class="notice notice-success">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="notice notice-warning">
                        {{ $errors->first() }}
                    </div>
                @endif

                <label class="field">
                    <span>Email Administrator</span>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="email" required
                        autofocus maxlength="255" placeholder="nama@tiarabunda.ac.id">
                </label>

                <button class="btn btn-primary btn-block" type="submit">Kirim Tautan Pemulihan →</button>

                <div class="auth-inline" style="justify-content: center; margin-top: 14px;">
                    <a href="{{ route('login') }}">← Kembali ke halaman masuk</a>
                </div>
            </form>
        </section>
    </main>
</body>

</html>
