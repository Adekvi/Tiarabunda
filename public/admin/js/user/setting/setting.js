(() => {
    const initSettingsPage = () => {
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

        // --- Tema Warna (light | dark | system) ---
        const themeCards = document.querySelectorAll("[data-stg-theme]");
        const mediaDark = window.matchMedia("(prefers-color-scheme: dark)");

        const resolveEffectiveTheme = (mode) => {
            if (mode === "system") {
                return mediaDark.matches ? "dark" : "light";
            }
            return mode === "dark" ? "dark" : "light";
        };

        const applyThemeMode = (mode, silent = false) => {
            const validMode = ["light", "dark", "system"].includes(mode)
                ? mode
                : "light";
            const effective = resolveEffectiveTheme(validMode);

            document.documentElement.setAttribute("data-theme", effective);
            try {
                localStorage.setItem("tb_theme_mode", validMode);
                localStorage.setItem("theme", effective);
            } catch (_) {}

            themeCards.forEach((card) => {
                card.classList.toggle(
                    "is-active",
                    card.getAttribute("data-stg-theme") === validMode,
                );
            });

            if (!silent) {
                const labels = {
                    light: "Mode Terang diaktifkan.",
                    dark: "Mode Gelap diaktifkan.",
                    system: "Tema mengikuti pengaturan sistem.",
                };
                notify(labels[validMode]);
            }
        };

        let savedMode = "light";
        try {
            savedMode =
                localStorage.getItem("tb_theme_mode") ||
                document.documentElement.getAttribute("data-theme") ||
                "light";
        } catch (_) {}

        applyThemeMode(savedMode, true);

        themeCards.forEach((card) => {
            card.addEventListener("click", () => {
                const mode = card.getAttribute("data-stg-theme") || "light";
                applyThemeMode(mode);
            });
        });

        mediaDark.addEventListener("change", () => {
            try {
                if (localStorage.getItem("tb_theme_mode") === "system") {
                    applyThemeMode("system", true);
                }
            } catch (_) {}
        });

        // --- Compact Mode ---
        const compactToggle = document.getElementById("stgCompactToggle");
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
            notify(
                enabled
                    ? "Tampilan ringkas diaktifkan."
                    : "Tampilan normal diaktifkan.",
            );
        });

        // --- Reduce Motion ---
        const motionToggle = document.getElementById("stgMotionToggle");
        try {
            if (localStorage.getItem("tb_reduced_motion") === "1") {
                document.documentElement.classList.add("is-reduced-motion");
                if (motionToggle) motionToggle.checked = true;
            }
        } catch (_) {}

        motionToggle?.addEventListener("change", () => {
            const enabled = motionToggle.checked;
            document.documentElement.classList.toggle(
                "is-reduced-motion",
                enabled,
            );
            try {
                localStorage.setItem("tb_reduced_motion", enabled ? "1" : "0");
            } catch (_) {}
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
            document.documentElement.classList.toggle("is-font-large", isLarge);
            try {
                localStorage.setItem(
                    "tb_font_scale",
                    isLarge ? "large" : "normal",
                );
            } catch (_) {}

            fontButtons.forEach((btn) => {
                btn.classList.toggle(
                    "is-active",
                    btn.getAttribute("data-stg-font") ===
                        (isLarge ? "large" : "normal"),
                );
            });

            if (!silent) {
                notify(
                    isLarge
                        ? "Skala teks besar diterapkan."
                        : "Skala teks normal diterapkan.",
                );
            }
        };

        let savedFont = "normal";
        try {
            savedFont = localStorage.getItem("tb_font_scale") || "normal";
        } catch (_) {}
        applyFontScale(savedFont, true);

        fontButtons.forEach((btn) => {
            btn.addEventListener("click", () => {
                const scale = btn.getAttribute("data-stg-font") || "normal";
                applyFontScale(scale);
            });
        });

        // --- Reset Semua Preferensi ---
        const resetBtn = document.getElementById("stgResetAllBtn");
        resetBtn?.addEventListener("click", () => {
            try {
                [
                    "tb_theme_mode",
                    "theme",
                    "tb_compact",
                    "tb_reduced_motion",
                    "tb_font_scale",
                ].forEach((key) => localStorage.removeItem(key));
            } catch (_) {}

            if (compactToggle) compactToggle.checked = false;
            if (motionToggle) motionToggle.checked = false;
            document.documentElement.classList.remove(
                "is-compact",
                "is-reduced-motion",
                "is-font-large",
            );

            applyThemeMode("light", true);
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
