@php
    $user = auth()->user();
    $initial = strtoupper(mb_substr($user->name ?? 'A', 0, 2));
    $avatarUrl = $user?->avatar_url;
    $roleLabel = match ($user->role ?? 'admin') {
        'superadmin' => 'Super Admin',
        'admin' => 'Admin Konten',
        default => ucfirst($user->role ?? 'User'),
    };
@endphp

<div class="tb-modal-backdrop" id="tbProfileModal" aria-hidden="true">
    <div class="card tb-modal tb-modal--lg" role="dialog" aria-modal="true" aria-labelledby="tbProfileModalTitle">
        <div class="tb-modal__head">
            <div class="tb-modal__lead">
                <span class="tb-modal__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </span>
                <div>
                    <span class="tb-eyebrow">AKUN SAYA</span>
                    <h3 id="tbProfileModalTitle">Profil &amp; Keamanan Akun</h3>
                </div>
            </div>
            <button type="button" class="tb-close-btn" data-tb-close-modal aria-label="Tutup dialog" title="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>

        {{-- Tab Navigasi --}}
        <div class="tb-tabs" role="tablist">
            <button type="button" class="tb-tab is-active" data-tb-tab="info" role="tab" aria-selected="true">
                Informasi Profil
            </button>
            <button type="button" class="tb-tab" data-tb-tab="security" role="tab" aria-selected="false">
                Keamanan &amp; Kata Sandi
            </button>
        </div>

        {{-- Panel 1: Informasi Profil & Upload Avatar --}}
        <form method="POST" action="{{ route('superadmin.account.profile') }}" enctype="multipart/form-data"
            class="tb-form" data-tb-panel="info">
            @csrf
            @method('PATCH')
            <input type="hidden" name="remove_avatar" id="tbRemoveAvatarInput" value="0">

            {{-- Blok Upload & Pratinjau Foto Profil --}}
            <div class="tb-avatar-editor">
                <div class="tb-avatar-preview" id="tbAvatarPreview" data-initial="{{ $initial }}">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" id="tbAvatarImg">
                    @else
                        <span id="tbAvatarFallback">{{ $initial }}</span>
                    @endif
                </div>

                <div class="tb-avatar-editor__body">
                    <div class="tb-avatar-editor__title">
                        <strong>{{ $user->name ?? 'Admin' }}</strong>
                        <span class="tb-pill is-pri">{{ $roleLabel }}</span>
                    </div>
                    <p class="tb-avatar-editor__hint">
                        Format JPG, PNG, atau WebP (maks. 3 MB). Otomatis dioptimasi ke format WebP.
                    </p>
                    <div class="tb-avatar-editor__actions">
                        <label for="tbAvatarInput" class="tb-upload-btn">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="17 8 12 3 7 8" />
                                <line x1="12" y1="3" x2="12" y2="15" />
                            </svg>
                            <span>Pilih Foto</span>
                        </label>
                        <input type="file" id="tbAvatarInput" name="avatar" accept="image/jpeg,image/png,image/webp"
                            hidden>

                        <button type="button" class="tb-remove-av-btn" id="tbRemoveAvatarBtn"
                            {{ $avatarUrl ? '' : 'hidden' }}>
                            Hapus Foto
                        </button>
                    </div>
                    <small class="tb-avatar-error" id="tbAvatarError" hidden></small>
                </div>
            </div>

            <div class="tb-form-grid">
                <label class="tb-field">
                    <span>Nama Lengkap <em class="tb-req">*</em></span>
                    <input type="text" name="name" class="tb-input"
                        value="{{ old('name', $user->name ?? '') }}" required maxlength="120" autocomplete="name">
                </label>

                <label class="tb-field">
                    <span>Alamat Email <em class="tb-req">*</em></span>
                    <input type="email" name="email" class="tb-input"
                        value="{{ old('email', $user->email ?? '') }}" required maxlength="191" autocomplete="email">
                </label>

                <label class="tb-field">
                    <span>No. Telepon / WhatsApp</span>
                    <input type="tel" name="phone" class="tb-input"
                        value="{{ old('phone', $user->phone ?? '') }}" maxlength="30" autocomplete="tel"
                        placeholder="Contoh: 0812-3456-7890">
                </label>

                <label class="tb-field">
                    <span>Jabatan / Unit Kerja</span>
                    <input type="text" name="position" class="tb-input"
                        value="{{ old('position', $user->position ?? '') }}" maxlength="100"
                        placeholder="Contoh: Kepala Humas & IT">
                </label>
            </div>

            <label class="tb-field">
                <span>Alamat Lengkap</span>
                <input type="text" name="address" class="tb-input"
                    value="{{ old('address', $user->address ?? '') }}" maxlength="255" autocomplete="street-address"
                    placeholder="Masukkan alamat domisili atau kantor">
            </label>

            <label class="tb-field">
                <span>Catatan / Bio Singkat</span>
                <textarea name="bio" class="tb-textarea" rows="2" maxlength="500"
                    placeholder="Keterangan singkat peran atau kontak darurat (opsional)">{{ old('bio', $user->bio ?? '') }}</textarea>
            </label>

            <div class="tb-modal__foot">
                <button type="button" class="btn gh" data-tb-close-modal>Batal</button>
                <button type="submit" class="btn">Simpan Perubahan</button>
            </div>
        </form>

        {{-- Panel 2: Keamanan / Kata Sandi --}}
        <form method="POST" action="{{ route('superadmin.account.password') }}" class="tb-form"
            data-tb-panel="security" hidden>
            @csrf
            @method('PATCH')

            <label class="tb-field">
                <span>Kata Sandi Saat Ini</span>
                <input type="password" name="current_password" class="tb-input" required
                    autocomplete="current-password" placeholder="Masukkan kata sandi lama">
            </label>

            <label class="tb-field">
                <span>Kata Sandi Baru</span>
                <input type="password" name="password" class="tb-input" required minlength="8"
                    autocomplete="new-password" placeholder="Minimal 8 karakter">
            </label>

            <label class="tb-field">
                <span>Konfirmasi Kata Sandi Baru</span>
                <input type="password" name="password_confirmation" class="tb-input" required minlength="8"
                    autocomplete="new-password" placeholder="Ulangi kata sandi baru">
            </label>

            <div class="tb-modal__foot">
                <button type="button" class="btn gh" data-tb-close-modal>Batal</button>
                <button type="submit" class="btn">Perbarui Kata Sandi</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL PENGATURAN TAMPILAN --}}
