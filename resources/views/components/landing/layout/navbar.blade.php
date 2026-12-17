@props(['site' => config('landing.site'), 'landingMenus' => null, 'landingFakultas' => null])

@php
    $menuService = app(\App\Services\Landing\MenuService::class);
    $navMenus = $landingMenus ?? $menuService->navigation();
    $navFakultas = $landingFakultas ?? $menuService->getNavFakultas();
@endphp

<header class="nav" id="nav">
    <div class="wrap nav-in">
        <a class="brand" href="/">
            <img src="{{ asset('landing/assets/img/logo.webp') }}" alt="{{ $site['nama'] }}" width="46"
                height="46" />
            <span>
                <b>{{ $site['nama'] }}</b>
                <small>{{ $site['kota'] }}</small>
            </span>
        </a>

        <div class="nav-backdrop" id="nav-backdrop" aria-hidden="true"></div>

        <nav class="menu" id="menu" aria-label="Menu utama">
            <div class="menu-head">
                <a class="menu-brand" href="/">
                    <img src="{{ asset('landing/assets/img/logo.webp') }}" alt="" width="38"
                        height="38" />
                    <span>
                        <b>{{ $site['nama'] }}</b>
                        <small>{{ $site['kota'] }}</small>
                    </span>
                </a>
                <button class="menu-close" id="menu-close" type="button" aria-label="Tutup menu">
                    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor"
                        stroke-width="2.2" stroke-linecap="round">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <div class="menu-body" id="menu-body">
                @foreach ($navMenus as $m)
                    @php
                        $slug = $m->tandha;
                        $subs = $m->activeSubmenus ?? collect();
                        $rawHref = trim((string) ($m->rute ?? ''));
                        $isExternal = str_starts_with($rawHref, 'http://') || str_starts_with($rawHref, 'https://');
                    @endphp

                    @if ($subs->isEmpty() && $isExternal)
                        <a href="{{ $rawHref }}" class="nav-link" target="_blank" rel="noopener noreferrer">
                            <span>{{ $m->judhul }}</span>
                            <svg class="nav-ext" viewBox="0 0 24 24" width="14" height="14" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                                <path d="M7 17L17 7M9 7h8v8" />
                            </svg>
                        </a>
                        @continue
                    @endif

                    @if ($subs->isEmpty())
                        @php
                            $internalHref =
                                $rawHref !== '' && !str_contains($rawHref, '.')
                                    ? $rawHref
                                    : ($slug === 'beranda'
                                        ? '/'
                                        : "/{$slug}");
                            $trimmedPath = trim(parse_url($internalHref, PHP_URL_PATH) ?? '', '/');
                            $isInternalActive =
                                $trimmedPath === ''
                                    ? request()->is('/')
                                    : request()->is($trimmedPath) || request()->is("$trimmedPath/*");
                        @endphp
                        <a href="{{ $internalHref }}" @class(['nav-link', 'active' => $isInternalActive])>
                            <span>{{ $m->judhul }}</span>
                        </a>
                        @continue
                    @endif

                    @php
                        $hasProgramSub =
                            $slug === 'pendidikan' && $subs->contains(fn($s) => $s->tandha === 'program-pendidikan');
                        $useFakultasMega = $hasProgramSub && $navFakultas->isNotEmpty();
                        $programSub = $hasProgramSub ? $subs->firstWhere('tandha', 'program-pendidikan') : null;
                        $programSubSlug = $programSub->tandha ?? 'program-pendidikan';
                        $hasCustomProgramRoute =
                            $programSub && filled($programSub->rute) && str_starts_with($programSub->rute, '/');

                        $programBaseUrl = $hasCustomProgramRoute
                            ? rtrim($programSub->rute, '/')
                            : route('landing.page', ['menu' => $slug, 'sub' => $programSubSlug], false);
                        $programBasePath = trim(parse_url($programBaseUrl, PHP_URL_PATH) ?? '', '/');
                        $isProgramIndex = $programBasePath !== '' && request()->is($programBasePath);
                        $currentQueryFak = trim((string) request()->query('fakultas', ''));

                        $otherSubs = $useFakultasMega
                            ? $subs->reject(fn($s) => $s->tandha === 'program-pendidikan')
                            : $subs;
                    @endphp

                    <div @class([
                        'dd',
                        'dd--nested' => $useFakultasMega,
                        'active' => request()->is("$slug/*"),
                    ])>
                        <button type="button" class="dd-toggle" aria-expanded="false">
                            <span>{{ $m->judhul }}</span>
                            <i class="dd-caret" aria-hidden="true"></i>
                        </button>

                        <div @class(['dd-p', 'dd-p--fakultas' => $useFakultasMega])>
                            @if ($useFakultasMega)
                                @foreach ($navFakultas as $fak)
                                    @php
                                        $prodis = $fak->prodis ?? collect();
                                        $fakKey = trim(
                                            (string) (filled($fak->tandha ?? null) ? $fak->tandha : $fak->id),
                                        );
                                        $fakHref = $programBaseUrl . '?fakultas=' . urlencode($fakKey);

                                        $isFakActive =
                                            ($isProgramIndex && $currentQueryFak === $fakKey) ||
                                            $prodis->contains(function ($p) use ($programBasePath) {
                                                $pSlug = trim(
                                                    (string) (filled($p->tandha ?? null) ? $p->tandha : $p->id),
                                                );
                                                return $programBasePath !== '' &&
                                                    request()->is($programBasePath . '/' . $pSlug);
                                            });
                                    @endphp

                                    @if ($prodis->isEmpty())
                                        <a href="{{ $fakHref }}" @class(['dd-item', 'active' => $isFakActive])>
                                            {{ $fak->jeneng }}
                                        </a>
                                    @else
                                        <div @class(['dd-sub', 'active' => $isFakActive])>
                                            <a href="{{ $fakHref }}" class="dd-sub-toggle" aria-expanded="false">
                                                <span>{{ $fak->jeneng }}</span>
                                                <i class="dd-sub-caret" aria-hidden="true"></i>
                                            </a>

                                            <div class="dd-sub-p">
                                                {{-- Link bantu untuk mobile/tablet (karena tap pada Fakultas membuka accordion) --}}
                                                <a href="{{ $fakHref }}" @class([
                                                    'dd-prodi-link',
                                                    'dd-prodi-link--fak',
                                                    'active' => $isProgramIndex && $currentQueryFak === $fakKey,
                                                ])>
                                                    <span>Lihat {{ $fak->jeneng }}</span>
                                                    <span aria-hidden="true">&rarr;</span>
                                                </a>

                                                @foreach ($prodis as $prodi)
                                                    @php
                                                        $prodiSlug = trim(
                                                            (string) (filled($prodi->tandha ?? null)
                                                                ? $prodi->tandha
                                                                : $prodi->id),
                                                        );
                                                        $prodiHref = $hasCustomProgramRoute
                                                            ? $programBaseUrl . '/' . rawurlencode($prodiSlug)
                                                            : route(
                                                                'landing.prodi',
                                                                [
                                                                    'menu' => $slug,
                                                                    'sub' => $programSubSlug,
                                                                    'prodi' => $prodiSlug,
                                                                ],
                                                                false,
                                                            );
                                                        $isProdiActive =
                                                            $programBasePath !== '' &&
                                                            request()->is($programBasePath . '/' . $prodiSlug);
                                                    @endphp
                                                    <a href="{{ $prodiHref }}" @class(['dd-prodi-link', 'active' => $isProdiActive])>
                                                        @if (filled($prodi->undhak))
                                                            <span class="dd-prodi-jenjang">{{ $prodi->undhak }}</span>
                                                        @endif
                                                        <span class="dd-prodi-nama">{{ $prodi->jeneng }}</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                @endforeach

                                <div class="dd-sep" aria-hidden="true"></div>
                                <a href="{{ $programBaseUrl }}" @class([
                                    'dd-item',
                                    'dd-item--all',
                                    'active' => $isProgramIndex && $currentQueryFak === '',
                                ])>
                                    <span>Semua Fakultas &amp; Prodi</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif

                            @if ($useFakultasMega && $otherSubs->isNotEmpty())
                                <div class="dd-sep" aria-hidden="true"></div>
                            @endif

                            @foreach ($otherSubs as $sub)
                                @php
                                    $subHref =
                                        filled($sub->rute) && str_starts_with($sub->rute, '/')
                                            ? $sub->rute
                                            : "/{$slug}/{$sub->tandha}";
                                @endphp
                                <a href="{{ $subHref }}" @class(['dd-item', 'active' => request()->is(ltrim($subHref, '/'))])>
                                    {{ $sub->judhul }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="menu-foot">
                @if (!empty($site['portal']))
                    <div class="menu-portal">
                        <span class="menu-portal-lbl">Akses Portal Cepat</span>
                        <div class="menu-portal-grid">
                            @foreach ($site['portal'] as $p)
                                <a href="{{ $p[1] }}">{{ $p[0] }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (!empty($site['hotline']))
                    <a class="menu-hotline" href="tel:{{ preg_replace('/[^0-9+]/', '', $site['hotline']) }}">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <span>Hotline: <strong>{{ $site['hotline'] }}</strong></span>
                    </a>
                @endif
            </div>
        </nav>

        <div class="nav-actions">
            <form class="srch" id="srch" action="{{ route('landing.search') }}"
                data-suggest-url="{{ route('landing.search.suggest') }}" method="get" role="search">
                <input id="q" name="q" type="search" enterkeyhint="search"
                    placeholder="Cari prodi, berita, beasiswa, layanan…" aria-label="Cari di seluruh situs"
                    aria-autocomplete="list" aria-controls="srch-results" autocomplete="off" minlength="2"
                    maxlength="60" required value="{{ request('q') }}">
                <button class="srch-b" id="srch-b" type="button" aria-label="Buka pencarian"
                    aria-expanded="false" aria-controls="q">
                    <svg class="i-s" viewBox="0 0 24 24" width="19" height="19" fill="none"
                        stroke="currentColor" stroke-width="2.1" stroke-linecap="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="M20 20l-3.5-3.5" />
                    </svg>
                    <svg class="i-x" viewBox="0 0 24 24" width="19" height="19" fill="none"
                        stroke="currentColor" stroke-width="2.1" stroke-linecap="round">
                        <path d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>

                <div class="srch-dd" id="srch-results" role="listbox" aria-label="Hasil pencarian cepat" hidden>
                </div>
            </form>

            <button class="burger" id="burger" type="button" aria-label="Buka menu" aria-expanded="false"
                aria-controls="menu">
                <i class="burger-bar" aria-hidden="true"></i>
                <i class="burger-bar" aria-hidden="true"></i>
                <i class="burger-bar" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</header>
