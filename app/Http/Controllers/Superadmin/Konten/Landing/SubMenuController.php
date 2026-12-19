<?php

namespace App\Http\Controllers\Superadmin\Konten\Landing;

use App\Auth\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Akses\SubmenuRequest;
use App\Models\Landing\Menu;
use App\Models\Landing\Submenu;
use App\Services\Landing\MenuService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SubMenuController extends Controller
{
    public function __construct(private readonly MenuService $menuService) {}

    public function index(Request $request, Menu $menu): RedirectResponse
    {
        return redirect()->route('superadmin.menu.index');
    }

    public function trashed(Request $request, Menu $menu): View
    {
        $items = $menu->submenus()
            ->onlyTrashed()
            ->when($request->filled('q'), function ($q) use ($request) {
                $t = '%' . str_replace(['%', '_'], ['\%', '\_'], $request->string('q')->trim()->toString()) . '%';
                $q->where('judhul', 'like', $t);
            })
            ->orderByDesc('deleted_at')
            ->paginate(15)
            ->withQueryString();

        return view('superadmin.akses.menu.index', [
            'parentMenu' => $menu,
            'items'      => $items,
            'trashed'    => true,
        ]);
    }

    public function create(Menu $menu): View
    {
        return view('superadmin.akses.submenu.form', [
            'menu'            => $menu,
            'item'            => new Submenu([
                'menu_id'       => $menu->id,
                'urutan'        => ($menu->submenus()->max('urutan') ?? 0) + 1,
                'urip'          => true,
                'tampil_ngarep' => true,
                'tampil_admin'  => false,
            ]),
            'assignableRoles' => UserRole::managedAdminRoleValues(),
            'roleLabels'      => UserRole::options(panelOnly: true),
        ]);
    }

    public function store(SubmenuRequest $request, Menu $menu): RedirectResponse
    {
        $data  = $request->validated();
        $roles = $this->sanitizeRoles($data['roles'] ?? []);
        unset($data['roles']);

        $data['menu_id']  = $menu->id;
        $data['blok_isi'] = $this->normalizeBlocks($data['blok_isi'] ?? null);

        $submenu = DB::transaction(function () use ($data, $roles) {
            $created = Submenu::query()->create($data);
            $created->syncRoles($roles);

            return $created;
        });

        $this->flushMenuCache();

        return redirect()
            ->route('superadmin.menu.index')
            ->with('success', "Submenu '{$submenu->judhul}' berhasil ditambahkan ke {$menu->judhul}.");
    }

    public function edit(Menu $menu, Submenu $submenu): View
    {
        abort_unless($submenu->menu_id === $menu->id, 404);

        $submenu->load('roleAccesses:id,menuable_type,menuable_id,role');

        return view('superadmin.akses.submenu.form', [
            'menu'            => $menu,
            'item'            => $submenu,
            'assignableRoles' => UserRole::managedAdminRoleValues(),
            'roleLabels'      => UserRole::options(panelOnly: true),
        ]);
    }

    public function update(SubmenuRequest $request, Menu $menu, Submenu $submenu): RedirectResponse
    {
        abort_unless($submenu->menu_id === $menu->id, 404);

        $data  = $request->validated();
        $roles = $this->sanitizeRoles($data['roles'] ?? []);
        unset($data['roles']);

        $data['blok_isi'] = $this->normalizeBlocks($data['blok_isi'] ?? null);

        DB::transaction(function () use ($submenu, $data, $roles) {
            $submenu->update($data);
            $submenu->syncRoles($roles);
        });

        $this->flushMenuCache();

        return redirect()
            ->route('superadmin.menu.index')
            ->with('success', "Submenu '{$submenu->judhul}' berhasil diperbarui.");
    }

    public function destroy(Menu $menu, Submenu $submenu): RedirectResponse
    {
        abort_unless($submenu->menu_id === $menu->id, 404);
        $submenu->delete();

        return back()->with('success', 'Submenu dipindahkan ke sampah.');
    }

    public function restore(Menu $menu, int $id): RedirectResponse
    {
        $submenu = Submenu::onlyTrashed()
            ->where('menu_id', $menu->id)
            ->findOrFail($id);

        $submenu->restore();

        return back()->with('success', 'Submenu berhasil dipulihkan.');
    }

    public function forceDelete(Menu $menu, int $id): RedirectResponse
    {
        $submenu = Submenu::onlyTrashed()
            ->where('menu_id', $menu->id)
            ->findOrFail($id);

        $submenu->forceDelete();

        return back()->with('success', 'Submenu dihapus permanen.');
    }

    public function emptyTrash(Menu $menu): RedirectResponse
    {
        DB::transaction(function () use ($menu) {
            $menu->submenus()->onlyTrashed()->get()->each->forceDelete();
        });

        $this->flushMenuCache();

        return back()->with('success', 'Sampah submenu dikosongkan.');
    }

    public function toggle(Request $request, Menu $menu, Submenu $submenu)
    {
        abort_unless($submenu->menu_id === $menu->id, 404);

        if ($request->expectsJson()) {
            $data = $request->validate([
                'field' => 'nullable|in:urip,tampil_ngarep,tampil_admin',
                'value' => 'nullable|boolean',
            ]);

            $field = $data['field'] ?? 'urip';
            $submenu->{$field} = array_key_exists('value', $data)
                ? (bool) $data['value']
                : ! $submenu->{$field};
            $submenu->save();

            return response()->json([
                'ok'    => true,
                'field' => $field,
                'value' => $submenu->{$field},
            ]);
        }

        $submenu->toggleUrip();

        return back()->with('success', $submenu->urip ? 'Submenu diaktifkan.' : 'Submenu dinonaktifkan.');
    }

    private function normalizeBlocks(mixed $raw): ?array
    {
        if (is_array($raw)) {
            return $raw;
        }

        if (is_string($raw) && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            return json_last_error() === JSON_ERROR_NONE && is_array($decoded) ? $decoded : null;
        }

        return null;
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
