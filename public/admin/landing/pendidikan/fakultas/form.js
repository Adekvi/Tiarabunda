(() => {
    const form = document.getElementById("fakultasForm");
    if (!form) return;

    /* ---------- 1. Auto Slug URL dari Nama Fakultas ---------- */
    const jenengInput = document.getElementById("jeneng");
    const tandhaPreview = document.getElementById("tandhaPreview");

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

    if (jenengInput && tandhaPreview) {
        const syncSlug = () => {
            tandhaPreview.value = toSlug(jenengInput.value);
        };
        jenengInput.addEventListener("input", syncSlug);
        syncSlug();
    }

    /* ---------- 2. Rich Text Editor Lengkap ---------- */
    const rteBox = document.getElementById("katranganRte");
    const editor = document.getElementById("katranganEditor");
    const hiddenInput = document.getElementById("katrangan");
    const blockSelect = document.getElementById("rteBlockFormat");
    const wordCountEl = document.getElementById("rteWordCount");

    const getPlainDesc = () => {
        if (!editor) return (hiddenInput?.value || "").trim();
        return (editor.innerText || "").replace(/\s+/g, " ").trim();
    };

    const updateStats = () => {
        if (!editor || !wordCountEl) return;
        const plain = getPlainDesc();
        const chars = plain.length;
        const words = plain === "" ? 0 : plain.split(" ").length;
        wordCountEl.textContent = `${words} kata · ${chars} karakter`;
    };

    const syncEditor = () => {
        if (editor && hiddenInput) {
            const plain = getPlainDesc();
            hiddenInput.value = plain === "" ? "" : editor.innerHTML.trim();
            updateStats();
        }
    };

    const updateToolbarState = () => {
        if (!rteBox) return;
        rteBox.querySelectorAll("[data-cmd]").forEach((btn) => {
            const cmd = btn.dataset.cmd;
            try {
                btn.classList.toggle(
                    "is-active",
                    document.queryCommandState(cmd),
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
        syncEditor();
    }

    /* ---------- 3. Upload Foto & Pratinjau ---------- */
    const dropzone = document.getElementById("fakDropzone");
    const fotoInput = document.getElementById("fakFotoInput");
    const preview = document.getElementById("fakFotoPreview");
    const placeholder = document.getElementById("fakFotoPlaceholder");
    const metaText = document.getElementById("fakFotoMeta");
    const resetNewBtn = document.getElementById("fakResetNew");
    const hapusCheck = document.getElementById("fakHapusFoto");

    const initialSrc = preview?.getAttribute("src") || "";

    const showImage = (src) => {
        if (!preview || !placeholder) return;
        preview.src = src;
        preview.classList.remove("is-hidden");
        placeholder.classList.add("is-hidden");
    };

    const showPlaceholder = () => {
        if (!preview || !placeholder) return;
        preview.classList.add("is-hidden");
        placeholder.classList.remove("is-hidden");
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
                if (metaText) {
                    metaText.textContent = `${file.name} (${Math.round(file.size / 1024)} KB)`;
                }
                resetNewBtn?.classList.remove("is-hidden");
                if (hapusCheck) hapusCheck.checked = false;
            };
            reader.readAsDataURL(file);
        });

        resetNewBtn?.addEventListener("click", () => {
            fotoInput.value = "";
            resetNewBtn.classList.add("is-hidden");
            if (initialSrc && !hapusCheck?.checked) {
                showImage(initialSrc);
                if (metaText) {
                    metaText.textContent =
                        "Klik area foto untuk mengganti gambar.";
                }
            } else {
                showPlaceholder();
                if (metaText) metaText.textContent = "Belum ada foto dipilih.";
            }
        });

        hapusCheck?.addEventListener("change", () => {
            if (hapusCheck.checked) {
                fotoInput.value = "";
                resetNewBtn?.classList.add("is-hidden");
                showPlaceholder();
                if (metaText) {
                    metaText.textContent =
                        "Foto lama akan dihapus saat disimpan.";
                }
            } else if (initialSrc) {
                showImage(initialSrc);
                if (metaText) {
                    metaText.textContent =
                        "Klik area foto untuk mengganti gambar.";
                }
            }
        });
    }

    form.addEventListener("submit", () => {
        syncEditor();
        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.textContent = "Menyimpan...";
        }
    });
})();
