<?php

namespace App\Models;

use App\Auth\UserRole;
use App\Models\Landing\Menu;
use App\Models\Landing\MenuAccess;
use App\Models\Landing\Submenu;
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
     * Cache izin polymorphic per-request.
     *
     * @var array{
     *     menu_flags: array<int, array<string, bool>>,
     *     submenu_flags: array<int, array<string, bool>>,
     *     submenu_parents: array<int, int>,
     *     menu_tandhas: array<string, list<int>>,
     *     submenu_tandhas: array<string, list<int>>
     * }|null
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

        $raw = mb_strtolower(trim($menuTandha));
        if ($raw === '') {
            return false;
        }

        $scope = 'any';
        $key   = $raw;

        if (str_starts_with($raw, 'menu:')) {
            $scope = 'menu';
            $key   = substr($raw, 5);
        } elseif (str_starts_with($raw, 'submenu:')) {
            $scope = 'submenu';
            $key   = substr($raw, 8);
        }

        if ($key === '') {
            return false;
        }

        $map = $this->menuAccessMap();

        if ($scope !== 'menu') {
            foreach ($map['submenu_tandhas'][$key] ?? [] as $subId) {
                if ($this->flagAllows($map['submenu_flags'][$subId] ?? [], $ability)) {
                    return true;
                }
            }
        }

        if ($scope !== 'submenu') {
            foreach ($map['menu_tandhas'][$key] ?? [] as $menuId) {
                if ($this->flagAllows($map['menu_flags'][$menuId] ?? [], $ability)) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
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
     * ID Menu yang boleh tampil (termasuk menu induk dari submenu yang diizinkan).
     *
     * @return list<int>
     */
    public function accessibleMenuIds(string $ability = 'can_view'): array
    {
        if (! $this->canAccessPanel()) {
            return [];
        }

        if ($this->isSuperAdmin()) {
            return Menu::query()
                ->where('urip', true)
                ->pluck('id')
                ->map(static fn($id): int => (int)$id)
                ->all();
        }

        if (! preg_match('/^can_[a-z_]+$/', $ability)) {
            return [];
        }

        $map = $this->menuAccessMap();
        $ids = [];

        foreach ($map['menu_flags'] as $menuId => $flags) {
            if ($this->flagAllows($flags, $ability)) {
                $ids[$menuId] = true;
            }
        }

        foreach ($map['submenu_flags'] as $subId => $flags) {
            if ($this->flagAllows($flags, $ability) && isset($map['submenu_parents'][$subId])) {
                $ids[$map['submenu_parents'][$subId]] = true;
            }
        }

        return array_keys($ids);
    }

    /**
     * ID Submenu yang secara eksplisit diizinkan untuk role user.
     *
     * @return list<int>
     */
    public function accessibleSubmenuIds(string $ability = 'can_view'): array
    {
        if (! $this->canAccessPanel()) {
            return [];
        }

        if ($this->isSuperAdmin()) {
            return Submenu::query()
                ->where('urip', true)
                ->pluck('id')
                ->map(static fn($id): int => (int)$id)
                ->all();
        }

        if (! preg_match('/^can_[a-z_]+$/', $ability)) {
            return [];
        }

        $map = $this->menuAccessMap();
        $ids = [];

        foreach ($map['submenu_flags'] as $subId => $flags) {
            if ($this->flagAllows($flags, $ability)) {
                $ids[] = (int)$subId;
            }
        }

        return $ids;
    }

    /**
     * @return list<string>
     */
    public function accessibleMenuSlugs(string $ability = 'can_view'): array
    {
        if (! $this->canAccessPanel()) {
            return [];
        }

        if ($this->isSuperAdmin()) {
            $menuTandhas = Menu::query()->where('urip', true)->pluck('tandha')->all();
            $subTandhas  = Submenu::query()->where('urip', true)->pluck('tandha')->all();

            return array_values(array_unique(array_map(
                static fn($t): string => mb_strtolower(trim((string) $t)),
                array_merge($menuTandhas, $subTandhas)
            )));
        }

        if (! preg_match('/^can_[a-z_]+$/', $ability)) {
            return [];
        }

        $map   = $this->menuAccessMap();
        $slugs = [];

        foreach ($map['menu_tandhas'] as $tandha => $menuIds) {
            foreach ($menuIds as $id) {
                if ($this->flagAllows($map['menu_flags'][$id] ?? [], $ability)) {
                    $slugs[$tandha] = true;
                    break;
                }
            }
        }

        foreach ($map['submenu_tandhas'] as $tandha => $subIds) {
            foreach ($subIds as $id) {
                if ($this->flagAllows($map['submenu_flags'][$id] ?? [], $ability)) {
                    $slugs[$tandha] = true;
                    break;
                }
            }
        }

        return array_keys($slugs);
    }

    public function flushMenuAccessCache(): void
    {
        $this->menuAccessCache = null;
    }

    /**
     * @return array{
     *     menu_flags: array<int, array<string, bool>>,
     *     submenu_flags: array<int, array<string, bool>>,
     *     submenu_parents: array<int, int>,
     *     menu_tandhas: array<string, list<int>>,
     *     submenu_tandhas: array<string, list<int>>
     * }
     */
    private function menuAccessMap(): array
    {
        if ($this->menuAccessCache !== null) {
            return $this->menuAccessCache;
        }

        $empty = [
            'menu_flags'      => [],
            'submenu_flags'   => [],
            'submenu_parents' => [],
            'menu_tandhas'    => [],
            'submenu_tandhas' => [],
        ];

        $roleValue = $this->role?->value;
        if (! $roleValue) {
            return $this->menuAccessCache = $empty;
        }

        $menuMorph    = (new Menu())->getMorphClass();
        $submenuMorph = (new Submenu())->getMorphClass();

        $rows = MenuAccess::query()
            ->where('role', $roleValue)
            ->get();

        $menuRows    = [];
        $submenuRows = [];

        foreach ($rows as $row) {
            $type = (string)$row->menuable_type;
            $id   = (int)$row->menuable_id;

            if ($type === $menuMorph || $type === Menu::class) {
                $menuRows[$id] = $row;
            } elseif ($type === $submenuMorph || $type === Submenu::class) {
                $submenuRows[$id] = $row;
            }
        }

        $menuFlags      = [];
        $submenuFlags   = [];
        $submenuParents = [];
        $menuTandhas    = [];
        $submenuTandhas = [];

        if ($menuRows !== []) {
            $menus = Menu::query()
                ->whereIn('id', array_keys($menuRows))
                ->where('urip', true)
                ->get(['id', 'tandha']);

            foreach ($menus as $menu) {
                $id  = (int)$menu->id;
                $key = mb_strtolower(trim((string)$menu->tandha));

                $menuFlags[$id] = $this->extractAccessAbilities($menuRows[$id]);
                if ($key !== '') {
                    $menuTandhas[$key][] = $id;
                }
            }
        }

        if ($submenuRows !== []) {
            $submenus = Submenu::query()
                ->whereIn('id', array_keys($submenuRows))
                ->where('urip', true)
                ->whereHas('menu', static fn($q) => $q->where('urip', true))
                ->get(['id', 'menu_id', 'tandha']);

            foreach ($submenus as $sub) {
                $id  = (int)$sub->id;
                $key = mb_strtolower(trim((string)$sub->tandha));

                $submenuFlags[$id]   = $this->extractAccessAbilities($submenuRows[$id]);
                $submenuParents[$id] = (int)$sub->menu_id;

                if ($key !== '') {
                    $submenuTandhas[$key][] = $id;
                }
            }
        }

        return $this->menuAccessCache = [
            'menu_flags'      => $menuFlags,
            'submenu_flags'   => $submenuFlags,
            'submenu_parents' => $submenuParents,
            'menu_tandhas'    => $menuTandhas,
            'submenu_tandhas' => $submenuTandhas,
        ];
    }

    /**
     * @return array<string, bool>
     */
    private function extractAccessAbilities(MenuAccess $row): array
    {
        $flags = [];

        foreach ($row->getAttributes() as $col => $val) {
            if (str_starts_with($col, 'can_')) {
                $flags[$col] = (bool)$val;
            }
        }

        return $flags;
    }

    /**
     * @param  array<string, bool>  $flags
     */
    private function flagAllows(array $flags, string $ability): bool
    {
        return $flags === [] ? true : (bool) ($flags[$ability] ?? false);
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
