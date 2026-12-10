@php
    $periods = config('analytics.periods', []);
    $currentPeriodCfg = $periods[$period] ?? ['label' => ucfirst($period), 'bucket' => 'periode'];
    $quickExitThreshold = (int) config('analytics.quick_exit_seconds', 10);

    $summary = $data['summary'] ?? null;
    $totalViews = (int) ($summary->views ?? 0);
    $uniqueVisitors = (int) ($summary->visitors ?? 0);
    $avgDurationSec = (int) ($summary->avg_duration ?? 0);
    $quickExitPct = (float) ($summary->quick_exit ?? 0);

    $topRows = $data['top'] ?? collect();
    $seriesRows = $data['series'] ?? collect();
    $deviceRows = $data['devices'] ?? collect();
    $sourceRows = $data['sources'] ?? collect();

    $formatDuration = static function (?int $seconds): string {
        $sec = max(0, (int) ($seconds ?? 0));
        if ($sec < 60) {
            return $sec . ' dtk';
        }
        $menit = intdiv($sec, 60);
        $sisaDetik = $sec % 60;
        if ($menit < 60) {
            return $menit . ' mnt ' . $sisaDetik . ' dtk';
        }
        $jam = intdiv($menit, 60);
        $sisaMenit = $menit % 60;
        return $jam . ' jam ' . $sisaMenit . ' mnt';
    };

    // Ubah path URL teknis menjadi nama halaman yang mudah dibaca manusia
    $formatPageTitle = static function (?string $path, ?string $menu = null, ?string $submenu = null): string {
        $cleanPath = trim((string) $path);
        if ($cleanPath === '' || $cleanPath === '/') {
            return 'Beranda Utama (Landing Page)';
        }

        $segments = array_values(array_filter(explode('/', trim($cleanPath, '/'))));
        if ($segments === []) {
            return 'Beranda Utama (Landing Page)';
        }

        $readable = array_map(static fn(string $seg): string => ucwords(str_replace(['-', '_'], ' ', $seg)), $segments);

        return implode(' › ', $readable);
    };

    $totalDeviceViews = max(1, (int) $deviceRows->sum('views'));
    $totalSourceViews = max(1, (int) $sourceRows->sum('views'));
    $topMenuHighlight = $topRows->first();
    $longestStayHighlight = $topRows->sortByDesc('avg_duration')->first();
    $distinctMenus = $topRows->pluck('menu')->filter()->unique()->values();

    $chartPoints = $seriesRows
        ->map(
            static fn($pt) => [
                'bucket' => (string) ($pt->bucket ?? ''),
                'views' => (int) ($pt->views ?? 0),
                'visitors' => (int) ($pt->visitors ?? 0),
            ],
        )
        ->values();
@endphp

