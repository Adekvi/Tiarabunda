<?php

namespace App\Services\Landing\Pendidikan;

use App\Models\Pendidikan\Program\Fakultas;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ProgramService
{
    private const CACHE_KEY = 'landing.program-pendidikan.v2';
    private const CACHE_TTL = 600;

    public function forPage(): Collection
    {
        $data = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Fakultas::query()
                ->active()
                ->ordered()
                ->select([
                    'id',
                    'jeneng',
                    'tandha',
                    'kodhe',
                    'path_foto',
                    'path_bendera',
                    'bendera_katrangan',
                    'katrangan',
                    'urutan',
                    'urip',
                ])
                ->with([
                    'activeProdis' => fn($q) => $q->select([
                        'id',
                        'fakultas_id',
                        'akreditasi_id',
                        'jeneng',
                        'tandha',
                        'undhak',
                        'path_foto',
                        'katrangan',
                        'urutan',
                        'urip',
                    ]),
                    'activeProdis.akreditasi:id,jeneng,status_akred,bagean,path_gambar,urip',
                ])
                ->get()
                ->map(function ($fak) {
                    return [
                        'id'                => $fak->id,
                        'jeneng'            => $fak->jeneng,
                        'tandha'            => $fak->tandha,
                        'kodhe'             => $fak->kodhe,
                        'path_foto'         => $fak->path_foto,
                        'foto_url'          => $this->resolveMediaUrl($fak->path_foto),
                        'path_bendera'      => $fak->path_bendera,
                        'bendera_url'       => $this->resolveMediaUrl($fak->path_bendera),
                        'bendera_katrangan' => $fak->bendera_katrangan,
                        'katrangan'         => $fak->katrangan,
                        'urutan'            => $fak->urutan,
                        'urip'              => $fak->urip,
                        'activeProdis'      => $fak->activeProdis->map(function ($prodi) {
                            return [
                                'id'            => $prodi->id,
                                'fakultas_id'   => $prodi->fakultas_id,
                                'akreditasi_id' => $prodi->akreditasi_id,
                                'jeneng'        => $prodi->jeneng,
                                'tandha'        => $prodi->tandha,
                                'undhak'        => $prodi->undhak,
                                'path_foto'     => $prodi->path_foto,
                                'foto_url'      => $prodi->foto_url,
                                'katrangan'     => $prodi->katrangan,
                                'urutan'        => $prodi->urutan,
                                'urip'          => $prodi->urip,
                                'akreditasi'    => ($prodi->akreditasi && $prodi->akreditasi->urip) ? [
                                    'id'           => $prodi->akreditasi->id,
                                    'jeneng'       => $prodi->akreditasi->jeneng,
                                    'status_akred' => $prodi->akreditasi->status_akred,
                                    'bagean'       => $prodi->akreditasi->bagean,
                                    'gambar_url'   => $prodi->akreditasi->gambar_url,
                                ] : null,
                            ];
                        })->values()->all(),
                    ];
                })
                ->values()
                ->all();
        });

        if (! is_array($data)) {
            Cache::forget(self::CACHE_KEY);
            $data = [];
        }

        return collect($data)->map(function ($item) {
            $item['activeProdis'] = collect($item['activeProdis'] ?? [])->map(function ($p) {
                if (! empty($p['akreditasi'])) {
                    $p['akreditasi'] = (object) $p['akreditasi'];
                }
                return (object) $p;
            });

            return (object) $item;
        });
    }

    public function getFakultasWithProdi(): Collection
    {
        $data = Cache::remember('nav_fakultas_prodi', 3600, function () {
            return Fakultas::query()
                ->where('urip', true)
                ->whereNull('deleted_at')
                ->select(['id', 'jeneng', 'tandha', 'kodhe', 'path_foto', 'urutan', 'urip'])
                ->with(['prodis' => function ($query) {
                    $query->where('urip', true)
                        ->whereNull('deleted_at')
                        ->select(['id', 'fakultas_id', 'jeneng', 'tandha', 'undhak', 'urutan', 'urip'])
                        ->orderBy('urutan', 'asc');
                }])
                ->orderBy('urutan', 'asc')
                ->get()
                ->map(function ($fak) {
                    return [
                        'id'        => $fak->id,
                        'jeneng'    => $fak->jeneng,
                        'tandha'    => $fak->tandha,
                        'kodhe'     => $fak->kodhe,
                        'path_foto' => $fak->path_foto,
                        'foto_url'  => $fak->foto_url ?? $this->resolveMediaUrl($fak->path_foto),
                        'urutan'    => $fak->urutan,
                        'urip'      => $fak->urip,
                        'prodis'    => $fak->prodis->map(fn($p) => [
                            'id'          => $p->id,
                            'fakultas_id' => $p->fakultas_id,
                            'jeneng'      => $p->jeneng,
                            'tandha'      => $p->tandha,
                            'undhak'      => $p->undhak,
                            'urutan'      => $p->urutan,
                            'urip'        => $p->urip,
                        ])->values()->all(),
                    ];
                })
                ->values()
                ->all();
        });

        return collect($data)->map(function ($item) {
            $item['prodis'] = collect($item['prodis'] ?? [])->map(fn($p) => (object) $p);
            return (object) $item;
        });
    }

    private function resolveMediaUrl(?string $path): ?string
    {
        if (! is_string($path) || trim($path) === '') {
            return null;
        }

        $val = trim($path);

        if (
            str_starts_with($val, 'http://') ||
            str_starts_with($val, 'https://') ||
            str_starts_with($val, '/')
        ) {
            return $val;
        }

        if (
            str_starts_with($val, 'storage/') ||
            str_starts_with($val, 'landing/') ||
            str_starts_with($val, 'assets/') ||
            str_starts_with($val, 'seed/')
        ) {
            return asset($val);
        }

        return asset('storage/' . ltrim($val, '/'));
    }

    public function clearCache(): void
    {
        Cache::forget('landing.program-pendidikan');
        Cache::forget(self::CACHE_KEY);
        Cache::forget('nav_fakultas_prodi');
    }
}
