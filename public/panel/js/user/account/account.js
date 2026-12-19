(() => {
    const initAccountPage = () => {
        const navButtons = document.querySelectorAll("[data-acc-tab]");
        const panels = document.querySelectorAll("[data-acc-panel]");

        const switchTab = (target) => {
            navButtons.forEach((btn) => {
                btn.classList.toggle(
                    "is-active",
                    btn.getAttribute("data-acc-tab") === target,
                );
            });

            panels.forEach((panel) => {
                panel.hidden = panel.getAttribute("data-acc-panel") !== target;
            });

            try {
                const url = new URL(window.location.href);
                url.searchParams.set("tab", target);
                window.history.replaceState({}, "", url.toString());
            } catch (_) {}
        };

        navButtons.forEach((btn) => {
            btn.addEventListener("click", () => {
                const target = btn.getAttribute("data-acc-tab");
                if (target) switchTab(target);
            });
        });

        const avatarInput = document.getElementById("accAvatarInput");
        const avatarPreview = document.getElementById("accAvatarPreview");
        const sidebarAvatar = document.getElementById("accSidebarAvatar");
        const removeBtn = document.getElementById("accRemoveAvatarBtn");
        const removeInput = document.getElementById("accRemoveAvatarInput");
        const avatarError = document.getElementById("accAvatarError");
        let objectUrl = null;

        const revokeUrl = () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }
        };

        const showError = (msg) => {
            if (!avatarError) return;
            avatarError.textContent = msg;
            avatarError.hidden = !msg;
        };

        const renderPreviewImage = (src) => {
            [avatarPreview, sidebarAvatar].forEach((container) => {
                if (!container) return;
                const img = document.createElement("img");
                img.src = src;
                img.alt = "Pratinjau foto profil";
                container.replaceChildren(img);
            });
        };

        const renderPreviewInitial = () => {
            const initial = avatarPreview?.getAttribute("data-initial") || "A";
            [avatarPreview, sidebarAvatar].forEach((container) => {
                if (!container) return;
                const span = document.createElement("span");
                span.textContent = initial;
                container.replaceChildren(span);
            });
        };

        avatarInput?.addEventListener("change", () => {
            const file = avatarInput.files?.[0];
            showError("");
            if (!file) return;

            if (
                !["image/jpeg", "image/png", "image/webp"].includes(file.type)
            ) {
                showError("Format file harus JPG, PNG, atau WebP.");
                avatarInput.value = "";
                return;
            }

            if (file.size > 3 * 1024 * 1024) {
                showError("Ukuran foto maksimal 3 MB.");
                avatarInput.value = "";
                return;
            }

            revokeUrl();
            objectUrl = URL.createObjectURL(file);
            renderPreviewImage(objectUrl);

            if (removeInput) removeInput.value = "0";
            if (removeBtn) removeBtn.hidden = false;
        });

        removeBtn?.addEventListener("click", () => {
            revokeUrl();
            if (avatarInput) avatarInput.value = "";
            if (removeInput) removeInput.value = "1";
            showError("");
            renderPreviewInitial();
            removeBtn.hidden = true;
        });

        // --- Pengaturan Tema & Compact Mode ---
        const themeCards = document.querySelectorAll("[data-acc-set-theme]");
        const syncThemeCards = () => {
            const current =
                document.documentElement.getAttribute("data-theme") || "light";
            themeCards.forEach((card) => {
                card.classList.toggle(
                    "is-active",
                    card.getAttribute("data-acc-set-theme") === current,
                );
            });
        };

        themeCards.forEach((card) => {
            card.addEventListener("click", () => {
                const theme =
                    card.getAttribute("data-acc-set-theme") || "light";
                document.documentElement.setAttribute("data-theme", theme);
                try {
                    localStorage.setItem("theme", theme);
                } catch (_) {}
                syncThemeCards();
            });
        });

        syncThemeCards();

        const compactToggle = document.getElementById("accCompactToggle");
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

        // --- Cegah Double Submit ---
        document.querySelectorAll(".acc-form").forEach((form) => {
            form.addEventListener("submit", () => {
                const btn = form.querySelector('button[type="submit"]');
                if (!btn || btn.disabled) return;
                btn.disabled = true;
                btn.textContent = "Menyimpan…";
            });
        });

        window.addEventListener("beforeunload", revokeUrl, { once: true });
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAccountPage);
    } else {
        initAccountPage();
    }
})();
