(() => {
    const SVG_NS = "http://www.w3.org/2000/svg";

    const createSvgEl = (tag, attrs = {}) => {
        const el = document.createElementNS(SVG_NS, tag);
        Object.entries(attrs).forEach(([k, v]) =>
            el.setAttribute(k, String(v)),
        );
        return el;
    };

    const buildDummySeries = (period) => {
        const presets = {
            day: [
                { bucket: "08:00", views: 42, visitors: 31 },
                { bucket: "10:00", views: 96, visitors: 68 },
                { bucket: "12:00", views: 138, visitors: 94 },
                { bucket: "14:00", views: 164, visitors: 112 },
                { bucket: "16:00", views: 129, visitors: 89 },
                { bucket: "18:00", views: 88, visitors: 62 },
                { bucket: "20:00", views: 115, visitors: 79 },
                { bucket: "22:00", views: 64, visitors: 45 },
            ],
            week: [
                { bucket: "Senin", views: 320, visitors: 215 },
                { bucket: "Selasa", views: 410, visitors: 278 },
                { bucket: "Rabu", views: 385, visitors: 260 },
                { bucket: "Kamis", views: 520, visitors: 342 },
                { bucket: "Jumat", views: 610, visitors: 405 },
                { bucket: "Sabtu", views: 470, visitors: 318 },
                { bucket: "Minggu", views: 495, visitors: 336 },
            ],
            month: [
                { bucket: "01 Des", views: 420, visitors: 280 },
                { bucket: "04 Des", views: 510, visitors: 340 },
                { bucket: "07 Des", views: 485, visitors: 325 },
                { bucket: "10 Des", views: 690, visitors: 460 },
                { bucket: "13 Des", views: 740, visitors: 495 },
                { bucket: "16 Des", views: 630, visitors: 420 },
                { bucket: "19 Des", views: 820, visitors: 545 },
                { bucket: "22 Des", views: 910, visitors: 610 },
                { bucket: "25 Des", views: 780, visitors: 520 },
                { bucket: "28 Des", views: 960, visitors: 645 },
            ],
            "3month": [
                { bucket: "Minggu 1", views: 2150, visitors: 1420 },
                { bucket: "Minggu 2", views: 2480, visitors: 1640 },
                { bucket: "Minggu 3", views: 2310, visitors: 1510 },
                { bucket: "Minggu 4", views: 2890, visitors: 1920 },
                { bucket: "Minggu 5", views: 3120, visitors: 2080 },
                { bucket: "Minggu 6", views: 2940, visitors: 1950 },
                { bucket: "Minggu 7", views: 3450, visitors: 2290 },
                { bucket: "Minggu 8", views: 3780, visitors: 2510 },
            ],
            "6month": [
                { bucket: "Bulan 1", views: 8400, visitors: 5420 },
                { bucket: "Bulan 2", views: 9650, visitors: 6180 },
                { bucket: "Bulan 3", views: 11200, visitors: 7340 },
                { bucket: "Bulan 4", views: 10850, visitors: 7020 },
                { bucket: "Bulan 5", views: 12900, visitors: 8490 },
                { bucket: "Bulan 6", views: 14350, visitors: 9410 },
            ],
            year: [
                { bucket: "Jan", views: 9200, visitors: 6100 },
                { bucket: "Feb", views: 10400, visitors: 6850 },
                { bucket: "Mar", views: 11800, visitors: 7720 },
                { bucket: "Apr", views: 11200, visitors: 7390 },
                { bucket: "Mei", views: 13400, visitors: 8810 },
                { bucket: "Jun", views: 14900, visitors: 9740 },
                { bucket: "Jul", views: 16200, visitors: 10680 },
                { bucket: "Agu", views: 15800, visitors: 10320 },
                { bucket: "Sep", views: 17400, visitors: 11490 },
                { bucket: "Okt", views: 18900, visitors: 12450 },
                { bucket: "Nov", views: 20100, visitors: 13280 },
                { bucket: "Des", views: 22400, visitors: 14790 },
            ],
        };
        return presets[period] || presets.week;
    };

    // Membuat kurva halus (Catmull-Rom / Cubic Bezier) untuk mode Garis
    const buildSmoothPath = (coords) => {
        if (coords.length === 0) return "";
        if (coords.length === 1)
            return `M ${coords[0].x.toFixed(1)} ${coords[0].y.toFixed(1)}`;

        let d = `M ${coords[0].x.toFixed(1)} ${coords[0].y.toFixed(1)}`;
        for (let i = 0; i < coords.length - 1; i++) {
            const p0 = coords[i === 0 ? i : i - 1];
            const p1 = coords[i];
            const p2 = coords[i + 1];
            const p3 = coords[i + 2 < coords.length ? i + 2 : i + 1];

            const cp1x = p1.x + (p2.x - p0.x) / 6;
            const cp1y = p1.y + (p2.y - p0.y) / 6;
            const cp2x = p2.x - (p3.x - p1.x) / 6;
            const cp2y = p2.y - (p3.y - p1.y) / 6;

            d += ` C ${cp1x.toFixed(1)} ${cp1y.toFixed(1)}, ${cp2x.toFixed(1)} ${cp2y.toFixed(1)}, ${p2.x.toFixed(1)} ${p2.y.toFixed(1)}`;
        }
        return d;
    };

    const initReportPage = () => {
        const svg = document.getElementById("rptTrendSvg");
        const tooltip = document.getElementById("rptTrendTooltip");
        const chartBox = document.getElementById("rptTrendChartBox");
        const dummyBadge = document.getElementById("rptDummyBadge");
        const metaTotal = document.getElementById("rptMetaTotal");
        const metaAvg = document.getElementById("rptMetaAvg");
        const metaPeak = document.getElementById("rptMetaPeak");

        let chartPoints = [];
        let isDummy = false;

        if (chartBox && chartBox.dataset.points) {
            try {
                chartPoints = JSON.parse(chartBox.dataset.points);
            } catch {
                chartPoints = [];
            }
        }

        if (!Array.isArray(chartPoints) || chartPoints.length === 0) {
            const periodKey = chartBox?.dataset.period || "week";
            chartPoints = buildDummySeries(periodKey);
            isDummy = true;
            if (dummyBadge) dummyBadge.hidden = false;
        }

        let activeMetric = "views";
        let chartType = "area";

        const updateMetaSummary = () => {
            if (!chartPoints.length) return;
            const values = chartPoints.map((p) => Number(p[activeMetric] || 0));
            const total = values.reduce((acc, v) => acc + v, 0);
            const avg = Math.round(total / values.length);

            let peakItem = chartPoints[0];
            chartPoints.forEach((p) => {
                if (
                    Number(p[activeMetric] || 0) >
                    Number(peakItem[activeMetric] || 0)
                ) {
                    peakItem = p;
                }
            });

            if (metaTotal)
                metaTotal.textContent = total.toLocaleString("id-ID");
            if (metaAvg) metaAvg.textContent = avg.toLocaleString("id-ID");
            if (metaPeak) {
                metaPeak.textContent = `${peakItem.bucket} (${Number(peakItem[activeMetric] || 0).toLocaleString("id-ID")})`;
            }
        };

        const renderChart = () => {
            if (!svg || chartPoints.length === 0) return;

            updateMetaSummary();

            const width = 760;
            const height = 270;
            const pad = { top: 24, right: 24, bottom: 40, left: 52 };
            const plotW = width - pad.left - pad.right;
            const plotH = height - pad.top - pad.bottom;

            const values = chartPoints.map((p) => Number(p[activeMetric] || 0));
            const rawMax = Math.max(1, ...values);
            const maxVal = Math.ceil(rawMax * 1.12);

            const primaryColor =
                activeMetric === "views" ? "#1f5fbf" : "#0d9488";
            const secondaryColor =
                activeMetric === "views" ? "#60a5fa" : "#2dd4bf";

            const coords = chartPoints.map((pt, idx) => {
                const x =
                    chartType === "bar"
                        ? pad.left + ((idx + 0.5) / chartPoints.length) * plotW
                        : chartPoints.length === 1
                          ? pad.left + plotW / 2
                          : pad.left + (idx / (chartPoints.length - 1)) * plotW;
                const val = Number(pt[activeMetric] || 0);
                const y = pad.top + plotH - (val / maxVal) * plotH;
                return { x, y, val, pt };
            });

            svg.replaceChildren();

            // Gradien untuk Area dan Batang
            const defs = createSvgEl("defs");

            const areaGrad = createSvgEl("linearGradient", {
                id: "rptAreaGrad",
                x1: "0",
                y1: "0",
                x2: "0",
                y2: "1",
            });
            areaGrad.appendChild(
                createSvgEl("stop", {
                    offset: "0%",
                    "stop-color": primaryColor,
                    "stop-opacity": "0.28",
                }),
            );
            areaGrad.appendChild(
                createSvgEl("stop", {
                    offset: "100%",
                    "stop-color": primaryColor,
                    "stop-opacity": "0.01",
                }),
            );

            const barGrad = createSvgEl("linearGradient", {
                id: "rptBarGrad",
                x1: "0",
                y1: "0",
                x2: "0",
                y2: "1",
            });
            barGrad.appendChild(
                createSvgEl("stop", {
                    offset: "0%",
                    "stop-color": secondaryColor,
                    "stop-opacity": "0.95",
                }),
            );
            barGrad.appendChild(
                createSvgEl("stop", {
                    offset: "100%",
                    "stop-color": primaryColor,
                    "stop-opacity": "0.95",
                }),
            );

            defs.append(areaGrad, barGrad);
            svg.appendChild(defs);

            // Grid horizontal & angka sumbu Y
            [0, 0.25, 0.5, 0.75, 1].forEach((ratio) => {
                const gy = pad.top + plotH - ratio * plotH;
                svg.appendChild(
                    createSvgEl("line", {
                        x1: pad.left,
                        y1: gy.toFixed(1),
                        x2: width - pad.right,
                        y2: gy.toFixed(1),
                        class: "rpt-svg-grid",
                    }),
                );
                const yText = createSvgEl("text", {
                    x: pad.left - 10,
                    y: (gy + 4).toFixed(1),
                    "text-anchor": "end",
                    class: "rpt-svg-axis",
                });
                yText.textContent = Math.round(maxVal * ratio).toLocaleString(
                    "id-ID",
                );
                svg.appendChild(yText);
            });

            // Mode Garis / Area dengan kurva halus
            if (chartType === "area") {
                const smoothD = buildSmoothPath(coords);
                if (coords.length > 1) {
                    const areaD = `${smoothD} L ${coords[coords.length - 1].x.toFixed(1)} ${(pad.top + plotH).toFixed(1)} L ${coords[0].x.toFixed(1)} ${(pad.top + plotH).toFixed(1)} Z`;
                    svg.appendChild(
                        createSvgEl("path", {
                            d: areaD,
                            fill: "url(#rptAreaGrad)",
                        }),
                    );
                    const lineEl = createSvgEl("path", {
                        d: smoothD,
                        fill: "none",
                        class: "rpt-svg-line",
                    });
                    lineEl.style.stroke = primaryColor;
                    svg.appendChild(lineEl);
                }
            }

            // Titik Interaktif atau Batang Modern
            const slotW = plotW / Math.max(1, coords.length);
            const barWidth = Math.min(38, Math.max(14, slotW * 0.54));

            coords.forEach((c) => {
                const grp = createSvgEl("g", { class: "rpt-svg-point-group" });

                if (chartType === "bar") {
                    // Track latar belakang batang tipis agar terlihat rapi
                    grp.appendChild(
                        createSvgEl("rect", {
                            x: (c.x - barWidth / 2).toFixed(1),
                            y: pad.top,
                            width: barWidth.toFixed(1),
                            height: plotH.toFixed(1),
                            rx: "7",
                            class: "rpt-svg-bar-bg",
                        }),
                    );

                    const barH = Math.max(6, pad.top + plotH - c.y);
                    grp.appendChild(
                        createSvgEl("rect", {
                            x: (c.x - barWidth / 2).toFixed(1),
                            y: c.y.toFixed(1),
                            width: barWidth.toFixed(1),
                            height: barH.toFixed(1),
                            rx: "7",
                            fill: "url(#rptBarGrad)",
                            class: "rpt-svg-bar",
                        }),
                    );
                } else {
                    grp.appendChild(
                        createSvgEl("line", {
                            x1: c.x.toFixed(1),
                            y1: pad.top,
                            x2: c.x.toFixed(1),
                            y2: (pad.top + plotH).toFixed(1),
                            class: "rpt-svg-guide",
                        }),
                    );

                    const halo = createSvgEl("circle", {
                        cx: c.x.toFixed(1),
                        cy: c.y.toFixed(1),
                        r: "5",
                        class: "rpt-svg-dot-halo",
                    });
                    halo.style.fill = primaryColor;
                    grp.appendChild(halo);

                    const dot = createSvgEl("circle", {
                        cx: c.x.toFixed(1),
                        cy: c.y.toFixed(1),
                        r: "4.6",
                        class: "rpt-svg-dot",
                    });
                    dot.style.stroke = primaryColor;
                    grp.appendChild(dot);
                }

                // Hit area lebar agar mudah di-hover
                grp.appendChild(
                    createSvgEl("rect", {
                        x: (c.x - slotW / 2).toFixed(1),
                        y: pad.top,
                        width: slotW.toFixed(1),
                        height: plotH.toFixed(1),
                        fill: "transparent",
                    }),
                );

                const showTip = () => {
                    if (!tooltip || !chartBox) return;
                    const metricLabel =
                        activeMetric === "views"
                            ? "Page Views"
                            : "Unique Visitors";

                    tooltip.replaceChildren();

                    const titleEl = document.createElement("strong");
                    titleEl.style.color = primaryColor;
                    titleEl.textContent = isDummy
                        ? `${c.pt.bucket} (Dummy)`
                        : String(c.pt.bucket || "");

                    const valLine = document.createElement("div");
                    valLine.textContent = `${metricLabel}: ${Number(c.val).toLocaleString("id-ID")}`;

                    const subLine = document.createElement("small");
                    subLine.textContent = `Views: ${Number(c.pt.views).toLocaleString("id-ID")} · Visitors: ${Number(c.pt.visitors).toLocaleString("id-ID")}`;

                    tooltip.append(titleEl, valLine, subLine);
                    tooltip.hidden = false;

                    const boxRect = chartBox.getBoundingClientRect();
                    const scaleX = boxRect.width / width;
                    const scaleY = boxRect.height / height;
                    const px = c.x * scaleX;
                    const py = c.y * scaleY;

                    const clampedLeft = Math.min(
                        Math.max(px, 85),
                        Math.max(85, boxRect.width - 85),
                    );
                    tooltip.style.left = `${clampedLeft}px`;
                    tooltip.style.top = `${Math.max(py - 8, 12)}px`;
                };

                grp.addEventListener("mouseenter", showTip);
                grp.addEventListener("click", showTip);
                grp.addEventListener("mouseleave", () => {
                    if (tooltip) tooltip.hidden = true;
                });

                svg.appendChild(grp);
            });

            // Label sumbu X
            const step = Math.max(1, Math.ceil(coords.length / 8));
            coords.forEach((c, idx) => {
                if (idx % step !== 0 && idx !== coords.length - 1) return;
                const xText = createSvgEl("text", {
                    x: c.x.toFixed(1),
                    y: height - 12,
                    "text-anchor": "middle",
                    class: "rpt-svg-axis",
                });
                xText.textContent = String(c.pt.bucket || "").slice(-10);
                svg.appendChild(xText);
            });
        };

        renderChart();

        // Tombol Metrik (Page Views / Unique Visitors) & Tipe Grafik (Garis / Batang)
        document.addEventListener("click", (e) => {
            const metricBtn = e.target.closest(".rpt-seg__btn");
            if (metricBtn) {
                document.querySelectorAll(".rpt-seg__btn").forEach((b) => {
                    b.classList.remove("is-active");
                    b.setAttribute("aria-pressed", "false");
                });
                metricBtn.classList.add("is-active");
                metricBtn.setAttribute("aria-pressed", "true");
                activeMetric = metricBtn.getAttribute("data-metric") || "views";
                if (tooltip) tooltip.hidden = true;
                renderChart();
                return;
            }

            const typeBtn = e.target.closest(".rpt-type__btn");
            if (typeBtn) {
                document.querySelectorAll(".rpt-type__btn").forEach((b) => {
                    b.classList.remove("is-active");
                    b.setAttribute("aria-pressed", "false");
                });
                typeBtn.classList.add("is-active");
                typeBtn.setAttribute("aria-pressed", "true");
                chartType = typeBtn.getAttribute("data-chart-type") || "area";
                if (tooltip) tooltip.hidden = true;
                renderChart();
            }
        });

        // Filter, Pencarian, Reset & Urut Kolom Tabel
        const searchInput = document.getElementById("rptTableSearch");
        const menuSelect = document.getElementById("rptMenuFilter");
        const resetBtn = document.getElementById("rptResetFilter");
        const tableBody = document.querySelector("#rptTopTable tbody");
        const visibleBadge = document.getElementById("rptVisibleCount");
        const noMatchBox = document.getElementById("rptNoMatch");

        if (tableBody) {
            const rows = Array.from(tableBody.querySelectorAll("tr"));

            const applyTableFilter = () => {
                const q = (searchInput?.value || "").trim().toLowerCase();
                const m = (menuSelect?.value || "").trim().toLowerCase();
                let shown = 0;

                rows.forEach((tr) => {
                    const rowMenu = tr.getAttribute("data-menu") || "";
                    const rowText = tr.getAttribute("data-search") || "";
                    const ok =
                        (!m || rowMenu === m) && (!q || rowText.includes(q));
                    tr.style.display = ok ? "" : "none";
                    if (ok) {
                        shown += 1;
                        const numCell = tr.querySelector(".rpt-row-num");
                        if (numCell) numCell.textContent = String(shown);
                    }
                });

                if (visibleBadge) visibleBadge.textContent = `${shown} halaman`;
                if (resetBtn) resetBtn.hidden = !q && !m;
                if (noMatchBox) noMatchBox.hidden = shown > 0;
            };

            searchInput?.addEventListener("input", applyTableFilter);
            menuSelect?.addEventListener("change", applyTableFilter);

            resetBtn?.addEventListener("click", () => {
                if (searchInput) searchInput.value = "";
                if (menuSelect) menuSelect.value = "";
                applyTableFilter();
                searchInput?.focus();
            });

            document.querySelectorAll(".rpt-sort-btn").forEach((btn) => {
                btn.addEventListener("click", () => {
                    const key = btn.getAttribute("data-sort") || "views";
                    const currentDir = btn.getAttribute("data-dir") || "desc";
                    const nextDir =
                        btn.classList.contains("is-active") &&
                        currentDir === "desc"
                            ? "asc"
                            : "desc";

                    document.querySelectorAll(".rpt-sort-btn").forEach((b) => {
                        b.classList.remove("is-active");
                        const ind = b.querySelector(".rpt-sort-ind");
                        if (ind) ind.textContent = "↕";
                    });

                    btn.classList.add("is-active");
                    btn.setAttribute("data-dir", nextDir);
                    const activeInd = btn.querySelector(".rpt-sort-ind");
                    if (activeInd)
                        activeInd.textContent = nextDir === "desc" ? "↓" : "↑";

                    rows.sort((a, b) => {
                        const va = Number(a.getAttribute(`data-${key}`) || 0);
                        const vb = Number(b.getAttribute(`data-${key}`) || 0);
                        return nextDir === "desc" ? vb - va : va - vb;
                    });

                    rows.forEach((tr) => tableBody.appendChild(tr));
                    applyTableFilter();
                });
            });
        }
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initReportPage);
    } else {
        initReportPage();
    }
})();
