<?php

namespace App\Services\Dashboard;

use App\Auth\UserRole;
use App\Models\Informasi\Berita;
use App\Models\Informasi\Faq;
use App\Models\Informasi\Kegiatan;
use App\Models\Landing\Menu;
use App\Models\Landing\Submenu;
use App\Models\Report\Pageviewdailystat;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DashboardAggregator
{
    private const CACHE_TTL = 180;

    public function for(User $user): array
    {
        $role = $user->role instanceof UserRole
            ? $user->role
            : (UserRole::fromValue((string) $user->role) ?? UserRole::USER);

        $cacheKey = sprintf(
            'dashboard:v4:%s:%s',
            $role->value,
            now()->format('Y-m-d-H')
        );

        $shared = Cache::remember($cacheKey, self::CACHE_TTL, function () use ($role) {
            $visitsChart = $this->visitsChart();
            $workspace   = $this->workspaceModules($role);

            return [
                'kpis'          => $this->kpis($role, $visitsChart, $workspace),
                'visits_chart'  => $visitsChart,
                'content_fill'  => $this->contentFill($role, $workspace),
                'role_summary'  => $this->roleSummary($role),
                'berita_stats'  => $this->beritaStats($role),
                'workspace'     => $workspace,
                'recent'        => $this->recentBlocks($role),
                'quick_actions' => $this->quickActions($role),
                'primary_cta'   => $this->primaryCta($role),
                'weekly_perf'   => $this->weeklyPerformance($visitsChart),
            ];
        });

        // Welcome selalu dibuat per-user agar nama & jam tidak tertimpa cache
        $shared['welcome'] = $this->welcome($user, $role);

        return $shared;
    }

    private function welcome(User $user, UserRole $role): array
    {
        $hour = (int) now()->format('G');
        $greeting = match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 19 => 'Selamat sore',
            default    => 'Selamat malam',
        };

        return [
            'greeting' => $greeting,
            'name'     => $user->name,
            'role'     => $role->label(),
            'badge'    => match ($role) {
                UserRole::SUPERADMIN   => 'SUPERADMIN PANEL',
                UserRole::ADMIN_UMUM   => 'ADMIN UMUM',
                UserRole::ADMIN_BERITA => 'ADMIN BERITA',
                UserRole::ADMIN_LPM    => 'ADMIN LPM',
                UserRole::ADMIN_LPPM   => 'ADMIN LPPM',
                default                => 'PANEL',
            },
            'subtitle' => match ($role) {
                UserRole::SUPERADMIN   => 'Pantau performa kunjungan, status konten landing, aktivitas login, dan manajemen akun panel.',
                UserRole::ADMIN_UMUM   => 'Kelola layout, profil institusi, layanan, kalender kegiatan, dan informasi publik dalam satu tempat.',
                UserRole::ADMIN_BERITA => 'Fokus menyusun berita terbaru, menjaga keakuratan FAQ, dan mengevaluasi performa pembaca.',
                UserRole::ADMIN_LPM    => 'Kelola dokumentasi penjaminan mutu (LPM), status akreditasi, serta pantau tren kunjungan halaman.',
                UserRole::ADMIN_LPPM   => 'Kelola informasi penelitian & pengabdian masyarakat (LPPM) serta analisis insight kunjungan.',
                default                => 'Ringkasan aktivitas panel.',
            },
            'date' => now()->translatedFormat('l, d F Y'),
            'time' => now()->format('H:i:s'),
        ];
    }

    /**
     * @param  array<string, mixed>  $visitsChart
     * @param  array<string, mixed>  $workspace
     * @return list<array<string, mixed>>
     */
    private function kpis(UserRole $role, array $visitsChart, array $workspace): array
    {
        $growth = (float) ($visitsChart['growth_pct'] ?? 0);
        $trendDir = $growth > 0 ? 'up' : ($growth < 0 ? 'down' : 'flat');
        $trendText = ($growth > 0 ? '+' : '') . rtrim(rtrim(number_format($growth, 1, '.', ''), '0'), '.') . '%';

        $visits7Kpi = [
            'key'        => 'visits_7d',
            'label'      => 'Kunjungan 7 hari',
            'value'      => number_format((int) ($visitsChart['total_7d'] ?? 0), 0, ',', '.'),
            'hint'       => 'vs 7 hari sebelumnya',
            'trend'      => $trendText,
            'trend_dir'  => $trendDir,
            'tone'       => 'blue',
            'icon'       => 'chart',
            'route'      => 'report.index',
        ];

        $beritaSummary = null;
        if ($this->allows($role, [UserRole::SUPERADMIN, UserRole::ADMIN_UMUM, UserRole::ADMIN_BERITA])) {
            $beritaSummary = $this->beritaStats($role);
        }

        if ($role === UserRole::SUPERADMIN) {
            $panelRoles = array_merge(
                [UserRole::SUPERADMIN->value],
                UserRole::managedAdminRoleValues()
            );

            $accounts = (int) User::query()->whereIn('role', $panelRoles)->count();
            $loginToday = Schema::hasTable('userloginlogs')
                ? (int) DB::table('userloginlogs')->whereDate('logged_in_at', today())->count()
                : 0;

            return [
                $visits7Kpi,
                [
                    'key'       => 'berita',
                    'label'     => 'Berita terbit',
                    'value'     => number_format((int) ($beritaSummary['published'] ?? 0), 0, ',', '.'),
                    'hint'      => 'dari ' . (int) ($beritaSummary['total'] ?? 0) . ' total berita',
                    'trend'     => null,
                    'trend_dir' => null,
                    'tone'      => 'green',
                    'icon'      => 'news',
                    'route'     => 'berita.index',
                ],
                [
                    'key'       => 'users',
                    'label'     => 'Akun panel aktif',
                    'value'     => number_format($accounts, 0, ',', '.'),
                    'hint'      => count($panelRoles) . ' level akses',
                    'trend'     => null,
                    'trend_dir' => null,
                    'tone'      => 'purple',
                    'icon'      => 'users',
                    'route'     => 'users',
                ],
                [
                    'key'       => 'login_today',
                    'label'     => 'Login hari ini',
                    'value'     => number_format($loginToday, 0, ',', '.'),
                    'hint'      => 'Aktivitas autentikasi panel',
                    'trend'     => null,
                    'trend_dir' => null,
                    'tone'      => 'orange',
                    'icon'      => 'shield',
                    'route'     => null,
                ],
            ];
        }

        if ($role === UserRole::ADMIN_UMUM) {
            $kegiatanAktif = (int) Kegiatan::query()
                ->where('urip', true)
                ->where(function ($q) {
                    $q->whereNull('wektu_rampung')
                        ->orWhere('wektu_rampung', '>=', now());
                })
                ->count();

            $faqAktif = (int) Faq::query()->where('urip', true)->count();

            return [
                $visits7Kpi,
                [
                    'key'       => 'berita',
                    'label'     => 'Berita terbit',
                    'value'     => number_format((int) ($beritaSummary['published'] ?? 0), 0, ',', '.'),
                    'hint'      => 'dari ' . (int) ($beritaSummary['total'] ?? 0) . ' total berita',
                    'trend'     => null,
                    'trend_dir' => null,
                    'tone'      => 'green',
                    'icon'      => 'news',
                    'route'     => 'berita.index',
                ],
                [
                    'key'       => 'kegiatan',
                    'label'     => 'Kegiatan aktif',
                    'value'     => number_format($kegiatanAktif, 0, ',', '.'),
                    'hint'      => 'Jadwal belum berakhir',
                    'trend'     => null,
                    'trend_dir' => null,
                    'tone'      => 'purple',
                    'icon'      => 'calendar',
                    'route'     => 'kegiatan.index',
                ],
                [
                    'key'       => 'faq',
                    'label'     => 'FAQ aktif',
                    'value'     => number_format($faqAktif, 0, ',', '.'),
                    'hint'      => 'Tampil di landing page',
                    'trend'     => null,
                    'trend_dir' => null,
                    'tone'      => 'orange',
                    'icon'      => 'faq',
                    'route'     => 'faq.index',
                ],
            ];
        }

        if ($role === UserRole::ADMIN_BERITA) {
            $draftCount = (int) ($beritaSummary['draft'] ?? 0) + (int) ($beritaSummary['inactive'] ?? 0);
            $faqAktif   = (int) Faq::query()->where('urip', true)->count();

            return [
                $visits7Kpi,
                [
                    'key'       => 'berita',
                    'label'     => 'Berita terbit',
                    'value'     => number_format((int) ($beritaSummary['published'] ?? 0), 0, ',', '.'),
                    'hint'      => 'Sudah tayang publik',
                    'trend'     => null,
                    'trend_dir' => null,
                    'tone'      => 'green',
                    'icon'      => 'news',
                    'route'     => 'berita.index',
                ],
                [
                    'key'       => 'berita_draft',
                    'label'     => 'Draft / nonaktif',
                    'value'     => number_format($draftCount, 0, ',', '.'),
                    'hint'      => 'Menunggu tinjau atau jadwal',
                    'trend'     => null,
                    'trend_dir' => null,
                    'tone'      => 'orange',
                    'icon'      => 'edit',
                    'route'     => 'berita.index',
                ],
                [
                    'key'       => 'faq',
                    'label'     => 'FAQ aktif',
                    'value'     => number_format($faqAktif, 0, ',', '.'),
                    'hint'      => 'Panduan pertanyaan umum',
                    'trend'     => null,
                    'trend_dir' => null,
                    'tone'      => 'purple',
                    'icon'      => 'faq',
                    'route'     => 'faq.index',
                ],
            ];
        }

        // ADMIN_LPM, ADMIN_LPPM & fallback role lainnya: tetap penuh 4 KPI simetris
        return [
            $visits7Kpi,
            [
                'key'       => 'visits_30d',
                'label'     => 'Kunjungan 30 hari',
                'value'     => number_format((int) ($visitsChart['total_30d'] ?? 0), 0, ',', '.'),
                'hint'      => 'Akumulasi pageview harian',
                'trend'     => null,
                'trend_dir' => null,
                'tone'      => 'green',
                'icon'      => 'eye',
                'route'     => 'report.index',
            ],
            [
                'key'       => 'visits_avg',
                'label'     => 'Rata-rata / hari',
                'value'     => number_format((int) ($visitsChart['avg_daily'] ?? 0), 0, ',', '.'),
                'hint'      => 'Puncak: ' . number_format((int) ($visitsChart['peak_value'] ?? 0), 0, ',', '.') . ' (' . ($visitsChart['peak_label'] ?? '-') . ')',
                'trend'     => null,
                'trend_dir' => null,
                'tone'      => 'purple',
                'icon'      => 'bolt',
                'route'     => 'report.index',
            ],
            [
                'key'       => 'workspace_modules',
                'label'     => 'Modul dikelola',
                'value'     => number_format((int) ($workspace['total_items'] ?? 0), 0, ',', '.'),
                'hint'      => (int) ($workspace['menu_count'] ?? 0) . ' menu & ' . (int) ($workspace['submenu_count'] ?? 0) . ' submenu',
                'trend'     => null,
                'trend_dir' => null,
                'tone'      => 'orange',
                'icon'      => 'layers',
                'route'     => $role === UserRole::ADMIN_LPM ? 'lpm.index' : 'lppm.index',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function visitsChart(): array
    {
        $from = now()->subDays(29)->startOfDay();

        if (Schema::hasTable('pageviewdailystats')) {
            $rows = Pageviewdailystat::query()
                ->where('tanggal', '>=', $from->toDateString())
                ->selectRaw('tanggal, SUM(views) AS views')
                ->groupBy('tanggal')
                ->orderBy('tanggal')
                ->get();
        } elseif (Schema::hasTable('pageviews')) {
            $rows = DB::table('pageviews')
                ->where('viewed_at', '>=', $from)
                ->selectRaw('DATE(viewed_at) AS tanggal, COUNT(*) AS views')
                ->groupBy('tanggal')
                ->orderBy('tanggal')
                ->get();
        } else {
            $rows = collect();
        }

        $map = $rows->keyBy(fn($r) => Carbon::parse($r->tanggal)->format('Y-m-d'));

        $labels    = [];
        $fullDates = [];
        $values    = [];

        for ($i = 0; $i < 30; $i++) {
            $carbon      = $from->copy()->addDays($i);
            $key         = $carbon->format('Y-m-d');
            $labels[]    = $carbon->translatedFormat('d M');
            $fullDates[] = $carbon->translatedFormat('l, d M Y');
            $values[]    = (int) ($map[$key]->views ?? 0);
        }

        $total30d  = array_sum($values);
        $total7d   = array_sum(array_slice($values, -7));
        $prev7d    = array_sum(array_slice($values, -14, 7));
        $avgDaily  = (int) round($total30d / max(1, count($values)));
        $peakValue = max($values ?: [0]);
        $peakIdx   = $peakValue > 0 ? array_search($peakValue, $values, true) : 0;
        $peakLabel = $labels[$peakIdx] ?? '-';

        if ($prev7d > 0) {
            $growthPct = (($total7d - $prev7d) / $prev7d) * 100;
        } elseif ($total7d > 0) {
            $growthPct = 100.0;
        } else {
            $growthPct = 0.0;
        }

        return [
            'labels'     => $labels,
            'full_dates' => $fullDates,
            'values'     => $values,
            'total_30d'  => $total30d,
            'total_7d'   => $total7d,
            'prev_7d'    => $prev7d,
            'avg_daily'  => $avgDaily,
            'peak_value' => $peakValue,
            'peak_label' => $peakLabel,
            'growth_pct' => round($growthPct, 1),
        ];
    }

    /**
     * @param  array<string, mixed>  $visitsChart
     * @return list<array{label:string,total:int,avg:int,pct:int}>
     */
    private function weeklyPerformance(array $visitsChart): array
    {
        $vals = $visitsChart['values'] ?? [];
        if (count($vals) < 28) {
            return [];
        }

        $chunks = [
            ['label' => 'Minggu 1 (H-28 s.d. H-22)', 'slice' => array_slice($vals, -28, 7)],
            ['label' => 'Minggu 2 (H-21 s.d. H-15)', 'slice' => array_slice($vals, -21, 7)],
            ['label' => 'Minggu 3 (H-14 s.d. H-8)',  'slice' => array_slice($vals, -14, 7)],
            ['label' => 'Minggu ini (7 hari terakhir)', 'slice' => array_slice($vals, -7)],
        ];

        $maxTotal = max(1, ...array_map(fn($c) => array_sum($c['slice']), $chunks));

        return array_map(function ($c) use ($maxTotal) {
            $sum = array_sum($c['slice']);

            return [
                'label' => $c['label'],
                'total' => $sum,
                'avg'   => (int) round($sum / 7),
                'pct'   => (int) round(($sum / $maxTotal) * 100),
            ];
        }, $chunks);
    }

    /**
     * @return array{total:int,published:int,draft:int,inactive:int}
     */
    private function beritaStats(UserRole $role): array
    {
        if (! $this->allows($role, [UserRole::SUPERADMIN, UserRole::ADMIN_UMUM, UserRole::ADMIN_BERITA])) {
            return ['total' => 0, 'published' => 0, 'draft' => 0, 'inactive' => 0];
        }

        $row = Berita::query()
            ->selectRaw('
                COUNT(*) AS total,
                SUM(CASE WHEN urip = 1 AND wektu_terbit IS NOT NULL AND wektu_terbit <= ? THEN 1 ELSE 0 END) AS published,
                SUM(CASE WHEN urip = 1 AND (wektu_terbit IS NULL OR wektu_terbit > ?) THEN 1 ELSE 0 END) AS draft,
                SUM(CASE WHEN urip = 0 THEN 1 ELSE 0 END) AS inactive
            ', [now(), now()])
            ->first();

        return [
            'total'     => (int) ($row->total ?? 0),
            'published' => (int) ($row->published ?? 0),
            'draft'     => (int) ($row->draft ?? 0),
            'inactive'  => (int) ($row->inactive ?? 0),
        ];
    }

    /**
     * @param  array<string, mixed>  $workspace
     * @return list<array{label:string,meta:string,pct:int,tone:string}>
     */
    private function contentFill(UserRole $role, array $workspace): array
    {
        if (! $this->allows($role, [UserRole::SUPERADMIN, UserRole::ADMIN_UMUM])) {
            return [];
        }

        $beritaTotal   = (int) Berita::query()->count();
        $kegiatanTotal = (int) Kegiatan::query()->count();
        $faqTotal      = (int) Faq::query()->count();

        return [
            [
                'label' => 'Berita & Artikel',
                'meta'  => $beritaTotal . ' / 10 target',
                'pct'   => $this->pct($beritaTotal, 10),
                'tone'  => 'blue',
            ],
            [
                'label' => 'Kegiatan Kampus',
                'meta'  => $kegiatanTotal . ' / 5 target',
                'pct'   => $this->pct($kegiatanTotal, 5),
                'tone'  => 'purple',
            ],
            [
                'label' => 'Pertanyaan Umum (FAQ)',
                'meta'  => $faqTotal . ' / 8 target',
                'pct'   => $this->pct($faqTotal, 8),
                'tone'  => 'orange',
            ],
            [
                'label' => 'Struktur Menu Aktif',
                'meta'  => (int) ($workspace['menu_count'] ?? 0) . ' menu • ' . (int) ($workspace['submenu_count'] ?? 0) . ' submenu',
                'pct'   => 100,
                'tone'  => 'green',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function roleSummary(UserRole $role): array
    {
        if ($role !== UserRole::SUPERADMIN) {
            return [];
        }

        $panelRoles = array_merge(
            [UserRole::SUPERADMIN->value],
            UserRole::managedAdminRoleValues()
        );

        $rows = User::query()
            ->whereIn('role', $panelRoles)
            ->selectRaw('role, COUNT(*) AS total')
            ->groupBy('role')
            ->get()
            ->keyBy('role');

        $palette = [
            UserRole::SUPERADMIN->value   => ['color' => 'var(--pri)',    'label' => 'Superadmin'],
            UserRole::ADMIN_UMUM->value   => ['color' => 'var(--ok)',     'label' => 'Admin Umum'],
            UserRole::ADMIN_BERITA->value => ['color' => 'var(--acc)',    'label' => 'Admin Berita'],
            UserRole::ADMIN_LPM->value    => ['color' => 'var(--purple)', 'label' => 'Admin LPM'],
            UserRole::ADMIN_LPPM->value   => ['color' => '#2da5c9',       'label' => 'Admin LPPM'],
        ];

        $items = [];
        $total = 0;

        foreach ($panelRoles as $rVal) {
            $count = (int) ($rows[$rVal]->total ?? 0);
            $total += $count;
            $meta = $palette[$rVal] ?? ['color' => 'var(--mut)', 'label' => Str::headline($rVal)];

            $items[] = [
                'role'  => $rVal,
                'label' => $meta['label'],
                'count' => $count,
                'color' => $meta['color'],
            ];
        }

        return [
            'total' => $total,
            'items' => $items,
        ];
    }

    /**
     * Membaca menu & submenu yang dimiliki role dari MenuAccess seeder secara aman.
     *
     * @return array{menu_count:int,submenu_count:int,total_items:int,groups:list<array{label:string,tandha:string,subs:list<string>}>}
     */
    private function workspaceModules(UserRole $role): array
    {
        if (! Schema::hasTable('menus') && ! class_exists(Menu::class)) {
            return ['menu_count' => 0, 'submenu_count' => 0, 'total_items' => 0, 'groups' => []];
        }

        try {
            $menuQuery = Menu::query()->where('tampil_admin', true);
            $subQuery  = Submenu::query()->where('tampil_admin', true);

            if ($role !== UserRole::SUPERADMIN) {
                $menuQuery->whereHas('roleAccesses', fn($q) => $q->where('role', $role->value));
                $subQuery->whereHas('roleAccesses', fn($q) => $q->where('role', $role->value));
            }

            $menus = $menuQuery->get();
            $subs  = $subQuery->get()->groupBy('menu_id');

            $groups = [];
            $subTotal = 0;

            foreach ($menus as $menu) {
                $childItems = $subs->get($menu->id, collect());
                $subLabels = [];

                foreach ($childItems as $child) {
                    $subLabels[] = $this->displayLabel($child);
                    $subTotal++;
                }

                $groups[] = [
                    'label'  => $this->displayLabel($menu),
                    'tandha' => (string) ($menu->tandha ?? ''),
                    'subs'   => $subLabels,
                ];
            }

            return [
                'menu_count'    => $menus->count(),
                'submenu_count' => $subTotal,
                'total_items'   => $menus->count() + $subTotal,
                'groups'        => $groups,
            ];
        } catch (\Throwable) {
            return ['menu_count' => 0, 'submenu_count' => 0, 'total_items' => 0, 'groups' => []];
        }
    }

    private function displayLabel(object $model): string
    {
        foreach (['nama', 'label', 'judhul', 'judul', 'title'] as $attr) {
            $val = $model->{$attr} ?? null;
            if (is_string($val) && trim($val) !== '') {
                return trim($val);
            }
        }

        return Str::headline((string) ($model->tandha ?? 'Modul'));
    }

    private function pct(int $have, int $expected): int
    {
        return (int) min(100, round(($have / max(1, $expected)) * 100));
    }

    /**
     * @return array<string, mixed>
     */
    private function recentBlocks(UserRole $role): array
    {
        $blocks = [];

        if ($this->allows($role, [
            UserRole::SUPERADMIN,
            UserRole::ADMIN_UMUM,
            UserRole::ADMIN_BERITA,
        ])) {
            $blocks['berita'] = Berita::query()
                ->latest('updated_at')
                ->limit(6)
                ->get(['id', 'judhul', 'urip', 'wektu_terbit', 'updated_at'])
                ->map(static fn($b): array => [
                    'id'           => (int) $b->id,
                    'judhul'       => (string) ($b->judhul ?? ''),
                    'urip'         => (bool) $b->urip,
                    'wektu_terbit' => $b->wektu_terbit
                        ? Carbon::parse($b->wektu_terbit)->toIso8601String()
                        : null,
                    'updated_at'   => $b->updated_at
                        ? Carbon::parse($b->updated_at)->toIso8601String()
                        : null,
                ])
                ->values()
                ->all();
        }

        if ($this->allows($role, [UserRole::SUPERADMIN, UserRole::ADMIN_UMUM])) {
            $blocks['kegiatan'] = $this->upcomingKegiatan();
        }

        if ($role === UserRole::SUPERADMIN && Schema::hasTable('userloginlogs')) {
            $blocks['logins'] = DB::table('userloginlogs AS l')
                ->join('users AS u', 'u.id', '=', 'l.user_id')
                ->orderByDesc('l.logged_in_at')
                ->limit(7)
                ->get([
                    'u.name',
                    'u.role',
                    'l.logged_in_at',
                    'l.device',
                    'l.ip_address',
                ])
                ->map(static fn(object $l): array => [
                    'name'         => (string) ($l->name ?? ''),
                    'role'         => (string) ($l->role ?? ''),
                    'logged_in_at' => $l->logged_in_at
                        ? Carbon::parse($l->logged_in_at)->toIso8601String()
                        : null,
                    'device'       => $l->device ? (string) $l->device : null,
                    'ip_address'   => $l->ip_address ? (string) $l->ip_address : null,
                ])
                ->values()
                ->all();
        }

        return $blocks;
    }

    /**
     * Mengambil agenda kegiatan mendatang secara aman terhadap variasi nama kolom.
     *
     * @return list<array{title:string,day:string,month:string,meta:string}>
     */
    private function upcomingKegiatan(): array
    {
        try {
            $table = (new Kegiatan())->getTable();
            if (! Schema::hasTable($table)) {
                return [];
            }

            $titleCol = collect(['judhul', 'judul', 'nama', 'title'])
                ->first(fn($c) => Schema::hasColumn($table, $c));
            $dateCol = collect(['wektu_wiwit', 'wektu_mulai', 'tanggal', 'wektu_rampung', 'updated_at'])
                ->first(fn($c) => Schema::hasColumn($table, $c));

            $rows = Kegiatan::query()
                ->where('urip', true)
                ->where(function ($q) {
                    $q->whereNull('wektu_rampung')
                        ->orWhere('wektu_rampung', '>=', now());
                })
                ->orderBy($dateCol ?? 'id')
                ->limit(4)
                ->get();

            $items = [];
            foreach ($rows as $row) {
                $rawDate = $dateCol ? ($row->{$dateCol} ?? null) : null;
                $carbon  = $rawDate ? Carbon::parse($rawDate) : now();

                $items[] = [
                    'title' => (string) ($titleCol ? ($row->{$titleCol} ?? 'Agenda Kegiatan') : 'Agenda Kegiatan'),
                    'day'   => $carbon->format('d'),
                    'month' => $carbon->translatedFormat('M'),
                    'meta'  => $rawDate ? $carbon->translatedFormat('d F Y, H:i') . ' WIB' : 'Jadwal fleksibel',
                ];
            }

            return $items;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return array{primary:array{label:string,route:string,icon:string},secondary:?array{label:string,route:string,icon:string}}
     */
    private function primaryCta(UserRole $role): array
    {
        return match ($role) {
            UserRole::SUPERADMIN => [
                'primary'   => ['label' => 'Kelola Pengguna', 'route' => 'users', 'icon' => 'users'],
                'secondary' => ['label' => 'Lihat Insight', 'route' => 'report.index', 'icon' => 'chart'],
            ],
            UserRole::ADMIN_UMUM => [
                'primary'   => ['label' => 'Kelola Berita', 'route' => 'berita.index', 'icon' => 'news'],
                'secondary' => ['label' => 'Hero Section', 'route' => 'hero.index', 'icon' => 'layout'],
            ],
            UserRole::ADMIN_BERITA => [
                'primary'   => ['label' => 'Kelola Berita', 'route' => 'berita.index', 'icon' => 'news'],
                'secondary' => ['label' => 'Kelola FAQ', 'route' => 'faq.index', 'icon' => 'faq'],
            ],
            UserRole::ADMIN_LPM => [
                'primary'   => ['label' => 'Konten LPM', 'route' => 'lpm.index', 'icon' => 'shield'],
                'secondary' => ['label' => 'Akreditasi', 'route' => 'akreditasi.index', 'icon' => 'award'],
            ],
            UserRole::ADMIN_LPPM => [
                'primary'   => ['label' => 'Konten LPPM', 'route' => 'lppm.index', 'icon' => 'layers'],
                'secondary' => ['label' => 'Report & Insight', 'route' => 'report.index', 'icon' => 'chart'],
            ],
            default => [
                'primary'   => ['label' => 'Report & Insight', 'route' => 'report.index', 'icon' => 'chart'],
                'secondary' => null,
            ],
        };
    }

    /**
     * @return list<array{label:string,desc:string,route:string,icon:string,tone:string}>
     */
    private function quickActions(UserRole $role): array
    {
        return match ($role) {
            UserRole::SUPERADMIN => [
                ['label' => 'Manajemen Pengguna', 'desc' => 'Tambah akun & atur role admin', 'route' => 'users', 'icon' => 'users', 'tone' => 'purple'],
                ['label' => 'Report & Insight', 'desc' => 'Analisis kunjungan lengkap', 'route' => 'report.index', 'icon' => 'chart', 'tone' => 'blue'],
                ['label' => 'Kelola Berita', 'desc' => 'Tulis, sunting, dan jadwalkan rilis', 'route' => 'berita.index', 'icon' => 'news', 'tone' => 'green'],
                ['label' => 'Kelola FAQ', 'desc' => 'Perbarui pertanyaan & jawaban', 'route' => 'faq.index', 'icon' => 'faq', 'tone' => 'orange'],
            ],
            UserRole::ADMIN_UMUM => [
                ['label' => 'Hero Section', 'desc' => 'Atur banner utama beranda', 'route' => 'hero.index', 'icon' => 'layout', 'tone' => 'blue'],
                ['label' => 'Kelola Berita', 'desc' => 'Publikasi informasi & rilis resmi', 'route' => 'berita.index', 'icon' => 'news', 'tone' => 'green'],
                ['label' => 'Kelola FAQ', 'desc' => 'Bantu pengunjung dengan info cepat', 'route' => 'faq.index', 'icon' => 'faq', 'tone' => 'orange'],
                ['label' => 'Report & Insight', 'desc' => 'Pantau performa halaman publik', 'route' => 'report.index', 'icon' => 'chart', 'tone' => 'purple'],
            ],
            UserRole::ADMIN_BERITA => [
                ['label' => 'Kelola Berita', 'desc' => 'Susun & tayangkan berita terbaru', 'route' => 'berita.index', 'icon' => 'news', 'tone' => 'blue'],
                ['label' => 'Kelola FAQ', 'desc' => 'Kelola daftar tanya jawab publik', 'route' => 'faq.index', 'icon' => 'faq', 'tone' => 'orange'],
                ['label' => 'Report & Insight', 'desc' => 'Evaluasi trafik pembaca berita', 'route' => 'report.index', 'icon' => 'chart', 'tone' => 'green'],
            ],
            UserRole::ADMIN_LPM => [
                ['label' => 'Konten LPM', 'desc' => 'Perbarui profil & dokumen mutu', 'route' => 'lpm.index', 'icon' => 'shield', 'tone' => 'purple'],
                ['label' => 'Akreditasi', 'desc' => 'Kelola sertifikat & capaian mutu', 'route' => 'akreditasi.index', 'icon' => 'award', 'tone' => 'orange'],
                ['label' => 'Report & Insight', 'desc' => 'Lihat statistik kunjungan LPM', 'route' => 'report.index', 'icon' => 'chart', 'tone' => 'blue'],
            ],
            UserRole::ADMIN_LPPM => [
                ['label' => 'Konten LPPM', 'desc' => 'Publikasi riset & pengabdian', 'route' => 'lppm.index', 'icon' => 'layers', 'tone' => 'green'],
                ['label' => 'Report & Insight', 'desc' => 'Analisis kunjungan halaman LPPM', 'route' => 'report.index', 'icon' => 'chart', 'tone' => 'blue'],
            ],
            default => [],
        };
    }

    /** @param  list<UserRole>  $roles */
    private function allows(UserRole $role, array $roles): bool
    {
        return in_array($role, $roles, true);
    }
}
