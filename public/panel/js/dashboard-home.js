(() => {
    const initDashboardHome = () => {
        const root = document.querySelector(".db-wrap");
        if (!root || root.dataset.dbInit === "1") return;
        root.dataset.dbInit = "1";

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)",
        ).matches;

        /* 1. Jam Real-time WIB */
        const clockEl = root.querySelector("[data-db-clock]");
        if (clockEl) {
            const tick = () => {
                try {
                    const now = new Date();
                    const time = new Intl.DateTimeFormat("id-ID", {
                        hour: "2-digit",
                        minute: "2-digit",
                        second: "2-digit",
                        hour12: false,
                        timeZone: "Asia/Jakarta",
                    })
                        .format(now)
                        .replace(/\./g, ":");
                    clockEl.innerHTML = `${time}<small>WIB</small>`;
                } catch {
                    // fallback jika browser tidak mendukung timeZone
                }
            };
            tick();
            setInterval(tick, 1000);
        }

        /* 2. Animasi Count-up KPI */
        if (!reducedMotion) {
            root.querySelectorAll("[data-db-count]").forEach((el) => {
                const raw = el.textContent.trim();
                if (!/^[\d.]+$/.test(raw)) return;
                const target = parseInt(raw.replace(/\./g, ""), 10);
                if (!target || target < 2) return;

                const dur = 520;
                const start = performance.now();
                const fmt = new Intl.NumberFormat("id-ID");

                const step = (ts) => {
                    const p = Math.min(1, (ts - start) / dur);
                    const eased = 1 - Math.pow(1 - p, 3);
                    el.textContent = fmt.format(Math.round(target * eased));
                    if (p < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
            });
        }

        /* 3. Tab Berita / Log Login (Superadmin) */
        root.querySelectorAll("[data-db-tabs]").forEach((tabList) => {
            const group = tabList.dataset.dbTabs;
            const buttons = tabList.querySelectorAll("[data-tab-target]");
            buttons.forEach((btn) => {
                btn.addEventListener("click", () => {
                    const target = btn.dataset.tabTarget;
                    buttons.forEach((b) => {
                        const active = b === btn;
                        b.classList.toggle("is-active", active);
                        b.setAttribute(
                            "aria-selected",
                            active ? "true" : "false",
                        );
                    });
                    root.querySelectorAll(
                        `[data-tab-panel][data-tab-group="${group}"]`,
                    ).forEach((pane) => {
                        pane.hidden = pane.dataset.tabPanel !== target;
                    });
                });
            });
        });

        /* 4. Filter Status Berita (Admin Umum & Admin Berita) */
        root.querySelectorAll("[data-berita-filter]").forEach((wrap) => {
            const tbody = root.querySelector('[data-tab-panel="berita"] tbody');
            if (!tbody) return;
            const rows = tbody.querySelectorAll("tr[data-status]");
            const buttons = wrap.querySelectorAll("[data-filter]");

            const emptyRow = document.createElement("tr");
            emptyRow.dataset.filterEmpty = "1";
            emptyRow.hidden = true;
            emptyRow.innerHTML =
                '<td colspan="3" style="text-align:center;color:var(--mut);padding:24px 12px;">Tidak ada berita dengan status ini.</td>';
            tbody.appendChild(emptyRow);

            buttons.forEach((btn) => {
                btn.addEventListener("click", () => {
                    const mode = btn.dataset.filter;
                    buttons.forEach((b) => {
                        const active = b === btn;
                        b.classList.toggle("is-active", active);
                        b.setAttribute(
                            "aria-pressed",
                            active ? "true" : "false",
                        );
                    });
                    let visible = 0;
                    rows.forEach((tr) => {
                        const hide =
                            mode !== "all" && tr.dataset.status !== mode;
                        tr.hidden = hide;
                        if (!hide) visible++;
                    });
                    emptyRow.hidden = visible > 0;
                });
            });
        });

        /* 5. Interactive SVG Area / Bar Chart */
        const stage = root.querySelector("[data-db-chart]");
        const tip = root.querySelector("[data-db-chart-tip]");
        const dataEl = document.getElementById("dbVisitsData");
        if (!stage || !tip || !dataEl) return;

        const showEmpty = (msg) => {
            const oldSvg = stage.querySelector("svg");
            if (oldSvg) oldSvg.remove();
            if (!stage.querySelector(".db-empty")) {
                const div = document.createElement("div");
                div.className = "db-empty";
                div.textContent = msg;
                stage.appendChild(div);
            }
        };

        let chartData;
        try {
            chartData = JSON.parse(dataEl.textContent || "{}");
        } catch {
            showEmpty("Data grafik tidak dapat dibaca.");
            return;
        }

        const allLabels = Array.isArray(chartData.labels)
            ? chartData.labels
            : [];
        const allDates =
            Array.isArray(chartData.full_dates) && chartData.full_dates.length
                ? chartData.full_dates
                : allLabels;
        const allValues = Array.isArray(chartData.values)
            ? chartData.values.map((v) => Math.max(0, Number(v) || 0))
            : [];

        if (!allValues.length) {
            showEmpty("Belum ada data kunjungan untuk ditampilkan.");
            return;
        }

        const state = { range: 30, type: "area" };
        const fmtNum = new Intl.NumberFormat("id-ID");

        const statTotal = root.querySelector("[data-chart-total]");
        const statTotalLbl = root.querySelector("[data-chart-label-total]");
        const statAvg = root.querySelector("[data-chart-avg]");
        const statPeak = root.querySelector("[data-chart-peak]");
        const statPeakDate = root.querySelector("[data-chart-peak-date]");

        const readCssVar = (name, fallback) => {
            const v = getComputedStyle(document.documentElement)
                .getPropertyValue(name)
                .trim();
            return v || fallback;
        };

        const niceMax = (v) => {
            if (v <= 4) return 4;
            const p = Math.pow(10, Math.floor(Math.log10(v)));
            const n = v / p;
            if (n <= 1) return p;
            if (n <= 2) return 2 * p;
            if (n <= 5) return 5 * p;
            return 10 * p;
        };

        const smoothPath = (pts, minY, maxY) => {
            if (pts.length === 0) return "";
            if (pts.length === 1) return `M ${pts[0].x} ${pts[0].y}`;
            let d = `M ${pts[0].x} ${pts[0].y}`;
            for (let i = 0; i < pts.length - 1; i++) {
                const p0 = pts[Math.max(0, i - 1)];
                const p1 = pts[i];
                const p2 = pts[i + 1];
                const p3 = pts[Math.min(pts.length - 1, i + 2)];
                const clamp = (y) => Math.max(minY, Math.min(maxY, y));
                const cp1x = p1.x + (p2.x - p0.x) / 6;
                const cp1y = clamp(p1.y + (p2.y - p0.y) / 6);
                const cp2x = p2.x - (p3.x - p1.x) / 6;
                const cp2y = clamp(p2.y - (p3.y - p1.y) / 6);
                d += ` C ${cp1x.toFixed(2)} ${cp1y.toFixed(2)}, ${cp2x.toFixed(2)} ${cp2y.toFixed(2)}, ${p2.x.toFixed(2)} ${p2.y.toFixed(2)}`;
            }
            return d;
        };

        const escapeHtml = (str) =>
            String(str ?? "").replace(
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

        const render = () => {
            const labels = allLabels.slice(-state.range);
            const fullDates = allDates.slice(-state.range);
            const values = allValues.slice(-state.range);

            const total = values.reduce((a, b) => a + b, 0);
            const avg = Math.round(total / values.length);
            const maxVal = Math.max(...values, 0);
            const peakIdx = maxVal > 0 ? values.indexOf(maxVal) : 0;

            if (statTotal) statTotal.textContent = fmtNum.format(total);
            if (statTotalLbl)
                statTotalLbl.textContent = `Total ${values.length} hari`;
            if (statAvg) statAvg.textContent = fmtNum.format(avg);
            if (statPeak) statPeak.textContent = fmtNum.format(maxVal);
            if (statPeakDate) statPeakDate.textContent = labels[peakIdx] || "-";

            tip.classList.remove("is-show");

            const W = Math.max(280, Math.round(stage.clientWidth || 640));
            const H = Math.round(stage.clientHeight || 235);
            const padL = 42;
            const padR = 14;
            const padT = 16;
            const padB = 28;
            const plotW = W - padL - padR;
            const plotH = H - padT - padB;
            const yMax = niceMax(maxVal);
            const priColor = readCssVar("--pri", "#1f5fbf");

            const ticks = 4;
            let gridMarkup = "";
            for (let i = 0; i <= ticks; i++) {
                const val = Math.round((yMax / ticks) * i);
                const y = padT + plotH - (i / ticks) * plotH;
                gridMarkup += `<line class="db-chart-grid" x1="${padL}" y1="${y}" x2="${W - padR}" y2="${y}" />`;
                gridMarkup += `<text class="db-chart-axis" x="${padL - 8}" y="${y + 4}" text-anchor="end">${fmtNum.format(val)}</text>`;
            }

            const xStep =
                values.length > 1 ? plotW / (values.length - 1) : plotW;
            const points = values.map((v, i) => ({
                x:
                    state.type === "bar"
                        ? padL +
                          (plotW / values.length) * i +
                          plotW / values.length / 2
                        : padL + (values.length > 1 ? i * xStep : plotW / 2),
                y: padT + plotH - (v / yMax) * plotH,
                v,
                label: labels[i] ?? "",
                date: fullDates[i] ?? labels[i] ?? "",
                isPeak: maxVal > 0 && v === maxVal,
            }));

            const maxXLabels = W < 440 ? 4 : 6;
            const stride = Math.max(1, Math.ceil(points.length / maxXLabels));
            let xMarkup = "";
            points.forEach((pt, i) => {
                if (i % stride === 0 || i === points.length - 1) {
                    xMarkup += `<text class="db-chart-axis" x="${pt.x}" y="${H - 6}" text-anchor="middle">${escapeHtml(pt.label)}</text>`;
                }
            });

            let bodyMarkup = "";
            if (state.type === "area") {
                const lineD = smoothPath(points, padT, padT + plotH);
                const areaD =
                    points.length > 1
                        ? `${lineD} L ${points[points.length - 1].x} ${padT + plotH} L ${points[0].x} ${padT + plotH} Z`
                        : "";
                bodyMarkup = `
                    <defs>
                        <linearGradient id="dbAreaGrad" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="${priColor}" stop-opacity="0.28" />
                            <stop offset="100%" stop-color="${priColor}" stop-opacity="0.02" />
                        </linearGradient>
                    </defs>
                    ${areaD ? `<path d="${areaD}" fill="url(#dbAreaGrad)" />` : ""}
                    <path class="db-chart-line" d="${lineD}" />
                    <line class="db-chart-guide" data-guide x1="0" y1="${padT}" x2="0" y2="${padT + plotH}" visibility="hidden" />
                    ${points.map((pt, i) => `<circle class="db-chart-dot" data-dot="${i}" cx="${pt.x}" cy="${pt.y}" r="${state.range <= 14 || points.length === 1 ? 3.5 : 0}" />`).join("")}
                `;
            } else {
                const slotW = plotW / points.length;
                const barW = Math.max(4, Math.min(28, slotW * 0.62));
                bodyMarkup = points
                    .map((pt, i) => {
                        const bh = Math.max(2, padT + plotH - pt.y);
                        const by = padT + plotH - bh;
                        return `<rect class="db-chart-bar${pt.isPeak ? " is-peak" : ""}" data-bar="${i}" x="${pt.x - barW / 2}" y="${by}" width="${barW}" height="${bh}" rx="5" />`;
                    })
                    .join("");
            }

            const oldSvg = stage.querySelector("svg");
            if (oldSvg) oldSvg.remove();
            const oldEmpty = stage.querySelector(".db-empty");
            if (oldEmpty) oldEmpty.remove();

            const svg = document.createElementNS(
                "http://www.w3.org/2000/svg",
                "svg",
            );
            svg.setAttribute("viewBox", `0 0 ${W} ${H}`);
            svg.setAttribute("width", String(W));
            svg.setAttribute("height", String(H));
            svg.innerHTML =
                gridMarkup +
                bodyMarkup +
                xMarkup +
                `<rect x="${padL}" y="${padT}" width="${plotW}" height="${plotH}" fill="transparent" data-hit style="cursor: crosshair;" />`;
            stage.prepend(svg);

            const hit = svg.querySelector("[data-hit]");
            const guide = svg.querySelector("[data-guide]");
            let lastIdx = -1;

            const showAt = (clientX) => {
                const rect = svg.getBoundingClientRect();
                if (!rect.width) return;
                const relX = ((clientX - rect.left) / rect.width) * W;
                let best = 0;
                let bestDist = Infinity;
                points.forEach((pt, i) => {
                    const d = Math.abs(pt.x - relX);
                    if (d < bestDist) {
                        bestDist = d;
                        best = i;
                    }
                });

                if (best === lastIdx) return;
                lastIdx = best;
                const pt = points[best];

                if (guide) {
                    guide.setAttribute("x1", pt.x);
                    guide.setAttribute("x2", pt.x);
                    guide.setAttribute("visibility", "visible");
                }
                svg.querySelectorAll(".db-chart-dot").forEach((c) => {
                    const on = Number(c.dataset.dot) === best;
                    c.classList.toggle("is-active", on);
                    c.setAttribute(
                        "r",
                        on
                            ? 5.5
                            : state.range <= 14 || points.length === 1
                              ? 3.5
                              : 0,
                    );
                });
                svg.querySelectorAll(".db-chart-bar").forEach((r) => {
                    r.classList.toggle(
                        "is-active",
                        Number(r.dataset.bar) === best,
                    );
                });

                tip.innerHTML = `<b>${fmtNum.format(pt.v)} views</b><small>${escapeHtml(pt.date)}</small>`;
                const pctX = Math.max(12, Math.min(88, (pt.x / W) * 100));
                const nearTop = pt.y < 64;
                tip.style.left = `${pctX}%`;
                tip.style.top = `${pt.y}px`;
                tip.style.transform = nearTop
                    ? "translate(-50%, 16px)"
                    : "translate(-50%, -115%)";
                tip.classList.add("is-show");
            };

            const hide = () => {
                lastIdx = -1;
                tip.classList.remove("is-show");
                if (guide) guide.setAttribute("visibility", "hidden");
                svg.querySelectorAll(".db-chart-dot").forEach((c) => {
                    c.classList.remove("is-active");
                    c.setAttribute(
                        "r",
                        state.range <= 14 || points.length === 1 ? 3.5 : 0,
                    );
                });
                svg.querySelectorAll(".db-chart-bar").forEach((r) =>
                    r.classList.remove("is-active"),
                );
            };

            hit.addEventListener("pointermove", (e) => showAt(e.clientX));
            hit.addEventListener("pointerdown", (e) => showAt(e.clientX));
            hit.addEventListener("pointerleave", hide);
        };

        const rangeBtns = root.querySelectorAll("[data-chart-range]");
        rangeBtns.forEach((btn) => {
            btn.addEventListener("click", () => {
                state.range = Number(btn.dataset.chartRange) || 30;
                rangeBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle("is-active", active);
                    b.setAttribute("aria-pressed", active ? "true" : "false");
                });
                render();
            });
        });

        const typeBtns = root.querySelectorAll("[data-chart-type]");
        typeBtns.forEach((btn) => {
            btn.addEventListener("click", () => {
                state.type = btn.dataset.chartType || "area";
                typeBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle("is-active", active);
                    b.setAttribute("aria-pressed", active ? "true" : "false");
                });
                render();
            });
        });

        render();

        const themeObserver = new MutationObserver(() => render());
        themeObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ["data-theme"],
        });

        if ("ResizeObserver" in window) {
            let timer;
            new ResizeObserver(() => {
                clearTimeout(timer);
                timer = setTimeout(render, 80);
            }).observe(stage);
        }
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initDashboardHome);
    } else {
        initDashboardHome();
    }
})();
