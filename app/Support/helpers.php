<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

if (! function_exists('csp_nonce')) {
    function csp_nonce(): string
    {
        return (string) request()->attributes->get('csp_nonce', '');
    }
}

if (! function_exists('panel_route')) {
    function panel_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        $name = ltrim($name, '.');
        $suffix = preg_replace('/^(superadmin|admin)\./', '', $name) ?? $name;

        $user = Auth::user();
        $isSuper = $user instanceof User
            ? $user->isSuperAdmin()
            : request()->routeIs('superadmin.*');

        $primary  = ($isSuper ? 'superadmin.' : 'admin.') . $suffix;
        $fallback = ($isSuper ? 'admin.' : 'superadmin.') . $suffix;

        if (Route::has($primary)) {
            return route($primary, $parameters, $absolute);
        }

        if (Route::has($fallback)) {
            return route($fallback, $parameters, $absolute);
        }

        return route($name, $parameters, $absolute);
    }
}

if (! function_exists('panel_route_is')) {
    function panel_route_is(string ...$patterns): bool
    {
        $expanded = [];
        foreach ($patterns as $p) {
            $suffix = preg_replace('/^(superadmin|admin)\./', '', $p) ?? $p;
            $expanded[] = 'superadmin.' . $suffix;
            $expanded[] = 'admin.' . $suffix;
            $expanded[] = $p;
        }

        return request()->routeIs(...$expanded);
    }
}
