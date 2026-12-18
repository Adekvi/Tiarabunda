@props([
    'title' => 'Universitas Tiara Bunda - Unggul, Terampil dan Berkarakter',
    'description' =>
        'Universitas Tiara Bunda, kampus vokasi di Kota Depok dengan beragam fakultas dan program studi. Daftar PMB sekarang.',
    'image' => null,
    'bundle' => 'home',
])

@php
    $ogImage = $image ?? asset('landing/assets/img/lokasi/lokasi-fix.webp');
    $nonce = request()->attributes->get('csp_nonce');
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="#2f6db5">

    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:site_name" content="Universitas Tiara Bunda">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    @php
        $jsonLd = json_encode(
            [
                '@context' => 'https://schema.org',
                '@type' => 'CollegeOrUniversity',
                'name' => 'Universitas Tiara Bunda',
                'url' => 'https://universitastiarabunda.ac.id',
                'logo' => asset('landing/assets/img/favicon-96x96.png'),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => 'Jl. Galur No. 08, Krukut, Limo',
                    'addressLocality' => 'Depok',
                    'addressRegion' => 'Jawa Barat',
                    'postalCode' => '16512',
                    'addressCountry' => 'ID',
                ],
            ],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT,
        );
    @endphp

    <script type="application/ld+json" nonce="{{ $nonce }}">
        {!! $jsonLd !!}
    </script>

    <x-landing.part.css :bundle="$bundle" />

    <noscript>
        <style>
            .rv {
                opacity: 1 !important;
                transform: none !important
            }
        </style>
    </noscript>
    @stack('css')
</head>

<body>
    <a class="skip" href="#main">Lewati ke konten utama</a>
    {{ $slot }}

    <x-landing.part.wa-float />

    <x-landing.section.welcome-popup :data="$welcomePopup ?? null" />

    <x-landing.part.js />

    <script src="{{ asset('js/csp-safe.js') }}" defer></script>

    @include('landing.partials.tracker')
    @stack('js')
</body>

</html>
