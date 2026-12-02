<?php

namespace Database\Seeders\Landing\Pendidikan;

use App\Models\Pendidikan\Program\Fakultas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class FakultasSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'jeneng'    => 'Ilmu Kesehatan',
                'kodhe'     => 'FIKES',
                'path_foto' => 'seed/fakultas/fikes.webp',
                'katrangan' => '<p>Menyelenggarakan pendidikan vokasi dan profesi di bidang kesehatan yang unggul dalam praktik klinis, kebidanan, kefarmasian, serta pelayanan kesehatan masyarakat berbasis bukti.</p>',
            ],
            [
                'jeneng'    => 'Keguruan dan Ilmu Pendidikan',
                'kodhe'     => 'FKIP',
                'path_foto' => 'seed/fakultas/fkip.webp',
                'katrangan' => '<p>Mencetak tenaga pendidik yang kreatif, adaptif terhadap teknologi pembelajaran modern, dan berkarakter kuat untuk pendidikan anak usia dini hingga sekolah dasar.</p>',
            ],
            [
                'jeneng'    => 'Ilmu Komputer',
                'kodhe'     => 'FIKOM',
                'path_foto' => 'seed/fakultas/fikom.webp',
                'katrangan' => '<p>Berfokus pada rekayasa perangkat lunak, sistem informasi, dan kecerdasan buatan yang selaras dengan kebutuhan transformasi digital industri.</p>',
            ],
            [
                'jeneng'    => 'Ekonomi Bisnis',
                'kodhe'     => 'FEB',
                'path_foto' => 'seed/fakultas/feb.webp',
                'katrangan' => '<p>Mengembangkan kompetensi manajemen modern, logistik bisnis, dan kewirausahaan digital untuk menyiapkan lulusan yang siap bersaing di dunia usaha.</p>',
            ],
        ];

        foreach ($items as $i => $row) {
            $slug = Str::slug($row['jeneng']);
            $fakultas = Fakultas::withTrashed()->updateOrCreate(
                ['tandha' => $slug],
                [
                    'jeneng'    => $row['jeneng'],
                    'kodhe'     => $row['kodhe'],
                    'katrangan' => $row['katrangan'],
                    'path_foto' => $row['path_foto'],
                    'urutan'    => $i + 1,
                    'urip'      => true,
                ]
            );

            if ($fakultas->trashed()) {
                $fakultas->restore();
            }
        }

        Cache::forget('landing.home.fakultas_prodi');
    }
}
