<?php

namespace App\Http\Controllers\Superadmin\Konten\Profil;

use App\Http\Controllers\Controller;
use App\Http\Requests\Superadmin\Landing\Profil\StrukturRequest;
use App\Models\Profil\Struktur;
use App\Services\Landing\Profil\StrukturService;
use App\Services\Media\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StrukturController extends Controller
{
    private const VIEW_PREFIX = 'superadmin.konten.profil.struktur';
    private const CACHE_KEY_PARENTS = 'superadmin:struktur:parent_options:v2';
    public function __construct(
        private readonly ImageOptimizer $optimizer
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', '');
        $parentFilter = (string) $request->query('parent', '');

        $items = Struktur::query()
            ->select([
                'id',
                'parent_id',
                'judhul',
                'jeneng',
                'kunci_induk',
                'path_foto',
                'urutan',
                'urip',
                'updated_at',
            ])
            ->with(['parent'])
            ->withCount('children')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%' . addcslashes($search, '%_\\') . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('judhul', 'like', $like)
                        ->orWhere('jeneng', 'like', $like)
                        ->orWhere('kunci_induk', 'like', $like);
                });
            })
            ->when($status === 'active', fn($q) => $q->where('urip', true))
            ->when($status === 'inactive', fn($q) => $q->where('urip', false))
            ->when($parentFilter === 'root', fn($q) => $q->whereNull('parent_id'))
            ->when(ctype_digit($parentFilter), fn($q) => $q->where('parent_id', (int) $parentFilter))
            ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('urutan')
            ->orderBy('id')
            ->paginate(12)
            ->withQueryString();

        return view(self::VIEW_PREFIX . '.index', [
            'items'         => $items,
            'stats'         => $this->getStats(),
            'parentOptions' => $this->getParentOptions(),
            'trashed'       => false,
        ]);
    }

    public function trashed(Request $request): View
    {
        $items = Struktur::onlyTrashed()
            ->select(['id', 'parent_id', 'judhul', 'jeneng', 'path_foto', 'deleted_at'])
            ->with(['parent'])
            ->latest('deleted_at')
            ->paginate(12)
            ->withQueryString();

        return view(self::VIEW_PREFIX . '.index', [
            'items'         => $items,
            'stats'         => $this->getStats(),
            'parentOptions' => collect(),
            'trashed'       => true,
        ]);
    }

    public function create(): View
    {
        $nextUrutan = ((int) Struktur::query()->max('urutan')) + 1;

        return view(self::VIEW_PREFIX . '.form', [
            'item'          => new Struktur(['urutan' => $nextUrutan, 'urip' => true]),
            'parentOptions' => $this->getParentOptions(),
        ]);
    }

    public function store(StrukturRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['foto', 'hapus_foto']);
        $uploadedPath = null;

        try {
            if ($request->hasFile('foto')) {
                $stored = $this->optimizer->store($request->file('foto'), 'profil/struktur');
                $uploadedPath = $stored['path'];
                $data['path_foto'] = $uploadedPath;
            }

            DB::transaction(fn() => Struktur::query()->create($data));
            $this->flushCache();
        } catch (\Throwable $e) {
            $this->optimizer->delete($uploadedPath);
            throw $e;
        }

        return redirect()
            ->route('superadmin.struktur.index')
            ->with('success', 'Data struktur organisasi berhasil ditambahkan.');
    }

    public function edit(Struktur $struktur): View
    {
        $blockedIds = array_merge([$struktur->id], Struktur::descendantIdsOf((int) $struktur->id));

        $parentOptions = $this->getParentOptions()
            ->reject(fn(object $opt) => in_array((int) $opt->id, $blockedIds, true))
            ->values();

        return view(self::VIEW_PREFIX . '.form', [
            'item'          => $struktur,
            'parentOptions' => $parentOptions,
        ]);
    }

    public function update(StrukturRequest $request, Struktur $struktur): RedirectResponse
    {
        $data = $request->safe()->except(['foto', 'hapus_foto']);
        $oldFoto = $struktur->path_foto;
        $newFoto = null;

        try {
            if ($request->hasFile('foto')) {
                $stored = $this->optimizer->store($request->file('foto'), 'profil/struktur');
                $newFoto = $stored['path'];
                $data['path_foto'] = $newFoto;
            } elseif ($request->boolean('hapus_foto')) {
                $data['path_foto'] = null;
            }

            DB::transaction(fn() => $struktur->update($data));

            if ($newFoto !== null || $request->boolean('hapus_foto')) {
                $this->optimizer->delete($oldFoto);
            }

            $this->flushCache();
        } catch (\Throwable $e) {
            $this->optimizer->delete($newFoto);
            throw $e;
        }

        return redirect()
            ->route('superadmin.struktur.index')
            ->with('success', 'Perubahan struktur organisasi berhasil disimpan.');
    }

    public function toggle(Struktur $struktur): RedirectResponse
    {
        $struktur->update(['urip' => ! $struktur->urip]);
        $this->flushCache();

        $label = $struktur->urip ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Unit \"{$struktur->judhul}\" berhasil {$label}.");
    }

    public function destroy(Struktur $struktur): RedirectResponse
    {
        $struktur->delete();
        $this->flushCache();

        return redirect()
            ->route('superadmin.struktur.index')
            ->with('success', "Unit \"{$struktur->judhul}\" dipindahkan ke sampah.");
    }

    public function restore(int $id): RedirectResponse
    {
        $item = Struktur::onlyTrashed()->findOrFail($id);
        $item->restore();
        $this->flushCache();

        return back()->with('success', "Unit \"{$item->judhul}\" berhasil dipulihkan.");
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $item = Struktur::onlyTrashed()->findOrFail($id);
        $fotoPath = $item->path_foto;

        DB::transaction(fn() => $item->forceDelete());
        $this->optimizer->delete($fotoPath);
        $this->flushCache();

        return back()->with('success', "Unit \"{$item->judhul}\" dihapus permanen.");
    }

    public function emptyTrash(): RedirectResponse
    {
        $trashedItems = Struktur::onlyTrashed()
            ->select(['id', 'path_foto'])
            ->get();

        if ($trashedItems->isEmpty()) {
            return back();
        }

        $paths = $trashedItems->pluck('path_foto')->filter()->all();

        DB::transaction(fn() => Struktur::onlyTrashed()->forceDelete());
        $this->optimizer->delete(...$paths);
        $this->flushCache();

        return back()->with('success', 'Seluruh data sampah struktur berhasil dikosongkan.');
    }

    /**
     * Single-query aggregate statistics (0 extra queries).
     *
     * @return array<string, int>
     */
    private function getStats(): array
    {
        $row = Struktur::withTrashed()
            ->selectRaw('
                COUNT(CASE WHEN deleted_at IS NULL THEN 1 END) AS total,
                COUNT(CASE WHEN deleted_at IS NULL AND urip = 1 THEN 1 END) AS aktif,
                COUNT(CASE WHEN deleted_at IS NULL AND urip = 0 THEN 1 END) AS nonaktif,
                COUNT(CASE WHEN deleted_at IS NULL AND parent_id IS NULL THEN 1 END) AS root_count,
                COUNT(CASE WHEN deleted_at IS NULL AND path_foto IS NOT NULL AND path_foto != "" THEN 1 END) AS dengan_foto,
                COUNT(CASE WHEN deleted_at IS NOT NULL THEN 1 END) AS terhapus
            ')
            ->first();

        return [
            'total'       => (int) ($row->total ?? 0),
            'aktif'       => (int) ($row->aktif ?? 0),
            'nonaktif'    => (int) ($row->nonaktif ?? 0),
            'root_count'  => (int) ($row->root_count ?? 0),
            'dengan_foto' => (int) ($row->dengan_foto ?? 0),
            'terhapus'    => (int) ($row->terhapus ?? 0),
        ];
    }
    private function getParentOptions()
    {
        $rows = Cache::remember(self::CACHE_KEY_PARENTS, now()->addMinutes(10), function (): array {
            return Struktur::query()
                ->select(['id', 'parent_id', 'judhul', 'jeneng', 'urutan'])
                ->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
                ->orderBy('urutan')
                ->orderBy('judhul')
                ->get()
                ->map(fn(Struktur $s) => [
                    'id'        => (int) $s->id,
                    'parent_id' => $s->parent_id !== null ? (int) $s->parent_id : null,
                    'judhul'    => (string) ($s->judhul ?? ''),
                    'jeneng'    => (string) ($s->jeneng ?? ''),
                ])
                ->all();
        });

        if (! is_array($rows)) {
            Cache::forget(self::CACHE_KEY_PARENTS);
            return collect();
        }

        return collect($rows)->map(fn(array $row) => (object) $row);
    }

    private function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY_PARENTS);
        Cache::forget(StrukturService::CACHE_KEY);
    }
}
