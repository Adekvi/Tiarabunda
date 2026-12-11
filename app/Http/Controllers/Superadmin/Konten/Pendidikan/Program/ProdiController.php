<?php

namespace App\Http\Controllers\Superadmin\Konten\Pendidikan\Program;

use App\Http\Controllers\Controller;
use App\Models\Pendidikan\Akreditasi;
use App\Models\Pendidikan\Program\Fakultas;
use App\Models\Pendidikan\Program\Prodi;
use App\Services\Landing\Pendidikan\ProgramService;
use App\Services\Media\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdiController extends Controller
{
    public function __construct(
        private readonly ImageOptimizer $optimizer,
        private readonly ProgramService $programService,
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
            'q'           => $request->string('q')->trim()->toString(),
            'status'      => $request->input('status'),
            'fakultas_id' => $request->input('fakultas_id'),
        ];

        $items = Prodi::query()
            ->select([
                'id',
                'fakultas_id',
                'akreditasi_id',
                'jeneng',
                'tandha',
                'undhak',
                'urutan',
                'urip',
                'updated_at',
                'deleted_at',
            ])
            ->with([
                'fakultas:id,jeneng,kodhe',
                'akreditasi:id,jeneng,status_akred'
            ])
            ->when($trashed, fn($q) => $q->onlyTrashed())
            ->when(! $trashed, fn($q) => $q->whereNull('deleted_at'))
            ->when($filters['status'] === 'active', fn($q) => $q->active())
            ->when($filters['status'] === 'inactive', fn($q) => $q->inactive())
            ->when(filled($filters['fakultas_id']), fn($q) => $q->where('fakultas_id', $filters['fakultas_id']))
            ->when(filled($filters['q']), function ($q) use ($filters) {
                $t = '%' . str_replace(['%', '_'], ['\%', '\_'], $filters['q']) . '%';
                $q->where(fn($i) => $i
                    ->where('jeneng', 'like', $t)
                    ->orWhere('tandha', 'like', $t)
                    ->orWhere('undhak', 'like', $t));
            })
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        $fakultasList = Fakultas::query()
            ->when(! $trashed, fn($q) => $q->active())
            ->ordered()
            ->get(['id', 'jeneng']);

        $stats = [
            'total'    => Prodi::query()->count(),
            'aktif'    => Prodi::query()->active()->count(),
            'nonaktif' => Prodi::query()->inactive()->count(),
            'fakultas' => Fakultas::query()->active()->count(),
            'terhapus' => Prodi::onlyTrashed()->count(),
        ];

        return view('superadmin.konten.pendidikan.program.prodi.index', [
            'items'         => $items,
            'fakultasList'  => $fakultasList,
            'stats'         => $stats,
            'trashed'       => $trashed,
            'filtered'      => filled($filters['q'])
                || filled($filters['status'])
                || filled($filters['fakultas_id']),
        ]);
    }

    public function create(): View
    {
        return view('superadmin.konten.pendidikan.program.prodi.form', [
            'item' => new Prodi(['urutan' => 0, 'urip' => true, 'undhak' => 'D3']),
            'fakultasList' => Fakultas::query()->active()->ordered()->get(['id', 'jeneng']),
            'akreditasiList' => Akreditasi::query()->where('bagean', 'prodi')->where('urip', true)->ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['tandha'] = $this->uniqueTandha($data['tandha'] ?? null, $data['jeneng']);

        if ($request->hasFile('foto')) {
            $stored = $this->optimizer->store($request->file('foto'), 'prodi');
            $data['path_foto'] = $stored['path'];
        }

        unset($data['foto'], $data['hapus_foto']);

        Prodi::query()->create($data);
        $this->programService->clearCache();

        return redirect()
            ->route('superadmin.prodi.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(Prodi $prodi): View
    {
        $prodi->load('akreditasi');

        return view('superadmin.konten.pendidikan.program.prodi.form', [
            'item' => $prodi,
            'fakultasList' => Fakultas::query()->ordered()->get(['id', 'jeneng']),
            'akreditasiList' => Akreditasi::query()
                ->where('bagean', 'prodi')
                ->where(fn($q) => $q
                    ->where('urip', true)
                    ->orWhere('id', $prodi->akreditasi_id))
                ->ordered()
                ->get(),
        ]);
    }

    public function update(Request $request, Prodi $prodi): RedirectResponse
    {
        $data = $this->validated($request, $prodi->id);
        $data['tandha'] = $this->uniqueTandha($data['tandha'] ?? null, $data['jeneng'], $prodi->id);

        $oldPath = $prodi->path_foto;
        $newPath = $oldPath;

        if ($request->boolean('hapus_foto') && ! $request->hasFile('foto')) {
            $newPath = null;
        }

        if ($request->hasFile('foto')) {
            $stored = $this->optimizer->store($request->file('foto'), 'prodi');
            $newPath = $stored['path'];
        }

        $data['path_foto'] = $newPath;
        unset($data['foto'], $data['hapus_foto']);

        $prodi->update($data);

        if ($oldPath && $oldPath !== $newPath) {
            $this->optimizer->delete($oldPath);
        }

        $this->programService->clearCache();

        return redirect()
            ->route('superadmin.prodi.index')
            ->with('success', 'Program studi diperbarui.');
    }

    public function destroy(Prodi $prodi): RedirectResponse
    {
        if ($prodi->trashed()) {
            return back()->with('error', 'Program studi sudah berada di sampah.');
        }

        $prodi->delete();
        $this->programService->clearCache();

        return back()->with('success', 'Program studi dipindahkan ke sampah.');
    }

    public function restore(int $id): RedirectResponse
    {
        $item = Prodi::onlyTrashed()->findOrFail($id);
        $item->restore();
        $this->programService->clearCache();

        return redirect()
            ->route('superadmin.prodi.trashed')
            ->with('success', 'Program studi dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $item = Prodi::onlyTrashed()->findOrFail($id);
        $fotoPath = $item->path_foto;

        try {
            DB::transaction(fn() => $item->forceDelete());
            $this->optimizer->delete($fotoPath);
            $this->programService->clearCache();
        } catch (\Throwable $e) {
            Log::error('Gagal force delete prodi', ['id' => $id, 'error' => $e->getMessage()]);

            return back()->with('error', 'Gagal hapus permanen. Coba lagi.');
        }

        return redirect()
            ->route('superadmin.prodi.trashed')
            ->with('success', 'Program studi dihapus permanen.');
    }

    public function emptyTrash(): RedirectResponse
    {
        $count = 0;
        $pathsToDelete = [];

        DB::transaction(function () use (&$count, &$pathsToDelete) {
            Prodi::onlyTrashed()->get()->each(function (Prodi $item) use (&$count, &$pathsToDelete) {
                if ($item->path_foto) {
                    $pathsToDelete[] = $item->path_foto;
                }
                $item->forceDelete();
                $count++;
            });
        });

        $this->optimizer->delete(...$pathsToDelete);
        $this->programService->clearCache();

        return redirect()
            ->route('superadmin.prodi.trashed')
            ->with('success', "{$count} program studi dihapus permanen.");
    }

    public function toggle(Prodi $prodi): RedirectResponse
    {
        $prodi->toggleUrip();
        $this->programService->clearCache();

        return back()->with(
            'success',
            $prodi->urip ? 'Program studi diaktifkan.' : 'Program studi dinonaktifkan.'
        );
    }

    private function validated(Request $request, ?int $id = null): array
    {
        $data = $request->validate([
            'fakultas_id'   => ['required', 'exists:fakultas,id'],
            'jeneng'        => ['required', 'string', 'max:150'],
            'tandha'        => ['nullable', 'string', 'max:150', 'alpha_dash', Rule::unique('prodis', 'tandha')->ignore($id)],
            'undhak'        => ['required', Rule::in(['D3', 'D4', 'S1', 'Bdn'])],
            'akreditasi_id' => ['nullable', 'exists:akreditasis,id'],
            'katrangan'     => ['nullable', 'string', 'max:5000'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto'    => ['nullable', 'boolean'],
            'urutan'        => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'foto.image' => 'File harus berupa gambar yang valid.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'foto.max'   => 'Ukuran foto maksimal 2 MB.',
        ]);

        $data['urip']   = $request->boolean('urip', true);
        $data['urutan'] = $data['urutan'] ?? 0;

        return $data;
    }

    private function uniqueTandha(?string $tandha, string $jeneng, ?int $ignoreId = null): string
    {
        $base = Str::slug($tandha ?: $jeneng) ?: 'prodi';
        $slug = $base;
        $i = 1;

        while (
            Prodi::withTrashed()
            ->where('tandha', $slug)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
