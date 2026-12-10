<?php

namespace Database\Seeders\Akses;

use App\Models\Landing\Menu;
use App\Models\Landing\Submenu;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DashboardMenuSeeder extends Seeder
{
    public function run(): void
    {
        $nav = config('dashboard.nav', []);
        $order = 0;
        $hasPemisahCol = Schema::hasColumn('menus', 'is_pemisah');

        foreach ($nav as $item) {
            $type = $item['type'] ?? 'link';
            $order += 10;

            if ($type === 'sep') {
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

                Menu::query()->updateOrCreate(
                    ['tandha' => 'sep-' . Str::slug($item['label'] ?? 'section')],
                    $payload
                );
                continue;
            }

            if ($type === 'link') {
                $payload = [
                    'judhul'        => $item['label'],
                    'urutan'        => $order,
                    'urip'          => true,
                    'tampil_ngarep' => false,
                    'tampil_admin'  => true,
                    'ikon'          => $item['icon'] ?? null,
                    'rute'          => $item['route'] ?? null,
                ];

                if ($hasPemisahCol) {
                    $payload['is_pemisah'] = false;
                }

                Menu::query()->updateOrCreate(
                    ['tandha' => Str::slug($item['label'] ?? $item['route'])],
                    $payload
                );
                continue;
            }

            if ($type === 'group') {
                $payload = [
                    'judhul'        => $item['label'],
                    'urutan'        => $order,
                    'urip'          => true,
                    'tampil_ngarep' => false,
                    'tampil_admin'  => true,
                    'ikon'          => $item['icon'] ?? null,
                    'rute'          => null,
                ];

                if ($hasPemisahCol) {
                    $payload['is_pemisah'] = false;
                }

                $menu = Menu::query()->updateOrCreate(
                    ['tandha' => Str::slug($item['label'])],
                    $payload
                );

                $childOrder = 0;
                foreach ($item['children'] ?? [] as $child) {
                    $childOrder += 10;
                    Submenu::query()->updateOrCreate(
                        [
                            'menu_id' => $menu->id,
                            'tandha'  => Str::slug($child['label'] ?? $child['route']),
                        ],
                        [
                            'judhul'        => $child['label'],
                            'urutan'        => $childOrder,
                            'urip'          => true,
                            'tampil_ngarep' => false,
                            'tampil_admin'  => true,
                            'ikon'          => $child['icon'] ?? null,
                            'rute'          => $child['route'] ?? null,
                        ]
                    );
                }
            }
        }

        $validMenuTandhas = [];
        $validSubTandhasByMenu = [];

        foreach ($nav as $item) {
            $type = $item['type'] ?? 'link';

            if ($type === 'sep') {
                $validMenuTandhas[] = 'sep-' . Str::slug($item['label'] ?? 'section');
                continue;
            }

            $menuTandha = Str::slug($item['label'] ?? ($item['route'] ?? ''));
            $validMenuTandhas[] = $menuTandha;

            if ($type === 'group') {
                $validSubTandhasByMenu[$menuTandha] = collect($item['children'] ?? [])
                    ->map(fn($child) => Str::slug($child['label'] ?? ($child['route'] ?? '')))
                    ->all();
            }
        }

        Menu::withTrashed()
            ->where('tampil_ngarep', false)
            ->whereNotIn('tandha', $validMenuTandhas)
            ->forceDelete();

        foreach ($validSubTandhasByMenu as $menuTandha => $validSubTandhas) {
            $parentMenu = Menu::where('tandha', $menuTandha)->first();
            if ($parentMenu) {
                Submenu::withTrashed()
                    ->where('menu_id', $parentMenu->id)
                    ->where('tampil_ngarep', false)
                    ->whereNotIn('tandha', $validSubTandhas)
                    ->forceDelete();
            }
        }
    }
}
