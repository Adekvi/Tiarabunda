(function () {
    const form = document.getElementById("kjsForm");
    const jeneng = document.getElementById("jeneng");
    const tandha = document.getElementById("tandha");
    const kategori = document.getElementById("kategori");
    const katrangan = document.getElementById("katrangan");
    const lblJeneng = document.getElementById("lblJeneng");

    const prevJeneng = document.getElementById("prevJeneng");
    const prevKategori = document.getElementById("prevKategori");
    const prevKatrangan = document.getElementById("prevKatrangan");
    const prevJenis = document.getElementById("prevJenis");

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

    const formatBytes = (bytes) => {
        if (bytes < 1024) return bytes + " B";
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + " KB";
        return (bytes / (1024 * 1024)).toFixed(2) + " MB";
    };

    /* ---------- Slug Otomatis Realtime dari Nama / Judul ---------- */
    const syncTitleAndSlug = () => {
        if (!jeneng || !tandha) return;
        const val = jeneng.value.trim();
        tandha.value = toSlug(val);

        if (prevJeneng) {
            prevJeneng.textContent = val || "Nama Mitra / Judul Penawaran";
        }
    };

    if (jeneng && tandha) {
        jeneng.addEventListener("input", syncTitleAndSlug);
        syncTitleAndSlug();
    }

    /* ---------- Switch Jenis Entri ---------- */
    document.querySelectorAll('input[name="jenis"]').forEach(function (radio) {
        radio.addEventListener("change", function () {
            const isPenawaran = radio.value === "penawaran";
            if (lblJeneng) {
                lblJeneng.innerHTML =
                    (isPenawaran
                        ? "Judul Program / Penawaran Kerjasama"
                        : "Nama Instansi / Perusahaan Mitra") +
                    ' <span style="color: var(--err);">*</span>';
            }
            if (prevJenis) {
                prevJenis.textContent = isPenawaran
                    ? "Penawaran Kerjasama"
                    : "Mitra Instansi";
                prevJenis.className =
                    "kjs-badge " + (isPenawaran ? "penawaran" : "mitra");
            }
        });
    });

    /* ---------- Select Kategori ---------- */
    if (kategori && prevKategori) {
        const syncKategori = () => {
            prevKategori.textContent =
                kategori.value.trim() || "Industri & Perusahaan";
        };
        kategori.addEventListener("change", syncKategori);
        syncKategori();
    }

    if (katrangan && prevKatrangan) {
        katrangan.addEventListener("input", function () {
            prevKatrangan.textContent =
                katrangan.value.trim() ||
                "Deskripsi ruang lingkup kerjasama akan tampil di sini.";
        });
    }

    /* ---------- Dropzone Logo Instansi ---------- */
    const logoZone = document.getElementById("kjsLogoDropzone");
    const logoInput = document.getElementById("logo");
    const logoThumb = document.getElementById("kjsLogoThumb");
    const logoImg = document.getElementById("kjsLogoImg");
    const logoIco = logoThumb?.querySelector(".kjs-logo-preview__ico");
    const logoTitle = document.getElementById("kjsLogoTitle");
    const logoMeta = document.getElementById("kjsLogoMeta");
    const logoBtn = document.getElementById("kjsLogoBtn");
    const logoClear = document.getElementById("kjsLogoClear");

    const MAX_LOGO = 2 * 1024 * 1024; // 2 MB

    const bindDragEffects = (zone) => {
        if (!zone) return;
        ["dragenter", "dragover"].forEach((evt) => {
            zone.addEventListener(evt, (e) => {
                e.preventDefault();
                zone.classList.add("is-dragover");
            });
        });
        ["dragleave", "drop"].forEach((evt) => {
            zone.addEventListener(evt, () => {
                zone.classList.remove("is-dragover");
            });
        });
    };

    if (logoZone && logoInput) {
        bindDragEffects(logoZone);
        const initialLogo = logoZone.dataset.initialSrc || "";
        let logoBlobUrl = null;

        const resetLogo = () => {
            logoInput.value = "";
            if (logoBlobUrl) {
                URL.revokeObjectURL(logoBlobUrl);
                logoBlobUrl = null;
            }
            logoClear?.classList.add("is-hidden");

            if (initialLogo) {
                if (logoImg) {
                    logoImg.src = initialLogo;
                    logoImg.classList.remove("is-hidden");
                }
                logoIco?.classList.add("is-hidden");
                if (logoTitle)
                    logoTitle.textContent = "Logo instansi terpasang";
                if (logoMeta)
                    logoMeta.textContent =
                        "Pilih gambar baru untuk mengganti logo · JPG, PNG, WEBP, SVG (Maks. 2 MB)";
                if (logoBtn) logoBtn.textContent = "Ganti Logo";
            } else {
                if (logoImg) {
                    logoImg.removeAttribute("src");
                    logoImg.classList.add("is-hidden");
                }
                logoIco?.classList.remove("is-hidden");
                if (logoTitle)
                    logoTitle.textContent =
                        "Klik atau seret logo instansi ke sini";
                if (logoMeta)
                    logoMeta.textContent =
                        "Format JPG, PNG, WEBP, atau SVG · Maksimal 2 MB";
                if (logoBtn) logoBtn.textContent = "Pilih Logo";
            }
        };

        logoInput.addEventListener("change", () => {
            const f = logoInput.files?.[0];
            if (!f) {
                resetLogo();
                return;
            }

            if (f.size > MAX_LOGO) {
                alert("Ukuran logo melebihi batas maksimal 2 MB.");
                resetLogo();
                return;
            }

            if (logoBlobUrl) URL.revokeObjectURL(logoBlobUrl);
            logoBlobUrl = URL.createObjectURL(f);

            if (logoImg) {
                logoImg.src = logoBlobUrl;
                logoImg.classList.remove("is-hidden");
            }
            logoIco?.classList.add("is-hidden");
            if (logoTitle) logoTitle.textContent = f.name;
            if (logoMeta)
                logoMeta.textContent = `${formatBytes(f.size)} · Siap diunggah`;
            if (logoBtn) logoBtn.textContent = "Ganti Logo";
            logoClear?.classList.remove("is-hidden");
        });

        logoClear?.addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            resetLogo();
        });

        if (initialLogo) {
            logoIco?.classList.add("is-hidden");
        }
    }

    /* ---------- Dropzone Berkas Proposal / MoU ---------- */
    const fileZone = document.getElementById("kjsFileDropzone");
    const fileInput = document.getElementById("file");
    const fileIdle = document.getElementById("kjsFileIdle");
    const fileSelected = document.getElementById("kjsFileSelected");
    const selectedExt = document.getElementById("kjsSelectedExt");
    const selectedName = document.getElementById("kjsSelectedName");
    const selectedMeta = document.getElementById("kjsSelectedMeta");
    const fileClear = document.getElementById("kjsFileClear");

    const MAX_FILE = 10 * 1024 * 1024; // 10 MB

    const resetFile = () => {
        if (!fileInput) return;
        fileInput.value = "";
        fileIdle?.classList.remove("is-hidden");
        fileSelected?.classList.add("is-hidden");
    };

    if (fileZone && fileInput) {
        bindDragEffects(fileZone);

        fileInput.addEventListener("change", () => {
            const f = fileInput.files?.[0];
            if (!f) {
                resetFile();
                return;
            }

            if (f.size > MAX_FILE) {
                alert("Ukuran berkas melebihi batas maksimal 10 MB.");
                resetFile();
                return;
            }

            const ext = (f.name.split(".").pop() || "FILE").toUpperCase();
            if (selectedExt) {
                selectedExt.textContent = ext;
                selectedExt.dataset.ext = ext;
            }
            if (selectedName) selectedName.textContent = f.name;
            if (selectedMeta)
                selectedMeta.textContent = `${formatBytes(f.size)} · Siap diunggah`;

            fileIdle?.classList.add("is-hidden");
            fileSelected?.classList.remove("is-hidden");
        });

        fileClear?.addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            resetFile();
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
