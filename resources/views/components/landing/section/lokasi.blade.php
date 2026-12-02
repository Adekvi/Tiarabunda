@props(['items' => null])

@php
    if ($items instanceof \Illuminate\Support\Collection) {
        $items = $items->all();
    }

    $panoramaFoto = asset('landing/assets/img/lokasi/lokasi-fix.webp');

    $defaultLokasi = [
        [
            'kode' => 'A',
            'badge' => 'Kampus A • Krukut, Limo',
            'nama' => 'Kampus A — Krukut Depok',
            'deskripsi' =>
                'Gedung utama perkuliahan dan layanan akademik Universitas Tiara Bunda di kawasan Krukut, Limo, Kota Depok.',
            'alamat' => 'Jl. Galur No. 08, Krukut, Kec. Limo, Kota Depok, Jawa Barat 16512',
            'jam' => 'Senin - Jumat, 08.00 - 16.00 WIB (Sabtu - Minggu libur)',
            'telepon' => '0811-1701-4000',
            'koordinat' => '6°21\'07.4"S 106°47\'26.9"E',
            'unggulan' => ['Gedung Kampus A', 'Layanan Akademik', 'Ruang Perkuliahan', 'Area Parkir'],
            'img' => $panoramaFoto,
            'map_embed' =>
                'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.324218032131!2d106.7882639737625!3d-6.3520552621413655!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ef004057dea3%3A0x1843c6eab3b2edc8!2sPoliteknik%20Tiara%20bunda!5e0!3m2!1sid!2sid!4v1796025604302!5m2!1sid!2sid',
            'map_url' => 'https://maps.app.goo.gl/bDxSS33WioFayEC9A',
        ],
        [
            'kode' => 'B',
            'badge' => 'Kampus B • Cinere, Depok',
            'nama' => 'Kampus B — Cinere Depok',
            'deskripsi' =>
                'Gedung perkuliahan dan pusat layanan informasi Universitas Tiara Bunda di kawasan strategis Cinere Raya, Kota Depok.',
            'alamat' => 'Jl. Cinere Raya Blok M No. 17, Kel. Cinere, Kec. Cinere, Kota Depok, Jawa Barat 16514',
            'jam' => 'Senin - Jumat, 08.00 - 16.00 WIB (Sabtu - Minggu libur)',
            'telepon' => '021-7541172',
            'koordinat' => '6°20\'10.9"S 106°46\'53.7"E',
            'unggulan' => ['Gedung Kampus B', 'Layanan Informasi', 'Ruang Perkuliahan', 'Akses Strategis'],
            'img' => $panoramaFoto,
            'map_embed' =>
                'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.4449110949886!2d106.77901207376169!3d-6.336370261994494!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69ee574d3c1023%3A0x152db9f142806c99!2sPoliteknik%20Tiara%20Bunda!5e0!3m2!1sid!2sid!4v1796025584080!5m2!1sid!2sid',
            'map_url' => 'https://maps.app.goo.gl/w6dGFHX2gKxfVCXF7',
        ],
    ];

    $rawList = is_array($items) && count($items) > 0 ? array_values($items) : $defaultLokasi;

    $kampusList = [];
    foreach ($rawList as $idx => $row) {
        if (!is_array($row)) {
            continue;
        }
        $kode = $row['kode'] ?? chr(65 + $idx);
        $defaultRef = $defaultLokasi[$idx] ?? $defaultLokasi[0];

        $rawChips = $row['unggulan'] ?? $defaultRef['unggulan'];
        if (is_string($rawChips)) {
            $chips = array_values(array_filter(array_map('trim', explode(',', $rawChips))));
        } elseif (is_array($rawChips)) {
            $chips = array_values(array_filter($rawChips));
        } else {
            $chips = $defaultRef['unggulan'];
        }

        $kampusList[] = [
            'kode' => (string) $kode,
            'badge' => (string) ($row['badge'] ?? $defaultRef['badge']),
            'nama' => (string) ($row['nama'] ?? 'Kampus ' . $kode),
            'deskripsi' => (string) ($row['deskripsi'] ?? $defaultRef['deskripsi']),
            'alamat' => (string) ($row['alamat'] ?? $defaultRef['alamat']),
            'jam' => (string) ($row['jam'] ?? $defaultRef['jam']),
            'telepon' => (string) ($row['telepon'] ?? $defaultRef['telepon']),
            'koordinat' => (string) ($row['koordinat'] ?? $defaultRef['koordinat']),
            'unggulan' => $chips,
            'map_embed' => (string) ($row['map_embed'] ?? $defaultRef['map_embed']),
            'map_url' => (string) ($row['map_url'] ?? ($row['maps'] ?? $defaultRef['map_url'])),
        ];
    }

    $active = $kampusList[0] ?? null;