<div class="tb-modal-backdrop" id="tbSettingsModal" aria-hidden="true">
    <div class="card tb-modal tb-modal--sm" role="dialog" aria-modal="true" aria-labelledby="tbSettingsModalTitle">
        <div class="tb-modal__head">
            <div class="tb-modal__lead">
                <span class="tb-modal__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3" />
                        <path
                            d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z" />
                    </svg>
                </span>
                <div>
                    <span class="tb-eyebrow">PREFERENSI PANEL</span>
                    <h3 id="tbSettingsModalTitle">Pengaturan Tampilan</h3>
                </div>
            </div>
            <button type="button" class="tb-close-btn" data-tb-close-modal aria-label="Tutup dialog"
                title="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>

        <div class="tb-settings-list">
            <div class="tb-setting-group">
                <span class="tb-setting-label">Mode Tema Warna</span>
                <div class="tb-theme-grid">
                    <button type="button" class="tb-theme-opt" data-tb-set-theme="light">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="5" />
                            <path
                                d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                        </svg>
                        <span>Mode Terang</span>
                    </button>

                    <button type="button" class="tb-theme-opt" data-tb-set-theme="dark">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                        </svg>
                        <span>Mode Gelap</span>
                    </button>
                </div>
            </div>

            <label class="tb-switch-row">
                <div>
                    <strong>Tampilan Ringkas (Compact)</strong>
                    <small>Mengurangi jarak padding pada kartu dan tabel panel</small>
                </div>
                <input type="checkbox" id="tbCompactToggle" class="tb-switch">
            </label>
        </div>

        <div class="tb-modal__foot" style="margin-top: 18px;">
            <button type="button" class="btn" data-tb-close-modal>Selesai</button>
        </div>
    </div>
</div>
