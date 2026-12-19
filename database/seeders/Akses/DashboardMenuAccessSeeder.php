<?php

namespace Database\Seeders\Akses;

use App\Auth\UserRole;
use App\Models\Landing\Menu;
use App\Models\Landing\MenuAccess;
use App\Models\Landing\Submenu;
use App\Services\Landing\MenuService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DashboardMenuAccessSeeder extends Seeder
{
    public function run(): void
    {
        $matrix = [
            UserRole::ADMIN_UMUM->value => [
                'menus' => [
                    'dashboard',
                    'layout',
                    'profil',
                    'pendidikan',
                    'layanan',
                    'informasi',
                    'report-insight',
                    'kalender',
                ],
                'submenus' => [
                    'layout' => [
                        'welcome-pop-up',
                        'hero-section',
                        'lokasi',
                        'testimoni',
                    ],
                    'profil' => [
                        'sejarah',
                        'visi-misi',
                        'sambutan',
                        'struktur',
                        'akreditasi',
                    ],
                    'pendidikan' => [
                        'program-pendidikan',
                        'program-studi',
                    ],
                    'layanan' => [
                        'perpustakaan',
                        'kemahasiswaan',
                        'beasiswa',
                        'akademik',
                        'pusat-karier',
                        'fasilitas',
                        'kerjasama',
                    ],
                    'informasi' => [
                        'berita-terbaru',
                        'kegiatan-kampus',
                        'faq',
                    ],
                ],
            ],

            UserRole::ADMIN_BERITA->value => [
                'menus' => [
                    'dashboard',
                    'informasi',
                    'report-insight',
                ],
                'submenus' => [
                    'informasi' => [
                        'berita-terbaru',
                        'faq',
                    ],
                ],
            ],

            UserRole::ADMIN_LPM->value => [
                'menus' => [
                    'dashboard',
                    'profil',
                    'lembaga',
                    'report-insight',
                ],
                'submenus' => [
                    'profil' => [
                        'akreditasi',
                    ],
                    'lembaga' => [
                        'lpm',
                    ],
                ],
            ],

            UserRole::ADMIN_LPPM->value => [
                'menus' => [
                    'dashboard',
                    'lembaga',
                    'report-insight',
                ],
                'submenus' => [
                    'lembaga' => [
                        'lppm',
                    ],
                ],
            ],
        ];

        $managedRoles = UserRole::managedAdminRoleValues();

        DB::transaction(function () use ($matrix, $managedRoles) {
            MenuAccess::query()->whereIn('role', $managedRoles)->delete();

            foreach ($matrix as $role => $rules) {
                if (! in_array($role, $managedRoles, true)) {
                    continue;
                }

                $menuCount = 0;
                $subCount  = 0;

                foreach ($rules['menus'] ?? [] as $menuTandha) {
                    $menu = Menu::query()
                        ->where('tampil_admin', true)
                        ->where('tandha', $menuTandha)
                        ->first(['id', 'tandha']);

                    if (! $menu) {
                        $this->command?->warn("[{$role}] Menu tandha '{$menuTandha}' tidak ditemukan.");
                        continue;
                    }

                    $menu->roleAccesses()->firstOrCreate(['role' => $role]);
                    $menuCount++;
                }

                foreach ($rules['submenus'] ?? [] as $parentTandha => $subTandhas) {
                    $parent = Menu::query()
                        ->where('tampil_admin', true)
                        ->where('tandha', $parentTandha)
                        ->first(['id', 'tandha']);

                    if (! $parent) {
                        $this->command?->warn("[{$role}] Menu induk '{$parentTandha}' tidak ditemukan.");
                        continue;
                    }

                    foreach ($subTandhas as $subTandha) {
                        $submenu = Submenu::query()
                            ->where('menu_id', $parent->id)
                            ->where('tampil_admin', true)
                            ->where('tandha', $subTandha)
                            ->first(['id', 'menu_id', 'tandha']);

                        if (! $submenu) {
                            $this->command?->warn("[{$role}] Submenu '{$parentTandha} -> {$subTandha}' tidak ditemukan.");
                            continue;
                        }

                        $submenu->roleAccesses()->firstOrCreate(['role' => $role]);
                        $subCount++;
                    }
                }

                $this->command?->info("[{$role}] {$menuCount} menu & {$subCount} submenu disinkronkan.");
            }
        });

        app(MenuService::class)->bumpNavVersion();
        app(MenuService::class)->clearCache();
    }
}
