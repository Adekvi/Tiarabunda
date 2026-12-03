(() => {
    const fallback = document.querySelector("[data-rte-fallback]");
    const rte = document.querySelector("[data-rte]");
    const area = rte?.querySelector("[data-rte-area]");
    const counter = rte?.querySelector("[data-rte-count]");
    const blockSelect = rte?.querySelector("[data-rte-block]");

    const getPlainText = () => {
        if (!area) return (fallback?.value || "").trim();
        return (area.innerText || "").replace(/\s+/g, " ").trim();
    };

    const updateToolbarState = () => {
        if (!rte) return;
        rte.querySelectorAll("[data-cmd]").forEach((btn) => {
            try {
                btn.classList.toggle(
                    "on",
                    document.queryCommandState(btn.dataset.cmd),
                );
            } catch (_) {
                btn.classList.remove("on");
            }
        });

        if (blockSelect) {
            try {
                const val = (document.queryCommandValue("formatBlock") || "")
                    .toUpperCase()
                    .replace(/[<>]/g, "");
                blockSelect.value = ["P", "H2", "H3", "BLOCKQUOTE"].includes(
                    val,
                )
                    ? val
                    : "P";
            } catch (_) {
                blockSelect.value = "P";
            }
        }
    };

    if (fallback && rte && area) {
        fallback.style.display = "none";
        rte.hidden = false;
        area.innerHTML = fallback.value || "";

        const updateMeta = () => {
            const plain = getPlainText();
            area.toggleAttribute("data-empty", plain.length === 0);
            fallback.value = plain === "" ? "" : area.innerHTML.trim();

            if (counter) {
                const chars = plain.length;
                const words = plain === "" ? 0 : plain.split(" ").length;
                counter.textContent = `${words} kata · ${chars} karakter`;
            }
        };

        updateMeta();
        area.addEventListener("input", updateMeta);
        area.addEventListener("keyup", updateToolbarState);
        area.addEventListener("mouseup", updateToolbarState);

        blockSelect?.addEventListener("change", () => {
            area.focus();
            document.execCommand(
                "formatBlock",
                false,
                `<${blockSelect.value}>`,
            );
            updateMeta();
            updateToolbarState();
        });

        rte.querySelectorAll("[data-cmd]").forEach((btn) => {
            btn.addEventListener("mousedown", (e) => e.preventDefault());
            btn.addEventListener("click", () => {
                area.focus();
                document.execCommand(
                    btn.dataset.cmd,
                    false,
                    btn.dataset.val ?? null,
                );
                updateMeta();
                updateToolbarState();
            });
        });

        const linkBtn = rte.querySelector('[data-action="link"]');
        linkBtn?.addEventListener("mousedown", (e) => e.preventDefault());
        linkBtn?.addEventListener("click", () => {
            area.focus();
            const selection = window.getSelection();
            if (!selection || selection.isCollapsed) {
                alert("Blok terlebih dahulu teks yang ingin diberi tautan.");
                return;
            }
            const url = prompt(
                "Masukkan URL tautan (contoh: https://tiarabunda.ac.id):",
                "https://",
            );
            if (url && /^https?:\/\//i.test(url.trim())) {
                document.execCommand("createLink", false, url.trim());
                updateMeta();
            }
        });

        const clearFormatBtn = rte.querySelector(
            '[data-action="clear-format"]',
        );
        clearFormatBtn?.addEventListener("mousedown", (e) =>
            e.preventDefault(),
        );
        clearFormatBtn?.addEventListener("click", () => {
            area.focus();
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
                const plainText = (area.innerText || "").trim();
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
                area.innerHTML = paragraphs;
            }

            updateMeta();
            updateToolbarState();
            updateChecks();
        });

        const clearAllBtn = rte.querySelector('[data-action="clear-all"]');
        clearAllBtn?.addEventListener("click", () => {
            if (!getPlainText()) return;
            if (confirm("Hapus seluruh teks pada narasi sejarah?")) {
                area.innerHTML = "";
                area.focus();
                updateMeta();
                updateToolbarState();
                updateChecks();
            }
        });

        area.addEventListener("keydown", (e) => {
            if (!(e.ctrlKey || e.metaKey)) return;
            const k = e.key.toLowerCase();
            if (k === "b" || k === "i" || k === "u") {
                e.preventDefault();
                document.execCommand(
                    { b: "bold", i: "italic", u: "underline" }[k],
                );
                updateMeta();
                updateToolbarState();
            }
        });

        area.addEventListener("paste", (e) => {
            e.preventDefault();
            const text = (e.clipboardData || window.clipboardData).getData(
                "text/plain",
            );
            document.execCommand("insertText", false, text);
            updateMeta();
        });

        const form = document.getElementById("sejarahForm");
        form?.addEventListener("submit", () => {
            updateMeta();
        });
    }

    const MAX = 2 * 1024 * 1024;
    const OK = ["image/png", "image/jpeg", "image/webp"];

    document.querySelectorAll("[data-dz]").forEach((dz) => {
        const input = dz.querySelector('input[type="file"]');
        const img = dz.querySelector("[data-dz-thumb] img");
        const ico = dz.querySelector(".dz-ico");
        const title = dz.querySelector("[data-dz-title]");
        const meta = dz.querySelector("[data-dz-meta]");
        const btn = dz.querySelector("[data-dz-btn]");
        const clear = dz.querySelector("[data-dz-clear]");
        const err = dz.parentElement.querySelector("[data-dz-error]");
        const initial = dz.dataset.initialSrc;
        const def = {
            title: title.textContent,
            meta: meta.textContent,
        };
        let blobUrl = null;

        const show = (src) => {
            img.hidden = !src;
            ico.style.display = src ? "none" : "";
            if (src) img.src = src;
            else img.removeAttribute("src");
        };

        const reset = () => {
            input.value = "";
            if (blobUrl) URL.revokeObjectURL(blobUrl);
            blobUrl = null;
            clear.hidden = true;
            if (initial) {
                show(initial);
                title.textContent = "Gambar tersimpan";
                meta.textContent = "Pilih gambar baru untuk menggantinya.";
                btn.textContent = "Ganti gambar";
            } else {
                show("");
                title.textContent = def.title;
                meta.textContent = def.meta;
                btn.textContent = "Pilih gambar";
            }
        };

        const fail = (msg) => {
            err.textContent = msg;
            err.hidden = false;
            reset();
        };

        input.addEventListener("change", () => {
            err.hidden = true;
            const f = input.files[0];
            if (!f) return reset();
            if (!OK.includes(f.type))
                return fail("Format harus PNG, JPG, atau WEBP.");
            if (f.size > MAX) return fail("Ukuran gambar maksimal 2 MB.");

            if (blobUrl) URL.revokeObjectURL(blobUrl);
            blobUrl = URL.createObjectURL(f);
            show(blobUrl);
            title.textContent = f.name;
            meta.textContent =
                (f.size / 1024).toFixed(0) + " KB · siap diunggah";
            btn.textContent = "Ganti gambar";
            clear.hidden = false;
        });

        clear.addEventListener("click", (e) => {
            e.preventDefault();
            err.hidden = true;
            reset();
        });

        ["dragenter", "dragover"].forEach((ev) =>
            dz.addEventListener(ev, () => dz.classList.add("is-drag")),
        );
        ["dragleave", "drop"].forEach((ev) =>
            dz.addEventListener(ev, () => dz.classList.remove("is-drag")),
        );

        reset();
    });

    const check = (name, ok) => {
        const li = document.querySelector(`[data-check="${name}"]`);
        if (li) li.classList.toggle("is-ok", !!ok);
    };

    const judhulInput = document.getElementById("judhul");
    const kronoInput = document.getElementById("kronologi_text");
    const sampulInput = document.getElementById("path_sampul");
    const updateChecks = () => {
        check("judhul", judhulInput?.value.trim().length >= 5);
        check("isi", getPlainText().length >= 300);
        check("kronologi", (kronoInput?.value.trim().length ?? 0) > 0);
        check(
            "sampul",
            !!sampulInput?.files[0] ||
                !!document.querySelector("[data-dz]")?.dataset.initialSrc,
        );
    };

    judhulInput?.addEventListener("input", updateChecks);
    kronoInput?.addEventListener("input", updateChecks);
    sampulInput?.addEventListener("change", updateChecks);
    area?.addEventListener("input", updateChecks);
    updateChecks();

    document.querySelectorAll("[data-confirm-form]").forEach((form) => {
        form.addEventListener("submit", (e) => {
            if (!window.__hasGlobalConfirmModal) {
                if (!confirm(form.dataset.confirmMessage || "Yakin hapus?")) {
                    e.preventDefault();
                }
            }
        });
    });
})();
