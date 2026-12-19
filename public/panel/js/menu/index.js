(() => {
    const wrap = document.querySelector(".mn-wrap");
    if (!wrap || wrap.dataset.mnBound === "1") return;
    wrap.dataset.mnBound = "1";

    const viewSelect = document.getElementById("mnViewSelect");
    const backToPickerBtn = document.getElementById("mnBackToPickerBtn");
    const selectPrompt = document.getElementById("mnSelectPrompt");
    const workspace = document.getElementById("mnWorkspace");
    const treeList = document.getElementById("mnTreeList");
    const searchInput = document.getElementById("mnSearchInput");
    const filterTabs = document.getElementById("mnFilterTabs");
    const noMatchBox = document.getElementById("mnNoMatch");

    const ctxEyebrow = document.getElementById("mnContextEyebrow");
    const ctxTitle = document.getElementById("mnContextTitle");
    const ctxDesc = document.getElementById("mnContextDesc");
    const ctxStats = document.getElementById("mnContextStats");

    const previewEyebrow = document.getElementById("mnPreviewEyebrow");
    const previewTitle = document.getElementById("mnPreviewTitle");
    const previewBox = document.getElementById("mnPreviewBox");

    const kpiLandingVal = document.getElementById("mnKpiLandingVal");
    const kpiAdminVal = document.getElementById("mnKpiAdminVal");

    const toast = document.getElementById("mnToast");
    const toastText = document.getElementById("mnToastText");
    const csrfToken =
        document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute("content") || "";

    let selectedTarget = "";
    let activeTab = "all";
    let masterPreviewCtx = "ngarep";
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

    const parseRoles = (raw) =>
        String(raw || "")
            .split(",")
            .map((r) => r.trim().toLowerCase())
            .filter(Boolean);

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

    const getMode = () => {
        if (!selectedTarget) return "idle";
        if (selectedTarget.startsWith("role:")) return "role";
        return selectedTarget; // "landing" | "master"
    };

    const getSelectedRoleKey = () =>
        selectedTarget.startsWith("role:") ? selectedTarget.slice(5) : "";

    const getRoleMeta = (roleKey) => {
        const opt = viewSelect?.querySelector(
            `option[data-role-option="${CSS.escape(roleKey)}"]`,
        );
        return {
            key: roleKey,
            label: opt?.dataset.label || roleKey,
            isSuper: opt?.dataset.isSuper === "1",
        };
    };

    const getNodesData = () => {
        if (!treeList) return [];
        return Array.from(treeList.querySelectorAll("[data-mn-node]")).map(
            (el) => ({
                el,
                isSep: el.dataset.sep === "1",
                tandha: (el.dataset.tandha || "").toLowerCase(),
                title:
                    el.dataset.title ||
                    el
                        .querySelector(
                            ".mn-node__head .mn-node__title-row strong",
                        )
                        ?.textContent?.trim() ||
                    "",
                hasRoute: el.dataset.hasRoute === "1",
                urip: el.dataset.urip === "1",
                ngarep: el.dataset.ngarep === "1",
                admin: el.dataset.admin === "1",
                roles: parseRoles(el.dataset.roles),
                parentSearch: (el.dataset.parentSearch || "").toLowerCase(),
                search: (el.dataset.search || "").toLowerCase(),
                subs: Array.from(el.querySelectorAll("[data-mn-sub]")).map(
                    (subEl) => ({
                        el: subEl,
                        title:
                            subEl.dataset.title ||
                            subEl
                                .querySelector(".mn-node__title-row strong")
                                ?.textContent?.trim() ||
                            "",
                        urip: subEl.dataset.urip === "1",
                        ngarep: subEl.dataset.ngarep === "1",
                        admin: subEl.dataset.admin === "1",
                        roles: parseRoles(subEl.dataset.roles),
                        search: (subEl.dataset.search || "").toLowerCase(),
                    }),
                ),
            }),
        );
    };

    /* =====================================================
       EVALUASI HAK AKSES ROLE (IDENTIK DENGAN MenuService)
       ===================================================== */
    const evaluateForRole = (nodes, roleKey) => {
        const meta = getRoleMeta(roleKey);
        const bypass = meta.isSuper;

        const entries = nodes.map((node) => {
            if (node.isSep) {
                return {
                    node,
                    status: "inactive",
                    reason: "",
                    subEntries: [],
                };
            }

            const parentHasRole = bypass || node.roles.includes(roleKey);
            const activeAdminSubs = node.subs.filter((s) => s.urip && s.admin);
            const isGroupInAdmin = activeAdminSubs.length > 0;

            const subEntries = node.subs.map((sub) => {
                const subHasRole = bypass || sub.roles.includes(roleKey);

                if (!sub.urip) {
                    return {
                        sub,
                        status: "inactive",
                        label: "Nonaktif Global",
                        reason: "Submenu dimatikan di Master Menu.",
                    };
                }
                if (!sub.admin) {
                    return {
                        sub,
                        status: "inactive",
                        label: "Bukan Admin",
                        reason: "Tampil di Admin dimatikan pada submenu ini.",
                    };
                }
                if (!subHasRole) {
                    return {
                        sub,
                        status: "denied",
                        label: "Tidak Diizinkan",
                        reason: `Role ${meta.label} belum diberi akses submenu ini.`,
                    };
                }
                if (!node.urip) {
                    return {
                        sub,
                        status: "blocked",
                        label: "Tertahan Induk",
                        reason: "Menu induk sedang nonaktif global.",
                    };
                }
                if (!node.admin) {
                    return {
                        sub,
                        status: "blocked",
                        label: "Tertahan Induk",
                        reason: "Menu induk disembunyikan dari panel admin.",
                    };
                }
                if (!parentHasRole) {
                    return {
                        sub,
                        status: "blocked",
                        label: "Tertahan Induk",
                        reason: `Role ${meta.label} belum diberi akses ke menu induk "${node.title}".`,
                    };
                }

                return {
                    sub,
                    status: "active",
                    label: "Tampil",
                    reason: bypass
                        ? "Akses penuh Super Administrator."
                        : "Diizinkan dan tampil di sidebar.",
                };
            });

            const activeSubCount = subEntries.filter(
                (se) => se.status === "active",
            ).length;

            let status = "active";
            let label = "Tampil";
            let reason = "";

            if (!node.urip) {
                status = "inactive";
                label = "Nonaktif Global";
                reason = "Menu dimatikan di Master Menu.";
            } else if (!node.admin) {
                status = "inactive";
                label = "Bukan Admin";
                reason = "Tampil di Admin dimatikan pada menu ini.";
            } else if (isGroupInAdmin) {
                if (!parentHasRole) {
                    status = "denied";
                    label = "Tidak Diizinkan";
                    reason = `Role ${meta.label} belum diberi akses ke menu induk ini.`;
                } else if (activeSubCount === 0) {
                    status = "blocked";
                    label = "Tersembunyi";
                    reason = `Belum ada submenu aktif yang diizinkan untuk ${meta.label}.`;
                } else {
                    status = "active";
                    label = "Tampil";
                    reason = `${activeSubCount} dari ${node.subs.length} submenu tampil di sidebar.`;
                }
            } else if (!node.hasRoute) {
                status = "blocked";
                label = "Tanpa Rute";
                reason = "Belum memiliki rute maupun submenu admin aktif.";
            } else if (!parentHasRole) {
                status = "denied";
                label = "Tidak Diizinkan";
                reason = `Role ${meta.label} belum diberi akses ke menu ini.`;
            } else {
                status = "active";
                label = "Tampil";
                reason = bypass
                    ? "Akses penuh Super Administrator."
                    : "Diizinkan dan tampil di sidebar.";
            }

            return {
                node,
                status,
                label,
                reason,
                subEntries,
                activeSubCount,
            };
        });

        // Evaluasi separator mundur agar identik dengan pruneEmptySeparators() di MenuService
        let hasActiveBelow = false;
        for (let i = entries.length - 1; i >= 0; i--) {
            const entry = entries[i];
            if (!entry.node.isSep) {
                if (entry.status === "active") hasActiveBelow = true;
                continue;
            }

            if (!entry.node.urip) {
                entry.status = "inactive";
                entry.label = "Nonaktif Global";
                entry.reason = "Pemisah dimatikan di Master Menu.";
            } else if (!entry.node.admin) {
                entry.status = "inactive";
                entry.label = "Bukan Admin";
                entry.reason = "Pemisah disembunyikan dari panel admin.";
            } else if (hasActiveBelow) {
                entry.status = "active";
                entry.label = "Tampil Otomatis";
                entry.reason = "Ada menu aktif di bawah pemisah ini.";
                hasActiveBelow = false;
            } else {
                entry.status = "blocked";
                entry.label = "Tersembunyi";
                entry.reason =
                    "Disembunyikan otomatis karena tidak ada menu aktif di bawahnya.";
            }
        }

        const nonSepEntries = entries.filter((e) => !e.node.isSep);
        const activeMenus = nonSepEntries.filter(
            (e) => e.status === "active",
        ).length;
        const inactiveMenus = nonSepEntries.length - activeMenus;
        const activeSubs = nonSepEntries.reduce(
            (acc, e) => acc + e.activeSubCount,
            0,
        );
        const totalSubs = nonSepEntries.reduce(
            (acc, e) => acc + e.subEntries.length,
            0,
        );

        return {
            meta,
            entries,
            activeMenus,
            inactiveMenus,
            totalMenus: nonSepEntries.length,
            activeSubs,
            totalSubs,
        };
    };

    /* =====================================================
       EVALUASI LANDING PAGE
       ===================================================== */
    const evaluateForLanding = (nodes) => {
        const entries = nodes.map((node) => {
            if (node.isSep) {
                return {
                    node,
                    status: "skip",
                    label: "",
                    reason: "",
                    subEntries: [],
                    activeSubCount: 0,
                };
            }

            const activeLandingSubs = node.subs.filter(
                (s) => s.urip && s.ngarep,
            );

            const subEntries = node.subs.map((sub) => {
                if (!sub.urip) {
                    return {
                        sub,
                        status: "inactive",
                        label: "Nonaktif",
                        reason: "Submenu sedang dimatikan.",
                    };
                }
                if (!sub.ngarep) {
                    return {
                        sub,
                        status: "inactive",
                        label: "Disembunyikan",
                        reason: "Sakelar Landing dimatikan.",
                    };
                }
                if (!node.urip) {
                    return {
                        sub,
                        status: "blocked",
                        label: "Tertahan Induk",
                        reason: "Menu induk sedang nonaktif.",
                    };
                }
                if (!node.ngarep) {
                    return {
                        sub,
                        status: "blocked",
                        label: "Tertahan Induk",
                        reason: "Menu induk disembunyikan dari Landing Page.",
                    };
                }

                return {
                    sub,
                    status: "active",
                    label: "Tampil Publik",
                    reason: "Tampil di dropdown navbar landing.",
                };
            });

            const activeSubCount = subEntries.filter(
                (se) => se.status === "active",
            ).length;

            let status = "active";
            let label = "Tampil Publik";
            let reason = "";

            if (!node.urip) {
                status = "inactive";
                label = "Nonaktif";
                reason = "Menu sedang dimatikan.";
            } else if (!node.ngarep) {
                status = "inactive";
                label = "Disembunyikan";
                reason = "Sakelar Landing dimatikan.";
            } else if (
                activeLandingSubs.length === 0 &&
                !node.hasRoute &&
                node.tandha !== "beranda"
            ) {
                status = "blocked";
                label = "Tanpa Rute";
                reason = "Belum memiliki rute maupun submenu landing aktif.";
            } else {
                status = "active";
                label = "Tampil Publik";
                reason =
                    activeSubCount > 0
                        ? `${activeSubCount} submenu tampil di navbar.`
                        : "Tampil sebagai tautan di navbar.";
            }

            return {
                node,
                status,
                label,
                reason,
                subEntries,
                activeSubCount,
            };
        });

        const nonSepEntries = entries.filter((e) => !e.node.isSep);
        const activeMenus = nonSepEntries.filter(
            (e) => e.status === "active",
        ).length;
        const inactiveMenus = nonSepEntries.length - activeMenus;
        const activeSubs = nonSepEntries.reduce(
            (acc, e) => acc + e.activeSubCount,
            0,
        );
        const totalSubs = nonSepEntries.reduce(
            (acc, e) => acc + e.subEntries.length,
            0,
        );

        return {
            entries,
            activeMenus,
            inactiveMenus,
            totalMenus: nonSepEntries.length,
            activeSubs,
            totalSubs,
        };
    };

    /* =====================================================
       UPDATE KPI GLOBAL & STATISTIK KARTU ROLE
       ===================================================== */
    const updateGlobalAndCardStats = () => {
        const nodes = getNodesData();
        const nonSepNodes = nodes.filter((n) => !n.isSep);

        if (kpiLandingVal) {
            kpiLandingVal.textContent = String(
                nonSepNodes.filter((n) => n.urip && n.ngarep).length,
            );
        }
        if (kpiAdminVal) {
            kpiAdminVal.textContent = String(
                nonSepNodes.filter((n) => n.urip && n.admin).length,
            );
        }

        // Update kartu & label option untuk setiap role
        wrap.querySelectorAll("[data-role-option]").forEach((opt) => {
            const roleKey = opt.dataset.roleOption;
            const res = evaluateForRole(nodes, roleKey);
            opt.textContent = `${res.meta.label} (${res.activeMenus} menu · ${res.activeSubs} sub aktif)`;

            const statEl = wrap.querySelector(
                `[data-role-stat="${CSS.escape(roleKey)}"]`,
            );
            if (statEl) {
                statEl.textContent = `${res.activeMenus} menu & ${res.activeSubs} submenu aktif · ${res.inactiveMenus} tidak tampil`;
            }

            const barEl = wrap.querySelector(
                `[data-role-bar="${CSS.escape(roleKey)}"]`,
            );
            if (barEl) {
                const pct =
                    res.totalMenus > 0
                        ? Math.round((res.activeMenus / res.totalMenus) * 100)
                        : 0;
                barEl.style.width = `${pct}%`;
            }
        });

        const landingRes = evaluateForLanding(nodes);
        const landingStatEl = wrap.querySelector('[data-mode-stat="landing"]');
        if (landingStatEl) {
            landingStatEl.textContent = `${landingRes.activeMenus} menu & ${landingRes.activeSubs} submenu tampil · ${landingRes.inactiveMenus} tidak tampil`;
        }
    };

    /* =====================================================
       DEKORASI STATUS BARIS & BANNER KONTEKS
       ===================================================== */
    const setStatusPill = (container, status, label, reason) => {
        const pill = container.querySelector("[data-mn-status-pill]");
        const reasonEl = container.querySelector("[data-mn-reason]");

        container.classList.remove(
            "is-row-active",
            "is-row-denied",
            "is-row-blocked",
            "is-row-inactive",
        );

        if (status) {
            container.classList.add(`is-row-${status}`);
        }

        if (pill) {
            pill.className = "mn-status-pill";
            if (status) pill.classList.add(`is-${status}`);

            const prefix =
                status === "active"
                    ? "✓ "
                    : status === "denied"
                      ? "✕ "
                      : status === "blocked"
                        ? "⚠ "
                        : "";
            pill.textContent = label ? prefix + label : "—";
        }

        if (reasonEl) {
            if (reason) {
                reasonEl.textContent = reason;
                reasonEl.hidden = false;
            } else {
                reasonEl.textContent = "";
                reasonEl.hidden = true;
            }
        }
    };

    const renderTabs = (items) => {
        if (!filterTabs) return;
        filterTabs.innerHTML = items
            .map(
                (t) =>
                    `<button type="button" class="mn-tab${
                        activeTab === t.key ? " is-active" : ""
                    }" data-mn-filter="${escapeHtml(t.key)}">${escapeHtml(
                        t.label,
                    )} (${t.count})</button>`,
            )
            .join("");
    };

    const renderPreviewFromEntries = (eyebrow, title, entries) => {
        if (previewEyebrow) previewEyebrow.textContent = eyebrow;
        if (previewTitle) previewTitle.textContent = title;
        if (!previewBox) return;

        const visibleItems = entries.filter((e) => e.status === "active");

        if (visibleItems.length === 0) {
            previewBox.innerHTML =
                '<span class="mn-pv-empty">Tidak ada menu yang tampil pada tampilan ini.</span>';
            return;
        }

        previewBox.innerHTML = visibleItems
            .map((entry) => {
                if (entry.node.isSep) {
                    return `<div class="mn-eyebrow mn-pv-sep">${escapeHtml(
                        entry.node.title,
                    )}</div>`;
                }

                const activeSubs = entry.subEntries
                    .filter((se) => se.status === "active")
                    .map((se) => se.sub.title);

                const subHtml =
                    activeSubs.length > 0
                        ? `<div class="mn-pv-subs">${activeSubs
                              .map((s) => `<span>• ${escapeHtml(s)}</span>`)
                              .join("")}</div>`
                        : "";

                return `<div class="mn-pv-group"><strong>${escapeHtml(
                    entry.node.title,
                )}</strong>${subHtml}</div>`;
            })
            .join("");
    };

    /* =====================================================
       APPLY VIEW UTAMA (ROLE / LANDING / MASTER)
       ===================================================== */
    const applyView = ({ autoExpand = false } = {}) => {
        const mode = getMode();
        wrap.dataset.mode = mode;

        if (mode === "idle") {
            if (selectPrompt) selectPrompt.hidden = false;
            if (workspace) workspace.hidden = true;
            if (backToPickerBtn) backToPickerBtn.hidden = true;
            updateGlobalAndCardStats();
            return;
        }

        if (selectPrompt) selectPrompt.hidden = true;
        if (workspace) workspace.hidden = false;
        if (backToPickerBtn) backToPickerBtn.hidden = false;

        const nodes = getNodesData();
        const q = (searchInput?.value || "").trim().toLowerCase();
        let visibleNodesCount = 0;

        if (mode === "role") {
            const roleKey = getSelectedRoleKey();
            const res = evaluateForRole(nodes, roleKey);

            if (ctxEyebrow) ctxEyebrow.textContent = "INSPEKSI HAK AKSES ROLE";
            if (ctxTitle) ctxTitle.textContent = res.meta.label;
            if (ctxDesc) {
                ctxDesc.textContent = res.meta.isSuper
                    ? "Super Administrator otomatis dapat mengakses semua menu panel admin yang Aktif dan Tampil di Admin. Untuk mematikan menu global, buka mode Semua Master Menu."
                    : "Menampilkan menu yang benar-benar tampil dan tidak tampil di sidebar role ini. Klik 'Atur Izin' untuk mengubah hak akses, atau buka Semua Master Menu untuk sakelar global.";
            }
            if (ctxStats) {
                ctxStats.innerHTML =
                    `<span class="mn-ctx-chip is-ok">✓ ${res.activeMenus} menu · ${res.activeSubs} sub tampil</span>` +
                    `<span class="mn-ctx-chip is-err">✕ ${res.inactiveMenus} menu tidak tampil</span>`;
            }

            renderTabs([
                { key: "all", label: "Semua", count: res.totalMenus },
                {
                    key: "active",
                    label: "Aktif / Tampil",
                    count: res.activeMenus,
                },
                {
                    key: "inactive",
                    label: "Tidak Tampil",
                    count: res.inactiveMenus,
                },
            ]);

            renderPreviewFromEntries(
                "SIMULASI SIDEBAR",
                res.meta.label,
                res.entries,
            );

            res.entries.forEach((entry) => {
                const { node, subEntries } = entry;
                setStatusPill(node.el, entry.status, entry.label, entry.reason);

                let visibleSubsInNode = 0;
                let hasInactiveSub = false;
                let hasActiveSub = false;

                subEntries.forEach((se) => {
                    setStatusPill(se.sub.el, se.status, se.label, se.reason);

                    if (se.status === "active") hasActiveSub = true;
                    else hasInactiveSub = true;

                    let matchTab = true;
                    if (activeTab === "active")
                        matchTab = se.status === "active";
                    else if (activeTab === "inactive")
                        matchTab = se.status !== "active";

                    const parentMatchesQuery =
                        q !== "" && node.parentSearch.includes(q);
                    const subMatchesQuery =
                        !q || parentMatchesQuery || se.sub.search.includes(q);

                    const showSub = matchTab && subMatchesQuery;
                    se.sub.el.hidden = !showSub;
                    if (showSub) visibleSubsInNode++;
                });

                const subBadge = node.el.querySelector("[data-mn-sub-count]");
                if (subBadge) {
                    subBadge.textContent =
                        activeTab === "all" && !q
                            ? `${entry.activeSubCount}/${subEntries.length} sub aktif`
                            : `${visibleSubsInNode}/${subEntries.length} sub`;
                }

                const matchQuery = !q || node.search.includes(q);
                let matchTab = true;

                if (node.isSep) {
                    if (activeTab === "active") {
                        matchTab = entry.status === "active";
                    } else if (activeTab === "inactive") {
                        // Di tab Tidak Tampil, sembunyikan separator yang hanya tersembunyi otomatis
                        matchTab = entry.status === "inactive";
                    } else {
                        matchTab = true;
                    }
                } else if (activeTab === "active") {
                    matchTab = entry.status === "active";
                } else if (activeTab === "inactive") {
                    matchTab =
                        entry.status !== "active" || visibleSubsInNode > 0;
                }

                const showNode = matchQuery && matchTab;
                node.el.hidden = !showNode;
                if (showNode) visibleNodesCount++;

                // Auto-expand saat berganti role atau mencari submenu spesifik
                if (!node.isSep) {
                    const shouldExpand =
                        (q !== "" &&
                            !node.parentSearch.includes(q) &&
                            visibleSubsInNode > 0) ||
                        (autoExpand &&
                            showNode &&
                            subEntries.length > 0 &&
                            (hasActiveSub ||
                                (activeTab === "inactive" && hasInactiveSub)));

                    if (autoExpand || q !== "") {
                        const accBtn = node.el.querySelector(
                            "[data-mn-accordion]",
                        );
                        const body = node.el.querySelector("[data-mn-body]");
                        if (accBtn && body) {
                            accBtn.setAttribute(
                                "aria-expanded",
                                shouldExpand ? "true" : "false",
                            );
                            body.hidden = !shouldExpand;
                        }
                    }
                }
            });
        } else if (mode === "landing") {
            const res = evaluateForLanding(nodes);

            if (ctxEyebrow) ctxEyebrow.textContent = "NAVIGASI PUBLIK";
            if (ctxTitle) ctxTitle.textContent = "Landing Page (Publik)";
            if (ctxDesc) {
                ctxDesc.textContent =
                    "Atur menu dan submenu yang tampil di navbar portal publik. Sakelar Aktif mematikan menu secara global.";
            }
            if (ctxStats) {
                ctxStats.innerHTML =
                    `<span class="mn-ctx-chip is-pri">✓ ${res.activeMenus} menu · ${res.activeSubs} sub publik</span>` +
                    `<span class="mn-ctx-chip">✕ ${res.inactiveMenus} tidak tampil</span>`;
            }

            renderTabs([
                { key: "all", label: "Semua", count: res.totalMenus },
                {
                    key: "active",
                    label: "Tampil Publik",
                    count: res.activeMenus,
                },
                {
                    key: "inactive",
                    label: "Tidak Tampil",
                    count: res.inactiveMenus,
                },
            ]);

            renderPreviewFromEntries(
                "SIMULASI NAVBAR",
                "Landing Page",
                res.entries,
            );

            res.entries.forEach((entry) => {
                const { node, subEntries } = entry;
                if (node.isSep) {
                    node.el.hidden = true;
                    return;
                }

                setStatusPill(node.el, entry.status, entry.label, entry.reason);

                let visibleSubsInNode = 0;
                subEntries.forEach((se) => {
                    setStatusPill(se.sub.el, se.status, se.label, se.reason);

                    let matchTab = true;
                    if (activeTab === "active")
                        matchTab = se.status === "active";
                    else if (activeTab === "inactive")
                        matchTab = se.status !== "active";

                    const parentMatchesQuery =
                        q !== "" && node.parentSearch.includes(q);
                    const subMatchesQuery =
                        !q || parentMatchesQuery || se.sub.search.includes(q);

                    const showSub = matchTab && subMatchesQuery;
                    se.sub.el.hidden = !showSub;
                    if (showSub) visibleSubsInNode++;
                });

                const subBadge = node.el.querySelector("[data-mn-sub-count]");
                if (subBadge) {
                    subBadge.textContent = `${entry.activeSubCount}/${subEntries.length} sub publik`;
                }

                const matchQuery = !q || node.search.includes(q);
                let matchTab = true;
                if (activeTab === "active")
                    matchTab = entry.status === "active";
                else if (activeTab === "inactive")
                    matchTab =
                        entry.status !== "active" || visibleSubsInNode > 0;

                const showNode = matchQuery && matchTab;
                node.el.hidden = !showNode;
                if (showNode) visibleNodesCount++;

                if (autoExpand || q !== "") {
                    const shouldExpand =
                        q !== "" &&
                        !node.parentSearch.includes(q) &&
                        visibleSubsInNode > 0;
                    const accBtn = node.el.querySelector("[data-mn-accordion]");
                    const body = node.el.querySelector("[data-mn-body]");
                    if (accBtn && body) {
                        accBtn.setAttribute(
                            "aria-expanded",
                            shouldExpand ? "true" : "false",
                        );
                        body.hidden = !shouldExpand;
                    }
                }
            });
        } else {
            // Mode MASTER: pengelolaan lengkap seluruh menu & sakelar global
            const nonSepNodes = nodes.filter((n) => !n.isSep);
            const ngarepCount = nonSepNodes.filter(
                (n) => n.urip && n.ngarep,
            ).length;
            const adminCount = nonSepNodes.filter(
                (n) => n.urip && n.admin,
            ).length;
            const offCount = nonSepNodes.filter((n) => !n.urip).length;

            if (ctxEyebrow) ctxEyebrow.textContent = "MODE PENGELOLAAN";
            if (ctxTitle) ctxTitle.textContent = "Semua Master Menu";
            if (ctxDesc) {
                ctxDesc.textContent =
                    "Perubahan sakelar Aktif, Landing, dan Admin di sini berlaku global untuk seluruh role dan portal publik.";
            }
            if (ctxStats) {
                ctxStats.innerHTML =
                    `<span class="mn-ctx-chip">${nonSepNodes.length} menu master</span>` +
                    `<span class="mn-ctx-chip is-pri">${ngarepCount} landing</span>` +
                    `<span class="mn-ctx-chip is-ok">${adminCount} admin</span>`;
            }

            renderTabs([
                { key: "all", label: "Semua", count: nonSepNodes.length },
                { key: "ngarep", label: "Landing", count: ngarepCount },
                { key: "admin", label: "Admin", count: adminCount },
                { key: "nonaktif", label: "Nonaktif", count: offCount },
            ]);

            if (masterPreviewCtx === "admin") {
                const adminEntries = evaluateForRole(
                    nodes,
                    "superadmin",
                ).entries;
                renderPreviewFromEntries(
                    "PRATINJAU MASTER",
                    "Sidebar Admin",
                    adminEntries,
                );
            } else {
                const landingEntries = evaluateForLanding(nodes).entries;
                renderPreviewFromEntries(
                    "PRATINJAU MASTER",
                    "Landing Page",
                    landingEntries,
                );
            }

            nodes.forEach((node) => {
                setStatusPill(node.el, "", "", "");

                let visibleSubsInNode = 0;
                node.subs.forEach((sub) => {
                    setStatusPill(sub.el, "", "", "");

                    let matchTab = true;
                    if (activeTab === "ngarep")
                        matchTab = sub.urip && sub.ngarep;
                    else if (activeTab === "admin")
                        matchTab = sub.urip && sub.admin;
                    else if (activeTab === "nonaktif") matchTab = !sub.urip;

                    const parentMatchesQuery =
                        q !== "" && node.parentSearch.includes(q);
                    const subMatchesQuery =
                        !q || parentMatchesQuery || sub.search.includes(q);

                    const showSub = matchTab && subMatchesQuery;
                    sub.el.hidden = !showSub;
                    if (showSub) visibleSubsInNode++;
                });

                const subBadge = node.el.querySelector("[data-mn-sub-count]");
                if (subBadge) {
                    subBadge.textContent =
                        activeTab === "all" && !q
                            ? `${node.subs.length} sub`
                            : `${visibleSubsInNode}/${node.subs.length} sub`;
                }

                const matchQuery = !q || node.search.includes(q);
                let matchTab = true;
                if (activeTab === "ngarep")
                    matchTab = !node.isSep && node.urip && node.ngarep;
                else if (activeTab === "admin")
                    matchTab = node.urip && node.admin;
                else if (activeTab === "nonaktif")
                    matchTab = !node.urip || visibleSubsInNode > 0;

                const showNode = matchQuery && matchTab;
                node.el.hidden = !showNode;
                if (showNode) visibleNodesCount++;

                if (autoExpand || q !== "") {
                    const shouldExpand =
                        q !== "" &&
                        !node.parentSearch.includes(q) &&
                        visibleSubsInNode > 0;
                    const accBtn = node.el.querySelector("[data-mn-accordion]");
                    const body = node.el.querySelector("[data-mn-body]");
                    if (accBtn && body) {
                        accBtn.setAttribute(
                            "aria-expanded",
                            shouldExpand ? "true" : "false",
                        );
                        body.hidden = !shouldExpand;
                    }
                }
            });
        }

        if (noMatchBox) {
            noMatchBox.hidden = visibleNodesCount > 0;
        }

        updateGlobalAndCardStats();
    };

    const selectTarget = (target) => {
        selectedTarget = target || "";
        activeTab = "all";
        if (viewSelect && viewSelect.value !== selectedTarget) {
            viewSelect.value = selectedTarget;
        }
        if (searchInput) searchInput.value = "";
        applyView({ autoExpand: true });
    };

    /* =====================================================
       EVENT LISTENERS
       ===================================================== */
    viewSelect?.addEventListener("change", () => {
        selectTarget(viewSelect.value);
    });

    backToPickerBtn?.addEventListener("click", () => {
        selectTarget("");
    });

    wrap.addEventListener("click", (e) => {
        const pickBtn = e.target.closest("[data-mn-pick]");
        if (pickBtn) {
            selectTarget(pickBtn.dataset.mnPick || "");
            return;
        }

        const filterBtn = e.target.closest("[data-mn-filter]");
        if (filterBtn) {
            activeTab = filterBtn.dataset.mnFilter || "all";
            if (
                getMode() === "master" &&
                (activeTab === "ngarep" || activeTab === "admin")
            ) {
                masterPreviewCtx = activeTab;
                wrap.querySelectorAll("[data-mn-preview]").forEach((b) => {
                    b.classList.toggle(
                        "is-active",
                        b.dataset.mnPreview === masterPreviewCtx,
                    );
                });
            }
            applyView();
            return;
        }

        const previewBtn = e.target.closest("[data-mn-preview]");
        if (previewBtn) {
            masterPreviewCtx = previewBtn.dataset.mnPreview || "ngarep";
            wrap.querySelectorAll("[data-mn-preview]").forEach((b) => {
                b.classList.toggle(
                    "is-active",
                    b.dataset.mnPreview === masterPreviewCtx,
                );
            });
            applyView();
            return;
        }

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

        if (e.target.closest("#mnExpandAllBtn")) {
            treeList?.querySelectorAll("[data-mn-node]").forEach((node) => {
                const btn = node.querySelector("[data-mn-accordion]");
                const body = node.querySelector("[data-mn-body]");
                if (btn) btn.setAttribute("aria-expanded", "true");
                if (body) body.hidden = false;
            });
            return;
        }

        if (e.target.closest("#mnCollapseAllBtn")) {
            treeList?.querySelectorAll("[data-mn-node]").forEach((node) => {
                const btn = node.querySelector("[data-mn-accordion]");
                const body = node.querySelector("[data-mn-body]");
                if (btn) btn.setAttribute("aria-expanded", "false");
                if (body) body.hidden = true;
            });
        }
    });

    searchInput?.addEventListener("input", () => applyView());

    // Toggle Visibilitas Global (PATCH ke server)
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
            applyView();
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
                urip: "Status aktif global diperbarui.",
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

    applyView();
})();
