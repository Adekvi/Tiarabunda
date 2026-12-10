<?php

namespace App\Observers\Landing\Menu;

use App\Models\Landing\MenuAccess;
use App\Services\Landing\MenuService;

class MenuAccessObserver
{
    public function saved(MenuAccess $access): void
    {
        app(MenuService::class)->bumpNavVersion();
        app(MenuService::class)->clearCache();
    }

    public function deleted(MenuAccess $access): void
    {
        app(MenuService::class)->bumpNavVersion();
        app(MenuService::class)->clearCache();
    }
}
