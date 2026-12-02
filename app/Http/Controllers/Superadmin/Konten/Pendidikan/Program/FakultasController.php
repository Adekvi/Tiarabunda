<?php

namespace App\Http\Controllers\Superadmin\Konten\Pendidikan\Program;

use App\Http\Controllers\Controller;
use App\Models\Pendidikan\Program\Fakultas;
use App\Models\Pendidikan\Program\Prodi;
use App\Services\Media\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FakultasController extends Controller
{
    public function __construct(
        private readonly ImageOptimizer $optimizer
    ) {}

    public function index(Request $request): View
    {
        return $this->renderList($request, trashed: false);
    }

    public function trashed(Request $request): View
    {
        return $this->renderList($request, trashed: true);
    }

    private function renderList(Request $request, bool $trashed): View
    {
        $filters = [
            'q'      => $request->string('q')->trim()->toString(),
            'status' => $request->input('status'),
        ];

        $items = Fakultas::query()
            ->select([
                'id',
                'jeneng',
                'tandha',
                'kodhe',
                'katrangan',
                'path_foto',
                'urutan',
                'urip',
                'updated_at',
                'deleted_at',
            ])
            ->withCount(['prodis', 'activeProdis'])
            ->when($trashed, fn($q) => $q->onlyTrashed())
            ->when(! $trashed, fn($q) => $q->whereNull('deleted_at'))
            ->when($filters['status'] === 'active',   fn($q) => $q->active())
            ->when($filters['status'] === 'inactive', fn($q) => $q->inactive())
            ->when(filled($filters['q']), function ($q) use ($filters) {
                $t = '%' . str_replace(['%', '_'], ['\%', '\_'], $filters['q']) . '%';
                $q->where(fn($i) => $i->where('jeneng', 'like', $t)->orWhere('kodhe', 'like', $t));
            })
            ->ordered()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total'    => Fakultas::query()->count(),
            'aktif'    => Fakultas::query()->active()->count(),
            'nonaktif' => Fakultas::query()->inactive()->count(),
            'prodi'    => Prodi::query()->count(),
            'terhapus' => Fakultas::onlyTrashed()->count(),
        ];

        return view('superadmin.konten.pendidikan.program.fakultas.index', [
            'items'    => $items,
            'stats'    => $stats,
            'trashed'  => $trashed,
            'filtered' => filled($filters['q']) || filled($filters['status']),
        ]);
    }

    public function create(): View
    {
        $nextUrutan = ((int) Fakultas::query()->max('urutan')) + 1;

        return view('superadmin.konten.pendidikan.program.fakultas.form', [
            'item' => new Fakultas(['urutan' => $nextUrutan, 'urip' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['tandha'] = $this->uniqueTandha(null, $data['jeneng']);
        $uploadedPath = null;

        try {
            if ($request->hasFile('foto')) {
                $stored = $this->optimizer->store($request->file('foto'), 'pendidikan/fakultas');
                $uploadedPath = $stored['path'];
                $data['path_foto'] = $uploadedPath;
            }

            DB::transaction(fn() => Fakultas::query()->create($data));
            $this->flushCache();
        } catch (\Throwable $e) {
            $this->deleteStoredFoto($uploadedPath);
            throw $e;
        }

        return redirect()
            ->route('superadmin.fakultas.index')
            ->with('success', 'Fakultas berhasil ditambahkan.');
    }

    public function edit(Fakultas $fakultas): View
    {
        return view('superadmin.konten.pendidikan.program.fakultas.form', [
            'item' => $fakultas->loadCount(['prodis', 'activeProdis']),
        ]);
    }

    public function update(Request $request, Fakultas $fakultas): RedirectResponse
    {
        $data = $this->validated($request);
        $data['tandha'] = $this->uniqueTandha(null, $data['jeneng'], $fakultas->id);
        $oldFoto = $fakultas->path_foto;
        $newFoto = null;

        try {
            if ($request->hasFile('foto')) {
                $stored = $this->optimizer->store($request->file('foto'), 'pendidikan/fakultas');
                $newFoto = $stored['path'];
                $data['path_foto'] = $newFoto;
            } elseif ($request->boolean('hapus_foto')) {
                $data['path_foto'] = null;
            }

            DB::transaction(fn() => $fakultas->update($data));

            if ($newFoto !== null || $request->boolean('hapus_foto')) {
                $this->deleteStoredFoto($oldFoto);
            }

            $this->flushCache();
        } catch (\Throwable $e) {
            $this->deleteStoredFoto($newFoto);
            throw $e;
        }

        return redirect()
            ->route('superadmin.fakultas.index')
            ->with('success', 'Fakultas berhasil diperbarui.');
    }

    public function destroy(Fakultas $fakultas): RedirectResponse
    {
        if ($fakultas->trashed()) {
            return back()->with('error', 'Fakultas sudah berada di sampah.');
        }

        $fakultas->delete();
        $this->flushCache();

        return back()->with('success', 'Fakultas dipindahkan ke sampah.');
    }

    public function restore(int $id): RedirectResponse
    {
        $item = Fakultas::onlyTrashed()->findOrFail($id);
        $item->restore();
        $this->flushCache();

        return redirect()
            ->route('superadmin.fakultas.trashed')
            ->with('success', 'Fakultas dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $item = Fakultas::onlyTrashed()->findOrFail($id);

        if ($item->prodis()->exists()) {
            return back()->with('error', 'Tidak bisa hapus permanen: masih ada prodi terkait. Hapus prodi dulu.');
        }

        $fotoPath = $item->path_foto;

        try {
            DB::transaction(fn() => $item->forceDelete());
            $this->deleteStoredFoto($fotoPath);
            $this->flushCache();
        } catch (\Throwable $e) {
            Log::error('Gagal force delete fakultas', ['id' => $id, 'error' => $e->getMessage()]);
            return back()->with('error', 'Gagal hapus permanen. Coba lagi.');
        }

        return redirect()
            ->route('superadmin.fakultas.trashed')
            ->with('success', 'Fakultas dihapus permanen.');
    }

    public function emptyTrash(): RedirectResponse
    {
        $count = 0;
        $skipped = 0;
        $pathsToDelete = [];

        DB::transaction(function () use (&$count, &$skipped, &$pathsToDelete) {
            Fakultas::onlyTrashed()->get()->each(function (Fakultas $item) use (&$count, &$skipped, &$pathsToDelete) {
                if ($item->prodis()->exists()) {
                    $skipped++;
                    return;
                }
                if ($item->path_foto) {
                    $pathsToDelete[] = $item->path_foto;
                }
                $item->forceDelete();
                $count++;
            });
        });

        foreach ($pathsToDelete as $path) {
            $this->deleteStoredFoto($path);
        }

        $this->flushCache();

        $msg = "{$count} fakultas dihapus permanen.";
        if ($skipped > 0) {
            $msg .= " {$skipped} dilewati karena masih punya prodi.";
        }

        return redirect()
            ->route('superadmin.fakultas.trashed')
            ->with($skipped > 0 ? 'error' : 'success', $msg);
    }

    public function toggle(Fakultas $fakultas): RedirectResponse
    {
        $fakultas->toggleUrip();
        $this->flushCache();

        return back()->with(
            'success',
            $fakultas->urip ? 'Fakultas diaktifkan.' : 'Fakultas dinonaktifkan.'
        );
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'jeneng'     => ['required', 'string', 'max:150'],
            'kodhe'      => ['nullable', 'string', 'max:20'],
            'katrangan'  => ['nullable', 'string', 'max:10000'],
            'foto'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'hapus_foto' => ['nullable', 'boolean'],
            'urutan'     => ['nullable', 'integer', 'min:0', 'max:9999'],
            'urip'       => ['nullable', 'boolean'],
        ], [
            'jeneng.required' => 'Nama fakultas wajib diisi.',
            'foto.image'      => 'File foto harus berupa gambar (JPG, PNG, atau WEBP).',
            'foto.max'        => 'Ukuran foto maksimal 3 MB.',
        ]);

        unset($data['foto'], $data['hapus_foto']);
        $data['urip']   = $request->boolean('urip', true);
        $data['urutan'] = $data['urutan'] ?? 0;

        $plain = trim(strip_tags((string) ($data['katrangan'] ?? '')));
        if ($plain === '') {
            $data['katrangan'] = null;
        }

        return $data;
    }

    private function deleteStoredFoto(?string $path): void
    {
        if (! $path || str_starts_with($path, 'seed/')) {
            return;
        }

        $this->optimizer->delete($path);
    }

    private function flushCache(): void
    {
        Cache::forget('landing.home.fakultas_prodi');
    }

    private function uniqueTandha(?string $tandha, string $jeneng, ?int $ignoreId = null): string
    {
        $base = Str::slug($tandha ?: $jeneng) ?: 'fakultas';
        $slug = $base;
        $i    = 1;

        while (
            Fakultas::withTrashed()
            ->where('tandha', $slug)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
