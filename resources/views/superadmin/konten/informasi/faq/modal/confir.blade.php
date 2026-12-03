<dialog id="faqConfirmDialog" class="faq-modal" aria-labelledby="faqModalTitle" aria-describedby="faqModalDesc">
    <div class="faq-modal__box">
        <div class="faq-modal__icon" aria-hidden="true">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 9v4M12 17h.01" />
                <path d="M10.3 3.9 2.5 17.4A2 2 0 0 0 4.2 20h15.6a2 2 0 0 0 1.7-2.6L13.7 3.9a2 2 0 0 0-3.4 0Z" />
            </svg>
        </div>

        <h3 id="faqModalTitle" class="faq-modal__title">Konfirmasi Hapus</h3>
        <p id="faqModalDesc" class="faq-modal__desc">Apakah Anda yakin ingin menghapus data FAQ ini?</p>

        <div class="faq-modal__actions">
            <button type="button" class="btn gh" id="faqModalCancel">Batal</button>
            <button type="button" class="btn faq-btn-danger" id="faqModalConfirm">Ya, Hapus</button>
        </div>
    </div>
</dialog>

<script nonce="{{ request()->attributes->get('csp_nonce') }}">
    (() => {
        const dialog = document.getElementById('faqConfirmDialog');
        const titleEl = document.getElementById('faqModalTitle');
        const descEl = document.getElementById('faqModalDesc');
        const cancelBtn = document.getElementById('faqModalCancel');
        const confirmBtn = document.getElementById('faqModalConfirm');

        if (!dialog || !confirmBtn) return;

        let pendingForm = null;
        let isClosing = false;

        const closeModalSmooth = (submitPending = false) => {
            if (isClosing || !dialog.open) return;
            isClosing = true;

            const formToSubmit = submitPending ? pendingForm : null;
            pendingForm = null;

            dialog.classList.add('is-closing');

            const finishClose = () => {
                dialog.classList.remove('is-closing');
                dialog.close();
                isClosing = false;
                if (formToSubmit) {
                    formToSubmit.submit();
                }
            };

            const onTransitionEnd = (ev) => {
                if (ev.target !== dialog) return;
                dialog.removeEventListener('transitionend', onTransitionEnd);
                finishClose();
            };

            dialog.addEventListener('transitionend', onTransitionEnd);
            window.setTimeout(() => {
                dialog.removeEventListener('transitionend', onTransitionEnd);
                if (dialog.open || isClosing) finishClose();
            }, 240);
        };

        document.addEventListener('submit', (e) => {
            const form = e.target.closest('[data-faq-confirm-form]');
            if (!form) return;

            e.preventDefault();
            pendingForm = form;
            isClosing = false;
            dialog.classList.remove('is-closing');

            if (titleEl) titleEl.textContent = form.dataset.confirmTitle || 'Konfirmasi Hapus';
            if (descEl) descEl.textContent = form.dataset.confirmMessage ||
                'Apakah Anda yakin ingin melanjutkan?';
            confirmBtn.textContent = form.dataset.confirmBtn || 'Ya, Hapus';

            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else if (window.confirm(descEl?.textContent || 'Hapus data ini?')) {
                form.submit();
            }
        });

        cancelBtn?.addEventListener('click', () => closeModalSmooth(false));
        confirmBtn.addEventListener('click', () => closeModalSmooth(true));

        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) {
                closeModalSmooth(false);
            }
        });

        dialog.addEventListener('cancel', (e) => {
            e.preventDefault();
            closeModalSmooth(false);
        });
    })();
</script>