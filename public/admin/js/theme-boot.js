(() => {
    const html = document.documentElement;
    const mediaDark = window.matchMedia?.("(prefers-color-scheme: dark)");
    const MODES = ["light", "dark", "system"];
    const MAX_AGE = 31536000;
    const SYNC_DELAY = 400;

    const readCookie = (name) => {
        const m = document.cookie.match(
            new RegExp(`(?:^|;\\s*)${name}=([^;]*)`),
        );
        return m ? decodeURIComponent(m[1]) : null;
    };

    const writeCookie = (name, value) => {
        const secure = location.protocol === "https:" ? "; Secure" : "";
        document.cookie = `${name}=${value}; path=/; max-age=${MAX_AGE}; SameSite=Lax${secure}`;
    };

    // Pilihan yang pernah disimpan di perangkat ini (null = belum pernah memilih)
    const readStored = () => {
        let mode = null;
        try {
            mode = localStorage.getItem("tb_theme_mode");
        } catch (_) {}
        if (MODES.includes(mode)) return mode;
        mode = readCookie("tb_theme_mode");
        return MODES.includes(mode) ? mode : null;
    };

    const readServer = () => {
        const mode = html.dataset.serverThemeMode;
        return MODES.includes(mode) ? mode : null;
    };

    const resolve = (mode) =>
        mode === "system" ? (mediaDark?.matches ? "dark" : "light") : mode;

    const persist = (mode, effective) => {
        try {
            localStorage.setItem("tb_theme_mode", mode);
            localStorage.setItem("tb_theme", effective);
        } catch (_) {}
        writeCookie("tb_theme_mode", mode);
        writeCookie("tb_theme", effective);
    };

    // --- Sinkronisasi ke akun (debounce, request lama dibatalkan) ---
    let syncTimer = null;
    let syncCtrl = null;
    let pendingMode = null;

    const flushSync = () => {
        const mode = pendingMode;
        const url = document.querySelector(
            'meta[name="theme-endpoint"]',
        )?.content;
        const token = document.querySelector(
            'meta[name="csrf-token"]',
        )?.content;
        pendingMode = null;
        if (!mode || !url || !token) return;

        syncCtrl?.abort();
        syncCtrl = new AbortController();
        fetch(url, {
            method: "PATCH",
            credentials: "same-origin",
            keepalive: true,
            signal: syncCtrl.signal,
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": token,
            },
            body: JSON.stringify({ mode }),
        }).catch(() => {});
    };

    const queueSync = (mode) => {
        pendingMode = mode;
        window.clearTimeout(syncTimer);
        syncTimer = window.setTimeout(flushSync, SYNC_DELAY);
    };

    window.addEventListener("pagehide", () => {
        if (pendingMode) flushSync();
    });

    // sync  : kirim ke akun
    // store : tulis ke localStorage + cookie (false untuk default yang bukan pilihan user)
    const apply = (mode, { sync = true, store = true } = {}) => {
        const valid = MODES.includes(mode) ? mode : "light";
        const effective = resolve(valid);

        html.setAttribute("data-theme", effective);
        html.dataset.themeMode = valid;
        document
            .getElementById("metaThemeColor")
            ?.setAttribute(
                "content",
                effective === "dark" ? "#0e1420" : "#1f5fbf",
            );

        if (store) persist(valid, effective);
        if (sync) queueSync(valid);

        window.dispatchEvent(
            new CustomEvent("tb:theme", { detail: { mode: valid, effective } }),
        );
        return effective;
    };

    window.TBTheme = {
        apply,
        mode: () => html.dataset.themeMode || "light",
        toggle: () => apply(html.dataset.theme === "dark" ? "light" : "dark"),
        reset: () => apply("light"),
    };

    // --- Boot ---
    // Prioritas: pilihan di perangkat -> pilihan di akun -> terang (tidak disimpan)
    const stored = readStored();
    const server = readServer();
    const boot = stored ?? server;

    apply(boot ?? "light", { sync: false, store: boot !== null });

    // Pilihan perangkat berbeda dari akun (mis. pilihan sebelum fitur ini ada): selaraskan sekali
    if (stored && stored !== server) queueSync(stored);

    // Mode "system": ikuti perubahan tema OS
    mediaDark?.addEventListener("change", () => {
        if (html.dataset.themeMode === "system") {
            apply("system", { sync: false });
        }
    });

    try {
        if (localStorage.getItem("tb_compact") === "1")
            html.classList.add("is-compact");
        if (localStorage.getItem("tb_reduced_motion") === "1")
            html.classList.add("is-reduced-motion");
        if (localStorage.getItem("tb_font_scale") === "large")
            html.classList.add("is-font-large");
    } catch (_) {}
})();
