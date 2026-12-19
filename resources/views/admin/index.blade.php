@php
    $welcome = $dash['welcome'] ?? [];
    $kpis = $dash['kpis'] ?? [];
    $chart = $dash['visits_chart'] ?? ['labels' => [], 'full_dates' => [], 'values' => []];
    $fill = $dash['content_fill'] ?? [];
    $roleSummary = $dash['role_summary'] ?? [];
    $beritaStats = $dash['berita_stats'] ?? [];
    $workspace = $dash['workspace'] ?? ['groups' => [], 'menu_count' => 0, 'submenu_count' => 0];

    $recentBerita = $dash['recent']['berita'] ?? [];
    $recentLogins = $dash['recent']['logins'] ?? [];

    $hasBerita = is_countable($recentBerita) && count($recentBerita) > 0;
    $hasLogins = is_countable($recentLogins) && count($recentLogins) > 0;

    $agenda = $dash['recent']['kegiatan'] ?? [];
    $weeklyPerf = $dash['weekly_perf'] ?? [];
    $actions = $dash['quick_actions'] ?? [];
    $cta = $dash['primary_cta'] ?? [];

    $resolveRoute = static function (?string $name): ?string {
        if (!$name) {
            return null;
        }
        if (function_exists('panel_route')) {
            try {
                return panel_route($name);
            } catch (\Throwable) {
                // lanjut fallback
            }
        }
        foreach (['superadmin.' . $name, 'admin.' . $name, $name] as $candidate) {
            if (\Illuminate\Support\Facades\Route::has($candidate)) {
                return route($candidate);
            }
        }
        return null;
    };

    $icon = static function (string $name, int $size = 18): string {
        $paths = match ($name) {
            'chart' => '<path d="M4 19h16"/><path d="m4 15 5-5 4 4 7-7"/><path d="M16 7h4v4"/>',
            'news'
                => '<path d="M4 22h14a2 2 0 0 0 2-2V7.5L14.5 2H6a2 2 0 0 0-2 2v18Z"/><path d="M14 2v6h6"/><path d="M8 13h8"/><path d="M8 17h5"/>',
            'users'
                => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
            'shield' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/>',
            'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
            'faq'
                => '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>',
            'edit' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
            'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
            'bolt' => '<path d="M13 2 3 14h8l-1 8 10-12h-8Z"/>',
            'layers' => '<path d="m12 2 10 5-10 5L2 7Z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/>',
            'layout' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/>',
            'award' => '<circle cx="12" cy="8" r="6"/><path d="M15.48 12.89 17 22l-5-3-5 3 1.52-9.11"/>',
            'chev' => '<path d="m9 18 6-6-6-6"/>',
            default => '<circle cx="12" cy="12" r="9"/>',
        };

        return '<svg width="' .
            $size .
            '" height="' .
            $size .
            '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' .
            $paths .
            '</svg>';
    };

    $initials = static function (?string $name): string {
        $parts = preg_split('/\s+/', trim((string) $name)) ?: [];
        $out = '';
        foreach (array_slice($parts, 0, 2) as $p) {
            $out .= mb_strtoupper(mb_substr($p, 0, 1));
        }
        return $out ?: 'A';
    };

    $roleTone = static function (?string $roleVal): string {
        return match ($roleVal) {
            'superadmin' => 'blue',
            'admin_umum' => 'green',
            'admin_berita' => 'orange',
            'admin_lpm' => 'purple',
            default => 'blue',
        };
    };

    $hasBerita =
        $recentBerita instanceof \Illuminate\Support\Collection
            ? $recentBerita->isNotEmpty()
            : count($recentBerita) > 0;
    $hasLogins =
        $recentLogins instanceof \Illuminate\Support\Collection
            ? $recentLogins->isNotEmpty()
            : count($recentLogins) > 0;
    $hasRoleDonut = !empty($roleSummary['items']);
    $hasBeritaStat = !empty($beritaStats['total']);
    $isEditorial = $hasBerita || $hasLogins;
@endphp

