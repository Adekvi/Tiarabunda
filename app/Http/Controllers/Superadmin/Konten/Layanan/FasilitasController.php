<?php

namespace App\Http\Controllers\Superadmin\Konten\Layanan;

use App\Http\Controllers\Controller;
use App\Http\Requests\Superadmin\Landing\Layanan\FasilitasRequest;
use App\Models\Layanan\Fasilitas;
use App\Services\Media\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function __construct(
        private readonly ImageOptimizer $images,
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
            'q'        => $request->string('q')->trim()->toString(),
            'status'   => $request->input('status'),
            'kategori' => $request->string('kategori')->trim()->lower()->toString(),
            'prodi_id' => $request->input('prodi_id'),
        ];

        $items = Fasilitas::query()
            ->select([
                'id',
                'prodi_id',
                'jeneng',
                'tandha',
                'kategori',
                'path_gambar',
                'path_thumb',
                'urutan',
                'urip',
                'updated_at',
                'deleted_at',
            ])
            ->with('prodi:id,jeneng,undhak,tandha')
            ->when($trashed, fn($q) => $q->onlyTrashed())
            ->filtered($filters)
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        // 1 query agregat (menggantikan 5 query COUNT terpisah)
        $rawStats = Fasilitas::withTrashed()
            ->selectRaw(
                "COALESCE(SUM(CASE WHEN deleted_at IS NULL THEN 1 ELSE 0 END), 0) AS total, "
                    . "COALESCE(SUM(CASE WHEN deleted_at IS NULL AND urip = TRUE THEN 1 ELSE 0 END), 0) AS aktif, "
                    . "COALESCE(SUM(CASE WHEN deleted_at IS NULL AND urip = FALSE THEN 1 ELSE 0 END), 0) AS nonaktif, "
                    . "COALESCE(SUM(CASE WHEN deleted_at IS NULL AND path_gambar IS NOT NULL AND path_gambar <> '' THEN 1 ELSE 0 END), 0) AS ada_gambar, "
                    . "COALESCE(SUM(CASE WHEN deleted_at IS NOT NULL THEN 1 ELSE 0 END), 0) AS terhapus"
            )
            ->first();

        $stats = [
            'total'      => (int) ($rawStats->total ?? 0),
            'aktif'      => (int) ($rawStats->aktif ?? 0),
            'nonaktif'   => (int) ($rawStats->nonaktif ?? 0),
            'ada_gambar' => (int) ($rawStats->ada_gambar ?? 0),
            'terhapus'   => (int) ($rawStats->terhapus ?? 0),
        ];

        // 1 query GROUP BY untuk badge jumlah per kategori
        $categoryCounts = Fasilitas::query()
            ->when($trashed, fn($q) => $q->onlyTrashed())
            ->selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori')
            ->all();

        return view('superadmin.konten.layanan.fasilitas.index', [
            'items'           => $items,
            'stats'           => $stats,
            'categoryCounts'  => $categoryCounts,
            'kategoriOptions' => Fasilitas::kategoriOptions(),
            'prodiOptions'    => Fasilitas::prodiOptions(),
            'filters'         => $filters,
            'trashed'         => $trashed,
            'filtered'        => filled($filters['q'])
                || filled($filters['status'])
                || filled($filters['kategori'])
                || filled($filters['prodi_id']),
        ]);
    }

    public function create(): View
    {
        return view('superadmin.konten.layanan.fasilitas.form', [
            'item'            => new Fasilitas([
                'kategori' => Fasilitas::KATEGORI_KAMPUS,
                'urutan'   => 0,
                'urip'     => true,
            ]),
            'kategoriOptions' => Fasilitas::kategoriOptions(),
            'prodiOptions'    => Fasilitas::prodiOptions(),
        ]);
    }

    public function store(FasilitasRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('path_gambar')) {
            try {
                $stored = $this->processUpload($request);
            } catch (\Throwable $e) {
                Log::error('Gagal optimasi gambar fasilitas', [
                    'error' => $e->getMessage(),
                    'file'  => $request->file('path_gambar')?->getClientOriginalName(),
                ]);
                return back()->withInput()->withErrors(['path_gambar' => $e->getMessage()]);
            }

            $data['path_gambar'] = $stored['path'];
            $data['path_thumb']  = $stored['thumb'];
        }

        try {
            Fasilitas::query()->create($data);
        } catch (\Throwable $e) {
            $this->images->delete($data['path_gambar'] ?? null, $data['path_thumb'] ?? null);
            Log::error('Gagal menyimpan fasilitas', ['error' => $e->getMessage()]);

            return back()->withInput()
                ->withErrors(['jeneng' => 'Gagal menyimpan data. Coba lagi.']);
        }

        return redirect()
            ->route('superadmin.fasilitas.index')
            ->with('success', 'Fasilitas ditambahkan.');
    }

    public function edit(Fasilitas $fasilita): View
    {
        $fasilita->loadMissing('prodi:id,jeneng,undhak,tandha');

        return view('superadmin.konten.layanan.fasilitas.form', [
            'item'            => $fasilita,
            'kategoriOptions' => Fasilitas::kategoriOptions(),
            'prodiOptions'    => Fasilitas::prodiOptions(),
        ]);
    }

    public function update(FasilitasRequest $request, Fasilitas $fasilita): RedirectResponse
    {
        $data     = $request->validated();
        $oldPaths = [];
        $newPaths = [];

        if ($request->hasFile('path_gambar')) {
            try {
                $stored = $this->processUpload($request);
            } catch (\Throwable $e) {
                Log::error('Gagal optimasi gambar fasilitas', [
                    'error' => $e->getMessage(),
                    'file'  => $request->file('path_gambar')?->getClientOriginalName(),
                ]);
                return back()->withInput()->withErrors(['path_gambar' => $e->getMessage()]);
            }

            $oldPaths            = [$fasilita->path_gambar, $fasilita->path_thumb];
            $newPaths            = [$stored['path'], $stored['thumb']];
            $data['path_gambar'] = $stored['path'];
            $data['path_thumb']  = $stored['thumb'];
        } elseif ($request->boolean('hapus_gambar')) {
            $oldPaths            = [$fasilita->path_gambar, $fasilita->path_thumb];
            $data['path_gambar'] = null;
            $data['path_thumb']  = null;
        }

        try {
            $fasilita->update($data);
        } catch (\Throwable $e) {
            $this->images->delete(...$newPaths);
            Log::error('Gagal update fasilitas', ['id' => $fasilita->id, 'error' => $e->getMessage()]);

            return back()->withInput()
                ->withErrors(['jeneng' => 'Gagal menyimpan perubahan. Coba lagi.']);
        }

        $this->images->delete(...$oldPaths);

        return redirect()
            ->route('superadmin.fasilitas.index')
            ->with('success', 'Fasilitas diperbarui.');
    }

    public function destroy(Fasilitas $fasilita): RedirectResponse
    {
        if ($fasilita->trashed()) {
            return back()->with('error', 'Fasilitas sudah berada di sampah.');
        }

        $fasilita->delete();

        return back()->with('success', 'Fasilitas dipindahkan ke sampah.');
    }

    public function restore(int $id): RedirectResponse
    {
        $item = Fasilitas::onlyTrashed()->findOrFail($id);
        $item->restore();

        return redirect()
            ->route('superadmin.fasilitas.trashed')
            ->with('success', 'Fasilitas dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $item  = Fasilitas::onlyTrashed()->findOrFail($id);
        $paths = [$item->path_gambar, $item->path_thumb];

        $item->forceDelete();
        $this->images->delete(...$paths);

        return redirect()
            ->route('superadmin.fasilitas.trashed')
            ->with('success', 'Fasilitas dihapus permanen.');
    }

    public function emptyTrash(): RedirectResponse
    {
        $pathsToDelete = [];
        $deletedAny    = false;

        DB::transaction(function () use (&$pathsToDelete, &$deletedAny) {
            Fasilitas::onlyTrashed()
                ->select(['id', 'path_gambar', 'path_thumb'])
                ->chunkById(100, function ($rows) use (&$pathsToDelete, &$deletedAny) {
                    $ids = [];

                    /** @var Fasilitas $item */
                    foreach ($rows as $item) {
                        $ids[] = $item->id;

                        if ($item->path_gambar) {
                            $pathsToDelete[] = $item->path_gambar;
                        }
                        if ($item->path_thumb) {
                            $pathsToDelete[] = $item->path_thumb;
                        }
                    }

                    if ($ids !== []) {
                        Fasilitas::onlyTrashed()->whereIn('id', $ids)->forceDelete();
                        $deletedAny = true;
                    }
                });
        });

        if ($pathsToDelete !== []) {
            $this->images->delete(...$pathsToDelete);
        }

        if ($deletedAny) {
            Fasilitas::forgetCaches();
        }

        return redirect()
            ->route('superadmin.fasilitas.trashed')
            ->with('success', 'Semua sampah fasilitas dibersihkan.');
    }

    public function toggle(Fasilitas $fasilita): RedirectResponse
    {
        $fasilita->toggleUrip();

        return back()->with(
            'success',
            $fasilita->urip ? 'Fasilitas diaktifkan.' : 'Fasilitas dinonaktifkan.'
        );
    }

    /**
     * @return array{path: string, thumb: ?string}
     */
    private function processUpload(FasilitasRequest $request): array
    {
        $file = $request->file('path_gambar');

        if (! $file || ! $file->isValid()) {
            throw new \RuntimeException('File gagal diunggah (kemungkinan melebihi upload_max_filesize).');
        }

        return $this->images->store(
            file: $file,
            folder: 'fasilitas',
            withThumb: true,
        );
    }
}
