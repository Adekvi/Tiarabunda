@php
    $trashCount = $trashedCount ?? 0;
@endphp

<div class="ch2 faq-header">
    <div>
        <h2>{{ $isTrash ?? false ? 'Sampah FAQ' : 'Kelola FAQ' }}</h2>
        <p>
            @if ($isTrash ?? false)
                Kelola pertanyaan yang telah dihapus sementara sebelum dipulihkan atau dihapus permanen.
            @else
                Pertanyaan yang tampil di halaman landing. Nonaktifkan tanpa menghapus data.
            @endif
        </p>
    </div>

    <div class="faq-head-actions">
        @if ($isTrash ?? false)
            <a href="{{ route('superadmin.faq.index') }}" class="btn gh faq-back-btn" title="Kembali ke daftar FAQ aktif">
                ← Kembali
            </a>
        @else
            <a href="{{ route('superadmin.faq.create') }}" class="btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
                Tambah
            </a>
        @endif
    </div>
</div>
