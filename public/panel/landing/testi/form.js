(function () {
    function initTestimoniForm() {
        const app = document.getElementById("testimoniFormApp");
        if (!app || app.dataset.initialized === "1") return;
        app.dataset.initialized = "1";

        const existingFoto = app.getAttribute("data-existing-foto") || "";
        const defaultInisial =
            app.getAttribute("data-existing-inisial") || "TB";

        // ============================================================
        // 1. LIVE PREVIEW KARTU & HITUNG KARAKTER
        // ============================================================
        const namaInput = document.getElementById("nama");
        const peranInput = document.getElementById("peran");
        const angkatanInput = document.getElementById("angkatan");
        const instansiInput = document.getElementById("instansi");
        const sorotanInput = document.getElementById("sorotan");
        const ratingSelect = document.getElementById("rating");
        const kutipanInput = document.getElementById("kutipan");

        const prevNama = document.getElementById("prevNama");
        const prevPeran = document.getElementById("prevPeran");
        const prevAngkatan = document.getElementById("prevAngkatan");
        const prevInstansi = document.getElementById("prevInstansi");
        const prevSorotan = document.getElementById("prevSorotan");
        const prevStars = document.getElementById("prevStars");
        const prevKutipan = document.getElementById("prevKutipan");
        const counterEl = document.getElementById("tstKutipanCounter");
        const placeholderEl = document.getElementById(
            "placeholderFotoTestimoni",
        );

        function computeInitials(name) {
            const clean = (name || "")
                .replace(/^(Ns\.|Dr\.|Prof\.|Apt\.|Bdn\.)\s+/i, "")
                .replace(/,\s*[A-Za-z.]+$/g, "")
                .trim();
            if (!clean) return defaultInisial;
            const parts = clean.split(/\s+/).filter(Boolean);
            if (parts.length === 1) return parts[0].slice(0, 2).toUpperCase();
            return (parts[0][0] + parts[1][0]).toUpperCase();
        }

        function syncPreview() {
            if (prevNama)
                prevNama.textContent =
                    namaInput?.value.trim() || "Nama Mahasiswa / Alumni";
            if (prevPeran)
                prevPeran.textContent =
                    peranInput?.value.trim() || "Program Studi";
            if (prevAngkatan)
                prevAngkatan.textContent =
                    angkatanInput?.value.trim() || "Lulusan 2024";
            if (prevInstansi)
                prevInstansi.textContent = instansiInput?.value.trim() || "";
            if (prevSorotan)
                prevSorotan.textContent =
                    sorotanInput?.value.trim() ||
                    "Pengalaman Akademik & Praktik";
            if (prevStars && ratingSelect) {
                const count = Math.max(
                    1,
                    Math.min(5, Number(ratingSelect.value) || 5),
                );
                prevStars.textContent =
                    "★".repeat(count) + "☆".repeat(5 - count);
            }
            if (prevKutipan && kutipanInput) {
                const val = kutipanInput.value.trim();
                prevKutipan.textContent = val
                    ? `“${val}”`
                    : "“Kutipan testimoni akan tampil di sini...”";
            }
            if (counterEl && kutipanInput) {
                counterEl.textContent = `${kutipanInput.value.length} / 2000 karakter`;
            }
            if (placeholderEl) {
                placeholderEl.textContent = computeInitials(
                    namaInput?.value || "",
                );
            }
        }

        [
            namaInput,
            peranInput,
            angkatanInput,
            instansiInput,
            sorotanInput,
            ratingSelect,
            kutipanInput,
        ].forEach((el) => {
            el?.addEventListener("input", syncPreview);
            el?.addEventListener("change", syncPreview);
        });
        syncPreview();

        // ============================================================
        // 2. TOGGLE STATUS PUBLIKASI
        // ============================================================
        const uripToggle = document.getElementById("uripToggle");
        const toggleCard = document.getElementById("tstToggleCard");
        const pubPill = document.getElementById("tstPubStatusPill");
        const pubDesc = document.getElementById("tstPubStatusDesc");

        function syncPublishToggle() {
            if (!uripToggle) return;
            const active = uripToggle.checked;

            toggleCard?.classList.toggle("is-checked", active);
            if (pubPill) {
                pubPill.textContent = active
                    ? "Aktif Tayang"
                    : "Draft / Nonaktif";
                pubPill.classList.toggle("is-on", active);
                pubPill.classList.toggle("is-off", !active);
            }
            if (pubDesc) {
                pubDesc.textContent = active
                    ? "Testimoni akan langsung tampil di bagian #testimoni beranda."
                    : "Testimoni disimpan sebagai draf dan tidak ditampilkan di beranda.";
            }
        }

        uripToggle?.addEventListener("change", syncPublishToggle);
        syncPublishToggle();

        // ============================================================
        // 3. UNGGAH FOTO (DRAG & DROP + KLIK LABEL + AUTO WEBP 400x400)
        // ============================================================
        const dropzone = document.getElementById("tstDropzone");
        const fileInput = document.getElementById("inputFotoTestimoni");
        const previewImg = document.getElementById("previewFotoTestimoni");
        const fileMetaBox = document.getElementById("tstFileMetaBox");
        const fileBadge = document.getElementById("tstFileSourceBadge");
        const fileNameText = document.getElementById("tstFileNameText");
        const fileSizeText = document.getElementById("tstFileSizeText");
        const clearFotoBtn = document.getElementById("tstClearFotoBtn");
        const hapusFotoCheck = document.getElementById("hapusFotoCheck");

        let activeObjectUrl = null;

        function formatBytes(bytes) {
            if (!bytes) return "0 KB";
            const kb = bytes / 1024;
            return kb >= 1024
                ? `${(kb / 1024).toFixed(2)} MB`
                : `${Math.round(kb)} KB`;
        }

        function setAvatarPreview(src) {
            if (!previewImg || !placeholderEl) return;
            if (src) {
                previewImg.src = src;
                previewImg.hidden = false;
                placeholderEl.hidden = true;
            } else {
                previewImg.src = "";
                previewImg.hidden = true;
                placeholderEl.hidden = false;
            }
        }

        function assignFileToInput(file) {
            if (!fileInput || typeof DataTransfer === "undefined") return;
            const dt = new DataTransfer();
            dt.items.add(file);
            fileInput.files = dt.files;
        }

        function convertImageToSquareWebp(file, size = 400) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onerror = () => reject(new Error("Gagal membaca file"));
                reader.onload = () => {
                    const img = new Image();
                    img.onerror = () =>
                        reject(new Error("Format gambar tidak valid"));
                    img.onload = () => {
                        const canvas = document.createElement("canvas");
                        canvas.width = size;
                        canvas.height = size;
                        const ctx = canvas.getContext("2d");
                        if (!ctx) {
                            resolve(file);
                            return;
                        }

                        const minSide = Math.min(img.width, img.height);
                        const sx = (img.width - minSide) / 2;
                        const sy = (img.height - minSide) / 2;

                        ctx.drawImage(
                            img,
                            sx,
                            sy,
                            minSide,
                            minSide,
                            0,
                            0,
                            size,
                            size,
                        );

                        canvas.toBlob(
                            (blob) => {
                                if (!blob) {
                                    resolve(file);
                                    return;
                                }
                                const baseName = file.name.replace(
                                    /\.[^.]+$/,
                                    "",
                                );
                                const webpFile = new File(
                                    [blob],
                                    `${baseName}.webp`,
                                    {
                                        type: "image/webp",
                                        lastModified: Date.now(),
                                    },
                                );
                                resolve(webpFile);
                            },
                            "image/webp",
                            0.88,
                        );
                    };
                    img.src = reader.result;
                };
                reader.readAsDataURL(file);
            });
        }

        async function handleSelectedFile(rawFile, sourceLabel = "Auto-WebP") {
            if (!rawFile) return;

            const allowed = ["image/jpeg", "image/png", "image/webp"];
            if (!allowed.includes(rawFile.type)) {
                alert("Format file harus JPG, PNG, atau WEBP.");
                return;
            }

            try {
                const processedFile = await convertImageToSquareWebp(
                    rawFile,
                    400,
                );
                assignFileToInput(processedFile);

                if (activeObjectUrl) URL.revokeObjectURL(activeObjectUrl);
                activeObjectUrl = URL.createObjectURL(processedFile);
                setAvatarPreview(activeObjectUrl);

                if (hapusFotoCheck) hapusFotoCheck.checked = false;
                if (fileBadge) fileBadge.textContent = sourceLabel;
                if (fileNameText) fileNameText.textContent = processedFile.name;
                if (fileSizeText)
                    fileSizeText.textContent = `400×400px • ${formatBytes(processedFile.size)}`;
                if (fileMetaBox) fileMetaBox.hidden = false;
            } catch (err) {
                console.error(err);
                alert(
                    "Gagal memproses gambar. Silakan pilih file gambar lain.",
                );
            }
        }

        dropzone?.addEventListener("keydown", (e) => {
            if (e.key === "Enter" || e.key === " ") {
                e.preventDefault();
                fileInput?.click();
            }
        });

        fileInput?.addEventListener("change", () => {
            const file = fileInput.files?.[0];
            if (file) {
                clearStudioSelection();
                handleSelectedFile(file, "Auto-WebP");
            }
        });

        ["dragenter", "dragover"].forEach((evt) => {
            dropzone?.addEventListener(evt, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add("is-dragover");
            });
        });

        ["dragleave", "drop"].forEach((evt) => {
            dropzone?.addEventListener(evt, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove("is-dragover");
            });
        });

        dropzone?.addEventListener("drop", (e) => {
            const file = e.dataTransfer?.files?.[0];
            if (file) {
                clearStudioSelection();
                handleSelectedFile(file, "Auto-WebP");
            }
        });

        clearFotoBtn?.addEventListener("click", () => {
            if (fileInput) fileInput.value = "";
            if (activeObjectUrl) {
                URL.revokeObjectURL(activeObjectUrl);
                activeObjectUrl = null;
            }
            if (fileMetaBox) fileMetaBox.hidden = true;
            clearStudioSelection();

            if (hapusFotoCheck?.checked) {
                setAvatarPreview("");
            } else {
                setAvatarPreview(existingFoto);
            }
        });

        hapusFotoCheck?.addEventListener("change", () => {
            if (hapusFotoCheck.checked) {
                if (fileInput) fileInput.value = "";
                if (fileMetaBox) fileMetaBox.hidden = true;
                clearStudioSelection();
                setAvatarPreview("");
            } else {
                setAvatarPreview(existingFoto);
            }
        });

        // ============================================================
        // 4. TABS MEDIA & STUDIO AVATAR ILUSTRASI
        // ============================================================
        const tabBtns = document.querySelectorAll("[data-tst-tab]");
        const paneUpload = document.getElementById("tstPaneUpload");
        const paneStudio = document.getElementById("tstPaneStudio");

        tabBtns.forEach((btn) => {
            btn.addEventListener("click", () => {
                const target = btn.getAttribute("data-tst-tab");
                tabBtns.forEach((b) =>
                    b.classList.toggle("is-active", b === btn),
                );
                if (paneUpload) paneUpload.hidden = target !== "upload";
                if (paneStudio) paneStudio.hidden = target !== "studio";
            });
        });

        const palettes = {
            navy: { bg: "#173b66", ring: "#60a5fa", accent: "#fde68a" },
            amber: { bg: "#92400e", ring: "#fbbf24", accent: "#fef3c7" },
            emerald: { bg: "#065f46", ring: "#34d399", accent: "#d1fae5" },
            indigo: { bg: "#3730a3", ring: "#818cf8", accent: "#e0e7ff" },
        };

        const avatarPresets = [
            {
                id: "hijab-nurse",
                label: "Mahasiswi Hijab",
                hijab: true,
                glasses: false,
            },
            {
                id: "male-grad",
                label: "Alumni Putra",
                hijab: false,
                glasses: false,
            },
            {
                id: "female-glasses",
                label: "Mahasiswi Kacamata",
                hijab: false,
                glasses: true,
            },
            {
                id: "hijab-glasses",
                label: "Alumni Hijab",
                hijab: true,
                glasses: true,
            },
        ];

        let currentPalette = "navy";
        let selectedPresetId = null;

        const studioGrid = document.getElementById("tstStudioGrid");
        const swatches = document.querySelectorAll(
            "#tstPaletteSwatches .lok-swatch",
        );

        function clearStudioSelection() {
            selectedPresetId = null;
            studioGrid
                ?.querySelectorAll(".tst-studio-item")
                .forEach((el) => el.classList.remove("is-selected"));
        }

        function buildAvatarSvg(preset, palKey) {
            const p = palettes[palKey] || palettes.navy;
            const hijabPath = preset.hijab
                ? `<path d="M115 185c0-52 38-90 85-90s85 38 85 90v75H115v-75z" fill="${p.accent}" opacity="0.95"/>`
                : `<path d="M132 162c0-42 30-72 68-72s68 30 68 72v26H132v-26z" fill="#1e293b"/>`;
            const glassesSvg = preset.glasses
                ? `<g stroke="#0f172a" stroke-width="4" fill="rgba(255,255,255,0.25)">
                    <rect x="156" y="168" width="36" height="24" rx="7"/>
                    <rect x="208" y="168" width="36" height="24" rx="7"/>
                    <line x1="192" y1="179" x2="208" y2="179"/>
                   </g>`
                : "";

            return `<svg xmlns="http://www.w3.org/2000/svg" width="400" height="400" viewBox="0 0 400 400">
                <defs>
                    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0%" stop-color="${p.bg}"/>
                        <stop offset="100%" stop-color="#0f2744"/>
                    </linearGradient>
                </defs>
                <rect width="400" height="400" fill="url(#bg)"/>
                <circle cx="200" cy="200" r="176" fill="none" stroke="${p.ring}" stroke-width="4" opacity="0.35"/>
                <path d="M92 380c12-68 56-102 108-102s96 34 108 102" fill="${p.ring}"/>
                ${hijabPath}
                <circle cx="200" cy="176" r="54" fill="#fed7aa"/>
                <circle cx="182" cy="178" r="5" fill="#0f172a"/>
                <circle cx="218" cy="178" r="5" fill="#0f172a"/>
                <path d="M186 202c8 9 20 9 28 0" fill="none" stroke="#9a3412" stroke-width="4" stroke-linecap="round"/>
                ${glassesSvg}
            </svg>`;
        }

        function svgToWebpFile(svgText, filename) {
            return new Promise((resolve) => {
                const svgBlob = new Blob([svgText], {
                    type: "image/svg+xml;charset=utf-8",
                });
                const url = URL.createObjectURL(svgBlob);
                const img = new Image();
                img.onload = () => {
                    const canvas = document.createElement("canvas");
                    canvas.width = 400;
                    canvas.height = 400;
                    const ctx = canvas.getContext("2d");
                    ctx?.drawImage(img, 0, 0, 400, 400);
                    URL.revokeObjectURL(url);

                    canvas.toBlob(
                        (blob) => {
                            const file = new File([blob || svgBlob], filename, {
                                type: blob ? "image/webp" : "image/svg+xml",
                                lastModified: Date.now(),
                            });
                            resolve(file);
                        },
                        "image/webp",
                        0.9,
                    );
                };
                img.src = url;
            });
        }

        function renderStudioGrid() {
            if (!studioGrid) return;
            studioGrid.innerHTML = "";

            avatarPresets.forEach((preset) => {
                const svgText = buildAvatarSvg(preset, currentPalette);
                const dataUri =
                    "data:image/svg+xml;utf8," + encodeURIComponent(svgText);

                const btn = document.createElement("button");
                btn.type = "button";
                btn.className =
                    "tst-studio-item" +
                    (selectedPresetId === preset.id ? " is-selected" : "");
                btn.title = preset.label;
                btn.innerHTML = `<img src="${dataUri}" alt="${preset.label}">`;

                btn.addEventListener("click", async () => {
                    selectedPresetId = preset.id;
                    renderStudioGrid();

                    const webpFile = await svgToWebpFile(
                        svgText,
                        `avatar-${preset.id}-${currentPalette}.webp`,
                    );
                    assignFileToInput(webpFile);

                    if (activeObjectUrl) URL.revokeObjectURL(activeObjectUrl);
                    activeObjectUrl = URL.createObjectURL(webpFile);
                    setAvatarPreview(activeObjectUrl);

                    if (hapusFotoCheck) hapusFotoCheck.checked = false;
                    if (fileBadge) fileBadge.textContent = "Avatar Studio";
                    if (fileNameText) fileNameText.textContent = webpFile.name;
                    if (fileSizeText)
                        fileSizeText.textContent = `400×400px • ${formatBytes(webpFile.size)}`;
                    if (fileMetaBox) fileMetaBox.hidden = false;
                });

                studioGrid.appendChild(btn);
            });
        }

        swatches.forEach((sw) => {
            sw.addEventListener("click", () => {
                currentPalette = sw.getAttribute("data-palette") || "navy";
                swatches.forEach((s) =>
                    s.classList.toggle("is-active", s === sw),
                );
                renderStudioGrid();
            });
        });

        renderStudioGrid();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initTestimoniForm);
    } else {
        initTestimoniForm();
    }
})();
