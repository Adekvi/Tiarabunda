<?php

namespace Database\Seeders\Landing\Pendidikan;

use App\Models\Pendidikan\Akreditasi;
use App\Services\Landing\Pendidikan\AkreditasiService;
use App\Services\Media\ImageOptimizer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class AkreditasiSeeder extends Seeder
{
    public function run(ImageOptimizer $optimizer): void
    {
        $data = [
            [
                'jeneng'       => 'Sertifikat Akreditasi D3 Farmasi',
                'status_akred' => 'Baik',
                'bagean'       => 'prodi',
                'katrangan'    => 'Berdasarkan Keputusan LAM-PTKes 0573/LAM-PTKes/Akr/Dip/VIII/2024. Berlaku sampai 08 Agustus 2029.',
                'source_file'  => 'akreditasi/d3-farmasi.jpg',
                'fixed_name'   => 'd3-farmasi',
                'urutan'       => 1,
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Sertifikat Akreditasi D3 Kebidanan',
                'status_akred' => 'Baik Sekali',
                'bagean'       => 'prodi',
                'katrangan'    => 'Berdasarkan Keputusan LAM-PTKes 0331/LAM-PTKes/Akr/Dip/V/2024. Berlaku sampai 29 Mei 2029.',
                'source_file'  => 'akreditasi/d3-kebidanan.jpg',
                'fixed_name'   => 'd3-kebidanan',
                'urutan'       => 2,
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Sertifikat Akreditasi Pendidikan Profesi Bidan',
                'status_akred' => 'Baik Sekali',
                'bagean'       => 'prodi',
                'katrangan'    => 'Berdasarkan Keputusan LAM-PTKes 0998/LAM-PTKes/Akr/Pro/XI/2024. Berlaku sampai 27 November 2029.',
                'source_file'  => 'akreditasi/profesi-bidan.jpg',
                'fixed_name'   => 'profesi-bidan',
                'urutan'       => 3,
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Sertifikat Akreditasi Sarjana Terapan Keperawatan Anestesiologi',
                'status_akred' => 'Baik Sekali',
                'bagean'       => 'prodi',
                'katrangan'    => 'Berdasarkan Keputusan LAM-PTKes 0464/LAM-PTKes/Akr/Dip/III/2025. Berlaku sampai 20 Maret 2030.',
                'source_file'  => 'akreditasi/sarjana-anestesi.jpg',
                'fixed_name'   => 'sarjana-anestesi',
                'urutan'       => 4,
                'urip'         => true,
            ],
            [
                'jeneng'       => 'Sertifikat Akreditasi Sarjana Terapan Kebidanan',
                'status_akred' => 'Baik Sekali',
                'bagean'       => 'prodi',
                'katrangan'    => 'Berdasarkan Keputusan LAM-PTKes 0997/LAM-PTKes/Akr/Dip/XI/2024. Berlaku sampai 27 November 2029.',
                'source_file'  => 'akreditasi/sarjana-kebidanan.jpg',
                'fixed_name'   => 'sarjana-kebidanan',
                'urutan'       => 5,
                'urip'         => true,
            ],
        ];

        $ext = function_exists('imagewebp') ? 'webp' : 'jpg';

        foreach ($data as $item) {
            $candidates = [
                public_path('seed/' . $item['source_file']),
                base_path('public/seed/' . $item['source_file']),
            ];

            $sourcePath = collect($candidates)->first(fn($p) => File::exists($p));

            if ($sourcePath) {
                $optimized  = $optimizer->storeFromPath($sourcePath, 'akreditasi', $item['fixed_name']);
                $pathGambar = $optimized['path'];
            } else {
                $pathGambar = 'akreditasi/' . $item['fixed_name'] . '.' . $ext;
            }

            Akreditasi::query()->updateOrCreate(
                ['jeneng' => $item['jeneng']],
                [
                    'status_akred' => $item['status_akred'],
                    'bagean'       => $item['bagean'],
                    'katrangan'    => $item['katrangan'],
                    'path_gambar'  => $pathGambar,
                    'urutan'       => $item['urutan'],
                    'urip'         => $item['urip'],
                ]
            );
        }

        app(AkreditasiService::class)->clearCache();
    }
}
