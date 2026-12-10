<?php

namespace Database\Seeders\Landing;

use App\Models\Landing\Hero;
use App\Models\Landing\Heromedia;
use App\Services\Landing\LandingHomeService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class HeroSeeder extends Seeder
{
    public function run(): void
    {
        $sourceDir = public_path('seed/hero');
        $disk = Storage::disk('public');

        if (! $disk->exists('hero')) {
            $disk->makeDirectory('hero');
        }

        DB::transaction(function () use ($sourceDir, $disk) {
            $hero = Hero::updateOrCreate(
                ['id' => 1],
                [
                    'judul'         => 'Kuliah Asyik, Banyak Praktik, Lulusan Siap Kerja!',
                    'sub_judul'     => 'Wujudkan masa depan gemilangmu di Universitas Tiara Bunda. Biaya terjangkau, fasilitas lengkap, dan pendampingan karier hingga kamu sukses.',
                    'teks_tombol_1' => 'Daftar Sekarang',
                    'link_tombol_1' => 'https://linktr.ee/UNIVERSITASTIARABUNDA',
                    'teks_tombol_2' => 'Lihat Program Studi',
                    'link_tombol_2' => '/pendidikan/program-pendidikan',
                    'durasi_slider' => 6,
                    'urip'          => true,
                ]
            );

            $hero->medias()->delete();

            $mediaSeeds = [
                [
                    'tipe'        => 'video',
                    'file_media'  => 'dummy.mp4',
                    'file_poster' => 'gedungA.webp',
                    'urutan'      => 0,
                ],
                [
                    'tipe'        => 'gambar',
                    'file_media'  => 'brosur2.webp',
                    'file_poster' => null,
                    'urutan'      => 1,
                ],
                [
                    'tipe'        => 'gambar',
                    'file_media'  => 'gedungA.webp',
                    'file_poster' => null,
                    'urutan'      => 2,
                ],
                [
                    'tipe'        => 'gambar',
                    'file_media'  => 'gedungB.webp',
                    'file_poster' => null,
                    'urutan'      => 3,
                ],
            ];

            foreach ($mediaSeeds as $item) {
                $sourceMediaPath = $sourceDir . DIRECTORY_SEPARATOR . $item['file_media'];

                if (! File::exists($sourceMediaPath)) {
                    $this->command?->warn("File sumber tidak ditemukan: {$sourceMediaPath}");
                    continue;
                }

                $targetMediaPath = 'hero/' . $item['file_media'];
                $disk->put($targetMediaPath, File::get($sourceMediaPath));

                $targetPosterPath = null;
                if ($item['tipe'] === 'video' && ! empty($item['file_poster'])) {
                    $sourcePosterPath = $sourceDir . DIRECTORY_SEPARATOR . $item['file_poster'];
                    if (File::exists($sourcePosterPath)) {
                        $targetPosterPath = 'hero/' . $item['file_poster'];
                        $disk->put($targetPosterPath, File::get($sourcePosterPath));
                    }
                }

                Heromedia::create([
                    'hero_id'     => $hero->id,
                    'tipe'        => $item['tipe'],
                    'path_media'  => $targetMediaPath,
                    'path_poster' => $targetPosterPath,
                    'urutan'      => $item['urutan'],
                    'urip'        => true,
                ]);
            }

            $firstActive = $hero->activeMedias()->first();

            $hero->update([
                'tipe_media'  => $firstActive?->tipe ?? 'none',
                'path_media'  => $firstActive?->path_media,
                'path_poster' => $firstActive?->tipe === 'video' ? $firstActive->path_poster : null,
            ]);
        });

        app(LandingHomeService::class)->forgetHero();
    }
}
