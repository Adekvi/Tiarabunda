<?php

namespace App\Http\Controllers\Superadmin\Konten\Informasi;

use App\Http\Controllers\Controller;
use App\Models\Informasi\Faq;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $isTrash = $request->boolean('trash');

        $query = $isTrash
            ? Faq::onlyTrashed()->select([
                'id',
                'pitakon',
                'wangsulan',
                'urutan',
                'urip',
                'deleted_at',
                'updated_at'
            ])
            : Faq::query()->select([
                'id',
                'pitakon',
                'wangsulan',
                'urutan',
                'urip',
                'updated_at'
            ]);

        $items = $this->applyFilters($query, $request, allowStatus: !$isTrash)
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        $trashedCount = Faq::onlyTrashed()->count();
        $totalAktif = Faq::query()->active()->count();
        $totalNonaktif = Faq::query()->inactive()->count();

        return view('superadmin.konten.informasi.faq.index', [
            'items' => $items,
            'isTrash' => $isTrash,
            'trashedCount' => $trashedCount,
            'totalAktif' => $totalAktif,
            'totalNonaktif' => $totalNonaktif,
        ]);
    }

    public function trash(Request $request): View
    {
        $items = $this->applyFilters(
            Faq::onlyTrashed()->select([
                'id',
                'pitakon',
                'wangsulan',
                'urutan',
                'urip',
                'deleted_at',
                'updated_at'
            ]),
            $request,
            allowStatus: false
        )
            ->latest('deleted_at')
            ->paginate(15)
            ->withQueryString();

        return view('superadmin.konten.informasi.faq.index', [
            'items' => $items,
            'isTrash' => true,
            'trashedCount' => $items->total(),
            'totalAktif' => Faq::query()->active()->count(),
            'totalNonaktif' => Faq::query()->inactive()->count(),
        ]);
    }

    public function create(): View
    {
        return view('superadmin.konten.informasi.faq.form', [
            'item' => new Faq([
                'urutan' => 0,
                'urip' => true,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['urip'] = $request->boolean('urip', true);
        $data['urutan'] = $data['urutan'] ?? 0;

        Faq::query()->create($data);

        return redirect()
            ->to(panel_route('faq.index'))
            ->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq): View
    {
        return view('superadmin.konten.informasi.faq.form', [
            'item' => $faq,
        ]);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $data = $this->validated($request);
        $data['urip'] = $request->boolean('urip');
        $data['urutan'] = $data['urutan'] ?? 0;

        $faq->update($data);

        return redirect()
            ->to(panel_route('faq.index'))
            ->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return back()->with('success', 'FAQ berhasil dipindahkan ke sampah.');
    }

    public function restore(int $id): RedirectResponse
    {
        $faq = Faq::onlyTrashed()->findOrFail($id);
        $faq->restore();

        return back()->with('success', 'FAQ berhasil dipulihkan.');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        $faq = Faq::onlyTrashed()->findOrFail($id);
        $faq->forceDelete();

        return back()->with('success', 'FAQ berhasil dihapus permanen.');
    }

    public function toggle(Faq $faq): RedirectResponse
    {
        $faq->toggleUrip();

        return back()->with(
            'success',
            $faq->urip ? 'FAQ diaktifkan.' : 'FAQ dinonaktifkan.'
        );
    }

    private function applyFilters(Builder $query, Request $request, bool $allowStatus = true): Builder
    {
        return $query
            ->when(
                $allowStatus && $request->status === 'active',
                fn(Builder $q) => $q->active()
            )
            ->when(
                $allowStatus && $request->status === 'inactive',
                fn(Builder $q) => $q->inactive()
            )
            ->when(
                $request->filled('q'),
                function (Builder $q) use ($request) {
                    $term = '%' . str_replace(['%', '_'], ['\%', '\_'], $request->string('q')->trim()) . '%';

                    $q->where(function (Builder $inner) use ($term) {
                        $inner->where('pitakon', 'like', $term)
                            ->orWhere('wangsulan', 'like', $term);
                    });
                }
            );
    }

    /**
     * Validasi terpusat — store & update sama (FAQ tidak punya unique slug).
     *
     * @return array{pitakon: string, wangsulan: string, urutan: int|null}
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'pitakon' => ['required', 'string', 'max:255'],
            'wangsulan' => ['required', 'string', 'max:5000'],
            'urutan' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'pitakon.required' => 'Pertanyaan wajib diisi.',
            'wangsulan.required' => 'Jawaban wajib diisi.',
        ]);
    }
}
