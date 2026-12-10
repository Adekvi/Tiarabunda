(() => {
    const wrap = document.querySelector(".mn-wrap");
    if (!wrap || wrap.dataset.mnBound === "1") return;
    wrap.dataset.mnBound = "1";

    const treeList = document.getElementById("mnTreeList");
    const searchInput = document.getElementById("mnSearchInput");
    const noMatchBox = document.getElementById("mnNoMatch");
    const previewBox = document.getElementById("mnPreviewBox");
    const toast = document.getElementById("mnToast");
    const toastText = document.getElementById("mnToastText");
    const csrfToken =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content") || "";

    const kpiContextLabel = document.getElementById("mnKpiContextLabel");
    const kpiContextMenus = document.getElementById("mnKpiContextMenus");
    const kpiContextSubs = document.getElementById("mnKpiContextSubs");
    const kpiLandingVal = document.getElementById("mnKpiLandingVal");
    const kpiAdminVal = document.getElementById("mnKpiAdminVal");

    let activeFilter = "all";
    let previewContext = "ngarep";
    let toastTimer = null;

    const escapeHtml = (str) =>
        String(str).replace(
            /[&<>"']/g,
            (ch) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#39;",
                })[ch],
        );

    const notify = (msg, isError = false) => {
        if (!toast || !toastText) return;
        toastText.textContent = msg;
        toast.style.background = isError ? "var(--err, #dc2626)" : "var(--ink)";
        toast.hidden = false;
        window.clearTimeout(toastTimer);
        toastTimer = window.setTimeout(() => {
            toast.hidden = true;
        }, 2600);
    };

    const getNodes = () =>
        treeList ? Array.from(treeList.querySelectorAll("[data-mn-node]")) : [];

    // --- 1. Filter Menu & Submenu Sesuai Konteks Tab ---
    const applyFilters = () => {
        if (!treeList) return;
        const q = (searchInput?.value || "").trim().toLowerCase();
        let visibleMenusCount = 0;
        let visibleNonSepMenusCount = 0;
        let visibleSubsCount = 0;

        getNodes().forEach((node) => {
            const isSep = node.dataset.sep === "1";
            const hay = node.dataset.search || "";
            const urip = node.dataset.urip === "1";
            const ngarep = node.dataset.ngarep === "1";
            const admin = node.dataset.admin === "1";
            const subs = Array.from(node.querySelectorAll("[data-mn-sub]"));

            // Filter submenu di dalam node ini sesuai tab
            let visibleSubInNode = 0;
            subs.forEach((subEl) => {
                const subUrip = subEl.dataset.urip === "1";
                const subNgarep = subEl.dataset.ngarep === "1";
                const subAdmin = subEl.dataset.admin === "1";
                const subHay = subEl.dataset.search || "";

                let subMatchTab = true;
                if (activeFilter === "ngarep")
                    subMatchTab = subUrip && subNgarep;
                else if (activeFilter === "admin")
                    subMatchTab = subUrip && subAdmin;
                else if (activeFilter === "nonaktif") subMatchTab = !subUrip;

                // Jika pencarian cocok dengan judul submenu, hanya tampilkan submenu yg cocok
                const parentMatchesOnly =
                    q !== "" &&
                    !(node.querySelector(".mn-node__head")?.textContent || "")
                        .toLowerCase()
                        .includes(q);
                const subMatchQuery = !parentMatchesOnly || subHay.includes(q);

                const showSub = subMatchTab && subMatchQuery;
                subEl.hidden = !showSub;
                if (showSub) visibleSubInNode++;
            });

            // Perbarui label jumlah submenu pada baris menu induk
            const subCountBadge = node.querySelector("[data-mn-sub-count]");
            if (subCountBadge) {
                subCountBadge.textContent =
                    activeFilter === "all" && !q
                        ? `${subs.length} submenu`
                        : `${visibleSubInNode} dari ${subs.length} submenu`;
            }

            // Tentukan apakah menu induk tampil
            const matchQuery = !q || hay.includes(q);
            let matchTab = true;

            if (activeFilter === "ngarep") {
                // Pemisah tidak pernah muncul di Landing Page
                matchTab = !isSep && urip && ngarep;
            } else if (activeFilter === "admin") {
                matchTab = urip && admin;
            } else if (activeFilter === "nonaktif") {
                matchTab = !urip || visibleSubInNode > 0;
            }

            const showNode = matchQuery && matchTab;
            node.hidden = !showNode;

            if (showNode) {
                visibleMenusCount++;
                if (!isSep) {
                    visibleNonSepMenusCount++;
                    visibleSubsCount += visibleSubInNode;
                }
            }
        });

        if (noMatchBox) {
            noMatchBox.hidden = visibleMenusCount > 0;
        }

        // Perbarui KPI dinamis sesuai tab yang sedang dipilih
        updateDynamicKpis(visibleNonSepMenusCount, visibleSubsCount);
    };

    // --- 2. Update Kartu KPI ---
    const updateDynamicKpis = (visibleMenus, visibleSubs) => {
        const nonSepNodes = getNodes().filter((n) => n.dataset.sep !== "1");

        const totalLanding = nonSepNodes.filter(
            (n) => n.dataset.urip === "1" && n.dataset.ngarep === "1",
        ).length;
        const totalAdmin = nonSepNodes.filter(
            (n) => n.dataset.urip === "1" && n.dataset.admin === "1",
        ).length;

        if (kpiLandingVal) kpiLandingVal.textContent = String(totalLanding);
        if (kpiAdminVal) kpiAdminVal.textContent = String(totalAdmin);

        const labelMap = {
            all: "SEMUA MENU TERDAFTAR",
            ngarep: "MENU LANDING PAGE AKTIF",
            admin: "MENU PANEL ADMIN AKTIF",
            nonaktif: "MENU / SUBMENU NONAKTIF",
        };

        if (kpiContextLabel) {
            kpiContextLabel.textContent =
                labelMap[activeFilter] || labelMap.all;
        }
        if (kpiContextMenus) {
            kpiContextMenus.textContent = String(visibleMenus);
        }
        if (kpiContextSubs) {
            kpiContextSubs.textContent = `Mencakup ${visibleSubs} submenu pada filter ini`;
        }
    };

    // --- 3. Render Pratinjau Navigasi Panel Kanan ---
    const renderPreview = () => {
        if (!previewBox) return;
        const items = [];

        getNodes().forEach((node) => {
            const isSep = node.dataset.sep === "1";
            const isUrip = node.dataset.urip === "1";
            const isVisible =
                previewContext === "ngarep"
                    ? !isSep && node.dataset.ngarep === "1"
                    : node.dataset.admin === "1";

            if (!isUrip || !isVisible) return;

            const title =
                node
                    .querySelector(".mn-node__head .mn-node__title-row strong")
                    ?.textContent?.trim() || "";
            if (!title) return;

            if (isSep) {
                items.push({ isSep: true, title, subs: [] });
                return;
            }

            const subs = [];
            node.querySelectorAll("[data-mn-sub]").forEach((subEl) => {
                const subUrip = subEl.dataset.urip === "1";
                const subVisible =
                    previewContext === "ngarep"
                        ? subEl.dataset.ngarep === "1"
                        : subEl.dataset.admin === "1";

                if (subUrip && subVisible) {
                    const subTitle =
                        subEl
                            .querySelector(".mn-node__title-row strong")
                            ?.textContent?.trim() || "";
                    if (subTitle) subs.push(subTitle);
                }
            });

            items.push({ isSep: false, title, subs });
        });

        if (items.length === 0) {
            previewBox.innerHTML = `<span class="mn-muted">Tidak ada menu aktif untuk ${
                previewContext === "ngarep" ? "Landing Page" : "Sidebar Admin"
            }.</span>`;
            return;
        }

        previewBox.innerHTML = items
            .map((item) => {
                if (item.isSep) {
                    return `<div class="mn-eyebrow" style="margin-top:6px;">${escapeHtml(item.title)}</div>`;
                }
                const subHtml =
                    item.subs.length > 0
                        ? `<div class="mn-pv-subs">${item.subs
                              .map((s) => `<span>• ${escapeHtml(s)}</span>`)
                              .join("")}</div>`
                        : "";
                return `<div class="mn-pv-group"><strong>${escapeHtml(item.title)}</strong>${subHtml}</div>`;
            })
            .join("");
    };

    const setPreviewContext = (ctx) => {
        previewContext = ctx;
        wrap.querySelectorAll("[data-mn-preview]").forEach((b) => {
            b.classList.toggle("is-active", b.dataset.mnPreview === ctx);
        });
        renderPreview();
    };

    // --- 4. Event Delegation ---
    wrap.addEventListener("click", (e) => {
        // Tab Filter Utama
        const filterBtn = e.target.closest("[data-mn-filter]");
        if (filterBtn) {
            wrap.querySelectorAll("[data-mn-filter]").forEach((t) =>
                t.classList.remove("is-active"),
            );
            filterBtn.classList.add("is-active");
            activeFilter = filterBtn.dataset.mnFilter || "all";

            // Sinkronkan pratinjau kanan saat memilih tab Landing Page atau Panel Admin
            if (activeFilter === "ngarep" || activeFilter === "admin") {
                setPreviewContext(activeFilter);
            }

            applyFilters();
            return;
        }

        // Tab Pratinjau Kanan
        const previewBtn = e.target.closest("[data-mn-preview]");
        if (previewBtn) {
            setPreviewContext(previewBtn.dataset.mnPreview || "ngarep");
            return;
        }

        // Accordion per Node
        const accBtn = e.target.closest("[data-mn-accordion]");
        if (accBtn) {
            const node = accBtn.closest("[data-mn-node]");
            const body = node?.querySelector("[data-mn-body]");
            if (!body) return;
            const expanded = accBtn.getAttribute("aria-expanded") === "true";
            accBtn.setAttribute("aria-expanded", expanded ? "false" : "true");
            body.hidden = expanded;
            return;
        }

        // Buka Semua Submenu
        if (e.target.closest("#mnExpandAllBtn")) {
            getNodes().forEach((node) => {
                const btn = node.querySelector("[data-mn-accordion]");
                const body = node.querySelector("[data-mn-body]");
                if (btn) btn.setAttribute("aria-expanded", "true");
                if (body) body.hidden = false;
            });
            return;
        }

        // Tutup Semua Submenu
        if (e.target.closest("#mnCollapseAllBtn")) {
            getNodes().forEach((node) => {
                const btn = node.querySelector("[data-mn-accordion]");
                const body = node.querySelector("[data-mn-body]");
                if (btn) btn.setAttribute("aria-expanded", "false");
                if (body) body.hidden = true;
            });
        }
    });

    searchInput?.addEventListener("input", applyFilters);

    // --- 5. Toggle Visibilitas (PATCH ke Server) ---
    wrap.addEventListener("change", async (e) => {
        const checkbox = e.target.closest("[data-mn-toggle]");
        if (!checkbox) return;

        const url = checkbox.dataset.url;
        const field = checkbox.dataset.field;
        const checked = checkbox.checked;
        const container =
            checkbox.closest("[data-mn-sub]") ||
            checkbox.closest("[data-mn-node]");

        const applyState = (val) => {
            if (!container || !field) return;
            const attrKey =
                field === "tampil_ngarep"
                    ? "ngarep"
                    : field === "tampil_admin"
                      ? "admin"
                      : "urip";
            container.dataset[attrKey] = val ? "1" : "0";
            if (attrKey === "urip") {
                container.classList.toggle("is-disabled", !val);
            }
            renderPreview();
            applyFilters();
        };

        applyState(checked);

        if (!url) return;
        checkbox.disabled = true;

        try {
            const res = await fetch(url, {
                method: "PATCH",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },
                body: JSON.stringify({ field, value: checked ? 1 : 0 }),
            });

            if (!res.ok) throw new Error("HTTP " + res.status);

            const labelMap = {
                urip: "Status aktif diperbarui.",
                tampil_ngarep: "Visibilitas Landing Page diperbarui.",
                tampil_admin: "Visibilitas Panel Admin diperbarui.",
            };
            notify(labelMap[field] || "Perubahan disimpan.");
        } catch (err) {
            checkbox.checked = !checked;
            applyState(!checked);
            notify("Gagal menyimpan perubahan ke server.", true);
        } finally {
            checkbox.disabled = false;
        }
    });

    renderPreview();
    applyFilters();
})();
