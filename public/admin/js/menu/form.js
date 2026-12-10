(() => {
    const judhulInput = document.getElementById("mnfJudhul");
    const tandhaInput = document.getElementById("mnfTandha");
    const isPemisahCheckbox = document.getElementById("mnfIsPemisah");
    const tampilNgarepCheckbox = document.getElementById("mnfTampilNgarep");
    const uripCheckbox = document.querySelector(
        'input[type="checkbox"][name="urip"]',
    );
    const blocksTextarea = document.querySelector('textarea[name="blok_isi"]');
    const formEl = judhulInput?.closest("form");

    if (!judhulInput || !tandhaInput) return;

    const slugify = (text) =>
        String(text)
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .replace(/[^a-z0-9]+/g, "-")
            .replace(/^-+|-+$/g, "");

    // 1. Sinkronisasi Otomatis Judul -> Tandha / Slug (Readonly)
    const syncSlug = () => {
        const base = slugify(judhulInput.value);
        if (!base) {
            tandhaInput.value = "";
            return;
        }
        tandhaInput.value =
            isPemisahCheckbox && isPemisahCheckbox.checked
                ? `sep-${base}`
                : base;
    };

    judhulInput.addEventListener("input", syncSlug);
    judhulInput.addEventListener("change", syncSlug);

    if (judhulInput.value.trim() !== "" && tandhaInput.value.trim() === "") {
        syncSlug();
    }

    // 2. Penanganan Sakelar Pemisah Kategori (Khusus Form Menu Utama)
    const syncPemisahState = () => {
        if (!isPemisahCheckbox) return;
        const isSep = isPemisahCheckbox.checked;

        if (tampilNgarepCheckbox) {
            const row = tampilNgarepCheckbox.closest(".mnf-toggle-row");
            if (isSep) {
                tampilNgarepCheckbox.checked = false;
                tampilNgarepCheckbox.disabled = true;
                row?.classList.add("is-locked");
            } else {
                tampilNgarepCheckbox.disabled = false;
                row?.classList.remove("is-locked");
            }
        }

        syncSlug();
    };

    if (isPemisahCheckbox) {
        isPemisahCheckbox.addEventListener("change", syncPemisahState);
        syncPemisahState();
    }

    // 3. Indikator Visual Saat Sakelar Induk (Urip) Dimatikan
    const syncUripState = () => {
        if (!uripCheckbox) return;
        const active = uripCheckbox.checked;
        document
            .querySelectorAll(".mnf-toggle-row.is-pri, .mnf-toggle-row.is-ok")
            .forEach((row) => {
                if (!row.classList.contains("is-locked")) {
                    row.style.opacity = active ? "1" : "0.6";
                }
            });
    };

    if (uripCheckbox) {
        uripCheckbox.addEventListener("change", syncUripState);
        syncUripState();
    }

    // 4. Validasi Sintaks JSON Sebelum Submit (Jika Ada Textarea blok_isi)
    if (formEl && blocksTextarea) {
        formEl.addEventListener("submit", (e) => {
            const raw = blocksTextarea.value.trim();
            if (raw === "") return;

            try {
                const parsed = JSON.parse(raw);
                if (!Array.isArray(parsed)) {
                    throw new Error("Root JSON harus berupa array [ ... ].");
                }
                blocksTextarea.style.borderColor = "";
            } catch (err) {
                e.preventDefault();
                blocksTextarea.style.borderColor = "var(--err, #dc2626)";
                blocksTextarea.focus();
                alert(
                    "Format JSON pada Blok Konten Landing Page tidak valid:\n" +
                        err.message,
                );
            }
        });
    }
})();
