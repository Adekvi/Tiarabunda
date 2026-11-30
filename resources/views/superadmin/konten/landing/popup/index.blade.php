<x-dashboard.layout.app title="Welcome Pop-up" pageTitle="Master Welcome Pop-up">
    @php
        $isTrashed = ($viewMode ?? '') === 'trashed';
        $totalSemua = (int) ($aktifCount ?? 0) + (int) ($arsipCount ?? 0);
        $pAktif = $totalSemua > 0 ? (int) round((($aktifCount ?? 0) / $totalSemua) * 100) : 0;
        $pArsip = $totalSemua > 0 ? 100 - $pAktif : 0;
    @endphp

    <div class="pop-page">
        @include('superadmin.konten.landing.popup.partials.flash')

        <div class="pop-layout">
            <div class="pop-main">
                @include('superadmin.konten.landing.popup.partials.header', [
                    'isTrashed' => $isTrashed,
                    'aktifCount' => $aktifCount ?? 0,
                    'arsipCount' => $arsipCount ?? 0,
                    'kategori' => $kategori ?? null,
                    'search' => $search ?? null,
                ])

                @include('superadmin.konten.landing.popup.partials.filter', [
                    'isTrashed' => $isTrashed,
                    'kategoris' => $kategoris ?? [],
                    'kategori' => $kategori ?? null,
                    'search' => $search ?? null,
                ])

                @if ($isTrashed)
                    @include('superadmin.konten.landing.popup.partials.trash-banner', [
                        'arsipCount' => $arsipCount ?? 0,
                    ])

                    @include('superadmin.konten.landing.popup.partials.trash-table', [
                        'popups' => $popups,
                        'kategoris' => $kategoris ?? [],
                    ])
                @else
                    @include('superadmin.konten.landing.popup.partials.table', [
                        'popups' => $popups,
                        'kategoris' => $kategoris ?? [],
                    ])
                @endif
            </div>

            @include('superadmin.konten.landing.popup.partials.sidebar', [
                'aktifCount' => $aktifCount ?? 0,
                'arsipCount' => $arsipCount ?? 0,
                'totalSemua' => $totalSemua,
                'pAktif' => $pAktif,
                'pArsip' => $pArsip,
            ])
        </div>
    </div>

    @include('superadmin.konten.landing.popup.modal.confir')

    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/landing/popup/popup.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('admin/landing/popup/popup.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