@endphp

@if ($active !== null)
    <section class="sec lokasi-sec" id="lokasi" data-lokasi-root aria-labelledby="lokasi-title">
        <div class="lokasi-bg" aria-hidden="true">
            <div class="lokasi-bg-grid"></div>
            <div class="lokasi-bg-glow lokasi-bg-glow--blue"></div>
            <div class="lokasi-bg-glow lokasi-bg-glow--gold"></div>
        </div>

        <div class="wrap position-relative">
            <x-landing.ui.head kick="Lokasi & Lingkungan Kampus" title="Dua kampus strategis Universitas Tiara Bunda"
                lead="Klik langsung pada gedung Kampus A atau Kampus B di dalam maket untuk melihat detail alamat, jam operasional, dan peta lokasi."
                id="lokasi-title" />

            <script type="application/json" data-lokasi-json>@json($kampusList)</script>

            <div class="lokasi-showcase rv" data-lokasi-stage>
                <div class="lokasi-panorama" role="tablist" aria-label="Pilih gedung kampus pada maket">
                    <img src="{{ $panoramaFoto }}"
                        alt="Maket Gedung Kampus A Krukut dan Kampus B Cinere Universitas Tiara Bunda"
                        class="lokasi-panorama__img">

                    @if (isset($kampusList[0]))
                        <button type="button" class="lokasi-pin lokasi-pin--a is-active" data-lokasi-tab="0"
                            role="tab" aria-selected="true" aria-label="Lihat detail {{ $kampusList[0]['nama'] }}">
                            <span class="lokasi-pin__pulse" aria-hidden="true"></span>
                            <span class="lokasi-pin__dot">{{ $kampusList[0]['kode'] }}</span>
                            <span class="lokasi-pin__tag">Kampus {{ $kampusList[0]['kode'] }} &bull;
                                {{ \Illuminate\Support\Str::before(\Illuminate\Support\Str::after($kampusList[0]['nama'], '— '), ' ') }}</span>
                        </button>
                    @endif

                    @if (isset($kampusList[1]))
                        <button type="button" class="lokasi-pin lokasi-pin--b" data-lokasi-tab="1" role="tab"
                            aria-selected="false" aria-label="Lihat detail {{ $kampusList[1]['nama'] }}">
                            <span class="lokasi-pin__pulse" aria-hidden="true"></span>
                            <span class="lokasi-pin__dot">{{ $kampusList[1]['kode'] }}</span>
                            <span class="lokasi-pin__tag">Kampus {{ $kampusList[1]['kode'] }} &bull;
                                {{ \Illuminate\Support\Str::before(\Illuminate\Support\Str::after($kampusList[1]['nama'], '— '), ' ') }}</span>
                        </button>
                    @endif
                </div>

                <div class="lokasi-body-grid">
                    <div class="lokasi-detail" aria-live="polite">
                        <div class="lokasi-detail-top">
                            <div class="lokasi-detail-meta">
                                <span class="lokasi-badge" data-stage-badge>{{ $active['badge'] }}</span>
                                <span class="lokasi-coord-chip" data-stage-coord>{{ $active['koordinat'] }}</span>
                            </div>
                            <h3 class="lokasi-name" data-stage-nama>{{ $active['nama'] }}</h3>
                            <div class="lokasi-desc" data-stage-desc>{!! $active['deskripsi'] !!}</div>
                        </div>

                        @if (count($active['unggulan']))
                            <div class="lokasi-chips" data-stage-chips aria-label="Fasilitas utama kampus">
                                @foreach ($active['unggulan'] as $chip)
                                    <span class="lokasi-chip">{{ $chip }}</span>
                                @endforeach
                            </div>
                        @endif

                        <div class="lokasi-info-grid">
                            <div class="lokasi-info-item lokasi-info-item--full">
                                <span class="lokasi-ico" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M12 21s-7-5.686-7-11a7 7 0 1 1 14 0c0 5.314-7 11-7 11Z" />
                                        <circle cx="12" cy="10" r="2.5" />
                                    </svg>
                                </span>
                                <div>
                                    <span class="lokasi-lbl">Alamat Lengkap</span>
                                    <span class="lokasi-val" data-stage-alamat>{{ $active['alamat'] }}</span>
                                </div>
                            </div>

                            <div class="lokasi-info-item">
                                <span class="lokasi-ico" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v5l3 2" />
                                    </svg>
                                </span>
                                <div>
                                    <span class="lokasi-lbl">Jam Operasional</span>
                                    <span class="lokasi-val" data-stage-jam>{{ $active['jam'] }}</span>
                                </div>
                            </div>

                            <div class="lokasi-info-item">
                                <span class="lokasi-ico" aria-hidden="true">
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path
                                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92Z" />
                                    </svg>
                                </span>
                                <div>
                                    <span class="lokasi-lbl">Layanan Informasi</span>
                                    <span class="lokasi-val" data-stage-telp>{{ $active['telepon'] }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="lokasi-actions">
                            <a href="{{ $active['map_url'] }}" target="_blank" rel="noopener noreferrer"
                                class="lokasi-btn-gold" data-stage-url>
                                <span>Petunjuk Arah Google Maps</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <path d="M7 17 17 7M7 7h10v10" />
                                </svg>
                            </a>

                            <button type="button" class="lokasi-btn-copy"
                                data-copy-alamat="{{ $active['alamat'] }}">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.1" stroke-linecap="round"
                                    stroke-linejoin="round" aria-hidden="true">
                                    <rect x="9" y="9" width="13" height="13" rx="2" />
                                    <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                                </svg>
                                <span data-copy-label>Salin Alamat</span>
                            </button>
                        </div>
                    </div>

                    <div class="lokasi-map-box">
                        <div class="lokasi-map-head">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6" />
                                <line x1="8" y1="2" x2="8" y2="18" />
                                <line x1="16" y1="6" x2="16" y2="22" />
                            </svg>
                            <span>Peta Lokasi <strong data-map-name>{{ $active['nama'] }}</strong></span>
                        </div>

                        <div class="lokasi-map-frame">
                            <iframe src="{{ $active['map_embed'] }}" width="600" height="450"
                                title="Peta lokasi {{ $active['nama'] }}" loading="lazy"
                                referrerpolicy="strict-origin-when-cross-origin" credentialless allowfullscreen
                                data-stage-iframe></iframe>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lokasi-access-bar rv" aria-label="Keunggulan akses lokasi kampus">
                <div class="lokasi-access-item">
                    <div class="lokasi-access-ico" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="3" width="16" height="16" rx="2" />
                            <path d="M4 11h16M12 3v8M8 19l-2 3M16 19l2 3" />
                        </svg>
                    </div>
                    <div class="lokasi-access-text">
                        <strong>Terhubung Stasiun KRL</strong>
                        <span>Akses mudah menuju Stasiun Commuter Line</span>
                    </div>
                </div>

                <div class="lokasi-access-item">
                    <div class="lokasi-access-ico" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2" />
                            <circle cx="7" cy="17" r="2" />
                            <circle cx="17" cy="17" r="2" />
                        </svg>
                    </div>
                    <div class="lokasi-access-text">
                        <strong>Dekat Akses Tol Utama</strong>
                        <span>Terjangkau via Tol Desari &amp; Tol Cijago</span>
                    </div>
                </div>

                <div class="lokasi-access-item">
                    <div class="lokasi-access-ico" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        </svg>
                    </div>
                    <div class="lokasi-access-text">
                        <strong>Kawasan Aman &amp; Nyaman</strong>
                        <span>Area parkir luas &amp; keamanan kampus 24 jam</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
