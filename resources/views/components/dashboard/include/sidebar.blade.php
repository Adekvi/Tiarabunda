@props(['user' => null, 'navItems' => collect()])

@php
    $user = $user ?? auth()->user();
    $initial = strtoupper(mb_substr($user->name ?? 'A', 0, 1));
    $roleEnum =
        $user?->role instanceof \App\Auth\UserRole
            ? $user->role
            : \App\Auth\UserRole::tryFrom((string) ($user->role ?? ''));

    $roleLabel = $roleEnum?->label() ?? ucfirst((string) ($user->role ?? 'User'));
    $brandSubtitle = match ($roleEnum) {
        \App\Auth\UserRole::SUPERADMIN => 'Panel Superadmin',
        \App\Auth\UserRole::ADMIN_UMUM,
        \App\Auth\UserRole::ADMIN_BERITA,
        \App\Auth\UserRole::ADMIN_LPM,
        \App\Auth\UserRole::ADMIN_LPPM
            => 'Panel ' . $roleEnum->label(),
        default => config('dashboard.brand_subtitle', 'Panel Admin'),
    };

    $dashboardRoute =
        $roleEnum?->dashboardRoute() ?? ($user?->isSuperAdmin() ? 'superadmin.dashboard' : 'admin.dashboard');
@endphp

<aside class="side" id="dashboardSidebar" aria-label="Navigasi Utama">
    <a href="{{ route($dashboardRoute) }}" class="brand">
        <img src="/landing/assets/img/logo.webp" alt="Logo {{ config('app.name') }}">
        <span>
            {{ config('app.name', 'Universitas Tiara Bunda') }}
            <small>{{ $brandSubtitle }}</small>
        </span>
    </a>

    <nav class="nav">
        @foreach ($navItems as $item)
            @if (($item->type ?? '') === 'sep')
                <div class="sep">
                    <span class="sep-label">{{ $item->judhul }}</span>
                    <span class="sep-line"></span>
                </div>
            @elseif (($item->type ?? '') === 'group')
                <x-dashboard.include.nav-group :item="$item" />
            @elseif (($item->type ?? '') === 'link')
                <x-dashboard.include.nav-item :item="$item" />
            @endif
        @endforeach
    </nav>

    <div class="me">
        <span class="av">{{ $initial }}</span>
        <span>
            <b>{{ $user->name ?? 'Admin' }}</b>
            <small>{{ $user->email ?? $roleLabel }}</small>
        </span>
        <button type="button" class="ib sm" data-logout-open title="Keluar" aria-label="Keluar">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                <polyline points="16 17 21 12 16 7" />
                <line x1="21" y1="12" x2="9" y2="12" />
            </svg>
        </button>
    </div>
</aside>
