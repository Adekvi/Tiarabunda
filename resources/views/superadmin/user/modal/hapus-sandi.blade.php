<div class="usr-modal-backdrop" id="usrDeleteModal" aria-hidden="true">
    <div class="card usr-modal usr-modal--sm" role="dialog" aria-modal="true" aria-labelledby="usrDelTitle">
        <div class="usr-modal__head">
            <div class="usr-modal__title-wrap">
                <span class="usr-modal__icon is-danger" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="3 6 5 6 21 6" />
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                    </svg>
                </span>
                <div>
                    <span class="usr-eyebrow" style="color: var(--err);">KONFIRMASI HAPUS</span>
                    <h3 id="usrDelTitle">Hapus Akun Pengguna?</h3>
                </div>
            </div>
            <button type="button" class="usr-close-btn" data-close-modal aria-label="Tutup">✕</button>
        </div>

        <p class="usr-muted" style="margin: 0 0 16px; line-height: 1.55;">
            Akun <strong id="usrDelTargetName" style="color: var(--ink);">—</strong>
            (<span id="usrDelTargetEmail">—</span>) akan dihapus permanen beserta sesi aktifnya.
        </p>

        <form method="POST" action="#" id="usrDeleteForm">
            @csrf
            @method('DELETE')
            <div class="usr-modal__foot">
                <button type="button" class="btn gh" data-close-modal>Batal</button>
                <button type="submit" class="btn usr-danger-submit">Ya, Hapus Akun</button>
            </div>
        </form>
    </div>
</div>
