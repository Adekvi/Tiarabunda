<div class="cal-modal-backdrop" id="calDeleteModal" aria-hidden="true">
    <div class="card cal-modal cal-modal--sm" role="dialog" aria-modal="true" aria-labelledby="calDeleteModalTitle"
        aria-describedby="calDeleteModalDesc">
        <div class="cal-del-hero">
            <div class="cal-del-hero__icon" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6" />
                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                    <path d="M10 11v6" />
                    <path d="M14 11v6" />
                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                </svg>
            </div>

            <div class="cal-del-hero__text">
                <span class="cal-eyebrow is-err">KONFIRMASI PENGHAPUSAN</span>
                <h3 id="calDeleteModalTitle">Hapus Agenda Akademik?</h3>
                <p id="calDeleteModalDesc">
                    Agenda <strong id="calDeleteEventTitle">-</strong> (<span id="calDeleteEventDate">-</span>)
                    akan dihapus secara permanen dari kalender akademik.
                </p>
            </div>
        </div>

        <form method="POST" id="calDeleteForm" class="cal-del-form">
            @csrf
            @method('DELETE')

            <div class="cal-modal__foot">
                <button type="button" class="btn gh" data-cal-close-delete>Batal</button>
                <button type="submit" class="btn cal-btn-danger" id="calConfirmDeleteBtn">
                    Ya, Hapus Agenda
                </button>
            </div>
        </form>
    </div>
</div>
