@php
    $isEdit = $item->exists;
    $pageTitle = $isEdit ? 'Edit Program Studi' : 'Tambah Program Studi';
@endphp

<x-dashboard.layout.app :title="$pageTitle" :page-title="$pageTitle">
    <div class="g">
        <div class="card" style="padding:14px 22px;">
            <div class="ch2" style="margin-bottom:0;">
                <div>
                    <p style="margin:0 0 2px;font-size:0.75rem;color:var(--mut);">
                        <a href="{{ route('superadmin.prodi.index') }}" style="color:var(--pri);font-weight:600;">Program
                            Studi</a>
                        <span style="opacity:.5;"> / </span>{{ $isEdit ? 'Ubah' : 'Tambah' }}
                    </p>
                    <h2 style="margin:0;font-size:1.15rem;">{{ $pageTitle }}</h2>
                </div>
                <a href="{{ route('superadmin.prodi.index') }}" class="btn gh">&larr; Kembali</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="al w" role="alert">
                <strong style="display:block;margin-bottom:6px;">Periksa kembali isian berikut:</strong>
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" id="prodiForm"
            action="{{ $isEdit ? route('superadmin.prodi.update', $item) : route('superadmin.prodi.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="prd-layout">
                <div class="card" style="min-width:0;">
                    <h2 style="margin-bottom:6px;">Detail program studi</h2>
                    <p style="margin:0 0 22px;font-size:0.85rem;color:var(--mut);">
                        Hubungkan prodi ke fakultas dan lengkapi jenjang, akreditasi, serta deskripsi program studi.
                    </p>

                    <div class="f">
                        <label for="fakultas_id">Fakultas <span style="color:var(--err)">*</span></label>
                        <select id="fakultas_id" name="fakultas_id" required>
                            <option value="">— Pilih fakultas —</option>
                            @foreach ($fakultasList as $f)
                                <option value="{{ $f->id }}" @selected((string) old('fakultas_id', $item->fakultas_id) === (string) $f->id)>
                                    {{ $f->jeneng }}
                                </option>
                            @endforeach
                        </select>
                        @error('fakultas_id')
                            <small style="color:var(--err);">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="f">
                        <label for="jeneng">Nama program studi <span style="color:var(--err)">*</span></label>
                        <input id="jeneng" name="jeneng" type="text" required maxlength="150"
                            value="{{ old('jeneng', $item->jeneng) }}" placeholder="Contoh: Keperawatan"
                            autocomplete="off">
                        @error('jeneng')
                            <small style="color:var(--err);">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="row-2" style="align-items: start;">
                        <div class="f">
                            <label for="undhak">Jenjang <span style="color:var(--err)">*</span></label>
                            <select id="undhak" name="undhak" required>
                                <option value="">— Pilih Jenjang —</option>
                                @foreach (['D3', 'D4', 'S1'] as $j)
                                    <option value="{{ $j }}" @selected(old('undhak', $item->undhak) === $j)>
                                        {{ $j }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="f">
                            <label for="akreditasi_id">Sertifikat Akreditasi</label>

                            <div class="cs-wrapper" id="cs-akreditasi">
                                <div class="cs-trigger" tabindex="0">
                                    <span class="cs-value">— Pilih Sertifikat —</span>
                                    <svg class="cs-arrow" width="16" height="16" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M6 9l6 6 6-6" />
                                    </svg>
                                </div>

                                <div class="cs-dropdown">
                                    <div class="cs-search-box">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <circle cx="11" cy="11" r="8"></circle>
                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                        </svg>
                                        <input type="text" class="cs-search" placeholder="Cari sertifikat..."
                                            autocomplete="off">
                                    </div>

                                    <div class="cs-options">
                                        <div class="cs-option" data-value="">— Pilih Sertifikat —</div>
                                        @foreach ($akreditasiList as $akr)
                                            <div class="cs-option" data-value="{{ $akr->id }}"
                                                data-search="{{ strtolower($akr->status_akred . ' ' . $akr->jeneng) }}"
                                                @if ((string) old('akreditasi_id', $item->akreditasi_id) === (string) $akr->id) data-selected="true" @endif>
                                                {{ $akr->status_akred }} - {{ $akr->jeneng }}
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="cs-empty" style="display: none;">Data tidak ditemukan.</div>
                                </div>

                                <select id="akreditasi_id" name="akreditasi_id" style="display: none;">
                                    <option value="">— Pilih Sertifikat —</option>
                                    @foreach ($akreditasiList as $akr)
                                        <option value="{{ $akr->id }}" @selected((string) old('akreditasi_id', $item->akreditasi_id) === (string) $akr->id)>
                                            {{ $akr->status_akred }} - {{ $akr->jeneng }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="f-hint" style="margin-top:8px;">
                                <svg width="12" height="12" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg>
                                Belum ada datanya?
                                <a href="{{ route('superadmin.akreditasi.create') }}" target="_blank">Tambah di menu
                                    Akreditasi</a>.
                            </div>
                            @error('akreditasi_id')
                                <small style="color:var(--err);">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="f">
                        <label for="tandha">
                            Slug URL
                            @if ($isEdit)
                                <span style="font-weight:400;color:var(--mut);font-size:.78rem;">
                                    &middot;
                                    <button type="button" id="tandhaLock"
                                        style="background:none;border:0;padding:0;cursor:pointer;color:var(--pri);font-weight:600;font-size:.78rem;">
                                        ubah manual
                                    </button>
                                </span>
                            @endif
                        </label>
                        <input id="tandha" name="tandha" type="text" maxlength="150"
                            class="prd-readonly-input" value="{{ old('tandha', $item->tandha) }}"
                            placeholder="Otomatis dari nama prodi" readonly data-auto="1">
                        <small style="color:var(--mut);font-size:.78rem;display:block;margin-top:6px;">
                            Dibuat otomatis dari nama program studi. Hanya huruf, angka, dan tanda hubung.
                        </small>
                        @error('tandha')
                            <small style="color:var(--err);">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="f">
                        <label for="katranganEditor">Deskripsi singkat</label>
                        <div class="rte-box" id="katranganRte">
                            <div class="rte-toolbar" role="toolbar" aria-label="Format teks deskripsi">
                                <select class="rte-select" id="rteBlockFormat" title="Gaya Paragraf"
                                    aria-label="Gaya Paragraf">
                                    <option value="P">Paragraf</option>
                                    <option value="H3">Subjudul Besar (H3)</option>
                                    <option value="H4">Subjudul Kecil (H4)</option>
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

                            <div id="katranganEditor" class="rte-editor" contenteditable="true"
                                data-placeholder="Tulis profil singkat, kompetensi lulusan, dan keunggulan program studi…">
                                {!! old('katrangan', $item->katrangan) !!}</div>

                            <div class="rte-footer">
                                <span id="rteWordCount">0 kata · 0 karakter</span>
                            </div>
                        </div>
                        <textarea id="katrangan" name="katrangan" class="is-hidden">{{ old('katrangan', $item->katrangan) }}</textarea>
                        @error('katrangan')
                            <small style="color:var(--err);">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="f" style="max-width:260px;">
                        <label for="urutan">Urutan tampil</label>
                        <input id="urutan" type="number" name="urutan" min="0" max="9999"
                            value="{{ old('urutan', $item->urutan ?? 0) }}">
                    </div>

                    <div class="f">
                        <span class="f-label">Publikasi</span>
                        <label class="sw" for="urip">
                            <input type="hidden" name="urip" value="0">
                            <input id="urip" class="sw-in" type="checkbox" name="urip" value="1"
                                @checked(old('urip', $item->urip ?? true))>
                            <span class="sw-track" aria-hidden="true"></span>
                            <span class="sw-text">
                                <strong>Tampilkan di situs publik</strong>
                                <small>Nonaktif = tersimpan, tidak tampil di landing.</small>
                            </span>
                            <span class="sw-state sw-state-on">Tampil</span>
                            <span class="sw-state sw-state-off">Disembunyikan</span>
                        </label>
                    </div>

                    <div
                        style="display:flex;gap:10px;margin-top:28px;padding-top:22px;border-top:1px solid var(--line);">
                        <button type="submit" class="btn">{{ $isEdit ? 'Simpan perubahan' : 'Simpan' }}</button>
                        <a href="{{ route('superadmin.prodi.index') }}" class="btn gh">Batal</a>
                    </div>
                </div>

                <aside class="prd-aside">
                    <div class="card side-live-card">
                        <div class="side-live-head">
                            <span class="side-live-dot">Live Preview</span>
                            <span class="side-status-pill" id="previewStatus">Tampil</span>
                        </div>

                        <div class="side-tile">
                            <div class="side-tile__badges">
                                <span class="side-tile__jenjang" id="previewJenjang">JENJANG</span>
                                <span class="side-tile__akred" id="previewAkred">Belum terakreditasi</span>
                            </div>
                            <h4 class="side-tile__title" id="previewTitle">Nama Program Studi</h4>
                            <p class="side-tile__fak" id="previewFakultas">Fakultas belum dipilih</p>
                            <p class="side-tile__desc" id="previewDesc">
                                Ringkasan program studi akan tampil di sini secara otomatis saat Anda mengetik.
                            </p>
                            <div class="side-tile__url">
                                <span>URL</span>
                                <code id="slugPreview">/prodi/…</code>
                            </div>
                        </div>
                    </div>

                    <div class="card side-summary">
                        <div class="side-head">
                            <span class="side-badge {{ $isEdit ? 'is-edit' : 'is-new' }}">
                                {{ $isEdit ? 'Mode Edit' : 'Prodi Baru' }}
                            </span>
                            <h3 style="margin:8px 0 4px;">Kelengkapan Data</h3>
                            <p>Kolom bertanda <span style="color:var(--err)">*</span> wajib diisi.</p>
                        </div>

                        <ul class="side-checklist" id="checklist">
                            <li data-check="fakultas_id">
                                <span class="dot"></span> Fakultas dipilih
                            </li>
                            <li data-check="jeneng">
                                <span class="dot"></span> Nama program studi
                            </li>
                            <li data-check="undhak">
                                <span class="dot"></span> Jenjang ditentukan
                            </li>
                            <li data-check="akred">
                                <span class="dot"></span> Sertifikat akreditasi
                            </li>
                            <li data-check="katrangan">
                                <span class="dot"></span> Deskripsi singkat
                            </li>
                        </ul>

                        <div class="side-progress">
                            <div class="side-progress-bar"><span id="progressBar" style="width:0%"></span></div>
                            <small><span id="progressText">0</span>%</small>
                        </div>
                    </div>

                    <div class="card">
                        <h3 style="margin-bottom:10px;font-size:0.95rem;">Panduan</h3>
                        <ul class="side-tips">
                            <li>Pilih fakultas induk yang sudah aktif.</li>
                            <li>Jenjang wajib: D3, D4, atau S1.</li>
                            <li>Slug URL dibuat otomatis dari nama prodi.</li>
                            <li>Gunakan poin daftar pada deskripsi agar mudah dibaca calon mahasiswa.</li>
                        </ul>
                    </div>
                </aside>
            </div>
        </form>
    </div>

    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/landing/pendidikan/prodi/form.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('admin/landing/pendidikan/prodi/form.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
