@php
    $isEdit = $akademik->exists;
    $pageTitle = $isEdit ? 'Edit Dokumen Akademik' : 'Tambah Dokumen Akademik';
    $formAction = $isEdit ? route('superadmin.akademik.update', $akademik) : route('superadmin.akademik.store');

    $currentKategori = old('kategori', $akademik->kategori ?: 'Umum');
    $kategoriOptions = collect($categories ?? ['Umum'])
        ->push($currentKategori)
        ->filter()
        ->unique()
        ->values();
@endphp

<x-dashboard.layout.app :title="$pageTitle" :pageTitle="$pageTitle">
    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/landing/layanan/akademik/form.css') }}">
    @endpush

    <div class="aka-form-shell">
        <div class="card aka-form-card">
            <div style="margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--line);">
                <h2 style="margin: 0; font-size: 1.1rem; font-weight: 800;">{{ $pageTitle }}</h2>
                <p style="margin: 4px 0 0; font-size: 13px; color: var(--mut);">
                    Lengkapi detail formulir atau panduan akademik yang akan dipublikasikan ke mahasiswa.
                </p>
            </div>

            <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" id="akaForm">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="aka-grid">
                    <div class="aka-field">
                        <label for="jeneng">Nama Dokumen / Layanan <span style="color: var(--err);">*</span></label>
                        <input type="text" id="jeneng" name="jeneng"
                            value="{{ old('jeneng', $akademik->jeneng) }}"
                            placeholder="Contoh: Formulir Pengajuan Cuti Akademik" required>
                        @error('jeneng')
                            <span class="aka-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="aka-field">
                        <label for="tandha">Slug URL Unduhan (Otomatis)</label>
                        <input type="text" id="tandha" name="tandha" class="aka-readonly"
                            value="{{ old('tandha', $akademik->tandha) }}" placeholder="Otomatis dari nama dokumen"
                            readonly tabindex="-1">
                        <span class="aka-help">Endpoint: <code>/layanan/akademik/unduh/&lt;slug&gt;</code></span>
                        @error('tandha')
                            <span class="aka-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="aka-field">
                        <label for="kategori">Kategori Dokumen <span style="color: var(--err);">*</span></label>
                        <select id="kategori" name="kategori" required>
                            @foreach ($kategoriOptions as $cat)
                                <option value="{{ $cat }}" @selected($currentKategori === $cat)>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                        <span class="aka-help">Kelompokkan dokumen agar mudah difilter mahasiswa.</span>
                        @error('kategori')
                            <span class="aka-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="aka-field">
                        <label for="urutan">Urutan Tampil</label>
                        <input type="number" id="urutan" name="urutan" min="0" max="99999"
                            value="{{ old('urutan', $akademik->urutan ?? 0) }}">
                        <span class="aka-help">Angka terkecil tampil lebih dulu di halaman publik.</span>
                        @error('urutan')
                            <span class="aka-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="aka-field full">
                        <label for="katrangan">Keterangan / Deskripsi Singkat</label>
                        <textarea id="katrangan" name="katrangan" rows="3"
                            placeholder="Tuliskan fungsi dokumen, persyaratan, atau alur pengumpulan berkas...">{{ old('katrangan', $akademik->katrangan) }}</textarea>
                        @error('katrangan')
                            <span class="aka-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="aka-field full">
                        <label for="file">
                            Berkas Unduhan
                            @if ($isEdit)
                                <span style="font-weight: 400; color: var(--mut);">(Opsional — unggah jika ingin
                                    mengganti berkas)</span>
                            @else
                                <span style="color: var(--err);">*</span>
                            @endif
                        </label>

                        <div class="aka-dropzone" id="akaDropzone">
                            <input type="file" id="file" name="file" class="aka-dropzone__input"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip" {{ $isEdit ? '' : 'required' }}>

                            <div class="aka-dropzone__body" id="akaDropIdle">
                                <div class="aka-dropzone__icon" aria-hidden="true">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                        <polyline points="17 8 12 3 7 8" />
                                        <line x1="12" y1="3" x2="12" y2="15" />
                                    </svg>
                                </div>
                                <div class="aka-dropzone__text">
                                    <strong>Klik untuk memilih berkas atau seret ke area ini</strong>
                                    <span>Mendukung PDF, DOC/DOCX, XLS/XLSX, PPT/PPTX, ZIP · Maksimal 10 MB</span>
                                </div>
                                <span class="aka-dropzone__cta">Pilih Berkas</span>
                            </div>

                            <div class="aka-dropzone__selected is-hidden" id="akaDropSelected">
                                <div class="aka-file-badge" id="akaSelectedExt">FILE</div>
                                <div class="aka-file-info">
                                    <strong id="akaSelectedName">nama-berkas.pdf</strong>
                                    <span id="akaSelectedMeta">0 KB · Siap diunggah</span>
                                </div>
                                <button type="button" class="aka-file-clear" id="akaClearFile"
                                    title="Batalkan berkas yang baru dipilih">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <line x1="18" y1="6" x2="6" y2="18" />
                                        <line x1="6" y1="6" x2="18" y2="18" />
                                    </svg>
                                    Batal
                                </button>
                            </div>
                        </div>

                        @if ($isEdit && $akademik->path_file)
                            @php
                                $ext = strtoupper(
                                    $akademik->file_extension ?:
                                    pathinfo($akademik->path_file, PATHINFO_EXTENSION) ?:
                                    'FILE',
                                );
                            @endphp
                            <div class="aka-file-card">
                                <div class="aka-file-card__left">
                                    <span class="aka-file-badge is-active"
                                        data-ext="{{ $ext }}">{{ $ext }}</span>
                                    <div class="aka-file-info">
                                        <div class="aka-file-status">
                                            <span class="aka-status-dot"></span>
                                            Berkas terpasang saat ini
                                        </div>
                                        <strong
                                            title="{{ $akademik->nama_file_asli ?: basename($akademik->path_file) }}">
                                            {{ $akademik->nama_file_asli ?: basename($akademik->path_file) }}
                                        </strong>
                                        @if ($akademik->file_exists)
                                            <span>Ukuran: {{ $akademik->file_size }}</span>
                                        @else
                                            <span style="color: var(--err);">Berkas fisik tidak ditemukan di
                                                server</span>
                                        @endif
                                    </div>
                                </div>

                                @if ($akademik->file_exists)
                                    <a href="{{ route('landing.akademik.download', $akademik->tandha) }}"
                                        target="_blank" rel="noopener" class="aka-btn-download">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                            <polyline points="7 10 12 15 17 10" />
                                            <line x1="12" y1="15" x2="12" y2="3" />
                                        </svg>
                                        Unduh Berkas
                                    </a>
                                @endif
                            </div>
                        @endif

                        @error('file')
                            <span class="aka-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="aka-field full">
                        <span class="aka-label">Publikasi</span>
                        <label class="aka-switch" for="urip">
                            <input type="hidden" name="urip" value="0">
                            <input id="urip" class="aka-switch__in" type="checkbox" name="urip"
                                value="1" @checked(old('urip', $akademik->urip ?? true))>
                            <span class="aka-switch__track" aria-hidden="true"></span>
                            <span class="aka-switch__text">
                                <strong>Publikasikan dokumen ini di halaman Layanan Akademik</strong>
                                <small>Nonaktif = tersimpan sebagai arsip, tidak tampil di situs publik.</small>
                            </span>
                            <span class="aka-switch__state is-on">Tampil</span>
                            <span class="aka-switch__state is-off">Disembunyikan</span>
                        </label>
                    </div>
                </div>

                <div class="aka-form-foot">
                    <a href="{{ route('superadmin.akademik.index') }}" class="aka-btn-ghost">Batal</a>
                    <button type="submit" class="btn">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Dokumen' }}
                    </button>
                </div>
            </form>
        </div>

        {{-- Sidebar Kontekstual Form Akademik --}}
        <aside class="aka-form-side">
            <div class="card aka-side-box">
                <h3 class="aka-side-lbl">Pratinjau Kartu Publik</h3>
                <div class="aka-preview-card">
                    <span class="aka-preview-tag" id="prevKategori">{{ $currentKategori }}</span>
                    <b style="font-size: 14px; color: var(--ink);" id="prevJeneng">
                        {{ old('jeneng', $akademik->jeneng ?: 'Judul Dokumen Akademik') }}
                    </b>
                    <p style="margin: 0; font-size: 12.5px; color: var(--mut); line-height: 1.45;" id="prevKatrangan">
                        {{ old('katrangan', $akademik->katrangan ?: 'Keterangan singkat dokumen akan tampil di bagian ini.') }}
                    </p>
                    <div
                        style="font-size: 11.5px; color: var(--mut); padding-top: 6px; border-top: 1px dashed var(--line); word-break: break-all;">
                        URL: <code
                            id="prevSlug">/layanan/akademik/unduh/{{ old('tandha', $akademik->tandha ?: 'slug-dokumen') }}</code>
                    </div>
                </div>
            </div>

            <div class="card aka-side-box">
                <h3 class="aka-side-lbl">Panduan Layanan Akademik</h3>
                <ul class="aka-guide-list">
                    <li><b>Slug URL</b> dibuat otomatis dari nama dokumen dan dipakai sebagai tautan unduhan langsung
                        mahasiswa.</li>
                    <li>Kelompokkan dokumen berdasarkan <b>Kategori</b> agar mudah difilter di halaman publik.</li>
                    <li>Saat berkas baru diunggah pada mode edit, berkas lama di server otomatis dibersihkan.</li>
                    <li>Cache halaman publik otomatis diperbarui begitu dokumen disimpan.</li>
                </ul>
            </div>
        </aside>
    </div>

    @push('js')
        <script src="{{ asset('admin/landing/layanan/akademik/form.js') }}"
            nonce="{{ request()->attributes->get('csp_nonce') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
