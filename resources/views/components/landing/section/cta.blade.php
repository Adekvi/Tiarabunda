@props(['site' => config('landing.site')])

<section class="cta">
    <div class="cta-glow" aria-hidden="true"></div>

    <div class="wrap rv">
        <span class="cta-kicker">
            <span class="cta-kicker-dot" aria-hidden="true"></span>
            {{ $site['nama'] }}
        </span>

        <h2 class="cta-tagline-hero">
            Unggul, <span>Terampil</span>, dan Berkarakter
        </h2>

        <p class="cta-sub">
            Siap mulai kuliah di <strong>{{ $site['nama'] }}</strong>? Konsultasikan pilihan program studi,
            biaya pendidikan, dan jalur pendaftaran langsung dengan tim admisi kami lewat WhatsApp.
        </p>

        <div class="row">
            <a class="btn" href="{{ $site['pmb'] }}" target="_blank">Daftar PMB</a>
            <a class="btn ghost w" href="{{ $site['kontak']['wa'] }}" target="_blank" rel="noopener noreferrer">
                Konsultasi via WhatsApp
            </a>
        </div>
    </div>
</section>
