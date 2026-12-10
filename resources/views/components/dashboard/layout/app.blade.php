@php
    $pageTitle = $pageTitle ?? $title;
    $user = auth()->user();
    $serverMode = in_array($user?->theme_mode, ['light', 'dark', 'system'], true) ? $user->theme_mode : null;
    $cookieTheme = request()->cookie('tb_theme');
    $initialTheme = match (true) {
        in_array($cookieTheme, ['dark', 'light'], true) => $cookieTheme,
        in_array($serverMode, ['dark', 'light'], true) => $serverMode,
        default => 'light',
    };
@endphp

<!DOCTYPE html>
<html lang="id" data-theme="{{ $initialTheme }}"
    @if ($serverMode) data-server-theme-mode="{{ $serverMode }}" @endif>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ $initialTheme === 'dark' ? '#0e1420' : '#1f5fbf' }}" id="metaThemeColor">
    <title>{{ $title }} — {{ config('app.name') }}</title>

    <meta name="theme-endpoint" content="{{ route('panel.theme.update') }}">
    <script src="{{ asset('admin/js/theme-boot.js') }}?v={{ filemtime(public_path('admin/js/theme-boot.js')) }}"></script>

    <x-dashboard.include.css />
    @stack('css')
</head>

<body>
    <div class="app" id="dashboardApp" data-brand="{{ config('app.name') }}"
        data-logo="{{ asset('landing/assets/img/logo.webp') }}">

        <x-dashboard.include.sidebar :user="$user" />

        <div class="dim" data-sidebar-close hidden></div>

        <div class="main">
            <x-dashboard.include.topbar :title="$pageTitle" />

            <main class="page">
                {{ $slot }}
            </main>
        </div>
    </div>

    {{-- Modal logout --}}
    <div class="modal-backdrop logout-backdrop" data-logout-modal aria-hidden="true">
        <div class="card logout-dialog" role="dialog" aria-modal="true" aria-labelledby="logoutTitle">
            <div class="logout-head">
                <div class="logout-head__lead">
                    <span class="logout-head__icon" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                    </span>
                    <h2 id="logoutTitle" class="logout-title">Keluar dari panel?</h2>
                </div>

                <button type="button" class="logout-close-btn" data-logout-cancel aria-label="Tutup dialog"
                    title="Tutup">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="18" y1="6" x2="6" y2="18" />
                        <line x1="6" y1="6" x2="18" y2="18" />
                    </svg>
                </button>
            </div>

            <p class="logout-desc">
                Sesi Anda akan diakhiri. Anda perlu masuk lagi untuk mengelola konten.
            </p>
            <div class="logout-actions">
                <button type="button" class="btn logout-cancel-btn" data-logout-cancel>
                    Batal
                </button>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn logout-confirm-btn">
                        Ya, keluar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <x-dashboard.include.js />

    <script src="{{ asset('js/csp-safe.js') }}" defer></script>

    @stack('js')

</body>

</html>
