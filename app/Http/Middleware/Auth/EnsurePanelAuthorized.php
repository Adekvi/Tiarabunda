<?php

namespace App\Http\Middleware\Auth;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePanelAuthorized
{
    public function handle(
        Request $request,
        Closure $next,
        ?string $type = null,
        ?string $param = null,
        string $ability = 'can_view'
    ): Response {
        /** @var \App\Models\User|null $user */
        $user = $request->user();

        if (! $user || ! $user->canAccessPanel()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Sesi berakhir atau akun Anda tidak memiliki akses.',
            ]);
        }

        $expectedFingerprint = $request->session()->get('_auth_fingerprint');
        $currentFingerprint  = hash('sha256', (string) $request->userAgent());

        if (! $expectedFingerprint && Auth::viaRemember()) {
            $request->session()->put('_auth_fingerprint', $currentFingerprint);
        } elseif ($expectedFingerprint && ! hash_equals($expectedFingerprint, $currentFingerprint)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Perubahan perangkat terdeteksi. Silakan masuk kembali.',
            ]);
        }

        if ($type === 'superadmin' && ! $user->isSuperAdmin()) {
            abort(403, 'Akses khusus Super Administrator.');
        }

        if ($type === 'role') {
            $allowedRoles = array_values(array_filter(
                array_map('trim', explode('|', (string) $param))
            ));

            if ($allowedRoles === [] || (! $user->isSuperAdmin() && ! $user->hasRole(...$allowedRoles))) {
                abort(403, 'Anda tidak memiliki hak akses role untuk halaman ini.');
            }
        }

        if ($type === 'menu') {
            $menuTandhas = array_values(array_filter(
                array_map('trim', explode('|', (string) $param))
            ));

            if ($menuTandhas === [] || ! $user->hasAnyMenuAccess($menuTandhas, $ability)) {
                abort(403, 'Anda tidak memiliki hak akses untuk modul ini.');
            }
        }

        return $next($request);
    }
}
