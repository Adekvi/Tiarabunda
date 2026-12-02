(() => {
    /* ---------- 1. Modal Konfirmasi ---------- */
    const modal = document.getElementById("confirmModal");
    if (modal) {
        const form = document.getElementById("cmForm");
        const method = document.getElementById("cmMethod");
        const title = document.getElementById("cmTitle");
        const desc = document.getElementById("cmDesc");
        const confirmBtn = document.getElementById("cmConfirm");
        const iconBox = document.getElementById("cmIcon");

        const ICON = {
            danger: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/></svg>`,
            restore: `<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5"/></svg>`,
        };

        let lastFocus = null;
        let closing = false;

        const openModal = (btn) => {
            if (closing) return;
            lastFocus = document.activeElement;
            const action = btn.dataset.modalAction;
            if (!action) return;

            const type = btn.dataset.modalType || "danger";
            const m = (btn.dataset.modalMethod || "POST").toUpperCase();

            title.textContent = btn.dataset.modalTitle || "Konfirmasi";
            desc.textContent = btn.dataset.modalMessage || "Apakah Anda yakin?";
            confirmBtn.textContent =
                btn.dataset.modalConfirm || "Ya, lanjutkan";

            form.action = action;
            method.value = m === "GET" ? "POST" : m;
            modal.dataset.type = type;

            if (iconBox) iconBox.innerHTML = ICON[type] || ICON.danger;

            document.body.style.overflow = "hidden";
            requestAnimationFrame(() => modal.classList.add("is-open"));
            modal.querySelector("[data-modal-close]")?.focus();
        };

        const closeModal = () => {
            if (closing || !modal.classList.contains("is-open")) return;
            closing = true;
            modal.classList.remove("is-open");

            setTimeout(() => {
                document.body.style.overflow = "";
                closing = false;
                lastFocus?.focus?.();
            }, 240);
        };

        document.addEventListener("click", (e) => {
            const opener = e.target.closest("[data-modal-open]");
            if (opener) {
                e.preventDefault();
                openModal(opener);
                return;
            }
            if (e.target.closest("[data-modal-close]")) {
                e.preventDefault();
                closeModal();
            }
        });

        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && modal.classList.contains("is-open")) {
                closeModal();
            }
        });
    }

    /* ---------- 2. Upload Foto & Live Preview Form ---------- */
    const strukturForm = document.getElementById("strukturForm");
    if (strukturForm) {
        const dropzone = document.getElementById("fotoDropzone");
        const fotoInput = document.getElementById("fotoInput");
        const fotoPreview = document.getElementById("fotoPreview");
        const fotoPlaceholder = document.getElementById("fotoPlaceholder");
        const fotoInitialText = document.getElementById("fotoInitialText");
        const fotoFileName = document.getElementById("fotoFileName");
        const fotoActionLabel = document.getElementById("fotoActionLabel");
        const fotoResetNew = document.getElementById("fotoResetNew");
        const hapusFotoCheck = document.getElementById("hapusFotoCheck");

        const initialSrc = fotoPreview?.getAttribute("src") || "";
        const defaultMetaText =
            "Seret file ke sini atau klik · JPG, PNG, WEBP (Maks. 3 MB)";

        const showImage = (src) => {
            if (!fotoPreview || !fotoPlaceholder) return;
            fotoPreview.src = src;
            fotoPreview.classList.remove("is-hidden");
            fotoPlaceholder.classList.add("is-hidden");
        };

        const showInitial = () => {
            if (!fotoPreview || !fotoPlaceholder) return;
            fotoPreview.classList.add("is-hidden");
            fotoPlaceholder.classList.remove("is-hidden");
        };

        if (dropzone && fotoInput) {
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

            fotoInput.addEventListener("change", () => {
                const file = fotoInput.files?.[0];
                if (!file) return;

                if (file.size > 3 * 1024 * 1024) {
                    alert("Ukuran foto melebihi batas maksimal 3 MB.");
                    fotoInput.value = "";
                    return;
                }

                const reader = new FileReader();
                reader.onload = (ev) => {
                    showImage(ev.target?.result || "");
                    if (fotoFileName) {
                        const kb = Math.round(file.size / 1024);
                        fotoFileName.textContent = `${file.name} (${kb} KB)`;
                    }
                    fotoResetNew?.classList.remove("is-hidden");
                    if (hapusFotoCheck) hapusFotoCheck.checked = false;
                };
                reader.readAsDataURL(file);
            });

            fotoResetNew?.addEventListener("click", () => {
                fotoInput.value = "";
                fotoResetNew.classList.add("is-hidden");
                if (fotoFileName) fotoFileName.textContent = defaultMetaText;

                if (initialSrc && !hapusFotoCheck?.checked) {
                    showImage(initialSrc);
                } else {
                    showInitial();
                }
            });

            hapusFotoCheck?.addEventListener("change", () => {
                if (hapusFotoCheck.checked) {
                    fotoInput.value = "";
                    fotoResetNew?.classList.add("is-hidden");
                    if (fotoFileName)
                        fotoFileName.textContent =
                            "Foto lama akan dihapus saat disimpan";
                    showInitial();
                } else if (initialSrc) {
                    if (fotoFileName)
                        fotoFileName.textContent = defaultMetaText;
                    showImage(initialSrc);
                }
            });
        }

        /* Live Preview Jabatan, Pejabat, Induk & Status */
        const parentSelect = document.getElementById("parent_id");
        const judhulInput = document.getElementById("judhul");
        const jenengInput = document.getElementById("jeneng");
        const uripInput = document.getElementById("urip");

        const hierarchyHintText = document.getElementById("hierarchyHintText");
        const previewLevelBadge = document.getElementById("previewLevelBadge");
        const previewJudhul = document.getElementById("previewJudhul");
        const previewJeneng = document.getElementById("previewJeneng");
        const statusSwitchTitle = document.getElementById("statusSwitchTitle");
        const statusSwitchDesc = document.getElementById("statusSwitchDesc");

        const computeInitials = (text) => {
            const cleaned = (text || "").replace(/[^a-zA-Z\s]/g, "").trim();
            if (!cleaned) return "UTB";
            return cleaned
                .split(/\s+/)
                .slice(0, 2)
                .map((w) => w[0].toUpperCase())
                .join("");
        };

        const syncPreview = () => {
            const judhulVal = judhulInput?.value.trim() || "";
            const jenengVal = jenengInput?.value.trim() || "";

            if (previewJudhul) {
                previewJudhul.textContent = judhulVal || "Nama Jabatan / Unit";
            }
            if (previewJeneng) {
                previewJeneng.textContent = jenengVal || "Nama Pejabat & Gelar";
            }
            if (fotoInitialText) {
                fotoInitialText.textContent = computeInitials(
                    jenengVal || judhulVal,
                );
            }

            if (parentSelect) {
                const selectedOpt =
                    parentSelect.options[parentSelect.selectedIndex];
                const isRoot = !parentSelect.value;

                if (isRoot) {
                    if (hierarchyHintText) {
                        hierarchyHintText.innerHTML =
                            "Posisi terpilih: <strong>Pimpinan Puncak</strong> (tampil paling atas di bagan).";
                    }
                    if (previewLevelBadge) {
                        previewLevelBadge.textContent = "Pimpinan Puncak";
                        previewLevelBadge.classList.remove("is-sub");
                    }
                } else {
                    const parentTitle =
                        selectedOpt?.dataset.parentTitle ||
                        selectedOpt?.textContent ||
                        "";
                    if (hierarchyHintText) {
                        hierarchyHintText.innerHTML = `Unit ini berada langsung di bawah: <strong>${parentTitle}</strong>`;
                    }
                    if (previewLevelBadge) {
                        previewLevelBadge.textContent = `Bawahan · ${parentTitle}`;
                        previewLevelBadge.classList.add("is-sub");
                    }
                }
            }

            if (uripInput && statusSwitchTitle && statusSwitchDesc) {
                if (uripInput.checked) {
                    statusSwitchTitle.textContent = "Tampilkan di Bagan";
                    statusSwitchDesc.textContent =
                        "Aktif dan terlihat oleh pengunjung situs.";
                } else {
                    statusSwitchTitle.textContent = "Disembunyikan";
                    statusSwitchDesc.textContent =
                        "Draft / nonaktif, tidak tampil di situs publik.";
                }
            }
        };

        parentSelect?.addEventListener("change", syncPreview);
        judhulInput?.addEventListener("input", syncPreview);
        jenengInput?.addEventListener("input", syncPreview);
        uripInput?.addEventListener("change", syncPreview);
        syncPreview();

        /* Cegah Double Submit */
        strukturForm.addEventListener("submit", () => {
            const submitBtn = strukturForm.querySelector(
                'button[type="submit"]',
            );
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = "Menyimpan...";
            }
        });
    }
})();
