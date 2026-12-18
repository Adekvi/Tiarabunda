@php
    $isEdit = $item->exists;
    $pageTitle = $isEdit ? 'Edit Fasilitas' : 'Tambah Fasilitas';

    /** @var array<string, array{label: string, short?: string, warna?: string, butuh_prodi: bool}> $kategoriMap */
    $kategoriMap =
        $kategoriOptions instanceof \Illuminate\Support\Collection
            ? $kategoriOptions->all()
            : (is_array($kategoriOptions)
                ? $kategoriOptions
                : []);

    $defaultKat = \App\Models\Layanan\Fasilitas::KATEGORI_KAMPUS;
    $selectedKat = mb_strtolower(trim((string) old('kategori', $item->kategori ?: $defaultKat)));
    if (!array_key_exists($selectedKat, $kategoriMap)) {
        $selectedKat = (string) (array_key_first($kategoriMap) ?? $defaultKat);
    }

    $showProdi = (bool) ($kategoriMap[$selectedKat]['butuh_prodi'] ?? false);
    $selectedProdiId = (string) old('prodi_id', $item->prodi_id ?? '');
    $isRemovingImage = $isEdit && $item->path_gambar && (bool) old('hapus_gambar');
    $isPublished = (bool) old('urip', $item->urip ?? true);
    $urutanVal = old('urutan', $item->urutan ?? 0);
    $hasProdiOptions = count($prodiOptions) > 0;
@endphp

