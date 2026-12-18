@props(['program' => [], 'selectedProdi' => null])

@php
    $items = collect($program);

    $resolveMedia = function ($item, array $urlFields, array $pathFields) {
        foreach ($urlFields as $urlField) {
            $cachedUrl = data_get($item, $urlField);
            if (is_string($cachedUrl) && trim($cachedUrl) !== '') {
                return trim($cachedUrl);
            }
        }

        foreach ($pathFields as $field) {
            $val = data_get($item, $field);
            if (is_string($val) && trim($val) !== '') {
                $val = trim($val);
                if (
                    str_starts_with($val, 'http://') ||
                    str_starts_with($val, 'https://') ||
                    str_starts_with($val, '/')
                ) {
                    return $val;
                }
                if (
                    str_starts_with($val, 'storage/') ||
                    str_starts_with($val, 'landing/') ||
                    str_starts_with($val, 'assets/') ||
                    str_starts_with($val, 'seed/')
                ) {
                    return asset($val);
                }
                return asset('storage/' . ltrim($val, '/'));
            }
        }

        return null;
    };

    $resolveImage = fn($item) => $resolveMedia(
        $item,
        ['foto_url', 'gambar_url'],
        ['path_foto', 'gambar', 'foto', 'sampul', 'image', 'thumbnail', 'banner', 'img'],
    );

    $resolveFlag = fn($item) => $resolveMedia(
        $item,
        ['bendera_url', 'flag_url'],
        ['path_bendera', 'bendera', 'path_flag', 'flag'],
    );

    $requestedFak = trim((string) request()->query('fakultas', ''));
    $activeFakKey = null;

    if (!$selectedProdi && $requestedFak !== '' && $items->isNotEmpty()) {
        foreach ($items as $idx => $fakItem) {
            $candidateKey = trim((string) (data_get($fakItem, 'tandha') ?? (data_get($fakItem, 'id') ?? $idx)));
            if ($candidateKey === $requestedFak) {
                $activeFakKey = $candidateKey;
                break;
            }
        }
    }

    $parentFakKey = null;
    $parentFakName = data_get($selectedProdi, 'fakultas_jeneng');
    $parentFakFlag = null;
    $parentFakFlagDesc = '';

    if ($selectedProdi && $items->isNotEmpty()) {
        $selectedFakId = data_get($selectedProdi, 'fakultas_id');
        foreach ($items as $idx => $fakItem) {
            $fakId = data_get($fakItem, 'id');
            $fakName = data_get($fakItem, 'jeneng');
            $fakProdis = collect(data_get($fakItem, 'activeProdis', data_get($fakItem, 'prodis', [])));

            $isMatch =
                ($selectedFakId !== null && (string) $fakId === (string) $selectedFakId) ||
                ($parentFakName && trim((string) $fakName) === trim((string) $parentFakName)) ||
                $fakProdis->contains(function ($p) use ($selectedProdi) {
                    return (string) data_get($p, 'id') === (string) data_get($selectedProdi, 'id');
                });

            if ($isMatch) {
                $parentFakKey = trim((string) (data_get($fakItem, 'tandha') ?? ($fakId ?? $idx)));
                $parentFakName = $fakName ?: $parentFakName;
                $parentFakFlag = $resolveFlag($fakItem);
                $parentFakFlagDesc = trim((string) (data_get($fakItem, 'bendera_katrangan') ?? ''));
                break;
            }
        }
    }

    $hasAnyFlag =
        ($selectedProdi && $parentFakFlag) || $items->contains(fn($fakItem) => filled($resolveFlag($fakItem)));
@endphp

