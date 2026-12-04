@php
    $currentUserId = auth()->id();
    $totalUsers = $users->count();
    $superadminCount = $users->where('role', 'superadmin')->count();
    $adminCount = $users->where('role', 'admin')->count();
@endphp

<x-dashboard.layout.app title="Manajemen Pengguna" page-title="Pengguna & Riwayat Login">
    <div class="usr-wrap">
        {{-- NOTIFIKASI FLASH --}}
        @if (session('ok'))
            <div class="usr-alert is-ok" role="status">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
                <span>{{ session('ok') }}</span>
            </div>
        @endif

        @if (session('err'))
            <div class="usr-alert is-err" role="alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <span>{{ session('err') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="usr-alert is-err is-list" role="alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <div>
                    <strong>Gagal memproses permintaan:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        {{-- HEADER --}}
        <div class="card usr-card">
            <div class="usr-header">
                <div class="usr-header__lead">
                    <div class="usr-header__icon" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            <path d="M9 12l2 2 4-4" />
                        </svg>
                    </div>
                    <div>
                        <span class="usr-eyebrow">MANAJEMEN AKSES &amp; KEAMANAN</span>
                        <h2>Pengguna &amp; Aktivitas Login</h2>
                        <p>
                            Kelola akun pengguna berdasarkan hak akses role, pantau sesi yang sedang aktif, dan tinjau
                            riwayat login terbaru.
                        </p>
                    </div>
                </div>

                <button type="button" class="btn usr-primary-btn" id="usrOpenCreateBtn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="8.5" cy="7" r="4" />
                        <line x1="20" y1="8" x2="20" y2="14" />
                        <line x1="23" y1="11" x2="17" y2="11" />
                    </svg>
                    <span>Daftarkan Akun Baru</span>
                </button>
            </div>
        </div>

        {{-- KPI RINGKASAN --}}
        <div class="usr-kpis">
            <button type="button" class="card usr-kpi is-active" data-kpi-filter="all" title="Tampilkan semua akun">
                <div class="usr-kpi__top">
                    <span class="usr-kpi__icon">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </span>
                    <span class="usr-tag">Semua Akun</span>
                </div>
                <div class="usr-kpi__body">
                    <span class="usr-eyebrow">TOTAL AKUN</span>
                    <div class="usr-kpi__value">{{ number_format($totalUsers) }}</div>
                    <p class="usr-kpi__sub">{{ $superadminCount }} Super Admin · {{ $adminCount }} Admin</p>
                </div>
            </button>

            <button type="button" class="card usr-kpi" data-kpi-filter="online"
                title="Saring pengguna yang sedang online">
                <div class="usr-kpi__top">
                    <span class="usr-kpi__icon is-ok">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                        </svg>
                    </span>
                    <span class="usr-tag is-ok">Sesi Aktif</span>
                </div>
                <div class="usr-kpi__body">
                    <span class="usr-eyebrow">SEDANG ONLINE</span>
                    <div class="usr-kpi__value">{{ number_format($onlineCount) }}</div>
                    <p class="usr-kpi__sub">Klik untuk saring pengguna aktif</p>
                </div>
            </button>

            <div class="card usr-kpi is-static">
                <div class="usr-kpi__top">
                    <span class="usr-kpi__icon is-info">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" />
                            <polyline points="10 17 15 12 10 7" />
                            <line x1="15" y1="12" x2="3" y2="12" />
                        </svg>
                    </span>
                    <span class="usr-tag">Hari Ini</span>
                </div>
                <div class="usr-kpi__body">
                    <span class="usr-eyebrow">LOGIN HARI INI</span>
                    <div class="usr-kpi__value">{{ number_format($todayLoginCount) }}</div>
                    <p class="usr-kpi__sub">Total autentikasi berhasil hari ini</p>
                </div>
            </div>
        </div>

        {{-- TABEL DAFTAR AKUN PENGGUNA (LEBAR PENUH) --}}
        <div class="card usr-card">
            <div class="usr-card__head">
                <div class="usr-section-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="16" rx="2" />
                        <circle cx="9" cy="10" r="2" />
                        <path d="M15 8h2M15 12h2M7 16h10" />
                    </svg>
                    <h2>Daftar Akun Pengguna</h2>
                </div>
                <span class="usr-badge" id="usrVisibleCount">{{ $totalUsers }} akun</span>
            </div>

            <div class="usr-toolbar">
                <div class="usr-search-wrap">
                    <svg class="usr-search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    <input type="search" id="usrSearchInput" class="usr-input has-icon"
                        placeholder="Cari nama atau email pengguna…" autocomplete="off">
                </div>

                <select id="usrRoleFilter" class="usr-select" aria-label="Filter role">
                    <option value="">Semua Role</option>
                    @foreach ($roles as $rKey => $rLabel)
                        <option value="{{ $rKey }}">{{ $rLabel }}</option>
                    @endforeach
                </select>

                <select id="usrStatusFilter" class="usr-select" aria-label="Filter status online">
                    <option value="">Semua Status</option>
                    <option value="online">Sedang Online</option>
                    <option value="offline">Offline</option>
                </select>

                <button type="button" id="usrResetFilter" class="usr-reset-btn" hidden>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                        <path d="M3 3v5h5" />
                    </svg>
                    <span>Reset</span>
                </button>
            </div>

            <div class="usr-table-box">
                <table id="usrTable" class="usr-table">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Login Terakhir</th>
                            <th class="is-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $u)
                            @php
                                $initials = strtoupper(mb_substr($u->name, 0, 2));
                                $isSelf = $u->id === $currentUserId;
                            @endphp
                            <tr data-search="{{ strtolower($u->name . ' ' . $u->email) }}"
                                data-role="{{ $u->role }}"
                                data-status="{{ $u->is_online ? 'online' : 'offline' }}">
                                <td>
                                    <div class="usr-person">
                                        <span class="usr-avatar is-{{ $u->role }}">
                                            @if ($u->avatar_url)
                                                <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}"
                                                    class="tb-av-img" loading="lazy">
                                            @else
                                                {{ $initials }}
                                            @endif
                                            @if ($u->is_online)
                                                <span class="usr-avatar__pulse" title="Sedang online"></span>
                                            @endif
                                        </span>
                                        <div class="usr-person__info">
                                            <div class="usr-person__name">
                                                <span class="usr-person__title"
                                                    title="{{ $u->name }}">{{ $u->name }}</span>
                                                @if ($isSelf)
                                                    <span class="usr-self-tag">Anda</span>
                                                @endif
                                            </div>
                                            <div class="usr-person__email" title="{{ $u->email }}">
                                                <svg width="12" height="12" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <rect x="2" y="4" width="20" height="16" rx="2" />
                                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                                                </svg>
                                                <span>{{ $u->email }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('superadmin.users.role', $u->id) }}"
                                        class="usr-inline-form">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" class="usr-role-select is-{{ $u->role }}"
                                            data-auto-submit {{ $isSelf ? 'disabled' : '' }}
                                            aria-label="Ubah role {{ $u->name }}">
                                            @foreach ($roles as $rKey => $rLabel)
                                                <option value="{{ $rKey }}" @selected($u->role === $rKey)>
                                                    {{ $rLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <div class="usr-status-stack">
                                        @if ($u->is_online)
                                            <span class="usr-status is-online">
                                                <span class="usr-dot"></span>
                                                <span>Online ({{ $u->active_session_count }} sesi)</span>
                                            </span>
                                            @if ($u->last_seen_ts)
                                                <span class="usr-subtext">
                                                    Aktif
                                                    {{ \Carbon\Carbon::createFromTimestamp($u->last_seen_ts)->diffForHumans() }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="usr-status is-offline">
                                                <span class="usr-dot"></span>
                                                <span>Offline</span>
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="usr-login-stack">
                                        @if ($u->last_login_at)
                                            <div class="usr-time-main">
                                                <svg width="13" height="13" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <circle cx="12" cy="12" r="10" />
                                                    <polyline points="12 6 12 12 16 14" />
                                                </svg>
                                                <span>{{ \Carbon\Carbon::parse($u->last_login_at)->diffForHumans() }}</span>
                                            </div>
                                            <span class="usr-subtext">
                                                {{ \Carbon\Carbon::parse($u->last_login_at)->format('d M Y, H:i') }}
                                                · {{ $u->total_logins }}x masuk
                                            </span>
                                        @elseif ($u->is_online && $u->last_seen_ts)
                                            <div class="usr-time-main">
                                                <span>Sedang aktif</span>
                                            </div>
                                            <span class="usr-subtext">
                                                {{ \Carbon\Carbon::createFromTimestamp($u->last_seen_ts)->format('d M Y, H:i') }}
                                            </span>
                                        @else
                                            <span class="usr-never">Belum pernah login</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="is-right">
                                    <div class="usr-actions">
                                        <button type="button" class="usr-act-btn" data-open-password
                                            data-user-name="{{ $u->name }}"
                                            data-action="{{ route('superadmin.users.password', $u->id) }}"
                                            title="Ubah kata sandi">
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path
                                                    d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4" />
                                            </svg>
                                            <span>Sandi</span>
                                        </button>

                                        @if (!$isSelf && $u->is_online)
                                            <form method="POST"
                                                action="{{ route('superadmin.users.revoke', $u->id) }}"
                                                class="usr-inline-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="usr-act-btn is-warn"
                                                    title="Putus sesi login aktif">
                                                    <svg width="13" height="13" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="2.2"
                                                        stroke-linecap="round" stroke-linejoin="round"
                                                        aria-hidden="true">
                                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                                        <polyline points="16 17 21 12 16 7" />
                                                        <line x1="21" y1="12" x2="9"
                                                            y2="12" />
                                                    </svg>
                                                    <span>Putus</span>
                                                </button>
                                            </form>
                                        @endif

                                        @if (!$isSelf)
                                            <button type="button" class="usr-act-btn is-danger" data-open-delete
                                                data-user-name="{{ $u->name }}"
                                                data-user-email="{{ $u->email }}"
                                                data-action="{{ route('superadmin.users.destroy', $u->id) }}"
                                                title="Hapus akun">
                                                <svg width="13" height="13" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2.2"
                                                    stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <polyline points="3 6 5 6 21 6" />
                                                    <path
                                                        d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                </svg>
                                                <span>Hapus</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="usr-empty" id="usrEmptyState" hidden>
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <p>Tidak ada akun pengguna yang sesuai dengan filter.</p>
            </div>
        </div>

        {{-- RIWAYAT LOGIN TERBARU --}}
        <section class="card usr-card">
            <div class="usr-card__head">
                <div class="usr-section-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 8v4l3 3" />
                        <circle cx="12" cy="12" r="9" />
                    </svg>
                    <div>
                        <span class="usr-eyebrow">LOG AUTENTIKASI</span>
                        <h2>Riwayat Login Terbaru</h2>
                    </div>
                </div>
                <span class="usr-badge">25 aktivitas terakhir</span>
            </div>

            @if ($recentLogs->isEmpty())
                <p class="usr-never" style="margin: 0;">Belum ada riwayat login yang tercatat.</p>
            @else
                <div class="usr-log-grid">
                    @foreach ($recentLogs as $log)
                        <div class="usr-log-item">
                            <div class="usr-log-item__top">
                                <strong>{{ $log->name }}</strong>
                                <span class="usr-role-pill is-{{ $log->role }}">
                                    {{ $roles[$log->role] ?? $log->role }}
                                </span>
                            </div>
                            <div class="usr-log-item__meta">
                                <span class="usr-log-chip">
                                    @if ($log->device === 'mobile')
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <rect x="5" y="2" width="14" height="20" rx="2"
                                                ry="2" />
                                            <line x1="12" y1="18" x2="12.01" y2="18" />
                                        </svg>
                                    @elseif ($log->device === 'tablet')
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <rect x="4" y="2" width="16" height="20" rx="2"
                                                ry="2" />
                                            <line x1="12" y1="18" x2="12.01" y2="18" />
                                        </svg>
                                    @else
                                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <rect x="2" y="3" width="20" height="14" rx="2"
                                                ry="2" />
                                            <line x1="8" y1="21" x2="16" y2="21" />
                                            <line x1="12" y1="17" x2="12" y2="21" />
                                        </svg>
                                    @endif
                                    <span>{{ ucfirst($log->device) }} · {{ $log->browser }}</span>
                                </span>
                            </div>
                            <div class="usr-log-item__foot">
                                <span>{{ \Carbon\Carbon::parse($log->logged_in_at)->format('d M Y, H:i') }}</span>
                                <code>{{ $log->ip_address ?: '—' }}</code>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>

    {{-- MODAL DAFTAR AKUN BARU --}}
    @include('superadmin.user.modal.daftar-akun')

    {{-- MODAL RESET KATA SANDI --}}
    @include('superadmin.user.modal.kata-sandi')

    {{-- MODAL KONFIRMASI HAPUS AKUN --}}
    @include('superadmin.user.modal.hapus-sandi')

    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/css/user/user.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('admin/js/user/user.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
