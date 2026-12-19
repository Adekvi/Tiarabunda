<?php

namespace Database\Seeders\Akses;

use App\Models\Landing\Menu;
use App\Models\Landing\Submenu;
use App\Services\Landing\MenuService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LandingMenuSeeder extends Seeder
{
    public function run(): void
    {
        $landingMenus = config('landing.menus', []);
        if (! is_array($landingMenus) || $landingMenus === []) {
            return;
        }

        $hasPemisahCol = Schema::hasColumn('menus', 'is_pemisah');
        $adminKeys     = $this->collectAdminTandhas();

        DB::transaction(function () use ($landingMenus, $hasPemisahCol, $adminKeys) {
            $order = 0;

            foreach ($landingMenus as $slug => $item) {
                $order += 10;
                $title         = $item['t'] ?? ucfirst($slug);
                $customUrl     = $item['href'] ?? ($item['link'] ?? null);
                $showOnLanding = (bool) ($item['urip'] ?? true);
                $isAdminMenu   = isset($adminKeys['menus'][$slug]);

                $existing = Menu::withTrashed()->where('tandha', $slug)->first();

                if ($existing) {
                    $keepGlobalActive = $existing->tampil_admin || $isAdminMenu;

                    $existing->fill([
                        'judhul'        => $title,
                        'urip'          => $keepGlobalActive ? true : $showOnLanding,
                        'tampil_ngarep' => $showOnLanding,
                    ]);

                    if ($hasPemisahCol) {
                        $existing->is_pemisah = false;
                    }

                    if ($customUrl && blank($existing->rute)) {
                        $existing->rute = $customUrl;
                    }

                    $existing->save();

                    if ($existing->trashed()) {
                        $existing->restore();
                    }

                    $menu = $existing;
                } else {
                    $payload = [
                        'judhul'        => $title,
                        'tandha'        => $slug,
                        'urutan'        => $order,
                        'urip'          => $isAdminMenu ? true : $showOnLanding,
                        'tampil_ngarep' => $showOnLanding,
                        'tampil_admin'  => false,
                        'ikon'          => 'layout',
                        'rute'          => $customUrl,
                    ];

                    if ($hasPemisahCol) {
                        $payload['is_pemisah'] = false;
                    }

                    $menu = Menu::create($payload);
                }

                if (! empty($item['subs']) && is_array($item['subs'])) {
                    $subOrder = 0;

                    foreach ($item['subs'] as $subSlug => $sub) {
                        $subOrder += 10;
                        $subShowOnLanding = (bool) ($sub['urip'] ?? true);
                        $isAdminSub       = isset($adminKeys['subs'][$slug][$subSlug]);

                        $existingSub = Submenu::withTrashed()
                            ->where('menu_id', $menu->id)
                            ->where('tandha', $subSlug)
                            ->first();

                        if ($existingSub) {
                            $keepSubGlobalActive = $existingSub->tampil_admin || $isAdminSub;

                            $existingSub->fill([
                                'judhul'        => $sub['t'] ?? $existingSub->judhul,
                                'sub_judhul'    => $sub['sub'] ?? $existingSub->sub_judhul,
                                'blok_isi'      => $sub['blocks'] ?? $existingSub->blok_isi,
                                'urip'          => $keepSubGlobalActive ? true : $subShowOnLanding,
                                'tampil_ngarep' => $subShowOnLanding,
                            ]);
                            $existingSub->save();

                            if ($existingSub->trashed()) {
                                $existingSub->restore();
                            }
                        } else {
                            Submenu::create([
                                'menu_id'       => $menu->id,
                                'judhul'        => $sub['t'] ?? ucfirst($subSlug),
                                'tandha'        => $subSlug,
                                'sub_judhul'    => $sub['sub'] ?? null,
                                'urutan'        => $subOrder,
                                'urip'          => $isAdminSub ? true : $subShowOnLanding,
                                'tampil_ngarep' => $subShowOnLanding,
                                'tampil_admin'  => false,
                                'ikon'          => null,
                                'rute'          => null,
                                'blok_isi'      => $sub['blocks'] ?? [],
                            ]);
                        }
                    }
                }
            }
        });

        app(MenuService::class)->clearCache();
    }

    /**
     * @return array{menus: array<string, true>, subs: array<string, array<string, true>>}
     */
    private function collectAdminTandhas(): array
    {
        $menus = [];
        $subs  = [];

        foreach (config('dashboard.nav', []) as $item) {
            if (($item['type'] ?? 'link') === 'sep') {
                continue;
            }

            $tandha = filled($item['tandha'] ?? null)
                ? Str::slug($item['tandha'])
                : Str::slug($item['label'] ?? ($item['route'] ?? ''));

            if ($tandha === '') {
                continue;
            }

            $menus[$tandha] = true;

            foreach ($item['children'] ?? [] as $child) {
                $childTandha = filled($child['tandha'] ?? null)
                    ? Str::slug($child['tandha'])
                    : Str::slug($child['label'] ?? ($child['route'] ?? ''));

                if ($childTandha !== '') {
                    $subs[$tandha][$childTandha] = true;
                }
            }
        }

        return ['menus' => $menus, 'subs' => $subs];
    }
}
