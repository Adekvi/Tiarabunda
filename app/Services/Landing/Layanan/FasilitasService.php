<?php

namespace App\Services\Landing\Layanan;

use App\Models\Layanan\Fasilitas;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class FasilitasService
{
    private const CACHE_TTL = 600;
    private const CACHE_KEY = 'landing.fasilitas.forPage.v3';

    public function forPage(): Collection
    {
        $rows = Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return Fasilitas::query()
                ->select([
                    'id',
                    'jeneng',
                    'tandha',
                    'kategori',
                    'prodi_id',
                    'katrangan',
                    'path_gambar',
                    'path_thumb',
                    'urutan',
                    'urip',
                ])
                ->with(['prodi:id,jeneng,tandha,undhak'])
                ->where('urip', true)
                ->orderBy('urutan')
                ->orderBy('id')
                ->get()
                ->map(function ($f) {
                    $kategori = array_key_exists($f->kategori ?? '', Fasilitas::KATEGORI)
                        ? $f->kategori
                        : Fasilitas::KATEGORI_KAMPUS;

                    $prodiLabel = ($kategori === Fasilitas::KATEGORI_PRODI && $f->prodi)
                        ? self::formatProdiLabel($f->prodi->jeneng, $f->prodi->undhak)
                        : null;

                    return [
                        'id'                => $f->id,
                        'jeneng'            => $f->jeneng ?? '',
                        'tandha'            => $f->tandha,
                        'kategori'          => $kategori,
                        'kategori_label'    => Fasilitas::KATEGORI[$kategori],
                        'prodi_id'          => $f->prodi_id,
                        'prodi_nama'        => $f->prodi?->jeneng,
                        'prodi_undhak'      => $f->prodi?->undhak,
                        'prodi_tandha'      => $f->prodi?->tandha,
                        'prodi_label'       => $prodiLabel,
                        'katrangan'         => $f->katrangan ?? '',
                        'deskripsi_singkat' => $f->deskripsi_singkat,
                        'thumb_url'         => $f->thumb_url,
                        'gambar_url'        => $f->gambar_url,
                        'urutan'            => $f->urutan,
                    ];
                })
                ->values()
                ->all();
        });

        if (! is_array($rows)) {
            Cache::forget(self::CACHE_KEY);
            $rows = [];
        }

        return collect($rows)->map(fn(array $r) => (object) $r);
    }

    public static function formatProdiLabel(?string $nama, ?string $jenjang): string
    {
        $cleanNama    = trim((string) $nama);
        $cleanJenjang = trim((string) $jenjang);
        $isProfesi    = str_starts_with(mb_strtolower($cleanNama), 'pendidikan profesi')
            || mb_strtolower($cleanJenjang) === 'bdn';

        if (
            $cleanJenjang !== ''
            && ! $isProfesi
            && ! str_starts_with(mb_strtolower($cleanNama), mb_strtolower($cleanJenjang))
        ) {
            return "{$cleanJenjang} {$cleanNama}";
        }

        return $cleanNama;
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget('landing.fasilitas.forPage.v2');
    }
}
