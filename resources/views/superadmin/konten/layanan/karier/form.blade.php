@php
    $isEdit = $item->exists;
    $pageTitle = $isEdit ? 'Edit Pusat Karier' : 'Tambah Pusat Karier';
    $meta = $item->data_tambahan ?? [];
@endphp

<x-dashboard.layout.app :title="$pageTitle" :page-title="$pageTitle">
    <div class="krr-page">
        <div class="krr-layout">
            <div class="krr-main">
                <div class="krr-hero">
                    <div>
                        <div class="krr-hero__crumb">
                            <a href="{{ route('superadmin.karir.index') }}">Pusat Karir</a>
                            <span>/</span>
                            <span class="is-current">{{ $isEdit ? 'Ubah' : 'Tambah' }}</span>
                        </div>
                        <h1 class="krr-hero__title">{{ $pageTitle }}</h1>
                        <p class="krr-hero__desc">
                            {{ $isEdit
                                ? 'Perbarui informasi layanan yang tampil di landing page.'
                                : 'Tambahkan layanan karier, magang, atau lowongan baru.' }}
                        </p>
                    </div>
                    <a href="{{ route('superadmin.karir.index') }}" class="btn gh krr-hero__cta">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5" />
                            <path d="M12 19l-7-7 7-7" />
                        </svg>
                        Kembali
                    </a>
                </div>

                @if ($errors->any())
                    <div class="krr-alert krr-alert--error" role="alert">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="8" x2="12" y2="12" />
                            <line x1="12" y1="16" x2="12.01" y2="16" />
                        </svg>
                        <ul>
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card">
                    <div class="krr-form-head">
                        <h2>Detail konten</h2>
                        <p>Informasi untuk mahasiswa dan alumni terkait karier dan peluang kerja.</p>
                    </div>

                    <form method="POST" class="krr-form"
                        action="{{ $isEdit ? route('superadmin.karir.update', $item) : route('superadmin.karir.store') }}">
                        @csrf
                        @if ($isEdit)
                            @method('PUT')
                        @endif

                        <div class="f">
                            <label for="judhul">
                                Judul <span class="krr-req">*</span>
                            </label>
                            <input id="judhul" name="judhul" type="text" required maxlength="150"
                                value="{{ old('judhul', $item->judhul) }}"
                                placeholder="Contoh: Lowongan Mitra / Bimbingan Karier">
                            <small class="krr-help">Nama program, layanan, atau lowongan.</small>
                        </div>

                        {{-- Deskripsi --}}
                        <div class="f">
                            <label for="isiEditor">Deskripsi</label>
                            <div class="rte-box" id="isiRte">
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
                                    <button type="button" class="rte-btn" data-cmd="justifyCenter"
                                        title="Rata Tengah" aria-label="Rata Tengah">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                            <line x1="3" y1="6" x2="21" y2="6" />
                                            <line x1="6" y1="12" x2="18" y2="12" />
                                            <line x1="4" y1="18" x2="20" y2="18" />
                                        </svg>
                                    </button>
                                    <button type="button" class="rte-btn" data-cmd="justifyRight"
                                        title="Rata Kanan" aria-label="Rata Kanan">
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

                                    <button type="button" class="rte-btn" data-action="link"
                                        title="Sisipkan Tautan" aria-label="Sisipkan Tautan">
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
                                    data-placeholder="Detail program, persyaratan, jadwal…">{!! old('isi', $item->isi) !!}
                                </div>

                                <div class="rte-footer">
                                    <span id="rteWordCount">0 kata · 0 karakter</span>
                                </div>
                            </div>
                            <textarea id="isi" name="isi" class="is-hidden">{{ old('isi', $item->isi) }}</textarea>
                            @error('isi')
                                <small style="color:var(--err);">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="f">
                            <label for="url_portal">Tautan (job board / form)</label>
                            <input id="url_portal" name="url_portal" type="url" maxlength="255"
                                value="{{ old('url_portal', data_get($meta, 'url_portal')) }}"
                                placeholder="https://…">
                            <small class="krr-help">Opsional — portal lowongan atau formulir pendaftaran.</small>
                        </div>

                        <div class="krr-form-row">
                            <div class="f">
                                <label for="kontak">Kontak / telepon</label>
                                <input id="kontak" name="kontak" type="text" maxlength="100"
                                    value="{{ old('kontak', data_get($meta, 'kontak')) }}"
                                    placeholder="(021) 000-0000">
                            </div>
                            <div class="f">
                                <label for="email">Email</label>
                                <input id="email" name="email" type="email" maxlength="150"
                                    value="{{ old('email', data_get($meta, 'email')) }}"
                                    placeholder="karier@kampus.ac.id">
                            </div>
                        </div>

                        <div class="krr-form-row">
                            <div class="f">
                                <label for="lokasi">Lokasi / ruang</label>
                                <input id="lokasi" name="lokasi" type="text" maxlength="150"
                                    value="{{ old('lokasi', data_get($meta, 'lokasi')) }}"
                                    placeholder="Gedung B lantai 1">
                            </div>
                            <div class="f krr-form-narrow">
                                <label for="urutan">Urutan tampil</label>
                                <input id="urutan" type="number" name="urutan" min="0" max="9999"
                                    value="{{ old('urutan', $item->urutan ?? 0) }}">
                            </div>
                        </div>

                        <div class="f">
                            <span class="krr-flabel">Publikasi</span>
                            <label class="krr-switch" for="urip">
                                <input type="hidden" name="urip" value="0">
                                <input id="urip" class="krr-switch__input" type="checkbox" name="urip"
                                    value="1" @checked((bool) old('urip', $item->urip ?? true))>
                                <span class="krr-switch__track" aria-hidden="true"></span>
                                <span class="krr-switch__text">
                                    <strong>Tampilkan di situs publik</strong>
                                    <small>Nonaktif = tersimpan, tidak tampil di landing.</small>
                                </span>
                                <span class="krr-switch__state is-on">Tampil</span>
                                <span class="krr-switch__state is-off">Disembunyikan</span>
                            </label>
                        </div>

                        <div class="krr-form-actions">
                            <button type="submit" class="btn">
                                {{ $isEdit ? 'Simpan perubahan' : 'Simpan' }}
                            </button>
                            <a href="{{ route('superadmin.karir.index') }}" class="btn gh">Batal</a>
                        </div>
                    </form>
                </div>
            </div>

            <aside class="krr-aside">
                <div class="card krr-side-card">
                    <h3 class="krr-side-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        Pratinjau
                    </h3>
                    <div class="krr-preview">
                        <span class="krr-preview__title" id="krrPreviewTitle">
                            {{ old('judhul', $item->judhul) ?: 'Judul konten' }}
                        </span>
                        <span class="krr-preview__desc" id="krrPreviewDesc">
                            {{ \Illuminate\Support\Str::limit(strip_tags(old('isi', $item->isi) ?: 'Deskripsi akan tampil di sini.'), 90) }}
                        </span>
                        <div class="krr-preview__meta">
                            @php $isOn = (bool) old('urip', $item->urip ?? true); @endphp
                            <span class="krr-preview__badge {{ $isOn ? 'is-on' : 'is-off' }}" id="krrPreviewStatus">
                                <i></i>
                                {{ $isOn ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            <span class="krr-preview__order" id="krrPreviewOrder">
                                Urutan: {{ old('urutan', $item->urutan ?? 0) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="card krr-side-card">
                    <h3 class="krr-side-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 18h6" />
                            <path d="M10 22h4" />
                            <path d="M12 2a7 7 0 0 0-4 12.7c.6.5 1 1.3 1 2.3h6c0-1 .4-1.8 1-2.3A7 7 0 0 0 12 2z" />
                        </svg>
                        Panduan pengisian
                    </h3>
                    <ul class="krr-tips">
                        <li>Satu blok per program atau jenis layanan.</li>
                        <li>Isi tautan jika ada form/portal eksternal.</li>
                        <li>Kontak memudahkan alumni &amp; mahasiswa.</li>
                        <li>Atur <strong>urutan</strong> untuk mengatur prioritas tampil.</li>
                        <li>Nonaktifkan jika belum siap dipublikasikan.</li>
                    </ul>
                </div>

                <div class="card krr-side-card">
                    <h3 class="krr-side-title">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="M12 16v-4" />
                            <path d="M12 8h.01" />
                        </svg>
                        Status form
                    </h3>
                    <dl class="krr-kv">
                        <div>
                            <dt>Mode</dt>
                            <dd>
                                <span class="krr-badge {{ $isEdit ? 'is-info' : 'is-ok' }}">
                                    {{ $isEdit ? 'Edit' : 'Buat baru' }}
                                </span>
                            </dd>
                        </div>
                        @if ($isEdit)
                            <div>
                                <dt>Dibuat</dt>
                                <dd>{{ $item->created_at?->translatedFormat('d M Y · H:i') ?? '—' }}</dd>
                            </div>
                            <div>
                                <dt>Diperbarui</dt>
                                <dd>{{ $item->updated_at?->diffForHumans() ?? '—' }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </aside>
        </div>
    </div>

    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/landing/layanan/karir/form.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('admin/landing/layanan/karir/form.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
