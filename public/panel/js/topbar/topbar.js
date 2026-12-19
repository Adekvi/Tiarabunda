(() => {
    const initTopbarAccount = () => {
        const accountWrap = document.querySelector("[data-account-menu]");
        const accountBtn = document.querySelector("[data-account-toggle]");
        const accountPanel = document.querySelector("[data-account-panel]");

        const profileModal = document.getElementById("tbProfileModal");
        const settingsModal = document.getElementById("tbSettingsModal");
        const allModals = [profileModal, settingsModal].filter(Boolean);

        // --- Dropdown Akun ---
        const setDropdownOpen = (open) => {
            if (!accountBtn || !accountPanel) return;

            if (open) {
                accountPanel.hidden = false;
                accountPanel.removeAttribute("hidden");
                accountPanel.style.removeProperty("display");
            }

            accountBtn.setAttribute("aria-expanded", open ? "true" : "false");
            accountPanel.setAttribute("aria-hidden", open ? "false" : "true");
            accountPanel.classList.toggle("is-open", open);
        };

        // Tangkap klik tombol akun pada fase capture agar tidak bentrok dengan dashboard.js
        accountBtn?.addEventListener(
            "click",
            (e) => {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();

                const isCurrentlyOpen =
                    accountPanel?.classList.contains("is-open") &&
                    !accountPanel?.hasAttribute("hidden");

                setDropdownOpen(!isCurrentlyOpen);
            },
            true,
        );

        // --- Transisi Modal Halus ---
        const openModal = (modal) => {
            if (!modal) return;
            setDropdownOpen(false);
            modal.hidden = false;
            modal.removeAttribute("hidden");
            modal.style.removeProperty("display");
            modal.classList.add("is-rendered");
            modal.setAttribute("aria-hidden", "false");

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    modal.classList.add("is-open");
                    const first = modal.querySelector(
                        "input:not([type='hidden']):not([hidden]), button[data-tb-set-theme]",
                    );
                    first?.focus({ preventScroll: true });
                });
            });
        };

        const closeModal = (modal) => {
            if (!modal || !modal.classList.contains("is-rendered")) return;
            modal.classList.remove("is-open");
            modal.setAttribute("aria-hidden", "true");

            let done = false;
            const finish = () => {
                if (done) return;
                done = true;
                modal.classList.remove("is-rendered");
                modal.style.removeProperty("display");
            };

            modal.addEventListener("transitionend", finish, { once: true });
            window.setTimeout(finish, 280);
        };

        const closeAllModals = () => allModals.forEach(closeModal);

        // --- Tab di Modal Profil ---
        const tabs = profileModal?.querySelectorAll("[data-tb-tab]") || [];
        const panels = profileModal?.querySelectorAll("[data-tb-panel]") || [];

        const activateTab = (target) => {
            tabs.forEach((t) => {
                const active = t.getAttribute("data-tb-tab") === target;
                t.classList.toggle("is-active", active);
                t.setAttribute("aria-selected", active ? "true" : "false");
            });
            panels.forEach((p) => {
                p.hidden = p.getAttribute("data-tb-panel") !== target;
            });
        };

        tabs.forEach((tab) => {
            tab.addEventListener("click", () => {
                const target = tab.getAttribute("data-tb-tab");
                if (target) activateTab(target);
            });
        });

        // --- Sinkronisasi Tema & Mode Ringkas ---
        const themeButtons = document.querySelectorAll("[data-tb-set-theme]");
        const syncThemeUI = () => {
            const current =
                document.documentElement.getAttribute("data-theme") || "light";
            themeButtons.forEach((btn) => {
                btn.classList.toggle(
                    "is-active",
                    btn.getAttribute("data-tb-set-theme") === current,
                );
            });
        };

        themeButtons.forEach((btn) => {
            btn.addEventListener("click", () => {
                const nextTheme =
                    btn.getAttribute("data-tb-set-theme") || "light";
                document.documentElement.setAttribute("data-theme", nextTheme);
                try {
                    localStorage.setItem("theme", nextTheme);
                } catch (_) {}
                syncThemeUI();
            });
        });

        const compactToggle = document.getElementById("tbCompactToggle");
        try {
            if (localStorage.getItem("tb_compact") === "1") {
                document.documentElement.classList.add("is-compact");
                if (compactToggle) compactToggle.checked = true;
            }
        } catch (_) {}

        compactToggle?.addEventListener("change", () => {
            const enabled = compactToggle.checked;
            document.documentElement.classList.toggle("is-compact", enabled);
            try {
                localStorage.setItem("tb_compact", enabled ? "1" : "0");
            } catch (_) {}
        });

        // --- Upload & Pratinjau Foto Profil ---
        const avatarInput = document.getElementById("tbAvatarInput");
        const avatarPreview = document.getElementById("tbAvatarPreview");
        const removeAvatarBtn = document.getElementById("tbRemoveAvatarBtn");
        const removeAvatarInput = document.getElementById(
            "tbRemoveAvatarInput",
        );
        const avatarError = document.getElementById("tbAvatarError");
        let previewObjectUrl = null;

        const revokePreviewUrl = () => {
            if (previewObjectUrl) {
                URL.revokeObjectURL(previewObjectUrl);
                previewObjectUrl = null;
            }
        };

        const showAvatarError = (msg) => {
            if (!avatarError) return;
            avatarError.textContent = msg;
            avatarError.hidden = !msg;
        };

        avatarInput?.addEventListener("change", () => {
            const file = avatarInput.files?.[0];
            showAvatarError("");
            if (!file) return;

            const allowedTypes = ["image/jpeg", "image/png", "image/webp"];
            if (!allowedTypes.includes(file.type)) {
                showAvatarError("Format file harus JPG, PNG, atau WebP.");
                avatarInput.value = "";
                return;
            }

            if (file.size > 3 * 1024 * 1024) {
                showAvatarError("Ukuran foto maksimal 3 MB.");
                avatarInput.value = "";
                return;
            }

            revokePreviewUrl();
            previewObjectUrl = URL.createObjectURL(file);

            if (avatarPreview) {
                const img = document.createElement("img");
                img.src = previewObjectUrl;
                img.alt = "Pratinjau foto profil";
                avatarPreview.replaceChildren(img);
            }
            if (removeAvatarInput) removeAvatarInput.value = "0";
            if (removeAvatarBtn) removeAvatarBtn.hidden = false;
        });

        removeAvatarBtn?.addEventListener("click", () => {
            revokePreviewUrl();
            if (avatarInput) avatarInput.value = "";
            if (removeAvatarInput) removeAvatarInput.value = "1";
            showAvatarError("");

            if (avatarPreview) {
                const initial =
                    avatarPreview.getAttribute("data-initial") || "A";
                const span = document.createElement("span");
                span.textContent = initial;
                avatarPreview.replaceChildren(span);
            }
            removeAvatarBtn.hidden = true;
        });

        // --- Cegah Double Submit pada Form Akun ---
        profileModal?.querySelectorAll("form").forEach((form) => {
            form.addEventListener("submit", () => {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (!submitBtn || submitBtn.disabled) return;
                submitBtn.disabled = true;
                submitBtn.dataset.originalText = submitBtn.textContent || "";
                submitBtn.textContent = "Menyimpan…";
            });
        });

        // --- Event Delegasi ---
        document.addEventListener("click", (e) => {
            if (accountWrap && !accountWrap.contains(e.target)) {
                setDropdownOpen(false);
            }

            if (e.target.closest("[data-open-profile-modal]")) {
                e.preventDefault();
                openModal(profileModal);
                return;
            }

            if (e.target.closest("[data-open-settings-modal]")) {
                e.preventDefault();
                syncThemeUI();
                openModal(settingsModal);
                return;
            }

            if (
                e.target.closest("[data-tb-close-modal]") ||
                allModals.includes(e.target)
            ) {
                e.preventDefault();
                closeAllModals();
            }
        });

        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape") {
                setDropdownOpen(false);
                closeAllModals();
            }
        });

        window.addEventListener("beforeunload", revokePreviewUrl, {
            once: true,
        });

        // --- Buka Otomatis jika Server Mengembalikan Error Validasi Akun ---
        const autoOpenTab = profileModal?.getAttribute("data-auto-open-tab");
        if (profileModal && autoOpenTab) {
            activateTab(autoOpenTab);
            openModal(profileModal);
        }
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initTopbarAccount);
    } else {
        initTopbarAccount();
    }
})();