<x-dashboard.layout.app :title="$pageTitle" :page-title="$pageTitle">
    <div class="g">
        <div class="card fsl-card-head">
            <div class="ch2 fsl-ch2-flush">
                <div class="fsl-min0">
                    <p class="fsl-breadcrumb">
                        <a href="{{ route('superadmin.fasilitas.index') }}">Fasilitas</a>
                        <span> / </span>{{ $isEdit ? 'Ubah' : 'Tambah' }}
                    </p>
                    <h2 class="fsl-page-title">{{ $pageTitle }}</h2>
                </div>
                <a href="{{ route('superadmin.fasilitas.index') }}" class="btn gh">← Kembali</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="al w" role="alert">
                <ul class="fsl-err-list">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="g g2 fsl-layout">
            <div class="card fsl-min0">
                <h2 class="fsl-section-title">Detail fasilitas</h2>
                <p class="fsl-form-desc">
                    Lengkapi nama, kategori, dan foto fasilitas. Gambar akan dioptimasi otomatis saat disimpan agar
                    halaman tetap cepat.
                </p>

                <form method="POST" enctype="multipart/form-data" id="fasilitasForm"
                    action="{{ $isEdit ? route('superadmin.fasilitas.update', $item) : route('superadmin.fasilitas.store') }}">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="f">
                        <label for="jeneng">Nama fasilitas <span class="f-req">*</span></label>
                        <input id="jeneng" name="jeneng" type="text" required maxlength="150"
                            value="{{ old('jeneng', $item->jeneng) }}"
                            placeholder="Contoh: Laboratorium Komputer · Aula Utama"
                            @error('jeneng') aria-invalid="true" @enderror>
                        @error('jeneng')
                            <small class="f-err">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="f">
                        <label for="kategori">Kategori fasilitas <span class="f-req">*</span></label>
                        <select id="kategori" name="kategori" required
                            @error('kategori') aria-invalid="true" @enderror>
                            @foreach ($kategoriMap as $slug => $meta)
                                <option value="{{ $slug }}"
                                    data-butuh-prodi="{{ $meta['butuh_prodi'] ? '1' : '0' }}"
                                    @selected($selectedKat === (string) $slug)>
                                    {{ $meta['label'] }}
                                </option>
                            @endforeach
                        </select>
                        <small class="f-hint">Menentukan tab kategori dan badge fasilitas di halaman landing.</small>
                        @error('kategori')
                            <small class="f-err">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="f" id="prodiFieldWrap" @if (!$showProdi) hidden @endif>
                        <label for="prodi_id">Program Studi <span class="f-req">*</span></label>
                        <select id="prodi_id" name="prodi_id"
                            @if ($showProdi) required @else disabled @endif
                            @error('prodi_id') aria-invalid="true" @enderror>
                            <option value="">— Pilih program studi —</option>
                            @foreach ($prodiOptions as $prodi)
                                <option value="{{ $prodi->id }}" @selected($selectedProdiId === (string) $prodi->id)>
                                    {{ $prodi->label }}
                                </option>
                            @endforeach
                        </select>
                        @if ($hasProdiOptions)
                            <small class="f-hint">Wajib dipilih agar sub-filter Program Studi di landing tetap
                                sinkron.</small>
                        @else
                            <small class="f-hint f-hint--warn">Belum ada Program Studi aktif. Aktifkan minimal satu
                                Program Studi terlebih dahulu.</small>
                        @endif
                        @error('prodi_id')
                            <small class="f-err">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="f">
                        <label for="katranganEditor">Deskripsi</label>

                        {{-- Fallback textarea (otomatis tampil bila JavaScript nonaktif) --}}
                        <textarea id="katrangan" name="katrangan" rows="6" class="rte-fallback" data-rte-fallback
                            placeholder="Ringkasan fasilitas untuk pengunjung situs…" @error('katrangan') aria-invalid="true" @enderror>{{ old('katrangan', $item->katrangan) }}</textarea>

                        {{-- Rich Text Editor --}}
                        <div class="rte-box" data-rte hidden>
                            <div class="rte-toolbar" role="toolbar" aria-label="Format deskripsi">
                                <select class="rte-select" data-rte-block title="Gaya Paragraf"
                                    aria-label="Gaya Paragraf">
                                    <option value="P">Paragraf</option>
                                    <option value="H2">Judul Besar (H2)</option>
                                    <option value="H3">Subjudul (H3)</option>
                                    <option value="BLOCKQUOTE">Kutipan</option>
                                </select>

                                <span class="rte-sep" aria-hidden="true"></span>

                                <button type="button" class="rte-btn" data-cmd="bold" title="Tebal (Ctrl+B)"
                                    aria-label="Tebal"><b>B</b></button>
                                <button type="button" class="rte-btn" data-cmd="italic" title="Miring (Ctrl+I)"
                                    aria-label="Miring"><i class="rte-italic">I</i></button>
                                <button type="button" class="rte-btn" data-cmd="underline" title="Garis bawah (Ctrl+U)"
                                    aria-label="Garis bawah"><u>U</u></button>
                                <button type="button" class="rte-btn" data-cmd="strikeThrough" title="Coret"
                                    aria-label="Coret"><s>S</s></button>

                                <span class="rte-sep" aria-hidden="true"></span>

                                <button type="button" class="rte-btn" data-cmd="justifyLeft" title="Rata kiri"
                                    aria-label="Rata kiri">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <path d="M4 6h16M4 12h10M4 18h14" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="justifyCenter" title="Rata tengah"
                                    aria-label="Rata tengah">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <path d="M4 6h16M7 12h10M5 18h14" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="justifyRight" title="Rata kanan"
                                    aria-label="Rata kanan">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <path d="M4 6h16M10 12h10M6 18h14" />
                                    </svg>
                                </button>

                                <span class="rte-sep" aria-hidden="true"></span>

                                <button type="button" class="rte-btn" data-cmd="insertUnorderedList"
                                    title="Daftar poin" aria-label="Daftar poin">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                        <path d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="insertOrderedList"
                                    title="Daftar nomor" aria-label="Daftar nomor">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M10 6h10M10 12h10M10 18h10M4 5l1-1v4M3.5 13h2l-2 3h2.2" />
                                    </svg>
                                </button>

                                <span class="rte-sep" aria-hidden="true"></span>

                                <button type="button" class="rte-btn" data-action="link" title="Sisipkan tautan"
                                    aria-label="Sisipkan tautan">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M10 14a4 4 0 005.7 0l3-3a4 4 0 00-5.7-5.7l-1 1M14 10a4 4 0 00-5.7 0l-3 3a4 4 0 005.7 5.7l1-1" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="unlink" title="Hapus tautan"
                                    aria-label="Hapus tautan">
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
                                        <path d="M9 14L4 9l5-5M4 9h10a6 6 0 010 12h-3" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-cmd="redo" title="Ulangi (Ctrl+Y)"
                                    aria-label="Ulangi">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M15 14l5-5-5-5M20 9H10a6 6 0 000 12h3" />
                                    </svg>
                                </button>
                                <button type="button" class="rte-btn" data-action="clear-format"
                                    title="Hapus semua gaya teks menjadi teks biasa">
                                    Reset Format
                                </button>
                                <button type="button" class="rte-btn rte-btn--danger" data-action="clear-all"
                                    title="Hapus seluruh isi deskripsi">
                                    Kosongkan
                                </button>
                            </div>

                            <div id="katranganEditor" class="rte-editor" data-rte-area contenteditable="true"
                                role="textbox" aria-multiline="true" aria-label="Deskripsi fasilitas"
                                data-placeholder="Tuliskan deskripsi lengkap fasilitas…"></div>

                            <div class="rte-footer" data-rte-footer>
                                <span data-rte-count>0 kata · 0 karakter</span>
                            </div>
                        </div>

                        <small class="f-err" data-rte-error role="alert" hidden></small>
                        @error('katrangan')
                            <small class="f-err">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="f">
                        <label for="path_gambar">Foto fasilitas</label>

                        <div class="dz" data-dz data-initial-src="{{ $item->gambar_url ?? '' }}">
                            <input id="path_gambar" type="file" name="path_gambar"
                                accept="image/png,image/jpeg,image/webp">

                            <div class="dz-thumb" data-dz-thumb>
                                <svg class="dz-ico" width="26" height="26" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M3 5h18v14H3zM3 16l5-5 4 4 3-3 6 6M9 9h.01" />
                                </svg>
                                <svg class="dz-ok" width="28" height="28" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true" hidden>
                                    <path d="M5 13l4 4L19 7" />
                                </svg>
                                <img alt="Pratinjau foto fasilitas" decoding="async" hidden>
                            </div>

                            <div class="dz-text">
                                <strong data-dz-title>Klik atau seret gambar ke sini</strong>
                                <small data-dz-meta>PNG, JPG, atau WEBP · maks. 2 MB · landscape 16:10
                                    disarankan</small>
                            </div>

                            <span class="dz-btn" data-dz-btn>Pilih gambar</span>
                            <button type="button" class="dz-clear" data-dz-clear
                                aria-label="Batalkan pilihan gambar" hidden>×</button>
                        </div>

                        @if ($isEdit && $item->path_gambar)
                            <label class="dz-remove-opt" for="hapus_gambar">
                                <input id="hapus_gambar" type="checkbox" name="hapus_gambar" value="1"
                                    data-dz-remove-check @checked($isRemovingImage)>
                                <span>Hapus foto saat ini (simpan tanpa foto)</span>
                            </label>
                        @endif

                        <small class="dz-error" data-dz-error role="alert" hidden></small>
                        @error('path_gambar')
                            <small class="f-err">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="f f-urutan">
                        <label for="urutan">Urutan tampil</label>
                        <input id="urutan" type="number" name="urutan" min="0" max="9999"
                            step="1" inputmode="numeric" value="{{ $urutanVal }}"
                            @error('urutan') aria-invalid="true" @enderror>
                        <small class="f-hint">Angka lebih kecil tampil lebih dulu.</small>
                        @error('urutan')
                            <small class="f-err">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="f">
                        <span class="f-label">Publikasi</span>
                        <label class="sw" for="urip">
                            <input type="hidden" name="urip" value="0">
                            <input id="urip" class="sw-in" type="checkbox" name="urip" value="1"
                                @checked($isPublished)>
                            <span class="sw-track" aria-hidden="true"></span>
                            <span class="sw-text">
                                <strong>Tampilkan di situs publik</strong>
                                <small>Nonaktif = tersimpan, tidak tampil di landing.</small>
                            </span>
                            <span class="sw-state sw-state-on">Tampil</span>
                            <span class="sw-state sw-state-off">Disembunyikan</span>
                        </label>
                    </div>

                    <div class="f-actions">
                        <button type="submit" class="btn" data-submit-btn>
                            {{ $isEdit ? 'Simpan perubahan' : 'Simpan' }}
                        </button>
                        <a href="{{ route('superadmin.fasilitas.index') }}" class="btn gh">Batal</a>
                    </div>
                </form>
            </div>

            <div class="g fsl-side-stack fsl-min0">
                <div class="card">
                    <div class="ch2 fsl-side-ch2">
                        <h3 class="fsl-side-heading">Status form</h3>
                        <span class="badge {{ $isEdit ? 'warn' : 'ok' }}">{{ $isEdit ? 'Edit' : 'Baru' }}</span>
                    </div>
                    <div class="side-rows">
                        <div class="side-row">
                            <span>Mode</span>
                            <strong>{{ $isEdit ? 'Edit fasilitas' : 'Buat fasilitas baru' }}</strong>
                        </div>
                        @if ($isEdit)
                            <div class="side-row">
                                <span>Publikasi</span>
                                <span class="badge {{ $item->urip ? 'ok' : 'err' }}">
                                    {{ $item->urip ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="side-row">
                                <span>Urutan tampil</span>
                                <strong>#{{ $item->urutan }}</strong>
                            </div>
                            <div class="side-row">
                                <span>Kategori</span>
                                <strong>{{ $item->kategori_label }}</strong>
                            </div>
                            @if ($item->prodi)
                                <div class="side-row">
                                    <span>Program Studi</span>
                                    <strong>{{ \App\Models\Layanan\Fasilitas::formatProdiLabel($item->prodi->jeneng, $item->prodi->undhak) }}</strong>
                                </div>
                            @endif
                            <div class="side-row">
                                <span>Dibuat</span>
                                <strong>{{ $item->created_at?->translatedFormat('d M Y') }}</strong>
                            </div>
                            <div class="side-row">
                                <span>Diperbarui</span>
                                <strong>{{ $item->updated_at?->diffForHumans() }}</strong>
                            </div>
                        @else
                            <div class="side-row">
                                <span>Publikasi default</span>
                                <span class="badge ok">Aktif</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="side-info">
                        <div class="side-info__icon">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="7" rx="1.5" />
                                <rect x="14" y="3" width="7" height="7" rx="1.5" />
                                <rect x="3" y="14" width="7" height="7" rx="1.5" />
                                <rect x="14" y="14" width="7" height="7" rx="1.5" />
                            </svg>
                        </div>
                        <div class="side-info__body">
                            <h3 class="fsl-side-subhead">Submenu Fasilitas</h3>
                            <p>Bagian dari master data konten yang dikelola superadmin dan tersinkron otomatis ke
                                landing page sesuai status dan kategori.</p>
                        </div>
                    </div>
                    <div class="side-path">
                        <span>Konten</span><i>/</i><span>Layanan</span><i>/</i><span class="cur">Fasilitas</span>
                    </div>

                    <div class="side-sync fsl-side-sync">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                        <p>
                            Setelah disimpan, data ini langsung tersinkron ke landing page bila berstatus
                            <strong>Aktif</strong>. Cache landing dibersihkan otomatis saat penyimpanan berhasil.
                        </p>
                    </div>
                </div>

                <div class="card">
                    <h3 class="fsl-tips-title">Panduan foto</h3>
                    <ul class="side-tips">
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.3" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                            <span>Satu fasilitas = satu foto utama yang mewakili.</span>
                        </li>
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.3" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                            <span>Orientasi <strong>landscape (16:10)</strong> lebih rapi di galeri.</span>
                        </li>
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.3" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                            <span>Maks. <strong>2 MB</strong>; sistem mengecilkan & membuat thumbnail
                                otomatis.</span>
                        </li>
                        <li>
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.3" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 6 9 17l-5-5" />
                            </svg>
                            <span>Hindari watermark tebal agar tetap profesional.</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/landing/layanan/fasilitas/form.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('admin/landing/layanan/fasilitas/form.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
