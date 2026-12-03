(function () {
    "use strict";

    const form = document.querySelector(".krr-form");
    const titleInput = document.getElementById("judhul");
    const descInput = document.getElementById("isi");
    const orderInput = document.getElementById("urutan");
    const uripInput = document.getElementById("urip");

    const previewTitle = document.getElementById("krrPreviewTitle");
    const previewDesc = document.getElementById("krrPreviewDesc");
    const previewOrder = document.getElementById("krrPreviewOrder");
    const previewStatus = document.getElementById("krrPreviewStatus");

    const rteBox = document.getElementById("isiRte");
    const editor = document.getElementById("isiEditor");
    const blockSelect = document.getElementById("rteBlockFormat");
    const wordCountEl = document.getElementById("rteWordCount");

    function truncate(str, max) {
        if (!str) return "";
        return str.length > max ? str.slice(0, max) + "…" : str;
    }

    function getPlainDesc() {
        if (!editor) return (descInput?.value || "").trim();
        return (editor.innerText || "").replace(/\s+/g, " ").trim();
    }

    function updatePreview() {
        if (previewTitle && titleInput) {
            previewTitle.textContent =
                titleInput.value.trim() || "Judul konten";
        }

        if (previewDesc) {
            const raw = getPlainDesc() || "Deskripsi akan tampil di sini.";
            previewDesc.textContent = truncate(raw, 90);
        }

        if (previewOrder && orderInput) {
            previewOrder.textContent = "Urutan: " + (orderInput.value || "0");
        }

        if (previewStatus && uripInput) {
            const on = uripInput.checked;
            previewStatus.classList.toggle("is-on", on);
            previewStatus.classList.toggle("is-off", !on);
            previewStatus.innerHTML = "<i></i> " + (on ? "Aktif" : "Nonaktif");
        }
    }

    function syncEditor() {
        if (editor && descInput) {
            const plain = getPlainDesc();
            descInput.value = plain === "" ? "" : editor.innerHTML.trim();

            if (wordCountEl) {
                const chars = plain.length;
                const words = plain === "" ? 0 : plain.split(" ").length;
                wordCountEl.textContent = `${words} kata · ${chars} karakter`;
            }
        }
        updatePreview();
    }

    function updateToolbarState() {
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
    }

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

    [titleInput, orderInput, uripInput].forEach((el) => {
        if (!el) return;
        el.addEventListener("input", updatePreview);
        el.addEventListener("change", updatePreview);
    });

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
