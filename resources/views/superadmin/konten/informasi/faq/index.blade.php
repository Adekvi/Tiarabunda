@php
    $isTrash = (bool) ($isTrash ?? request()->boolean('trash'));
    $totalSemua = $items->total();
    $aktifCount = $totalAktif ?? $items->getCollection()->where('urip', true)->count();
    $nonaktifCount = $totalNonaktif ?? $items->getCollection()->where('urip', false)->count();
    $trashedCount = $trashedCount ?? 0;
@endphp

<x-dashboard.layout.app title="FAQ" page-title="FAQ">
    <div class="g">
        @include('superadmin.konten.informasi.faq.partials.flash')

        <div class="faq-layout">
            <div class="g faq-main">
                @if ($trashedCount > 0)
                    @include('superadmin.konten.informasi.faq.partials.trash-banner')
                @endif

                <div class="card">
                    @include('superadmin.konten.informasi.faq.partials.header')
                    @include('superadmin.konten.informasi.faq.partials.filter')
                </div>

                <div class="card">
                    <div class="ch2">
                        <h2 style="margin: 0;">{{ $isTrash ? 'Daftar FAQ di Sampah' : 'Daftar FAQ' }}</h2>
                        <span class="faq-count">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                <path d="M8 6h13" />
                                <path d="M8 12h13" />
                                <path d="M8 18h13" />
                                <path d="M3 6h.01" />
                                <path d="M3 12h.01" />
                                <path d="M3 18h.01" />
                            </svg>
                            {{ $items->total() }} data
                        </span>
                    </div>

                    @if ($items->isEmpty())
                        @include('superadmin.konten.informasi.faq.partials.empty')
                    @elseif ($isTrash)
                        @include('superadmin.konten.informasi.faq.partials.trash-table')
                    @else
                        @include('superadmin.konten.informasi.faq.partials.table')
                    @endif

                    @include('superadmin.konten.informasi.faq.partials.paginate')
                </div>
            </div>

            @include('superadmin.konten.informasi.faq.partials.sidebar')
        </div>
    </div>

    @include('superadmin.konten.informasi.faq.modal.confir')

    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/landing/informasi/faq/faq.css') }}">
    @endpush
</x-dashboard.layout.app>
