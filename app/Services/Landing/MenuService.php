<?php

namespace App\Services\Landing;

use App\Models\Landing\Menu;
use App\Models\Landing\Submenu;
use App\Models\Pendidikan\Program\Fakultas;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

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
                ->select(['id', 'judhul', 'tandha', 'urutan', 'urip', 'rute'])
                ->with([
                    'activeSubmenus:id,menu_id,judhul,tandha,sub_judhul,urutan,urip,rute',
                ])
                ->get();

            return $rows
                ->filter(function (Menu $m) {
                    $isSep = (bool) ($m->is_pemisah ?? false) || str_starts_with((string) $m->tandha, 'sep-');
                    if ($isSep) {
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
            $menuObj = (object) $m;
            $menuObj->activeSubmenus = collect($m['activeSubmenus'])->map(fn($s) => (object) $s);

            return $menuObj;
        });
    }

    public function adminSidebar(?string $role, bool $showAll = false): Collection
    {
        $bypass   = $showAll || $role === 'superadmin';
        $version  = (int) Cache::get(self::VERSION_KEY, 1);
        $cacheKey = $bypass
            ? "admin.nav.v{$version}.all"
            : "admin.nav.v{$version}.role." . ($role ?? 'guest');

        $menusArray = Cache::remember($cacheKey, self::CACHE_TTL, function () use ($role, $bypass) {
            $query = Menu::query()
                ->active()
                ->forAdmin()
                ->ordered()
                ->select(['id', 'judhul', 'tandha', 'urutan', 'urip', 'ikon', 'rute', 'is_pemisah']);

            if (! $bypass) {
                $query->accessibleBy($role);
            }

            $rows = $query->with(['adminSubmenus' => function ($q) use ($role, $bypass) {
                if (! $bypass) {
                    $q->accessibleBy($role);
                }
            }])->get();

            return $rows
                ->filter(function (Menu $m) {
                    $isSep = (bool) ($m->is_pemisah ?? false) || str_starts_with((string) $m->tandha, 'sep-');
                    return $isSep || $m->adminSubmenus->isNotEmpty() || filled($m->rute);
                })
                ->map(function (Menu $m) {
                    $isSep = (bool) ($m->is_pemisah ?? false) || str_starts_with((string) $m->tandha, 'sep-');
                    if ($isSep) {
                        return ['type' => 'sep', 'judhul' => $m->judhul];
                    }

                    if ($m->adminSubmenus->isNotEmpty()) {
                        return [
                            'type'     => 'group',
                            'judhul'   => $m->judhul,
                            'ikon'     => $m->ikon,
                            'children' => $m->adminSubmenus->map(fn($s) => [
                                'judhul' => $s->judhul,
                                'ikon'   => $s->ikon,
                                'rute'   => $s->rute,
                            ])->values()->toArray(),
                        ];
                    }

                    return [
                        'type'   => 'link',
                        'judhul' => $m->judhul,
                        'ikon'   => $m->ikon,
                        'rute'   => $m->rute,
                    ];
                })
                ->values()
                ->toArray();
        });

        return collect($menusArray)->map(fn($item) => $this->decorateNavItem((object) $item));
    }

    private function decorateNavItem(object $item): object
    {
        if ($item->type === 'group') {
            $item->children = collect($item->children ?? [])
                ->map(fn($c) => $this->decorateLink((object) $c));
            $item->active = $item->children->contains(fn($c) => $c->active);
            return $item;
        }

        if ($item->type === 'link') {
            return $this->decorateLink($item);
        }

        return $item;
    }

    private function decorateLink(object $link): object
    {
        $hasRoute   = filled($link->rute) && Route::has($link->rute);
        $link->href = $hasRoute ? route($link->rute) : '#';
        $link->active = $hasRoute && request()->routeIs($link->rute . '*');

        return $link;
    }
    public function getNavFakultas(): Collection
    {
        $fakultasArray = Cache::remember(self::FAKULTAS_CACHE_KEY, self::CACHE_TTL, function () {
            $rows = Fakultas::query()
                ->where('urip', true)
                ->whereNull('deleted_at')
                ->select(['id', 'kodhe', 'tandha', 'jeneng', 'path_foto', 'urutan', 'urip'])
                ->with([
                    'prodis' => fn($q) => $q
                        ->where('urip', true)
                        ->whereNull('deleted_at')
                        ->select(['id', 'fakultas_id', 'tandha', 'jeneng', 'undhak', 'path_foto', 'urutan', 'urip'])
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
            $obj = (object) $f;
            $obj->prodis = collect($f['prodis'] ?? [])->map(fn($p) => (object) $p);

            return $obj;
        });
    }

    public function findPage(string $menuSlug, string $subSlug): ?Submenu
    {
        return Submenu::query()
            ->active()
            ->byTandha($subSlug)
            ->select(['id', 'menu_id', 'judhul', 'tandha', 'sub_judhul', 'blok_isi', 'urutan', 'urip'])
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
