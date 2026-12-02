<div class="tst-empty">
    @if ($isTrash)
        <div class="tst-empty-ico tst-empty-ico--trash" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6" />
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                <line x1="10" y1="11" x2="10" y2="17" />
                <line x1="14" y1="11" x2="14" y2="17" />
            </svg>
        </div>
        <h4 class="tst-empty-title">Tong Sampah Kosong</h4>
        <p class="tst-empty-desc">
            Tidak ada data testimoni yang dihapus sementara saat ini. Data yang Anda hapus akan muncul di sini sebelum
            dihapus permanen.
        </p>
        <div class="tst-empty-actions">
            <a href="{{ route('superadmin.testimoni.index') }}" class="lok-btn lok-btn--ghost">
                ← Kembali ke Semua Data
            </a>
        </div>
    @elseif ($q !== '' || $kategori !== '' || $status !== '')
        <div class="tst-empty-ico tst-empty-ico--search" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
                <line x1="8" y1="11" x2="14" y2="11" />
            </svg>
        </div>
        <h4 class="tst-empty-title">Data Tidak Ditemukan</h4>
        <p class="tst-empty-desc">
            Tidak ada testimoni yang cocok dengan kata kunci atau filter status/kategori yang Anda pilih.
        </p>
        <div class="tst-empty-actions">
            <a href="{{ route('superadmin.testimoni.index') }}" class="lok-btn lok-btn--ghost">
                Reset Semua Filter
            </a>
        </div>
    @else
        <div class="tst-empty-ico tst-empty-ico--create" aria-hidden="true">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                <line x1="12" y1="8" x2="12" y2="14" />
                <line x1="9" y1="11" x2="15" y2="11" />
            </svg>
        </div>
        <h4 class="tst-empty-title">Belum Ada Testimoni</h4>
        <p class="tst-empty-desc">
            Tambahkan cerita pengalaman dari mahasiswa aktif, alumni berkarier, atau penerima beasiswa untuk ditampilkan
            di beranda.
        </p>
        <div class="tst-empty-actions">
            <a href="{{ route('superadmin.testimoni.create') }}" class="lok-btn lok-btn--primary">
                + Tambah Testimoni Pertama
            </a>
        </div>
    @endif
</div>
