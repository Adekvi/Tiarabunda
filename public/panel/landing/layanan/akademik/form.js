(function () {
    const form = document.getElementById("akaForm");
    const jeneng = document.getElementById("jeneng");
    const tandha = document.getElementById("tandha");
    const kategori = document.getElementById("kategori");
    const katrangan = document.getElementById("katrangan");

    const prevJeneng = document.getElementById("prevJeneng");
    const prevSlug = document.getElementById("prevSlug");
    const prevKategori = document.getElementById("prevKategori");
    const prevKatrangan = document.getElementById("prevKatrangan");

    const toSlug = (text) => {
        return (text || "")
            .toString()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9\s-]/g, "")
            .replace(/[\s_-]+/g, "-")
            .replace(/^-+|-+$/g, "");
    };

    const syncSlugAndTitle = () => {
        if (!jeneng || !tandha) return;
        const val = jeneng.value.trim();
        const generated = toSlug(val);

        tandha.value = generated;
        if (prevJeneng) {
            prevJeneng.textContent = val || "Judul Dokumen Akademik";
        }
        if (prevSlug) {
            prevSlug.textContent =
                "/layanan/akademik/unduh/" + (generated || "slug-dokumen");
        }
    };

    if (jeneng && tandha) {
        jeneng.addEventListener("input", syncSlugAndTitle);
        syncSlugAndTitle();
    }

    if (kategori && prevKategori) {
        const syncKategori = () => {
            prevKategori.textContent = kategori.value.trim() || "Umum";
        };
        kategori.addEventListener("change", syncKategori);
        syncKategori();
    }

    if (katrangan && prevKatrangan) {
        katrangan.addEventListener("input", () => {
            prevKatrangan.textContent =
                katrangan.value.trim() ||
                "Keterangan singkat dokumen akan tampil di bagian ini.";
        });
    }

    /* ---------- Interaksi Dropzone Berkas Unduhan ---------- */
    const dropzone = document.getElementById("akaDropzone");
    const fileInput = document.getElementById("file");
    const dropIdle = document.getElementById("akaDropIdle");
    const dropSelected = document.getElementById("akaDropSelected");
    const selectedExt = document.getElementById("akaSelectedExt");
    const selectedName = document.getElementById("akaSelectedName");
    const selectedMeta = document.getElementById("akaSelectedMeta");
    const clearFileBtn = document.getElementById("akaClearFile");

    const MAX_BYTES = 10 * 1024 * 1024; // 10 MB

    const formatBytes = (bytes) => {
        if (bytes < 1024) return bytes + " B";
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + " KB";
        return (bytes / (1024 * 1024)).toFixed(2) + " MB";
    };

    const resetFileSelection = () => {
        if (!fileInput) return;
        fileInput.value = "";
        dropIdle?.classList.remove("is-hidden");
        dropSelected?.classList.add("is-hidden");
    };

    if (dropzone && fileInput) {
        ["dragenter", "dragover"].forEach((evt) => {
            dropzone.addEventListener(evt, (e) => {
                e.preventDefault();
                dropzone.classList.add("is-dragover");
            });
        });

        ["dragleave", "drop"].forEach((evt) => {
            dropzone.addEventListener(evt, () => {
                dropzone.classList.remove("is-dragover");
            });
        });

        fileInput.addEventListener("change", () => {
            const f = fileInput.files?.[0];
            if (!f) {
                resetFileSelection();
                return;
            }

            if (f.size > MAX_BYTES) {
                alert("Ukuran berkas melebihi batas maksimal 10 MB.");
                resetFileSelection();
                return;
            }

            const ext = (f.name.split(".").pop() || "FILE").toUpperCase();
            if (selectedExt) {
                selectedExt.textContent = ext;
                selectedExt.dataset.ext = ext;
            }
            if (selectedName) selectedName.textContent = f.name;
            if (selectedMeta) {
                selectedMeta.textContent = `${formatBytes(f.size)} · Siap diunggah`;
            }

            dropIdle?.classList.add("is-hidden");
            dropSelected?.classList.remove("is-hidden");
        });

        clearFileBtn?.addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            resetFileSelection();
        });
    }

    form?.addEventListener("submit", () => {
        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.textContent = "Menyimpan...";
        }
    });
})();
