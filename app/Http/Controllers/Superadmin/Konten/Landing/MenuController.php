<?php

namespace App\Http\Controllers\Superadmin\Konten\Landing;

use App\Auth\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Akses\MenuRequest;
use App\Models\Landing\Menu;
use App\Models\Landing\Submenu;
use App\Services\Landing\MenuService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        $trashedCount = Menu::onlyTrashed()->count() + Submenu::onlyTrashed()->count();

        return view('superadmin.akses.menu.index', [
            'menus'        => $menus,
            'trashedCount' => $trashedCount,
            'roleLabels'   => UserRole::options(panelOnly: true),
        ]);
    }

    public function trashed(Request $request): View
    {
        $items = Menu::onlyTrashed()
            ->when($request->filled('q'), function ($q) use ($request) {
                $t = '%' . str_replace(['%', '_'], ['\%', '\_'], $request->string('q')->trim()->toString()) . '%';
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
            'assignableRoles' => UserRole::managedAdminRoleValues(),
            'roleLabels'      => UserRole::options(panelOnly: true),
        ]);
    }

    public function store(MenuRequest $request): RedirectResponse
    {
        $data  = $request->validated();
        $roles = $this->sanitizeRoles($data['roles'] ?? []);
        unset($data['roles']);

        DB::transaction(function () use ($data, $roles) {
            $menu = Menu::query()->create($data);
            $menu->syncRoles($roles);
        });

        $this->flushMenuCache();

        return redirect()
            ->route('superadmin.menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        $menu->load('roleAccesses:id,menuable_type,menuable_id,role');

        return view('superadmin.akses.menu.form', [
            'item'            => $menu,
            'assignableRoles' => UserRole::managedAdminRoleValues(),
            'roleLabels'      => UserRole::options(panelOnly: true),
        ]);
    }

    public function update(MenuRequest $request, Menu $menu): RedirectResponse
    {
        $data  = $request->validated();
        $roles = $this->sanitizeRoles($data['roles'] ?? []);
        unset($data['roles']);

        DB::transaction(function () use ($menu, $data, $roles) {
            $menu->update($data);
            $menu->syncRoles($roles);
        });

        $this->flushMenuCache();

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
        DB::transaction(function () {
            Menu::onlyTrashed()->get()->each->forceDelete();
        });

        $this->flushMenuCache();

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

            return response()->json([
                'ok'    => true,
                'field' => $field,
                'value' => $menu->{$field},
            ]);
        }

        $menu->toggleUrip();

        return back()->with('success', $menu->urip ? 'Menu diaktifkan.' : 'Menu dinonaktifkan.');
    }

    /**
     * @param  mixed  $rawRoles
     * @return list<string>
     */
    private function sanitizeRoles(mixed $rawRoles): array
    {
        if (! is_array($rawRoles)) {
            return [];
        }

        return array_values(array_intersect(
            array_map(static fn($r): string => mb_strtolower(trim((string) $r)), $rawRoles),
            UserRole::managedAdminRoleValues()
        ));
    }

    private function flushMenuCache(): void
    {
        $this->menuService->bumpNavVersion();
        $this->menuService->clearCache();
    }
}