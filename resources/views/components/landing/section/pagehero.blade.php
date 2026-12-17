@props(['menu', 'page', 'prodi' => null])

@php
    $resolvedProdi = $prodi;
    $parentFak = null;

    $menuSlug = request()->route('menu');
    $subSlug = request()->route('sub');
    $prodiSlug = trim((string) request()->route('prodi', ''), '/');

    $shouldResolveProdi =
        $resolvedProdi !== null ||
        (request()->routeIs('landing.prodi') && $subSlug === 'program-pendidikan' && $prodiSlug !== '');

    if ($shouldResolveProdi) {
        $navFakultas = app(\App\Services\Landing\MenuService::class)->getNavFakultas();

        foreach ($navFakultas as $fakItem) {
            $fakProdis = collect($fakItem->prodis ?? []);

            if ($resolvedProdi !== null) {
                $selFakId = data_get($resolvedProdi, 'fakultas_id');
                $selProdiId = data_get($resolvedProdi, 'id');
                $isMatch =
                    ($selFakId !== null && (string) data_get($fakItem, 'id') === (string) $selFakId) ||
                    $fakProdis->contains(fn($p) => (string) data_get($p, 'id') === (string) $selProdiId);

                if ($isMatch) {
                    $parentFak = $fakItem;
                    break;
                }
            } else {
                $found = $fakProdis->first(function ($p) use ($prodiSlug) {
                    $key = trim((string) (filled($p->tandha ?? null) ? $p->tandha : $p->id));
                    return $key === $prodiSlug;
                });

                if ($found) {
                    $resolvedProdi = $found;
                    $parentFak = $fakItem;
                    break;
                }
            }
        }
    }

    $isProdiDetail = $resolvedProdi !== null;

    if ($isProdiDetail) {
        $prodiName = trim((string) data_get($resolvedProdi, 'jeneng', ''));
        $prodiJenjang = trim((string) data_get($resolvedProdi, 'undhak', ''));
        $isProfesi =
            str_starts_with(mb_strtolower($prodiName), 'pendidikan profesi') || mb_strtolower($prodiJenjang) === 'bdn';

        $heroTitle =
            $prodiJenjang !== '' &&
            !$isProfesi &&
            !str_starts_with(mb_strtolower($prodiName), mb_strtolower($prodiJenjang))
                ? "{$prodiJenjang} {$prodiName}"
                : $prodiName;

        $fakName = trim((string) (data_get($parentFak, 'jeneng') ?? data_get($resolvedProdi, 'fakultas_jeneng', '')));
        $fakKey = trim(
            (string) (filled(data_get($parentFak, 'tandha'))
                ? data_get($parentFak, 'tandha')
                : data_get($parentFak, 'id', '')),
        );

        $programBaseUrl = route(
            'landing.page',
            ['menu' => $menuSlug ?: 'pendidikan', 'sub' => $subSlug ?: 'program-pendidikan'],
            false,
        );
        $fakUrl = $fakKey !== '' ? $programBaseUrl . '?fakultas=' . urlencode($fakKey) : $programBaseUrl;

        $heroKick = $isProfesi ? 'Program Profesi' : 'Program Studi';
        $heroLead = $fakName !== '' ? $fakName : $page['sub'] ?? '';
    } else {
        $heroTitle = $page['t'] ?? '';
        $heroKick = $menu;
        $heroLead = $page['sub'] ?? '';
    }
@endphp

<section class="phero">
    <div class="phero-bg" aria-hidden="true">
        <img src="{{ asset('landing/assets/img/lokasi/lokasi-fix.webp') }}" alt="" width="1920" height="600"
            loading="eager" decoding="async">
        <div class="phero-overlay"></div>
    </div>

    <div class="wrap phero-content">
        <nav class="crumb" aria-label="Breadcrumb">
            <a href="/">Beranda</a>
            <span class="crumb-sep" aria-hidden="true">/</span>
            <span>{{ $menu }}</span>
            @if ($isProdiDetail)
                <span class="crumb-sep" aria-hidden="true">/</span>
                <a href="{{ $fakUrl }}">{{ $fakName !== '' ? $fakName : 'Fakultas' }}</a>
                <span class="crumb-sep" aria-hidden="true">/</span>
                <span aria-current="page">{{ $heroTitle }}</span>
            @else
                <span class="crumb-sep" aria-hidden="true">/</span>
                <span aria-current="page">{{ $heroTitle }}</span>
            @endif
        </nav>

        <p class="kick">{{ $heroKick }}</p>
        <h1>{{ $heroTitle }}</h1>
        <p class="lead">{{ $heroLead }}</p>
    </div>
</section>
