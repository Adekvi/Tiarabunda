@php
    $isEdit = $kerjasama->exists;
    $pageTitle = $isEdit ? 'Edit Data Kerjasama' : 'Tambah Data Kerjasama';
    $formAction = $isEdit ? route('superadmin.kerjasama.update', $kerjasama) : route('superadmin.kerjasama.store');
    $selectedJenis = old('jenis', $kerjasama->jenis ?: 'mitra');

    $currentKategori = old('kategori', $kerjasama->kategori ?: 'Industri & Perusahaan');
    $kategoriOptions = collect($categories ?? ['Industri & Perusahaan'])
        ->push($currentKategori)
        ->filter()
        ->unique()
        ->values();
@endphp

<x-dashboard.layout.app :title="$pageTitle" :pageTitle="$pageTitle">

    <div class="kjs-form-shell">
        <div class="card kjs-form-card">
            <div style="margin-bottom: 18px; padding-bottom: 14px; border-bottom: 1px solid var(--line);">
                <h2 style="margin: 0; font-size: 1.1rem; font-weight: 800;">{{ $pageTitle }}</h2>
                <p style="margin: 4px 0 0; font-size: 13px; color: var(--mut);">
                    Kelola profil mitra instansi/perusahaan maupun skema penawaran kerjasama Universitas Tiara Bunda.
                </p>
            </div>

            <form method="POST" action="{{ $formAction }}" enctype="multipart/form-data" id="kjsForm">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="kjs-grid">
                    {{-- Pilihan Jenis Kerjasama --}}
                    <div class="kjs-field full">
                        <label>Jenis Entri Kerjasama <span style="color: var(--err);">*</span></label>
                        <div class="kjs-jenis-switch">
                            <label class="kjs-jenis-opt">
                                <input type="radio" name="jenis" value="mitra" @checked($selectedJenis === 'mitra')>
                                <span>
                                    <b style="display: block; font-size: 13px;">Mitra Instansi / Perusahaan</b>
                                    <small style="color: var(--mut); font-weight: 400;">
                                        Instansi, rumah sakit, atau perusahaan yang telah menjalin MoU/MoA dengan
                                        kampus.
                                    </small>
                                </span>
                            </label>
                            <label class="kjs-jenis-opt">
                                <input type="radio" name="jenis" value="penawaran" @checked($selectedJenis === 'penawaran')>
                                <span>
                                    <b style="display: block; font-size: 13px;">Penawaran Kerjasama</b>
                                    <small style="color: var(--mut); font-weight: 400;">
                                        Program/skema kolaborasi yang ditawarkan kampus kepada calon mitra baru.
                                    </small>
                                </span>
                            </label>
                        </div>
                        @error('jenis')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="kjs-field">
                        <label for="jeneng" id="lblJeneng">
                            {{ $selectedJenis === 'penawaran' ? 'Judul Program / Penawaran Kerjasama' : 'Nama Instansi / Perusahaan Mitra' }}
                            <span style="color: var(--err);">*</span>
                        </label>
                        <input type="text" id="jeneng" name="jeneng"
                            value="{{ old('jeneng', $kerjasama->jeneng) }}"
                            placeholder="Contoh: RSUD Kota Depok / Program Magang Industri" required>
                        @error('jeneng')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="kjs-field">
                        <label for="tandha">Slug URL (Otomatis)</label>
                        <input type="text" id="tandha" name="tandha" class="kjs-readonly"
                            value="{{ old('tandha', $kerjasama->tandha) }}" placeholder="Otomatis dari nama / judul"
                            readonly tabindex="-1">
                        <span class="kjs-help">Slug unik otomatis</span>
                        @error('tandha')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="kjs-field">
                        <label for="kategori">Sektor / Kategori <span style="color: var(--err);">*</span></label>
                        <select id="kategori" name="kategori" required>
                            @foreach ($kategoriOptions as $cat)
                                <option value="{{ $cat }}" @selected($currentKategori === $cat)>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="kjs-field">
                        <label for="urutan">Urutan Tampil</label>
                        <input type="number" id="urutan" name="urutan" min="0" max="99999"
                            value="{{ old('urutan', $kerjasama->urutan ?? 0) }}">
                        @error('urutan')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="kjs-field">
                        <label for="nomor_dokumen">Nomor MoU / MoA / Kode Penawaran</label>
                        <input type="text" id="nomor_dokumen" name="nomor_dokumen"
                            value="{{ old('nomor_dokumen', $kerjasama->nomor_dokumen) }}"
                            placeholder="Contoh: 014/MOU-UTB/XI/2026">
                        @error('nomor_dokumen')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="kjs-field">
                        <label for="periode">Masa Berlaku / Periode</label>
                        <input type="text" id="periode" name="periode"
                            value="{{ old('periode', $kerjasama->periode) }}"
                            placeholder="Contoh: 2026 - 2029 atau Terbuka">
                        @error('periode')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="kjs-field full">
                        <label for="katrangan">Ruang Lingkup / Deskripsi Kerjasama</label>
                        <textarea id="katrangan" name="katrangan" rows="3"
                            placeholder="Jelaskan bentuk kerjasama (magang mahasiswa, praktik klinik, penelitian, rekrutmen, atau manfaat bagi mitra)...">{{ old('katrangan', $kerjasama->katrangan) }}</textarea>
                        @error('katrangan')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="kjs-field">
                        <label for="tautan">Tautan Website Mitra / Formulir Pengajuan</label>
                        <input type="url" id="tautan" name="tautan"
                            value="{{ old('tautan', $kerjasama->tautan) }}" placeholder="https://...">
                        @error('tautan')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="kjs-field">
                        <label for="kontak_pic">Kontak Narahubung (PIC Kerjasama)</label>
                        <input type="text" id="kontak_pic" name="kontak_pic"
                            value="{{ old('kontak_pic', $kerjasama->kontak_pic) }}"
                            placeholder="Contoh: Humas & Kerjasama (0811-1701-4000)">
                        @error('kontak_pic')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Upload Logo / Ilustrasi --}}
                    <div class="kjs-field full">
                        <label for="logo">Logo Instansi / Gambar Sampul <span
                                style="font-weight: 400; color: var(--mut);">(Opsional)</span></label>
                        <div class="kjs-dropzone" id="kjsLogoDropzone"
                            data-initial-src="{{ $isEdit && $kerjasama->logo_url ? $kerjasama->logo_url : '' }}">
                            <input type="file" id="logo" name="logo" class="kjs-dropzone__input"
                                accept=".jpg,.jpeg,.png,.webp,.svg">

                            <div class="kjs-logo-preview" id="kjsLogoThumb">
                                <svg class="kjs-logo-preview__ico" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="3" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <polyline points="21 15 16 10 5 21" />
                                </svg>
                                <img id="kjsLogoImg" alt="Pratinjau logo instansi"
                                    src="{{ $isEdit && $kerjasama->logo_url ? $kerjasama->logo_url : '' }}"
                                    class="{{ $isEdit && $kerjasama->logo_url ? '' : 'is-hidden' }}">
                            </div>

                            <div class="kjs-dropzone__text">
                                <strong id="kjsLogoTitle">
                                    {{ $isEdit && $kerjasama->logo_url ? 'Logo instansi terpasang' : 'Klik atau seret logo instansi ke sini' }}
                                </strong>
                                <span id="kjsLogoMeta">
                                    {{ $isEdit && $kerjasama->logo_url ? 'Pilih gambar baru untuk mengganti logo · JPG, PNG, WEBP, SVG (Maks. 2 MB)' : 'Format JPG, PNG, WEBP, atau SVG · Maksimal 2 MB' }}
                                </span>
                            </div>

                            <span class="kjs-dropzone__cta" id="kjsLogoBtn">
                                {{ $isEdit && $kerjasama->logo_url ? 'Ganti Logo' : 'Pilih Logo' }}
                            </span>

                            <button type="button" class="kjs-file-clear is-hidden" id="kjsLogoClear"
                                title="Batalkan logo yang baru dipilih">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                    <line x1="18" y1="6" x2="6" y2="18" />
                                    <line x1="6" y1="6" x2="18" y2="18" />
                                </svg>
                                Batal
                            </button>
                        </div>
                        @error('logo')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Upload Berkas Proposal / MoU --}}
                    <div class="kjs-field full">
                        <label for="file">Berkas Proposal Penawaran / Ringkasan MoU <span
                                style="font-weight: 400; color: var(--mut);">(Opsional)</span></label>
                        <div class="kjs-dropzone" id="kjsFileDropzone">
                            <input type="file" id="file" name="file" class="kjs-dropzone__input"
                                accept=".pdf,.doc,.docx,.ppt,.pptx,.zip">

                            <div class="kjs-dropzone__body" id="kjsFileIdle">
                                <div class="kjs-dropzone__icon" aria-hidden="true">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                                        <polyline points="14 2 14 8 20 8" />
                                        <line x1="12" y1="18" x2="12" y2="12" />
                                        <polyline points="9 15 12 12 15 15" />
                                    </svg>
                                </div>
                                <div class="kjs-dropzone__text">
                                    <strong>Klik untuk memilih berkas proposal / MoU atau seret ke sini</strong>
                                    <span>Mendukung PDF, DOC/DOCX, PPT/PPTX, ZIP · Maksimal 10 MB</span>
                                </div>
                                <span class="kjs-dropzone__cta">Pilih Berkas</span>
                            </div>

                            <div class="kjs-dropzone__selected is-hidden" id="kjsFileSelected">
                                <div class="kjs-file-badge" id="kjsSelectedExt">FILE</div>
                                <div class="kjs-file-info">
                                    <strong id="kjsSelectedName">proposal.pdf</strong>
                                    <span id="kjsSelectedMeta">0 KB · Siap diunggah</span>
                                </div>
                                <button type="button" class="kjs-file-clear" id="kjsFileClear"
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

                        @if ($isEdit && $kerjasama->path_file)
                            @php
                                $ext = strtoupper(
                                    $kerjasama->file_extension ?:
                                    pathinfo($kerjasama->path_file, PATHINFO_EXTENSION) ?:
                                    'FILE',
                                );
                            @endphp
                            <div class="kjs-file-card">
                                <div class="kjs-file-card__left">
                                    <span class="kjs-file-badge"
                                        data-ext="{{ $ext }}">{{ $ext }}</span>
                                    <div class="kjs-file-info">
                                        <div class="kjs-file-status">
                                            <span class="kjs-status-dot"></span>
                                            Berkas terpasang saat ini
                                        </div>
                                        <strong
                                            title="{{ $kerjasama->nama_file_asli ?: basename($kerjasama->path_file) }}">
                                            {{ $kerjasama->nama_file_asli ?: basename($kerjasama->path_file) }}
                                        </strong>
                                        @if ($kerjasama->file_exists)
                                            <span>Ukuran: {{ $kerjasama->file_size }}</span>
                                        @else
                                            <span style="color: var(--err);">Berkas fisik tidak ditemukan di
                                                server</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        @error('file')
                            <span class="kjs-err">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Toggle Publikasi --}}
                    <div class="kjs-field full">
                        <span class="kjs-label">Publikasi</span>
                        <label class="kjs-switch" for="urip">
                            <input type="hidden" name="urip" value="0">
                            <input id="urip" class="kjs-switch__in" type="checkbox" name="urip"
                                value="1" @checked(old('urip', $kerjasama->urip ?? true))>
                            <span class="kjs-switch__track" aria-hidden="true"></span>
                            <span class="kjs-switch__text">
                                <strong>Publikasikan di halaman Layanan Kerjasama</strong>
                                <small>Nonaktif = tersimpan sebagai draf/arsip, tidak tampil di situs publik.</small>
                            </span>
                            <span class="kjs-switch__state is-on">Tampil</span>
                            <span class="kjs-switch__state is-off">Disembunyikan</span>
                        </label>
                    </div>
                </div>

                <div class="kjs-form-foot">
                    <a href="{{ route('superadmin.kerjasama.index') }}" class="kjs-btn-ghost">Batal</a>
                    <button type="submit" class="btn">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Data Kerjasama' }}
                    </button>
                </div>
            </form>
        </div>

        {{-- Sidebar Preview & Panduan Kerjasama --}}
        <aside class="kjs-side">
            <div class="card kjs-side-card">
                <h3 class="kjs-side-title">Pratinjau Kartu Publik</h3>
                <div class="kjs-preview-card">
                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                        <span class="kjs-badge {{ $selectedJenis === 'penawaran' ? 'penawaran' : 'mitra' }}"
                            id="prevJenis">
                            {{ $selectedJenis === 'penawaran' ? 'Penawaran Kerjasama' : 'Mitra Instansi' }}
                        </span>
                        <span class="kjs-badge" id="prevKategori">
                            {{ $currentKategori }}
                        </span>
                    </div>
                    <b style="font-size: 14px; color: var(--ink);" id="prevJeneng">
                        {{ old('jeneng', $kerjasama->jeneng ?: 'Nama Mitra / Judul Penawaran') }}
                    </b>
                    <p style="margin: 0; font-size: 12.5px; color: var(--mut); line-height: 1.45;" id="prevKatrangan">
                        {{ old('katrangan', $kerjasama->katrangan ?: 'Deskripsi ruang lingkup kerjasama akan tampil di sini.') }}
                    </p>
                </div>
            </div>

            <div class="card kjs-side-card">
                <h3 class="kjs-side-title">Panduan Pengisian Kerjasama</h3>
                <ul class="kjs-guide">
                    <li>Gunakan tipe <b>Mitra Instansi / Perusahaan</b> untuk menampilkan daftar rekanan industri, rumah
                        sakit, atau pemerintah yang sudah berjalan.</li>
                    <li>Gunakan tipe <b>Penawaran Kerjasama</b> untuk mempublikasikan paket kolaborasi beserta dokumen
                        proposal yang dapat diunduh calon mitra.</li>
                    <li>Isi kolom <b>Tautan</b> dengan link formulir pengajuan kerjasama (Google Form/portal) agar calon
                        mitra bisa langsung mendaftar.</li>
                </ul>
            </div>
        </aside>
    </div>

    @push('js')
        <script src="{{ asset('admin/landing/layanan/kerjasama/form.js') }}"
            nonce="{{ request()->attributes->get('csp_nonce') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
