(() => {
    const initSettingsPage = () => {
        const html = document.documentElement;

        // --- Notifikasi (toast) ---
        const toast = document.getElementById("stgToast");
        const toastText = document.getElementById("stgToastText");
        let toastTimer = null;

        const notify = (message) => {
            if (!toast || !toastText) return;
            toastText.textContent = message;
            toast.hidden = false;
            window.clearTimeout(toastTimer);
            toastTimer = window.setTimeout(() => {
                toast.hidden = true;
            }, 2600);
        };

        // --- Helper penyimpanan preferensi non-tema (localStorage) ---
        const readPref = (key, fallback) => {
            try {
                return localStorage.getItem(key) ?? fallback;
            } catch (_) {
                return fallback;
            }
        };

        const writePref = (key, value) => {
            try {
                localStorage.setItem(key, value);
            } catch (_) {}
        };

        const removePrefs = (keys) => {
            try {
                keys.forEach((key) => localStorage.removeItem(key));
            } catch (_) {}
        };

        // --- Tema Warna (light | dark | system) ---
        // Seluruh logika penyimpanan & sinkronisasi ke akun ada di window.TBTheme (theme-boot.js)
        const themeCards = document.querySelectorAll("[data-stg-theme]");
        const themeLabels = {
            light: "Mode Terang diaktifkan.",
            dark: "Mode Gelap diaktifkan.",
            system: "Tema mengikuti pengaturan sistem.",
        };

        const markActiveTheme = (mode) => {
            themeCards.forEach((card) => {
                const active = card.dataset.stgTheme === mode;
                card.classList.toggle("is-active", active);
                card.setAttribute("aria-pressed", active ? "true" : "false");
            });
        };

        if (window.TBTheme) {
            markActiveTheme(window.TBTheme.mode());

            themeCards.forEach((card) => {
                card.addEventListener("click", () => {
                    const mode = card.dataset.stgTheme || "light";
                    window.TBTheme.apply(mode);
                    markActiveTheme(mode);
                    notify(themeLabels[mode] ?? themeLabels.light);
                });
            });

            // Tetap sinkron bila tema berubah dari tempat lain (tombol topbar, OS, dll.)
            window.addEventListener("tb:theme", (e) =>
                markActiveTheme(e.detail.mode),
            );
        }

        // --- Compact Mode ---
        const compactToggle = document.getElementById("stgCompactToggle");

        if (readPref("tb_compact", "0") === "1") {
            html.classList.add("is-compact");
            if (compactToggle) compactToggle.checked = true;
        }

        compactToggle?.addEventListener("change", () => {
            const enabled = compactToggle.checked;
            html.classList.toggle("is-compact", enabled);
            writePref("tb_compact", enabled ? "1" : "0");
            notify(
                enabled
                    ? "Tampilan ringkas diaktifkan."
                    : "Tampilan normal diaktifkan.",
            );
        });

        // --- Reduce Motion ---
        const motionToggle = document.getElementById("stgMotionToggle");

        if (readPref("tb_reduced_motion", "0") === "1") {
            html.classList.add("is-reduced-motion");
            if (motionToggle) motionToggle.checked = true;
        }

        motionToggle?.addEventListener("change", () => {
            const enabled = motionToggle.checked;
            html.classList.toggle("is-reduced-motion", enabled);
            writePref("tb_reduced_motion", enabled ? "1" : "0");
            notify(
                enabled
                    ? "Pengurangan animasi diaktifkan."
                    : "Animasi standar diaktifkan.",
            );
        });

        // --- Ukuran Teks ---
        const fontButtons = document.querySelectorAll("[data-stg-font]");

        const applyFontScale = (scale, silent = false) => {
            const isLarge = scale === "large";
            const current = isLarge ? "large" : "normal";

            html.classList.toggle("is-font-large", isLarge);
            writePref("tb_font_scale", current);

            fontButtons.forEach((btn) => {
                const active = btn.dataset.stgFont === current;
                btn.classList.toggle("is-active", active);
                btn.setAttribute("aria-pressed", active ? "true" : "false");
            });

            if (!silent) {
                notify(
                    isLarge
                        ? "Skala teks besar diterapkan."
                        : "Skala teks normal diterapkan.",
                );
            }
        };

        applyFontScale(readPref("tb_font_scale", "normal"), true);

        fontButtons.forEach((btn) => {
            btn.addEventListener("click", () => {
                applyFontScale(btn.dataset.stgFont || "normal");
            });
        });

        // --- Reset Semua Preferensi ---
        const resetBtn = document.getElementById("stgResetAllBtn");

        resetBtn?.addEventListener("click", () => {
            removePrefs(["tb_compact", "tb_reduced_motion", "tb_font_scale"]);

            if (compactToggle) compactToggle.checked = false;
            if (motionToggle) motionToggle.checked = false;
            html.classList.remove(
                "is-compact",
                "is-reduced-motion",
                "is-font-large",
            );

            window.TBTheme?.reset();
            applyFontScale("normal", true);
            notify("Semua pengaturan tampilan telah dikembalikan ke bawaan.");
        });
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initSettingsPage);
    } else {
        initSettingsPage();
    }
})();
