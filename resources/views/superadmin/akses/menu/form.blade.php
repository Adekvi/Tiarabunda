@php
    $isEdit = isset($item) && $item->exists;
    $pageHeading = $isEdit ? 'Edit Menu Utama' : 'Tambah Menu Utama';
    $formAction = $isEdit ? route('superadmin.menu.update', $item) : route('superadmin.menu.store');

    $selectedRoles = old(
        'roles',
        $isEdit && $item->relationLoaded('roleAccesses') ? $item->roleAccesses->pluck('role')->all() : [],
    );

    $roleLabels = [
        'admin' => 'Admin Konten',
        'operator' => 'Operator',
    ];

    $iconOptions = [
        'home' => 'Rumah (Dashboard)',
        'layout' => 'Layout & Halaman',
        'bldg' => 'Gedung / Profil',
        'book' => 'Buku / Pendidikan',
        'box' => 'Kotak / Layanan',
        'info' => 'Informasi',
        'chart' => 'Grafik / Analitik',
        'users' => 'Pengguna / Role',
        'cal' => 'Kalender',
        'dot' => 'Titik Standar',
    ];
@endphp

<x-dashboard.layout.app :title="$pageHeading" :page-title="$pageHeading">
    <div class="mnf-wrap">
        {{-- HEADER RINGKAS --}}
        <div class="card mnf-header">
            <div>
                <span class="mn-eyebrow">NAVIGASI &amp; HAK AKSES</span>
                <h2>{{ $pageHeading }}</h2>
                <p>Konfigurasi identitas menu utama, target visibilitas (Landing / Admin), serta pembatasan role akses.
                </p>
            </div>
            <a href="{{ route('superadmin.menu.index') }}" class="btn gh sm">
                &larr; Kembali ke Daftar Menu
            </a>
        </div>

        @if ($errors->any())
            <div class="card mnf-alert">
                <strong>Periksa kembali isian formulir:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ $formAction }}" class="mnf-grid">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            {{-- KOLOM KIRI: IDENTITAS & RUTE --}}
            <div class="mnf-col">
                <section class="card mnf-card">
                    <div class="mnf-card__head">
                        <span class="mn-eyebrow">IDENTITAS UTAMA</span>
                        <h3>Informasi Dasar Menu</h3>
                    </div>

                    <div class="mnf-fields">
                        <div class="mnf-row-2">
                            <label class="mnf-field">
                                <span>Judul Menu <b>*</b></span>
                                <input type="text" name="judhul" id="mnfJudhul"
                                    value="{{ old('judhul', $item->judhul) }}"
                                    placeholder="Contoh: Pendidikan atau Konten Landing" required autofocus>
                            </label>

                            <label class="mnf-field">
                                <span class="mnf-label-row">
                                    <span>Tandha / Slug <b>*</b></span>
                                    <span class="mnf-badge-auto">Otomatis</span>
                                </span>
                                <input type="text" name="tandha" id="mnfTandha" class="mnf-readonly"
                                    value="{{ old('tandha', $item->tandha) }}" placeholder="terisi-otomatis" readonly
                                    required>
                            </label>
                        </div>

                        <div class="mnf-row-2">
                            <label class="mnf-field">
                                <span>Urutan Tampil</span>
                                <input type="number" name="urutan" min="0" step="1"
                                    value="{{ old('urutan', $item->urutan ?? 0) }}">
                            </label>

                            <label class="mnf-field">
                                <span>Ikon Sidebar Admin</span>
                                <select name="ikon">
                                    <option value="">— Tanpa Ikon —</option>
                                    @foreach ($iconOptions as $key => $label)
                                        <option value="{{ $key }}" @selected(old('ikon', $item->ikon) === $key)>
                                            {{ $label }} ({{ $key }})
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                        </div>

                        <label class="mnf-field">
                            <span>Rute Laravel atau URL Tujuan (Opsional)</span>
                            <input type="text" name="rute" value="{{ old('rute', $item->rute) }}"
                                placeholder="Kosongkan jika menu ini induk dropdown submenu">
                            <small>Isi nama route terdaftar (misal <code>superadmin.dashboard</code>) jika menu ini
                                langsung membuka halaman tanpa submenu.</small>
                        </label>

                        <label class="mnf-toggle-row is-sm">
                            <div class="mnf-toggle-copy">
                                <strong>Jadikan Pemisah Kategori Sidebar</strong>
                                <small>Mengubah menu ini menjadi label pemisah grup pada sidebar Admin (otomatis
                                    menambah awalan <code>sep-</code>).</small>
                            </div>
                            <span class="mnf-switch">
                                <input type="hidden" name="is_pemisah" value="0">
                                <input type="checkbox" name="is_pemisah" value="1" id="mnfIsPemisah"
                                    @checked((bool) old('is_pemisah', $item->is_pemisah ?? false))>
                                <span class="mnf-switch__track" aria-hidden="true"></span>
                            </span>
                        </label>
                    </div>
                </section>
            </div>

            {{-- KOLOM KANAN: VISIBILITAS & HAK AKSES ROLE --}}
            <div class="mnf-col">
                <section class="card mnf-card">
                    <div class="mnf-card__head">
                        <span class="mn-eyebrow">VISIBILITAS</span>
                        <h3>Target Penayangan</h3>
                    </div>

                    <div class="mnf-switches-col">
                        <label class="mnf-toggle-row">
                            <div class="mnf-toggle-copy">
                                <strong>Status Aktif (Urip)</strong>
                                <small>Sakelar induk. Jika dimatikan, menu disembunyikan di semua tempat.</small>
                            </div>
                            <span class="mnf-switch">
                                <input type="hidden" name="urip" value="0">
                                <input type="checkbox" name="urip" value="1" @checked((bool) old('urip', $item->urip ?? true))>
                                <span class="mnf-switch__track" aria-hidden="true"></span>
                            </span>
                        </label>

                        <label class="mnf-toggle-row is-pri">
                            <div class="mnf-toggle-copy">
                                <strong>Tampilkan di Landing Page</strong>
                                <small>Muncul pada navbar portal publik untuk pengunjung umum.</small>
                            </div>
                            <span class="mnf-switch">
                                <input type="hidden" name="tampil_ngarep" value="0">
                                <input type="checkbox" name="tampil_ngarep" value="1" id="mnfTampilNgarep"
                                    @checked((bool) old('tampil_ngarep', $item->tampil_ngarep ?? true))>
                                <span class="mnf-switch__track" aria-hidden="true"></span>
                            </span>
                        </label>

                        <label class="mnf-toggle-row is-ok">
                            <div class="mnf-toggle-copy">
                                <strong>Tampilkan di Panel Admin</strong>
                                <small>Muncul pada navigasi sidebar dashboard administrator.</small>
                            </div>
                            <span class="mnf-switch">
                                <input type="hidden" name="tampil_admin" value="0">
                                <input type="checkbox" name="tampil_admin" value="1" @checked((bool) old('tampil_admin', $item->tampil_admin ?? false))>
                                <span class="mnf-switch__track" aria-hidden="true"></span>
                            </span>
                        </label>
                    </div>
                </section>

                <section class="card mnf-card">
                    <div class="mnf-card__head">
                        <span class="mn-eyebrow">OTORISASI ROLE</span>
                        <h3>Hak Akses Sidebar Admin</h3>
                    </div>

                    <p class="mnf-hint">
                        <strong>Super Admin</strong> selalu memiliki akses penuh. Biarkan nonaktif jika menu dapat
                        diakses oleh seluruh role admin.
                    </p>

                    <div class="mnf-switches-col">
                        @foreach ($assignableRoles ?? array_keys($roleLabels) as $roleKey)
                            <label class="mnf-toggle-row is-sm">
                                <div class="mnf-toggle-copy">
                                    <strong>{{ $roleLabels[$roleKey] ?? ucfirst($roleKey) }}</strong>
                                </div>
                                <span class="mnf-switch">
                                    <input type="checkbox" name="roles[]" value="{{ $roleKey }}"
                                        @checked(in_array($roleKey, $selectedRoles, true))>
                                    <span class="mnf-switch__track" aria-hidden="true"></span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </section>

                <div class="mnf-actions">
                    <a href="{{ route('superadmin.menu.index') }}" class="btn gh">Batal</a>
                    <button type="submit" class="btn">
                        {{ $isEdit ? 'Simpan Perubahan' : 'Buat Menu Utama' }}
                    </button>
                </div>
            </div>
        </form>

        @push('css')
            <link rel="stylesheet" href="{{ asset('admin/css/menu/form.css') }}">
        @endpush

        @push('js')
            <script src="{{ asset('admin/js/menu/form.js') }}" defer></script>
        @endpush
    </div>
</x-dashboard.layout.app>
