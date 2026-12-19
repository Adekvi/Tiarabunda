<x-dashboard.layout.app title="Struktur Organisasi" page-title="Struktur Organisasi">
    <div class="str-page">
        @include('superadmin.konten.profil.struktur.partials.flash')

        @if (!$trashed && ($stats['terhapus'] ?? 0) > 0)
            @include('superadmin.konten.profil.struktur.partials.trash-banner', [
                'count' => $stats['terhapus'],
            ])
        @endif

        <div class="str-layout">
            <div class="str-main">
                @include('superadmin.konten.profil.struktur.partials.header')
                @include('superadmin.konten.profil.struktur.partials.filter', [
                    'parentOptions' => $parentOptions,
                ])

                <div class="card">
                    <div class="ch2">
                        <h2 style="margin:0;">
                            {{ $trashed ? 'Sampah Struktur Organisasi' : 'Daftar Jabatan & Unit' }}
                        </h2>
                        <span class="str-count">{{ $items->total() }} data</span>
                    </div>

                    @if ($trashed)
                        @include('superadmin.konten.profil.struktur.partials.trash-table', [
                            'items' => $items,
                        ])
                    @elseif ($items->isEmpty())
                        @include('superadmin.konten.profil.struktur.partials.empty')
                    @else
                        @include('superadmin.konten.profil.struktur.partials.table', [
                            'items' => $items,
                        ])
                        @include('superadmin.konten.profil.struktur.partials.paginate', [
                            'items' => $items,
                        ])
                    @endif
                </div>
            </div>

            @include('superadmin.konten.profil.struktur.partials.sidebar', [
                'stats' => $stats ?? null,
            ])
        </div>
    </div>

    @include('superadmin.konten.profil.struktur.modal.confir')

    @push('css')
        <link rel="stylesheet" href="{{ asset('panel/landing/profil/struktur/str.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('panel/landing/profil/struktur/str.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
