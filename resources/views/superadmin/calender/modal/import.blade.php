<div class="cal-modal-backdrop" id="calImportModal" aria-hidden="true">
    <div class="card cal-modal cal-modal--lg" role="dialog" aria-modal="true" aria-labelledby="calImportModalTitle">
        <div class="cal-modal__head">
            <div>
                <span class="cal-eyebrow">IMPOR MASSAL JADWAL</span>
                <h3 id="calImportModalTitle">Impor Kalender Akademik dari Excel</h3>
            </div>
            <button type="button" class="cal-close-btn" data-cal-close-import aria-label="Tutup dialog">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>

        {{-- Panduan & Unduh Template --}}
        <div class="cal-import-guide">
            <div class="cal-import-guide__head">
                <div>
                    <strong>Gunakan Template Resmi Sistem</strong>
                    <p>Pastikan urutan dan nama header kolom sesuai dengan struktur database kalender akademik.</p>
                </div>
                <a href="{{ Route::has('superadmin.calendar.template') ? panel_route('calendar.template') : '#' }}"
                    class="cal-tpl-btn" id="calDownloadTemplateBtn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                        <polyline points="7 10 12 15 17 10" />
                        <line x1="12" y1="15" x2="12" y2="3" />
                    </svg>
                    <span>Unduh Template</span>
                </a>
            </div>

            <div class="cal-col-tags" aria-label="Daftar kolom Excel yang didukung">
                <code>title<em>*</em></code>
                <code>category<em>*</em></code>
                <code>academic_year<em>*</em></code>
                <code>semester<em>*</em></code>
                <code>start_date<em>*</em></code>
                <code>end_date</code>
                <code>location</code>
                <code>description</code>
                <code>is_holiday</code>
                <code>is_public</code>
            </div>

            <ul class="cal-import-rules">
                <li><strong>category:</strong> <code>perkuliahan</code>, <code>ujian</code>, <code>pmb</code>,
                    <code>wisuda</code>, <code>libur</code>, atau <code>kegiatan</code>
                </li>
                <li><strong>semester:</strong> <code>ganjil</code>, <code>genap</code>, atau <code>pendek</code> ·
                    <strong>academic_year:</strong> format <code>2026/2027</code>
                </li>
                <li><strong>start_date / end_date:</strong> format <code>YYYY-MM-DD</code> (contoh:
                    <code>2026-12-28</code>) · <strong>is_holiday / is_public:</strong> <code>1</code> atau
                    <code>0</code>
                </li>
            </ul>
        </div>

        <form method="POST"
            action="{{ Route::has('superadmin.calendar.import') ? panel_route('calendar.import') : '#' }}"
            enctype="multipart/form-data" id="calImportForm" class="cal-form">
            @csrf

            <label class="cal-dropzone" id="calImportDropzone" for="calImportFileInput">
                <input type="file" name="file" id="calImportFileInput"
                    accept=".xlsx,.xls,.csv,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel,text/csv"
                    required hidden>

                <div class="cal-dropzone__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                        <polyline points="14 2 14 8 20 8" />
                        <path d="M8 13h2l2 3 2-3h2" />
                    </svg>
                </div>

                <div class="cal-dropzone__body" id="calImportDropText">
                    <strong>Klik untuk memilih file atau seret file Excel ke sini</strong>
                    <small>Mendukung format .xlsx, .xls, atau .csv (maksimal 5 MB)</small>
                </div>

                <div class="cal-dropzone__file" id="calImportFileBadge" hidden>
                    <span id="calImportFileName">file.xlsx</span>
                    <small id="calImportFileSize">0 KB</small>
                </div>
            </label>

            <small class="cal-field-err" id="calImportError" hidden></small>

            <label class="cal-check">
                <input type="checkbox" name="update_existing" value="1" checked>
                <span>Perbarui otomatis jika ditemukan agenda dengan judul dan tanggal mulai yang sama</span>
            </label>

            <div class="cal-modal__foot">
                <button type="button" class="btn gh" data-cal-close-import>Batal</button>
                <button type="submit" class="btn" id="calSubmitImportBtn">Mulai Impor Data</button>
            </div>
        </form>
    </div>
</div>
