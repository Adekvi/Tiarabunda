(() => {
    const form = document.getElementById("prodiForm");
    if (!form) return;

    const fakultasSelect = document.getElementById("fakultas_id");
    const jenengInput = document.getElementById("jeneng");
    const undhakSelect = document.getElementById("undhak");
    const akredSelect = document.getElementById("akreditasi_id");
    const tandhaInput = document.getElementById("tandha");
    const tandhaLockBtn = document.getElementById("tandhaLock");
    const uripCheckbox = document.getElementById("urip");

    const slugPreview = document.getElementById("slugPreview");
    const previewJenjang = document.getElementById("previewJenjang");
    const previewAkred = document.getElementById("previewAkred");
    const previewTitle = document.getElementById("previewTitle");
    const previewFakultas = document.getElementById("previewFakultas");
    const previewDesc = document.getElementById("previewDesc");
    const previewStatus = document.getElementById("previewStatus");
    const progressBar = document.getElementById("progressBar");
    const progressText = document.getElementById("progressText");

    const rteBox = document.getElementById("katranganRte");
    const editor = document.getElementById("katranganEditor");
    const hiddenInput = document.getElementById("katrangan");
    const blockSelect = document.getElementById("rteBlockFormat");
    const wordCountEl = document.getElementById("rteWordCount");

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

    const csWrapper = document.getElementById("cs-akreditasi");
    if (csWrapper && akredSelect) {
        const trigger = csWrapper.querySelector(".cs-trigger");
        const valueLabel = csWrapper.querySelector(".cs-value");
        const searchInput = csWrapper.querySelector(".cs-search");
        const options = Array.from(csWrapper.querySelectorAll(".cs-option"));
        const emptyMsg = csWrapper.querySelector(".cs-empty");

        const syncSelectedText = () => {
            const selectedOpt = options.find(
                (o) => o.dataset.value === akredSelect.value,
            );
            if (valueLabel) {
                valueLabel.textContent = selectedOpt
                    ? selectedOpt.textContent.trim()
                    : "— Pilih Sertifikat —";
            }
            options.forEach((o) => {
                o.dataset.selected =
                    o.dataset.value === akredSelect.value ? "true" : "false";
            });
        };

        syncSelectedText();

        trigger?.addEventListener("click", () => {
            const isOpen = csWrapper.classList.toggle("is-open");
            if (isOpen && searchInput) {
                searchInput.value = "";
                options.forEach((o) => (o.style.display = ""));
                if (emptyMsg) emptyMsg.style.display = "none";
                setTimeout(() => searchInput.focus(), 20);
            }
        });

        searchInput?.addEventListener("input", () => {
            const q = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;

            options.forEach((opt) => {
                const hay = (
                    opt.dataset.search || opt.textContent
                ).toLowerCase();
                const match = q === "" || hay.includes(q);
                opt.style.display = match ? "" : "none";
                if (match) visibleCount++;
            });

            if (emptyMsg) {
                emptyMsg.style.display = visibleCount === 0 ? "block" : "none";
            }
        });

        options.forEach((opt) => {
            opt.addEventListener("click", () => {
                akredSelect.value = opt.dataset.value || "";
                syncSelectedText();
                csWrapper.classList.remove("is-open");
                akredSelect.dispatchEvent(new Event("change"));
            });
        });

        document.addEventListener("click", (e) => {
            if (!csWrapper.contains(e.target)) {
                csWrapper.classList.remove("is-open");
            }
        });
    }

    const syncSlug = () => {
        if (!tandhaInput) return;
        if (tandhaInput.dataset.auto === "1") {
            const prefix = undhakSelect?.value ? `${undhakSelect.value} ` : "";
            tandhaInput.value = toSlug(prefix + (jenengInput?.value || ""));
        }
        if (slugPreview) {
            slugPreview.textContent = tandhaInput.value
                ? `/prodi/${tandhaInput.value}`
                : "/prodi/…";
        }
    };

    tandhaLockBtn?.addEventListener("click", () => {
        if (!tandhaInput) return;
        const isLocked = tandhaInput.hasAttribute("readonly");
        if (isLocked) {
            tandhaInput.removeAttribute("readonly");
            tandhaInput.dataset.auto = "0";
            tandhaInput.focus();
            tandhaLockBtn.textContent = "kunci otomatis";
        } else {
            tandhaInput.setAttribute("readonly", "readonly");
            tandhaInput.dataset.auto = "1";
            tandhaLockBtn.textContent = "ubah manual";
            syncSlug();
        }
    });

    tandhaInput?.addEventListener("input", () => {
        if (slugPreview) {
            slugPreview.textContent = tandhaInput.value
                ? `/prodi/${tandhaInput.value}`
                : "/prodi/…";
        }
    });

    const getPlainDesc = () => {
        if (!editor) return (hiddenInput?.value || "").trim();
        return (editor.innerText || "").replace(/\s+/g, " ").trim();
    };

    const syncEditor = () => {
        const plain = getPlainDesc();
        if (editor && hiddenInput) {
            hiddenInput.value = plain === "" ? "" : editor.innerHTML.trim();
        }
        if (wordCountEl) {
            const chars = plain.length;
            const words = plain === "" ? 0 : plain.split(" ").length;
            wordCountEl.textContent = `${words} kata · ${chars} karakter`;
        }
        updateSidebar();
    };

    const updateToolbarState = () => {
        if (!rteBox) return;
        rteBox.querySelectorAll("[data-cmd]").forEach((btn) => {
            try {
                btn.classList.toggle(
                    "is-active",
                    document.queryCommandState(btn.dataset.cmd),
                );
            } catch (_) {
                btn.classList.remove("is-active");
            }
        });

        if (blockSelect) {
            try {
                const val = (document.queryCommandValue("formatBlock") || "")
                    .toUpperCase()
                    .replace(/[<>]/g, "");
                blockSelect.value = ["P", "H3", "H4", "BLOCKQUOTE"].includes(
                    val,
                )
                    ? val
                    : "P";
            } catch (_) {
                blockSelect.value = "P";
            }
        }
    };

    if (rteBox && editor) {
        blockSelect?.addEventListener("change", () => {
            editor.focus();
            document.execCommand(
                "formatBlock",
                false,
                `<${blockSelect.value}>`,
            );
            syncEditor();
            updateToolbarState();
        });

        rteBox.querySelectorAll("[data-cmd]").forEach((btn) => {
            btn.addEventListener("mousedown", (e) => e.preventDefault());
            btn.addEventListener("click", () => {
                editor.focus();
                document.execCommand(btn.dataset.cmd, false, null);
                syncEditor();
                updateToolbarState();
            });
        });

        rteBox
            .querySelector('[data-action="link"]')
            ?.addEventListener("mousedown", (e) => e.preventDefault());
        rteBox
            .querySelector('[data-action="link"]')
            ?.addEventListener("click", () => {
                editor.focus();
                const selection = window.getSelection();
                if (!selection || selection.isCollapsed) {
                    alert(
                        "Blok terlebih dahulu teks yang ingin diberi tautan.",
                    );
                    return;
                }
                const url = prompt(
                    "Masukkan URL tautan (contoh: https://tiarabunda.ac.id):",
                    "https://",
                );
                if (url && /^https?:\/\//i.test(url.trim())) {
                    document.execCommand("createLink", false, url.trim());
                    syncEditor();
                }
            });

        const clearFormatBtn = rteBox.querySelector(
            '[data-action="clear-format"]',
        );
        clearFormatBtn?.addEventListener("mousedown", (e) =>
            e.preventDefault(),
        );
        clearFormatBtn?.addEventListener("click", () => {
            editor.focus();
            const selection = window.getSelection();
            const hasSelection =
                selection &&
                selection.rangeCount > 0 &&
                !selection.isCollapsed &&
                selection.toString().trim() !== "";

            if (hasSelection) {
                const selectedText = selection.toString();
                const range = selection.getRangeAt(0);
                range.deleteContents();
                const textNode = document.createTextNode(selectedText);
                range.insertNode(textNode);

                range.setStartAfter(textNode);
                range.collapse(true);
                selection.removeAllRanges();
                selection.addRange(range);
            } else {
                const plainText = (editor.innerText || "").trim();
                if (!plainText) return;

                const paragraphs = plainText
                    .split(/\n+/)
                    .map((line) => line.trim())
                    .filter(Boolean)
                    .map(
                        (line) =>
                            `<p>${line.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;")}</p>`,
                    )
                    .join("");
                editor.innerHTML = paragraphs;
            }

            syncEditor();
            updateToolbarState();
        });

        const clearAllBtn = rteBox.querySelector('[data-action="clear-all"]');
        clearAllBtn?.addEventListener("click", () => {
            if (!getPlainDesc()) return;
            if (confirm("Hapus seluruh teks pada kolom deskripsi?")) {
                editor.innerHTML = "";
                editor.focus();
                syncEditor();
                updateToolbarState();
            }
        });

        editor.addEventListener("paste", (e) => {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData(
                "text/plain",
            );
            document.execCommand("insertText", false, text);
            syncEditor();
        });

        editor.addEventListener("input", syncEditor);
        editor.addEventListener("keyup", updateToolbarState);
        editor.addEventListener("mouseup", updateToolbarState);
    }

    const updateSidebar = () => {
        const fakText = fakultasSelect?.value
            ? fakultasSelect.options[fakultasSelect.selectedIndex]?.text?.trim()
            : "";
        const namaVal = (jenengInput?.value || "").trim();
        const jenjangVal = (undhakSelect?.value || "").trim();
        const akredVal = akredSelect?.value || "";
        const akredText = akredVal
            ? akredSelect.options[akredSelect.selectedIndex]?.text?.trim()
            : "";
        const descPlain = getPlainDesc();

        if (previewJenjang)
            previewJenjang.textContent = jenjangVal || "JENJANG";
        if (previewAkred)
            previewAkred.textContent = akredText || "Belum terakreditasi";
        if (previewTitle)
            previewTitle.textContent = namaVal || "Nama Program Studi";
        if (previewFakultas)
            previewFakultas.textContent = fakText || "Fakultas belum dipilih";
        if (previewDesc) {
            previewDesc.textContent =
                descPlain ||
                "Ringkasan program studi akan tampil di sini secara otomatis saat Anda mengetik.";
        }

        if (previewStatus && uripCheckbox) {
            const isOn = uripCheckbox.checked;
            previewStatus.textContent = isOn ? "Tampil" : "Disembunyikan";
            previewStatus.classList.toggle("is-hidden-state", !isOn);
        }

        const checks = {
            fakultas_id: Boolean(fakultasSelect?.value),
            jeneng: namaVal.length > 0,
            undhak: jenjangVal.length > 0,
            akred: Boolean(akredVal),
            katrangan: descPlain.length > 0,
        };

        let doneCount = 0;
        const total = Object.keys(checks).length;

        Object.entries(checks).forEach(([key, isDone]) => {
            if (isDone) doneCount++;
            const li = document.querySelector(
                `#checklist [data-check="${key}"]`,
            );
            li?.classList.toggle("done", isDone);
        });

        const pct = Math.round((doneCount / total) * 100);
        if (progressBar) progressBar.style.width = `${pct}%`;
        if (progressText) progressText.textContent = String(pct);
    };

    fakultasSelect?.addEventListener("change", updateSidebar);
    jenengInput?.addEventListener("input", () => {
        syncSlug();
        updateSidebar();
    });
    undhakSelect?.addEventListener("change", () => {
        syncSlug();
        updateSidebar();
    });
    akredSelect?.addEventListener("change", updateSidebar);
    uripCheckbox?.addEventListener("change", updateSidebar);

    form.addEventListener("submit", () => {
        syncEditor();
        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.textContent = "Menyimpan...";
        }
    });

    // Inisialisasi awal
    syncSlug();
    syncEditor();
    updateSidebar();
})();
