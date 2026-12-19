<div class="lok-head">
    <div>
        <nav class="lok-crumb" aria-label="Breadcrumb">
            <a href="{{ panel_route('dashboard') }}">Dashboard</a>
            <span>/</span>
            <span>Testimoni</span>
        </nav>
        <h1 class="lok-title">Testimoni Mahasiswa & Alumni</h1>
        <p class="lok-sub">Kelola cerita pengalaman akademik, beasiswa, dan karier lulusan yang tampil di beranda.</p>
    </div>

    <div class="lok-head-actions">
        @if ($isTrash)
            <a href="{{ panel_route('testimoni.index') }}" class="lok-btn lok-btn--ghost">
                &larr; Kembali ke Data Aktif
            </a>
        @endif
        <a href="{{ panel_route('testimoni.create') }}" class="lok-btn lok-btn--primary">
            + Tambah Testimoni
        </a>
    </div>
</div>
