<?php

namespace App\Models;

use App\Auth\UserRole;
use App\Models\Landing\Menu;
use App\Models\Landing\MenuAccess;
use App\Models\Pengguna\Profile;
use App\Models\Pengguna\UserLoginLog;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'role',
        'is_active',
        'password',
        'theme_mode',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cache izin menu per-request: [tandha => [can_view => true, ...]]
     *
     * @var array<string, array<string, bool>>|null
     */
    private ?array $menuAccessCache = null;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
            'role'              => UserRole::class,
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === UserRole::SUPERADMIN;
    }

    public function isAdmin(): bool
    {
        return $this->role?->isAdmin() ?? false;
    }

    public function hasRole(UserRole|string ...$roles): bool
    {
        if (! $this->role) {
            return false;
        }

        foreach ($roles as $role) {
            $value = $role instanceof UserRole
                ? $role->value
                : mb_strtolower(trim($role));

            if ($this->role->value === $value) {
                return true;
            }
        }

        return false;
    }

    public function canAccessPanel(): bool
    {
        return $this->is_active && ($this->role?->canAccessPanel() ?? false);
    }

    /**
     * Cek apakah user memiliki izin pada `tandha` menu tertentu (tanpa query berulang).
     */
    public function hasMenuAccess(string $menuTandha, string $ability = 'can_view'): bool
    {
        if (! $this->canAccessPanel()) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        if (! preg_match('/^can_[a-z_]+$/', $ability)) {
            return false;
        }

        $key = mb_strtolower(trim($menuTandha));
        if ($key === '') {
            return false;
        }

        $map = $this->menuAccessMap();

        return (bool) ($map[$key][$ability] ?? false);
    }

    /**
     * Cek apakah user memiliki akses ke minimal salah satu `tandha` menu.
     *
     * @param  list<string>  $menuTandhas
     */
    public function hasAnyMenuAccess(array $menuTandhas, string $ability = 'can_view'): bool
    {
        foreach ($menuTandhas as $tandha) {
            if ($this->hasMenuAccess($tandha, $ability)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Ambil daftar `tandha` menu aktif yang boleh diakses user.
     *
     * @return list<string>
     */
    public function accessibleMenuSlugs(string $ability = 'can_view'): array
    {
        if (! $this->canAccessPanel()) {
            return [];
        }

        if ($this->isSuperAdmin()) {
            return Menu::query()
                ->where('urip', true)
                ->orderBy('urutan')
                ->pluck('tandha')
                ->map(fn($t) => mb_strtolower(trim((string) $t)))
                ->values()
                ->all();
        }

        if (! preg_match('/^can_[a-z_]+$/', $ability)) {
            return [];
        }

        $slugs = [];
        foreach ($this->menuAccessMap() as $tandha => $perms) {
            if (! empty($perms[$ability])) {
                $slugs[] = $tandha;
            }
        }

        return $slugs;
    }

    public function flushMenuAccessCache(): void
    {
        $this->menuAccessCache = null;
    }

    /**
     * @return array<string, array<string, bool>>
     */
    private function menuAccessMap(): array
    {
        if ($this->menuAccessCache !== null) {
            return $this->menuAccessCache;
        }

        $roleValue = $this->role?->value;
        if (! $roleValue) {
            return $this->menuAccessCache = [];
        }

        /** @var \Illuminate\Database\Eloquent\Collection<int, MenuAccess> $rows */
        $rows = MenuAccess::query()
            ->with('menu:id,tandha,urip')
            ->where('role', $roleValue)
            ->whereHas('menu', fn($q) => $q->where('urip', true))
            ->get();

        $map = [];

        foreach ($rows as $row) {
            $tandha = mb_strtolower(trim((string) ($row->menu?->tandha ?? '')));
            if ($tandha === '') {
                continue;
            }

            $perms = $map[$tandha] ?? [];
            foreach ($row->getAttributes() as $col => $val) {
                if (str_starts_with($col, 'can_')) {
                    $perms[$col] = ($perms[$col] ?? false) || (bool) $val;
                }
            }

            $map[$tandha] = $perms;
        }

        return $this->menuAccessCache = $map;
    }

    public function loginLogs(): HasMany
    {
        return $this->hasMany(UserLoginLog::class);
    }

    public function latestLogin(): HasOne
    {
        return $this->hasOne(UserLoginLog::class)->latestOfMany('logged_in_at');
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    protected function roleLabel(): Attribute
    {
        return Attribute::get(fn(): string => $this->role?->label() ?? 'Tidak Diketahui');
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->avatar_url);
    }

    protected function avatarFullUrl(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->avatar_full_url);
    }

    protected function phone(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->phone);
    }

    protected function position(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->position);
    }

    protected function address(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->address);
    }

    protected function bio(): Attribute
    {
        return Attribute::get(fn(): ?string => $this->profile?->bio);
    }
}