<x-dashboard.layout.app title="Report & Insight" page-title="Report & Insight">
    <div class="rpt-wrap">
        <div class="card rpt-card">
            <div class="rpt-header">
                <div>
                    <span class="rpt-eyebrow">ANALITIK LANDING PAGE</span>
                    <h2>Report & Insight Kunjungan</h2>
                    <p>
                        Pantau kunjungan per menu/submenu, pengunjung unik, lama kunjungan aktif, dan quick exit untuk
                        rentang <strong>{{ $currentPeriodCfg['label'] }}</strong>.
                    </p>
                </div>

                <div class="rpt-header__actions">
                    <span class="rpt-chip" title="Pengelompokan data grafik">
                        <span class="rpt-chip__dot"></span>
                        Interval: {{ strtoupper((string) ($currentPeriodCfg['bucket'] ?? 'periode')) }}
                    </span>
                    <a href="{{ route('superadmin.report.export', ['period' => $period]) }}"
                        class="btn gh rpt-export-btn" download>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <path d="M7 10l5 5 5-5" />
                            <path d="M12 15V3" />
                        </svg>
                        <span>Export CSV</span>
                    </a>
                </div>
            </div>

            <div class="rpt-periods" role="navigation" aria-label="Pilih jangka waktu report">
                @foreach ($periods as $key => $cfg)
                    <a href="{{ route('superadmin.report.index', ['period' => $key]) }}"
                        class="btn rpt-period-btn {{ $period === $key ? 'is-current' : 'gh' }}"
                        @if ($period === $key) aria-current="page" @endif>
                        {{ $cfg['label'] }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="rpt-kpis">
            <div class="card rpt-kpi">
                <div class="rpt-kpi__top">
                    <span class="rpt-eyebrow">TOTAL PAGE VIEWS</span>
                    <span class="rpt-kpi__tag">Kunjungan</span>
                </div>
                <div class="rpt-kpi__value">{{ number_format($totalViews) }}</div>
                <p class="rpt-kpi__sub">Akumulasi seluruh menu & submenu</p>
            </div>

            <div class="card rpt-kpi">
                <div class="rpt-kpi__top">
                    <span class="rpt-eyebrow">UNIQUE VISITORS</span>
                    <span class="rpt-kpi__tag">Pengunjung</span>
                </div>
                <div class="rpt-kpi__value">{{ number_format($uniqueVisitors) }}</div>
                <p class="rpt-kpi__sub">Pengunjung unik teridentifikasi</p>
            </div>

            <div class="card rpt-kpi">
                <div class="rpt-kpi__top">
                    <span class="rpt-eyebrow">RATA-RATA DURASI AKTIF</span>
                    <span class="rpt-kpi__tag is-ok">Engagement</span>
                </div>
                <div class="rpt-kpi__value">{{ $formatDuration($avgDurationSec) }}</div>
                <p class="rpt-kpi__sub">Durasi aktif saat tab terbuka</p>
            </div>

            <div class="card rpt-kpi">
                <div class="rpt-kpi__top">
                    <span class="rpt-eyebrow">QUICK EXIT (&lt; {{ $quickExitThreshold }}D)</span>
                    <span class="rpt-kpi__tag is-warn">Keluar Cepat</span>
                </div>
                <div class="rpt-kpi__value">{{ number_format($quickExitPct, 1) }}%</div>
                <p class="rpt-kpi__sub">Kunjungan di bawah {{ $quickExitThreshold }} detik</p>
            </div>
        </div>

        @if ($topMenuHighlight || $longestStayHighlight)
            <div class="rpt-highlights">
                @if ($topMenuHighlight)
                    @php
                        $topPageTitle = $formatPageTitle(
                            $topMenuHighlight->path,
                            $topMenuHighlight->menu,
                            $topMenuHighlight->submenu,
                        );
                        $topSharePct =
                            $totalViews > 0 ? round(((int) $topMenuHighlight->views / $totalViews) * 100, 1) : 0;
                    @endphp
                    <div class="rpt-highlight">
                        <div class="rpt-highlight__head">
                            <span class="rpt-eyebrow">HALAMAN TERPOPULER</span>
                            <span class="rpt-highlight__pill">{{ ucfirst((string) $topMenuHighlight->menu) }}</span>
                        </div>
                        <div class="rpt-highlight__title">{{ $topPageTitle }}</div>
                        <div class="rpt-highlight__route">
                            <span>URL: <code>{{ $topMenuHighlight->path }}</code></span>
                            <span>•</span>
                            <span>{{ $topSharePct }}% dari total kunjungan</span>
                        </div>
                        <p class="rpt-highlight__desc">
                            Mencatat <strong>{{ number_format((int) $topMenuHighlight->views) }} kali
                                kunjungan</strong>
                            oleh <strong>{{ number_format((int) $topMenuHighlight->visitors) }} pengunjung
                                unik</strong>
                            pada periode {{ strtolower((string) $currentPeriodCfg['label']) }}.
                        </p>
                    </div>
                @endif

                @if ($longestStayHighlight)
                    @php
                        $longestPageTitle = $formatPageTitle(
                            $longestStayHighlight->path,
                            $longestStayHighlight->menu,
                            $longestStayHighlight->submenu,
                        );
                        $longestAvgSec = (int) ($longestStayHighlight->avg_duration ?? 0);
                        $longestExitPct = number_format((float) ($longestStayHighlight->quick_exit ?? 0), 1);
                    @endphp
                    <div class="rpt-highlight">
                        <div class="rpt-highlight__head">
                            <span class="rpt-eyebrow">DURASI RATA-RATA TERLAMA</span>
                            <span
                                class="rpt-highlight__pill is-ok">{{ ucfirst((string) $longestStayHighlight->menu) }}</span>
                        </div>
                        <div class="rpt-highlight__title">{{ $longestPageTitle }}</div>
                        <div class="rpt-highlight__route">
                            <span>URL: <code>{{ $longestStayHighlight->path }}</code></span>
                            <span>•</span>
                            <span>Quick Exit {{ $longestExitPct }}%</span>
                        </div>
                        <p class="rpt-highlight__desc">
                            Pengunjung bertahan rata-rata <strong>{{ $formatDuration($longestAvgSec) }}</strong>
                            per sesi aktif (dibanding rata-rata situs {{ $formatDuration($avgDurationSec) }}).
                        </p>
                    </div>
                @endif
            </div>
        @endif

        <div class="rpt-layout">
            <div class="rpt-main">
                <div class="card rpt-card">
                    <div class="ch2 rpt-chart-head">
                        <div>
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <h2 style="margin: 0;">Tren Kunjungan
                                    ({{ ucfirst($currentPeriodCfg['bucket'] ?? 'periode') }})</h2>
                                <span class="rpt-dummy-badge" id="rptDummyBadge" hidden>Preview Data Dummy</span>
                            </div>
                            <p class="rpt-muted" style="margin: 4px 0 0;">
                                Pilih metrik atau tipe grafik, lalu arahkan kursor ke grafik untuk melihat rincian tiap
                                titik waktu.
                            </p>
                        </div>

                        <div class="rpt-chart-controls">
                            <div class="rpt-seg" role="group" aria-label="Pilih metrik grafik">
                                <button type="button" class="rpt-seg__btn is-active" data-metric="views"
                                    aria-pressed="true">Page Views</button>
                                <button type="button" class="rpt-seg__btn" data-metric="visitors"
                                    aria-pressed="false">Unique Visitors</button>
                            </div>

                            <div class="rpt-seg" role="group" aria-label="Pilih jenis grafik">
                                <button type="button" class="rpt-type__btn is-active" data-chart-type="area"
                                    aria-pressed="true" title="Grafik Garis & Area">Garis</button>
                                <button type="button" class="rpt-type__btn" data-chart-type="bar" aria-pressed="false"
                                    title="Grafik Batang">Batang</button>
                            </div>
                        </div>
                    </div>

                    <div class="rpt-chart-meta" id="rptChartMeta">
                        <div class="rpt-chart-meta__item">
                            <span>Total Periode</span>
                            <strong id="rptMetaTotal">0</strong>
                        </div>
                        <div class="rpt-chart-meta__item">
                            <span>Rata-rata / Titik</span>
                            <strong id="rptMetaAvg">0</strong>
                        </div>
                        <div class="rpt-chart-meta__item">
                            <span>Puncak Tertinggi</span>
                            <strong id="rptMetaPeak">—</strong>
                        </div>
                    </div>

                    <div class="rpt-chart-box" id="rptTrendChartBox" data-period="{{ $period }}"
                        data-points='@json($chartPoints)'>
                        <div class="rpt-tooltip" id="rptTrendTooltip" hidden></div>
                        <svg id="rptTrendSvg" class="rpt-svg" viewBox="0 0 760 270" role="img"
                            aria-label="Grafik tren kunjungan"></svg>
                    </div>
                </div>

                <div class="card rpt-card">
                    <div class="ch2">
                        <h2 style="margin: 0;">Kunjungan per Menu & Submenu</h2>
                        <span class="rpt-badge" id="rptVisibleCount">{{ $topRows->count() }} halaman</span>
                    </div>

                    @if ($topRows->isEmpty())
                        <div class="rpt-empty">
                            <p class="rpt-empty__title">Belum ada data kunjungan</p>
                            <p class="rpt-empty__desc">
                                Data kunjungan akan tercatat otomatis saat pengunjung membuka menu atau submenu di
                                landing page.
                            </p>
                        </div>
                    @else
                        <div class="rpt-table-toolbar">
                            <div class="rpt-search-wrap">
                                <input type="search" id="rptTableSearch" class="rpt-input"
                                    placeholder="Cari halaman, menu, atau path (contoh: Beranda, /profil/sejarah)…"
                                    autocomplete="off">
                            </div>
                            <select id="rptMenuFilter" class="rpt-select" aria-label="Filter berdasarkan menu">
                                <option value="">Semua Menu</option>
                                @foreach ($distinctMenus as $mName)
                                    <option value="{{ strtolower((string) $mName) }}">{{ ucfirst((string) $mName) }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="button" id="rptResetFilter" class="btn gh rpt-reset-btn" hidden>
                                Reset
                            </button>
                        </div>

                        <div class="rpt-tw">
                            <table id="rptTopTable">
                                <thead>
                                    <tr>
                                        <th style="width: 48px;">#</th>
                                        <th>Nama Halaman</th>
                                        <th>Menu Utama</th>
                                        <th>Submenu</th>
                                        <th>
                                            <button type="button" class="rpt-sort-btn is-active" data-sort="views"
                                                data-dir="desc">
                                                Views <span class="rpt-sort-ind">↓</span>
                                            </button>
                                        </th>
                                        <th>
                                            <button type="button" class="rpt-sort-btn" data-sort="visitors"
                                                data-dir="desc">
                                                Visitors <span class="rpt-sort-ind">↕</span>
                                            </button>
                                        </th>
                                        <th>
                                            <button type="button" class="rpt-sort-btn" data-sort="duration"
                                                data-dir="desc">
                                                Avg. Durasi <span class="rpt-sort-ind">↕</span>
                                            </button>
                                        </th>
                                        <th>
                                            <button type="button" class="rpt-sort-btn" data-sort="exit"
                                                data-dir="desc">
                                                Quick Exit <span class="rpt-sort-ind">↕</span>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($topRows as $row)
                                        @php
                                            $rowPageTitle = $formatPageTitle($row->path, $row->menu, $row->submenu);
                                            $isRootPath =
                                                trim((string) $row->path) === '' || trim((string) $row->path) === '/';
                                            $readableSlug = $isRootPath
                                                ? 'Halaman Depan Portal'
                                                : 'Alamat: ' . ltrim((string) $row->path, '/');
                                        @endphp
                                        <tr data-menu="{{ strtolower((string) $row->menu) }}"
                                            data-search="{{ strtolower($rowPageTitle . ' ' . $readableSlug . ' ' . $row->menu . ' ' . $row->submenu) }}"
                                            data-views="{{ (int) $row->views }}"
                                            data-visitors="{{ (int) $row->visitors }}"
                                            data-duration="{{ (int) ($row->avg_duration ?? 0) }}"
                                            data-exit="{{ (float) ($row->quick_exit ?? 0) }}">
                                            <td class="rpt-muted rpt-row-num">{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="rpt-page-cell">
                                                    <strong>{{ $rowPageTitle }}</strong>
                                                    <span class="rpt-page-sub">{{ $readableSlug }}</span>
                                                </div>
                                            </td>
                                            <td class="rpt-menu-name">{{ ucfirst((string) $row->menu) }}</td>
                                            <td class="rpt-muted">
                                                {{ $row->submenu ? ucwords(str_replace(['-', '_'], ' ', (string) $row->submenu)) : 'Halaman Utama' }}
                                            </td>
                                            <td><strong>{{ number_format((int) $row->views) }}</strong></td>
                                            <td>{{ number_format((int) $row->visitors) }}</td>
                                            <td>
                                                <span class="badge ok">
                                                    {{ $formatDuration((int) ($row->avg_duration ?? 0)) }}
                                                </span>
                                            </td>
                                            <td>{{ number_format((float) ($row->quick_exit ?? 0), 1) }}%</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="rpt-empty" id="rptNoMatch" hidden>
                            <p class="rpt-empty__title">Tidak ada halaman yang cocok</p>
                            <p class="rpt-empty__desc">Coba ubah kata kunci pencarian atau pilih menu lainnya.</p>
                        </div>
                    @endif
                </div>
            </div>

            <aside class="rpt-aside">
                <section class="card rpt-panel">
                    <div class="rpt-panel__head">
                        <span class="rpt-eyebrow">PERANGKAT</span>
                        <h3>Tipe Perangkat</h3>
                        <p>Distribusi akses berdasarkan perangkat</p>
                    </div>

                    @if ($deviceRows->isEmpty())
                        <p class="rpt-muted" style="margin: 0;">Belum ada data perangkat.</p>
                    @else
                        <div class="rpt-breakdown-list">
                            @foreach ($deviceRows as $dev)
                                @php
                                    $devViews = (int) $dev->views;
                                    $devPct = round(($devViews / $totalDeviceViews) * 100, 1);
                                @endphp
                                <div class="rpt-breakdown-item">
                                    <div class="rpt-breakdown-row">
                                        <span
                                            class="rpt-breakdown-row__label">{{ ucfirst((string) $dev->device) }}</span>
                                        <span class="rpt-breakdown-row__val">
                                            {{ number_format($devViews) }}
                                            <small>({{ $devPct }}%)</small>
                                        </span>
                                    </div>
                                    <div class="rpt-bar-track">
                                        <div class="rpt-bar-fill" style="width: {{ $devPct }}%;"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>

                <section class="card rpt-panel">
                    <div class="rpt-panel__head">
                        <span class="rpt-eyebrow">SUMBER</span>
                        <h3>Sumber Kunjungan</h3>
                        <p>Asal trafik menuju halaman landing</p>
                    </div>

                    @if ($sourceRows->isEmpty())
                        <p class="rpt-muted" style="margin: 0;">Belum ada data sumber kunjungan.</p>
                    @else
                        <div class="rpt-breakdown-list">
                            @foreach ($sourceRows as $src)
                                @php
                                    $srcViews = (int) $src->views;
                                    $srcPct = round(($srcViews / $totalSourceViews) * 100, 1);
                                @endphp
                                <div class="rpt-breakdown-item">
                                    <div class="rpt-breakdown-row">
                                        <span
                                            class="rpt-breakdown-row__label">{{ ucfirst((string) $src->source) }}</span>
                                        <span class="rpt-breakdown-row__val">
                                            {{ number_format($srcViews) }}
                                            <small>({{ $srcPct }}%)</small>
                                        </span>
                                    </div>
                                    <div class="rpt-bar-track">
                                        <div class="rpt-bar-fill is-accent" style="width: {{ $srcPct }}%;">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </aside>
        </div>
    </div>

    @push('css')
        <link rel="stylesheet" href="{{ asset('admin/css/report/report.css') }}">
    @endpush

    @push('js')
        <script src="{{ asset('admin/js/report.js') }}" defer></script>
    @endpush
</x-dashboard.layout.app>
