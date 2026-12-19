<?php

namespace App\Auth;

use InvalidArgumentException;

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
     * @return list<string>
     */
    public static function managedAdminRoleValues(): array
    {
        return array_map(
            static fn(self $role): string => $role->value,
            self::managedAdminRoles()
        );
    }

    /**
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

    public static function sortOrderCaseSql(string $column = 'role'): string
    {
        if (! preg_match('/^[a-z_][a-z0-9_.]*$/i', $column)) {
            throw new InvalidArgumentException('Nama kolom pengurutan role tidak valid.');
        }

        $branches = [];
        $pos      = 1;

        foreach (self::cases() as $role) {
            $branches[] = "WHEN '{$role->value}' THEN {$pos}";
            $pos++;
        }

        return "CASE {$column} " . implode(' ', $branches) . ' ELSE 99 END';
    }

    public static function fromValue(?string $value): ?self
    {
        if ($value === null) {
            return null;
        }

        return self::tryFrom(mb_strtolower(trim($value)));
    }

    /**
     * @return list<string>
     */
    public static function rolesWithAccess(string $module): array
    {
        return match ($module) {
            'umum'   => [self::SUPERADMIN->value, self::ADMIN_UMUM->value],
            'berita' => [self::SUPERADMIN->value, self::ADMIN_BERITA->value],
            'lpm'    => [self::SUPERADMIN->value, self::ADMIN_LPM->value],
            'lppm'   => [self::SUPERADMIN->value, self::ADMIN_LPPM->value],
            'report' => [
                self::SUPERADMIN->value,
                self::ADMIN_UMUM->value,
                self::ADMIN_BERITA->value,
                self::ADMIN_LPM->value,
                self::ADMIN_LPPM->value,
            ],
            default  => [self::SUPERADMIN->value],
        };
    }
}
