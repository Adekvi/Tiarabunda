<?php

namespace App\Http\Controllers\Superadmin\Konten\Landing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Akses\MenuRequest;
use App\Http\Controllers\Superadmin\User\UserManagementController;
use App\Models\Landing\Menu;
use App\Services\Landing\MenuService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function __construct(private readonly MenuService $menuService) {}

    public function index(Request $request): View
    {
        $menus = Menu::query()
            ->with([
                'roleAccesses:id,menuable_type,menuable_id,role',
                'submenus' => fn($q) => $q
                    ->with('roleAccesses:id,menuable_type,menuable_id,role')
                    ->ordered(),
            ])
            ->ordered()
            ->get();

        $trashedCount = Menu::onlyTrashed()->count() + \App\Models\Landing\Submenu::onlyTrashed()->count();

        return view('superadmin.akses.menu.index', [
            'menus'        => $menus,
            'trashedCount' => $trashedCount,
        ]);
    }

    public function trashed(Request $request): View
    {
        $items = Menu::onlyTrashed()
            ->when($request->filled('q'), function ($q) use ($request) {
                $t = '%' . str_replace(['%', '_'], ['\%', '\_'], $request->string('q')->trim()) . '%';
                $q->where('judhul', 'like', $t);
            })
            ->orderByDesc('deleted_at')
            ->paginate(15)
            ->withQueryString();

        return view('superadmin.akses.menu.index', [
            'items'   => $items,
            'trashed' => true,
        ]);
    }

    public function create(): View
    {
        return view('superadmin.akses.menu.form', [
            'item'            => new Menu([
                'urutan'        => 0,
                'urip'          => true,
                'tampil_ngarep' => true,
                'tampil_admin'  => false,
            ]),
            'assignableRoles' => $this->assignableRoles(),
        ]);
    }

    public function store(MenuRequest $request): RedirectResponse
    {
        $data  = $request->validated();
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $menu = Menu::query()->create($data);
        $menu->syncRoles($roles);

        $this->menuService->clearCache();

        return redirect()
            ->route('superadmin.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        $menu->load('roleAccesses');

        return view('superadmin.akses.menu.form', [
            'item'            => $menu,
            'assignableRoles' => $this->assignableRoles(),
        ]);
    }

    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        $data  = $request->validated();
        $roles = $data['roles'] ?? [];
        unset($data['roles']);

        $menu->update($data);
        $menu->syncRoles($roles);

        $this->menuService->clearCache();

        return redirect()
            ->route('superadmin.menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete();

        return back()->with('success', 'Menu dipindahkan ke sampah.');
    }

    public function restore(int $id): RedirectResponse
    {
        Menu::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Menu berhasil dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Menu::onlyTrashed()->findOrFail($id)->forceDelete();

        return back()->with('success', 'Menu dihapus permanen.');
    }

    public function emptyTrash(): RedirectResponse
    {
        Menu::onlyTrashed()->get()->each->forceDelete();

        return back()->with('success', 'Sampah menu dikosongkan.');
    }

    public function toggle(Request $request, Menu $menu)
    {
        if ($request->expectsJson()) {
            $data = $request->validate([
                'field' => 'nullable|in:urip,tampil_ngarep,tampil_admin',
                'value' => 'nullable|boolean',
            ]);

            $field = $data['field'] ?? 'urip';
            $menu->{$field} = array_key_exists('value', $data)
                ? (bool) $data['value']
                : ! $menu->{$field};
            $menu->save();

            $this->menuService->clearCache();

            return response()->json([
                'ok'    => true,
                'field' => $field,
                'value' => $menu->{$field},
            ]);
        }

        $menu->toggleUrip();
        $this->menuService->clearCache();

        return back()->with('success', $menu->urip ? 'Menu diaktifkan.' : 'Menu dinonaktifkan.');
    }

    private function assignableRoles(): array
    {
        return array_diff(
            array_keys(UserManagementController::ROLES),
            ['superadmin']
        );
    }
}
