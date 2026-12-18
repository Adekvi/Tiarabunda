(() => {
    "use strict";

    const MAX_DESC_HTML = 5000;
    const MAX_FILE_SIZE = 2 * 1024 * 1024;
    const OK_TYPES = ["image/png", "image/jpeg", "image/webp"];
    const OK_EXT = /\.(png|jpe?g|webp)$/i;

    const esc = (value) =>
        String(value).replace(
            /[&<>"']/g,
            (char) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[char],
        );

    const $ = (selector, root = document) => root.querySelector(selector);
    const $$ = (selector, root = document) =>
        Array.from(root.querySelectorAll(selector));

    const kb = (bytes) => {
        if (bytes < 1024) return bytes + " B";
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + " KB";
        return (bytes / 1024 / 1024).toFixed(2) + " MB";
    };

    const ALLOWED_TAGS = new Set([
        "P",
        "H2",
        "H3",
        "BR",
        "STRONG",
        "B",
        "EM",
        "I",
        "U",
        "S",
        "UL",
        "OL",
        "LI",
        "BLOCKQUOTE",
        "A",
    ]);

    const DROP_TAGS = new Set([
        "SCRIPT",
        "STYLE",
        "IFRAME",
        "OBJECT",
        "EMBED",
        "FORM",
        "INPUT",
        "BUTTON",
        "SVG",
        "NOSCRIPT",
        "META",
        "LINK",
    ]);

    const BLOCK_TAGS = new Set(["P", "H2", "H3", "BLOCKQUOTE", "LI"]);
    const STRUCTURAL_BLOCKS = new Set([
        "P",
        "H2",
        "H3",
        "UL",
        "OL",
        "BLOCKQUOTE",
        "DIV",
    ]);
    const ALIGN_OK = new Set(["left", "center", "right", "justify"]);
    const HTML_TAG_RE =
        /<\/?(p|h2|h3|ul|ol|li|blockquote|br|strong|b|em|i|u|s|a|div)\b/i;

    const clean = (html) => {
        const doc = new DOMParser().parseFromString(
            String(html || ""),
            "text/html",
        );

        const sanitizeNode = (node) => {
            Array.from(node.childNodes).forEach((child) => {
                if (child.nodeType === Node.COMMENT_NODE) {
                    child.remove();
                    return;
                }

                if (child.nodeType !== Node.ELEMENT_NODE) return;

                let tag = child.tagName;

                if (DROP_TAGS.has(tag)) {
                    child.remove();
                    return;
                }

                const href = tag === "A" ? child.getAttribute("href") : null;
                const alignRaw = (
                    child.style?.textAlign ||
                    child.getAttribute("align") ||
                    ""
                )
                    .trim()
                    .toLowerCase();

                sanitizeNode(child);

                // Ubah DIV tanpa child blok (quirk contenteditable Chromium) menjadi <p>
                if (tag === "DIV") {
                    const hasBlockChild = Array.from(child.children).some((c) =>
                        STRUCTURAL_BLOCKS.has(c.tagName),
                    );

                    if (!hasBlockChild) {
                        const p = doc.createElement("p");
                        p.append(...Array.from(child.childNodes));
                        if (ALIGN_OK.has(alignRaw) && alignRaw !== "left") {
                            p.setAttribute("style", `text-align: ${alignRaw};`);
                        }
                        child.replaceWith(p);
                        return;
                    }

                    child.replaceWith(...Array.from(child.childNodes));
                    return;
                }

                if (!ALLOWED_TAGS.has(tag)) {
                    child.replaceWith(...Array.from(child.childNodes));
                    return;
                }

                Array.from(child.attributes).forEach((attr) => {
                    child.removeAttribute(attr.name);
                });

                if (
                    BLOCK_TAGS.has(tag) &&
                    ALIGN_OK.has(alignRaw) &&
                    alignRaw !== "left"
                ) {
                    child.setAttribute("style", `text-align: ${alignRaw};`);
                }

                if (tag === "A" && href) {
                    const safeUrl = /^(https?:\/\/|mailto:)/i.test(href.trim());

                    if (safeUrl) {
                        child.setAttribute("href", href.trim());
                        child.setAttribute("target", "_blank");
                        child.setAttribute("rel", "noopener noreferrer");
                    } else {
                        child.replaceWith(...Array.from(child.childNodes));
                    }
                }
            });
        };

        sanitizeNode(doc.body);
        return doc.body.innerHTML;
    };

    /* =====================================================
       TOGGLE FIELD PRODI BERDASARKAN KATEGORI
       ===================================================== */
    const initKategoriProdi = () => {
        const katSelect = $("#kategori");
        const prodiWrap = $("#prodiFieldWrap");
        const prodiSelect = $("#prodi_id");

        if (!katSelect || !prodiWrap || !prodiSelect) return;

        let lastProdiValue = prodiSelect.value || "";

        prodiSelect.addEventListener("change", () => {
            lastProdiValue = prodiSelect.value || "";
        });

        const sync = () => {
            const opt = katSelect.options[katSelect.selectedIndex];
            const butuhProdi = opt?.dataset.butuhProdi === "1";

            prodiWrap.hidden = !butuhProdi;
            prodiSelect.required = butuhProdi;
            prodiSelect.disabled = !butuhProdi;

            if (butuhProdi) {
                if (!prodiSelect.value && lastProdiValue) {
                    prodiSelect.value = lastProdiValue;
                }
            } else {
                if (prodiSelect.value) {
                    lastProdiValue = prodiSelect.value;
                }
                prodiSelect.value = "";
            }
        };

        katSelect.addEventListener("change", sync);
        sync();
    };

    /* =====================================================
       RICH TEXT EDITOR
       ===================================================== */
    const initFasilitasEditor = () => {
        const ta = $("#katrangan");
        const wrap = $("[data-rte]");
        const area = $("[data-rte-area]", wrap || document);
        const bar = $(".rte-toolbar", wrap || document);
        const blockSelect = $("[data-rte-block]", wrap || document);
        const count = $("[data-rte-count]", wrap || document);
        const footer = $("[data-rte-footer]", wrap || document);
        const errEl = $("[data-rte-error]");
        const descLabel = $('label[for="katranganEditor"]');

        if (!ta || !wrap || !area || !bar) return () => true;

        try {
            document.execCommand("defaultParagraphSeparator", false, "p");
        } catch (e) {}

        let initial = ta.value.trim();
        if (initial && !HTML_TAG_RE.test(initial)) {
            initial = initial
                .split(/\n{2,}/)
                .map(
                    (paragraph) =>
                        "<p>" + esc(paragraph).replace(/\n/g, "<br>") + "</p>",
                )
                .join("");
        }

        area.innerHTML = initial ? clean(initial) : "";

        let savedRange = null;
        let timer = null;

        const saveSelection = () => {
            const selection = window.getSelection();
            if (
                selection &&
                selection.rangeCount > 0 &&
                area.contains(selection.anchorNode)
            ) {
                savedRange = selection.getRangeAt(0).cloneRange();
            }
        };

        const restoreSelection = () => {
            if (!savedRange) return false;
            if (!area.contains(savedRange.commonAncestorContainer)) {
                savedRange = null;
                return false;
            }
            const selection = window.getSelection();
            if (!selection) return false;
            selection.removeAllRanges();
            selection.addRange(savedRange);
            return true;
        };

        const getPlainText = () =>
            (area.innerText || area.textContent || "")
                .replace(/\s+/g, " ")
                .trim();

        const updateLengthNotice = (htmlLen) => {
            const over = htmlLen > MAX_DESC_HTML;
            footer?.classList.toggle("is-over", over);

            if (errEl) {
                if (over) {
                    errEl.textContent = `Format HTML deskripsi terlalu panjang (${htmlLen}/${MAX_DESC_HTML} karakter). Ringkas teks atau hapus format berlebih.`;
                    errEl.hidden = false;
                } else {
                    errEl.hidden = true;
                }
            }

            if (count) {
                const plain = getPlainText();
                const chars = plain.length;
                const words = plain
                    ? plain.split(" ").filter(Boolean).length
                    : 0;
                count.textContent = over
                    ? `${words} kata · ${chars} karakter · HTML ${htmlLen}/${MAX_DESC_HTML}`
                    : `${words} kata · ${chars} karakter`;
            }

            return !over;
        };

        const refresh = () => {
            const plain = getPlainText();
            area.toggleAttribute("data-empty", plain.length === 0);

            if (count) {
                const chars = plain.length;
                const words = plain
                    ? plain.split(" ").filter(Boolean).length
                    : 0;
                count.textContent = `${words} kata · ${chars} karakter`;
            }
        };

        const sync = () => {
            const plain = getPlainText();
            const cleaned = plain ? clean(area.innerHTML) : "";
            ta.value = cleaned;
            return updateLengthNotice(cleaned.length);
        };

        const flushAndValidate = () => {
            clearTimeout(timer);
            const valid = sync();
            if (!valid) {
                area.scrollIntoView({ behavior: "smooth", block: "center" });
                area.focus();
            }
            return valid;
        };

        const clearToolbarStates = () => {
            $$(".rte-btn", bar).forEach((button) => {
                button.classList.remove("is-active");
                button.setAttribute("aria-pressed", "false");
            });
            if (blockSelect) blockSelect.value = "P";
        };

        descLabel?.addEventListener("click", (event) => {
            event.preventDefault();
            area.focus();
        });

        area.addEventListener("input", () => {
            refresh();
            saveSelection();
            clearTimeout(timer);
            timer = setTimeout(sync, 200);
        });

        area.addEventListener("blur", saveSelection);

        area.addEventListener("keydown", (e) => {
            if (!(e.ctrlKey || e.metaKey)) return;
            const k = e.key.toLowerCase();
            if (k === "b" || k === "i" || k === "u") {
                e.preventDefault();
                document.execCommand(
                    { b: "bold", i: "italic", u: "underline" }[k],
                );
                refresh();
                sync();
                paint();
            }
        });

        area.addEventListener("paste", (event) => {
            event.preventDefault();
            const clipboard = event.clipboardData || window.clipboardData;
            const value = clipboard.getData("text/plain").replace(/\r/g, "");
            if (!value) return;

            const html = value
                .split(/\n{2,}/)
                .map(
                    (paragraph) =>
                        "<p>" + esc(paragraph).replace(/\n/g, "<br>") + "</p>",
                )
                .join("");

            document.execCommand("insertHTML", false, html);
            refresh();
            sync();
        });

        area.addEventListener("dragover", (event) => {
            if (event.dataTransfer?.types?.includes("Files")) {
                event.preventDefault();
            }
        });

        area.addEventListener("drop", (event) => {
            if (event.dataTransfer?.files?.length) {
                event.preventDefault();
            }
        });

        const insertLink = () => {
            const selection = window.getSelection();
            if (!selection || !selection.rangeCount || selection.isCollapsed) {
                window.alert(
                    "Blok terlebih dahulu teks yang ingin diberi tautan.",
                );
                return;
            }

            const range = selection.getRangeAt(0).cloneRange();
            let node = selection.anchorNode;
            if (node?.nodeType === Node.TEXT_NODE) {
                node = node.parentElement;
            }
            const existingLink = node?.closest ? node.closest("a") : null;

            const url = window.prompt(
                "Masukkan alamat tautan (contoh: https://tiarabunda.ac.id):",
                existingLink ? existingLink.getAttribute("href") : "https://",
            );
            if (url === null) return;

            const value = url.trim();
            selection.removeAllRanges();
            selection.addRange(range);

            if (!value) {
                document.execCommand("unlink");
                return;
            }

            if (!/^(https?:\/\/|mailto:)/i.test(value)) {
                window.alert(
                    "Alamat tautan harus diawali https://, http://, atau mailto:",
                );
                return;
            }

            document.execCommand("createLink", false, value);
        };

        const STATE_COMMANDS = [
            "bold",
            "italic",
            "underline",
            "strikeThrough",
            "insertUnorderedList",
            "insertOrderedList",
            "justifyLeft",
            "justifyCenter",
            "justifyRight",
        ];

        const paint = () => {
            const selection = window.getSelection();
            if (
                !selection ||
                !selection.anchorNode ||
                !area.contains(selection.anchorNode)
            ) {
                return;
            }

            saveSelection();

            $$(".rte-btn", bar).forEach((button) => {
                const command = button.dataset.cmd;
                let active = false;

                try {
                    if (STATE_COMMANDS.includes(command)) {
                        active = document.queryCommandState(command);
                    }
                } catch (e) {
                    active = false;
                }

                button.classList.toggle("is-active", active);
                button.setAttribute("aria-pressed", active ? "true" : "false");
            });

            if (blockSelect) {
                try {
                    const val = (
                        document.queryCommandValue("formatBlock") || ""
                    )
                        .toUpperCase()
                        .replace(/[<>]/g, "");
                    blockSelect.value = [
                        "P",
                        "H2",
                        "H3",
                        "BLOCKQUOTE",
                    ].includes(val)
                        ? val
                        : "P";
                } catch (e) {
                    blockSelect.value = "P";
                }
            }
        };

        blockSelect?.addEventListener("change", () => {
            const targetTag = blockSelect.value;
            area.focus();
            restoreSelection();
            document.execCommand("formatBlock", false, `<${targetTag}>`);
            refresh();
            sync();
            paint();
        });

        bar.addEventListener("mousedown", (event) => {
            if (event.target.closest(".rte-btn")) {
                event.preventDefault();
            }
        });

        bar.addEventListener("click", (event) => {
            const button = event.target.closest(".rte-btn");
            if (!button) return;

            const command = button.dataset.cmd;
            const action = button.dataset.action;

            area.focus();

            if (action === "link") {
                insertLink();
            } else if (action === "clear-format") {
                const selection = window.getSelection();
                const hasSelection =
                    selection &&
                    selection.rangeCount > 0 &&
                    !selection.isCollapsed &&
                    selection.toString().trim() !== "";

                if (hasSelection) {
                    const lines = selection.toString().split(/\r?\n/);
                    const frag = document.createDocumentFragment();
                    lines.forEach((line, idx) => {
                        if (idx > 0)
                            frag.appendChild(document.createElement("br"));
                        frag.appendChild(document.createTextNode(line));
                    });
                    const range = selection.getRangeAt(0);
                    const lastNode = frag.lastChild;
                    range.deleteContents();
                    range.insertNode(frag);
                    if (lastNode) {
                        range.setStartAfter(lastNode);
                        range.collapse(true);
                        selection.removeAllRanges();
                        selection.addRange(range);
                    }
                } else {
                    const plainText = (area.innerText || "").trim();
                    area.innerHTML = plainText
                        ? plainText
                              .split(/\n+/)
                              .map((line) => line.trim())
                              .filter(Boolean)
                              .map((line) => `<p>${esc(line)}</p>`)
                              .join("")
                        : "";
                    clearToolbarStates();
                }
            } else if (action === "clear-all") {
                if (
                    getPlainText() &&
                    window.confirm("Hapus seluruh isi deskripsi fasilitas?")
                ) {
                    area.innerHTML = "";
                    savedRange = null;
                    clearToolbarStates();
                }
            } else if (command) {
                document.execCommand(command, false, null);
            }

            refresh();
            sync();
            paint();
        });

        document.addEventListener("selectionchange", paint);

        wrap.hidden = false;
        ta.hidden = true;

        refresh();
        sync();
        paint();

        return flushAndValidate;
    };

    /* =====================================================
       UPLOAD FOTO FASILITAS
       ===================================================== */
    const initDropzone = () => {
        $$("[data-dz]").forEach((dz) => {
            const input = $('input[type="file"]', dz);
            const img = $("[data-dz-thumb] img", dz);
            const ico = $(".dz-ico", dz);
            const okIco = $(".dz-ok", dz) || null;
            const title = $("[data-dz-title]", dz);
            const meta = $("[data-dz-meta]", dz);
            const btn = $("[data-dz-btn]", dz);
            const clear = $("[data-dz-clear]", dz);
            const fieldWrap = dz.closest(".f") || dz.parentElement;
            const err = fieldWrap.querySelector("[data-dz-error]");
            const removeCheck = fieldWrap.querySelector(
                "[data-dz-remove-check]",
            );
            const initial = dz.dataset.initialSrc || "";
            const def = { title: title.textContent, meta: meta.textContent };
            let blobUrl = null;
            let seq = 0;

            const showImg = (src) => {
                img.src = src;
                img.hidden = false;
                ico.hidden = true;
                if (okIco) okIco.hidden = true;
            };

            const coverState = (enabled, label) => {
                dz.dataset.state = enabled ? "1" : "0";
                if (label) dz.dataset.stateLabel = label;
            };

            const showIcon = (ok) => {
                img.hidden = true;
                img.removeAttribute("src");
                ico.hidden = !!ok;
                if (okIco) okIco.hidden = !ok;
            };

            const freeBlob = () => {
                if (blobUrl) URL.revokeObjectURL(blobUrl);
                blobUrl = null;
            };

            const syncRemoveState = () => {
                if (dz.classList.contains("has-file")) {
                    dz.classList.remove("is-removing");
                    return;
                }

                const removing = Boolean(initial && removeCheck?.checked);
                dz.classList.toggle("is-removing", removing);

                if (removing) {
                    showImg(initial);
                    title.textContent = "Foto lama akan dihapus saat disimpan";
                    meta.textContent =
                        "Hapus centang untuk membatalkan, atau pilih gambar baru.";
                    btn.textContent = "Ganti gambar";
                    coverState(false, "Akan dihapus");
                } else if (initial) {
                    showImg(initial);
                    title.textContent = "Gambar tersimpan";
                    meta.textContent = "Pilih gambar baru untuk menggantinya.";
                    btn.textContent = "Ganti gambar";
                    coverState(true, "Tersimpan");
                } else {
                    showIcon(false);
                    title.textContent = def.title;
                    meta.textContent = def.meta;
                    btn.textContent = "Pilih gambar";
                    coverState(false, "Kosong");
                }
            };

            img.addEventListener("error", () => {
                if (dz.classList.contains("has-file")) return;
                showIcon(false);
                meta.textContent =
                    "Pratinjau gambar tersimpan tidak dapat dimuat.";
            });

            const reset = () => {
                seq++;
                input.value = "";
                freeBlob();
                dz.classList.remove("has-file");
                clear.hidden = true;
                syncRemoveState();
            };

            const fail = (msg) => {
                reset();
                if (err) {
                    err.textContent = msg;
                    err.hidden = false;
                }
            };

            const preview = (f) => {
                const my = ++seq;
                const info = kb(f.size);
                const probe = (src, onFail) => {
                    const t = new Image();
                    t.onload = () => {
                        if (my !== seq) return;
                        showImg(src);
                        meta.textContent =
                            info +
                            " · " +
                            t.naturalWidth +
                            "×" +
                            t.naturalHeight +
                            " px · siap diunggah";
                    };
                    t.onerror = onFail;
                    t.src = src;
                };
                const giveUp = () => {
                    if (my !== seq) return;
                    showIcon(true);
                    meta.textContent =
                        info +
                        " · pratinjau tidak tersedia, file tetap akan diunggah";
                };
                const viaReader = () => {
                    const fr = new FileReader();
                    fr.onload = () => probe(fr.result, giveUp);
                    fr.onerror = giveUp;
                    fr.readAsDataURL(f);
                };
                freeBlob();
                try {
                    blobUrl = URL.createObjectURL(f);
                    probe(blobUrl, viaReader);
                } catch (e) {
                    viaReader();
                }
            };

            const onPick = () => {
                if (err) err.hidden = true;
                const f = input.files && input.files[0];
                if (!f) return reset();
                if (!(OK_TYPES.includes(f.type) || OK_EXT.test(f.name))) {
                    return fail("Format harus PNG, JPG, atau WEBP.");
                }
                if (f.size > MAX_FILE_SIZE) {
                    return fail(
                        "Ukuran gambar maksimal 2 MB (file ini " +
                            kb(f.size) +
                            ").",
                    );
                }

                if (removeCheck) removeCheck.checked = false;
                dz.classList.remove("is-removing");
                dz.classList.add("has-file");
                title.textContent = "✓ " + f.name;
                meta.textContent = kb(f.size) + " · memuat pratinjau…";
                btn.textContent = "Ganti gambar";
                clear.hidden = false;
                coverState(true, "Siap diunggah");
                preview(f);
            };

            input.addEventListener("change", onPick);

            removeCheck?.addEventListener("change", () => {
                if (err) err.hidden = true;
                if (removeCheck.checked && dz.classList.contains("has-file")) {
                    reset();
                    return;
                }
                syncRemoveState();
            });

            clear.addEventListener("click", (e) => {
                e.preventDefault();
                if (err) err.hidden = true;
                reset();
            });

            ["dragenter", "dragover"].forEach((ev) =>
                dz.addEventListener(ev, () => dz.classList.add("is-drag")),
            );
            dz.addEventListener("dragleave", (ev) => {
                if (!dz.contains(ev.relatedTarget)) {
                    dz.classList.remove("is-drag");
                }
            });
            dz.addEventListener("drop", () => dz.classList.remove("is-drag"));

            reset();
        });
    };

    /* =====================================================
       GUARD SUBMIT (SYNC EDITOR & CEGAH DOUBLE SUBMIT)
       ===================================================== */
    const initSubmitGuard = (flushAndValidateEditor) => {
        const form = $("#fasilitasForm");
        const submitBtn = $("[data-submit-btn]", form || document);

        if (!form) return;

        let submitting = false;

        const restoreBtn = () => {
            submitting = false;
            if (!submitBtn) return;
            submitBtn.disabled = false;
            submitBtn.classList.remove("is-submitting");
            if (submitBtn.dataset.originalText) {
                submitBtn.textContent = submitBtn.dataset.originalText;
            }
        };

        form.addEventListener("submit", (event) => {
            if (submitting) {
                event.preventDefault();
                return;
            }

            if (flushAndValidateEditor && !flushAndValidateEditor()) {
                event.preventDefault();
                return;
            }

            submitting = true;
            if (submitBtn) {
                submitBtn.dataset.originalText = submitBtn.textContent.trim();
                submitBtn.disabled = true;
                submitBtn.classList.add("is-submitting");
                submitBtn.textContent = "Menyimpan…";
            }
        });

        window.addEventListener("pageshow", (event) => {
            if (event.persisted || submitting) {
                restoreBtn();
            }
        });
    };

    const boot = () => {
        initKategoriProdi();
        const flushAndValidateEditor = initFasilitasEditor();
        initDropzone();
        initSubmitGuard(flushAndValidateEditor);
        document.documentElement.setAttribute("data-fasilitas-js", "ok");
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", boot, { once: true });
    } else {
        boot();
    }
})();
