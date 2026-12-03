@php
    $isEdit = $lpm->exists;
    $pageTitle = $isEdit ? 'Edit Konten LPM' : 'Tambah Konten LPM';
    $formAction = $isEdit ? route('superadmin.lpm.update', $lpm) : route('superadmin.lpm.store');
    $selectedKat = old('kategori', $lpm->kategori ?: 'spmi');
    $meta = old('data_tambahan', $lpm->data_tambahan ?? []);
@endphp

<x-dashboard.layout.app :title="$pageTitle" :pageTitle="$pageTitle">
    <div class="lpm-form-shell">
        <div class="card lpm-form-card">
            <div style="margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--line);">
                <h2 style="margin: 0; font-size: 1.1rem; font-weight: 800;">{{ $pageTitle }}</h2>
                <p style="margin: 4px 0 0; font-size: 13px; color: var(--mut);">
                    Kelola dokumen SPMI (PPEPP), laporan Audit Mutu Internal (AMI), status akreditasi, serta survei
                    kepuasan.
                </p>
            </div>

            <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" id="lpmForm">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="lpm-grid">
                    <div class="lpm-field">
                        <label for="kategori">Kategori LPM <span style="color: var(--err);">*</span></label>
                        <select id="kategori" name="kategori" required>
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}" @selected($selectedKat === $key)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori')
                            <span class="lpm-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="lpm-field">
                        <label for="urutan">Urutan Tampil</label>
                        <input type="number" id="urutan" name="urutan" min="0" max="99999"
                            value="{{ old('urutan', $lpm->urutan ?? 0) }}">
                        <span class="lpm-help">Angka terkecil tampil lebih dulu pada kategori terkait.</span>
                        @error('urutan')
                            <span class="lpm-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="lpm-field">
                        <label for="judhul">Judul Dokumen / Program / Prodi <span
                                style="color: var(--err);">*</span></label>
                        <input type="text" id="judhul" name="judhul" value="{{ old('judhul', $lpm->judhul) }}"
                            placeholder="Contoh: Kebijakan SPMI Universitas / Akreditasi S1 Kebidanan" required>
                        @error('judhul')
                            <span class="lpm-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="lpm-field">
                        <label for="tandha">Slug URL (Otomatis)</label>
                        <input type="text" id="tandha" name="tandha" class="lpm-readonly"
                            value="{{ old('tandha', $lpm->tandha) }}"
                            placeholder="Otomatis dari judul dokumen / program" readonly tabindex="-1">
                        <span class="lpm-help">Terbentuk otomatis secara realtime dari judul konten.</span>
                        @error('tandha')
                            <span class="lpm-err">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Deskripsi dengan Rich Text Editor --}}
                    <div class="lpm-field full">
                        <label for="isiEditor">Deskripsi / Ringkasan Mutu</label>
                        <div class="rte-box" id="isiRte">
                            <div class="rte-toolbar" role="toolbar" aria-label="Format teks deskripsi">
                                <select class="rte-select" id="rteBlockFormat" title="Gaya Paragraf"
                                    aria-label="Gaya Paragraf">
                                    <option value="P">Paragraf</option>
                                    <option value="H2">Judul Besar (H2)</option>
                                    <option value="H3">Subjudul (H3)</option>
                                    <option value="BLOCKQUOTE">Kutipan</option>
                                </select>

                                <span class="rte-sep" aria-hidden="true"></span>

                                <button type="button" class="rte-btn" data-cmd="bold" title="Tebal (Ctrl+B)">
                                    <strong>B</strong>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="italic" title="Miring (Ctrl+I)">
                                    <em>I</em>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="underline"
                                    title="Garis bawah (Ctrl+U)">
                                    <u>U</u>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="strikeThrough" title="Coret">
                                    <s>S</s>
                                </button>

                                <span class="rte-sep" aria-hidden="true"></span>

                                <button type="button" class="rte-btn" data-cmd="justifyLeft" title="Rata Kiri"
                                    aria-label="Rata Kiri">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <line x1="3" y1="6" x2="21" y2="6" />
                                        <line x1="3" y1="12" x2="15" y2="12" />
                                        <line x1="3" y1="18" x2="18" y2="18" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="justifyCenter" title="Rata Tengah"
                                    aria-label="Rata Tengah">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <line x1="3" y1="6" x2="21" y2="6" />
                                        <line x1="6" y1="12" x2="18" y2="12" />
                                        <line x1="4" y1="18" x2="20" y2="18" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="justifyRight" title="Rata Kanan"
                                    aria-label="Rata Kanan">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <line x1="3" y1="6" x2="21" y2="6" />
                                        <line x1="9" y1="12" x2="21" y2="12" />
                                        <line x1="6" y1="18" x2="21" y2="18" />
                                    </svg>
                                </button>

                                <span class="rte-sep" aria-hidden="true"></span>

                                <button type="button" class="rte-btn" data-cmd="insertUnorderedList"
                                    title="Daftar Poin" aria-label="Daftar Poin">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <line x1="9" y1="6" x2="20" y2="6" />
                                        <line x1="9" y1="12" x2="20" y2="12" />
                                        <line x1="9" y1="18" x2="20" y2="18" />
                                        <circle cx="4" cy="6" r="1.5" fill="currentColor" />
                                        <circle cx="4" cy="12" r="1.5" fill="currentColor" />
                                        <circle cx="4" cy="18" r="1.5" fill="currentColor" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="insertOrderedList"
                                    title="Daftar Bernomor" aria-label="Daftar Bernomor">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <line x1="10" y1="6" x2="21" y2="6" />
                                        <line x1="10" y1="12" x2="21" y2="12" />
                                        <line x1="10" y1="18" x2="21" y2="18" />
                                        <path d="M4 6h1v4" />
                                        <path d="M4 10h2" />
                                        <path d="M6 18H4c0-1 2-2 2-3s-1-1.5-2-1" />
                                    </svg>
                                </button>

                                <span class="rte-sep" aria-hidden="true"></span>

                                <button type="button" class="rte-btn" data-action="link" title="Sisipkan Tautan"
                                    aria-label="Sisipkan Tautan">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                        <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="unlink" title="Hapus Tautan"
                                    aria-label="Hapus Tautan">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="m18.84 12.25 1.72-1.71h-.02a5.004 5.004 0 0 0-.12-7.07 5.006 5.006 0 0 0-6.95 0l-1.72 1.71" />
                                        <path
                                            d="m5.17 11.75-1.71 1.71a5.004 5.004 0 0 0 .12 7.07 5.006 5.006 0 0 0 6.95 0l1.71-1.71" />
                                        <line x1="2" y1="2" x2="22" y2="22" />
                                    </svg>
                                </button>

                                <span class="rte-sep" aria-hidden="true"></span>

                                <button type="button" class="rte-btn" data-cmd="undo" title="Urungkan (Ctrl+Z)"
                                    aria-label="Urungkan">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M3 7v6h6" />
                                        <path d="M21 17a9 9 0 0 0-9-9 9 9 0 0 0-6 2.3L3 13" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="redo" title="Ulangi (Ctrl+Y)"
                                    aria-label="Ulangi">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M21 7v6h-6" />
                                        <path d="M3 17a9 9 0 0 1 9-9 9 9 0 0 1 6 2.3l3 2.7" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-action="clear-format"
                                    title="Hapus semua gaya teks (Bold, Italic, Heading, List) menjadi teks biasa">
                                    Reset Format
                                </button>
                                <button type="button" class="rte-btn" data-action="clear-all"
                                    title="Hapus seluruh isi deskripsi" style="color:var(--err);">
                                    Kosongkan
                                </button>
                            </div>

                            <div id="isiEditor" class="rte-editor" contenteditable="true"
                                data-placeholder="Tuliskan penjelasan standar mutu, hasil AMI, keterangan SK akreditasi, atau informasi layanan LPM...">
                                {!! old('isi', $lpm->isi) !!}</div>

                            <div class="rte-footer">
                                <span id="rteWordCount">0 kata · 0 karakter</span>
                            </div>
                        </div>

                        <textarea id="isi" name="isi" class="is-hidden">{{ old('isi', $lpm->isi) }}</textarea>
                        @error('isi')
                            <span class="lpm-err">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Upload Berkas Mutu / Sertifikat Akreditasi --}}
                    <div class="lpm-field full">
                        <label for="file">Lampiran Dokumen Mutu / Sertifikat SK <span
                                style="font-weight: 400; color: var(--mut);">(Opsional)</span></label>
                        <div class="lpm-dropzone" id="lpmFileDropzone">
                            <input type="file" id="file" name="file" class="lpm-dropzone__input"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.zip">

                            <div class="lpm-dropzone__body" id="lpmFileIdle">
                                <div class="lpm-dropzone__icon" aria-hidden="true">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                        <line x1="12" y1="18" x2="12" y2="12" />
                                        <polyline points="9 15 12 12 15 15" />
                                    </svg>
                                </div>
                                <div class="lpm-dropzone__text">
                                    <strong>Klik untuk memilih dokumen mutu / SK atau seret ke sini</strong>
                                    <span>Mendukung PDF, Word (DOC/DOCX), Excel (XLS/XLSX), ZIP · Maksimal 10 MB</span>
                                </div>
                                <span class="lpm-dropzone__cta">Pilih Berkas</span>
                            </div>

                            <div class="lpm-dropzone__selected is-hidden" id="lpmFileSelected">
                                <div class="lpm-file-badge" id="lpmSelectedExt">FILE</div>
                                <div class="lpm-file-info">
                                    <strong id="lpmSelectedName">dokumen-mutu.pdf</strong>
                                    <span id="lpmSelectedMeta">0 KB · Siap diunggah</span>
                                </div>
                                <button type="button" class="lpm-file-clear" id="lpmFileClear"
                                    title="Batalkan berkas yang baru dipilih">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                    Batal
                                </button>
                            </div>
                        </div>

                        @if ($isEdit && $lpm->path_file)
                            @php
                                $ext = strtoupper(
                                    $lpm->file_extension ?: pathinfo($lpm->path_file, PATHINFO_EXTENSION) ?: 'FILE',
                                );
                            @endphp
                            <div class="lpm-file-card">
                                <div class="lpm-file-card__left">
                                    <span class="lpm-file-badge"
                                        data-ext="{{ $ext }}">{{ $ext }}</span>
                                    <div class="lpm-file-info">
                                        <div class="lpm-file-status">
                                            <span class="lpm-status-dot"></span>
                                            Berkas terpasang saat ini
                                        </div>
                                        <strong title="{{ $lpm->nama_file_asli ?: basename($lpm->path_file) }}">
                                            {{ $lpm->nama_file_asli ?: basename($lpm->path_file) }}
                                        </strong>
                                        @if ($lpm->file_exists)
                                            <span>Ukuran: {{ $lpm->file_size }}</span>
                                        @else
                                            <span style="color: var(--err);">Berkas fisik tidak ditemukan di
                                                server</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                        @error('file')
                            <span class="lpm-err">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Metadata Terstruktur (disimpan ke kolom JSON data_tambahan) --}}
                    <div class="lpm-field full">
                        <div class="lpm-meta-box">
                            <div class="lpm-meta-box-head">
                                <b style="font-size: 13px; color: var(--ink);">Detail Metadata Mutu &amp; Akreditasi
                                    (Opsional)</b>
                                <div style="font-size: 12px; color: var(--mut);">
                                    Isi kolom yang sesuai dengan kategori (tersimpan otomatis di
                                    <code>data_tambahan</code>).
                                </div>
                            </div>

                            <div class="lpm-field">
                                <label for="meta_kode">Nomor / Kode Dokumen atau SK</label>
                                <input type="text" id="meta_kode" name="data_tambahan[kode_dokumen]"
                                    value="{{ $meta['kode_dokumen'] ?? '' }}"
                                    placeholder="Contoh: SPMI-KBJ-01 / SK No. 0412/LAM-PTKes/2026">
                            </div>

                            <div class="lpm-field">
                                <label for="meta_siklus">Tahap Siklus PPEPP / Jenis Dokumen</label>
                                <input type="text" id="meta_siklus" name="data_tambahan[siklus_ppepp]"
                                    value="{{ $meta['siklus_ppepp'] ?? '' }}"
                                    placeholder="Contoh: Penetapan / Evaluasi (AMI) / Standar Mutu">
                            </div>

                            <div class="lpm-field">
                                <label for="meta_lembaga">Lembaga Akreditasi / Unit Audit</label>
                                <input type="text" id="meta_lembaga" name="data_tambahan[lembaga_akreditasi]"
                                    value="{{ $meta['lembaga_akreditasi'] ?? '' }}"
                                    placeholder="Contoh: BAN-PT / LAM-PTKes / Seluruh Prodi">
                            </div>

                            <div class="lpm-field">
                                <label for="meta_peringkat">Peringkat Akreditasi / Status Capaian</label>
                                <input type="text" id="meta_peringkat" name="data_tambahan[peringkat]"
                                    value="{{ $meta['peringkat'] ?? '' }}"
                                    placeholder="Contoh: Unggul / Baik Sekali / Terpenuhi">
                            </div>

                            <div class="lpm-field">
                                <label for="meta_berlaku">Masa Berlaku / Periode Siklus</label>
                                <input type="text" id="meta_berlaku" name="data_tambahan[masa_berlaku]"
                                    value="{{ $meta['masa_berlaku'] ?? '' }}"
                                    placeholder="Contoh: s.d. 18 Agustus 2030 atau TA 2025/2026">
                            </div>

                            <div class="lpm-field">
                                <label for="meta_tahun">Tahun Penetapan / Terbit</label>
                                <input type="text" id="meta_tahun" name="data_tambahan[tahun]"
                                    value="{{ $meta['tahun'] ?? '' }}" placeholder="Contoh: 2026">
                            </div>

                            <div class="lpm-field full">
                                <label for="meta_tautan">Tautan Portal e-SPMI / Survei Monev / Repositori</label>
                                <input type="url" id="meta_tautan" name="data_tambahan[tautan]"
                                    value="{{ $meta['tautan'] ?? '' }}"
                                    placeholder="https://spmi.universitastiarabunda.ac.id/...">
                                @error('data_tambahan.tautan')
                                    <span class="lpm-err">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Toggle Switch Publikasi --}}
                    <div class="lpm-field full">
                        <span class="lpm-label">Publikasi</span>
                        <label class="lpm-switch" for="urip">
                            <input type="hidden" name="urip" value="0">
                            <input id="urip" class="lpm-switch__in" type="checkbox" name="urip"
                                value="1" @checked(old('urip', $lpm->urip ?? true))>
                            <span class="lpm-switch__track" aria-hidden="true"></span>
                            <span class="lpm-switch__text">
                                <strong>Publikasikan konten ini di halaman LPM</strong>
                                <small>Nonaktif = tersimpan sebagai draf/arsip, tidak tampil di situs publik.</small>
                            </span>
                            <span class="lpm-switch__state is-on">Tampil</span>
                            <span class="lpm-switch__state is-off">Disembunyikan</span>
                        </label>
                    </div>
                </div>

                <div class="lpm-form-foot">
                    <a href="{{ route('superadmin.lpm.index') }}" class="lpm-btn-ghost">Batal</a>
                    <button type="submit" class="btn">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Konten LPM' }}
                    </button>
                </div>
            </form>
        </div>

        {{-- Sidebar Preview & Panduan LPM --}}
        <aside class="lpm-side">
            <div class="card lpm-side-card">
                <h3 class="lpm-side-title">Pratinjau Kartu LPM</h3>
                <div class="lpm-preview-card">
                    <span class="lpm-badge {{ $selectedKat }}" id="prevKategori">
                        {{ $categories[$selectedKat] ?? 'Dokumen SPMI (PPEPP)' }}
                    </span>
                    <b style="font-size: 14px; color: var(--ink);" id="prevJudhul">
                        {{ old('judhul', $lpm->judhul ?: 'Judul Dokumen / Program LPM') }}
                    </b>
                    <div style="font-size: 12px; color: var(--mut);" id="prevMeta">
                        {{ implode(' • ', array_filter([$meta['kode_dokumen'] ?? null, $meta['peringkat'] ?? null, $meta['tahun'] ?? null])) ?: 'Kode Dokumen / Peringkat • Tahun' }}
                    </div>
                    <p style="margin: 0; font-size: 12.5px; color: var(--mut); line-height: 1.45;" id="prevIsi">
                        {{ \Illuminate\Support\Str::limit(strip_tags((string) old('isi', $lpm->isi)), 120) ?: 'Ringkasan dokumen mutu, siklus PPEPP, atau informasi akreditasi akan tampil di sini.' }}
                    </p>
                </div>
            </div>

            <div class="card lpm-side-card">
                <h3 class="lpm-side-title">Panduan Kategori LPM</h3>
                <ul class="lpm-guide">
                    <li><b>Profil &amp; Struktur LPM:</b> Visi, misi, tugas pokok, dan struktur organisasi pengelola
                        mutu kampus.</li>
                    <li><b>Dokumen SPMI (PPEPP):</b> Kebijakan, Manual, Standar, dan Formulir Penetapan, Pelaksanaan,
                        Evaluasi, Pengendalian, dan Peningkatan mutu.</li>
                    <li><b>Audit Mutu Internal (AMI):</b> Jadwal, instrumen, serta ringkasan hasil audit siklus tahunan.
                    </li>
                    <li><b>Akreditasi &amp; Monev:</b> Peringkat akreditasi BAN-PT/LAM serta hasil survei kepuasan
                        sivitas akademika.</li>
                </ul>
            </div>
        </aside>
    </div>

    @push('js')
        <script src="{{ asset('admin/landing/lembaga/lpm/form.js') }}" nonce="{{ request()->attributes->get('csp_nonce') }}"
            defer></script>
    @endpush
</x-dashboard.layout.app>
