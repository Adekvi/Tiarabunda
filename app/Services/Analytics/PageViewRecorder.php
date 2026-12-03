<?php

namespace App\Services\Analytics;

use Illuminate\Support\Facades\DB;

class PageViewRecorder
{
    public function record(array $d, string $ua, string $host): void
    {
        if (preg_match('/bot|crawl|spider|slurp|facebookexternalhit|headless|lighthouse/i', $ua)) return;

        $path = '/' . trim(parse_url($d['path'], PHP_URL_PATH) ?: '/', '/');
        $parts = explode('/', trim($path, '/'));
        $menu = $parts[0] ?: 'home';
        if ($menu !== 'home' && ! in_array($menu, config('analytics.menus'), true)) return; // tolak path liar

        $refHost = ! empty($d['ref']) ? strtolower((string) parse_url($d['ref'], PHP_URL_HOST)) : null;

        DB::table('pageviews')->upsert(
            [[
                'uuid' => $d['id'],
                'visitor_hash' => hash_hmac('sha256', $d['v'], config('app.key')),
                'menu' => $menu,
                'submenu' => $parts[1] ?? null,
                'path' => mb_substr($path, 0, 191),
                'device' => $this->device($ua),
                'source' => $this->source($refHost, $host),
                'referrer_host' => $refHost ? mb_substr($refHost, 0, 120) : null,
                'duration' => $d['duration'] ?? null,
                'viewed_at' => now(),
            ]],
            ['uuid'],
            ['duration' => DB::raw('CASE WHEN VALUES(duration) IS NULL THEN duration
                ELSE GREATEST(COALESCE(duration,0), VALUES(duration)) END')]
        );
    }

    private function device(string $ua): string
    {
        if (preg_match('/ipad|tablet/i', $ua)) return 'tablet';
        return preg_match('/mobi|android|iphone/i', $ua) ? 'mobile' : 'desktop';
    }

    private function source(?string $ref, string $host): string
    {
        if (! $ref) return 'direct';
        if ($ref === strtolower($host)) return 'internal';
        if (preg_match('/google|bing|yahoo|duckduckgo|yandex/', $ref)) return 'search';
        if (preg_match('/facebook|instagram|tiktok|youtube|t\.co|twitter|x\.com|whatsapp|wa\.me|linkedin/', $ref)) return 'social';
        return 'referral';
    }
}
