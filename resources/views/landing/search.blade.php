<x-landing.layout.app :title="'Pencarian — ' . config('landing.site.nama')" description="Hasil pencarian di situs kampus.">
    <x-landing.layout.topbar />
    <x-landing.layout.navbar />
    <main id="main" class="srch-page">
        <section class="srch-hero">
            <div class="wrap">
                <nav class="srch-crumb" aria-label="Breadcrumb">
                    <a href="/">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <span>Pencarian</span>
                </nav>
                <p class="kick">Pencarian Global</p>
                <h1>{{ $q !== '' ? 'Hasil untuk “' . $q . '”' : 'Cari Informasi Kampus' }}</h1>
                <p class="srch-lead">
                    {{ $q !== '' ? 'Ditemukan ' . count($results) . ' hasil yang relevan di seluruh situs.' : 'Ketik minimal 2 huruf untuk mencari program studi, berita, beasiswa, atau layanan.' }}
                </p>

                <form class="srch-page-form" action="{{ route('landing.search') }}" method="get" role="search">
                    <input type="search" name="q" value="{{ $q }}" minlength="2" maxlength="60"
                        required placeholder="Ketik kata kunci pencarian (mis. Sistem Informasi, Beasiswa, PMB)…"
                        aria-label="Kata kunci pencarian">
                    <button type="submit">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                            stroke-width="2.2" stroke-linecap="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="M20 20l-3.5-3.5" />
                        </svg>
                        <span>Cari</span>
                    </button>
                </form>
            </div>
        </section>

        <section class="srch-sec">
            <div class="wrap">
                @if ($q !== '' && count($results) > 0)
                    <div class="srch-grid">
                        @foreach ($results as $r)
                            <a class="res-card" href="{{ $r['url'] }}">
                                <div class="res-card__top">
                                    <span
                                        class="res-card__badge">{{ $r['kategori'] ?? ($r['menu'] ?? 'Informasi') }}</span>
                                    <span class="res-card__arrow" aria-hidden="true">&rarr;</span>
                                </div>
                                <h2 class="res-card__title">{{ $r['t'] }}</h2>
                                @if (!empty($r['sub']))
                                    <p class="res-card__sub">{{ $r['sub'] }}</p>
                                @endif
                                <span class="res-card__url">{{ url($r['url']) }}</span>
                            </a>
                        @endforeach
                    </div>
                @elseif ($q !== '')
                    <div class="srch-empty">
                        <h2>Tidak ada hasil untuk “{{ $q }}”</h2>
                        <p>Coba gunakan kata kunci yang lebih umum seperti <strong>Farmasi</strong>,
                            <strong>Sistem Informasi</strong>, <strong>Beasiswa</strong>, atau <strong>PMB</strong>.
                        </p>
                        <a href="/" class="btn btn-primary">Kembali ke Beranda</a>
                    </div>
                @endif
            </div>
        </section>
    </main>
    <x-landing.layout.footer />
</x-landing.layout.app>
