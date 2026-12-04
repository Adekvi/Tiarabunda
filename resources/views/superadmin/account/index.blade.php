@php
    $initial = strtoupper(mb_substr($user->name ?? 'A', 0, 2));
    $avatarUrl = $user->avatar_full_url ?: $user->avatar_url;
    $roleLabel = match ($user->role ?? 'admin') {
        'superadmin' => 'Super Admin',
        'admin' => 'Admin Konten',
        default => ucfirst($user->role ?? 'User'),
    };
@endphp

<x-dashboard.layout.app title="Profil & Pengaturan Akun" page-title="Profil & Pengaturan">
    <div class="acc-wrap">
        {{-- FLASH NOTIFICATIONS --}}
        @if (session('ok'))
            <div class="acc-alert is-ok" role="status">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                    <polyline points="22 4 12 14.01 9 11.01" />
                </svg>
                <span>{{ session('ok') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="acc-alert is-err" role="alert">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <div>
                    <strong>Periksa kembali input Anda:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="acc-grid">
            {{-- SIDEBAR PROFIL & NAVIGASI SECTION --}}
            <aside class="acc-side">
                <div class="card acc-profile-card">
                    <div class="acc-profile-card__cover"></div>
                    <div class="acc-profile-card__body">
                        <div class="acc-profile-card__av-wrap">
                            <div class="acc-profile-card__av" id="accSidebarAvatar">
                                @if ($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="{{ $user->name }}">
                                @else
                                    <span>{{ $initial }}</span>
                                @endif
                            </div>
                            <span class="acc-online-dot" title="Sesi Aktif"></span>
                        </div>

                        <h2>{{ $user->name }}</h2>
                        <p class="acc-profile-card__email">{{ $user->email }}</p>

                        <div class="acc-profile-card__tags">
                            <span class="acc-pill is-pri">{{ $roleLabel }}</span>
                            @if ($user->position)
                                <span class="acc-pill">{{ $user->position }}</span>
                            @endif
                        </div>

                        @if ($user->bio)
                            <p class="acc-profile-card__bio">{{ $user->bio }}</p>
                        @endif

                        <dl class="acc-meta-list">
                            <div>
                                <dt>Telepon</dt>
                                <dd>{{ $user->phone ?: 'Belum diatur' }}</dd>
                            </div>
                            <div>
                                <dt>Bergabung</dt>
                                <dd>{{ $user->created_at?->translatedFormat('d M Y') ?? '—' }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                {{-- NAVIGASI SECTION --}}
                <nav class="card acc-nav" aria-label="Menu pengaturan akun">
                    <button type="button" class="acc-nav__item {{ $activeTab === 'profile' ? 'is-active' : '' }}"
                        data-acc-tab="profile">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                        <div>
                            <strong>Informasi Profil</strong>
                            <small>Foto profil, kontak &amp; biodata</small>
                        </div>
                    </button>

                    <button type="button" class="acc-nav__item {{ $activeTab === 'security' ? 'is-active' : '' }}"
                        data-acc-tab="security">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                            <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                        </svg>
                        <div>
                            <strong>Keamanan &amp; Sandi</strong>
                            <small>Ubah kata sandi &amp; log perangkat</small>
                        </div>
                    </button>

                    <button type="button" class="acc-nav__item {{ $activeTab === 'settings' ? 'is-active' : '' }}"
                        data-acc-tab="settings">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="3" />
                            <path
                                d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                        </svg>
                        <div>
                            <strong>Pengaturan Tampilan</strong>
                            <small>Mode tema &amp; kerapatan layout</small>
                        </div>
                    </button>
                </nav>
            </aside>

            {{-- KONTEN UTAMA --}}
            <div class="acc-main">
                {{-- SECTION 1: INFORMASI PROFIL --}}
                <section class="card acc-section" data-acc-panel="profile"
                    {{ $activeTab !== 'profile' ? 'hidden' : '' }}>
                    <div class="acc-section__head">
                        <span class="acc-eyebrow">IDENTITAS PENGGUNA</span>
                        <h3>Informasi Profil &amp; Foto Akun</h3>
                        <p>Perbarui foto profil, nama tampilan, jabatan, dan informasi kontak resmi Anda.</p>
                    </div>

                    <form method="POST" action="{{ route('superadmin.account.profile') }}"
                        enctype="multipart/form-data" class="acc-form">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="remove_avatar" id="accRemoveAvatarInput" value="0">

                        {{-- Upload Foto Profil --}}
                        <div class="acc-avatar-box">
                            <div class="acc-avatar-preview" id="accAvatarPreview"
                                data-initial="{{ $initial }}">
                                @if ($avatarUrl)
                                    <img src="{{ $avatarUrl }}" alt="{{ $user->name }}">
                                @else
                                    <span>{{ $initial }}</span>
                                @endif
                            </div>

                            <div class="acc-avatar-box__info">
                                <strong>Foto Profil Akun</strong>
                                <p>Format JPG, PNG, atau WebP (maks. 3 MB). Sistem otomatis mengonversi ke WebP dan
                                    membuat thumbnail ringan.</p>
                                <div class="acc-avatar-box__actions">
                                    <label for="accAvatarInput" class="acc-upload-btn">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                            stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                            <polyline points="17 8 12 3 7 8" />
                                            <line x1="12" y1="3" x2="12" y2="15" />
                                        </svg>
                                        <span>Unggah Foto Baru</span>
                                    </label>
                                    <input type="file" id="accAvatarInput" name="avatar"
                                        accept="image/jpeg,image/png,image/webp" hidden>

                                    <button type="button" class="acc-remove-btn" id="accRemoveAvatarBtn"
                                        {{ $avatarUrl ? '' : 'hidden' }}>
                                        Hapus Foto
                                    </button>
                                </div>
                                <small class="acc-field-err" id="accAvatarError" hidden></small>
                            </div>
                        </div>

                        <div class="acc-form-grid">
                            <label class="acc-field">
                                <span>Nama Lengkap <em class="acc-req">*</em></span>
                                <input type="text" name="name" class="acc-input"
                                    value="{{ old('name', $user->name) }}" required maxlength="120"
                                    autocomplete="name">
                            </label>

                            <label class="acc-field">
                                <span>Alamat Email <em class="acc-req">*</em></span>
                                <input type="email" name="email" class="acc-input"
                                    value="{{ old('email', $user->email) }}" required maxlength="191"
                                    autocomplete="email">
                            </label>

                            <label class="acc-field">
                                <span>No. Telepon / WhatsApp</span>
                                <input type="tel" name="phone" class="acc-input"
                                    value="{{ old('phone', $user->phone) }}" maxlength="30" autocomplete="tel"
                                    placeholder="Contoh: 0812-3456-7890">
                            </label>

                            <label class="acc-field">
                                <span>Jabatan / Unit Kerja</span>
                                <input type="text" name="position" class="acc-input"
                                    value="{{ old('position', $user->position) }}" maxlength="100"
                                    placeholder="Contoh: Kepala Bagian IT & Humas">
                            </label>
                        </div>

                        <label class="acc-field">
                            <span>Alamat Lengkap</span>
                            <input type="text" name="address" class="acc-input"
                                value="{{ old('address', $user->address) }}" maxlength="255"
                                autocomplete="street-address" placeholder="Masukkan alamat kantor atau domisili">
                        </label>

                        <label class="acc-field">
                            <span>Bio / Catatan Singkat</span>
                            <textarea name="bio" class="acc-textarea" rows="3" maxlength="500"
                                placeholder="Tuliskan deskripsi singkat tugas atau informasi tambahan">{{ old('bio', $user->bio) }}</textarea>
                        </label>

                        <div class="acc-form__foot">
                            <button type="submit" class="btn">Simpan Perubahan Profil</button>
                        </div>
                    </form>
                </section>

                {{-- SECTION 2: KEAMANAN & KATA SANDI --}}
                <section class="acc-stack" data-acc-panel="security" {{ $activeTab !== 'security' ? 'hidden' : '' }}>
                    <div class="card acc-section">
                        <div class="acc-section__head">
                            <span class="acc-eyebrow">AUTENTIKASI</span>
                            <h3>Ubah Kata Sandi</h3>
                            <p>Setelah kata sandi diperbarui, sesi aktif di perangkat lain akan otomatis dikeluarkan.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('superadmin.account.password') }}" class="acc-form">
                            @csrf
                            @method('PATCH')

                            <label class="acc-field">
                                <span>Kata Sandi Saat Ini <em class="acc-req">*</em></span>
                                <input type="password" name="current_password" class="acc-input" required
                                    autocomplete="current-password" placeholder="Masukkan kata sandi saat ini">
                            </label>

                            <div class="acc-form-grid">
                                <label class="acc-field">
                                    <span>Kata Sandi Baru <em class="acc-req">*</em></span>
                                    <input type="password" name="password" class="acc-input" required minlength="8"
                                        autocomplete="new-password" placeholder="Minimal 8 karakter">
                                </label>

                                <label class="acc-field">
                                    <span>Konfirmasi Kata Sandi Baru <em class="acc-req">*</em></span>
                                    <input type="password" name="password_confirmation" class="acc-input" required
                                        minlength="8" autocomplete="new-password"
                                        placeholder="Ulangi kata sandi baru">
                                </label>
                            </div>

                            <div class="acc-form__foot">
                                <button type="submit" class="btn">Perbarui Kata Sandi</button>
                            </div>
                        </form>
                    </div>

                    {{-- RIWAYAT LOGIN AKUN INI --}}
                    <div class="card acc-section">
                        <div class="acc-section__head">
                            <span class="acc-eyebrow">AKTIVITAS PERANGKAT</span>
                            <h3>Riwayat Login Terakhir Anda</h3>
                            <p>8 aktivitas masuk terakhir pada akun ini untuk memantau keamanan akses.</p>
                        </div>

                        @if ($recentLogins->isEmpty())
                            <p class="acc-muted">Belum ada catatan riwayat login.</p>
                        @else
                            <div class="acc-log-list">
                                @foreach ($recentLogins as $log)
                                    <div class="acc-log-row">
                                        <div>
                                            <strong>{{ ucfirst($log->device) }} · {{ $log->browser }}</strong>
                                            <small>{{ \Carbon\Carbon::parse($log->logged_in_at)->format('d M Y, H:i') }}
                                                ({{ \Carbon\Carbon::parse($log->logged_in_at)->diffForHumans() }})
                                            </small>
                                        </div>
                                        <code>{{ $log->ip_address ?: '—' }}</code>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>

                {{-- SECTION 3: PENGATURAN TAMPILAN --}}
                <section class="card acc-section" data-acc-panel="settings"
                    {{ $activeTab !== 'settings' ? 'hidden' : '' }}>
                    <div class="acc-section__head">
                        <span class="acc-eyebrow">PREFERENSI ANTARMUKA</span>
                        <h3>Pengaturan Tampilan Panel</h3>
                        <p>Sesuaikan tema warna dan kerapatan komponen sesuai kenyamanan kerja Anda.</p>
                    </div>

                    <div class="acc-settings">
                        <div class="acc-setting-block">
                            <span class="acc-setting-title">Mode Tema Warna</span>
                            <div class="acc-theme-grid">
                                <button type="button" class="acc-theme-card" data-acc-set-theme="light">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="5" />
                                        <path
                                            d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                                    </svg>
                                    <div>
                                        <strong>Mode Terang</strong>
                                        <small>Tampilan cerah untuk ruangan terang</small>
                                    </div>
                                </button>

                                <button type="button" class="acc-theme-card" data-acc-set-theme="dark">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                                    </svg>
                                    <div>
                                        <strong>Mode Gelap</strong>
                                        <small>Mengurangi silau layar saat bekerja malam</small>
                                    </div>
                                </button>
                            </div>
                        </div>

                        <label class="acc-switch-card">
                            <div>
                                <strong>Tampilan Ringkas (Compact Mode)</strong>
                                <small>Memperkecil jarak padding pada kartu dan tabel data di seluruh panel</small>
                            </div>
                            <input type="checkbox" id="accCompactToggle" class="acc-switch">
                        </label>
                    </div>
                </section>
            </div>
        </div>
    </div>

    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/css/user/account/account.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('admin/js/user/account/account.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
