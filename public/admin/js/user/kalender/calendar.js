(() => {
    const initAcademicCalendar = () => {
        const root = document.getElementById("academicCalendarApp");
        if (!root) return;

        let events = [];
        try {
            const raw =
                document.getElementById("calEventsData")?.textContent || "[]";
            events = JSON.parse(raw);
        } catch (_) {
            events = [];
        }

        const todayKey = root.getAttribute("data-today") || "";
        const defaultAy = root.getAttribute("data-default-ay") || "2026/2027";
        let selectedDate = todayKey;
        let activeCategory = "all";
        let searchQuery = "";

        const cells = Array.from(document.querySelectorAll("[data-cal-date]"));
        const selectedDateLabel = document.getElementById(
            "calSelectedDateLabel",
        );
        const dayAgendaList = document.getElementById("calDayAgendaList");

        // --- Modal Tambah / Edit ---
        const modal = document.getElementById("calEventModal");
        const form = document.getElementById("calEventForm");
        const modalEyebrow = document.getElementById("calModalEyebrow");
        const modalTitle = document.getElementById("calModalTitle");
        const formMethod = document.getElementById("calFormMethod");
        const submitBtn = document.getElementById("calSubmitBtn");

        const inputTitle = document.getElementById("calInputTitle");
        const inputCategory = document.getElementById("calInputCategory");
        const inputAy = document.getElementById("calInputAcademicYear");
        const inputSemester = document.getElementById("calInputSemester");
        const inputStart = document.getElementById("calInputStartDate");
        const inputEnd = document.getElementById("calInputEndDate");
        const inputLocation = document.getElementById("calInputLocation");
        const inputDesc = document.getElementById("calInputDescription");
        const inputHoliday = document.getElementById("calInputHoliday");
        const inputPublic = document.getElementById("calInputPublic");

        // --- Modal Konfirmasi Hapus ---
        const deleteModal = document.getElementById("calDeleteModal");
        const deleteForm = document.getElementById("calDeleteForm");
        const deleteEventTitle = document.getElementById("calDeleteEventTitle");
        const deleteEventDate = document.getElementById("calDeleteEventDate");
        const confirmDeleteBtn = document.getElementById("calConfirmDeleteBtn");

        // --- Modal Impor Excel ---
        const importModal = document.getElementById("calImportModal");
        const importForm = document.getElementById("calImportForm");
        const importDropzone = document.getElementById("calImportDropzone");
        const importFileInput = document.getElementById("calImportFileInput");
        const importDropText = document.getElementById("calImportDropText");
        const importFileBadge = document.getElementById("calImportFileBadge");
        const importFileName = document.getElementById("calImportFileName");
        const importFileSize = document.getElementById("calImportFileSize");
        const importError = document.getElementById("calImportError");
        const submitImportBtn = document.getElementById("calSubmitImportBtn");

        let formCloseTimer = null;
        let deleteCloseTimer = null;
        let importCloseTimer = null;

        const openModal = () => {
            if (!modal) return;
            window.clearTimeout(formCloseTimer);
            modal.classList.add("is-rendered");
            modal.setAttribute("aria-hidden", "false");
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    modal.classList.add("is-open");
                    inputTitle?.focus({ preventScroll: true });
                });
            });
        };

        const closeModal = () => {
            if (!modal || !modal.classList.contains("is-rendered")) return;
            modal.classList.remove("is-open");
            modal.setAttribute("aria-hidden", "true");
            window.clearTimeout(formCloseTimer);
            formCloseTimer = window.setTimeout(() => {
                modal.classList.remove("is-rendered");
            }, 280);
        };

        const openDeleteModal = (ev) => {
            if (!deleteModal || !deleteForm || !ev) return;
            window.clearTimeout(deleteCloseTimer);

            deleteForm.action = ev.delete_url;
            if (deleteEventTitle)
                deleteEventTitle.textContent = ev.title || "-";
            if (deleteEventDate)
                deleteEventDate.textContent = ev.date_label || "-";
            if (confirmDeleteBtn) {
                confirmDeleteBtn.disabled = false;
                confirmDeleteBtn.textContent = "Ya, Hapus Agenda";
            }

            deleteModal.classList.add("is-rendered");
            deleteModal.setAttribute("aria-hidden", "false");
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    deleteModal.classList.add("is-open");
                    confirmDeleteBtn?.focus({ preventScroll: true });
                });
            });
        };

        const closeDeleteModal = () => {
            if (!deleteModal || !deleteModal.classList.contains("is-rendered"))
                return;
            deleteModal.classList.remove("is-open");
            deleteModal.setAttribute("aria-hidden", "true");
            window.clearTimeout(deleteCloseTimer);
            deleteCloseTimer = window.setTimeout(() => {
                deleteModal.classList.remove("is-rendered");
            }, 280);
        };

        const resetImportFile = () => {
            if (importFileInput) importFileInput.value = "";
            if (importDropText) importDropText.hidden = false;
            if (importFileBadge) importFileBadge.hidden = true;
            if (importError) {
                importError.textContent = "";
                importError.hidden = true;
            }
        };

        const openImportModal = () => {
            if (!importModal) return;
            window.clearTimeout(importCloseTimer);
            resetImportFile();
            if (submitImportBtn) {
                submitImportBtn.disabled = false;
                submitImportBtn.textContent = "Mulai Impor Data";
            }

            importModal.classList.add("is-rendered");
            importModal.setAttribute("aria-hidden", "false");
            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    importModal.classList.add("is-open");
                });
            });
        };

        const closeImportModal = () => {
            if (!importModal || !importModal.classList.contains("is-rendered"))
                return;
            importModal.classList.remove("is-open");
            importModal.setAttribute("aria-hidden", "true");
            window.clearTimeout(importCloseTimer);
            importCloseTimer = window.setTimeout(() => {
                importModal.classList.remove("is-rendered");
            }, 280);
        };

        const handleSelectedImportFile = (file) => {
            if (!file) return;
            if (importError) {
                importError.textContent = "";
                importError.hidden = true;
            }

            const allowedExt = /\.(xlsx|xls|csv)$/i;
            if (!allowedExt.test(file.name)) {
                resetImportFile();
                if (importError) {
                    importError.textContent =
                        "Format file harus .xlsx, .xls, atau .csv.";
                    importError.hidden = false;
                }
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                resetImportFile();
                if (importError) {
                    importError.textContent = "Ukuran file maksimal 5 MB.";
                    importError.hidden = false;
                }
                return;
            }

            if (importDropText) importDropText.hidden = true;
            if (importFileBadge) importFileBadge.hidden = false;
            if (importFileName) importFileName.textContent = file.name;
            if (importFileSize) {
                const kb = Math.max(1, Math.round(file.size / 1024));
                importFileSize.textContent = `${kb} KB`;
            }
        };

        importFileInput?.addEventListener("change", () => {
            handleSelectedImportFile(importFileInput.files?.[0]);
        });

        importDropzone?.addEventListener("dragover", (e) => {
            e.preventDefault();
            importDropzone.classList.add("is-dragover");
        });

        importDropzone?.addEventListener("dragleave", () => {
            importDropzone.classList.remove("is-dragover");
        });

        importDropzone?.addEventListener("drop", (e) => {
            e.preventDefault();
            importDropzone.classList.remove("is-dragover");
            const file = e.dataTransfer?.files?.[0];
            if (file && importFileInput) {
                const dt = new DataTransfer();
                dt.items.add(file);
                importFileInput.files = dt.files;
                handleSelectedImportFile(file);
            }
        });

        form?.addEventListener("submit", () => {
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.textContent = "Menyimpan…";
            }
        });

        deleteForm?.addEventListener("submit", () => {
            if (confirmDeleteBtn) {
                confirmDeleteBtn.disabled = true;
                confirmDeleteBtn.textContent = "Menghapus…";
            }
        });

        importForm?.addEventListener("submit", () => {
            if (submitImportBtn) {
                submitImportBtn.disabled = true;
                submitImportBtn.textContent = "Mengimpor…";
            }
        });

        const openCreateModal = (dateStr) => {
            if (!form) return;
            form.action = form.getAttribute("data-store-action") || "";
            if (formMethod) formMethod.value = "POST";
            if (modalEyebrow) modalEyebrow.textContent = "PENJADWALAN BARU";
            if (modalTitle) modalTitle.textContent = "Tambah Agenda Akademik";
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = "Simpan Agenda";
            }

            if (inputTitle) inputTitle.value = "";
            if (inputCategory) inputCategory.value = "perkuliahan";
            if (inputAy) inputAy.value = defaultAy;
            if (inputSemester) inputSemester.value = "ganjil";
            if (inputStart)
                inputStart.value = dateStr || selectedDate || todayKey;
            if (inputEnd) inputEnd.value = dateStr || selectedDate || todayKey;
            if (inputLocation) inputLocation.value = "";
            if (inputDesc) inputDesc.value = "";
            if (inputHoliday) inputHoliday.checked = false;
            if (inputPublic) inputPublic.checked = true;

            openModal();
        };

        const openEditModal = (ev) => {
            if (!form || !ev) return;
            form.action = ev.update_url;
            if (formMethod) formMethod.value = "PUT";
            if (modalEyebrow) modalEyebrow.textContent = "PERBARUI AGENDA";
            if (modalTitle) modalTitle.textContent = "Edit Agenda Akademik";
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.textContent = "Perbarui Agenda";
            }

            if (inputTitle) inputTitle.value = ev.title || "";
            if (inputCategory)
                inputCategory.value = ev.category || "perkuliahan";
            if (inputAy) inputAy.value = ev.academic_year || defaultAy;
            if (inputSemester) inputSemester.value = ev.semester || "ganjil";
            if (inputStart) inputStart.value = ev.start_date || "";
            if (inputEnd) inputEnd.value = ev.end_date || "";
            if (inputLocation) inputLocation.value = ev.location || "";
            if (inputDesc) inputDesc.value = ev.description || "";
            if (inputHoliday) inputHoliday.checked = Boolean(ev.is_holiday);
            if (inputPublic) inputPublic.checked = Boolean(ev.is_public);

            openModal();
        };

        // --- Render Inspektor Agenda Harian ---
        const renderDayInspector = (dateStr) => {
            if (!dayAgendaList) return;

            const targetCell = cells.find(
                (c) => c.getAttribute("data-cal-date") === dateStr,
            );
            if (targetCell && selectedDateLabel) {
                selectedDateLabel.textContent =
                    targetCell.getAttribute("data-cal-date-label") || dateStr;
            }

            const matched = events.filter((ev) => {
                const inDate =
                    ev.start_date <= dateStr && ev.end_date >= dateStr;
                const inCat =
                    activeCategory === "all" || ev.category === activeCategory;
                const hay = `${ev.title} ${ev.location || ""}`.toLowerCase();
                const inQuery = !searchQuery || hay.includes(searchQuery);
                return inDate && inCat && inQuery;
            });

            dayAgendaList.replaceChildren();

            if (matched.length === 0) {
                const p = document.createElement("p");
                p.className = "cal-empty-text";
                p.textContent =
                    "Tidak ada agenda akademik yang terjadwal pada tanggal ini.";
                dayAgendaList.appendChild(p);
                return;
            }

            matched.forEach((ev) => {
                const card = document.createElement("div");
                card.className = "cal-agenda-card";

                const top = document.createElement("div");
                top.className = "cal-agenda-card__top";

                const cat = document.createElement("span");
                cat.className = "cal-agenda-card__cat";
                cat.textContent = `${ev.category_label} · TA ${ev.academic_year}`;

                const dateSpan = document.createElement("span");
                dateSpan.className = "cal-agenda-card__meta";
                dateSpan.textContent = ev.date_label;

                top.append(cat, dateSpan);

                const title = document.createElement("strong");
                title.textContent = ev.title;

                card.append(top, title);

                if (ev.location) {
                    const loc = document.createElement("div");
                    loc.className = "cal-agenda-card__meta";
                    loc.textContent = `Lokasi: ${ev.location}`;
                    card.appendChild(loc);
                }

                if (ev.description) {
                    const desc = document.createElement("p");
                    desc.textContent = ev.description;
                    card.appendChild(desc);
                }

                const actions = document.createElement("div");
                actions.className = "cal-agenda-card__actions";

                const editBtn = document.createElement("button");
                editBtn.type = "button";
                editBtn.className = "cal-act-btn";
                editBtn.textContent = "Edit";
                editBtn.addEventListener("click", () => openEditModal(ev));

                const delBtn = document.createElement("button");
                delBtn.type = "button";
                delBtn.className = "cal-act-btn is-danger";
                delBtn.textContent = "Hapus";
                delBtn.addEventListener("click", () => openDeleteModal(ev));

                actions.append(editBtn, delBtn);
                card.appendChild(actions);
                dayAgendaList.appendChild(card);
            });
        };

        const selectDate = (dateStr) => {
            selectedDate = dateStr;
            cells.forEach((cell) => {
                cell.classList.toggle(
                    "is-selected",
                    cell.getAttribute("data-cal-date") === dateStr,
                );
            });
            renderDayInspector(dateStr);
        };

        cells.forEach((cell) => {
            cell.addEventListener("click", () => {
                const dateStr = cell.getAttribute("data-cal-date");
                if (dateStr) selectDate(dateStr);
            });
        });

        // --- Filter Kategori & Pencarian Client-Side ---
        const applyGridFilter = () => {
            document.querySelectorAll(".cal-pill-ev").forEach((pill) => {
                const cat = pill.getAttribute("data-ev-cat") || "";
                const hay = pill.getAttribute("data-ev-search") || "";
                const matchCat =
                    activeCategory === "all" || cat === activeCategory;
                const matchSearch = !searchQuery || hay.includes(searchQuery);
                pill.hidden = !(matchCat && matchSearch);
            });
            renderDayInspector(selectedDate);
        };

        document.querySelectorAll("[data-cal-category]").forEach((chip) => {
            chip.addEventListener("click", () => {
                activeCategory =
                    chip.getAttribute("data-cal-category") || "all";
                document
                    .querySelectorAll("[data-cal-category]")
                    .forEach((c) =>
                        c.classList.toggle("is-active", c === chip),
                    );
                applyGridFilter();
            });
        });

        document
            .getElementById("calSearchInput")
            ?.addEventListener("input", (e) => {
                searchQuery = e.target.value.trim().toLowerCase();
                applyGridFilter();
            });

        // --- Lompat ke Tanggal dari Timeline Mendatang ---
        document.querySelectorAll("[data-jump-date]").forEach((btn) => {
            btn.addEventListener("click", () => {
                const target = btn.getAttribute("data-jump-date");
                if (!target) return;
                const existsInGrid = cells.some(
                    (c) => c.getAttribute("data-cal-date") === target,
                );
                if (existsInGrid) {
                    selectDate(target);
                } else {
                    const [y, m] = target.split("-");
                    const url = new URL(window.location.href);
                    url.searchParams.set("year", String(Number(y)));
                    url.searchParams.set("month", String(Number(m)));
                    window.location.href = url.toString();
                }
            });
        });

        // --- Sinkronisasi Tanggal Mulai & Selesai ---
        inputStart?.addEventListener("change", () => {
            if (inputEnd && inputEnd.value < inputStart.value) {
                inputEnd.value = inputStart.value;
            }
        });

        // --- Tombol Modal & Keyboard ---
        document
            .getElementById("calOpenCreateBtn")
            ?.addEventListener("click", () => openCreateModal(selectedDate));

        document
            .getElementById("calAddOnSelectedBtn")
            ?.addEventListener("click", () => openCreateModal(selectedDate));

        document
            .getElementById("calOpenImportBtn")
            ?.addEventListener("click", openImportModal);

        document.addEventListener("click", (e) => {
            if (
                e.target.closest("[data-cal-close-modal]") ||
                e.target === modal
            ) {
                closeModal();
            }
            if (
                e.target.closest("[data-cal-close-delete]") ||
                e.target === deleteModal
            ) {
                closeDeleteModal();
            }
            if (
                e.target.closest("[data-cal-close-import]") ||
                e.target === importModal
            ) {
                closeImportModal();
            }
        });

        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape") {
                closeModal();
                closeDeleteModal();
                closeImportModal();
            }
        });

        // Inisialisasi tanggal aktif pertama kali
        const initialDate = cells.some(
            (c) => c.getAttribute("data-cal-date") === todayKey,
        )
            ? todayKey
            : cells
                  .find((c) => !c.classList.contains("is-outside"))
                  ?.getAttribute("data-cal-date") || todayKey;

        selectDate(initialDate);
    };

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initAcademicCalendar);
    } else {
        initAcademicCalendar();
    }
})();