<section class="prog" id="prog-root">
    <div class="wrap prog__wrap">

        @if ($selectedProdi)
            @php
                $prodiImg = $resolveImage($selectedProdi);
                $backToFakUrl = $parentFakKey
                    ? '/pendidikan/program-pendidikan?fakultas=' . urlencode($parentFakKey)
                    : '/pendidikan/program-pendidikan';
            @endphp

            <div class="prog__detail rv">
                <div class="prog__nav-top">
                    <a href="{{ $backToFakUrl }}" class="prog__back">
                        <span aria-hidden="true">&larr;</span>
                        <span>Kembali ke {{ $parentFakName ?: 'Fakultas' }}</span>
                    </a>

                    <nav class="prog__crumb" aria-label="Breadcrumb">
                        <a href="/pendidikan/program-pendidikan">Fakultas</a>
                        @if ($parentFakName)
                            <span>/</span>
                            <a href="{{ $backToFakUrl }}">{{ $parentFakName }}</a>
                        @endif
                        <span>/</span>
                        <span class="is-current">{{ data_get($selectedProdi, 'jeneng') }}</span>
                    </nav>
                </div>

                @if ($prodiImg)
                    <div class="prog__detail-media">
                        <img src="{{ $prodiImg }}" alt="{{ data_get($selectedProdi, 'jeneng') }}"
                            data-onerror="hide-parent">
                    </div>
                @endif

                <p class="prog__eyebrow">Detail Program Studi</p>
                <h2 class="prog__title">{{ data_get($selectedProdi, 'jeneng') }}</h2>

                <div class="prog__badges">
                    @if (data_get($selectedProdi, 'undhak'))
                        <span class="prog__jenjang">{{ data_get($selectedProdi, 'undhak') }}</span>
                    @endif
                    @if (data_get($selectedProdi, 'gelar'))
                        <span class="prog__pill-soft">Gelar: {{ data_get($selectedProdi, 'gelar') }}</span>
                    @endif
                    @if (data_get($selectedProdi->akreditasi ?? null, 'status_akred'))
                        <span class="prog__akred">Akreditasi
                            {{ data_get($selectedProdi->akreditasi, 'status_akred') }}</span>
                    @endif
                    @if ($parentFakName)
                        <span class="prog__pill-soft">{{ $parentFakName }}</span>
                    @endif
                    @if ($parentFakFlag)
                        <button type="button" class="prog__pill-flag" data-flag-open
                            data-flag-src="{{ $parentFakFlag }}"
                            data-flag-title="Bendera {{ $parentFakName ?: 'Fakultas' }}"
                            data-flag-sub="{{ $parentFakName ?: '' }}" data-flag-desc="{{ $parentFakFlagDesc }}">
                            <img src="{{ $parentFakFlag }}" alt="Bendera {{ $parentFakName ?: 'Fakultas' }}"
                                loading="lazy">
                            <span>Bendera Fakultas</span>
                        </button>
                    @endif
                </div>

                <div class="prog__detail-body">
                    @if (data_get($selectedProdi, 'katrangan'))
                        {!! nl2br(e(data_get($selectedProdi, 'katrangan'))) !!}
                    @else
                        <p>Informasi lebih lanjut mengenai program studi ini belum tersedia. Silakan hubungi bagian
                            akademik untuk detail kurikulum dan pendaftaran.</p>
                    @endif
                </div>
            </div>
        @else
            <div id="prog-fakultas-list" @if ($activeFakKey !== null) hidden @endif>
                <div class="prog__intro rv">
                    <p class="prog__eyebrow">Pendidikan</p>
                    <h2 class="prog__title">Fakultas</h2>
                    <p class="prog__lead">
                        Pilih fakultas di bawah ini untuk melihat profil fakultas, bendera identitas, beserta daftar
                        program studi yang tersedia.
                    </p>
                </div>

                @if ($items->isNotEmpty())
                    <div class="prog__fak-grid">
                        @foreach ($items as $idx => $fak)
                            @php
                                $prodis = collect(data_get($fak, 'activeProdis', data_get($fak, 'prodis', [])));
                                $fakKey = trim((string) (data_get($fak, 'tandha') ?? (data_get($fak, 'id') ?? $idx)));
                                $fakImg = $resolveImage($fak);
                                $fakFlag = $resolveFlag($fak);
                                $cardMediaSrc = $fakImg ?: $fakFlag;
                                $isFlagCover = !$fakImg && (bool) $fakFlag;
                                $fakCode = data_get($fak, 'kodhe');
                                $fakName = data_get($fak, 'jeneng');
                                $fakDesc = data_get($fak, 'katrangan');
                            @endphp

                            <a href="/pendidikan/program-pendidikan?fakultas={{ urlencode($fakKey) }}"
                                class="prog__fak-card rv" data-select-fakultas="{{ $fakKey }}">
                                <div
                                    class="prog__fak-media {{ $cardMediaSrc ? '' : 'is-placeholder' }} {{ $isFlagCover ? 'is-flag-cover' : '' }}">
                                    @if ($cardMediaSrc)
                                        <img src="{{ $cardMediaSrc }}"
                                            alt="{{ $isFlagCover ? 'Bendera ' . $fakName : $fakName }}" loading="lazy"
                                            data-onerror="placeholder">
                                    @endif

                                    <div class="prog__fak-fallback" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" width="38" height="38" fill="none"
                                            stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                            <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                        </svg>
                                    </div>

                                    <div class="prog__fak-overlay">
                                        @if ($fakCode)
                                            <span class="prog__fak-badge-code">{{ $fakCode }}</span>
                                        @else
                                            <span></span>
                                        @endif
                                        <span class="prog__fak-badge-count">{{ $prodis->count() }} Prodi</span>
                                    </div>
                                </div>

                                <div class="prog__fak-body">
                                    <h3 class="prog__fak-card-title">{{ $fakName }}</h3>

                                    <p class="prog__fak-card-desc">
                                        {{ $fakDesc ?: 'Jelajahi profil akademik dan pilihan program studi unggulan di lingkungan ' . $fakName . '.' }}
                                    </p>

                                    @if ($fakFlag && !$isFlagCover)
                                        <div class="prog__fak-flag-strip">
                                            <span class="prog__fak-flag-mini">
                                                <img src="{{ $fakFlag }}" alt="Bendera {{ $fakName }}"
                                                    loading="lazy">
                                            </span>
                                            <span class="prog__fak-flag-strip-text">Bendera Fakultas</span>
                                        </div>
                                    @endif

                                    <span class="prog__fak-card-cta">
                                        <span>Lihat Fakultas &amp; Prodi</span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="prog__empty-all rv">
                        <h3>Data fakultas belum tersedia</h3>
                        <p>Daftar fakultas dan program studi akan tampil setelah diisi melalui panel superadmin.</p>
                    </div>
                @endif
            </div>

            @foreach ($items as $idx => $fak)
                @php
                    $prodis = collect(data_get($fak, 'activeProdis', data_get($fak, 'prodis', [])));
                    $fakKey = trim((string) (data_get($fak, 'tandha') ?? (data_get($fak, 'id') ?? $idx)));
                    $fakImg = $resolveImage($fak);
                    $fakFlag = $resolveFlag($fak);
                    $fakFlagDesc = trim((string) (data_get($fak, 'bendera_katrangan') ?? ''));
                    $fakCode = data_get($fak, 'kodhe');
                    $fakName = data_get($fak, 'jeneng');
                    $fakDesc = data_get($fak, 'katrangan');
                    $isCurrentFak = $activeFakKey === $fakKey;
                @endphp

                <div class="prog__fak-view" data-fakultas-panel="{{ $fakKey }}"
                    @if (!$isCurrentFak) hidden @endif>
                    <div class="prog__nav-top">
                        <a href="/pendidikan/program-pendidikan" class="prog__back" data-back-fakultas>
                            <span aria-hidden="true">&larr;</span>
                            <span>Kembali ke Semua Fakultas</span>
                        </a>

                        <nav class="prog__crumb" aria-label="Breadcrumb">
                            <a href="/pendidikan/program-pendidikan" data-back-fakultas>Fakultas</a>
                            <span>/</span>
                            <span class="is-current">{{ $fakName }}</span>
                        </nav>
                    </div>

                    <div class="prog__fak-hero">
                        <div class="prog__fak-hero-info">
                            <div class="prog__fak-hero-meta">
                                @if ($fakCode)
                                    <span class="prog__code">{{ $fakCode }}</span>
                                @endif
                                <span class="prog__count">{{ $prodis->count() }} Program Studi</span>
                            </div>

                            <h2 class="prog__fak-hero-title">{{ $fakName }}</h2>

                            <div class="prog__fak-hero-desc">
                                @if ($fakDesc)
                                    @php
                                        $lines = collect(preg_split("/\r\n|\n|\r/", trim($fakDesc)))
                                            ->map(fn($l) => trim($l))
                                            ->filter();
                                    @endphp
                                    @foreach ($lines as $line)
                                        @if (preg_match('/^\d+\.\s*(.+)$/', $line, $m))
                                            <div class="prog__desc-item">
                                                <span class="prog__desc-num">{{ strtok($line, '.') }}</span>
                                                <span>{{ trim($m[1]) }}</span>
                                            </div>
                                        @else
                                            <p>{{ $line }}</p>
                                        @endif
                                    @endforeach
                                @else
                                    <p>{{ $fakName }} menyelenggarakan pendidikan tinggi yang berorientasi pada
                                        penguasaan kompetensi profesional, praktik berbasis kebutuhan industri, serta
                                        pengembangan keilmuan yang aplikatif.</p>
                                @endif
                            </div>
                        </div>

                        <div class="prog__fak-hero-side">
                            @if ($fakImg || !$fakFlag)
                                <div class="prog__fak-hero-media {{ $fakImg ? '' : 'is-placeholder' }}">
                                    @if ($fakImg)
                                        <img src="{{ $fakImg }}" alt="{{ $fakName }}"
                                            data-onerror="placeholder">
                                    @endif

                                    <div class="prog__fak-fallback" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" width="52" height="52" fill="none"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M22 10v6M2 10l10-5 10 5-10 5z" />
                                            <path d="M6 12v5c3 3 9 3 12 0v-5" />
                                        </svg>
                                    </div>
                                </div>
                            @endif

                            @if ($fakFlag)
                                <figure class="prog__fak-flag-card">
                                    <div class="prog__fak-flag-head">
                                        <span class="prog__fak-flag-label">
                                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z" />
                                                <line x1="4" y1="22" x2="4" y2="15" />
                                            </svg>
                                            <span>Bendera Fakultas</span>
                                        </span>

                                        <button type="button" class="prog__fak-flag-zoom" data-flag-open
                                            data-flag-src="{{ $fakFlag }}"
                                            data-flag-title="Bendera {{ $fakName }}"
                                            data-flag-sub="{{ $fakCode ? $fakCode . ' · ' . $fakName : $fakName }}"
                                            data-flag-desc="{{ $fakFlagDesc }}"
                                            aria-label="Perbesar bendera {{ $fakName }}">
                                            <svg viewBox="0 0 24 24" width="14" height="14" fill="none"
                                                stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                                stroke-linejoin="round" aria-hidden="true">
                                                <circle cx="11" cy="11" r="7" />
                                                <path d="M20 20l-3.5-3.5" />
                                                <path d="M11 8v6M8 11h6" />
                                            </svg>
                                            <span>Perbesar</span>
                                        </button>
                                    </div>

                                    <button type="button" class="prog__fak-flag-frame" data-flag-open
                                        data-flag-src="{{ $fakFlag }}"
                                        data-flag-title="Bendera {{ $fakName }}"
                                        data-flag-sub="{{ $fakCode ? $fakCode . ' · ' . $fakName : $fakName }}"
                                        data-flag-desc="{{ $fakFlagDesc }}"
                                        aria-label="Lihat bendera {{ $fakName }} ukuran penuh">
                                        <img src="{{ $fakFlag }}" alt="Bendera {{ $fakName }}"
                                            loading="lazy">
                                        <span class="prog__fak-flag-sheen" aria-hidden="true"></span>
                                    </button>

                                    <figcaption class="prog__fak-flag-caption">
                                        <strong>Bendera {{ $fakName }}</strong>
                                        @if ($fakFlagDesc !== '')
                                            <span>{{ $fakFlagDesc }}</span>
                                        @endif
                                    </figcaption>
                                </figure>
                            @endif

                            @if ($prodis->isNotEmpty())
                                <div class="prog__fak-quick">
                                    <span class="prog__fak-quick-label">Program Studi Tersedia</span>
                                    <ul class="prog__fak-quick-list">
                                        @foreach ($prodis as $pItem)
                                            <li>
                                                <a href="#{{ data_get($pItem, 'tandha') ?? data_get($pItem, 'id') }}">
                                                    @if (data_get($pItem, 'undhak'))
                                                        <b>{{ data_get($pItem, 'undhak') }}</b>
                                                    @endif
                                                    <span>{{ data_get($pItem, 'jeneng') }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="prog__prodi-section">
                        <div class="prog__prodi-head">
                            <div>
                                <p class="prog__eyebrow">Akademik</p>
                                <h3>Pilihan Program Studi</h3>
                            </div>
                            <p class="prog__prodi-sub">Pilih program studi di bawah ini untuk melihat detail kurikulum,
                                gelar lulusan, dan informasi lengkapnya.</p>
                        </div>

                        @if ($prodis->isNotEmpty())
                            <div class="prog__grid">
                                @foreach ($prodis as $prodi)
                                    @php
                                        $status = data_get($prodi, 'akreditasi.status_akred');
                                        $gelar = data_get($prodi, 'gelar');
                                        $slug = data_get($prodi, 'tandha') ?? data_get($prodi, 'id');
                                        $prodiCardImg = $resolveImage($prodi);
                                        $prodiName = data_get($prodi, 'jeneng');
                                    @endphp

                                    <a href="/pendidikan/program-pendidikan/{{ $slug }}" class="prog__card"
                                        id="{{ $slug }}">
                                        <div class="prog__card-media {{ $prodiCardImg ? '' : 'is-placeholder' }}">
                                            @if ($prodiCardImg)
                                                <img src="{{ $prodiCardImg }}" alt="{{ $prodiName }}"
                                                    loading="lazy" data-onerror="placeholder">
                                            @endif

                                            <div class="prog__card-fallback" aria-hidden="true">
                                                <svg viewBox="0 0 24 24" width="34" height="34"
                                                    fill="none" stroke="currentColor" stroke-width="1.6"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                                </svg>
                                            </div>

                                            <div class="prog__card-overlay">
                                                @if (data_get($prodi, 'undhak'))
                                                    <span
                                                        class="prog__jenjang">{{ data_get($prodi, 'undhak') }}</span>
                                                @else
                                                    <span></span>
                                                @endif

                                                @if ($status)
                                                    <span class="prog__akred">Akreditasi {{ $status }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="prog__card-body">
                                            @if ($gelar)
                                                <div class="prog__card-top">
                                                    <span class="prog__gelar">Gelar: {{ $gelar }}</span>
                                                </div>
                                            @endif

                                            <h4 class="prog__prodi">{{ $prodiName }}</h4>

                                            @if (data_get($prodi, 'katrangan'))
                                                <p class="prog__prodi-desc">{{ data_get($prodi, 'katrangan') }}</p>
                                            @else
                                                <p class="prog__prodi-desc">Lihat profil lengkap, kompetensi lulusan,
                                                    dan informasi akademik program studi {{ $prodiName }}.</p>
                                            @endif

                                            {{-- <div class="prog__card-foot">
                                                <span>Lihat Detail Program Studi</span>
                                                <span class="prog__card-arrow" aria-hidden="true">&rarr;</span>
                                            </div> --}}
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="prog__empty">Belum ada program studi aktif pada fakultas ini.</p>
                        @endif
                    </div>
                </div>
            @endforeach
        @endif

    </div>
</section>

@if ($hasAnyFlag)
    <div id="prog-flag-modal" class="prog-flag-modal" role="dialog" aria-modal="true"
        aria-labelledby="prog-flag-modal-title" aria-hidden="true" hidden>
        <div class="prog-flag-modal__dialog">
            <button type="button" class="prog-flag-modal__close" data-flag-close
                aria-label="Tutup pratinjau bendera">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                    stroke-width="2.2" stroke-linecap="round">
                    <path d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>

            <div class="prog-flag-modal__stage">
                <img id="prog-flag-modal-img" src="" alt="">
            </div>

            <div class="prog-flag-modal__info">
                <span class="prog-flag-modal__eyebrow">Bendera Fakultas</span>
                <h3 class="prog-flag-modal__title" id="prog-flag-modal-title"></h3>
                <p class="prog-flag-modal__sub" id="prog-flag-modal-sub" hidden></p>
                <p class="prog-flag-modal__desc" id="prog-flag-modal-desc" hidden></p>
            </div>
        </div>
    </div>
@endif

@push('js')
    @if ((!$selectedProdi && $items->isNotEmpty()) || $hasAnyFlag)
        @php($progNonce = request()->attributes->get('csp_nonce'))
        <script @if ($progNonce) nonce="{{ $progNonce }}" @endif>
            (() => {
                const root = document.getElementById('prog-root');
                if (!root) return;

                const listView = document.getElementById('prog-fakultas-list');
                const panels = [...root.querySelectorAll('[data-fakultas-panel]')];

                if (listView && panels.length) {
                    const scrollToTop = () => {
                        const nav = document.getElementById('nav');
                        const offset = (nav ? nav.offsetHeight : 74) + 20;
                        const top = root.getBoundingClientRect().top + window.scrollY - offset;
                        window.scrollTo({
                            top: Math.max(0, top),
                            behavior: 'smooth',
                        });
                    };

                    const showFakultas = (key, push = true, shouldScroll = true) => {
                        const cleanKey = key ? String(key).trim() : '';
                        const targetPanel = cleanKey ?
                            panels.find((p) => (p.dataset.fakultasPanel || '').trim() === cleanKey) :
                            null;

                        if (targetPanel) {
                            listView.hidden = true;
                            panels.forEach((p) => {
                                p.hidden = p !== targetPanel;
                            });

                            if (push) {
                                const url = new URL(window.location.href);
                                url.searchParams.set('fakultas', cleanKey);
                                window.history.pushState({
                                    fakultas: cleanKey,
                                }, '', url);
                            }
                        } else {
                            panels.forEach((p) => {
                                p.hidden = true;
                            });
                            listView.hidden = false;

                            if (push) {
                                const url = new URL(window.location.href);
                                url.searchParams.delete('fakultas');
                                window.history.pushState({
                                    fakultas: null,
                                }, '', url);
                            }
                        }

                        if (shouldScroll) scrollToTop();
                    };

                    root.addEventListener('click', (e) => {
                        const fakCard = e.target.closest('[data-select-fakultas]');
                        if (fakCard && !e.ctrlKey && !e.metaKey && !e.shiftKey && !e.altKey && e.button === 0) {
                            e.preventDefault();
                            showFakultas(fakCard.dataset.selectFakultas, true, true);
                            return;
                        }

                        const backBtn = e.target.closest('[data-back-fakultas]');
                        if (backBtn && !e.ctrlKey && !e.metaKey && !e.shiftKey && !e.altKey && e.button === 0) {
                            e.preventDefault();
                            showFakultas(null, true, true);
                        }
                    });

                    window.addEventListener('popstate', () => {
                        const key = new URLSearchParams(window.location.search).get('fakultas');
                        showFakultas(key, false, false);
                    });
                }

                root.addEventListener(
                    'error',
                    (e) => {
                        const img = e.target;
                        if (!img || img.tagName !== 'IMG') return;

                        const flagCard = img.closest('.prog__fak-flag-card');
                        if (flagCard) {
                            flagCard.remove();
                            return;
                        }

                        const flagStrip = img.closest('.prog__fak-flag-strip');
                        if (flagStrip) {
                            flagStrip.remove();
                            return;
                        }

                        const pillFlag = img.closest('.prog__pill-flag');
                        if (pillFlag) {
                            pillFlag.remove();
                        }
                    },
                    true,
                );

                const flagModal = document.getElementById('prog-flag-modal');
                if (!flagModal) return;

                const flagImg = document.getElementById('prog-flag-modal-img');
                const flagTitle = document.getElementById('prog-flag-modal-title');
                const flagSub = document.getElementById('prog-flag-modal-sub');
                const flagDesc = document.getElementById('prog-flag-modal-desc');
                const closeBtn = flagModal.querySelector('[data-flag-close]');
                let lastTrigger = null;

                const closeFlagModal = () => {
                    flagModal.classList.remove('is-open');
                    flagModal.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('prog-modal-open');

                    setTimeout(() => {
                        if (!flagModal.classList.contains('is-open')) {
                            flagModal.hidden = true;
                        }
                    }, 200);

                    lastTrigger?.focus?.({
                        preventScroll: true,
                    });
                };

                const openFlagModal = (trigger) => {
                    const src = (trigger.dataset.flagSrc || '').trim();
                    if (!src) return;

                    const title = (trigger.dataset.flagTitle || 'Bendera Fakultas').trim();
                    const sub = (trigger.dataset.flagSub || '').trim();
                    const desc = (trigger.dataset.flagDesc || '').trim();

                    lastTrigger = trigger;

                    if (flagImg) {
                        flagImg.alt = title;
                        flagImg.src = src;
                    }
                    if (flagTitle) flagTitle.textContent = title;
                    if (flagSub) {
                        flagSub.textContent = sub;
                        flagSub.hidden = sub === '' || sub === title.replace(/^Bendera\s+/i, '');
                    }
                    if (flagDesc) {
                        flagDesc.textContent = desc;
                        flagDesc.hidden = desc === '';
                    }

                    flagModal.hidden = false;
                    flagModal.setAttribute('aria-hidden', 'false');
                    requestAnimationFrame(() => flagModal.classList.add('is-open'));
                    document.body.classList.add('prog-modal-open');
                    closeBtn?.focus({
                        preventScroll: true,
                    });
                };

                flagImg?.addEventListener('error', () => closeFlagModal());

                root.addEventListener('click', (e) => {
                    const trigger = e.target.closest('[data-flag-open]');
                    if (!trigger) return;
                    e.preventDefault();
                    openFlagModal(trigger);
                });

                flagModal.addEventListener('click', (e) => {
                    if (e.target === flagModal || e.target.closest('[data-flag-close]')) {
                        closeFlagModal();
                    }
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && flagModal.classList.contains('is-open')) {
                        closeFlagModal();
                    }
                });
            })();
        </script>
    @endif
@endpush
