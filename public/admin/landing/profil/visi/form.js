(function () {
    function initVisimisiForm() {
        const form = document.getElementById("visimisiForm");
        if (!form || form.dataset.initialized === "1") return;
        form.dataset.initialized = "1";

        const bageanSelect = document.getElementById("bagean");
        const judhulInput = document.getElementById("judhul");
        const isiTextarea = document.getElementById("isi");
        const dhaptarTextarea = document.getElementById("dhaptar_text");
        const uripCheckbox = document.getElementById("urip");

        const sideStatusBadge = document.getElementById("sideStatusBadge");
        const sideBageanVal = document.getElementById("sideBageanVal");
        const sideCharVal = document.getElementById("sideCharVal");
        const sideWordVal = document.getElementById("sideWordVal");
        const sidePoinVal = document.getElementById("sidePoinVal");

        const checkJudhul = document.querySelector('[data-check="judhul"]');
        const checkIsi = document.querySelector('[data-check="isi"]');
        const checkDhaptar = document.querySelector('[data-check="dhaptar"]');

        function escapeHtml(str) {
            return str
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;");
        }

        function extractPlainText(html) {
            const tmp = document.createElement("div");
            tmp.innerHTML = html || "";
            return (tmp.textContent || tmp.innerText || "").trim();
        }

        function extractListLines(areaEl) {
            const liNodes = areaEl.querySelectorAll("li");
            if (liNodes.length > 0) {
                return Array.from(liNodes)
                    .map((li) => (li.textContent || "").trim())
                    .filter(Boolean);
            }
            const raw = (areaEl.innerText || "").trim();
            if (!raw) return [];
            return raw
                .split(/\r?\n+/)
                .map((line) => line.replace(/^[-•*]\s*/, "").trim())
                .filter(Boolean);
        }

        function updateSidebarStats() {
            const isiPlain = extractPlainText(isiTextarea?.value || "");
            const charLen = isiPlain.length;
            const wordLen =
                charLen > 0 ? isiPlain.split(/\s+/).filter(Boolean).length : 0;

            const poinLines = (dhaptarTextarea?.value || "")
                .split(/\r?\n+/)
                .map((s) => s.trim())
                .filter(Boolean);
            const poinLen = poinLines.length;

            if (sideCharVal) {
                sideCharVal.textContent = `${charLen.toLocaleString("id-ID")} karakter`;
            }
            if (sideWordVal) {
                sideWordVal.textContent = `${wordLen.toLocaleString("id-ID")} kata`;
            }
            if (sidePoinVal) {
                sidePoinVal.textContent = `${poinLen} poin`;
            }

            if (sideBageanVal && bageanSelect) {
                const labelMap = { visi: "Visi", misi: "Misi", nilai: "Nilai" };
                sideBageanVal.textContent =
                    labelMap[bageanSelect.value] || "Visi";
            }

            if (sideStatusBadge && uripCheckbox) {
                const isOn = uripCheckbox.checked;
                sideStatusBadge.textContent = isOn ? "Aktif" : "Nonaktif";
                sideStatusBadge.classList.toggle("ok", isOn);
                sideStatusBadge.classList.toggle("err", !isOn);
            }

            checkJudhul?.classList.toggle(
                "is-ok",
                (judhulInput?.value || "").trim().length >= 3,
            );
            checkIsi?.classList.toggle("is-ok", charLen > 0);
            checkDhaptar?.classList.toggle("is-ok", poinLen > 0);
        }

        // Inisialisasi setiap instance Rich Text Editor
        document.querySelectorAll("[data-rte-wrap]").forEach((wrap) => {
            const textarea = wrap.querySelector("textarea[data-rte-fallback]");
            const rteBox = wrap.querySelector("[data-rte]");
            const area = wrap.querySelector("[data-rte-area]");
            const countEl = wrap.querySelector("[data-rte-count]");
            const toolbarBtns = wrap.querySelectorAll(".rb[data-cmd]");
            const mode = wrap.getAttribute("data-rte-mode") || "rich";

            if (!textarea || !rteBox || !area) return;

            rteBox.hidden = false;

            // Muat konten awal dari textarea ke editor
            const initialVal = (textarea.value || "").trim();
            if (initialVal !== "") {
                if (mode === "list") {
                    const lines = initialVal
                        .split(/\r?\n+/)
                        .map((l) => l.trim())
                        .filter(Boolean);
                    if (lines.length > 0) {
                        area.innerHTML =
                            "<ul>" +
                            lines
                                .map((line) => `<li>${escapeHtml(line)}</li>`)
                                .join("") +
                            "</ul>";
                    }
                } else {
                    const hasTags = /<[a-z][\s\S]*>/i.test(initialVal);
                    area.innerHTML = hasTags
                        ? initialVal
                        : initialVal
                              .split(/\r?\n+/)
                              .map((p) => `<p>${escapeHtml(p)}</p>`)
                              .join("");
                }
            }

            function syncFromEditor() {
                const plain = extractPlainText(area.innerHTML);
                const isEmpty = plain.length === 0;
                area.classList.toggle("is-empty", isEmpty);

                if (mode === "list") {
                    const lines = extractListLines(area);
                    textarea.value = lines.join("\n");
                    if (countEl) {
                        countEl.textContent = `${lines.length} poin`;
                    }
                } else {
                    textarea.value = isEmpty ? "" : area.innerHTML.trim();
                    const words = isEmpty
                        ? 0
                        : plain.split(/\s+/).filter(Boolean).length;
                    if (countEl) {
                        countEl.textContent = `${words} kata`;
                    }
                }

                updateSidebarStats();
            }

            function updateToolbarState() {
                toolbarBtns.forEach((btn) => {
                    const cmd = btn.getAttribute("data-cmd");
                    if (!cmd || cmd === "removeFormat") return;
                    try {
                        const active = document.queryCommandState(cmd);
                        btn.classList.toggle("is-active", active);
                    } catch (_) {
                        // Abaikan jika browser tidak mendukung queryCommandState pada command tertentu
                    }
                });
            }

            toolbarBtns.forEach((btn) => {
                btn.addEventListener("mousedown", (e) => {
                    // Mencegah hilangnya seleksi teks saat tombol toolbar diklik
                    e.preventDefault();
                });

                btn.addEventListener("click", () => {
                    const cmd = btn.getAttribute("data-cmd");
                    if (!cmd) return;
                    area.focus();
                    document.execCommand(cmd, false, null);
                    syncFromEditor();
                    updateToolbarState();
                });
            });

            area.addEventListener("input", () => {
                syncFromEditor();
                updateToolbarState();
            });

            area.addEventListener("keyup", updateToolbarState);
            area.addEventListener("mouseup", updateToolbarState);
            area.addEventListener("focus", updateToolbarState);

            // Pastikan paste berupa teks bersih agar gaya tema gelap tidak rusak
            area.addEventListener("paste", (e) => {
                e.preventDefault();
                const text = e.clipboardData?.getData("text/plain") || "";
                document.execCommand("insertText", false, text);
                syncFromEditor();
            });

            // Simpan fungsi sinkronisasi di elemen untuk dipanggil saat submit
            wrap._syncRte = syncFromEditor;
            syncFromEditor();
        });

        judhulInput?.addEventListener("input", updateSidebarStats);
        bageanSelect?.addEventListener("change", updateSidebarStats);
        uripCheckbox?.addEventListener("change", updateSidebarStats);

        form.addEventListener("submit", () => {
            document.querySelectorAll("[data-rte-wrap]").forEach((wrap) => {
                if (typeof wrap._syncRte === "function") {
                    wrap._syncRte();
                }
            });
        });

        updateSidebarStats();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initVisimisiForm);
    } else {
        initVisimisiForm();
    }
})();
