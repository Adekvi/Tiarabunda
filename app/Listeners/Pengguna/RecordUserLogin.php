<?php

namespace App\Listeners\Pengguna;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\DB;

class RecordUserLogin
{
    public function handle(Login $event): void
    {
        $user = $event->user;

        // Jangan catat jika role bukan pengelola panel (akan langsung di-logout oleh LoginController)
        if (! in_array($user->role ?? 'user', ['superadmin', 'admin'], true)) {
            return;
        }

        $request = request();
        $userId = $user->getAuthIdentifier();
        $now = now();

        // Cegah duplikasi log jika event terpanggil berulang dalam 5 detik
        $alreadyLogged = DB::table('userloginlogs')
            ->where('user_id', $userId)
            ->where('logged_in_at', '>=', $now->copy()->subSeconds(5))
            ->exists();

        if ($alreadyLogged) {
            return;
        }

        $ua = (string) ($request?->userAgent() ?? '');

        DB::table('userloginlogs')->insert([
            'user_id'      => $userId,
            'ip_address'   => $request?->ip(),
            'device'       => $this->detectDevice($ua),
            'browser'      => $this->detectBrowser($ua),
            'user_agent'   => mb_substr($ua, 0, 500),
            'logged_in_at' => $now,
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);
    }

    private function detectDevice(string $ua): string
    {
        if (preg_match('/ipad|tablet/i', $ua)) {
            return 'tablet';
        }

        return preg_match('/mobi|android|iphone/i', $ua) ? 'mobile' : 'desktop';
    }

    private function detectBrowser(string $ua): string
    {
        return match (true) {
            str_contains($ua, 'Edg/') => 'Microsoft Edge',
            str_contains($ua, 'OPR/'), str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'Chrome/') => 'Google Chrome',
            str_contains($ua, 'Firefox/') => 'Mozilla Firefox',
            str_contains($ua, 'Safari/') && ! str_contains($ua, 'Chrome/') => 'Safari',
            default => 'Lainnya',
        };
    }
}