<x-dashboard.layout.app title="Dashboard" page-title="Dashboard">
    <div class="db-wrap">
        {{-- 1. Hero / Welcome Banner --}}
        <section class="db-banner db-reveal" style="animation-delay: 0ms;">
            <div class="db-banner__body">
                <span class="db-banner__badge">{{ $welcome['badge'] ?? 'PANEL' }}</span>
                <h2>{{ $welcome['greeting'] ?? 'Selamat datang' }}, {{ $welcome['name'] ?? 'Admin' }}</h2>
                <p class="db-banner__sub">{{ $welcome['subtitle'] ?? '' }}</p>

                <div class="db-banner__actions">
                    @if (!empty($cta['primary']) && ($href = $resolveRoute($cta['primary']['route'])))
                        <a href="{{ $href }}" class="db-btn-cta is-solid">
                            {!! $icon($cta['primary']['icon'], 16) !!}
                            <span>{{ $cta['primary']['label'] }}</span>
                        </a>
                    @endif

                    @if (!empty($cta['secondary']) && ($href = $resolveRoute($cta['secondary']['route'])))
                        <a href="{{ $href }}" class="db-btn-cta is-ghost">
                            {!! $icon($cta['secondary']['icon'], 16) !!}
                            <span>{{ $cta['secondary']['label'] }}</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="db-banner__aside">
                <div class="db-clock" aria-live="off">
                    <div class="db-clock__time" data-db-clock>
                        {{ $welcome['time'] ?? now()->format('H:i:s') }}<small>WIB</small>
                    </div>
                    <div class="db-clock__date">{{ $welcome['date'] ?? '' }}</div>
                </div>
                <span class="db-banner__chip">
                    {!! $icon('layers', 14) !!}
                    <span>{{ (int) ($workspace['menu_count'] ?? 0) }} menu aktif •
                        {{ (int) ($workspace['submenu_count'] ?? 0) }} submenu</span>
                </span>
            </div>
        </section>

        {{-- 2. KPI Row (selalu 4 kartu simetris untuk semua role) --}}
        @if (count($kpis) > 0)
            <section class="db-kpi-grid db-reveal" data-count="{{ count($kpis) }}" style="animation-delay: 50ms;">
                @foreach ($kpis as $kpi)
                    @php
                        $kpiHref = $resolveRoute($kpi['route'] ?? null);
                        $tag = $kpiHref ? 'a' : 'div';
                        $tone = $kpi['tone'] ?? 'blue';
                    @endphp
                    <{{ $tag }} @if ($kpiHref) href="{{ $kpiHref }}" @endif
                        class="db-kpi">
                        <div class="db-kpi__top">
                            <span class="db-kpi__label">{{ $kpi['label'] }}</span>
                            <span class="db-kpi__icon db-tone-{{ $tone }}">
                                {!! $icon($kpi['icon'] ?? 'chart', 19) !!}
                            </span>
                        </div>
                        <div class="db-kpi__val" data-db-count>{{ $kpi['value'] }}</div>
                        <div class="db-kpi__foot">
                            @if (!empty($kpi['trend']))
                                <span class="db-trend is-{{ $kpi['trend_dir'] ?? 'flat' }}">
                                    @if (($kpi['trend_dir'] ?? '') === 'up')
                                        ↑
                                    @elseif (($kpi['trend_dir'] ?? '') === 'down')
                                        ↓
                                    @endif
                                    {{ $kpi['trend'] }}
                                </span>
                            @endif
                            @if (!empty($kpi['hint']))
                                <span>{{ $kpi['hint'] }}</span>
                            @endif
                        </div>
                        </{{ $tag }}>
                @endforeach
            </section>
        @endif

        {{-- 3. Interactive Visits Chart + Side Analytics Panel --}}
        <section class="db-grid db-reveal" style="animation-delay: 100ms;">
            <article class="db-card">
                <div class="db-card__head">
                    <div>
                        <h3>Tren Kunjungan Halaman</h3>
                        <p>Arahkan kursor atau sentuh grafik untuk melihat detail per tanggal.</p>
                    </div>
                    <div class="db-chart-controls">
                        <div class="db-seg" role="group" aria-label="Rentang waktu">
                            <button type="button" data-chart-range="7">7H</button>
                            <button type="button" data-chart-range="14">14H</button>
                            <button type="button" data-chart-range="30" class="is-active">30H</button>
                        </div>
                        <div class="db-seg" role="group" aria-label="Tipe grafik">
                            <button type="button" data-chart-type="area" class="is-active">Area</button>
                            <button type="button" data-chart-type="bar">Batang</button>
                        </div>
                    </div>
                </div>

                <div class="db-chart-stats">
                    <div class="db-chart-stat">
                        <small data-chart-label-total>Total 30 hari</small>
                        <strong><b
                                data-chart-total>{{ number_format((int) ($chart['total_30d'] ?? 0), 0, ',', '.') }}</b>
                            <span>views</span></strong>
                    </div>
                    <div class="db-chart-stat">
                        <small>Rata-rata harian</small>
                        <strong><b
                                data-chart-avg>{{ number_format((int) ($chart['avg_daily'] ?? 0), 0, ',', '.') }}</b>
                            <span>/ hari</span></strong>
                    </div>
                    <div class="db-chart-stat">
                        <small>Puncak kunjungan</small>
                        <strong>
                            <b data-chart-peak>{{ number_format((int) ($chart['peak_value'] ?? 0), 0, ',', '.') }}</b>
                            <span data-chart-peak-date>{{ $chart['peak_label'] ?? '-' }}</span>
                        </strong>
                    </div>
                </div>

                <div class="db-chart-stage" data-db-chart>
                    <div class="db-chart-tip" data-db-chart-tip></div>
                </div>

                <div class="db-chart-legend">
                    <span><i style="background: var(--pri);"></i>Pageview harian</span>
                    <span><i style="background: var(--acc);"></i>Hari puncak (mode batang)</span>
                </div>

                <script type="application/json" id="dbVisitsData">@json($chart)</script>
            </article>

            {{-- Panel kanan dinamis menyesuaikan role --}}
            <div class="db-stack">
                @if (count($fill) > 0)
                    <article class="db-card">
                        <div class="db-card__head">
                            <div>
                                <h3>Kelengkapan Konten</h3>
                                <p>Progres terhadap target minimum publikasi</p>
                            </div>
                        </div>
                        <div class="db-prog-list">
                            @foreach ($fill as $row)
                                <div>
                                    <div class="db-prog-head">
                                        <span>{{ $row['label'] }}</span>
                                        <small>{{ $row['meta'] }} ({{ $row['pct'] }}%)</small>
                                    </div>
                                    <div class="db-prog-bar">
                                        <i class="db-fill-{{ $row['tone'] ?? 'blue' }}"
                                            style="width: {{ $row['pct'] }}%;"></i>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @elseif ($hasBeritaStat)
                    @php
                        $bTot = max(1, (int) ($beritaStats['total'] ?? 0));
                        $bPub = (int) ($beritaStats['published'] ?? 0);
                        $bDraft = (int) ($beritaStats['draft'] ?? 0);
                        $bOff = (int) ($beritaStats['inactive'] ?? 0);
                        $circ = 2 * M_PI * 42;
                        $lenPub = ($bPub / $bTot) * $circ;
                        $lenDrf = ($bDraft / $bTot) * $circ;
                        $lenOff = ($bOff / $bTot) * $circ;
                    @endphp
                    <article class="db-card">
                        <div class="db-card__head">
                            <div>
                                <h3>Distribusi Status Berita</h3>
                                <p>Ringkasan kesiapan publikasi</p>
                            </div>
                        </div>
                        <div class="db-donut-box">
                            <div class="db-donut">
                                <svg viewBox="0 0 100 100" aria-hidden="true">
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="var(--line)"
                                        stroke-width="11" />
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="var(--ok)"
                                        stroke-width="11"
                                        stroke-dasharray="{{ round($lenPub, 2) }} {{ round($circ, 2) }}"
                                        stroke-dashoffset="0" />
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="var(--acc)"
                                        stroke-width="11"
                                        stroke-dasharray="{{ round($lenDrf, 2) }} {{ round($circ, 2) }}"
                                        stroke-dashoffset="{{ round(-$lenPub, 2) }}" />
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="var(--err)"
                                        stroke-width="11"
                                        stroke-dasharray="{{ round($lenOff, 2) }} {{ round($circ, 2) }}"
                                        stroke-dashoffset="{{ round(-($lenPub + $lenDrf), 2) }}" />
                                </svg>
                                <div class="db-donut__center">
                                    <b>{{ (int) ($beritaStats['total'] ?? 0) }}</b>
                                    <small>total</small>
                                </div>
                            </div>
                            <div class="db-breakdown">
                                <div class="db-breakdown__row">
                                    <span class="db-breakdown__key"><i class="db-breakdown__dot"
                                            style="background: var(--ok);"></i>Terbit</span>
                                    <b>{{ $bPub }}</b>
                                </div>
                                <div class="db-breakdown__row">
                                    <span class="db-breakdown__key"><i class="db-breakdown__dot"
                                            style="background: var(--acc);"></i>Terjadwal/Aktif</span>
                                    <b>{{ $bDraft }}</b>
                                </div>
                                <div class="db-breakdown__row">
                                    <span class="db-breakdown__key"><i class="db-breakdown__dot"
                                            style="background: var(--err);"></i>Nonaktif</span>
                                    <b>{{ $bOff }}</b>
                                </div>
                            </div>
                        </div>
                    </article>
                @else
                    {{-- Untuk ADMIN_LPM & ADMIN_LPPM: Ringkasan performa mingguan --}}
                    <article class="db-card">
                        <div class="db-card__head">
                            <div>
                                <h3>Performa Mingguan</h3>
                                <p>Perbandingan trafik 4 minggu terakhir</p>
                            </div>
                        </div>
                        <div class="db-prog-list">
                            @forelse ($weeklyPerf as $idx => $wk)
                                <div>
                                    <div class="db-prog-head">
                                        <span>{{ $wk['label'] }}</span>
                                        <small>{{ number_format($wk['total'], 0, ',', '.') }} views</small>
                                    </div>
                                    <div class="db-prog-bar">
                                        <i class="db-fill-{{ $idx === 3 ? 'orange' : 'blue' }}"
                                            style="width: {{ $wk['pct'] }}%;"></i>
                                    </div>
                                </div>
                            @empty
                                <div class="db-empty">Data kunjungan mingguan belum mencukupi.</div>
                            @endforelse
                        </div>
                    </article>
                @endif

                @if ($hasRoleDonut)
                    @php
                        $rTotal = max(1, (int) ($roleSummary['total'] ?? 0));
                        $circR = 2 * M_PI * 42;
                        $offset = 0;
                    @endphp
                    <article class="db-card">
                        <div class="db-card__head">
                            <div>
                                <h3>Komposisi Akun Panel</h3>
                                <p>Distribusi pengguna berdasarkan role</p>
                            </div>
                        </div>
                        <div class="db-donut-box">
                            <div class="db-donut">
                                <svg viewBox="0 0 100 100" aria-hidden="true">
                                    <circle cx="50" cy="50" r="42" fill="none" stroke="var(--line)"
                                        stroke-width="11" />
                                    @foreach ($roleSummary['items'] as $ri)
                                        @php
                                            $seg = ((int) $ri['count'] / $rTotal) * $circR;
                                        @endphp
                                        @if ($seg > 0)
                                            <circle cx="50" cy="50" r="42" fill="none"
                                                stroke="{{ $ri['color'] }}" stroke-width="11"
                                                stroke-dasharray="{{ round($seg, 2) }} {{ round($circR, 2) }}"
                                                stroke-dashoffset="{{ round(-$offset, 2) }}" />
                                            @php $offset += $seg; @endphp
                                        @endif
                                    @endforeach
                                </svg>
                                <div class="db-donut__center">
                                    <b>{{ (int) ($roleSummary['total'] ?? 0) }}</b>
                                    <small>akun</small>
                                </div>
                            </div>
                            <div class="db-breakdown">
                                @foreach ($roleSummary['items'] as $ri)
                                    <div class="db-breakdown__row">
                                        <span class="db-breakdown__key">
                                            <i class="db-breakdown__dot"
                                                style="background: {{ $ri['color'] }};"></i>{{ $ri['label'] }}
                                        </span>
                                        <b>{{ $ri['count'] }}</b>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </article>
                @endif
            </div>
        </section>

        {{-- 4. Baris Aktivitas / Ruang Kerja + Aksi Cepat --}}
        <section class="db-grid db-reveal" style="animation-delay: 150ms;">
            @if ($isEditorial)
                <article class="db-card">
                    <div class="db-card__head">
                        <div>
                            <h3>{{ $hasLogins ? 'Aktivitas Terbaru' : 'Berita Terbaru' }}</h3>
                            <p>{{ $hasLogins ? 'Pantau pembaruan berita dan riwayat masuk panel' : 'Filter cepat berdasarkan status publikasi' }}
                            </p>
                        </div>

                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            @if ($hasBerita && $hasLogins)
                                <div class="db-tabs" role="tablist" data-db-tabs="activity">
                                    <button type="button" role="tab" class="is-active"
                                        data-tab-target="berita">Berita</button>
                                    <button type="button" role="tab" data-tab-target="logins">Log Login</button>
                                </div>
                            @elseif ($hasBerita)
                                <div class="db-tabs" role="group" aria-label="Filter status berita"
                                    data-berita-filter>
                                    <button type="button" class="is-active" data-filter="all">Semua</button>
                                    <button type="button" data-filter="published">Terbit</button>
                                    <button type="button" data-filter="draft">Aktif/Draft</button>
                                    <button type="button" data-filter="inactive">Nonaktif</button>
                                </div>
                            @endif

                            @if ($beritaHref = $resolveRoute('berita.index'))
                                <a href="{{ $beritaHref }}" class="db-link-more">Kelola {!! $icon('chev', 14) !!}</a>
                            @endif
                        </div>
                    </div>

                    @if ($hasBerita)
                        <div class="db-tab-pane" data-tab-panel="berita" data-tab-group="activity">
                            <div class="db-table-wrap">
                                <table class="db-table">
                                    <thead>
                                        <tr>
                                            <th>Judul Berita</th>
                                            <th>Status</th>
                                            <th>Diperbarui</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($recentBerita as $b)
                                            @php
                                                $bTitle = (string) ($b['judhul'] ?? '');
                                                $bActive = (bool) ($b['urip'] ?? false);
                                                $bPubAt = !empty($b['wektu_terbit'])
                                                    ? \Illuminate\Support\Carbon::parse($b['wektu_terbit'])
                                                    : null;
                                                $bUpdAt = !empty($b['updated_at'])
                                                    ? \Illuminate\Support\Carbon::parse($b['updated_at'])
                                                    : null;

                                                if ($bActive && $bPubAt && $bPubAt->lte(now())) {
                                                    $bState = 'published';
                                                    $bLabel = 'Terbit';
                                                    $bBadge = 'ok';
                                                } elseif ($bActive) {
                                                    $bState = 'draft';
                                                    $bLabel = 'Aktif';
                                                    $bBadge = 'warn';
                                                } else {
                                                    $bState = 'inactive';
                                                    $bLabel = 'Nonaktif';
                                                    $bBadge = 'err';
                                                }
                                            @endphp
                                            <tr data-status="{{ $bState }}">
                                                <td class="db-col-title">
                                                    {{ $bTitle !== '' ? $bTitle : 'Tanpa judul' }}
                                                    @if ($bPubAt)
                                                        <small>Terbit:
                                                            {{ $bPubAt->translatedFormat('d M Y, H:i') }}</small>
                                                    @endif
                                                </td>
                                                <td><span
                                                        class="badge {{ $bBadge }}">{{ $bLabel }}</span>
                                                </td>
                                                <td style="color: var(--mut); white-space: nowrap;">
                                                    {{ $bUpdAt?->diffForHumans() ?? '—' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    @if ($hasLogins)
                        <div class="db-tab-pane" data-tab-panel="logins" data-tab-group="activity"
                            @if ($hasBerita) hidden @endif>
                            <div class="db-table-wrap">
                                <table class="db-table">
                                    <thead>
                                        <tr>
                                            <th>Pengguna</th>
                                            <th>Perangkat</th>
                                            <th>Alamat IP</th>
                                            <th>Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($recentLogins as $log)
                                            @php
                                                $logName = (string) ($log['name'] ?? '');
                                                $logRole = (string) ($log['role'] ?? '');
                                                $logDevice = $log['device'] ?? null;
                                                $logIp = $log['ip_address'] ?? null;
                                                $loggedAt = !empty($log['logged_in_at'])
                                                    ? \Illuminate\Support\Carbon::parse($log['logged_in_at'])
                                                    : null;
                                                $rEnum = \App\Auth\UserRole::fromValue($logRole);
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div class="db-user-cell">
                                                        <span
                                                            class="db-av db-tone-{{ $roleTone($logRole) }}">{{ $initials($logName) }}</span>
                                                        <div>
                                                            <strong
                                                                style="display: block; color: var(--ink); font-size: 0.83rem;">{{ $logName }}</strong>
                                                            <small>{{ $rEnum?->label() ?? $logRole }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td style="color: var(--mut);">
                                                    {{ $logDevice ?: 'Perangkat tidak diketahui' }}</td>
                                                <td><span class="db-mono">{{ $logIp ?: '—' }}</span></td>
                                                <td style="color: var(--mut); white-space: nowrap;">
                                                    {{ $loggedAt?->diffForHumans() ?? '—' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </article>
            @else
                {{-- Ruang Kerja Khusus ADMIN_LPM & ADMIN_LPPM --}}
                <article class="db-card">
                    <div class="db-card__head">
                        <div>
                            <h3>Peta Modul & Akses Anda</h3>
                            <p>Menu yang tersinkronisasi untuk role {{ $welcome['role'] ?? '' }}</p>
                        </div>
                    </div>

                    @if (!empty($workspace['groups']))
                        <div class="db-mod-grid">
                            @foreach ($workspace['groups'] as $grp)
                                <div class="db-mod-card">
                                    <div class="db-mod-card__head">
                                        <strong>{{ $grp['label'] }}</strong>
                                        <span
                                            class="badge">{{ count($grp['subs']) > 0 ? count($grp['subs']) . ' sub' : 'utama' }}</span>
                                    </div>
                                    @if (count($grp['subs']) > 0)
                                        <div class="db-mod-tags">
                                            @foreach ($grp['subs'] as $sub)
                                                <span class="db-mod-tag">{{ $sub }}</span>
                                            @endforeach
                                        </div>
                                    @else
                                        <small style="font-size: 0.76rem; color: var(--mut);">Halaman langsung tanpa
                                            submenu</small>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="db-empty">Belum ada daftar modul yang terhubung untuk akun ini.</div>
                    @endif

                    <div class="db-divider"></div>
                    <div class="db-mini-strip">
                        <div class="db-mini-box">
                            <small>Total kunjungan 7 hari terakhir</small>
                            <b>{{ number_format((int) ($chart['total_7d'] ?? 0), 0, ',', '.') }} views</b>
                        </div>
                        <div class="db-mini-box">
                            <small>Perbandingan pekan sebelumnya</small>
                            <b>{{ number_format((int) ($chart['prev_7d'] ?? 0), 0, ',', '.') }} views</b>
                        </div>
                    </div>
                </article>
            @endif

            {{-- Kolom kanan: Aksi Cepat + Agenda Kegiatan (bila ada) --}}
            <div class="db-stack">
                <article class="db-card">
                    <div class="db-card__head">
                        <div>
                            <h3>Aksi Cepat</h3>
                            <p>Pintasan tugas yang paling sering diakses</p>
                        </div>
                    </div>
                    <div class="db-quick-list">
                        @foreach ($actions as $act)
                            @php $aHref = $resolveRoute($act['route'] ?? null) ?? '#'; @endphp
                            <a href="{{ $aHref }}" class="db-quick-item">
                                <span class="db-quick-item__ico db-tone-{{ $act['tone'] ?? 'blue' }}">
                                    {!! $icon($act['icon'] ?? 'layers', 18) !!}
                                </span>
                                <span class="db-quick-item__text">
                                    <strong>{{ $act['label'] }}</strong>
                                    @if (!empty($act['desc']))
                                        <small>{{ $act['desc'] }}</small>
                                    @endif
                                </span>
                                <span class="db-quick-item__chev">{!! $icon('chev', 16) !!}</span>
                            </a>
                        @endforeach
                    </div>
                </article>

                @if (count($agenda) > 0)
                    <article class="db-card">
                        <div class="db-card__head">
                            <div>
                                <h3>Agenda Mendatang</h3>
                                <p>Kegiatan aktif di kalender kampus</p>
                            </div>
                        </div>
                        <div class="db-agenda">
                            @foreach ($agenda as $ev)
                                <div class="db-agenda-item">
                                    <div class="db-agenda-date">
                                        <b>{{ $ev['day'] }}</b>
                                        <small>{{ $ev['month'] }}</small>
                                    </div>
                                    <div class="db-agenda-body">
                                        <strong>{{ $ev['title'] }}</strong>
                                        <small>{{ $ev['meta'] }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </article>
                @endif
            </div>
        </section>
    </div>

    @push('js')
        <script src="{{ asset('panel/js/dashboard-home.js') }}?v={{ filemtime(public_path('panel/js/dashboard-home.js')) }}"
            defer></script>
    @endpush

</x-dashboard.layout.app>
