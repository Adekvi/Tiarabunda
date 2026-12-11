<?php

namespace App\Services\Landing;

use App\Models\Informasi\Berita;
use App\Models\Informasi\Faq;
use App\Models\Landing\Menu;
use App\Models\Landing\Submenu;
use App\Models\Layanan\Fasilitas;
use App\Models\Pendidikan\Beasiswa;
use App\Models\Pendidikan\Pmb;
use App\Models\Pendidikan\Program\Prodi;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class GlobalSearchService
{
    public function search(string $rawQuery, int $limit = 40): array
    {
        $q = trim(mb_substr($rawQuery, 0, 60));
        if (mb_strlen($q) < 2) {
            return [];
        }

        $needle = mb_strtolower($q);
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $cacheKey = 'landing.global_search.' . md5($needle) . ".{$limit}";

        return Cache::remember($cacheKey, 60, function () use ($needle, $like, $limit): array {
            $results = [
                ...$this->searchPages($needle),
                ...$this->searchProdis($needle, $like),
                ...$this->searchBeritas($needle, $like),
                ...$this->searchBeasiswas($needle, $like),
                ...$this->searchPmbs($like),
                ...$this->searchFasilitas($like),
                ...$this->searchFaqs($like),
            ];

            return collect($results)
                ->unique(fn(array $item): string => $item['url'] . '|' . $item['t'])
                ->sortBy('rank')
                ->values()
                ->take($limit)
                ->all();
        });
    }

    /**
     * @return array<int, array{kategori: string, t: string, sub: string, url: string, rank: int}>
     */
    private function searchPages(string $needle): array
    {
        $results = [];

        if (Menu::query()->exists()) {
            $rows = Submenu::query()
                ->active()
                ->forLanding()
                ->select([
                    'id',
                    'menu_id',
                    'judhul',
                    'tandha',
                    'sub_judhul',
                    'rute',
                    'blok_isi'
                ])
                ->with(['menu:id,judhul,tandha,urip,tampil_ngarep'])
                ->whereHas('menu', fn($mq) => $mq->active()->forLanding())
                ->get();

            foreach ($rows as $row) {
                $bodyText = $this->textOf($row->blocks ?? []);
                $hay = mb_strtolower(implode(' ', [$row->judhul, $row->sub_judhul, $bodyText]));

                if (! str_contains($hay, $needle)) {
                    continue;
                }

                $url = filled($row->rute) && str_starts_with($row->rute, '/')
                    ? $row->rute
                    : '/' . $row->menu?->tandha . '/' . $row->tandha;

                $results[] = [
                    'kategori' => (string) ($row->menu?->judhul ?? 'Halaman'),
                    't'        => (string) $row->judhul,
                    'sub'      => (string) ($row->sub_judhul ?: Str::limit(strip_tags($bodyText), 110)),
                    'url'      => $url,
                    'rank'     => str_contains(mb_strtolower((string) $row->judhul), $needle) ? 1 : 3,
                ];
            }

            return $results;
        }

        foreach (config('landing.menus', []) as $ms => $m) {
            foreach ($m['subs'] ?? [] as $ss => $s) {
                if (isset($s['urip']) && ! $s['urip']) {
                    continue;
                }
                $bodyText = $this->textOf($s['blocks'] ?? []);
                $hay = mb_strtolower(implode(' ', [$s['t'] ?? '', $s['sub'] ?? '', $bodyText]));

                if (! str_contains($hay, $needle)) {
                    continue;
                }

                $results[] = [
                    'kategori' => (string) ($m['t'] ?? 'Halaman'),
                    't'        => (string) ($s['t'] ?? ''),
                    'sub'      => (string) ($s['sub'] ?? Str::limit($bodyText, 110)),
                    'url'      => "/{$ms}/{$ss}",
                    'rank'     => str_contains(mb_strtolower((string) ($s['t'] ?? '')), $needle) ? 1 : 3,
                ];
            }
        }

        return $results;
    }

    /**
     * @return array<int, array{kategori: string, t: string, sub: string, url: string, rank: int}>
     */
    private function searchProdis(string $needle, string $like): array
    {
        try {
            $rows = Prodi::query()
                ->active()
                ->select(['id', 'fakultas_id', 'jeneng', 'undhak', 'urutan'])
                ->with('fakultas:id,jeneng,tandha')
                ->where(function ($query) use ($like) {
                    $query->where('jeneng', 'like', $like)
                        ->orWhere('undhak', 'like', $like)
                        ->orWhereHas('fakultas', fn($fq) => $fq->where('jeneng', 'like', $like));
                })
                ->limit(15)
                ->get();

            $results = [];
            foreach ($rows as $p) {
                $fakNama = (string) ($p->fakultas?->jeneng ?? '');
                $fakSlug = $p->fakultas?->tandha ?: Str::slug($fakNama);
                $judul = trim(($p->undhak ? "{$p->undhak} " : '') . $p->jeneng);

                $results[] = [
                    'kategori' => 'Program Studi',
                    't'        => $judul,
                    'sub'      => $fakNama !== '' ? "{$fakNama}" : 'Program Pendidikan Vokasi & Sarjana',
                    'url'      => $fakSlug !== ''
                        ? "/pendidikan/program-pendidikan/{$fakSlug}"
                        : '/pendidikan/program-pendidikan',
                    'rank'     => str_contains(mb_strtolower((string) $p->jeneng), $needle) ? 0 : 2,
                ];
            }

            return $results;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return array<int, array{kategori: string, t: string, sub: string, url: string, rank: int}>
     */
    private function searchBeritas(string $needle, string $like): array
    {
        try {
            $rows = Berita::query()
                ->terbit()
                ->select(['id', 'judhul', 'tandha', 'golongan', 'isi', 'wektu_terbit'])
                ->where(function ($query) use ($like) {
                    $query->where('judhul', 'like', $like)
                        ->orWhere('isi', 'like', $like);
                })
                ->orderByDesc('wektu_terbit')
                ->limit(12)
                ->get();

            $results = [];
            foreach ($rows as $b) {
                $results[] = [
                    'kategori' => (string) (Berita::GOLONGAN[$b->golongan] ?? 'Berita'),
                    't'        => (string) $b->judhul,
                    'sub'      => Str::limit(trim(strip_tags((string) ($b->isi ?? ''))), 115),
                    'url'      => filled($b->tandha)
                        ? "/informasi/berita-terbaru/{$b->tandha}"
                        : '/informasi/berita-terbaru',
                    'rank'     => str_contains(mb_strtolower((string) $b->judhul), $needle) ? 1 : 3,
                ];
            }

            return $results;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return array<int, array{kategori: string, t: string, sub: string, url: string, rank: int}>
     */
    private function searchBeasiswas(string $needle, string $like): array
    {
        try {
            $rows = Beasiswa::query()
                ->active()
                ->select(['id', 'jeneng', 'katrangan', 'jangkepan', 'urutan'])
                ->where(function ($query) use ($like) {
                    $query->where('jeneng', 'like', $like)
                        ->orWhere('katrangan', 'like', $like)
                        ->orWhere('jangkepan', 'like', $like);
                })
                ->limit(8)
                ->get();

            $results = [];
            foreach ($rows as $bs) {
                $results[] = [
                    'kategori' => 'Beasiswa',
                    't'        => (string) $bs->jeneng,
                    'sub'      => Str::limit(trim(strip_tags((string) ($bs->katrangan ?? ''))), 115),
                    'url'      => '/layanan/beasiswa',
                    'rank'     => str_contains(mb_strtolower((string) $bs->jeneng), $needle) ? 1 : 3,
                ];
            }

            return $results;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return array<int, array{kategori: string, t: string, sub: string, url: string, rank: int}>
     */
    private function searchPmbs(string $like): array
    {
        try {
            $rows = Pmb::query()
                ->where('urip', true)
                ->select(['id', 'jeneng', 'katrangan', 'urutan'])
                ->where(function ($query) use ($like) {
                    $query->where('jeneng', 'like', $like)
                        ->orWhere('katrangan', 'like', $like);
                })
                ->limit(6)
                ->get();

            $url = (string) config('landing.menus.pmb.link', '/pendidikan/penerimaan-mahasiswa-baru');
            $results = [];

            foreach ($rows as $pmb) {
                $results[] = [
                    'kategori' => 'Penerimaan Mahasiswa Baru',
                    't'        => (string) $pmb->jeneng,
                    'sub'      => Str::limit(trim(strip_tags((string) ($pmb->katrangan ?? ''))), 115),
                    'url'      => $url,
                    'rank'     => 1,
                ];
            }

            return $results;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return array<int, array{kategori: string, t: string, sub: string, url: string, rank: int}>
     */
    private function searchFasilitas(string $like): array
    {
        try {
            $rows = Fasilitas::query()
                ->active()
                ->select(['id', 'jeneng', 'katrangan', 'urutan'])
                ->where(function ($query) use ($like) {
                    $query->where('jeneng', 'like', $like)
                        ->orWhere('katrangan', 'like', $like);
                })
                ->limit(8)
                ->get();

            $results = [];
            foreach ($rows as $f) {
                $results[] = [
                    'kategori' => 'Fasilitas',
                    't'        => (string) $f->jeneng,
                    'sub'      => Str::limit(trim(strip_tags((string) ($f->katrangan ?? ''))), 115),
                    'url'      => '/layanan/fasilitas',
                    'rank'     => 2,
                ];
            }

            return $results;
        } catch (\Throwable) {
            return [];
        }
    }

    /**
     * @return array<int, array{kategori: string, t: string, sub: string, url: string, rank: int}>
     */
    private function searchFaqs(string $like): array
    {
        try {
            $rows = Faq::query()
                ->active()
                ->select(['id', 'pitakon', 'wangsulan', 'urutan'])
                ->where(function ($query) use ($like) {
                    $query->where('pitakon', 'like', $like)
                        ->orWhere('wangsulan', 'like', $like);
                })
                ->limit(8)
                ->get();

            $results = [];
            foreach ($rows as $faq) {
                $results[] = [
                    'kategori' => 'FAQ',
                    't'        => (string) $faq->pitakon,
                    'sub'      => Str::limit(trim(strip_tags((string) ($faq->wangsulan ?? ''))), 115),
                    'url'      => '/informasi/faq',
                    'rank'     => 2,
                ];
            }

            return $results;
        } catch (\Throwable) {
            return [];
        }
    }

    private function textOf(array $blocks): string
    {
        return collect($blocks)->flatMap(fn($b) => [
            $b['t'] ?? '',
            ...($b['isi'] ?? []),
            ...($b['daftar'] ?? []),
            ...array_column($b['items'] ?? [], 't'),
            ...array_column($b['items'] ?? [], 'd'),
        ])->implode(' ');
    }
}
