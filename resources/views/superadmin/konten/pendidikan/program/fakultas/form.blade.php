@php
    $isEdit = $item->exists;
    $pageTitle = $isEdit ? 'Edit Fakultas' : 'Tambah Fakultas';
    $fotoUrl = $item->foto_url;
@endphp

<x-dashboard.layout.app :title="$pageTitle" :page-title="$pageTitle">
    <div class="g">
        <div class="card" style="padding:14px 22px;">
            <div class="ch2" style="margin-bottom:0;">
                <div>
                    <p style="margin:0 0 2px;font-size:0.75rem;color:var(--mut);">
                        <a href="{{ route('superadmin.fakultas.index') }}"
                            style="color:var(--pri);font-weight:600;">Fakultas</a>
                        <span style="opacity:.5;"> / </span>{{ $isEdit ? 'Ubah' : 'Tambah' }}
                    </p>
                    <h2 style="margin:0;font-size:1.15rem;">{{ $pageTitle }}</h2>
                </div>
                <a href="{{ route('superadmin.fakultas.index') }}" class="btn gh">&larr; Kembali</a>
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

        <form method="POST" enctype="multipart/form-data" id="fakultasForm"
            action="{{ $isEdit ? route('superadmin.fakultas.update', $item) : route('superadmin.fakultas.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="fak-layout">
                {{-- KOLOM UTAMA --}}
                <div class="card" style="min-width:0;">
                    <h2 style="margin-bottom:6px;">Detail Fakultas</h2>
                    <p style="margin:0 0 20px;font-size:0.85rem;color:var(--mut);">
                        Lengkapi identitas, foto sampul, dan deskripsi fakultas untuk ditampilkan di halaman publik.
                    </p>

                    <div class="f">
                        <label for="jeneng">Nama Fakultas <span style="color:var(--err)">*</span></label>
                        <input id="jeneng" name="jeneng" type="text" required maxlength="150"
                            value="{{ old('jeneng', $item->jeneng) }}" placeholder="Contoh: Ilmu Kesehatan">
                    </div>

                    <div class="g g2" style="gap:16px;">
                        <div class="f">
                            <label for="kodhe">Kode Fakultas (Opsional)</label>
                            <input id="kodhe" name="kodhe" type="text" maxlength="20"
                                value="{{ old('kodhe', $item->kodhe) }}" placeholder="Contoh: FIKES">
                        </div>

                        <div class="f">
                            <label for="tandhaPreview">Slug URL (Otomatis)</label>
                            <input id="tandhaPreview" type="text" readonly tabindex="-1" class="fak-readonly-input"
                                value="{{ old('jeneng', $item->jeneng) ? \Illuminate\Support\Str::slug(old('jeneng', $item->jeneng)) : $item->tandha }}"
                                placeholder="Terisi otomatis">
                        </div>
                    </div>

                    {{-- RICH TEXT EDITOR DESKRIPSI SINGKAT --}}
                    <div class="f">
                        <label for="katranganEditor">Deskripsi Singkat Fakultas</label>
                        <div class="rte-box" id="katranganRte">
                            <div class="rte-toolbar" role="toolbar" aria-label="Format teks deskripsi">
                                {{-- Gaya Blok --}}
                                <select class="rte-select" id="rteBlockFormat" title="Gaya Paragraf"
                                    aria-label="Gaya Paragraf">
                                    <option value="P">Paragraf</option>
                                    <option value="H3">Subjudul Besar (H3)</option>
                                    <option value="H4">Subjudul Kecil (H4)</option>
                                    <option value="BLOCKQUOTE">Kutipan</option>
                                </select>

                                <span class="rte-sep" aria-hidden="true"></span>

                                {{-- Format Teks --}}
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

                                {{-- Perataan --}}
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

                                {{-- Daftar --}}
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

                                {{-- Tautan --}}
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

                                {{-- Undo / Redo & Bersihkan --}}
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
                                data-placeholder="Tulis gambaran umum, keunggulan, dan fokus keilmuan fakultas...">
                                {!! old('katrangan', $item->katrangan) !!}</div>

                            <div class="rte-footer">
                                <span id="rteWordCount">0 kata · 0 karakter</span>
                            </div>
                        </div>
                        <textarea id="katrangan" name="katrangan" class="is-hidden">{{ old('katrangan', $item->katrangan) }}</textarea>
                    </div>

                    <div class="f" style="max-width:240px;">
                        <label for="urutan">Urutan Tampil</label>
                        <input id="urutan" type="number" name="urutan" min="0" max="9999"
                            value="{{ old('urutan', $item->urutan ?? 0) }}">
                        <small style="color:var(--mut);">Angka lebih kecil tampil lebih dulu.</small>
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
                        style="display:flex;gap:10px;margin-top:24px;padding-top:20px;border-top:1px solid var(--line);flex-wrap:wrap;">
                        <button type="submit"
                            class="btn">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Fakultas' }}</button>
                        <a href="{{ route('superadmin.fakultas.index') }}" class="btn gh">Batal</a>
                    </div>
                </div>

                {{-- SIDEBAR KANAN: UPLOAD FOTO & PANDUAN --}}
                <aside class="fak-aside">
                    <div class="card">
                        <div class="fak-aside__head">
                            <h3>Foto Fakultas</h3>
                            <span class="fak-badge">Opsional</span>
                        </div>
                        <p class="fak-aside__sub">
                            Gunakan foto gedung, laboratorium, atau kegiatan akademik fakultas (rasio 16:10).
                        </p>

                        <div class="fak-dropzone" id="fakDropzone" tabindex="0" role="button"
                            aria-label="Pilih atau seret foto fakultas">
                            <img id="fakFotoPreview" src="{{ $fotoUrl ?? '' }}" alt="Pratinjau foto fakultas"
                                class="fak-dropzone__img {{ $fotoUrl ? '' : 'is-hidden' }}">

                            <div id="fakFotoPlaceholder"
                                class="fak-dropzone__placeholder {{ $fotoUrl ? 'is-hidden' : '' }}">
                                <svg width="28" height="28" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="3" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <polyline points="21 15 16 10 5 21" />
                                </svg>
                                <strong>Pilih atau seret foto</strong>
                                <small>JPG, PNG, WEBP · Auto WebP (Maks. 3 MB)</small>
                            </div>

                            <input id="fakFotoInput" type="file" name="foto"
                                accept="image/jpeg,image/png,image/webp" class="fak-dropzone__input">
                        </div>

                        <div class="fak-photo-meta" id="fakFotoMeta">
                            {{ $fotoUrl ? 'Klik area foto untuk mengganti gambar.' : 'Belum ada foto dipilih.' }}
                        </div>

                        <div class="fak-photo-actions">
                            <button type="button" id="fakResetNew" class="fak-link-btn is-hidden">
                                ↺ Batalkan foto yang baru dipilih
                            </button>

                            @if ($fotoUrl)
                                <label class="fak-remove-foto">
                                    <input type="checkbox" id="fakHapusFoto" name="hapus_foto" value="1">
                                    <span>Hapus foto saat ini</span>
                                </label>
                            @endif
                        </div>
                    </div>

                    <div class="card">
                        <h3 style="margin-bottom:10px;">Panduan</h3>
                        <ul style="margin:0;padding-left:18px;color:var(--mut);font-size:0.85rem;line-height:1.68;">
                            <li>Nama fakultas harus jelas dan mudah dikenali.</li>
                            <li>Slug URL dibuat otomatis oleh sistem dari nama fakultas.</li>
                            <li>Foto otomatis dikompresi ke format WebP oleh sistem.</li>
                        </ul>
                    </div>

                    <div class="card">
                        <h3 style="margin-bottom:10px;">Status Form</h3>
                        <div style="display:flex;justify-content:space-between;font-size:0.86rem;">
                            <span style="color:var(--mut);">Mode</span>
                            <strong>{{ $isEdit ? 'Edit Data' : 'Buat Baru' }}</strong>
                        </div>
                    </div>
                </aside>
            </div>
        </form>
    </div>

    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/landing/pendidikan/fakultas/form.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('admin/landing/pendidikan/fakultas/form.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
