@php
    $isEdit = isset($item) && $item->exists;
    $parentMenu = $menu ?? $item->menu;
    $pageHeading = $isEdit ? 'Edit Submenu' : 'Tambah Submenu';
    $formAction = $isEdit
        ? route('superadmin.menu.submenu.update', [$parentMenu, $item])
        : route('superadmin.menu.submenu.store', $parentMenu);

    $selectedRoles = old(
        'roles',
        $isEdit && $item->relationLoaded('roleAccesses') ? $item->roleAccesses->pluck('role')->all() : [],
    );

    $roleLabels = [
        'admin' => 'Admin Konten',
        'operator' => 'Operator',
    ];

    $iconOptions = [
        'dot' => 'Titik Standar',
        'home' => 'Rumah (Dashboard)',
        'layout' => 'Layout & Halaman',
        'bldg' => 'Gedung / Profil',
        'book' => 'Buku / Pendidikan',
        'box' => 'Kotak / Layanan',
        'info' => 'Informasi',
        'chart' => 'Grafik / Analitik',
        'users' => 'Pengguna / Role',
        'cal' => 'Kalender',
    ];

    $blocksValue = old('blok_isi');
    if ($blocksValue === null) {
        $blocksValue = !empty($item->blok_isi)
            ? json_encode($item->blok_isi, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            : "[\n    {\n        \"type\": \"text\",\n        \"isi\": [\"Isi konten halaman di sini.\"]\n    }\n]";
    } elseif (is_array($blocksValue)) {
        $blocksValue = json_encode($blocksValue, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
@endphp

<x-dashboard.layout.app :title="$pageHeading" :page-title="$pageHeading">
    <div class="mnf-wrap">
        {{-- HEADER RINGKAS --}}
        <div class="card mnf-header">
            <div>
                <span class="mn-eyebrow">MENU INDUK: {{ strtoupper($parentMenu->judhul ?? 'MENU') }}</span>
                <h2>{{ $pageHeading }}</h2>
                <p>Submenu di bawah <strong>{{ $parentMenu->judhul }}</strong>
                    (<code>/{{ $parentMenu->tandha }}/...</code>).</p>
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

            {{-- KOLOM KIRI: DATA SUBMENU & BLOK KONTEN --}}
            <div class="mnf-col">
                <section class="card mnf-card">
                    <div class="mnf-card__head">
                        <span class="mn-eyebrow">IDENTITAS SUBMENU</span>
                        <h3>Informasi Dasar Submenu</h3>
                    </div>

                    <div class="mnf-fields">
                        <div class="mnf-row-2">
                            <label class="mnf-field">
                                <span>Judul Submenu <b>*</b></span>
                                <input type="text" name="judhul" id="mnfJudhul"
                                    value="{{ old('judhul', $item->judhul) }}" placeholder="Contoh: Visi & Misi"
                                    required autofocus>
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

                        <label class="mnf-field">
                            <span>Sub-Judul Halaman Landing (Opsional)</span>
                            <input type="text" name="sub_judhul" value="{{ old('sub_judhul', $item->sub_judhul) }}"
                                placeholder="Deskripsi singkat yang tampil di header halaman publik">
                        </label>

                        <div class="mnf-row-3">
                            <label class="mnf-field">
                                <span>Urutan Tampil</span>
                                <input type="number" name="urutan" min="0" step="1"
                                    value="{{ old('urutan', $item->urutan ?? 0) }}">
                            </label>

                            <label class="mnf-field">
                                <span>Ikon Sidebar Admin</span>
                                <select name="ikon">
                                    <option value="">— Default (Titik) —</option>
                                    @foreach ($iconOptions as $key => $label)
                                        <option value="{{ $key }}" @selected(old('ikon', $item->ikon) === $key)>
                                            {{ $label }} ({{ $key }})
                                        </option>
                                    @endforeach
                                </select>
                            </label>

                            <label class="mnf-field">
                                <span>Rute Admin / URL Khusus</span>
                                <input type="text" name="rute" value="{{ old('rute', $item->rute) }}"
                                    placeholder="Kosongkan jika halaman publik">
                            </label>
                        </div>

                        <label class="mnf-field">
                            <span>Blok Konten Landing Page (JSON <code>blok_isi</code>)</span>
                            <textarea name="blok_isi" rows="7" class="mnf-code">{{ $blocksValue }}</textarea>
                            <small>Digunakan oleh halaman publik <code>/{{ $parentMenu->tandha }}/{tandha}</code> saat
                                submenu aktif di Landing Page.</small>
                        </label>
                    </div>
                </section>
            </div>

            {{-- KOLOM KANAN: VISIBILITAS & HAK AKSES ROLE --}}
            <div class="mnf-col">
                <section class="card mnf-card">
                    <div class="mnf-card__head">
                        <span class="mn-eyebrow">VISIBILITAS</span>
                        <h3>Target Penayangan Submenu</h3>
                    </div>

                    <div class="mnf-switches-col">
                        <label class="mnf-toggle-row">
                            <div class="mnf-toggle-copy">
                                <strong>Status Aktif (Urip)</strong>
                                <small>Sakelar induk. Jika dimatikan, submenu disembunyikan di semua tempat.</small>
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
                                <small>Muncul di dropdown menu <strong>{{ $parentMenu->judhul }}</strong> pada portal
                                    publik.</small>
                            </div>
                            <span class="mnf-switch">
                                <input type="hidden" name="tampil_ngarep" value="0">
                                <input type="checkbox" name="tampil_ngarep" value="1" @checked((bool) old('tampil_ngarep', $item->tampil_ngarep ?? true))>
                                <span class="mnf-switch__track" aria-hidden="true"></span>
                            </span>
                        </label>

                        <label class="mnf-toggle-row is-ok">
                            <div class="mnf-toggle-copy">
                                <strong>Tampilkan di Panel Admin</strong>
                                <small>Muncul pada sub-navigasi sidebar dashboard administrator.</small>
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
                        <h3>Hak Akses Submenu Admin</h3>
                    </div>

                    <p class="mnf-hint">
                        <strong>Super Admin</strong> selalu memiliki akses penuh. Biarkan nonaktif jika submenu ini
                        boleh diakses seluruh role pada menu induknya.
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
                        {{ $isEdit ? 'Simpan Submenu' : 'Tambah Submenu' }}
                    </button>
                </div>
            </div>
        </form>

        @push('css')
            <link rel="stylesheet" href="{{ asset('admin/css/submenu/form.css') }}">
        @endpush

        @push('js')
            <script src="{{ asset('admin/js/submenu/form.js') }}" defer></script>
        @endpush

    </div>
</x-dashboard.layout.app>
