@php
    $count = $trashedCount ?? 0;
    $trashUrl = \Illuminate\Support\Facades\Route::has('superadmin.faq.trash')
        ? route('superadmin.faq.trash')
        : route('superadmin.faq.index', ['trash' => 1]);
@endphp

@if ($count > 0)
    <div class="faq-trash-banner {{ $isTrash ?? false ? 'is-active-trash' : 'is-notice' }}" role="region"
        aria-label="Informasi Sampah FAQ">
        <div class="faq-trash-banner__info">
            <div class="faq-trash-banner__icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18" />
                    <path d="M8 6V4h8v2" />
                    <path d="M19 6l-1 14H6L5 6" />
                    <path d="M10 11v6M14 11v6" />
                </svg>
            </div>
            <div>
                <strong>
                    @if ($isTrash ?? false)
                        Menampilkan {{ $count }} FAQ di Sampah
                    @else
                        Terdapat {{ $count }} FAQ di Sampah
                    @endif
                </strong>
                <p>
                    Data yang dihapus sementara tidak tampil di landing page dan dapat dipulihkan atau dihapus permanen.
                </p>
            </div>
        </div>

        @unless ($isTrash ?? false)
            <a href="{{ $trashUrl }}" class="btn gh faq-trash-banner__btn">
                <span>Lihat Tabel Sampah</span>
                <span class="faq-pill">{{ $count }}</span>
            </a>
        @endunless
    </div>
@endif
