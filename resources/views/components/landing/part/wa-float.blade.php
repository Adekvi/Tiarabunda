@php
    $waBaseUrl = config('landing.site.kontak.wa', 'https://wa.me/6281117014000');
    $pesanOtomatis = urlencode(
        'Halo Admin ' .
            config('landing.site.nama', 'Universitas Tiara Bunda') .
            ', saya ingin bertanya seputar informasi kampus.',
    );
    $waUrl = str_contains($waBaseUrl, '?')
        ? $waBaseUrl . '&text=' . $pesanOtomatis
        : $waBaseUrl . '?text=' . $pesanOtomatis;
@endphp

<div class="wa-float">
    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="wa-float__btn"
        aria-label="Hubungi CS Admin via WhatsApp">
        <span class="wa-float__pulse" aria-hidden="true"></span>
        <span class="wa-float__icon" aria-hidden="true">
            <svg viewBox="0 0 32 32" width="26" height="26" fill="currentColor">
                <path
                    d="M16.004 3.2c-7.06 0-12.8 5.74-12.8 12.8 0 2.256.59 4.458 1.71 6.398L3.1 29l6.786-1.78a12.74 12.74 0 0 0 6.118 1.56h.005c7.058 0 12.798-5.74 12.798-12.8 0-3.42-1.332-6.636-3.75-9.054A12.715 12.715 0 0 0 16.004 3.2zm0 23.418h-.004a10.6 10.6 0 0 1-5.402-1.48l-.388-.23-4.027 1.056 1.075-3.926-.252-.402a10.587 10.587 0 0 1-1.624-5.636c0-5.858 4.765-10.623 10.626-10.623 2.838 0 5.505 1.106 7.51 3.113a10.556 10.556 0 0 1 3.11 7.514c0 5.86-4.766 10.614-10.624 10.614zm5.826-7.956c-.32-.16-1.89-.932-2.182-1.038-.293-.107-.506-.16-.72.16-.213.32-.825 1.038-1.012 1.252-.186.213-.373.24-.692.08-.32-.16-1.35-.498-2.572-1.588-.95-.848-1.592-1.896-1.778-2.216-.187-.32-.02-.493.14-.652.144-.143.32-.373.48-.56.16-.186.213-.32.32-.533.106-.213.053-.4-.027-.56-.08-.16-.72-1.732-.986-2.372-.26-.623-.523-.538-.72-.548l-.613-.01c-.213 0-.56.08-.853.4-.293.32-1.12 1.093-1.12 2.665 0 1.573 1.146 3.092 1.306 3.305.16.213 2.255 3.443 5.463 4.828.763.33 1.358.526 1.823.674.766.244 1.463.21 2.014.127.614-.092 1.89-.773 2.156-1.52.267-.746.267-1.386.187-1.52-.08-.133-.293-.213-.613-.373z" />
            </svg>
        </span>
        <span class="wa-float__label">
            <small>Butuh Bantuan?</small>
            <strong>Chat CS Admin</strong>
        </span>
    </a>
</div>
