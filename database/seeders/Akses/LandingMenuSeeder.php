<?php

namespace Database\Seeders\Akses;

use App\Models\Landing\Menu;
use App\Models\Landing\Submenu;
use App\Services\Landing\MenuService;
use Illuminate\Database\Seeder;

class LandingMenuSeeder extends Seeder
{
    public function run(): void
    {
        $landingMenus = config('landing.menus', []);
        $order = 0;

        foreach ($landingMenus as $slug => $item) {
            $order += 10;
            $title = $item['t'] ?? ucfirst($slug);
            $customUrl = $item['href'] ?? ($item['link'] ?? null);
            $menuActive = (bool) ($item['urip'] ?? true);

            $existing = Menu::withTrashed()->where('tandha', $slug)->first();

            if ($existing) {
                $existing->fill([
                    'judhul'        => $title,
                    'urip'          => $menuActive,
                    'tampil_ngarep' => true,
                    'deleted_at'    => null,
                ]);
                if ($customUrl && blank($existing->rute)) {
                    $existing->rute = $customUrl;
                }
                $existing->save();
                $menu = $existing;
            } else {
                $menu = Menu::create([
                    'judhul'        => $title,
                    'tandha'        => $slug,
                    'urutan'        => $order,
                    'urip'          => $menuActive,
                    'tampil_ngarep' => true,
                    'tampil_admin'  => false,
                    'ikon'          => 'layout',
                    'rute'          => $customUrl,
                ]);
            }

            if (! empty($item['subs']) && is_array($item['subs'])) {
                $subOrder = 0;
                foreach ($item['subs'] as $subSlug => $sub) {
                    $subOrder += 10;
                    $subActive = (bool) ($sub['urip'] ?? true);

                    $existingSub = Submenu::withTrashed()
                        ->where('menu_id', $menu->id)
                        ->where('tandha', $subSlug)
                        ->first();

                    if ($existingSub) {
                        $existingSub->fill([
                            'judhul'        => $sub['t'] ?? $existingSub->judhul,
                            'sub_judhul'    => $sub['sub'] ?? $existingSub->sub_judhul,
                            'blok_isi'      => $sub['blocks'] ?? $existingSub->blok_isi,
                            'urip'          => $subActive,
                            'tampil_ngarep' => true,
                            'deleted_at'    => null,
                        ]);
                        $existingSub->save();
                    } else {
                        Submenu::create([
                            'menu_id'       => $menu->id,
                            'judhul'        => $sub['t'] ?? ucfirst($subSlug),
                            'tandha'        => $subSlug,
                            'sub_judhul'    => $sub['sub'] ?? null,
                            'urutan'        => $subOrder,
                            'urip'          => $subActive,
                            'tampil_ngarep' => true,
                            'tampil_admin'  => false,
                            'ikon'          => null,
                            'rute'          => null,
                            'blok_isi'      => $sub['blocks'] ?? [],
                        ]);
                    }
                }
            }
        }

        app(MenuService::class)->clearCache();
    }
}
