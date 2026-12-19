<?php

namespace App\Observers\Landing\Menu;

use App\Models\Landing\Menu;
use App\Models\Landing\MenuAccess;
use App\Models\Landing\Submenu;
use App\Services\Landing\MenuService;

class MenuObserver
{
    public function saved(Menu $menu): void
    {
        $this->flush();
    }

    public function deleted(Menu $menu): void
    {
        $this->flush();
    }

    public function restored(Menu $menu): void
    {
        $this->flush();
    }

    public function forceDeleting(Menu $menu): void
    {
        $childIds = $menu->submenus()->withTrashed()->pluck('id')->all();

        if ($childIds !== []) {
            $subTypes = array_values(array_unique([(new Submenu())->getMorphClass(), Submenu::class]));
            MenuAccess::query()
                ->whereIn('menuable_type', $subTypes)
                ->whereIn('menuable_id', $childIds)
                ->delete();
        }

        $menu->roleAccesses()->delete();
    }

    public function forceDeleted(Menu $menu): void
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
