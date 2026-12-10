<?php

namespace App\Observers\Landing\Menu;

use App\Models\Landing\Submenu;
use App\Services\Landing\MenuService;

class SubMenuObserver
{
    public function saved(Submenu $submenu): void
    {
        app(MenuService::class)->clearCache();
    }

    public function deleted(Submenu $submenu): void
    {
        app(MenuService::class)->clearCache();
    }

    public function restored(Submenu $submenu): void
    {
        app(MenuService::class)->clearCache();
    }

    public function forceDeleted(Submenu $submenu): void
    {
        $submenu->roleAccesses()->delete();
        app(MenuService::class)->clearCache();
    }
}