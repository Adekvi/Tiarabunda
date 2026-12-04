@props(['title' => 'Dashboard'])

@php
    $user = auth()->user();
    $initial = strtoupper(mb_substr($user->name ?? 'A', 0, 1));
    $avatarUrl = $user?->avatar_url;
    $roleLabel = match ($user->role ?? 'admin') {
        'superadmin' => 'Super Admin',
        'admin' => 'Admin Konten',
        default => ucfirst($user->role ?? 'User'),
    };
@endphp

<header class="top">
    <button type="button" class="ib burger" data-sidebar-open aria-label="Buka menu">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 6h16M4 12h16M4 18h16" />
        </svg>
    </button>

    <div class="ttl">
        <p class="crumb">Superadmin<span>/</span>{{ $title }}</p>
        <h1>{{ $title }}</h1>
    </div>

    <label class="find">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M11 4a7 7 0 100 14 7 7 0 000-14zM21 21l-5-5" />
        </svg>
        <input type="search" placeholder="Cari…" aria-label="Cari">
    </label>

    <button type="button" class="ib" data-theme-toggle aria-label="Ganti tema" title="Ganti tema">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 8a4 4 0 100 8 4 4 0 000-8zM12 2v2M12 20v2M2 12h2M20 12h2" />
        </svg>
    </button>

    {{-- Akun (paling kanan) --}}
    <div class="tb-account" data-account-menu>
        <button type="button" class="tb-account__btn" data-account-toggle aria-expanded="false" aria-haspopup="true">
            <span class="av tb-account__av">
                @if ($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="tb-av-img" loading="lazy">
                @else
                    {{ $initial }}
                @endif
            </span>
            <span class="account-meta tb-account__meta">
                <b>{{ $user->name ?? 'Admin' }}</b>
                <small>{{ $user->position ?: $roleLabel }}</small>
            </span>
            <svg class="tb-account__chev" width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                aria-hidden="true">
                <path d="M6 9l6 6 6-6" />
            </svg>
        </button>

        <div class="tb-account__panel" data-account-panel aria-hidden="true">
            <div class="tb-account__head">
                <span class="av tb-account__head-av">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="tb-av-img" loading="lazy">
                    @else
                        {{ $initial }}
                    @endif
                </span>
                <div class="tb-account__head-info">
                    <b title="{{ $user->name ?? 'Admin' }}">{{ $user->name ?? 'Admin' }}</b>
                    <small title="{{ $user->email ?? '' }}">{{ $user->email ?? '' }}</small>
                    <span class="tb-account__role">{{ $roleLabel }}</span>
                </div>
            </div>

            <div class="tb-account__list">
                <a href="{{ route('superadmin.account.index') }}" class="tb-account__item">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    <span>Profil &amp; Akun</span>
                </a>

                <a href="{{ route('superadmin.settings.index') }}" class="tb-account__item">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3" />
                        <path
                            d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                    </svg>
                    <span>Pengaturan</span>
                </a>
            </div>

            <div class="tb-account__foot">
                <button type="button" class="tb-account__item is-danger" data-logout-open>
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" y1="12" x2="9" y2="12" />
                    </svg>
                    <span>Keluar</span>
                </button>
            </div>
        </div>
    </div>
</header>
