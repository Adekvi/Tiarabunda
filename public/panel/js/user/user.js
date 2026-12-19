(() => {
    const initUsersPage = () => {
        const createModal = document.getElementById("usrCreateModal");
        const passwordModal = document.getElementById("usrPasswordModal");
        const deleteModal = document.getElementById("usrDeleteModal");
        const openCreateBtn = document.getElementById("usrOpenCreateBtn");

        const passwordForm = document.getElementById("usrPasswordForm");
        const passTargetName = document.getElementById("usrPassTargetName");

        const deleteForm = document.getElementById("usrDeleteForm");
        const delTargetName = document.getElementById("usrDelTargetName");
        const delTargetEmail = document.getElementById("usrDelTargetEmail");

        const allModals = [createModal, passwordModal, deleteModal].filter(
            Boolean,
        );

        const syncPasswordVisibility = (input, isVisible) => {
            if (!input) return;
            input.type = isVisible ? "text" : "password";
            const btn = document.querySelector(
                `[data-toggle-pass="#${input.id}"]`,
            );
            if (btn) {
                btn.classList.toggle("is-shown", isVisible);
                btn.setAttribute(
                    "aria-label",
                    isVisible
                        ? "Sembunyikan kata sandi"
                        : "Tampilkan kata sandi",
                );
            }
        };

        const openModal = (modal) => {
            if (!modal) return;
            modal
                .querySelectorAll(".usr-pass-wrap input")
                .forEach((inp) => syncPasswordVisibility(inp, false));

            modal.classList.add("is-rendered");
            modal.setAttribute("aria-hidden", "false");

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    modal.classList.add("is-open");
                    const firstInput = modal.querySelector(
                        "input:not([type='hidden']), select, button[type='submit']",
                    );
                    firstInput?.focus({ preventScroll: true });
                });
            });
        };

        const closeModal = (modal) => {
            if (!modal || !modal.classList.contains("is-rendered")) return;
            modal.classList.remove("is-open");
            modal.setAttribute("aria-hidden", "true");

            let finished = false;
            const cleanup = () => {
                if (finished) return;
                finished = true;
                modal.classList.remove("is-rendered");
            };

            modal.addEventListener("transitionend", cleanup, { once: true });
            window.setTimeout(cleanup, 280);
        };

        const closeAllModals = () => {
            allModals.forEach((m) => closeModal(m));
        };

        // Cegah scroll halaman belakang saat kursor berada di atas backdrop modal
        allModals.forEach((modal) => {
            modal.addEventListener(
                "wheel",
                (e) => {
                    if (e.target === modal) e.preventDefault();
                },
                { passive: false },
            );
            modal.addEventListener(
                "touchmove",
                (e) => {
                    if (e.target === modal) e.preventDefault();
                },
                { passive: false },
            );
        });

        openCreateBtn?.addEventListener("click", () => openModal(createModal));

        document.addEventListener("click", (e) => {
            if (e.target.closest("[data-close-modal]")) {
                closeAllModals();
                return;
            }

            if (allModals.includes(e.target)) {
                closeAllModals();
                return;
            }

            // Buka modal ubah kata sandi
            const passBtn = e.target.closest("[data-open-password]");
            if (passBtn) {
                if (passwordForm) {
                    passwordForm.setAttribute(
                        "action",
                        passBtn.getAttribute("data-action") || "#",
                    );
                    passwordForm.reset();
                }
                if (passTargetName) {
                    passTargetName.textContent =
                        passBtn.getAttribute("data-user-name") || "Pengguna";
                }
                openModal(passwordModal);
                return;
            }

            // Buka modal konfirmasi hapus akun
            const delBtn = e.target.closest("[data-open-delete]");
            if (delBtn) {
                if (deleteForm) {
                    deleteForm.setAttribute(
                        "action",
                        delBtn.getAttribute("data-action") || "#",
                    );
                }
                if (delTargetName) {
                    delTargetName.textContent =
                        delBtn.getAttribute("data-user-name") || "Pengguna";
                }
                if (delTargetEmail) {
                    delTargetEmail.textContent =
                        delBtn.getAttribute("data-user-email") || "—";
                }
                openModal(deleteModal);
                return;
            }

            // Toggle lihat / sembunyikan kata sandi
            const togglePassBtn = e.target.closest("[data-toggle-pass]");
            if (togglePassBtn) {
                const selector = togglePassBtn.getAttribute("data-toggle-pass");
                const input = selector
                    ? document.querySelector(selector)
                    : null;
                if (input) {
                    const nextVisible = input.type === "password";
                    syncPasswordVisibility(input, nextVisible);
                    input.focus({ preventScroll: true });
                }
                return;
            }

            // Buat kata sandi acak yang kuat
            const genBtn = e.target.closest("[data-generate-pass]");
            if (genBtn) {
                const chars =
                    "ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$%";
                const array = new Uint32Array(12);
                window.crypto.getRandomValues(array);
                const generated = Array.from(
                    array,
                    (num) => chars[num % chars.length],
                ).join("");

                const targets = (
                    genBtn.getAttribute("data-generate-pass") || ""
                )
                    .split(",")
                    .map((s) => s.trim())
                    .filter(Boolean);

                targets.forEach((sel) => {
                    const el = document.querySelector(sel);
                    if (el) {
                        el.value = generated;
                        syncPasswordVisibility(el, true);
                    }
                });
            }
        });

        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape") closeAllModals();
        });

        // Auto-submit saat ubah role di tabel
        document.querySelectorAll("[data-auto-submit]").forEach((sel) => {
            sel.addEventListener("change", () => {
                sel.closest("form")?.submit();
            });
        });

        // Filter & pencarian tabel pengguna + KPI quick filter
        const searchInput = document.getElementById("usrSearchInput");
        const roleFilter = document.getElementById("usrRoleFilter");
        const statusFilter = document.getElementById("usrStatusFilter");
        const resetBtn = document.getElementById("usrResetFilter");
        const tableBody = document.querySelector("#usrTable tbody");
        const visibleCount = document.getElementById("usrVisibleCount");
        const emptyState = document.getElementById("usrEmptyState");
        const kpiFilterBtns = document.querySelectorAll("[data-kpi-filter]");

        if (tableBody) {
            const rows = Array.from(tableBody.querySelectorAll("tr"));

            const syncKpiHighlight = (statusVal) => {
                kpiFilterBtns.forEach((btn) => {
                    const target = btn.getAttribute("data-kpi-filter");
                    const active =
                        (target === "all" && !statusVal) ||
                        (target === "online" && statusVal === "online");
                    btn.classList.toggle("is-active", active);
                });
            };

            const applyFilter = () => {
                const q = (searchInput?.value || "").trim().toLowerCase();
                const r = (roleFilter?.value || "").trim().toLowerCase();
                const s = (statusFilter?.value || "").trim().toLowerCase();
                let shown = 0;

                rows.forEach((tr) => {
                    const text = tr.getAttribute("data-search") || "";
                    const role = tr.getAttribute("data-role") || "";
                    const status = tr.getAttribute("data-status") || "";

                    const ok =
                        (!q || text.includes(q)) &&
                        (!r || role === r) &&
                        (!s || status === s);
                    tr.style.display = ok ? "" : "none";
                    if (ok) shown += 1;
                });

                if (visibleCount) visibleCount.textContent = `${shown} akun`;
                if (resetBtn) resetBtn.hidden = !q && !r && !s;
                if (emptyState) emptyState.hidden = shown > 0;
                syncKpiHighlight(s);
            };

            searchInput?.addEventListener("input", applyFilter);
            roleFilter?.addEventListener("change", applyFilter);
            statusFilter?.addEventListener("change", applyFilter);

            resetBtn?.addEventListener("click", () => {
                if (searchInput) searchInput.value = "";
                if (roleFilter) roleFilter.value = "";
                if (statusFilter) statusFilter.value = "";
                applyFilter();
                searchInput?.focus();
            });

            kpiFilterBtns.forEach((btn) => {
                btn.addEventListener("click", () => {
                    const target = btn.getAttribute("data-kpi-filter");
                    if (statusFilter) {
                        statusFilter.value =
                            target === "online" ? "online" : "";
                    }
                    applyFilter();
                });
            });
        }
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initUsersPage);
    } else {
        initUsersPage();
    }
})();
