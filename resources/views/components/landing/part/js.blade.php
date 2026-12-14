@php
    $jsBundleRel = 'landing/assets/js/bundle.min.js';
    $full = public_path($jsBundleRel);
    $v = is_file($full) ? filemtime($full) : time();
@endphp

<script src="{{ asset($jsBundleRel) }}?v={{ $v }}" defer></script>
