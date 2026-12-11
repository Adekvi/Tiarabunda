<?php

namespace App\Auth;

enum UserRole: string
{
    case SUPERADMIN = 'superadmin';
    case ADMIN      = 'admin';
    case OPERATOR   = 'operator';
    case USER       = 'user';

    public function canAccessPanel(): bool
    {
        return in_array($this, [
            self::SUPERADMIN,
            self::ADMIN,
            self::OPERATOR,
        ], true);
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::SUPERADMIN => 'superadmin.dashboard',
            self::ADMIN, self::OPERATOR => 'admin.dashboard',
            default => 'landing',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::SUPERADMIN => 'Super Administrator',
            self::ADMIN      => 'Administrator',
            self::OPERATOR   => 'Operator Konten',
            self::USER       => 'Pengguna Umum',
        };
    }
}
