@php
    $menus = $menus ?? collect();
    $trashedCount = (int) ($trashedCount ?? 0);

    // Sinkron dengan MenuController::index() yang mengirim $roleLabels
    $availableRoles = $roleLabels ?? ($availableRoles ?? \App\Auth\UserRole::options(panelOnly: true));

    $nonSepMenus = $menus->filter(
        static fn($m) => !(bool) ($m->is_pemisah ?? false) && !str_starts_with((string) $m->tandha, 'sep-'),
    );

    $totalMenus = $nonSepMenus->count();
    $totalSubmenus = $nonSepMenus->sum(static fn($m) => $m->submenus->count());
    $landingMenusCount = $nonSepMenus->where('urip', true)->where('tampil_ngarep', true)->count();
    $adminMenusCount = $nonSepMenus->where('urip', true)->where('tampil_admin', true)->count();
@endphp

<x-dashboard.layout.app title="Manajemen Menu dan Hak Akses" page-title="Manajemen Menu">
    <div class="mn-wrap" data-mode="idle">
        <div class="mn-toast" id="mnToast" role="status" hidden>
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12" />
            </svg>
            <span id="mnToastText">Perubahan disimpan.</span>
        </div>

        {{-- Header & Ringkasan Global --}}
        <div class="card mn-top-bar">
            <div class="mn-top-bar__head">
                <div class="mn-header__lead">
                    <div class="mn-header__icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" y1="6" x2="21" y2="6" />
                            <line x1="3" y1="12" x2="15" y2="12" />
                            <line x1="3" y1="18" x2="18" y2="18" />
                        </svg>
                    </div>
                    <div>
                        <span class="mn-eyebrow">NAVIGASI &amp; HAK AKSES</span>
                        <h2>Manajemen Menu &amp; Submenu</h2>
                    </div>
                </div>

                <div class="mn-header__actions">
                    <a href="{{ route('superadmin.menu.trashed') }}" class="btn gh sm">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="3 6 5 6 21 6" />
                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                        </svg>
                        <span>Sampah</span>
                        @if ($trashedCount > 0)
                            <span class="mn-pill-count">{{ $trashedCount }}</span>
                        @endif
                    </a>

                    <a href="{{ route('superadmin.menu.create') }}" class="btn sm">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19" />
                            <line x1="5" y1="12" x2="19" y2="12" />
                        </svg>
                        <span>Tambah Menu</span>
                    </a>
                </div>
            </div>

            <div class="mn-metrics-strip">
                <div class="mn-metric">
                    <span class="mn-eyebrow">TOTAL MASTER MENU</span>
                    <div class="mn-metric__row">
                        <strong id="mnKpiTotalMenus">{{ $totalMenus }}</strong>
                        <small id="mnKpiTotalSubs">{{ $totalSubmenus }} submenu</small>
                    </div>
                </div>

                <div class="mn-metric">
                    <span class="mn-eyebrow">LANDING PAGE</span>
                    <div class="mn-metric__row">
                        <strong class="is-pri" id="mnKpiLandingVal">{{ $landingMenusCount }}</strong>
                        <small>menu aktif publik</small>
                    </div>
                </div>

                <div class="mn-metric">
                    <span class="mn-eyebrow">PANEL ADMIN</span>
                    <div class="mn-metric__row">
                        <strong class="is-ok" id="mnKpiAdminVal">{{ $adminMenusCount }}</strong>
                        <small>menu aktif sidebar</small>
                    </div>
                </div>

                <div class="mn-metric">
                    <span class="mn-eyebrow">ROLE PANEL</span>
                    <div class="mn-metric__row">
                        <strong class="is-acc">{{ count($availableRoles) }}</strong>
                        <small title="{{ implode(', ', array_values($availableRoles)) }}">
                            {{ implode(', ', array_values($availableRoles)) }}
                        </small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bar Pilih Role / Target Tampilan --}}
        <div class="card mn-selector-bar">
            <div class="mn-selector-bar__left">
                <label for="mnViewSelect" class="mn-selector-label">
                    <span class="mn-eyebrow">TAMPILKAN MENU UNTUK</span>
                    <small>Pilih role untuk melihat daftar menu aktif dan tidak aktif</small>
                </label>

                <select id="mnViewSelect" class="mn-select">
                    <option value="">— Pilih role atau tampilan —</option>
                    <optgroup label="Hak Akses Role Panel Admin">
                        @foreach ($availableRoles as $roleKey => $roleLabel)
                            <option value="role:{{ $roleKey }}" data-role-option="{{ $roleKey }}"
                                data-label="{{ $roleLabel }}"
                                data-is-super="{{ $roleKey === 'superadmin' ? '1' : '0' }}">
                                {{ $roleLabel }}
                            </option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Navigasi & Pengelolaan">
                        <option value="landing" data-label="Landing Page (Publik)">Landing Page (Publik)</option>
                        <option value="master" data-label="Semua Master Menu">Semua Master Menu (Kelola)</option>
                    </optgroup>
                </select>
            </div>

            <div class="mn-selector-bar__right">
                <button type="button" class="btn gh sm" id="mnBackToPickerBtn" hidden>
                    ← Ganti Role / Ringkasan
                </button>
            </div>
        </div>

        {{-- Layar Awal: Pilih Kartu Role (tampil sebelum ada pilihan) --}}
        <section class="card mn-picker-stage" id="mnSelectPrompt">
            <div class="mn-picker-stage__head">
                <span class="mn-eyebrow">LANGKAH 1</span>
                <h3>Pilih role atau tampilan yang ingin diperiksa</h3>
                <p>Klik salah satu kartu di bawah atau gunakan dropdown di atas untuk menampilkan menu mana saja yang
                    aktif dan tidak aktif.</p>
            </div>

            <div class="mn-picker-section">
                <span class="mn-picker-section__title">Hak Akses per Role Panel Admin</span>
                <div class="mn-picker-grid">
                    @foreach ($availableRoles as $roleKey => $roleLabel)
                        @php $isSuperOption = $roleKey === 'superadmin'; @endphp
                        <button type="button" class="mn-role-card {{ $isSuperOption ? 'is-super' : '' }}"
                            data-mn-pick="role:{{ $roleKey }}" data-role-card="{{ $roleKey }}">
                            <div class="mn-role-card__top">
                                <strong>{{ $roleLabel }}</strong>
                                <span class="mn-role-badge {{ $isSuperOption ? 'is-super' : '' }}">
                                    {{ $isSuperOption ? 'Akses Penuh' : 'Terbatas' }}
                                </span>
                            </div>
                            <div class="mn-role-card__stats" data-role-stat="{{ $roleKey }}">
                                Menghitung menu…
                            </div>
                            <div class="mn-role-card__bar" aria-hidden="true">
                                <span data-role-bar="{{ $roleKey }}"></span>
                            </div>
                            <span class="mn-role-card__cta">Lihat daftar menu →</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mn-picker-section">
                <span class="mn-picker-section__title">Navigasi Publik &amp; Pengelolaan Master</span>
                <div class="mn-picker-grid mn-picker-grid--modes">
                    <button type="button" class="mn-role-card is-mode" data-mn-pick="landing">
                        <div class="mn-role-card__top">
                            <strong>Landing Page (Publik)</strong>
                            <span class="mn-role-badge is-pri">Publik</span>
                        </div>
                        <div class="mn-role-card__stats" data-mode-stat="landing">
                            Menghitung menu…
                        </div>
                        <span class="mn-role-card__cta">Atur tampil landing →</span>
                    </button>

                    <button type="button" class="mn-role-card is-mode" data-mn-pick="master">
                        <div class="mn-role-card__top">
                            <strong>Semua Master Menu</strong>
                            <span class="mn-role-badge">Master</span>
                        </div>
                        <div class="mn-role-card__stats" data-mode-stat="master">
                            {{ $totalMenus }} menu · {{ $totalSubmenus }} submenu terdaftar
                        </div>
                        <span class="mn-role-card__cta">Kelola sakelar &amp; urutan →</span>
                    </button>
                </div>
            </div>
        </section>

        {{-- Workspace Daftar Menu (baru tampil setelah role/tampilan dipilih) --}}
        <div class="mn-layout" id="mnWorkspace" hidden>
            <div class="mn-main">
                <div class="card mn-card">
                    {{-- Banner Konteks Aktif --}}
                    <div class="mn-context-banner" id="mnContextBanner">
                        <div class="mn-context-banner__info">
                            <span class="mn-eyebrow" id="mnContextEyebrow">HAK AKSES ROLE</span>
                            <h3 id="mnContextTitle">—</h3>
                            <p id="mnContextDesc"></p>
                        </div>
                        <div class="mn-context-banner__stats" id="mnContextStats"></div>
                    </div>

                    <div class="mn-toolbar">
                        <div class="mn-search">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="11" cy="11" r="8" />
                                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                            </svg>
                            <input type="search" id="mnSearchInput"
                                placeholder="Cari menu, submenu, tandha, atau rute…" autocomplete="off">
                        </div>

                        <div class="mn-filter-tabs" id="mnFilterTabs" role="group"
                            aria-label="Filter status menu"></div>

                        <div class="mn-expand-actions">
                            <button type="button" class="btn gh sm" id="mnExpandAllBtn" title="Buka semua submenu">
                                Buka Submenu
                            </button>
                            <button type="button" class="btn gh sm" id="mnCollapseAllBtn"
                                title="Tutup semua submenu">
                                Tutup
                            </button>
                        </div>
                    </div>

                    @if ($menus->isEmpty())
                        <div class="mn-empty">
                            <h3>Belum ada menu yang dibuat</h3>
                            <p>Tambahkan menu utama pertama untuk mulai mengatur navigasi portal dan panel admin.</p>
                            <a href="{{ route('superadmin.menu.create') }}" class="btn sm">Tambah Menu Utama</a>
                        </div>
                    @else
                        <div class="mn-tree-scroll">
                            <div class="mn-tree" id="mnTreeList">
                                @foreach ($menus as $menu)
                                    @php
                                        $isSep =
                                            (bool) ($menu->is_pemisah ?? false) ||
                                            str_starts_with((string) $menu->tandha, 'sep-');
                                        $menuRoles = $menu->relationLoaded('roleAccesses')
                                            ? $menu->roleAccesses
                                                ->pluck('role')
                                                ->map(static fn($r) => strtolower(trim((string) $r)))
                                                ->filter()
                                                ->unique()
                                                ->values()
                                                ->all()
                                            : [];
                                        $submenus = $menu->submenus ?? collect();
                                        $parentSearch = strtolower(
                                            trim($menu->judhul . ' ' . $menu->tandha . ' ' . ($menu->rute ?? '')),
                                        );
                                        $searchBlob = strtolower(
                                            trim(
                                                $parentSearch .
                                                    ' ' .
                                                    $submenus
                                                        ->map(
                                                            fn($s) => $s->judhul .
                                                                ' ' .
                                                                $s->tandha .
                                                                ' ' .
                                                                ($s->rute ?? ''),
                                                        )
                                                        ->implode(' '),
                                            ),
                                        );
                                    @endphp

                                    <article
                                        class="mn-node {{ $menu->urip ? '' : 'is-disabled' }} {{ $isSep ? 'is-sep' : '' }}"
                                        data-mn-node data-menu-id="{{ $menu->id }}"
                                        data-sep="{{ $isSep ? '1' : '0' }}"
                                        data-tandha="{{ strtolower((string) $menu->tandha) }}"
                                        data-title="{{ $menu->judhul }}"
                                        data-has-route="{{ filled($menu->rute) ? '1' : '0' }}"
                                        data-roles="{{ implode(',', $menuRoles) }}"
                                        data-parent-search="{{ $parentSearch }}" data-search="{{ $searchBlob }}"
                                        data-urip="{{ $menu->urip ? '1' : '0' }}"
                                        data-ngarep="{{ $menu->tampil_ngarep ? '1' : '0' }}"
                                        data-admin="{{ $menu->tampil_admin ? '1' : '0' }}">

                                        <div class="mn-node__head">
                                            @if (!$isSep)
                                                <button type="button" class="mn-node__toggle" data-mn-accordion
                                                    aria-expanded="false"
                                                    title="Buka / tutup {{ $submenus->count() }} submenu">
                                                    <svg width="14" height="14" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2.4"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <polyline points="6 9 12 15 18 9" />
                                                    </svg>
                                                </button>
                                            @endif

                                            <span class="mn-order-badge"
                                                title="Urutan tampil">#{{ $menu->urutan }}</span>

                                            <div class="mn-node__info">
                                                <div class="mn-node__title-row">
                                                    <strong>{{ $menu->judhul }}</strong>
                                                    @if ($isSep)
                                                        <span class="mn-sep-tag">Pemisah</span>
                                                    @else
                                                        <span class="mn-sub-pill"
                                                            data-mn-sub-count>{{ $submenus->count() }} sub</span>
                                                    @endif
                                                    <code class="mn-slug">{{ $menu->tandha }}</code>
                                                    @if ($menu->rute)
                                                        <span class="mn-route">{{ $menu->rute }}</span>
                                                    @endif
                                                    @if (!$isSep)
                                                        <span class="mn-role-chip mn-master-only">
                                                            @if (count($menuRoles) > 0)
                                                                {{ implode(', ', array_map(fn($r) => $availableRoles[$r] ?? ucfirst($r), $menuRoles)) }}
                                                            @else
                                                                Belum ada role
                                                            @endif
                                                        </span>
                                                    @endif
                                                </div>
                                                <small class="mn-status-reason" data-mn-reason hidden></small>
                                            </div>

                                            {{-- Badge Status untuk Mode Role & Landing --}}
                                            <div class="mn-status-col">
                                                <span class="mn-status-pill" data-mn-status-pill>—</span>
                                            </div>

                                            {{-- Sakelar Global (hanya mode Master & Landing) --}}
                                            <div class="mn-switches mn-global-switches">
                                                <label class="mn-switch-pill"
                                                    title="Aktifkan / Nonaktifkan Menu Global">
                                                    <input type="checkbox" data-mn-toggle
                                                        data-url="{{ route('superadmin.menu.toggle', $menu) }}"
                                                        data-field="urip" @checked($menu->urip)>
                                                    <span>Aktif</span>
                                                </label>

                                                @if (!$isSep)
                                                    <label class="mn-switch-pill is-ngarep mn-switch-ngarep"
                                                        title="Tampilkan di Portal Landing Page">
                                                        <input type="checkbox" data-mn-toggle
                                                            data-url="{{ route('superadmin.menu.toggle', $menu) }}"
                                                            data-field="tampil_ngarep" @checked($menu->tampil_ngarep)>
                                                        <span>Landing</span>
                                                    </label>
                                                @endif

                                                <label class="mn-switch-pill is-admin mn-switch-admin"
                                                    title="Tampilkan di Sidebar Panel Admin">
                                                    <input type="checkbox" data-mn-toggle
                                                        data-url="{{ route('superadmin.menu.toggle', $menu) }}"
                                                        data-field="tampil_admin" @checked($menu->tampil_admin)>
                                                    <span>Admin</span>
                                                </label>
                                            </div>

                                            <div class="row-actions">
                                                @if (!$isSep)
                                                    <a href="{{ route('superadmin.menu.edit', $menu) }}"
                                                        class="mn-edit-link mn-role-only"
                                                        title="Atur izin role untuk {{ $menu->judhul }}">
                                                        Atur Izin
                                                    </a>

                                                    <a href="{{ route('superadmin.menu.submenu.create', $menu) }}"
                                                        class="ia ia-ok mn-master-action"
                                                        title="Tambah Submenu ke {{ $menu->judhul }}">
                                                        <svg width="14" height="14" viewBox="0 0 24 24"
                                                            fill="none" stroke="currentColor" stroke-width="2.2"
                                                            aria-hidden="true">
                                                            <line x1="12" y1="5" x2="12"
                                                                y2="19" />
                                                            <line x1="5" y1="12" x2="19"
                                                                y2="12" />
                                                        </svg>
                                                    </a>
                                                @endif

                                                <a href="{{ route('superadmin.menu.edit', $menu) }}"
                                                    class="ia mn-master-action" title="Edit Menu & Hak Akses Role">
                                                    <svg width="14" height="14" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2"
                                                        aria-hidden="true">
                                                        <path
                                                            d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                        <path
                                                            d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                    </svg>
                                                </a>

                                                <form method="POST" class="mn-master-action"
                                                    action="{{ route('superadmin.menu.destroy', $menu) }}"
                                                    data-confirm="Pindahkan menu '{{ $menu->judhul }}' beserta seluruh submenunya ke sampah?">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ia ia-danger" title="Hapus Menu">
                                                        <svg width="14" height="14" viewBox="0 0 24 24"
                                                            fill="none" stroke="currentColor" stroke-width="2"
                                                            aria-hidden="true">
                                                            <polyline points="3 6 5 6 21 6" />
                                                            <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        @if (!$isSep)
                                            <div class="mn-node__body" data-mn-body hidden>
                                                @if ($submenus->isEmpty())
                                                    <div class="mn-sub-empty">
                                                        <span>Belum ada submenu di bawah
                                                            <strong>{{ $menu->judhul }}</strong>.</span>
                                                        <a class="mn-master-action"
                                                            href="{{ route('superadmin.menu.submenu.create', $menu) }}">+
                                                            Tambah Submenu</a>
                                                    </div>
                                                @else
                                                    <div class="mn-sub-list">
                                                        @foreach ($submenus as $sub)
                                                            @php
                                                                $subRoles = $sub->relationLoaded('roleAccesses')
                                                                    ? $sub->roleAccesses
                                                                        ->pluck('role')
                                                                        ->map(
                                                                            static fn($r) => strtolower(
                                                                                trim((string) $r),
                                                                            ),
                                                                        )
                                                                        ->filter()
                                                                        ->unique()
                                                                        ->values()
                                                                        ->all()
                                                                    : [];
                                                            @endphp
                                                            <div class="mn-sub-item {{ $sub->urip ? '' : 'is-disabled' }}"
                                                                data-mn-sub data-title="{{ $sub->judhul }}"
                                                                data-roles="{{ implode(',', $subRoles) }}"
                                                                data-search="{{ strtolower(trim($sub->judhul . ' ' . $sub->tandha . ' ' . ($sub->rute ?? ''))) }}"
                                                                data-urip="{{ $sub->urip ? '1' : '0' }}"
                                                                data-ngarep="{{ $sub->tampil_ngarep ? '1' : '0' }}"
                                                                data-admin="{{ $sub->tampil_admin ? '1' : '0' }}">

                                                                <span class="mn-sub-branch" aria-hidden="true"></span>
                                                                <span
                                                                    class="mn-order-badge is-sm">#{{ $sub->urutan }}</span>

                                                                <div class="mn-sub-item__info">
                                                                    <div class="mn-node__title-row">
                                                                        <strong>{{ $sub->judhul }}</strong>
                                                                        <code
                                                                            class="mn-slug">{{ $sub->tandha }}</code>
                                                                        @if ($sub->rute)
                                                                            <span
                                                                                class="mn-route">{{ $sub->rute }}</span>
                                                                        @endif
                                                                        <span class="mn-role-chip mn-master-only">
                                                                            @if (count($subRoles) > 0)
                                                                                {{ implode(', ', array_map(fn($r) => $availableRoles[$r] ?? ucfirst($r), $subRoles)) }}
                                                                            @else
                                                                                Belum ada role
                                                                            @endif
                                                                        </span>
                                                                    </div>
                                                                    <small class="mn-status-reason" data-mn-reason
                                                                        hidden></small>
                                                                </div>

                                                                <div class="mn-status-col">
                                                                    <span class="mn-status-pill"
                                                                        data-mn-status-pill>—</span>
                                                                </div>

                                                                <div class="mn-switches mn-global-switches">
                                                                    <label class="mn-switch-pill"
                                                                        title="Aktifkan Submenu Global">
                                                                        <input type="checkbox" data-mn-toggle
                                                                            data-url="{{ route('superadmin.menu.submenu.toggle', [$menu, $sub]) }}"
                                                                            data-field="urip"
                                                                            @checked($sub->urip)>
                                                                        <span>Aktif</span>
                                                                    </label>

                                                                    <label
                                                                        class="mn-switch-pill is-ngarep mn-switch-ngarep"
                                                                        title="Tampilkan di Landing Page">
                                                                        <input type="checkbox" data-mn-toggle
                                                                            data-url="{{ route('superadmin.menu.submenu.toggle', [$menu, $sub]) }}"
                                                                            data-field="tampil_ngarep"
                                                                            @checked($sub->tampil_ngarep)>
                                                                        <span>Landing</span>
                                                                    </label>

                                                                    <label
                                                                        class="mn-switch-pill is-admin mn-switch-admin"
                                                                        title="Tampilkan di Panel Admin">
                                                                        <input type="checkbox" data-mn-toggle
                                                                            data-url="{{ route('superadmin.menu.submenu.toggle', [$menu, $sub]) }}"
                                                                            data-field="tampil_admin"
                                                                            @checked($sub->tampil_admin)>
                                                                        <span>Admin</span>
                                                                    </label>
                                                                </div>

                                                                <div class="row-actions">
                                                                    <a href="{{ route('superadmin.menu.submenu.edit', [$menu, $sub]) }}"
                                                                        class="mn-edit-link mn-role-only"
                                                                        title="Atur izin role untuk {{ $sub->judhul }}">
                                                                        Atur Izin
                                                                    </a>

                                                                    <a href="{{ route('superadmin.menu.submenu.edit', [$menu, $sub]) }}"
                                                                        class="ia mn-master-action"
                                                                        title="Edit Submenu">
                                                                        <svg width="13" height="13"
                                                                            viewBox="0 0 24 24" fill="none"
                                                                            stroke="currentColor" stroke-width="2"
                                                                            aria-hidden="true">
                                                                            <path
                                                                                d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                                            <path
                                                                                d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                                        </svg>
                                                                    </a>

                                                                    <form method="POST" class="mn-master-action"
                                                                        action="{{ route('superadmin.menu.submenu.destroy', [$menu, $sub]) }}"
                                                                        data-confirm="Hapus submenu '{{ $sub->judhul }}'?">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit" class="ia ia-danger"
                                                                            title="Hapus Submenu">
                                                                            <svg width="13" height="13"
                                                                                viewBox="0 0 24 24" fill="none"
                                                                                stroke="currentColor" stroke-width="2"
                                                                                aria-hidden="true">
                                                                                <polyline points="3 6 5 6 21 6" />
                                                                                <path
                                                                                    d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                                            </svg>
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    </article>
                                @endforeach
                            </div>

                            <div class="mn-empty" id="mnNoMatch" hidden>
                                <h3>Menu tidak ditemukan</h3>
                                <p>Tidak ada menu atau submenu yang sesuai dengan kata kunci maupun filter aktif.</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <aside class="mn-aside">
                <section class="card mn-panel">
                    <div class="mn-panel__head">
                        <div>
                            <span class="mn-eyebrow" id="mnPreviewEyebrow">PRATINJAU REAL-TIME</span>
                            <h3 id="mnPreviewTitle">Simulasi Navigasi</h3>
                        </div>

                        <div class="mn-preview-tabs" role="group" aria-label="Pilih target pratinjau">
                            <button type="button" class="mn-preview-btn is-active" data-mn-preview="ngarep">
                                Landing
                            </button>
                            <button type="button" class="mn-preview-btn" data-mn-preview="admin">
                                Admin
                            </button>
                        </div>
                    </div>

                    <div class="mn-preview-box" id="mnPreviewBox"></div>
                </section>

                <section class="card mn-panel mn-legend-card">
                    <ul class="mn-legend mn-role-only">
                        <li>
                            <span class="mn-dot is-ok"></span>
                            <div><strong>Tampil</strong> — Aktif dan diizinkan untuk role ini.</div>
                        </li>
                        <li>
                            <span class="mn-dot is-warn"></span>
                            <div><strong>Tertahan</strong> — Terhalang menu induk atau tanpa submenu aktif.</div>
                        </li>
                        <li>
                            <span class="mn-dot is-err"></span>
                            <div><strong>Tidak Diizinkan</strong> — Role belum diberi akses.</div>
                        </li>
                        <li>
                            <span class="mn-dot is-muted"></span>
                            <div><strong>Nonaktif Global</strong> — Dimatikan di Master Menu.</div>
                        </li>
                    </ul>

                    <ul class="mn-legend mn-non-role-only">
                        <li>
                            <span class="mn-dot is-neutral"></span>
                            <div><strong>Aktif</strong> — Sakelar induk visibilitas menu.</div>
                        </li>
                        <li>
                            <span class="mn-dot is-pri"></span>
                            <div><strong>Landing</strong> — Tampil pada navbar portal publik.</div>
                        </li>
                        <li>
                            <span class="mn-dot is-ok"></span>
                            <div><strong>Admin</strong> — Tampil di sidebar dashboard sesuai role.</div>
                        </li>
                    </ul>
                </section>
            </aside>
        </div>

        @push('css')
            <link rel="stylesheet" href="{{ asset('panel/css/menu/index.css') }}">
        @endpush

        @push('js')
            <script src="{{ asset('panel/js/menu/index.js') }}" defer></script>
        @endpush
    </div>
</x-dashboard.layout.app>
