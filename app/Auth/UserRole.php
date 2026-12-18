<?php

namespace App\Auth;

enum UserRole: string
{
    case SUPERADMIN   = 'superadmin';
    case ADMIN_UMUM   = 'admin_umum';
    case ADMIN_BERITA = 'admin_berita';
    case ADMIN_LPM    = 'admin_lpm';
    case ADMIN_LPPM   = 'admin_lppm';
    case USER         = 'user';

    public function canAccessPanel(): bool
    {
        return $this !== self::USER;
    }

    public function isAdmin(): bool
    {
        return $this->canAccessPanel();
    }

    public function isSuperAdmin(): bool
    {
        return $this === self::SUPERADMIN;
    }

    public function dashboardRoute(): string
    {
        return match ($this) {
            self::SUPERADMIN => 'superadmin.dashboard',
            self::ADMIN_UMUM,
            self::ADMIN_BERITA,
            self::ADMIN_LPM,
            self::ADMIN_LPPM => 'admin.dashboard',
            self::USER       => 'landing',
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::SUPERADMIN   => 'Super Administrator',
            self::ADMIN_UMUM   => 'Admin Umum',
            self::ADMIN_BERITA => 'Admin Berita',
            self::ADMIN_LPM    => 'Admin LPM',
            self::ADMIN_LPPM   => 'Admin LPPM',
            self::USER         => 'Pengguna Umum',
        };
    }

    /**
     * Daftar role admin yang diatur lewat matriks akses menu (selain Superadmin).
     *
     * @return list<self>
     */
    public static function managedAdminRoles(): array
    {
        return [
            self::ADMIN_UMUM,
            self::ADMIN_BERITA,
            self::ADMIN_LPM,
            self::ADMIN_LPPM,
        ];
    }

    /**
     * Semua role yang boleh masuk ke dashboard panel.
     *
     * @return list<self>
     */
    public static function panelRoles(): array
    {
        return [
            self::SUPERADMIN,
            ...self::managedAdminRoles(),
        ];
    }

    /**
     * Opsi [value => label] siap pakai untuk dropdown form user & matriks akses menu.
     *
     * @return array<string, string>
     */
    public static function options(bool $panelOnly = false): array
    {
        $cases = $panelOnly ? self::panelRoles() : self::cases();
        $out   = [];

        foreach ($cases as $role) {
            $out[$role->value] = $role->label();
        }

        return $out;
    }

    public static function fromValue(?string $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return self::tryFrom(mb_strtolower(trim($value)));
    }
}
