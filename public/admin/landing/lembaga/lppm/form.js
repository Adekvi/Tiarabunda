(function () {
    "use strict";

    const form = document.getElementById("lppmForm");
    const judhul = document.getElementById("judhul");
    const tandha = document.getElementById("tandha");
    const kategori = document.getElementById("kategori");
    const isi = document.getElementById("isi");
    const pelaksana = document.getElementById("meta_pelaksana");
    const tahun = document.getElementById("meta_tahun");

    const prevJudhul = document.getElementById("prevJudhul");
    const prevKategori = document.getElementById("prevKategori");
    const prevIsi = document.getElementById("prevIsi");
    const prevMeta = document.getElementById("prevMeta");

    // Elemen Rich Text Editor
    const rteBox = document.getElementById("isiRte");
    const editor = document.getElementById("isiEditor");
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

    const getPlainDesc = () => {
        if (!editor) return (isi?.value || "").replace(/<[^>]*>/g, "").trim();
        return (editor.innerText || "").replace(/\s+/g, " ").trim();
    };

    /* ---------- Slug Otomatis Realtime dari Judul ---------- */
    const syncTitleAndSlug = () => {
        if (!judhul || !tandha) return;
        const val = judhul.value.trim();
        tandha.value = toSlug(val);

        if (prevJudhul) {
            prevJudhul.textContent = val || "Judul Program / Layanan LPPM";
        }
    };

    if (judhul && tandha) {
        judhul.addEventListener("input", syncTitleAndSlug);
        syncTitleAndSlug();
    }

    /* ---------- Rich Text Editor & Pratinjau Isi ---------- */
    const syncEditor = () => {
        const plain = getPlainDesc();

        if (editor && isi) {
            isi.value = plain === "" ? "" : editor.innerHTML.trim();

            if (wordCountEl) {
                const chars = plain.length;
                const words =
                    plain === "" ? 0 : plain.split(" ").filter(Boolean).length;
                wordCountEl.textContent = `${words} kata · ${chars} karakter`;
            }
        }

        if (prevIsi) {
            prevIsi.textContent = plain
                ? plain.length > 120
                    ? plain.slice(0, 120) + "..."
                    : plain
                : "Ringkasan konten penelitian atau pengabdian masyarakat akan tampil di sini.";
        }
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
                    "Masukkan URL tautan (contoh: https://ojs.universitastiarabunda.ac.id):",
                    "https://",
                );
                if (url && /^(https?:\/\/|mailto:)/i.test(url.trim())) {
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
            if (confirm("Hapus seluruh isi deskripsi?")) {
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

    /* ---------- Kategori & Metadata Sidebar Preview ---------- */
    if (kategori && prevKategori) {
        kategori.addEventListener("change", function () {
            const opt = kategori.options[kategori.selectedIndex];
            prevKategori.textContent = opt ? opt.text : "LPPM";
            prevKategori.className = "lppm-badge " + kategori.value;
        });
    }

    function syncMeta() {
        if (!prevMeta) return;
        const parts = [pelaksana?.value.trim(), tahun?.value.trim()].filter(
            Boolean,
        );
        prevMeta.textContent = parts.length
            ? parts.join(" • ")
            : "Tim Pelaksana • Tahun";
    }

    pelaksana?.addEventListener("input", syncMeta);
    tahun?.addEventListener("input", syncMeta);

    form?.addEventListener("submit", () => {
        syncEditor();
        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.textContent = "Menyimpan...";
        }
    });

    syncEditor();
})();
