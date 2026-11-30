document.addEventListener("DOMContentLoaded", () => {
    const dialog = document.getElementById("pop-confirm-dialog");
    if (!dialog) return;

    const titleEl = document.getElementById("pop-confirm-title");
    const msgEl = document.getElementById("pop-confirm-msg");
    const submitBtn = document.getElementById("pop-confirm-submit");
    const cancelBtn = dialog.querySelector("[data-confirm-cancel]");

    let pendingForm = null;

    document.addEventListener("submit", (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;

        const message = form.dataset.confirmMessage || form.dataset.confirm;
        if (!message) return;

        event.preventDefault();
        pendingForm = form;

        if (titleEl) {
            titleEl.textContent =
                form.dataset.confirmTitle || "Konfirmasi Tindakan";
        }
        if (msgEl) {
            msgEl.textContent = message;
        }
        if (submitBtn) {
            submitBtn.textContent = form.dataset.confirmBtn || "Ya, Lanjutkan";
        }

        if (typeof dialog.showModal === "function") {
            dialog.showModal();
        } else if (window.confirm(message)) {
            form.submit();
        }
    });

    cancelBtn?.addEventListener("click", () => {
        pendingForm = null;
        dialog.close();
    });

    submitBtn?.addEventListener("click", () => {
        if (pendingForm) {
            const formToSubmit = pendingForm;
            pendingForm = null;
            dialog.close();
            formToSubmit.submit();
        }
    });

    dialog.addEventListener("click", (event) => {
        if (event.target === dialog) {
            pendingForm = null;
            dialog.close();
        }
    });
});
