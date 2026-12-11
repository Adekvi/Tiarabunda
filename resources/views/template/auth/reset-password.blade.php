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
    <title>Buat Password Baru — {{ config('app.name', 'Universitas Tiara Bunda') }}</title>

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
                <span class="eyebrow">KEAMANAN AKUN</span>
                <h1>Perbarui kata sandi
                    <br>dengan kombinasi kuat.
                </h1>
                <p>Gunakan minimal 8 karakter yang mengombinasikan huruf dan angka untuk melindungi portal kampus.</p>
                <div class="auth-decoration">🛡️</div>
            </div>
            <small class="auth-copyright">© {{ date('Y') }} Universitas Tiara Bunda</small>
        </section>

        <section class="auth-form-panel">
            @if (!$tokenValid)
                <div class="auth-form">
                    <div class="auth-mobile-brand">UNIVERSITAS TIARA BUNDA</div>
                    <span class="eyebrow">TAUTAN KEDALUWARSA</span>
                    <h2>Tautan tidak valid</h2>
                    <div class="notice notice-warning">
                        Tautan pengaturan ulang kata sandi ini sudah kedaluwarsa atau telah digunakan sebelumnya.
                    </div>
                    <a class="btn btn-primary btn-block" href="{{ route('password.request') }}">
                        Minta Tautan Baru →
                    </a>
                </div>
            @else
                <form class="auth-form" method="POST" action="{{ route('password.update') }}" autocomplete="off">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="auth-mobile-brand">UNIVERSITAS TIARA BUNDA</div>
                    <span class="eyebrow">ATUR ULANG SANDI</span>
                    <h2>Buat kata sandi baru</h2>
                    <p class="muted">Masukkan kata sandi baru untuk akun <strong>{{ $email }}</strong>.</p>

                    @if ($errors->any())
                        <div class="notice notice-warning">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <label class="field">
                        <span>Email</span>
                        <input type="email" name="email" value="{{ old('email', $email) }}" readonly required
                            maxlength="255">
                    </label>

                    <label class="field">
                        <span>Kata Sandi Baru</span>
                        <input type="password" name="password" autocomplete="new-password" required autofocus
                            minlength="8" maxlength="72" placeholder="Minimal 8 karakter (huruf & angka)">
                    </label>

                    <label class="field">
                        <span>Konfirmasi Kata Sandi Baru</span>
                        <input type="password" name="password_confirmation" autocomplete="new-password" required
                            minlength="8" maxlength="72" placeholder="Ulangi kata sandi baru">
                    </label>

                    <button class="btn btn-primary btn-block" type="submit">Simpan Kata Sandi Baru →</button>
                </form>
            @endif
        </section>
    </main>
</body>

</html>
