@php
    $user = $user ?? auth()->user();
    $roleLabel =
        $roleLabel ?? ($user?->role instanceof \App\Auth\UserRole ? $user->role->label() : $user->role_label ?? '—');
    $sessionLifetime = $sessionLifetime ?? (int) config('session.lifetime', 120);

    if (function_exists('panel_route')) {
        try {
            $settingsUrl = panel_route('settings.index');
            $accountUrl = panel_route('account.index');
        } catch (\Throwable) {
            $settingsUrl = null;
            $accountUrl = null;
        }
    }

    if (empty($accountUrl)) {
        $accountUrl = auth()->user()?->isSuperAdmin()
            ? (Route::has('superadmin.account.index')
                ? route('superadmin.account.index')
                : '#')
            : (Route::has('admin.account.index')
                ? route('admin.account.index')
                : '#');
    }
@endphp

<x-dashboard.layout.app title="Pengaturan Panel" page-title="Pengaturan">
    <div class="stg-wrap">
        <div class="stg-toast" id="stgToast" role="status" hidden>
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                <polyline points="22 4 12 14.01 9 11.01" />
            </svg>
            <span id="stgToastText">Preferensi berhasil disimpan.</span>
        </div>

        <div class="card stg-header">
            <div class="stg-header__lead">
                <div class="stg-header__icon" aria-hidden="true">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="3" />
                        <path
                            d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                    </svg>
                </div>
                <div>
                    <span class="stg-eyebrow">PREFERENSI SISTEM & ANTARMUKA</span>
                    <h2>Pengaturan Panel</h2>
                    <p>
                        Atur tema warna, kerapatan tampilan, perilaku navigasi, dan preferensi kenyamanan kerja Anda di
                        perangkat ini.
                    </p>
                </div>
            </div>

            <div class="stg-header__actions">
                <a href="{{ $accountUrl }}" class="btn gh">
                    Kelola Profil Akun
                </a>
                <button type="button" class="btn gh is-danger" id="stgResetAllBtn">
                    Reset Bawaan
                </button>
            </div>
        </div>

        <div class="stg-grid">
            <div class="stg-main">
                <section class="card stg-section">
                    <div class="stg-section__head">
                        <span class="stg-eyebrow">VISUAL & WARNA</span>
                        <h3>Mode Tema Antarmuka</h3>
                        <p>Perubahan diterapkan secara instan tanpa memuat ulang halaman dan tersimpan otomatis.</p>
                    </div>

                    <div class="stg-theme-grid" role="radiogroup" aria-label="Pilih mode tema">
                        <button type="button" class="stg-theme-card" data-stg-theme="light">
                            <span class="stg-theme-card__preview is-light" aria-hidden="true">
                                <span></span><span></span>
                            </span>
                            <div class="stg-theme-card__meta">
                                <strong>Mode Terang</strong>
                                <small>Latar cerah kontras tinggi untuk ruangan terang</small>
                            </div>
                        </button>

                        <button type="button" class="stg-theme-card" data-stg-theme="dark">
                            <span class="stg-theme-card__preview is-dark" aria-hidden="true">
                                <span></span><span></span>
                            </span>
                            <div class="stg-theme-card__meta">
                                <strong>Mode Gelap</strong>
                                <small>Mengurangi silau layar saat bekerja di malam hari</small>
                            </div>
                        </button>

                        <button type="button" class="stg-theme-card" data-stg-theme="system">
                            <span class="stg-theme-card__preview is-system" aria-hidden="true">
                                <span></span><span></span>
                            </span>
                            <div class="stg-theme-card__meta">
                                <strong>Ikuti Sistem</strong>
                                <small>Otomatis menyesuaikan tema perangkat / OS Anda</small>
                            </div>
                        </button>
                    </div>
                </section>

                <section class="card stg-section">
                    <div class="stg-section__head">
                        <span class="stg-eyebrow">TATA LETAK & KENYAMANAN</span>
                        <h3>Kerapatan Komponen & Aksesibilitas</h3>
                        <p>Sesuaikan kepadatan baris tabel, jarak kartu, dan efek transisi panel.</p>
                    </div>

                    <div class="stg-list">
                        <label class="stg-row">
                            <div class="stg-row__info">
                                <strong>Tampilan Ringkas (Compact Mode)</strong>
                                <small>Memperkecil padding kartu dan tinggi baris tabel agar lebih banyak data terlihat
                                    sekaligus</small>
                            </div>
                            <input type="checkbox" id="stgCompactToggle" class="stg-switch">
                        </label>

                        <label class="stg-row">
                            <div class="stg-row__info">
                                <strong>Kurangi Efek Animasi (Reduce Motion)</strong>
                                <small>Meminimalkan animasi transisi modal, dropdown, dan perpindahan elemen</small>
                            </div>
                            <input type="checkbox" id="stgMotionToggle" class="stg-switch">
                        </label>

                        <div class="stg-row is-static">
                            <div class="stg-row__info">
                                <strong>Skala Ukuran Teks Panel</strong>
                                <small>Mengatur keterbacaan teks pada tabel dan formulir admin</small>
                            </div>
                            <div class="stg-seg" role="group" aria-label="Ukuran teks">
                                <button type="button" class="stg-seg__btn" data-stg-font="normal">Normal</button>
                                <button type="button" class="stg-seg__btn" data-stg-font="large">Besar</button>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <aside class="stg-side">
                <div class="card stg-section">
                    <div class="stg-section__head">
                        <span class="stg-eyebrow">INFORMASI SESI</span>
                        <h3>Status Lingkungan Panel</h3>
                    </div>

                    <dl class="stg-info-list">
                        <div>
                            <dt>Akun Aktif</dt>
                            <dd>{{ $user->name }}</dd>
                        </div>
                        <div>
                            <dt>Hak Akses</dt>
                            <dd>{{ $roleLabel }}</dd>
                        </div>
                        <div>
                            <dt>Durasi Sesi Idle</dt>
                            <dd>{{ $sessionLifetime }} menit</dd>
                        </div>
                        <div>
                            <dt>Penyimpanan Preferensi</dt>
                            <dd>Perangkat Ini (Lokal)</dd>
                        </div>
                    </dl>
                </div>

                <div class="card stg-section">
                    <div class="stg-section__head">
                        <span class="stg-eyebrow">PINTASAN KEYBOARD</span>
                        <h3>Navigasi Cepat</h3>
                    </div>

                    <ul class="stg-shortcut-list">
                        <li>
                            <span>Tutup menu / dialog aktif</span>
                            <kbd>Esc</kbd>
                        </li>
                        <li>
                            <span>Fokus kolom pencarian</span>
                            <kbd>Ctrl + K</kbd>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>

    @push('css')
        <link rel="stylesheet" href="{{ asset('panel/css/user/setting/setting.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('panel/js/user/setting/setting.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
