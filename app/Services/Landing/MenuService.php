<?php

namespace App\Services\Landing;

use App\Auth\UserRole;
use App\Models\Landing\Menu;
use App\Models\Landing\MenuAccess;
use App\Models\Landing\Submenu;
use App\Models\Pendidikan\Program\Fakultas;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class MenuService
{
    private const CACHE_KEY          = 'landing.nav.v2';
    private const FAKULTAS_CACHE_KEY = 'landing.nav.fakultas.v3';
    private const CACHE_TTL          = 600;
    private const VERSION_KEY        = 'admin.nav.version';

    public function navigation(): Collection
    {
        $menusArray = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            $rows = Menu::query()
                ->active()
                ->forLanding()
                ->ordered()
                ->select([
                    'id',
                    'judhul',
                    'tandha',
                    'urutan',
                    'urip',
                    'rute',
                    'is_pemisah'
                ])
                ->with([
                    'activeSubmenus:id,menu_id,judhul,tandha,sub_judhul,urutan,urip,rute',
                ])
                ->get();

            return $rows
                ->filter(function (Menu $m) {
                    if ($this->isSeparator($m)) {
                        return false;
                    }

                    return $m->activeSubmenus->isNotEmpty() || filled($m->rute) || $m->tandha === 'beranda';
                })
                ->map(fn(Menu $m) => [
                    'id'             => $m->id,
                    'judhul'         => $m->judhul,
                    'tandha'         => $m->tandha,
                    'urutan'         => $m->urutan,
                    'urip'           => $m->urip,
                    'rute'           => $m->rute,
                    'activeSubmenus' => $m->activeSubmenus->map(fn($s) => [
                        'id'         => $s->id,
                        'menu_id'    => $s->menu_id,
                        'judhul'     => $s->judhul,
                        'tandha'     => $s->tandha,
                        'sub_judhul' => $s->sub_judhul,
                        'urutan'     => $s->urutan,
                        'urip'       => $s->urip,
                        'rute'       => $s->rute,
                    ])->toArray(),
                ])
                ->values()
                ->toArray();
        });

        return collect($menusArray)->map(function ($m) {
            $menuObj                 = (object) $m;
            $menuObj->activeSubmenus = collect($m['activeSubmenus'])->map(fn($s) => (object) $s);

            return $menuObj;
        });
    }

    public function adminSidebar(?string $role, bool $showAll = false): Collection
    {
        $normalizedRole = $role !== null ? mb_strtolower(trim($role)) : '';
        $bypass         = $showAll || $normalizedRole === UserRole::SUPERADMIN->value;

        if (! $bypass) {
            $enum = UserRole::fromValue($normalizedRole);
            if (! $enum || ! $enum->canAccessPanel()) {
                return collect();
            }
        }

        $version  = (int) Cache::get(self::VERSION_KEY, 1);
        $cacheKey = $bypass
            ? "admin.nav.v{$version}.all"
            : "admin.nav.v{$version}.role.{$normalizedRole}";

        $menusArray = Cache::remember($cacheKey, self::CACHE_TTL, function () use ($normalizedRole, $bypass) {
            $allowedMenuMap    = [];
            $allowedSubmenuMap = [];

            if (! $bypass) {
                [$allowedMenuMap, $allowedSubmenuMap] = $this->resolveRoleAccessMaps($normalizedRole);

                if ($allowedMenuMap === []) {
                    return [];
                }
            }

            $rows = Menu::query()
                ->active()
                ->forAdmin()
                ->ordered()
                ->select([
                    'id',
                    'judhul',
                    'tandha',
                    'urutan',
                    'urip',
                    'ikon',
                    'rute',
                    'is_pemisah'
                ])
                ->with([
                    'adminSubmenus' => static fn($q) => $q->select([
                        'id',
                        'menu_id',
                        'judhul',
                        'tandha',
                        'urutan',
                        'urip',
                        'tampil_admin',
                        'ikon',
                        'rute',
                    ]),
                ])
                ->get();

            $items = [];

            foreach ($rows as $m) {
                if ($this->isSeparator($m)) {
                    $items[] = [
                        'type'   => 'sep',
                        'judhul' => $m->judhul,
                        'tandha' => $m->tandha,
                    ];
                    continue;
                }

                if ($m->adminSubmenus->isNotEmpty()) {
                    if (! $bypass && ! isset($allowedMenuMap[(int) $m->id])) {
                        continue;
                    }

                    $children = $bypass
                        ? $m->adminSubmenus
                        : $m->adminSubmenus->filter(
                            static fn($s) => isset($allowedSubmenuMap[(int) $s->id])
                        );

                    if ($children->isEmpty()) {
                        continue;
                    }

                    $items[] = [
                        'type'     => 'group',
                        'judhul'   => $m->judhul,
                        'tandha'   => $m->tandha,
                        'ikon'     => $m->ikon,
                        'children' => $children->map(static fn($s) => [
                            'judhul' => $s->judhul,
                            'tandha' => $s->tandha,
                            'ikon'   => $s->ikon,
                            'rute'   => $s->rute,
                        ])->values()->toArray(),
                    ];
                    continue;
                }

                if (! filled($m->rute)) {
                    continue;
                }

                if (! $bypass && ! isset($allowedMenuMap[(int) $m->id])) {
                    continue;
                }

                $items[] = [
                    'type'   => 'link',
                    'judhul' => $m->judhul,
                    'tandha' => $m->tandha,
                    'ikon'   => $m->ikon,
                    'rute'   => $m->rute,
                ];
            }

            return $this->pruneEmptySeparators($items);
        });

        return collect($menusArray)->map(fn($item) => $this->decorateNavItem((object) $item, $bypass));
    }

    /**
     * @return array{0: array<int, true>, 1: array<int, true>}
     */
    private function resolveRoleAccessMaps(string $role): array
    {
        $menuMorph    = (new Menu())->getMorphClass();
        $submenuMorph = (new Submenu())->getMorphClass();

        $rows = MenuAccess::query()
            ->where('role', $role)
            ->get(['menuable_type', 'menuable_id']);

        $menuMap    = [];
        $submenuMap = [];

        foreach ($rows as $row) {
            $type = (string) $row->menuable_type;
            $id   = (int) $row->menuable_id;

            if ($type === $menuMorph || $type === Menu::class) {
                $menuMap[$id] = true;
            } elseif ($type === $submenuMorph || $type === Submenu::class) {
                $submenuMap[$id] = true;
            }
        }

        return [$menuMap, $submenuMap];
    }

    /**
     * Buang separator kosong (tanpa item yang terlihat di bawahnya), berurutan, atau menggantung di akhir.
     *
     * @param  list<array<string, mixed>>  $items
     * @return list<array<string, mixed>>
     */
    private function pruneEmptySeparators(array $items): array
    {
        $result     = [];
        $pendingSep = null;

        foreach ($items as $item) {
            if (($item['type'] ?? null) === 'sep') {
                $pendingSep = $item;
                continue;
            }

            if ($pendingSep !== null) {
                $result[]   = $pendingSep;
                $pendingSep = null;
            }

            $result[] = $item;
        }

        return $result;
    }

    private function isSeparator(Menu $menu): bool
    {
        return (bool) ($menu->is_pemisah ?? false) || str_starts_with((string) $menu->tandha, 'sep-');
    }

    private function decorateNavItem(object $item, bool $isSuperAdmin = true): object
    {
        if ($item->type === 'group') {
            $item->children = collect($item->children ?? [])
                ->map(fn($c) => $this->decorateLink((object) $c, $isSuperAdmin));
            $item->active = $item->children->contains(fn($c) => $c->active);

            return $item;
        }

        if ($item->type === 'link') {
            return $this->decorateLink($item, $isSuperAdmin);
        }

        return $item;
    }

    private function resolveRouteName(string $routeName, bool $isSuperAdmin): string
    {
        $routeName = trim($routeName);

        if ($routeName === '' || $isSuperAdmin) {
            return $routeName;
        }

        if (str_starts_with($routeName, 'superadmin.')) {
            $adminCandidate = 'admin.' . substr($routeName, strlen('superadmin.'));
            if (Route::has($adminCandidate)) {
                return $adminCandidate;
            }
        }

        return $routeName;
    }

    private function decorateLink(object $link, bool $isSuperAdmin = true): object
    {
        $rawRoute   = (string) ($link->rute ?? '');
        $routeName  = $this->resolveRouteName($rawRoute, $isSuperAdmin);
        $hasRoute   = $routeName !== '' && Route::has($routeName);
        $link->href = $hasRoute ? route($routeName) : '#';

        if (! $hasRoute) {
            $link->active = false;

            return $link;
        }

        $pattern = str_ends_with($routeName, '.index')
            ? Str::beforeLast($routeName, '.index') . '.*'
            : $routeName . '.*';

        $link->active = request()->routeIs($routeName, $pattern);

        return $link;
    }

    public function getNavFakultas(): Collection
    {
        $fakultasArray = Cache::remember(self::FAKULTAS_CACHE_KEY, self::CACHE_TTL, function () {
            $rows = Fakultas::query()
                ->where('urip', true)
                ->whereNull('deleted_at')
                ->select([
                    'id',
                    'kodhe',
                    'tandha',
                    'jeneng',
                    'path_foto',
                    'urutan',
                    'urip'
                ])
                ->with([
                    'prodis' => fn($q) => $q
                        ->where('urip', true)
                        ->whereNull('deleted_at')
                        ->select([
                            'id',
                            'fakultas_id',
                            'tandha',
                            'jeneng',
                            'undhak',
                            'path_foto',
                            'urutan',
                            'urip'
                        ])
                        ->orderBy('urutan'),
                ])
                ->orderBy('urutan')
                ->get();

            return $rows->map(fn($f) => [
                'id'        => $f->id,
                'kodhe'     => $f->kodhe,
                'tandha'    => $f->tandha,
                'jeneng'    => $f->jeneng,
                'path_foto' => $f->path_foto,
                'urutan'    => $f->urutan,
                'urip'      => (bool) $f->urip,
                'prodis'    => $f->prodis->map(fn($p) => [
                    'id'          => $p->id,
                    'fakultas_id' => $p->fakultas_id,
                    'tandha'      => $p->tandha,
                    'jeneng'      => $p->jeneng,
                    'undhak'      => $p->undhak,
                    'path_foto'   => $p->path_foto,
                    'urutan'      => $p->urutan,
                    'urip'        => (bool) $p->urip,
                ])->values()->toArray(),
            ])->values()->toArray();
        });

        return collect($fakultasArray)->map(function ($f) {
            $obj         = (object) $f;
            $obj->prodis = collect($f['prodis'] ?? [])->map(fn($p) => (object) $p);

            return $obj;
        });
    }

    public function findPage(string $menuSlug, string $subSlug): ?Submenu
    {
        return Submenu::query()
            ->active()
            ->byTandha($subSlug)
            ->select([
                'id',
                'menu_id',
                'judhul',
                'tandha',
                'sub_judhul',
                'blok_isi',
                'urutan',
                'urip'
            ])
            ->whereHas('menu', fn($q) => $q->active()->byTandha($menuSlug)->forLanding())
            ->with(['menu:id,judhul,tandha,urip'])
            ->first();
    }

    public function bumpNavVersion(): void
    {
        if (! Cache::has(self::VERSION_KEY)) {
            Cache::forever(self::VERSION_KEY, 1);
        }

        Cache::increment(self::VERSION_KEY);
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(self::FAKULTAS_CACHE_KEY);
        Cache::forget('landing.nav.fakultas.v2');
        $this->bumpNavVersion();
    }
}
