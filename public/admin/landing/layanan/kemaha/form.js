(function () {
    const form = document.getElementById("kmhForm");
    if (!form) return;

    const fields = {
        judhul: form.querySelector("#judhul"),
        isi: form.querySelector("#isi"),
        kontak: form.querySelector("#kontak"),
        email: form.querySelector("#email"),
        lokasi: form.querySelector("#lokasi"),
        url_portal: form.querySelector("#url_portal"),
    };

    const checklist = document.querySelectorAll("#kmhChecklist li");
    const progressBar = document.getElementById("kmhProgressBar");
    const progressText = document.getElementById("kmhProgressText");
    const pubRow = document.getElementById("kmhPubRow");
    const pubLabel = document.getElementById("kmhPubLabel");
    const pubDesc = document.getElementById("kmhPubDesc");
    const urip = form.querySelector("#urip");

    const previewMap = {
        kontak: document.getElementById("kmhPreviewKontak"),
        email: document.getElementById("kmhPreviewEmail"),
        lokasi: document.getElementById("kmhPreviewLokasi"),
        url_portal: document.getElementById("kmhPreviewUrl"),
    };

    // Elemen Rich Text Editor
    const rteBox = document.getElementById("isiRte");
    const editor = document.getElementById("isiEditor");
    const blockSelect = document.getElementById("rteBlockFormat");
    const wordCountEl = document.getElementById("rteWordCount");

    function getPlainDesc() {
        if (!editor) return (fields.isi?.value || "").trim();
        return (editor.innerText || "").replace(/\s+/g, " ").trim();
    }

    function syncEditor() {
        if (editor && fields.isi) {
            const plain = getPlainDesc();
            fields.isi.value = plain === "" ? "" : editor.innerHTML.trim();

            if (wordCountEl) {
                const chars = plain.length;
                const words = plain === "" ? 0 : plain.split(" ").length;
                wordCountEl.textContent = `${words} kata · ${chars} karakter`;
            }
        }
        update();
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

    function setPreview(el, val) {
        if (!el) return;
        const filled = val && val.trim().length > 0;
        el.textContent = filled ? val.trim() : "—";
        el.classList.toggle("is-filled", filled);
    }

    function update() {
        let done = 0;
        checklist.forEach((li) => {
            const key = li.dataset.check;
            const filled =
                key === "isi"
                    ? getPlainDesc().length > 0
                    : Boolean(
                          fields[key] && fields[key].value.trim().length > 0,
                      );
            li.classList.toggle("done", filled);
            if (filled) done++;
        });

        const pct = Math.round((done / checklist.length) * 100);
        if (progressBar) progressBar.style.width = pct + "%";
        if (progressText) progressText.textContent = pct + "%";

        Object.entries(previewMap).forEach(([key, el]) => {
            setPreview(el, fields[key]?.value || "");
        });

        if (pubRow && urip) {
            const on = urip.checked;
            pubRow.classList.toggle("is-off", !on);
            pubLabel.textContent = on ? "Tampil di publik" : "Disembunyikan";
            pubDesc.textContent = on
                ? "Konten akan muncul di landing page kemahasiswaan."
                : "Konten tersimpan namun tidak tampil di landing page.";
        }
    }

    Object.entries(fields).forEach(([key, el]) => {
        if (el && key !== "isi") {
            el.addEventListener("input", update);
        }
    });
    if (urip) urip.addEventListener("change", update);

    form.addEventListener("submit", () => {
        syncEditor();
        const btn = form.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.textContent = "Menyimpan...";
        }
    });

    syncEditor();
})();
