@props([
    'bundle' => 'home',
])

<link href="{{ asset('landing/assets/img/logo.webp') }}" rel="icon">
<link rel="icon" type="image/png" sizes="96x96" href="{{ asset('landing/assets/img/favicon-96x96.png') }}">
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('landing/assets/img/apple-touch-icon.png') }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
    rel="stylesheet">

@php
    $bundleRel =
        $bundle === 'page' ? 'landing/assets/css/bundle-page.min.css' : 'landing/assets/css/bundle-home.min.css';

    $full = public_path($bundleRel);
    $v = is_file($full) ? filemtime($full) : time();
@endphp

<link rel="stylesheet" href="{{ asset($bundleRel) }}?v={{ $v }}">
