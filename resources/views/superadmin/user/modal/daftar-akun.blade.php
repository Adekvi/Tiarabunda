<div class="usr-modal-backdrop" id="usrCreateModal" aria-hidden="true">
    <div class="card usr-modal" role="dialog" aria-modal="true" aria-labelledby="usrCreateTitle">
        <div class="usr-modal__head">
            <div class="usr-modal__title-wrap">
                <span class="usr-modal__icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                        <circle cx="8.5" cy="7" r="4" />
                        <line x1="20" y1="8" x2="20" y2="14" />
                        <line x1="23" y1="11" x2="17" y2="11" />
                    </svg>
                </span>
                <div>
                    <span class="usr-eyebrow">AKUN BARU</span>
                    <h3 id="usrCreateTitle">Daftarkan Pengguna Baru</h3>
                </div>
            </div>
            <button type="button" class="usr-close-btn" data-close-modal aria-label="Tutup">✕</button>
        </div>

        <form method="POST" action="{{ route('superadmin.users.store') }}" class="usr-form">
            @csrf
            <label class="usr-field">
                <span>Nama Lengkap</span>
                <input type="text" name="name" class="usr-input" value="{{ old('name') }}" required
                    placeholder="Contoh: Dr. Budi Santoso">
            </label>

            <label class="usr-field">
                <span>Alamat Email</span>
                <input type="email" name="email" class="usr-input" value="{{ old('email') }}" required
                    placeholder="nama@tiarabunda.ac.id">
            </label>

            <label class="usr-field">
                <span>Role / Hak Akses</span>
                <select name="role" class="usr-input" required>
                    @foreach ($roles as $rKey => $rLabel)
                        <option value="{{ $rKey }}" @selected(old('role', 'admin') === $rKey)>
                            {{ $rLabel }}
                        </option>
                    @endforeach
                </select>
            </label>

            <div class="usr-field">
                <div class="usr-field__label-row">
                    <span>Kata Sandi (Minimal 8 Karakter)</span>
                    <button type="button" class="usr-gen-btn"
                        data-generate-pass="#usrCreatePass,#usrCreatePassConfirm">
                        Buat Acak
                    </button>
                </div>
                <div class="usr-pass-wrap">
                    <input type="password" id="usrCreatePass" name="password" class="usr-input has-toggle" required
                        minlength="8" autocomplete="new-password">
                    <button type="button" class="usr-eye-btn" data-toggle-pass="#usrCreatePass"
                        aria-label="Tampilkan kata sandi">
                        <svg class="icon-eye-off" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                            <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                            <line x1="1" y1="1" x2="23" y2="23" />
                        </svg>
                        <svg class="icon-eye" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
                </div>
            </div>

            <label class="usr-field">
                <span>Konfirmasi Kata Sandi</span>
                <div class="usr-pass-wrap">
                    <input type="password" id="usrCreatePassConfirm" name="password_confirmation"
                        class="usr-input has-toggle" required minlength="8" autocomplete="new-password">
                    <button type="button" class="usr-eye-btn" data-toggle-pass="#usrCreatePassConfirm"
                        aria-label="Tampilkan konfirmasi kata sandi">
                        <svg class="icon-eye-off" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                            <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                            <line x1="1" y1="1" x2="23" y2="23" />
                        </svg>
                        <svg class="icon-eye" width="16" height="16" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                    </button>
                </div>
            </label>

            <div class="usr-modal__foot">
                <button type="button" class="btn gh" data-close-modal>Batal</button>
                <button type="submit" class="btn">Simpan &amp; Daftarkan</button>
            </div>
        </form>
    </div>
</div>
