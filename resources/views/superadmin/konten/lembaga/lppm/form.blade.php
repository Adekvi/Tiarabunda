@php
    $isEdit = $lppm->exists;
    $pageTitle = $isEdit ? 'Edit Konten LPPM' : 'Tambah Konten LPPM';
    $formAction = $isEdit ? route('superadmin.lppm.update', $lppm) : route('superadmin.lppm.store');
    $selectedKat = old('kategori', $lppm->kategori ?: 'penelitian');
    $meta = old('data_tambahan', $lppm->data_tambahan ?? []);
@endphp

<x-dashboard.layout.app :title="$pageTitle" :pageTitle="$pageTitle">

    <div class="lppm-form-shell">
        <div class="card lppm-form-card">
            <div style="margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--line);">
                <h2 style="margin: 0; font-size: 1.1rem; font-weight: 800;">{{ $pageTitle }}</h2>
                <p style="margin: 4px 0 0; font-size: 13px; color: var(--mut);">
                    Kelola informasi profil, program penelitian, pengabdian masyarakat, publikasi jurnal, dan HKI.
                </p>
            </div>

            <form method="POST" action="{{ $formAction }}" id="lppmForm">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="lppm-grid">
                    <div class="lppm-field">
                        <label for="kategori">Kategori LPPM <span style="color: var(--err);">*</span></label>
                        <select id="kategori" name="kategori" required>
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}" @selected($selectedKat === $key)>{{ $label }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori')
                            <span class="lppm-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="lppm-field">
                        <label for="urutan">Urutan Tampil</label>
                        <input type="number" id="urutan" name="urutan" min="0" max="99999"
                            value="{{ old('urutan', $lppm->urutan ?? 0) }}">
                        <span class="lppm-help">Angka terkecil tampil lebih dulu pada kategori terkait.</span>
                        @error('urutan')
                            <span class="lppm-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="lppm-field">
                        <label for="judhul">Judul Program / Layanan / Karya <span
                                style="color: var(--err);">*</span></label>
                        <input type="text" id="judhul" name="judhul" value="{{ old('judhul', $lppm->judhul) }}"
                            placeholder="Contoh: Pendampingan Posyandu Remaja Berbasis Digital" required>
                        @error('judhul')
                            <span class="lppm-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="lppm-field">
                        <label for="tandha">Slug URL (Otomatis)</label>
                        <input type="text" id="tandha" name="tandha" class="lppm-readonly"
                            value="{{ old('tandha', $lppm->tandha) }}" placeholder="Otomatis dari judul program / karya"
                            readonly tabindex="-1">
                        <span class="lppm-help">Terbentuk otomatis secara realtime dari judul konten.</span>
                        @error('tandha')
                            <span class="lppm-err">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Deskripsi dengan Rich Text Editor --}}
                    <div class="lppm-field full">
                        <label for="isiEditor">Deskripsi / Konten Lengkap</label>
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
                                data-placeholder="Tuliskan ringkasan kegiatan, tujuan penelitian/pengabdian, luaran, atau prosedur layanan LPPM...">
                                {!! old('isi', $lppm->isi) !!}</div>

                            <div class="rte-footer">
                                <span id="rteWordCount">0 kata · 0 karakter</span>
                            </div>
                        </div>

                        <textarea id="isi" name="isi" class="is-hidden">{{ old('isi', $lppm->isi) }}</textarea>
                        @error('isi')
                            <span class="lppm-err">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Metadata Terstruktur (disimpan ke kolom JSON data_tambahan) --}}
                    <div class="lppm-field full">
                        <div class="lppm-meta-box">
                            <div class="lppm-meta-box-head">
                                <b style="font-size: 13px; color: var(--ink);">Detail Metadata Tambahan (Opsional)</b>
                                <div style="font-size: 12px; color: var(--mut);">
                                    Isi kolom yang relevan sesuai kategori yang dipilih (tersimpan otomatis di
                                    <code>data_tambahan</code>).
                                </div>
                            </div>

                            <div class="lppm-field">
                                <label for="meta_skema" id="lblMetaSkema">Skema / Jenis Program</label>
                                <input type="text" id="meta_skema" name="data_tambahan[skema]"
                                    value="{{ $meta['skema'] ?? '' }}"
                                    placeholder="Contoh: Hibah Internal / PKM / Jurnal SINTA">
                            </div>

                            <div class="lppm-field">
                                <label for="meta_pelaksana" id="lblMetaPelaksana">Ketua Peneliti / Tim
                                    Pelaksana</label>
                                <input type="text" id="meta_pelaksana" name="data_tambahan[pelaksana]"
                                    value="{{ $meta['pelaksana'] ?? '' }}"
                                    placeholder="Contoh: Dr. Bdn. Lusy Pratiwi, M.K.M. dkk.">
                            </div>

                            <div class="lppm-field">
                                <label for="meta_tahun">Tahun / Periode</label>
                                <input type="text" id="meta_tahun" name="data_tambahan[tahun]"
                                    value="{{ $meta['tahun'] ?? '' }}" placeholder="Contoh: 2026">
                            </div>

                            <div class="lppm-field">
                                <label for="meta_sumber" id="lblMetaSumber">Sumber Dana / Mitra Sasaran</label>
                                <input type="text" id="meta_sumber" name="data_tambahan[sumber_dana]"
                                    value="{{ $meta['sumber_dana'] ?? '' }}"
                                    placeholder="Contoh: Kemdiktisaintek / Kelurahan Krukut Depok">
                            </div>

                            <div class="lppm-field">
                                <label for="meta_nomor">Nomor Kontrak / ISSN / Sertifikat HKI</label>
                                <input type="text" id="meta_nomor" name="data_tambahan[nomor_identitas]"
                                    value="{{ $meta['nomor_identitas'] ?? '' }}"
                                    placeholder="Contoh: EC00202612345 atau ISSN 2809-XXXX">
                            </div>

                            <div class="lppm-field">
                                <label for="meta_tautan">Tautan Portal / Jurnal / Dokumen</label>
                                <input type="url" id="meta_tautan" name="data_tambahan[tautan]"
                                    value="{{ $meta['tautan'] ?? '' }}"
                                    placeholder="https://ojs.universitastiarabunda.ac.id/...">
                                @error('data_tambahan.tautan')
                                    <span class="lppm-err">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Toggle Switch Publikasi --}}
                    <div class="lppm-field full">
                        <span class="lppm-label">Publikasi</span>
                        <label class="lppm-switch" for="urip">
                            <input type="hidden" name="urip" value="0">
                            <input id="urip" class="lppm-switch__in" type="checkbox" name="urip"
                                value="1" @checked(old('urip', $lppm->urip ?? true))>
                            <span class="lppm-switch__track" aria-hidden="true"></span>
                            <span class="lppm-switch__text">
                                <strong>Publikasikan konten ini di halaman LPPM</strong>
                                <small>Nonaktif = tersimpan sebagai draf/arsip, tidak tampil di situs publik.</small>
                            </span>
                            <span class="lppm-switch__state is-on">Tampil</span>
                            <span class="lppm-switch__state is-off">Disembunyikan</span>
                        </label>
                    </div>
                </div>

                <div class="lppm-form-foot">
                    <a href="{{ route('superadmin.lppm.index') }}" class="lppm-btn-ghost">Batal</a>
                    <button type="submit" class="btn">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Konten LPPM' }}
                    </button>
                </div>
            </form>
        </div>

        {{-- Sidebar Preview & Panduan LPPM --}}
        <aside class="lppm-side">
            <div class="card lppm-side-card">
                <h3 class="lppm-side-title">Pratinjau Kartu LPPM</h3>
                <div class="lppm-preview-card">
                    <span class="lppm-badge {{ $selectedKat }}" id="prevKategori">
                        {{ $categories[$selectedKat] ?? 'Penelitian & Hibah' }}
                    </span>
                    <b style="font-size: 14px; color: var(--ink);" id="prevJudhul">
                        {{ old('judhul', $lppm->judhul ?: 'Judul Program / Layanan LPPM') }}
                    </b>
                    <div style="font-size: 12px; color: var(--mut);" id="prevMeta">
                        {{ implode(' • ', array_filter([$meta['pelaksana'] ?? null, $meta['tahun'] ?? null])) ?: 'Tim Pelaksana • Tahun' }}
                    </div>
                    <p style="margin: 0; font-size: 12.5px; color: var(--mut); line-height: 1.45;" id="prevIsi">
                        {{ \Illuminate\Support\Str::limit(strip_tags((string) old('isi', $lppm->isi)), 120) ?: 'Ringkasan konten penelitian atau pengabdian masyarakat akan tampil di sini.' }}
                    </p>
                </div>
            </div>

            <div class="card lppm-side-card">
                <h3 class="lppm-side-title">Panduan Kategori LPPM</h3>
                <ul class="lppm-guide">
                    <li><b>Profil &amp; Layanan:</b> Struktur organisasi LPPM, roadmap riset, dan layanan pendampingan
                        dosen.</li>
                    <li><b>Penelitian &amp; Hibah:</b> Daftar riset internal maupun hibah kompetitif nasional.</li>
                    <li><b>Pengabdian Masyarakat:</b> Program pemberdayaan warga, desa binaan, dan edukasi kesehatan.
                    </li>
                    <li><b>Publikasi &amp; HKI:</b> Jurnal ilmiah kampus (OJS), prosiding, serta paten/hak cipta civitas
                        akademika.</li>
                </ul>
            </div>
        </aside>
    </div>

    @push('js')
        <script src="{{ asset('admin/landing/lembaga/lppm/form.js') }}" nonce="{{ request()->attributes->get('csp_nonce') }}"
            defer></script>
    @endpush
</x-dashboard.layout.app>
