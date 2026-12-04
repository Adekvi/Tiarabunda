<div class="usr-modal-backdrop" id="usrPasswordModal" aria-hidden="true">
    <div class="card usr-modal" role="dialog" aria-modal="true" aria-labelledby="usrPassTitle">
        <div class="usr-modal__head">
            <div class="usr-modal__title-wrap">
                <span class="usr-modal__icon" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                    </svg>
                </span>
                <div>
                    <span class="usr-eyebrow">KEAMANAN AKUN</span>
                    <h3 id="usrPassTitle">Ubah Kata Sandi</h3>
                </div>
            </div>
            <button type="button" class="usr-close-btn" data-close-modal aria-label="Tutup">✕</button>
        </div>

        <p class="usr-muted" style="margin: 0 0 14px; line-height: 1.5;">
            Mengubah kata sandi untuk <strong id="usrPassTargetName" style="color: var(--ink);">—</strong>. Sesi aktif
            pengguna ini akan otomatis diakhiri.
        </p>

        <form method="POST" action="#" id="usrPasswordForm" class="usr-form">
            @csrf
            @method('PATCH')

            <div class="usr-field">
                <div class="usr-field__label-row">
                    <span>Kata Sandi Baru</span>
                    <button type="button" class="usr-gen-btn" data-generate-pass="#usrResetPass,#usrResetPassConfirm">
                        Buat Acak
                    </button>
                </div>
                <div class="usr-pass-wrap">
                    <input type="password" id="usrResetPass" name="password" class="usr-input has-toggle" required
                        minlength="8" autocomplete="new-password">
                    <button type="button" class="usr-eye-btn" data-toggle-pass="#usrResetPass"
                        aria-label="Tampilkan kata sandi baru">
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
                <span>Konfirmasi Kata Sandi Baru</span>
                <div class="usr-pass-wrap">
                    <input type="password" id="usrResetPassConfirm" name="password_confirmation"
                        class="usr-input has-toggle" required minlength="8" autocomplete="new-password">
                    <button type="button" class="usr-eye-btn" data-toggle-pass="#usrResetPassConfirm"
                        aria-label="Tampilkan konfirmasi kata sandi baru">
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
                <button type="submit" class="btn">Perbarui Kata Sandi</button>
            </div>
        </form>
    </div>
</div>
