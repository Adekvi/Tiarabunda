<?php

namespace App\Observers\Landing\Menu;

use App\Models\Landing\Menu;
use App\Services\Landing\MenuService;

class MenuObserver
{
    public function saved(Menu $menu): void
    {
        app(MenuService::class)->clearCache();
    }

    public function deleted(Menu $menu): void
    {
        app(MenuService::class)->clearCache();
    }

    public function restored(Menu $menu): void
    {
        app(MenuService::class)->clearCache();
    }

    public function forceDeleted(Menu $menu): void
    {
        $menu->roleAccesses()->delete();
        app(MenuService::class)->clearCache();
    }
}
