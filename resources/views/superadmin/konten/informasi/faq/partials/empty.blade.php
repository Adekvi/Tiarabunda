<div class="faq-empty">
    <div class="faq-empty__icon" aria-hidden="true">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
            stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <path d="M9.1 9a3 3 0 0 1 5.8 1c0 2-3 3-3 3" />
            <path d="M12 17h.01" />
        </svg>
    </div>

    @if ($isTrash)
        <p class="faq-empty__title">{{ request()->filled('q') ? 'Data sampah tidak ditemukan' : 'Sampah kosong' }}</p>
        <p class="faq-empty__desc">
            {{ request()->filled('q')
                ? 'Tidak ada data terhapus yang cocok dengan kata kunci pencarian Anda.'
                : 'Tidak ada data FAQ yang dihapus sementara saat ini.' }}
        </p>
        @if (request()->filled('q') && \Illuminate\Support\Facades\Route::has('superadmin.faq.trash'))
            <a href="{{ route('superadmin.faq.trash') }}" class="btn gh">Reset Pencarian Sampah</a>
        @else
            <a href="{{ route('superadmin.faq.index') }}" class="btn gh">← Kembali ke Daftar FAQ</a>
        @endif
    @elseif (request()->hasAny(['q', 'status']))
        <p class="faq-empty__title">Data tidak ditemukan</p>
        <p class="faq-empty__desc">
            Tidak ada pertanyaan atau jawaban yang cocok dengan kata kunci maupun filter status saat ini.
        </p>
        <a href="{{ route('superadmin.faq.index') }}" class="btn gh">
            Reset Filter
        </a>
    @else
        <p class="faq-empty__title">Belum ada FAQ</p>
        <p class="faq-empty__desc">
            Tambahkan pertanyaan yang sering diajukan calon mahasiswa.
        </p>
        <a href="{{ route('superadmin.faq.create') }}" class="btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                <path d="M12 5v14" />
                <path d="M5 12h14" />
            </svg>
            Tambah FAQ pertama
        </a>
    @endif
</div>
