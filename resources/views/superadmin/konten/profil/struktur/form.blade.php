@php
    $isEdit = $item->exists;
    $pageTitle = $isEdit ? 'Edit Unit Struktur' : 'Tambah Unit Struktur';
    $fotoUrl = $item->foto_url;
    $initialName = trim((string) ($item->jeneng ?: $item->judhul ?: 'UTB'));
    $initialLetters =
        collect(explode(' ', preg_replace('/[^a-zA-Z\s]/', '', $initialName)))
            ->filter()
            ->take(2)
            ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
            ->implode('') ?:
        'UTB';
@endphp

<x-dashboard.layout.app :title="$pageTitle" :page-title="$pageTitle">
    <div class="g str-form-page">
        {{-- Header Navigasi --}}
        <div class="card str-form-topbar">
            <div class="ch2" style="margin-bottom:0;">
                <div>
                    <p class="str-hero__crumb">
                        <a href="{{ route('superadmin.struktur.index') }}" style="color:var(--pri);font-weight:700;">
                            Struktur Organisasi
                        </a>
                        <span>/</span>
                        <span class="is-current">{{ $isEdit ? 'Ubah Unit' : 'Unit Baru' }}</span>
                    </p>
                    <h2 style="margin:0;font-size:1.18rem;">{{ $pageTitle }}</h2>
                </div>
                <a href="{{ route('superadmin.struktur.index') }}" class="btn gh">&larr; Kembali ke Daftar</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="al w" role="alert">
                <strong style="display:block;margin-bottom:6px;">Mohon periksa kembali isian berikut:</strong>
                <ul style="margin:0;padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data" id="strukturForm"
            action="{{ $isEdit ? route('superadmin.struktur.update', $item) : route('superadmin.struktur.store') }}">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div class="str-layout str-layout--form">
                {{-- KOLOM KIRI: FORM UTAMA --}}
                <div class="str-main">
                    {{-- Bagian 1: Posisi Hierarki --}}
                    <div class="card str-form-section">
                        <div class="str-section-head">
                            <span class="str-step-num">1</span>
                            <div>
                                <h3>Posisi dalam Bagan Organisasi</h3>
                                <p>Tentukan apakah jabatan ini berada di tingkat paling atas atau di bawah pimpinan
                                    tertentu.</p>
                            </div>
                        </div>

                        <div class="f" style="margin-bottom:10px;">
                            <label for="parent_id">Atasan / Induk Langsung</label>
                            <select id="parent_id" name="parent_id">
                                <option value="" data-level="root">
                                    ★ Pimpinan Puncak (Tingkat Paling Atas / Tanpa Atasan)
                                </option>
                                @foreach ($parentOptions ?? [] as $opt)
                                    @if (is_object($opt) || is_array($opt))
                                        @php
                                            $optId = data_get($opt, 'id');
                                            $optJudhul = data_get($opt, 'judhul');
                                            $optJeneng = data_get($opt, 'jeneng');
                                        @endphp
                                        <option value="{{ $optId }}" data-level="sub"
                                            data-parent-title="{{ $optJudhul }}" @selected((string) old('parent_id', $item->parent_id) === (string) $optId)>
                                            ↳ Bawahan dari:
                                            {{ $optJudhul }}{{ $optJeneng ? ' (' . $optJeneng . ')' : '' }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="str-hierarchy-hint" id="hierarchyHint" aria-live="polite">
                            <span class="str-hierarchy-hint__dot"></span>
                            <span id="hierarchyHintText">
                                Posisi terpilih: <strong>Pimpinan Puncak</strong> (tampil paling atas di bagan).
                            </span>
                        </div>
                    </div>

                    {{-- Bagian 2: Detail Jabatan & Pejabat --}}
                    <div class="card str-form-section">
                        <div class="str-section-head">
                            <span class="str-step-num">2</span>
                            <div>
                                <h3>Identitas Jabatan &amp; Pejabat</h3>
                                <p>Nama jabatan dan pejabat akan ditampilkan pada kartu struktur di halaman publik.</p>
                            </div>
                        </div>

                        <div class="f">
                            <label for="judhul">
                                Nama Jabatan / Unit <span style="color:var(--err);">*</span>
                            </label>
                            <input id="judhul" type="text" name="judhul" maxlength="255" required
                                value="{{ old('judhul', $item->judhul) }}"
                                placeholder="Contoh: Rektor / Wakil Rektor I / Dekan Fakultas Ilmu Kesehatan">
                            <small class="str-field-help">Gunakan nama jabatan resmi sesuai SK organisasi.</small>
                        </div>

                        <div class="f">
                            <label for="jeneng">Nama Lengkap Pejabat &amp; Gelar</label>
                            <input id="jeneng" type="text" name="jeneng" maxlength="255"
                                value="{{ old('jeneng', $item->jeneng) }}"
                                placeholder="Contoh: Dr. Bdn. Lusy Pratiwi, S.Tr.Keb., M.K.M.">
                            <small class="str-field-help">Kosongkan sementara jika jabatan sedang dalam proses
                                pengisian.</small>
                        </div>

                        <div class="g g2">
                            <div class="f" style="margin-bottom:0;">
                                <label for="urutan">Nomor Urut Tampil</label>
                                <input id="urutan" type="number" name="urutan" min="0" max="9999"
                                    value="{{ old('urutan', $item->urutan ?? 0) }}">
                                <small class="str-field-help">Urutan dari kiri ke kanan pada tingkat yang sama (1, 2,
                                    3...).</small>
                            </div>

                            <div class="f" style="margin-bottom:0;">
                                <label for="kunci_induk">Kode / Kunci Unik (Opsional)</label>
                                <input id="kunci_induk" type="text" name="kunci_induk" maxlength="100"
                                    value="{{ old('kunci_induk', $item->kunci_induk) }}"
                                    placeholder="Otomatis dari jabatan atau isi: rektor">
                                <small class="str-field-help">Dipakai sistem sebagai pengenal unik (contoh:
                                    <code>warek_1</code>).</small>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Simpan Utama --}}
                    <div class="card str-form-footer">
                        <div class="str-form-footer__note">
                            Pastikan jabatan dan posisi atasan sudah sesuai sebelum menyimpan.
                        </div>
                        <div class="str-form-footer__btns">
                            <a href="{{ route('superadmin.struktur.index') }}" class="btn gh">Batal</a>
                            <button type="submit" class="btn str-btn-submit">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.4" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                    <polyline points="17 21 17 13 7 13 7 21" />
                                    <polyline points="7 3 7 8 15 8" />
                                </svg>
                                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Unit Struktur' }}
                            </button>
                        </div>
                    </div>
                </div>

                {{-- SIDEBAR KANAN: PRATINJAU KARTU, UPLOAD FOTO & STATUS --}}
                <aside class="str-aside str-aside--form">
                    {{-- 1. Upload Foto Pejabat (Paling Mudah Dikenali) --}}
                    <div class="card str-upload-card">
                        <div class="str-aside-head">
                            <h3>Foto Pejabat</h3>
                            <span class="str-aside-badge">Opsional</span>
                        </div>
                        <p class="str-aside-sub">
                            Foto akan dipotong melingkar otomatis pada bagan publik.
                        </p>

                        <div class="str-photo-box" id="fotoDropzone" tabindex="0" role="button"
                            aria-label="Pilih atau seret foto pejabat">
                            <div class="str-photo-ring">
                                <img id="fotoPreview" src="{{ $fotoUrl ?? '' }}" alt="Pratinjau foto pejabat"
                                    class="str-photo-ring__img {{ $fotoUrl ? '' : 'is-hidden' }}">

                                <div id="fotoPlaceholder"
                                    class="str-photo-ring__fallback {{ $fotoUrl ? 'is-hidden' : '' }}">
                                    <span id="fotoInitialText">{{ $initialLetters }}</span>
                                </div>
                            </div>

                            <div class="str-photo-box__cta">
                                <span class="str-photo-btn" id="fotoActionLabel">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                        <polyline points="17 8 12 3 7 8" />
                                        <line x1="12" y1="3" x2="12" y2="15" />
                                    </svg>
                                    {{ $fotoUrl ? 'Ganti Foto' : 'Pilih Foto Pejabat' }}
                                </span>
                                <small id="fotoFileName" class="str-photo-meta">
                                    Seret file ke sini atau klik · JPG, PNG, WEBP (Maks. 3 MB)
                                </small>
                            </div>

                            <input id="fotoInput" type="file" name="foto"
                                accept="image/jpeg,image/png,image/webp" class="str-dropzone__input">
                        </div>

                        <div class="str-photo-controls">
                            <button type="button" id="fotoResetNew" class="str-link-btn is-hidden">
                                ↺ Batalkan foto yang baru dipilih
                            </button>

                            @if ($fotoUrl)
                                <label class="str-remove-foto" id="hapusFotoWrap">
                                    <input type="checkbox" id="hapusFotoCheck" name="hapus_foto" value="1">
                                    <span>Hapus foto tersimpan saat ini</span>
                                </label>
                            @endif
                        </div>
                    </div>

                    {{-- 2. Pratinjau Tampilan di Bagan Publik --}}
                    <div class="card str-live-card">
                        <div class="str-aside-head">
                            <h3>Pratinjau Kartu Bagan</h3>
                            <span class="str-live-dot" title="Diperbarui otomatis saat Anda mengetik">Live</span>
                        </div>

                        <div class="str-preview-tile" id="previewTile">
                            <span class="str-preview-tile__level" id="previewLevelBadge">Pimpinan Puncak</span>
                            <strong class="str-preview-tile__role" id="previewJudhul">
                                {{ $item->judhul ?: 'Nama Jabatan / Unit' }}
                            </strong>
                            <span class="str-preview-tile__person" id="previewJeneng">
                                {{ $item->jeneng ?: 'Nama Pejabat & Gelar' }}
                            </span>
                        </div>
                    </div>

                    {{-- 3. Status Publikasi --}}
                    <div class="card">
                        <div class="str-aside-head" style="margin-bottom:10px;">
                            <h3>Status Publikasi</h3>
                        </div>
                        <label class="str-switch-card" for="urip">
                            <input type="hidden" name="urip" value="0">
                            <input id="urip" type="checkbox" name="urip" value="1"
                                @checked(old('urip', $item->urip ?? true))>
                            <div>
                                <strong id="statusSwitchTitle">Tampilkan di Bagan</strong>
                                <small id="statusSwitchDesc">Aktif dan terlihat oleh pengunjung situs.</small>
                            </div>
                            <span class="str-switch-pill"></span>
                        </label>
                    </div>
                </aside>
            </div>
        </form>
    </div>

    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/landing/profil/struktur/str.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('admin/landing/profil/struktur/str.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
