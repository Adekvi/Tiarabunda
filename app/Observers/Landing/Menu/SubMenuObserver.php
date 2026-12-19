<?php

namespace App\Observers\Landing\Menu;

use App\Models\Landing\Submenu;
use App\Services\Landing\MenuService;

class SubMenuObserver
{
    public function saved(Submenu $submenu): void
    {
        $this->flush();
    }

    public function deleted(Submenu $submenu): void
    {
        $this->flush();
    }

    public function restored(Submenu $submenu): void
    {
        $this->flush();
    }

    public function forceDeleting(Submenu $submenu): void
    {
        $submenu->roleAccesses()->delete();
    }

    public function forceDeleted(Submenu $submenu): void
    {
        $this->flush();
    }

    private function flush(): void
    {
        $service = app(MenuService::class);
        $service->bumpNavVersion();
        $service->clearCache();
    }
}