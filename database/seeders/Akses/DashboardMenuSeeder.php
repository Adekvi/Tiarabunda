<?php

namespace Database\Seeders\Akses;

use App\Models\Landing\Menu;
use App\Models\Landing\MenuAccess;
use App\Models\Landing\Submenu;
use App\Services\Landing\MenuService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DashboardMenuSeeder extends Seeder
{
    public function run(): void
    {
        $nav = config('dashboard.nav', []);

        if (! is_array($nav) || $nav === []) {
            $this->command?->warn('config("dashboard.nav") kosong. Sinkronisasi menu dilewati agar tidak menghapus data.');
            return;
        }

        $landingMenus    = config('landing.menus', []);
        $landingMenus    = is_array($landingMenus) ? $landingMenus : [];
        $landingMenuKeys = array_keys($landingMenus);

        $hasPemisahCol = Schema::hasColumn('menus', 'is_pemisah');
        $menuTypes     = array_values(array_unique([(new Menu())->getMorphClass(), Menu::class]));
        $subTypes      = array_values(array_unique([(new Submenu())->getMorphClass(), Submenu::class]));

        DB::transaction(function () use ($nav, $landingMenus, $landingMenuKeys, $hasPemisahCol, $menuTypes, $subTypes) {
            $order                 = 0;
            $validMenuTandhas      = [];
            $validSubTandhasByMenu = [];

            foreach ($nav as $item) {
                $type = $item['type'] ?? 'link';
                $order += 10;

                if ($type === 'sep') {
                    $tandha = 'sep-' . Str::slug($item['tandha'] ?? ($item['label'] ?? 'section'));
                    $payload = [
                        'judhul'        => $item['label'] ?? 'Section',
                        'urutan'        => $order,
                        'urip'          => true,
                        'tampil_ngarep' => false,
                        'tampil_admin'  => true,
                        'ikon'          => null,
                        'rute'          => null,
                    ];

                    if ($hasPemisahCol) {
                        $payload['is_pemisah'] = true;
                    }

                    $menu = Menu::withTrashed()->updateOrCreate(['tandha' => $tandha], $payload);
                    if ($menu->trashed()) {
                        $menu->restore();
                    }

                    $validMenuTandhas[] = $tandha;
                    continue;
                }

                $tandha = filled($item['tandha'] ?? null)
                    ? Str::slug($item['tandha'])
                    : Str::slug($item['label'] ?? ($item['route'] ?? ''));

                if ($tandha === '') {
                    continue;
                }

                $isLandingShared = array_key_exists($tandha, $landingMenus);
                $routeValue      = $type === 'group' ? null : ($item['route'] ?? null);
                $existing        = Menu::withTrashed()->where('tandha', $tandha)->first();

                if ($existing) {
                    $payload = [
                        'urip'         => true,
                        'tampil_admin' => true,
                        'ikon'         => $item['icon'] ?? $existing->ikon,
                        'rute'         => $routeValue,
                    ];

                    if (! $isLandingShared && ! $existing->tampil_ngarep) {
                        $payload['judhul'] = $item['label'];
                        $payload['urutan'] = $order;
                    }

                    if ($hasPemisahCol) {
                        $payload['is_pemisah'] = false;
                    }

                    $existing->fill($payload)->save();
                    if ($existing->trashed()) {
                        $existing->restore();
                    }

                    $menu = $existing;
                } else {
                    $payload = [
                        'tandha'        => $tandha,
                        'judhul'        => $item['label'],
                        'urutan'        => $order,
                        'urip'          => true,
                        'tampil_ngarep' => false,
                        'tampil_admin'  => true,
                        'ikon'          => $item['icon'] ?? null,
                        'rute'          => $routeValue,
                    ];

                    if ($hasPemisahCol) {
                        $payload['is_pemisah'] = false;
                    }

                    $menu = Menu::create($payload);
                }

                $validMenuTandhas[] = $tandha;

                if ($type === 'group') {
                    $childOrder = 0;
                    $validSubs  = [];

                    foreach ($item['children'] ?? [] as $child) {
                        $childTandha = filled($child['tandha'] ?? null)
                            ? Str::slug($child['tandha'])
                            : Str::slug($child['label'] ?? ($child['route'] ?? ''));

                        if ($childTandha === '') {
                            continue;
                        }

                        $childOrder += 10;
                        $isSubLandingShared = array_key_exists($childTandha, $landingMenus[$tandha]['subs'] ?? []);
                        $existingSub        = Submenu::withTrashed()
                            ->where('menu_id', $menu->id)
                            ->where('tandha', $childTandha)
                            ->first();

                        if ($existingSub) {
                            $subPayload = [
                                'urip'         => true,
                                'tampil_admin' => true,
                                'ikon'         => $child['icon'] ?? $existingSub->ikon,
                                'rute'         => $child['route'] ?? null,
                            ];

                            if (! $isSubLandingShared && ! $existingSub->tampil_ngarep) {
                                $subPayload['judhul'] = $child['label'];
                                $subPayload['urutan'] = $childOrder;
                            }

                            $existingSub->fill($subPayload)->save();
                            if ($existingSub->trashed()) {
                                $existingSub->restore();
                            }
                        } else {
                            Submenu::create([
                                'menu_id'       => $menu->id,
                                'tandha'        => $childTandha,
                                'judhul'        => $child['label'],
                                'urutan'        => $childOrder,
                                'urip'          => true,
                                'tampil_ngarep' => false,
                                'tampil_admin'  => true,
                                'ikon'          => $child['icon'] ?? null,
                                'rute'          => $child['route'] ?? null,
                            ]);
                        }

                        $validSubs[] = $childTandha;
                    }

                    $validSubTandhasByMenu[$tandha] = $validSubs;
                }
            }

            $keepMenuTandhas = array_values(array_unique(array_merge($validMenuTandhas, $landingMenuKeys)));
            $obsoleteMenuIds = Menu::withTrashed()
                ->where('tampil_ngarep', false)
                ->whereNotIn('tandha', $keepMenuTandhas)
                ->pluck('id')
                ->all();

            if ($obsoleteMenuIds !== []) {
                $obsoleteChildIds = Submenu::withTrashed()
                    ->whereIn('menu_id', $obsoleteMenuIds)
                    ->pluck('id')
                    ->all();

                if ($obsoleteChildIds !== []) {
                    MenuAccess::query()
                        ->whereIn('menuable_type', $subTypes)
                        ->whereIn('menuable_id', $obsoleteChildIds)
                        ->delete();

                    Submenu::withTrashed()->whereIn('id', $obsoleteChildIds)->forceDelete();
                }

                MenuAccess::query()
                    ->whereIn('menuable_type', $menuTypes)
                    ->whereIn('menuable_id', $obsoleteMenuIds)
                    ->delete();

                Menu::withTrashed()->whereIn('id', $obsoleteMenuIds)->forceDelete();
            }

            Menu::withTrashed()
                ->where('tampil_admin', true)
                ->whereNotIn('tandha', $validMenuTandhas)
                ->update(['tampil_admin' => false]);

            foreach ($validSubTandhasByMenu as $menuTandha => $validSubTandhas) {
                $parentMenu = Menu::query()->where('tandha', $menuTandha)->first(['id']);
                if (! $parentMenu) {
                    continue;
                }

                $landingSubKeys = array_keys($landingMenus[$menuTandha]['subs'] ?? []);
                $keepSubKeys    = array_values(array_unique(array_merge($validSubTandhas, $landingSubKeys)));

                $obsoleteSubQuery = Submenu::withTrashed()
                    ->where('menu_id', $parentMenu->id)
                    ->where('tampil_ngarep', false);

                if ($keepSubKeys !== []) {
                    $obsoleteSubQuery->whereNotIn('tandha', $keepSubKeys);
                }

                $obsoleteSubIds = $obsoleteSubQuery->pluck('id')->all();

                if ($obsoleteSubIds !== []) {
                    MenuAccess::query()
                        ->whereIn('menuable_type', $subTypes)
                        ->whereIn('menuable_id', $obsoleteSubIds)
                        ->delete();

                    Submenu::withTrashed()->whereIn('id', $obsoleteSubIds)->forceDelete();
                }

                $detachSubQuery = Submenu::withTrashed()
                    ->where('menu_id', $parentMenu->id)
                    ->where('tampil_admin', true);

                if ($validSubTandhas !== []) {
                    $detachSubQuery->whereNotIn('tandha', $validSubTandhas);
                }

                $detachSubQuery->update(['tampil_admin' => false]);
            }
        });

        app(MenuService::class)->clearCache();
    }
}
