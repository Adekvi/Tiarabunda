<div class="card pop-hero">
    <div>
        <p class="pop-crumb">
            <span>Beranda</span>
            <span aria-hidden="true">/</span>
            <span class="is-current">Welcome Pop-up</span>
        </p>
        <h2 class="pop-hero__title">Kelola Welcome Pop-up</h2>
        <p class="pop-hero__desc">
            Atur slide pop-up multi-layer pada landing utama (PMB, Jurusan, Beasiswa, Pusat Informasi).
        </p>
    </div>

    <div class="pop-hero__right">
        <a href="{{ route('superadmin.popup.create') }}" class="btn pop-hero__cta">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>Tambah Slide Pop-up</span>
        </a>
    </div>
</div>

<div class="pop-tabs" role="tablist">
    <a class="pop-tab {{ !$isTrashed ? 'is-active' : '' }}"
        href="{{ route('superadmin.popup.index', array_filter(['kategori' => $kategori, 'q' => $search])) }}">
        <span>Slide Aktif / Terdaftar</span>
        <span class="pop-tab__badge">{{ $aktifCount }}</span>
    </a>
    <a class="pop-tab {{ $isTrashed ? 'is-active' : '' }}"
        href="{{ route('superadmin.popup.index', array_filter(['view' => 'trashed', 'kategori' => $kategori, 'q' => $search])) }}">
        <span>Arsip Terhapus</span>
        <span class="pop-tab__badge is-warn">{{ $arsipCount }}</span>
    </a>
</div>
