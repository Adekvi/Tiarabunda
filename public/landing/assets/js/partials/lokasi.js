window.SiteApp?.register("lokasi", () => {
    const root = document.querySelector("[data-lokasi-root]");
    if (!root) return;

    const jsonEl = root.querySelector("[data-lokasi-json]");
    const list = jsonEl ? JSON.parse(jsonEl.textContent || "[]") : [];
    if (!list.length) return;

    const tabs = root.querySelectorAll("[data-lokasi-tab]");
    const detailPanel = root.querySelector(".lokasi-detail");
    const coordEl = root.querySelector("[data-stage-coord]");
    const badgeEl = root.querySelector("[data-stage-badge]");
    const namaEl = root.querySelector("[data-stage-nama]");
    const descEl = root.querySelector("[data-stage-desc]");
    const chipsEl = root.querySelector("[data-stage-chips]");
    const alamatEl = root.querySelector("[data-stage-alamat]");
    const jamEl = root.querySelector("[data-stage-jam]");
    const telpEl = root.querySelector("[data-stage-telp]");
    const urlEl = root.querySelector("[data-stage-url]");
    const copyBtn = root.querySelector("[data-copy-alamat]");
    const copyLbl = root.querySelector("[data-copy-label]");
    const mapNameEl = root.querySelector("[data-map-name]");
    const iframeEl = root.querySelector("[data-stage-iframe]");

    function selectCampus(index) {
        const item = list[index];
        if (!item) return;

        tabs.forEach((btn) => {
            const isMatch =
                Number(btn.getAttribute("data-lokasi-tab")) === index;
            btn.classList.toggle("is-active", isMatch);
            btn.setAttribute("aria-selected", isMatch ? "true" : "false");
        });

        detailPanel?.classList.add("is-switching");
        window.setTimeout(() => {
            if (coordEl) coordEl.textContent = item.koordinat;
            if (badgeEl) badgeEl.textContent = item.badge;
            if (namaEl) namaEl.textContent = item.nama;
            if (descEl) descEl.innerHTML = item.deskripsi;
            if (alamatEl) alamatEl.textContent = item.alamat;
            if (jamEl) jamEl.textContent = item.jam;
            if (telpEl) telpEl.textContent = item.telepon;
            if (urlEl) urlEl.href = item.map_url;
            if (copyBtn) copyBtn.setAttribute("data-copy-alamat", item.alamat);
            if (mapNameEl) mapNameEl.textContent = item.nama;

            if (iframeEl && item.map_embed && iframeEl.src !== item.map_embed) {
                iframeEl.setAttribute("credentialless", "");
                iframeEl.src = item.map_embed;
            }

            if (chipsEl && Array.isArray(item.unggulan)) {
                chipsEl.innerHTML = item.unggulan
                    .map((c) => `<span class="lokasi-chip">${c}</span>`)
                    .join("");
            }

            detailPanel?.classList.remove("is-switching");
        }, 140);
    }

    tabs.forEach((btn) => {
        btn.addEventListener("click", () => {
            const idx = Number(btn.getAttribute("data-lokasi-tab") || "0");
            selectCampus(idx);
        });
    });

    copyBtn?.addEventListener("click", async () => {
        const text = copyBtn.getAttribute("data-copy-alamat") || "";
        if (!text) return;
        try {
            await navigator.clipboard.writeText(text);
            copyBtn.classList.add("is-copied");
            if (copyLbl) copyLbl.textContent = "Alamat Tersalin";
            window.setTimeout(() => {
                copyBtn.classList.remove("is-copied");
                if (copyLbl) copyLbl.textContent = "Salin Alamat";
            }, 2000);
        } catch (_) {
            // Abaikan jika clipboard diblokir browser
        }
    });
});
