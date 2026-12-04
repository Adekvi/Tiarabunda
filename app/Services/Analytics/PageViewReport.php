<?php

namespace App\Services\Analytics;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PageViewReport
{
    public function build(string $period): array
    {
        $cfg = config("analytics.periods.$period");
        $from = now()->modify($cfg['from'])->startOfDay();
        $to = now();
        $ttl = 60;

        $cacheKey = "report:v2:$period:{$from->timestamp}:" . intdiv($to->timestamp, $ttl);

        $cached = Cache::remember($cacheKey, $ttl, function () use ($from, $to, $cfg) {
            $q = fn(): Builder => DB::table('pageviews')->whereBetween('viewed_at', [$from, $to]);
            $qe = (int) config('analytics.quick_exit_seconds', 10);

            $agg = "COUNT(*) AS views,
                    COUNT(DISTINCT visitor_hash) AS visitors,
                    ROUND(AVG(duration)) AS avg_duration,
                    ROUND(100 * SUM(duration < $qe) / NULLIF(COUNT(duration), 0), 1) AS quick_exit";

            $summary = $q()->selectRaw($agg)->first();

            return [
                'summary' => $summary ? (array) $summary : [
                    'views' => 0,
                    'visitors' => 0,
                    'avg_duration' => 0,
                    'quick_exit' => 0,
                ],
                'top' => $q()
                    ->selectRaw("menu, submenu, path, $agg")
                    ->groupBy('menu', 'submenu', 'path')
                    ->orderByDesc('views')
                    ->limit(50)
                    ->get()
                    ->map(static fn($row) => (array) $row)
                    ->all(),
                'series' => $this->series($q(), $cfg['bucket'])
                    ->map(static fn($row) => (array) $row)
                    ->all(),
                'devices' => $q()
                    ->selectRaw('device, COUNT(*) AS views, COUNT(DISTINCT visitor_hash) AS visitors')
                    ->groupBy('device')
                    ->get()
                    ->map(static fn($row) => (array) $row)
                    ->all(),
                'sources' => $q()
                    ->selectRaw('source, COUNT(*) AS views, COUNT(DISTINCT visitor_hash) AS visitors')
                    ->groupBy('source')
                    ->get()
                    ->map(static fn($row) => (array) $row)
                    ->all(),
            ];
        });

        return [
            'summary' => (object) ($cached['summary'] ?? []),
            'top' => collect($cached['top'] ?? [])->map(static fn($row) => (object) $row),
            'series' => collect($cached['series'] ?? [])->map(static fn($row) => (object) $row),
            'devices' => collect($cached['devices'] ?? [])->map(static fn($row) => (object) $row),
            'sources' => collect($cached['sources'] ?? [])->map(static fn($row) => (object) $row),
        ];
    }

    private function series(Builder $q, string $bucket): Collection
    {
        $expr = match ($bucket) {
            'hour' => "DATE_FORMAT(viewed_at,'%Y-%m-%d %H:00')",
            'day' => 'DATE(viewed_at)',
            'week' => 'YEARWEEK(viewed_at, 3)',
            'month' => "DATE_FORMAT(viewed_at,'%Y-%m')",
        };

        return $q->selectRaw("$expr AS bucket, COUNT(*) AS views, COUNT(DISTINCT visitor_hash) AS visitors")
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();
    }
}
